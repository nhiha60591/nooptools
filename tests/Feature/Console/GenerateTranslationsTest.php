<?php

use App\Support\Translation\ClaudeTranslator;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

/*
| The command runs against a small fixture tree in a temporary directory, and
| a fake Claude API that "translates" by prefixing every string with "FR ".
*/

beforeEach(function () {
    $this->root = sys_get_temp_dir().'/translations-'.uniqid();

    File::ensureDirectoryExists("{$this->root}/lang/en");
    File::ensureDirectoryExists("{$this->root}/content/demo");

    File::put("{$this->root}/lang/en/tools.php", "<?php return ['demo' => ['name' => 'Demo', 'labels' => ['location' => 'line :line'], 'faq' => [['question' => 'Is it free?', 'answer' => 'Yes.']]]];");
    File::put("{$this->root}/lang/en/tool-options.php", "<?php return ['mode' => 'Mode'];");
    File::put("{$this->root}/lang/en/tool-categories.php", "<?php return ['units' => ['name' => 'Units']];");
    File::put("{$this->root}/lang/vi.json", json_encode(['Search tools' => 'Tìm công cụ']));
    File::put("{$this->root}/content/demo/en.blade.php", "{{-- demo page content (en). Plain HTML is styled by .tool-prose; \$tool is available. --}}\n\n<h2>Hello</h2>\n<x-tool-example :tool=\"\$tool\" />\n");

    config([
        'locales.translation.api_key' => 'test-key',
        'locales.translation.lang_path' => "{$this->root}/lang",
        'locales.translation.content_path' => "{$this->root}/content",
    ]);

    Http::preventStrayRequests();
    Sleep::fake();
});

afterEach(function () {
    File::deleteDirectory($this->root);
});

/**
 * A Messages API reply whose text is built from the request body.
 *
 * @param  Closure(array<string, mixed>): string  $reply
 */
function fakeClaude(Closure $reply): void
{
    Http::fake([
        ClaudeTranslator::ENDPOINT => fn (Request $request) => Http::response([
            'content' => [['type' => 'text', 'text' => $reply($request->data())]],
            'stop_reason' => 'end_turn',
        ]),
    ]);
}

/**
 * Prefixes each string with "FR ", or each HTML heading's text.
 *
 * @param  array<string, mixed>  $body
 */
function frenchReply(array $body): string
{
    $prompt = $body['messages'][0]['content'];

    if (isset($body['output_config']['format'])) {
        $items = json_decode(substr($prompt, strpos($prompt, '[')), true);

        return json_encode(['translations' => array_map(fn (array $item): string => "FR {$item['text']}", $items)]);
    }

    return str_replace('Hello', 'Bonjour', substr($prompt, strpos($prompt, '<h2>')));
}

it('writes every lang file and content view for a new locale', function () {
    fakeClaude(frenchReply(...));

    $this->artisan('translations:generate', ['locale' => ['fr']])->assertSuccessful();

    expect(require "{$this->root}/lang/fr/tools.php")->toBe([
        'demo' => [
            'name' => 'FR Demo',
            'labels' => ['location' => 'FR line :line'],
            'faq' => [['question' => 'FR Is it free?', 'answer' => 'FR Yes.']],
        ],
    ])
        ->and(require "{$this->root}/lang/fr/tool-options.php")->toBe(['mode' => 'FR Mode'])
        ->and(require "{$this->root}/lang/fr/tool-categories.php")->toBe(['units' => ['name' => 'FR Units']])
        ->and(File::json("{$this->root}/lang/fr.json"))->toBe(['Search tools' => 'FR Search tools'])
        ->and(File::get("{$this->root}/content/demo/fr.blade.php"))->toBe(
            "{{-- demo page content (fr). Plain HTML is styled by .tool-prose; \$tool is available. --}}\n\n<h2>Bonjour</h2>\n<x-tool-example :tool=\"\$tool\" />\n",
        );

    Http::assertSent(fn (Request $request): bool => $request->hasHeader('x-api-key', 'test-key')
        && str_contains($request['system'], 'into French'));
});

it('only translates what the locale is missing', function () {
    File::ensureDirectoryExists("{$this->root}/lang/fr");
    File::put("{$this->root}/lang/fr/tools.php", "<?php return ['demo' => ['name' => 'Démo']];");
    fakeClaude(frenchReply(...));

    $this->artisan('translations:generate', ['locale' => ['fr'], '--only' => 'strings'])->assertSuccessful();

    expect(require "{$this->root}/lang/fr/tools.php")->toBe([
        'demo' => [
            'name' => 'Démo',
            'labels' => ['location' => 'FR line :line'],
            'faq' => [['question' => 'FR Is it free?', 'answer' => 'FR Yes.']],
        ],
    ]);

    Http::assertNotSent(fn (Request $request): bool => str_contains($request['messages'][0]['content'], '"Demo"'));
});

it('rejects a translation that drops a placeholder and reports it after retrying', function () {
    fakeClaude(fn (array $body): string => str_replace(':line', 'line', frenchReply($body)));

    $this->artisan('translations:generate', ['locale' => ['fr'], '--only' => 'strings'])
        ->expectsOutputToContain('Placeholders changed in [line :line]')
        ->assertFailed();

    expect(File::exists("{$this->root}/lang/fr/tools.php"))->toBeFalse()
        ->and(require "{$this->root}/lang/fr/tool-options.php")->toBe(['mode' => 'FR Mode']);

    Http::assertSentCount(6);
    Sleep::assertSequence([Sleep::for(5)->seconds(), Sleep::for(10)->seconds()]);
});

it('accepts a plural with a different number of forms than English', function () {
    File::put("{$this->root}/lang/vi.json", json_encode([':count tool|:count tools' => ':count công cụ']));
    fakeClaude(fn (array $body): string => str_replace(
        'FR :count tool|:count tools',
        '{1} :count инструмент|[2,4] :count инструмента|[5,*] :count инструментов',
        frenchReply($body),
    ));

    $this->artisan('translations:generate', ['locale' => ['ru'], '--only' => 'strings'])->assertSuccessful();

    expect(File::json("{$this->root}/lang/ru.json"))->toBe([
        ':count tool|:count tools' => '{1} :count инструмент|[2,4] :count инструмента|[5,*] :count инструментов',
    ]);
});

it('rejects a content page whose markup changed', function () {
    fakeClaude(fn (array $body): string => str_replace('<x-tool-example :tool="$tool" />', '', frenchReply($body)));

    $this->artisan('translations:generate', ['locale' => ['fr'], '--only' => 'content'])
        ->expectsOutputToContain('HTML tags differ')
        ->assertFailed();

    expect(File::exists("{$this->root}/content/demo/fr.blade.php"))->toBeFalse();
});

it('calls nothing on a dry run', function () {
    config(['locales.translation.api_key' => null]);

    $this->artisan('translations:generate', ['locale' => ['fr'], '--dry-run' => true])
        ->expectsOutputToContain('1 pages')
        ->assertSuccessful();

    Http::assertNothingSent();
});

it('refuses English and locales outside the catalogue', function (string $locale) {
    $this->artisan('translations:generate', ['locale' => [$locale]])->assertFailed();

    Http::assertNothingSent();
})->with(['en', 'xx']);
