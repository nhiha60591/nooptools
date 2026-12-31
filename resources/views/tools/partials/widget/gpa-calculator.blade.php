@php
    $controlClasses = 'w-full rounded-lg border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-800 shadow-xs placeholder:font-normal placeholder:text-zinc-400 focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:placeholder:text-zinc-500';
    $columnClasses = 'grid grid-cols-[minmax(0,1fr)_4.5rem_5.5rem_2rem] items-center gap-2 sm:grid-cols-[minmax(0,1fr)_7rem_8rem_2rem] sm:gap-3';
@endphp

<div class="grid lg:grid-cols-3">
    <div class="space-y-3 p-4 sm:p-6 lg:col-span-2">
        <div class="{{ $columnClasses }} text-xs font-semibold text-zinc-500 dark:text-zinc-400" aria-hidden="true">
            <span>{{ $labels['course'] }}</span>
            <span>{{ $labels['credits'] }}</span>
            <span>{{ $labels['grade'] }}</span>
        </div>

        <template x-for="(course, index) in tool.courses" x-bind:key="course.id">
            <div class="{{ $columnClasses }}" role="group" x-bind:aria-label="`{{ $labels['course'] }} ${index + 1}`">
                <input type="text" x-model="course.name" autocomplete="off" x-bind:placeholder="`{{ $labels['course'] }} ${index + 1}`" aria-label="{{ $labels['course'] }}" class="{{ $controlClasses }}" />
                <input type="number" inputmode="decimal" min="0" step="0.5" x-model="course.credits" aria-label="{{ $labels['credits'] }}" class="{{ $controlClasses }} tabular-nums" />
                <select x-show="tool.byLetter" x-model="course.letter" aria-label="{{ $labels['grade'] }}" class="tool-select w-full py-2">
                    <option value="">—</option>
                    <template x-for="letter in tool.letters" x-bind:key="letter">
                        <option x-bind:value="letter" x-text="letter"></option>
                    </template>
                </select>
                <input type="number" inputmode="decimal" min="0" step="0.01" x-show="! tool.byLetter" x-cloak x-model="course.number" aria-label="{{ $labels['grade'] }}" class="{{ $controlClasses }} tabular-nums" />
                <flux:button size="xs" variant="ghost" icon="x-mark" x-on:click="tool.remove(course.id)" :aria-label="$labels['remove']" />
            </div>
        </template>

        <div class="flex flex-wrap gap-2 pt-1">
            <flux:button size="sm" icon="plus" x-on:click="tool.add()">{{ $labels['add'] }}</flux:button>
            <flux:button size="sm" variant="ghost" icon="arrow-path" x-on:click="tool.reset()">{{ __('Reset') }}</flux:button>
        </div>
    </div>

    <div class="flex flex-col items-center justify-center gap-1 border-t border-zinc-200/80 bg-zinc-50/70 p-8 text-center lg:border-s lg:border-t-0 dark:border-zinc-800 dark:bg-zinc-950/30" aria-live="polite">
        <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400" x-text="tool.byLetter ? {{ \Illuminate\Support\Js::from($labels['gpa']) }} : {{ \Illuminate\Support\Js::from($labels['average']) }}"></p>
        <p class="text-6xl font-semibold tracking-tight text-zinc-900 tabular-nums dark:text-white" x-text="tool.averageText"></p>
        <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $labels['total_credits'] }}: <span class="tabular-nums" x-text="tool.creditsText"></span></p>
        <p class="mt-3 max-w-56 text-xs text-zinc-500 dark:text-zinc-400" x-show="tool.result.average === null">{{ $labels['empty'] }}</p>
    </div>
</div>
