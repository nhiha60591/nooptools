{{-- Connects a MIDI keyboard; hidden in browsers without Web MIDI. --}}
<div class="flex flex-wrap items-center gap-3" x-show="tool.canUseMidi">
    <flux:button size="sm" icon="musical-note" x-on:click="tool.connect()">{{ $labels['connect_midi'] }}</flux:button>
    <span class="text-sm text-zinc-500 dark:text-zinc-400" role="status" x-text="tool.midiMessage"></span>
</div>
