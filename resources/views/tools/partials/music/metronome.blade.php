<div class="flex flex-col items-center gap-8 px-4 py-10 sm:px-6" x-on:keydown.window="tool.keyDown($event)">
    <div class="flex min-h-6 flex-wrap justify-center gap-3" dir="ltr" aria-hidden="true">
        <template x-for="beat in tool.beats" x-bind:key="beat">
            <span
                class="size-5 rounded-full transition-colors duration-75"
                x-bind:class="tool.currentBeat === beat - 1 ? (beat === 1 ? 'bg-fuchsia-600 dark:bg-fuchsia-400' : 'bg-indigo-500 dark:bg-indigo-400') : 'bg-zinc-200 dark:bg-zinc-700'"
            ></span>
        </template>
    </div>

    <div class="text-center">
        <p class="text-7xl font-semibold tracking-tight text-zinc-900 tabular-nums dark:text-white" x-text="tool.bpm"></p>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">BPM · <span lang="it" x-text="tool.tempoName"></span></p>
    </div>

    <div class="flex w-full max-w-lg items-center gap-3" dir="ltr">
        <flux:button icon="minus" x-on:click="tool.setBpm(tool.bpm - 1)" :aria-label="$labels['slower']" />
        <input
            type="range"
            min="30"
            max="250"
            aria-label="{{ $labels['tempo'] }}"
            class="w-full cursor-pointer accent-indigo-600 dark:accent-indigo-400"
            x-bind:value="tool.bpm"
            x-on:input="tool.setBpm($event.target.value)"
        />
        <flux:button icon="plus" x-on:click="tool.setBpm(tool.bpm + 1)" :aria-label="$labels['faster']" />
    </div>

    <div class="flex flex-wrap justify-center gap-3">
        <flux:button variant="primary" x-on:click="tool.toggle()">
            <span class="flex items-center gap-1.5" x-show="! tool.isPlaying">
                <flux:icon.play variant="micro" />
                {{ $labels['start'] }}
            </span>
            <span class="flex items-center gap-1.5" x-show="tool.isPlaying">
                <flux:icon.stop variant="micro" />
                {{ $labels['stop'] }}
            </span>
        </flux:button>
        <flux:button icon="hand-raised" x-on:click="tool.tap()">{{ $labels['tap'] }}</flux:button>
    </div>
</div>
