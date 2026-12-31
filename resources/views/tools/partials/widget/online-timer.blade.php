@php
    $numberClasses = 'w-20 rounded-lg border border-zinc-200 bg-white px-2 py-2 text-center text-lg font-semibold text-zinc-800 shadow-xs tabular-nums focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100';
    $fieldLabelClasses = 'flex flex-col items-center gap-1.5 text-xs font-medium text-zinc-500 dark:text-zinc-400';
@endphp

<div class="flex flex-col items-center gap-8 px-4 py-10 sm:px-6" x-on:keydown.window="tool.keyDown($event)">
    <div class="w-full max-w-lg text-center">
        <p class="mb-2 text-sm font-medium text-zinc-500 dark:text-zinc-400" x-show="tool.mode === 'pomodoro'" x-cloak>
            <span x-text="tool.phaseName"></span> · {{ $labels['sessions'] }}: <span class="tabular-nums" x-text="tool.sessions"></span>
        </p>
        <p
            role="timer"
            dir="ltr"
            class="text-6xl font-semibold tracking-tight tabular-nums sm:text-8xl"
            x-bind:class="tool.isFinished ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-900 dark:text-white'"
            x-text="tool.display"
        ></p>
        <div class="mt-6 h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800" x-show="tool.mode !== 'stopwatch'" aria-hidden="true">
            <div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-400" x-bind:style="{ width: `${tool.progress * 100}%` }"></div>
        </div>
        <p class="mt-4 min-h-5 text-sm font-medium text-emerald-700 dark:text-emerald-300" role="status" x-text="tool.isFinished ? {{ \Illuminate\Support\Js::from($labels['finished']) }} : ''"></p>
    </div>

    <div class="flex flex-wrap justify-center gap-3">
        <flux:button variant="primary" x-on:click="tool.toggle()">
            <span class="flex items-center gap-1.5" x-show="! tool.isRunning">
                <flux:icon.play variant="micro" />
                {{ $labels['start'] }}
            </span>
            <span class="flex items-center gap-1.5" x-show="tool.isRunning" x-cloak>
                <flux:icon.pause variant="micro" />
                {{ $labels['pause'] }}
            </span>
        </flux:button>
        <flux:button icon="flag" x-show="tool.mode === 'stopwatch'" x-cloak x-on:click="tool.lap()" x-bind:disabled="! tool.isRunning">{{ $labels['lap'] }}</flux:button>
        <flux:button icon="forward" x-show="tool.mode === 'pomodoro'" x-cloak x-on:click="tool.advance(true)">{{ $labels['skip'] }}</flux:button>
        <flux:button icon="arrow-path" x-on:click="tool.reset()">{{ __('Reset') }}</flux:button>
    </div>

    <div class="flex flex-col items-center gap-5" x-show="tool.mode === 'countdown' && ! tool.isStarted">
        <div class="flex gap-3">
            @foreach (['hours' => 99, 'minutes' => 999, 'seconds' => 999] as $part => $max)
                <label class="{{ $fieldLabelClasses }}">
                    {{ $labels[$part] }}
                    <input type="number" inputmode="numeric" min="0" max="{{ $max }}" x-model.number="tool.{{ $part }}" class="{{ $numberClasses }}" />
                </label>
            @endforeach
        </div>
        <div class="flex flex-wrap justify-center gap-2" role="group" aria-label="{{ $labels['minutes'] }}">
            @foreach ([1, 3, 5, 10, 15, 30, 45, 60] as $preset)
                <flux:button size="sm" variant="ghost" x-on:click="tool.setMinutes({{ $preset }})" aria-label="{{ $labels['minutes'] }}: {{ $preset }}">{{ $preset }}</flux:button>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap justify-center gap-3" x-show="tool.mode === 'pomodoro' && ! tool.isStarted" x-cloak>
        @foreach (['focus', 'short_break', 'long_break'] as $phase)
            <label class="{{ $fieldLabelClasses }}">
                {{ $labels[$phase] }} ({{ $labels['minutes_short'] }})
                <input type="number" inputmode="numeric" min="1" max="600" x-model.number="tool.lengths.{{ $phase }}" class="{{ $numberClasses }}" />
            </label>
        @endforeach
    </div>

    <table class="w-full max-w-md text-sm" x-show="tool.laps.length > 0" x-cloak>
        <thead>
            <tr class="text-xs text-zinc-500 dark:text-zinc-400">
                <th class="py-2 text-start font-semibold">{{ $labels['lap'] }}</th>
                <th class="py-2 text-end font-semibold">{{ $labels['lap_time'] }}</th>
                <th class="py-2 text-end font-semibold">{{ $labels['total_time'] }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-200/80 text-zinc-800 tabular-nums dark:divide-zinc-800 dark:text-zinc-200">
            <template x-for="lap in tool.laps" x-bind:key="lap.number">
                <tr>
                    <td class="py-2" x-text="lap.number"></td>
                    <td class="py-2 text-end" x-text="lap.split"></td>
                    <td class="py-2 text-end" x-text="lap.total"></td>
                </tr>
            </template>
        </tbody>
    </table>
</div>
