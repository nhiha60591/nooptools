{{-- Options shown above the tool, bound to "options" of the surrounding Alpine component. --}}
@php
    $numberClasses = 'w-20 rounded-lg border border-zinc-200 bg-white px-2.5 py-1.5 text-sm font-medium text-zinc-800 shadow-xs focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100';
@endphp

@if ($tool->barOptions() !== [])
    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 border-b border-zinc-200/80 bg-zinc-50/70 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-900/60" role="group" aria-label="{{ __('Options') }}">
        <flux:icon.adjustments-horizontal variant="mini" class="size-4 text-zinc-400 max-sm:hidden" />

        @foreach ($tool->barOptions() as $key => $option)
            @php($fieldId = "option-{$key}")

            @if ($option['type'] === 'select')
                <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $tool->optionLabel($key) }}
                    <select id="{{ $fieldId }}" x-model="options.{{ $key }}" class="tool-select">
                        @foreach ($option['choices'] as $choice)
                            <option value="{{ $choice }}">{{ $tool->choiceLabel($choice) }}</option>
                        @endforeach
                    </select>
                </label>
            @elseif ($option['type'] === 'number')
                <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $tool->optionLabel($key) }}
                    <input id="{{ $fieldId }}" type="number" x-model.number="options.{{ $key }}" min="{{ $option['min'] }}" max="{{ $option['max'] }}" step="{{ $option['step'] ?? 1 }}" class="{{ $numberClasses }}" />
                </label>
            @elseif ($option['type'] === 'color')
                <label for="{{ $fieldId }}" class="flex cursor-pointer items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $tool->optionLabel($key) }}
                    <span class="flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white py-1 ps-1 pe-2.5 shadow-xs focus-within:outline-2 focus-within:outline-offset-1 focus-within:outline-accent dark:border-zinc-700 dark:bg-zinc-800">
                        <input
                            id="{{ $fieldId }}"
                            type="color"
                            x-model="options.{{ $key }}"
                            class="size-6 cursor-pointer rounded-md border-0 bg-transparent p-0 [&::-moz-color-swatch]:rounded-md [&::-moz-color-swatch]:border-black/10 [&::-webkit-color-swatch]:rounded-md [&::-webkit-color-swatch]:border [&::-webkit-color-swatch]:border-black/10 [&::-webkit-color-swatch-wrapper]:p-0 dark:[&::-webkit-color-swatch]:border-white/10"
                        />
                        <span class="font-mono text-xs text-zinc-700 uppercase dark:text-zinc-200" x-text="options.{{ $key }}"></span>
                    </span>
                </label>
            @elseif ($option['type'] === 'image')
                {{-- An image picked from disk, kept in the option as a data URL; it never leaves the browser. --}}
                <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                    <label for="{{ $fieldId }}">{{ $tool->optionLabel($key) }}</label>
                    <input id="{{ $fieldId }}" type="file" accept="image/*" class="sr-only" x-ref="option_{{ $key }}" x-on:change="readOptionImage('{{ $key }}', $event)" />
                    <img x-show="options.{{ $key }}" x-cloak x-bind:src="options.{{ $key }}" alt="" class="size-7 rounded-md bg-white object-contain ring-1 ring-black/10 dark:ring-white/10" />
                    <flux:button size="xs" icon="photo" x-on:click="$refs.option_{{ $key }}.click()">{{ __('Open file') }}</flux:button>
                    <flux:tooltip :content="__('Clear')">
                        <flux:button size="xs" variant="ghost" icon="x-mark" x-show="options.{{ $key }}" x-cloak x-on:click="options.{{ $key }} = ''" :aria-label="__('Clear')" />
                    </flux:tooltip>
                </div>
            @elseif ($option['type'] === 'text')
                <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $tool->optionLabel($key) }}
                    <input
                        id="{{ $fieldId }}"
                        type="{{ ($option['secret'] ?? false) ? 'password' : 'text' }}"
                        x-model="options.{{ $key }}"
                        autocomplete="off"
                        spellcheck="false"
                        class="{{ $numberClasses }} w-48"
                    />
                </label>
            @else
                <label for="{{ $fieldId }}" class="flex cursor-pointer items-center gap-2.5 text-sm text-zinc-600 select-none dark:text-zinc-300">
                    <span class="relative inline-flex shrink-0">
                        <input id="{{ $fieldId }}" type="checkbox" role="switch" x-model="options.{{ $key }}" class="peer sr-only" />
                        <span class="h-5 w-9 rounded-full bg-zinc-300 transition peer-checked:bg-indigo-600 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent dark:bg-zinc-700 dark:peer-checked:bg-indigo-500"></span>
                        <span class="absolute start-0.5 top-0.5 size-4 rounded-full bg-white shadow-sm transition peer-checked:translate-x-4 rtl:peer-checked:-translate-x-4"></span>
                    </span>
                    {{ $tool->optionLabel($key) }}
                </label>
            @endif
        @endforeach
    </div>
@endif
