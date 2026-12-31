<?php

namespace App\Tools;

use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;

/**
 * A single public tool, defined in config/tools.php.
 *
 * @phpstan-type ToolOption array{type: 'select'|'toggle'|'number'|'text'|'color'|'image', default: string|int|float|bool, choices?: list<string>, min?: int|float, max?: int|float, step?: int|float, secret?: bool, form?: bool, when?: array<string, list<string>>, max_length?: int, multiline?: bool, currency?: string, inputmode?: string}
 * @phpstan-type ToolExample array{input: string, output: string}
 * @phpstan-type CalculatorExampleLine array{label: string, value: int|float|null, unit: 'money'|'percent'|'count', suffix?: string, tone?: 'positive'|'negative', kind?: 'total'|'fee'|'cost'|'result'}
 * @phpstan-type CalculatorExample array{values: array<string, int|float>, options: array<string, string|int|float|bool>, summary: list<CalculatorExampleLine>, rows: list<CalculatorExampleLine>}
 * @phpstan-type ToolField array{type?: 'number'|'date'|'time', default: int|float|string, min?: int|float, max?: int|float, step?: int|float, unit?: 'money'|'percent'|'count', when?: array<string, list<string>>}
 */
final readonly class Tool
{
    /**
     * @param  array<string, ToolOption>  $options
     * @param  ToolExample|CalculatorExample|null  $example
     * @param  array<string, ToolField>  $fields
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
        public string $layout = 'workspace',
        public array $fields = [],
        public bool $runsOnServer = false,
        public ?string $affiliate = null,
        public bool $isCroppable = false,
    ) {}

    /**
     * Build a tool from its config/tools.php entry.
     *
     * "input" is true (text), false (no input, e.g. generators), "image" (an image file read as a data URL)
     * or "form" (the options marked "form" are shown as a form in the input pane instead of the options bar).
     * "layout" is "workspace" (input and output panes), "calculator" (number fields and a result panel),
     * "currency" (the currency converter's amount, currency pickers and result) or "music" (the tool's own
     * view in tools/partials/music, e.g. a piano keyboard) or "widget" (the same, in tools/partials/widget).
     * "processing" is "browser" (the default) or "server" when the input is uploaded for processing.
     * "crop" shows a crop box over the picked image, kept in the crop_x, crop_y, width and height options.
     * "affiliate" is the key in config/affiliates.php of a product recommended on the tool's page.
     *
     * @param  array{category: string, options?: array<string, ToolOption>, sample?: string|null, input?: bool|'image'|'form', swappable?: bool, preview?: string|null, example?: ToolExample|CalculatorExample|null, layout?: 'workspace'|'calculator'|'currency'|'music'|'widget', fields?: array<string, ToolField>, processing?: 'browser'|'server', affiliate?: string, crop?: bool}  $definition
     */
    public static function fromConfig(string $slug, array $definition): self
    {
        return new self(
            slug: $slug,
            category: $definition['category'],
            options: $definition['options'] ?? [],
            sample: $definition['sample'] ?? null,
            hasInput: ! in_array($definition['input'] ?? true, [false, 'form'], true),
            inputType: match ($definition['input'] ?? true) {
                'image' => 'image',
                'form' => 'form',
                default => 'text',
            },
            isSwappable: $definition['swappable'] ?? false,
            preview: $definition['preview'] ?? null,
            example: $definition['example'] ?? null,
            layout: $definition['layout'] ?? 'workspace',
            fields: $definition['fields'] ?? [],
            runsOnServer: ($definition['processing'] ?? 'browser') === 'server',
            affiliate: $definition['affiliate'] ?? null,
            isCroppable: $definition['crop'] ?? false,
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

    public function isCalculator(): bool
    {
        return $this->layout === 'calculator';
    }

    public function isCurrencyConverter(): bool
    {
        return $this->layout === 'currency';
    }

    /**
     * The recommended product shown on the tool's page, or null when it has none.
     *
     * @return array{name: string, url: string}|null
     */
    public function affiliateOffer(): ?array
    {
        return $this->affiliate === null ? null : config("affiliates.{$this->affiliate}");
    }

    /**
     * Whether the tool has its own view, tools/partials/{layout}/{slug}, instead of a shared layout.
     */
    public function hasOwnView(): bool
    {
        return in_array($this->layout, ['music', 'widget'], true);
    }

    /**
     * Localized label of a calculator field (e.g. "Item price").
     */
    public function fieldLabel(string $key): string
    {
        return __("tools.{$this->slug}.fields.{$key}");
    }

    /**
     * Default value of every calculator field, keyed by field name.
     * A date field may default to "today" and a time field to "now", which the browser fills in.
     *
     * @return array<string, int|float|string>
     */
    public function defaultFields(): array
    {
        return array_map(fn (array $field): int|float|string => $field['default'], $this->fields);
    }

    /**
     * Whether the input pane is a form built from the options marked "form"; the
     * tool then has no text input and runs whenever an option changes.
     */
    public function hasFormInput(): bool
    {
        return $this->inputType === 'form';
    }

    /**
     * Options shown as form fields in the input pane.
     *
     * @return array<string, ToolOption>
     */
    public function formOptions(): array
    {
        return array_filter($this->options, fn (array $option): bool => $option['form'] ?? false);
    }

    /**
     * Options shown in the options bar above the panes.
     *
     * @return array<string, ToolOption>
     */
    public function barOptions(): array
    {
        return array_filter($this->options, fn (array $option): bool => ! ($option['form'] ?? false));
    }

    /**
     * Alpine expression that is true while the option's "when" conditions match,
     * e.g. ["dynamic"].includes(options.type), or null when it is always shown.
     *
     * @param  ToolOption  $option
     */
    public function visibleWhen(array $option): ?string
    {
        if (! isset($option['when'])) {
            return null;
        }

        return collect($option['when'])
            ->map(fn (array $values, string $key): string => json_encode($values).".includes(options.{$key})")
            ->implode(' && ');
    }

    /**
     * Localized help text under a form field, or under one of its choices.
     */
    public function optionHint(string $key, ?string $choice = null): ?string
    {
        return $this->labels()[$choice === null ? "hint_{$key}" : "hint_{$key}_{$choice}"] ?? null;
    }

    /**
     * Localized placeholder of a form field.
     */
    public function optionPlaceholder(string $key): ?string
    {
        return $this->labels()["placeholder_{$key}"] ?? null;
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
     * @return array<string, string|int|float|bool>
     */
    public function defaultOptions(): array
    {
        return array_map(fn (array $option): string|int|float|bool => $option['default'], $this->options);
    }
}
