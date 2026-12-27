<div class="flex flex-wrap items-center justify-between gap-6 p-4 sm:p-6">
    <div aria-live="polite">
        <h2 class="text-4xl font-semibold tracking-tight text-zinc-900 dark:text-white"><bdi dir="ltr" x-text="tool.chord.symbol"></bdi></h2>
        <ul class="mt-3 flex flex-wrap gap-2" dir="ltr">
            <template x-for="note in tool.chord.notes" x-bind:key="note.degree">
                <li class="min-w-12 rounded-xl border border-zinc-200/80 px-3 py-1.5 text-center dark:border-zinc-700">
                    <span class="block font-semibold text-zinc-900 dark:text-white" x-text="note.name"></span>
                    <span class="block text-xs text-zinc-500 dark:text-zinc-400" x-text="note.degree"></span>
                </li>
            </template>
        </ul>
        <p class="mt-3 text-sm text-amber-700 dark:text-amber-300" x-show="tool.isInversionMissing">{{ $labels['inversion_missing'] }}</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <flux:button variant="primary" icon="play" x-on:click="tool.playTogether()">{{ $labels['play_chord'] }}</flux:button>
        <flux:button icon="musical-note" x-on:click="tool.playOneByOne()">{{ $labels['play_notes'] }}</flux:button>
    </div>
</div>

@include('tools.partials.music.keyboard')
