{{--
    Form input pane (config/tools.php "input" => "form"): the options marked "form"
    as labelled fields. A select with up to three choices is a segmented control;
    "when" shows a field only while other options match. Values live in the
    workspace's "options", so the tool re-runs on every change.
--}}
@php
    $controlClasses = 'w-full rounded-lg border border-zinc-200 bg-white px-3 py-2.5 text-sm font-medium text-zinc-800 shadow-xs placeholder:font-normal placeholder:text-zinc-400 focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:placeholder:text-zinc-500';
    $hintClasses = 'mt-1.5 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400';
@endphp

<div class="flex min-w-0 flex-col">
    <div class="{{ $paneHeaderClasses }}">
        <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
            <span class="size-2 rounded-full bg-zinc-300 dark:bg-zinc-600" aria-hidden="true"></span>
            {{ __('Input') }}
        </h2>
    </div>

    <form class="flex-1 space-y-5 p-4 sm:p-6" x-on:submit.prevent autocomplete="off">
        @foreach ($tool->formOptions() as $key => $option)
            @php
                $fieldId = "option-{$key}";
                $condition = $tool->visibleWhen($option);
                $hint = $tool->optionHint($key);
            @endphp

            <div @if ($condition) x-show="{{ $condition }}" x-transition.opacity x-cloak @endif>
                @if ($option['type'] === 'select' && count($option['choices']) <= 3)
                    <span id="{{ $fieldId }}-label" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->optionLabel($key) }}</span>
                    <div role="radiogroup" aria-labelledby="{{ $fieldId }}-label" @class(['grid gap-1 rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800', 'grid-cols-2' => count($option['choices']) === 2, 'grid-cols-3' => count($option['choices']) === 3])>
                        @foreach ($option['choices'] as $choice)
                            <label class="cursor-pointer">
                                <input type="radio" name="{{ $fieldId }}" value="{{ $choice }}" x-model="options.{{ $key }}" class="peer sr-only" />
                                <span class="block rounded-lg px-3 py-2 text-center text-sm font-medium text-zinc-600 transition peer-checked:bg-white peer-checked:text-zinc-900 peer-checked:shadow-sm peer-focus-visible:outline-2 peer-focus-visible:outline-accent hover:text-zinc-900 dark:text-zinc-300 dark:peer-checked:bg-zinc-700 dark:peer-checked:text-white dark:hover:text-white">
                                    {{ $tool->choiceLabel($choice) }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @foreach ($option['choices'] as $choice)
                        @if ($choiceHint = $tool->optionHint($key, $choice))
                            <p class="{{ $hintClasses }}" x-show="options.{{ $key }} === {{ \Illuminate\Support\Js::from($choice) }}" @unless ($choice === $option['default']) x-cloak @endunless>{{ $choiceHint }}</p>
                        @endif
                    @endforeach
                @elseif ($option['type'] === 'select')
                    <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->optionLabel($key) }}</label>
                    <select id="{{ $fieldId }}" x-model="options.{{ $key }}" class="tool-select w-full py-2.5">
                        @foreach ($option['choices'] as $choice)
                            <option value="{{ $choice }}">{{ $tool->choiceLabel($choice) }}</option>
                        @endforeach
                    </select>
                @elseif ($option['type'] === 'number')
                    <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->optionLabel($key) }}</label>
                    <div class="relative">
                        <input
                            id="{{ $fieldId }}"
                            type="number"
                            inputmode="numeric"
                            x-model.number="options.{{ $key }}"
                            min="{{ $option['min'] }}"
                            max="{{ $option['max'] }}"
                            step="{{ $option['step'] ?? 1 }}"
                            @if ($placeholder = $tool->optionPlaceholder($key)) placeholder="{{ $placeholder }}" @endif
                            @class([$controlClasses, 'text-base font-semibold tabular-nums', 'pe-14' => isset($option['currency'])])
                        />
                        @isset($option['currency'])
                            <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-sm font-medium text-zinc-400" aria-hidden="true">{{ $option['currency'] }}</span>
                        @endisset
                    </div>
                    @isset($option['currency'])
                        {{-- The amount as it reads in the page language, e.g. "250.000 ₫". --}}
                        <p
                            class="mt-1.5 text-sm font-medium text-zinc-700 tabular-nums dark:text-zinc-200"
                            x-show="options.{{ $key }} > 0"
                            x-cloak
                            x-text="new Intl.NumberFormat({{ \Illuminate\Support\Js::from($locale) }}, { style: 'currency', currency: {{ \Illuminate\Support\Js::from($option['currency']) }} }).format(options.{{ $key }} || 0)"
                        ></p>
                    @endisset
                @else
                    <div class="mb-1.5 flex items-baseline justify-between gap-2">
                        <label for="{{ $fieldId }}" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->optionLabel($key) }}</label>
                        @isset($option['max_length'])
                            <span class="text-xs text-zinc-400 tabular-nums dark:text-zinc-500" x-text="`${String(options.{{ $key }} ?? '').length}/{{ $option['max_length'] }}`"></span>
                        @endisset
                    </div>
                    @if ($option['multiline'] ?? false)
                        <textarea
                            id="{{ $fieldId }}"
                            x-model="options.{{ $key }}"
                            rows="8"
                            dir="auto"
                            autocomplete="off"
                            autocapitalize="off"
                            spellcheck="false"
                            @if ($placeholder = $tool->optionPlaceholder($key)) placeholder="{{ $placeholder }}" @endif
                            class="{{ $controlClasses }} resize-y font-mono text-[13px] leading-6 font-normal"
                        ></textarea>
                    @else
                    <input
                        id="{{ $fieldId }}"
                        type="text"
                        x-model="options.{{ $key }}"
                        autocomplete="off"
                        spellcheck="false"
                        @isset($option['max_length']) maxlength="{{ $option['max_length'] }}" @endisset
                        @isset($option['inputmode']) inputmode="{{ $option['inputmode'] }}" @endisset
                        @if ($placeholder = $tool->optionPlaceholder($key)) placeholder="{{ $placeholder }}" @endif
                        class="{{ $controlClasses }}"
                    />
                    @endif
                @endif

                @if ($hint)
                    <p class="{{ $hintClasses }}">{{ $hint }}</p>
                @endif
            </div>
        @endforeach
    </form>
</div>
