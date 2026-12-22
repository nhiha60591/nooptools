@props(['tool'])

{{--
    A calculator tool's worked example from config/tools.php ("example": values, options,
    summary and rows), drawn like the calculator itself. Only divs, spans and a dl,
    so the .tool-prose list and paragraph styles do not apply inside.
--}}
@if ($tool->isCalculator() && isset($tool->example['rows']))
    @php
        $locale = app()->getLocale();
        $labels = $tool->labels();

        $format = function (array $line) use ($locale): string {
            if ($line['value'] === null) {
                return '—';
            }

            $text = match ($line['unit']) {
                'percent' => \Illuminate\Support\Number::percentage($line['value'], maxPrecision: 2, locale: $locale),
                'count' => \Illuminate\Support\Number::format($line['value'], maxPrecision: 2, locale: $locale),
                default => \Illuminate\Support\Number::format($line['value'], precision: 2, locale: $locale),
            };

            return str_replace('-', '−', (string) $text);
        };

        $label = fn (array $line): string => ($labels[$line['label']] ?? $line['label']).(isset($line['suffix']) ? " ({$line['suffix']})" : '');

        $optionValue = function (string $key, string|int|float|bool $value) use ($tool, $locale): ?string {
            $option = $tool->options[$key] ?? null;

            return match ($option['type'] ?? null) {
                'select' => $tool->choiceLabel((string) $value),
                'number' => \Illuminate\Support\Number::format($value, maxPrecision: 2, locale: $locale),
                'toggle' => $value ? '✓' : null,
                default => null,
            };
        };

        $toneClasses = [
            'positive' => 'border-emerald-200 bg-emerald-50/70 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300',
            'negative' => 'border-red-200 bg-red-50/70 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300',
            'neutral' => 'border-zinc-200/80 bg-zinc-50/70 text-zinc-900 dark:border-zinc-800 dark:bg-zinc-950/30 dark:text-white',
        ];

        $cardClasses = 'min-w-0 overflow-hidden rounded-2xl border border-zinc-200/80 bg-white dark:border-zinc-800 dark:bg-zinc-900';
        $captionClasses = 'flex items-center gap-2 border-b border-zinc-200/80 px-4 py-2 text-xs font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-400';
    @endphp

    <div {{ $attributes->class('tool-example grid gap-4 text-sm not-italic xl:grid-cols-5') }}>
        <div class="{{ $cardClasses }} xl:col-span-2">
            <div class="{{ $captionClasses }}">
                <flux:icon.calculator variant="micro" />
                {{ __('Your numbers') }}
            </div>
            <dl class="divide-y divide-zinc-200/70 dark:divide-zinc-800">
                @foreach ($tool->example['values'] as $key => $value)
                    <div class="flex items-baseline justify-between gap-4 px-4 py-2.5">
                        <dt class="text-zinc-600 dark:text-zinc-400">{{ $tool->fieldLabel($key) }}</dt>
                        <dd class="font-semibold text-zinc-900 tabular-nums dark:text-white">{{ $format(['value' => $value, 'unit' => $tool->fields[$key]['unit'] ?? 'money']) }}</dd>
                    </div>
                @endforeach
                @foreach ($tool->example['options'] as $key => $value)
                    @php($shown = $optionValue($key, $value))
                    @if ($shown !== null)
                        <div class="flex items-baseline justify-between gap-4 bg-zinc-50/70 px-4 py-2 text-xs dark:bg-zinc-900/60">
                            <dt class="text-zinc-500 dark:text-zinc-400">{{ $tool->optionLabel($key) }}</dt>
                            <dd class="text-end font-medium text-zinc-700 dark:text-zinc-300">{{ $shown }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        </div>

        <div class="{{ $cardClasses }} xl:col-span-3">
            <div class="{{ $captionClasses }}">
                <span class="size-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                {{ __('Result') }}
            </div>
            <div class="space-y-4 p-4">
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($tool->example['summary'] as $line)
                        <div class="rounded-xl border px-3 py-2.5 {{ $toneClasses[$line['tone'] ?? 'neutral'] }}">
                            <span class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ $label($line) }}</span>
                            <span class="mt-0.5 block text-lg font-semibold tracking-tight tabular-nums">{{ $format($line) }}</span>
                        </div>
                    @endforeach
                </div>

                <dl class="divide-y divide-zinc-200/70 rounded-xl border border-zinc-200/80 dark:divide-zinc-800 dark:border-zinc-800">
                    @foreach ($tool->example['rows'] as $line)
                        @php($emphasis = in_array($line['kind'] ?? null, ['total', 'result'], true))
                        <div @class(['flex items-baseline justify-between gap-4 px-4 py-2', 'bg-zinc-50 dark:bg-zinc-950/30' => ($line['kind'] ?? null) === 'result'])>
                            <dt @class(['font-semibold text-zinc-800 dark:text-zinc-100' => $emphasis, 'text-zinc-600 dark:text-zinc-400' => ! $emphasis])>{{ $label($line) }}</dt>
                            <dd @class([
                                'tabular-nums',
                                'font-semibold text-zinc-900 dark:text-white' => $emphasis,
                                'text-red-600 dark:text-red-400' => ($line['kind'] ?? null) === 'fee',
                                'text-zinc-600 dark:text-zinc-400' => ($line['kind'] ?? null) === 'cost',
                            ])>{{ $format($line) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
@endif
