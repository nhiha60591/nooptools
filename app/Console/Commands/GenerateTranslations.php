<?php

namespace App\Console\Commands;

use App\Support\Translation\ClaudeTranslator;
use App\Support\Translation\PhpArrayExporter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Sleep;

#[Signature('translations:generate
    {locale?* : Locale codes from config/locales.php "catalog"}
    {--all : Every catalogue locale that is not English}
    {--only= : Only "strings" (lang files) or "content" (tool page content)}
    {--tool=* : Limit content to these tool slugs}
    {--force : Retranslate what already exists}
    {--concurrency=4 : API requests in flight at once}
    {--dry-run : Show what would be translated without calling the API}')]
#[Description('Translate the English lang files and tool page content with the Claude API')]
class GenerateTranslations extends Command
{
    /** Lang groups (lang/{locale}/{group}.php) translated from English. */
    public const GROUPS = ['tool-categories', 'tool-options', 'tools'];

    private const CHUNK_SIZE = 40;

    private const MAX_ATTEMPTS = 3;

    private ?ClaudeTranslator $translator = null;

    /** @var list<string> */
    private array $failures = [];

    public function handle(): int
    {
        $catalog = config('locales.catalog');
        $requested = $this->option('all')
            ? array_diff(array_keys($catalog), ['en'])
            : (array) $this->argument('locale');
        $locales = array_values(array_filter($requested, is_string(...)));

        if ($locales === []) {
            $this->components->error('Pass one or more locale codes, or --all.');

            return self::FAILURE;
        }

        foreach ($locales as $locale) {
            if ($locale === 'en' || ! isset($catalog[$locale])) {
                $this->components->error("[{$locale}] is not a translatable locale in config/locales.php.");

                return self::FAILURE;
            }
        }

        if (! $this->option('dry-run')) {
            $this->translator = ClaudeTranslator::fromConfig();
        }

        foreach ($locales as $locale) {
            $this->components->info("{$catalog[$locale]['english']} [{$locale}]");

            if ($this->option('only') !== 'content') {
                foreach (self::GROUPS as $group) {
                    $this->translateGroup($locale, $group);
                }

                $this->translateJson($locale);
            }

            if ($this->option('only') !== 'strings') {
                $this->translateContent($locale);
            }
        }

        if ($this->failures !== []) {
            $this->components->warn('Some items failed and were skipped. Run the command again to retry them:');
            $this->components->bulletList($this->failures);

            return self::FAILURE;
        }

        if (! $this->option('dry-run')) {
            $disabled = array_diff($locales, config('locales.enabled'));

            if ($disabled !== []) {
                $this->components->info('Done. Add '.implode(', ', $disabled).' to "enabled" in config/locales.php to publish, then run the TranslationsTest.');
            }
        }

        return self::SUCCESS;
    }

    /**
     * Translate the missing keys of lang/{locale}/{group}.php.
     */
    private function translateGroup(string $locale, string $group): void
    {
        $english = $this->stringsOf($this->langPath("en/{$group}.php"));
        $targetPath = $this->langPath("{$locale}/{$group}.php");
        $existing = $this->option('force') ? [] : $this->stringsOf($targetPath);

        $translated = $this->translateStrings($locale, "{$group}.php", array_diff_key($english, $existing));

        if ($translated === null || $translated === []) {
            return;
        }

        $merged = [];

        foreach (array_unique([...array_keys($english), ...array_keys($existing)]) as $key) {
            if (isset($translated[$key]) || isset($existing[$key])) {
                $merged[$key] = $translated[$key] ?? $existing[$key];
            }
        }

        File::ensureDirectoryExists(dirname($targetPath));
        File::put($targetPath, PhpArrayExporter::export(Arr::undot($merged)));
    }

