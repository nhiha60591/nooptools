<div
    x-on:keydown.window="tool.keyDown($event)"
    x-on:keyup.window="tool.keyUp($event)"
    x-on:blur.window="tool.releaseAll()"
>
    <div class="flex flex-wrap items-center justify-between gap-4 p-4 sm:p-6">
        <div class="min-w-0">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $labels['playing'] }}</p>
            <p class="mt-1 min-h-9 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white" dir="ltr" x-text="tool.heldChord || tool.heldNames || '–'"></p>
            <p class="min-h-5 text-sm text-zinc-500 dark:text-zinc-400" dir="ltr" x-text="tool.heldChord ? tool.heldNames : ''"></p>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400" x-show="options.show_keys">
                {{ $labels['octave'] }}
                <flux:button size="sm" icon="minus" x-on:click="tool.shift(-1)" :aria-label="$labels['octave_down']" />
                <span class="w-8 text-center font-semibold text-zinc-900 dark:text-white" x-text="tool.octaveName"></span>
                <flux:button size="sm" icon="plus" x-on:click="tool.shift(1)" :aria-label="$labels['octave_up']" />
            </div>
            @include('tools.partials.music.midi')
        </div>
    </div>

    @include('tools.partials.music.keyboard')
</div>
