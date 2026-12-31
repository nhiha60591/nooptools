{{--
    Calculator layout (config/tools.php "layout" => "calculator"): number fields and
    settings on one side, the result the tool module's calculate() returns on the other.
--}}
@php
    $calculator = [
        'slug' => $tool->slug,
        'locale' => $locale,
        'fields' => $tool->defaultFields(),
        'options' => $tool->defaultOptions(),
        'labels' => $tool->labels(),
    ];

    $controlClasses = 'w-full rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-800 shadow-xs tabular-nums focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100';

    /** JS condition that shows a field only while its "when" options match. */
    $visibleWhen = fn (array $field): ?string => isset($field['when'])
        ? collect($field['when'])->map(fn (array $values, string $option): string => json_encode($values).".includes(options.{$option})")->implode(' && ')
        : null;
@endphp

<div
    style="--stagger: 2"
    class="grid gap-6 motion-safe:animate-fade-up lg:grid-cols-5"
    x-data="toolCalculator({{ \Illuminate\Support\Js::from($calculator) }})"
    data-tool="{{ $tool->slug }}"
>
    <form class="flex flex-col overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xl shadow-zinc-900/[0.04] lg:col-span-2 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20" x-on:submit.prevent>
        <div class="{{ $paneHeaderClasses }}">
            <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                <flux:icon.calculator variant="mini" class="size-4 text-zinc-400" />
                {{ __('Your numbers') }}
            </h2>
            <flux:button size="xs" variant="ghost" icon="arrow-path" x-on:click="reset()">{{ __('Reset') }}</flux:button>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            @foreach ($tool->fields as $key => $field)
                @php($condition = $visibleWhen($field))
                <div @if ($condition) x-show="{{ $condition }}" x-cloak @endif>
                    <label for="field-{{ $key }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->fieldLabel($key) }}</label>
                    <div class="relative">
                        @if (($field['type'] ?? 'number') === 'date')
                            <input id="field-{{ $key }}" type="date" x-model="values.{{ $key }}" min="1000-01-01" max="9999-12-31" class="{{ $controlClasses }} py-2.5 text-lg font-semibold" />
                        @elseif (($field['type'] ?? 'number') === 'time')
                            <input id="field-{{ $key }}" type="time" x-model="values.{{ $key }}" class="{{ $controlClasses }} py-2.5 text-lg font-semibold" />
                        @else
                        <input
                            id="field-{{ $key }}"
                            type="number"
                            inputmode="decimal"
                            x-model="values.{{ $key }}"
                            min="{{ $field['min'] ?? 0 }}"
                            @isset($field['max']) max="{{ $field['max'] }}" @endisset
                            step="{{ $field['step'] ?? 0.01 }}"
                            @class([$controlClasses, 'py-2.5 text-lg font-semibold', 'pe-9' => ($field['unit'] ?? 'money') === 'percent'])
                        />
                        @endif
                        @if (($field['unit'] ?? 'money') === 'percent')
                            <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-sm font-medium text-zinc-400" aria-hidden="true">%</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($tool->options !== [])
            <div class="space-y-4 border-t border-zinc-200/80 bg-zinc-50/70 p-4 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900/60" role="group" aria-label="{{ __('Settings') }}">
                <h3 class="flex items-center gap-2 text-xs font-semibold tracking-wide text-zinc-500 uppercase dark:text-zinc-400">
                    <flux:icon.adjustments-horizontal variant="micro" />
                    {{ __('Settings') }}
                </h3>

                @foreach ($tool->options as $key => $option)
                    @php($fieldId = "option-{$key}")

                    @if ($option['type'] === 'select')
                        <label for="{{ $fieldId }}" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            <span class="mb-1.5 block">{{ $tool->optionLabel($key) }}</span>
                            <select id="{{ $fieldId }}" x-model="options.{{ $key }}" class="tool-select w-full py-2">
                                @foreach ($option['choices'] as $choice)
                                    <option value="{{ $choice }}">{{ $tool->choiceLabel($choice) }}</option>
                                @endforeach
                            </select>
                        </label>
                    @elseif ($option['type'] === 'number')
                        <label for="{{ $fieldId }}" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            <span class="mb-1.5 block">{{ $tool->optionLabel($key) }}</span>
                            <input id="{{ $fieldId }}" type="number" inputmode="decimal" x-model.number="options.{{ $key }}" min="{{ $option['min'] }}" max="{{ $option['max'] }}" step="{{ $option['step'] ?? 1 }}" class="{{ $controlClasses }}" />
                        </label>
                    @elseif ($option['type'] === 'toggle')
                        <label for="{{ $fieldId }}" class="flex cursor-pointer items-center justify-between gap-3 text-sm font-medium text-zinc-700 select-none dark:text-zinc-300">
                            {{ $tool->optionLabel($key) }}
                            <span class="relative inline-flex shrink-0">
                                <input id="{{ $fieldId }}" type="checkbox" role="switch" x-model="options.{{ $key }}" class="peer sr-only" />
                                <span class="h-5 w-9 rounded-full bg-zinc-300 transition peer-checked:bg-indigo-600 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent dark:bg-zinc-700 dark:peer-checked:bg-indigo-500"></span>
                                <span class="absolute start-0.5 top-0.5 size-4 rounded-full bg-white shadow-sm transition peer-checked:translate-x-4 rtl:peer-checked:-translate-x-4"></span>
                            </span>
                        </label>
                    @endif
                @endforeach
            </div>
        @endif
    </form>

    <section class="flex flex-col overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xl shadow-zinc-900/[0.04] lg:col-span-3 dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20" aria-labelledby="calculator-result-heading">
        <div class="{{ $paneHeaderClasses }}">
            <h2 id="calculator-result-heading" class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                <span
                    class="size-2 rounded-full transition"
                    x-bind:class="error ? 'bg-red-500' : (result ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600')"
                    aria-hidden="true"
                ></span>
                {{ __('Result') }}
            </h2>
            <flux:button size="xs" variant="primary" x-on:click="copy()">
                <span class="flex items-center gap-1" x-show="! copied">
                    <flux:icon.clipboard-document variant="micro" />
                    {{ __('Copy') }}
                </span>
                <span class="flex items-center gap-1 motion-safe:animate-pop" x-show="copied" x-cloak>
                    <flux:icon.check variant="micro" />
                    {{ __('Copied!') }}
                </span>
            </flux:button>
        </div>

        <div class="flex-1 space-y-6 p-4 sm:p-5" aria-live="polite">
            <p x-show="loading" class="text-sm text-zinc-400 motion-safe:animate-pulse">{{ __('Loading…') }}</p>

            <p x-show="error" x-cloak class="flex items-start gap-2 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-300">
                <flux:icon.exclamation-triangle variant="micro" class="mt-0.5 shrink-0" />
                <span x-text="error"></span>
            </p>

            <template x-if="result">
                <div class="space-y-6">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <template x-for="(item, index) in result.summary" x-bind:key="index">
                            <div
                                class="rounded-xl border p-4 transition-colors"
                                x-bind:class="{
                                    'border-emerald-200 bg-emerald-50/70 dark:border-emerald-500/20 dark:bg-emerald-500/10': item.tone === 'positive',
                                    'border-red-200 bg-red-50/70 dark:border-red-500/20 dark:bg-red-500/10': item.tone === 'negative',
                                    'border-zinc-200/80 bg-zinc-50/70 dark:border-zinc-800 dark:bg-zinc-950/30': ! item.tone || item.tone === 'neutral',
                                }"
                            >
                                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400" x-text="item.label"></p>
                                <p
                                    class="mt-1 text-2xl font-semibold tracking-tight tabular-nums"
                                    x-bind:class="{
                                        'text-emerald-700 dark:text-emerald-300': item.tone === 'positive',
                                        'text-red-700 dark:text-red-300': item.tone === 'negative',
                                        'text-zinc-900 dark:text-white': ! item.tone || item.tone === 'neutral',
                                    }"
                                    x-text="item.value"
                                ></p>
                                <p x-show="item.detail" class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400" x-text="item.detail"></p>
                            </div>
                        </template>
                    </div>

                    <div x-show="result.split?.length">
                        <h3 class="mb-2 text-xs font-semibold tracking-wide text-zinc-500 uppercase dark:text-zinc-400">{{ __('Where the money goes') }}</h3>
                        <div class="flex h-3 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800" role="img" x-bind:aria-label="(result.split ?? []).map((part) => `${part.label}: ${percent(part.share)}`).join(', ')">
                            <template x-for="(part, index) in result.split ?? []" x-bind:key="index">
                                <span
                                    class="h-full transition-[width] duration-300"
                                    x-bind:class="{ 'bg-red-400 dark:bg-red-500': part.tone === 'negative', 'bg-zinc-400 dark:bg-zinc-500': part.tone === 'neutral', 'bg-emerald-500 dark:bg-emerald-400': part.tone === 'positive' }"
                                    x-bind:style="{ width: `${Math.max(part.share, 0)}%` }"
                                ></span>
                            </template>
                        </div>
                        <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-zinc-600 dark:text-zinc-400">
                            <template x-for="(part, index) in result.split ?? []" x-bind:key="index">
                                <li class="flex items-center gap-1.5">
                                    <span class="size-2 rounded-full" x-bind:class="{ 'bg-red-400 dark:bg-red-500': part.tone === 'negative', 'bg-zinc-400 dark:bg-zinc-500': part.tone === 'neutral', 'bg-emerald-500 dark:bg-emerald-400': part.tone === 'positive' }"></span>
                                    <span x-text="part.label"></span>
                                    <span class="font-medium tabular-nums" x-text="percent(part.share)"></span>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-2 text-xs font-semibold tracking-wide text-zinc-500 uppercase dark:text-zinc-400">{{ __('Breakdown') }}</h3>
                        <dl class="divide-y divide-zinc-200/80 rounded-xl border border-zinc-200/80 text-sm dark:divide-zinc-800 dark:border-zinc-800">
                            <template x-for="(row, index) in result.rows" x-bind:key="index">
                                <div class="flex items-baseline justify-between gap-4 px-4 py-2.5" x-bind:class="row.kind === 'result' && 'bg-zinc-50 dark:bg-zinc-950/30'">
                                    <dt x-bind:class="row.kind === 'result' || row.kind === 'total' ? 'font-semibold text-zinc-800 dark:text-zinc-100' : 'text-zinc-600 dark:text-zinc-400'" x-text="row.label"></dt>
                                    <dd
                                        class="tabular-nums"
                                        x-bind:class="{
                                            'font-semibold text-zinc-900 dark:text-white': row.kind === 'total' || row.kind === 'result',
                                            'text-red-600 dark:text-red-400': row.kind === 'fee',
                                            'text-zinc-600 dark:text-zinc-400': row.kind === 'cost',
                                        }"
                                        x-text="row.value"
                                    ></dd>
                                </div>
                            </template>
                        </dl>
                    </div>

                    <p x-show="result.note" class="flex items-start gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                        <flux:icon.information-circle variant="micro" class="mt-px shrink-0" />
                        <span x-text="result.note"></span>
                    </p>
                </div>
            </template>
        </div>

        <div class="flex items-center gap-1.5 border-t border-zinc-200/80 bg-zinc-50/70 px-4 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
            <flux:icon.lock-closed variant="micro" class="text-emerald-500" />
            {{ __('Runs in your browser. Your data is never sent to our servers.') }}
        </div>
    </section>
</div>