    /**
     * Translate the missing keys of lang/{locale}.json. The keys are English, so the
     * source is every key the other JSON files define.
     */
    private function translateJson(string $locale): void
    {
        $targetPath = $this->langPath("{$locale}.json");
        $source = [];

        foreach (File::glob($this->langPath('*.json')) as $path) {
            if ($path !== $targetPath) {
                $source += File::json($path);
            }
        }

        $existing = ! $this->option('force') && File::exists($targetPath) ? File::json($targetPath) : [];
        $missing = [];

        foreach (array_keys($source) as $key) {
            if (! isset($existing[$key])) {
                $missing[$key] = $key;
            }
        }

        $translated = $this->translateStrings($locale, "{$locale}.json", $missing);

        if ($translated === null || $translated === []) {
            return;
        }

        $merged = [];

        foreach (array_keys($source) as $key) {
            if (isset($translated[$key]) || isset($existing[$key])) {
                $merged[$key] = $translated[$key] ?? $existing[$key];
            }
        }

        File::put($targetPath, json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");
    }

    /**
     * Translate the tool page content views that the locale is missing.
     */
    private function translateContent(string $locale): void
    {
        $tools = (array) $this->option('tool');
        $requests = [];
        $sources = [];

        foreach (File::directories($this->contentPath()) as $directory) {
            $slug = basename($directory);
            $source = "{$directory}/en.blade.php";

            if (($tools !== [] && ! in_array($slug, $tools, true)) || ! File::exists($source)) {
                continue;
            }

            if (! $this->option('force') && File::exists("{$directory}/{$locale}.blade.php")) {
                continue;
            }

            $sources[$slug] = $this->withoutHeaderComment(File::get($source));
            $requests[$slug] = [
                'system' => $this->systemPrompt($locale),
                'prompt' => $this->contentPrompt($locale, $slug, $sources[$slug]),
            ];
        }

        $this->components->twoColumnDetail('Tool page content', count($requests).' pages, '.number_format(array_sum(array_map(strlen(...), $sources))).' chars');

        if ($requests === [] || $this->option('dry-run')) {
            return;
        }

        $this->sendWithRetries($requests, fn (string $slug, string $text): ?string => $this->contentError($sources[$slug], $text), function (string $slug, string $html) use ($locale): void {
            $header = "{{-- {$slug} page content ({$locale}). Plain HTML is styled by .tool-prose; \$tool is available. --}}";

            File::put("{$this->contentPath()}/{$slug}/{$locale}.blade.php", $header."\n\n".trim($this->withoutCodeFence($html))."\n");
        }, "content ({$locale})");
    }

    /**
     * Translate a flat key => English string map in chunks. Returns null when nothing is left
     * to do or on a dry run; failed chunks are left out, so a rerun picks them up.
     *
     * @param  array<string, string>  $strings
     * @return array<string, string>|null
     */
    private function translateStrings(string $locale, string $file, array $strings): ?array
    {
        $this->components->twoColumnDetail($file, count($strings).' strings, '.number_format(array_sum(array_map(strlen(...), $strings))).' chars');

        if ($strings === [] || $this->option('dry-run')) {
            return null;
        }

        $chunks = array_chunk($strings, self::CHUNK_SIZE, preserve_keys: true);
        $requests = [];

        foreach ($chunks as $index => $chunk) {
            $items = array_map(fn (string $key, string $text): array => ['key' => $key, 'text' => $text], array_keys($chunk), $chunk);

            $requests["{$file}#{$index}"] = [
                'system' => $this->systemPrompt($locale),
                'prompt' => "Translate the \"text\" of each item. The \"key\" only gives context.\n\n".json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'schema' => [
                    'type' => 'object',
                    'properties' => ['translations' => ['type' => 'array', 'items' => ['type' => 'string']]],
                    'required' => ['translations'],
                    'additionalProperties' => false,
                ],
            ];
        }

        $translated = [];

        $this->sendWithRetries(
            $requests,
            fn (string $id, string $text): ?string => $this->stringsError($chunks[(int) explode('#', $id)[1]], $text),
            function (string $id, string $text) use ($chunks, &$translated): void {
                $chunk = $chunks[(int) explode('#', $id)[1]];
                $translated += array_combine(array_keys($chunk), json_decode($text, true)['translations']);
            },
            $file,
        );

        return $translated;
    }

    /**
     * Send requests, retrying the ones that fail or whose reply does not validate.
     *
     * @param  array<string, array{system: string, prompt: string, schema?: array<string, mixed>}>  $requests
     * @param  callable(string, string): ?string  $validate  Returns why a reply is unusable, or null.
     * @param  callable(string, string): void  $accept
     */
    private function sendWithRetries(array $requests, callable $validate, callable $accept, string $label): void
    {
        $progress = $this->output->createProgressBar(count($requests));
        $errors = [];

        for ($attempt = 1; $attempt <= self::MAX_ATTEMPTS && $requests !== []; $attempt++) {
            if ($attempt > 1) {
                Sleep::for(5 * ($attempt - 1))->seconds();
            }

            $result = $this->translator->send($requests, (int) $this->option('concurrency'));
            $errors = $result['errors'];

            foreach ($result['texts'] as $id => $text) {
                $error = $validate($id, $text);

                if ($error !== null) {
                    $errors[$id] = $error;

                    continue;
                }

                $accept($id, $text);
                $progress->advance();
                unset($requests[$id]);
            }
        }

        $progress->finish();
        $this->newLine();

        foreach ($errors as $id => $error) {
            $this->failures[] = "{$label} {$id}: {$error}";
        }
    }

    /**
     * @param  array<string, string>  $chunk
     */
    private function stringsError(array $chunk, string $text): ?string
    {
        $translations = json_decode($text, true)['translations'] ?? null;

        if (! is_array($translations) || count($translations) !== count($chunk)) {
            return 'Reply does not have one translation per string.';
        }

        foreach (array_values($chunk) as $index => $english) {
            if (! is_string($translations[$index] ?? null) || trim($translations[$index]) === '') {
                return "Empty translation for [{$english}].";
            }

            if ($this->placeholders($english) !== $this->placeholders($translations[$index])) {
                return "Placeholders changed in [{$english}].";
            }
        }

        return null;
    }

    private function contentError(string $source, string $html): ?string
    {
        $html = $this->withoutCodeFence($html);

        if ($this->tagNames($source) !== $this->tagNames($html)) {
            return 'HTML tags differ from the English page.';
        }

        if (substr_count($source, '<x-tool-example') !== substr_count($html, '<x-tool-example :tool="$tool" />')) {
            return 'The <x-tool-example> component was changed.';
        }

        return null;
    }

    /**
     * The distinct Laravel placeholders such as :count, sorted. Distinct, because a plural
     * string repeats them once per form and languages have different numbers of forms.
     *
     * @return list<string>
     */
    private function placeholders(string $text): array
    {
        preg_match_all('/(?<![\w:]):[a-z_]+/i', $text, $matches);
        $placeholders = array_values(array_unique($matches[0]));
        sort($placeholders);

        return $placeholders;
    }

    /**
     * Opening and closing tag names, sorted, so translation may reorder inline markup.
     *
     * @return list<string>
     */
    private function tagNames(string $html): array
    {
        preg_match_all('/<\/?([a-z][a-z0-9.-]*)/i', $html, $matches);
        $names = array_map(strtolower(...), $matches[0]);
        sort($names);

        return $names;
    }

    private function systemPrompt(string $locale): string
    {
        $language = config("locales.catalog.{$locale}.english");

        return <<<PROMPT
        You are a professional localizer for NoopTools, a website of free online tools (formatters, converters, generators and more) that run entirely in the browser. Translate English into {$language}.

        - Write natural, idiomatic {$language}, the way a native speaker would write a good help page. Prefer the words people in {$language} actually type into a search engine for these tools.
        - Keep the meaning, tone and length close to the English. Be friendly, clear and concise. Do not add or drop information.
        - Keep unchanged: Laravel placeholders such as :count or :line, HTML tags and attributes, Blade components such as <x-tool-example :tool="\$tool" />, the contents of <code> and <pre>, file extensions, unit symbols, keyboard keys, and names of formats, standards, programming languages and products (JSON, CSV, SQL, Base64, UUID, MySQL, camelCase and the like).
        - Use the number, date and punctuation conventions of {$language}.
        PROMPT;
    }

    private function contentPrompt(string $locale, string $slug, string $html): string
    {
        $tool = $this->stringsOf($this->langPath("{$locale}/tools.php"));
        $glossary = collect($tool)
            ->filter(fn (string $text, string $key): bool => str_starts_with($key, "{$slug}.") && ! str_contains($key, '.faq.'))
            ->map(fn (string $text, string $key): string => '- '.substr($key, strlen($slug) + 1).": {$text}")
            ->implode("\n");

        $glossary = $glossary === '' ? '' : "On this site the tool's interface already uses these translations; reuse them where the page refers to them:\n{$glossary}\n\n";

        return "{$glossary}Translate this tool page's HTML. Return only the translated HTML with the same tags, and no code fences or commentary.\n\n{$html}";
    }

    /**
     * @return array<string, string>
     */
    private function stringsOf(string $path): array
    {
        if (! File::exists($path)) {
            return [];
        }

        $strings = Arr::dot(require $path);

        return array_filter($strings, is_string(...));
    }

    private function withoutHeaderComment(string $contents): string
    {
        return trim(preg_replace('/\A\s*\{\{--.*?--\}\}/s', '', $contents));
    }

    private function withoutCodeFence(string $text): string
    {
        return preg_replace('/\A\s*```[a-z]*\n(.*)\n```\s*\z/s', '$1', $text);
    }

    private function langPath(string $path): string
    {
        return rtrim(config('locales.translation.lang_path') ?? lang_path(), '/')."/{$path}";
    }

    private function contentPath(): string
    {
        return config('locales.translation.content_path') ?? resource_path('views/tools/content');
    }
}
