<?php

namespace App\Tools;

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;

/**
 * A single public tool, defined in config/tools.php.
 *
 * @phpstan-type ToolOption array{type: 'select'|'toggle'|'number'|'text', default: string|int|bool, choices?: list<string>, min?: int, max?: int, secret?: bool}
 * @phpstan-type ToolExample array{input: string, output: string}
 */
final readonly class Tool
{
    /**
     * @param  array<string, ToolOption>  $options
     * @param  ToolExample|null  $example
     */
    public function __construct(
        public string $slug,
        public string $category,
        public array $options = [],
        public ?string $sample = null,
        public bool $hasInput = true,
        public string $inputType = 'text',
        public bool $isSwappable = false,
        public ?string $preview = null,
        public ?array $example = null,
    ) {}

    /**
     * Build a tool from its config/tools.php entry.
     *
     * "input" is true (text), false (no input, e.g. generators) or "image" (an image file read as a data URL).
     *
     * @param  array{category: string, options?: array<string, ToolOption>, sample?: string|null, input?: bool|'image', swappable?: bool, preview?: string|null, example?: ToolExample|null}  $definition
     */
    public static function fromConfig(string $slug, array $definition): self
    {
        return new self(
            slug: $slug,
            category: $definition['category'],
            options: $definition['options'] ?? [],
            sample: $definition['sample'] ?? null,
            hasInput: ($definition['input'] ?? true) !== false,
            inputType: ($definition['input'] ?? true) === 'image' ? 'image' : 'text',
            isSwappable: $definition['swappable'] ?? false,
            preview: $definition['preview'] ?? null,
            example: $definition['example'] ?? null,
        );
    }

    public function name(): string
    {
        return __("tools.{$this->slug}.name");
    }

    public function title(): string
    {
        return __("tools.{$this->slug}.title");
    }

    public function description(): string
    {
        return __("tools.{$this->slug}.description");
    }

    /**
     * Localized frequently asked questions.
     *
     * @return list<array{question: string, answer: string}>
     */
    public function faq(): array
    {
        $faq = __("tools.{$this->slug}.faq");

        return is_array($faq) ? array_values($faq) : [];
    }

    /**
     * Blade view with the long-form page content for a locale (what the tool
     * does, how to use it, how it works), or null when the tool has none.
     * Views live at resources/views/tools/content/{slug}/{locale}.blade.php.
     */
    public function contentView(string $locale): ?string
    {
        $view = "tools.content.{$this->slug}.{$locale}";

        return View::exists($view) ? $view : null;
    }

    /**
     * Localized labels used inside the tool's output (e.g. "Words").
     *
     * @return array<string, string>
     */
    public function labels(): array
    {
        $labels = __("tools.{$this->slug}.labels");

        return is_array($labels) ? $labels : [];
    }

    public function optionLabel(string $key): string
    {
        return __("tool-options.{$key}");
    }

    public function choiceLabel(string $choice): string
    {
        $key = "tool-options.choices.{$choice}";

        return Lang::has($key) ? __($key) : $choice;
    }

    /**
     * Default value of every option, keyed by option name.
     *
     * @return array<string, string|int|bool>
     */
    public function defaultOptions(): array
    {
        return array_map(fn (array $option): string|int|bool => $option['default'], $this->options);
    }
}
