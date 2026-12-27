<div class="flex flex-wrap items-start justify-between gap-6 p-4 sm:p-6">
    <div class="min-w-0 max-w-full">
        <div class="overflow-x-auto" dir="ltr">
            <table class="text-center text-sm">
                <tbody>
                    <tr class="text-lg font-semibold text-zinc-900 dark:text-white">
                        <th scope="row" class="pe-4 text-start text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $labels['notes'] }}</th>
                        <template x-for="note in tool.scale.notes" x-bind:key="note.midi"><td class="min-w-10 px-2 py-1" x-text="note.name"></td></template>
                    </tr>
                    <tr class="text-zinc-500 dark:text-zinc-400">
                        <th scope="row" class="pe-4 text-start font-medium">{{ $labels['degrees'] }}</th>
                        <template x-for="note in tool.scale.notes" x-bind:key="note.midi"><td class="px-2 py-1" x-text="note.degree"></td></template>
                    </tr>
                    @foreach (['right' => 'right_hand', 'left' => 'left_hand'] as $side => $hand)
                        <tr
                            x-show="tool.scale.hasFingering"
                            x-bind:class="options.hand === '{{ $hand }}' ? 'font-semibold text-indigo-600 dark:text-indigo-300' : 'text-zinc-500 dark:text-zinc-400'"
                        >
                            <th scope="row" class="pe-4 text-start font-medium">{{ $tool->choiceLabel($hand) }}</th>
                            <template x-for="note in tool.scale.notes" x-bind:key="note.midi"><td class="px-2 py-1" x-text="note.{{ $side }}"></td></template>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400" x-text="tool.scale.hasFingering ? @js($labels['finger_numbers']) : @js($labels['no_fingering'])"></p>
    </div>

    <flux:button variant="primary" icon="play" x-on:click="tool.playScale()">{{ $labels['play_scale'] }}</flux:button>
</div>

@include('tools.partials.music.keyboard')
