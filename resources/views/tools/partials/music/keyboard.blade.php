{{--
    Piano keyboard drawn from tool.keys (resources/js/lib/piano.js keyboardState).
    Always left to right, like a real piano, and scrolls sideways on small screens.
    Pass 'trails' => true to show tool.trails, notes that rise from the keys.
--}}
<div class="overflow-x-auto border-t border-zinc-200/80 bg-zinc-100/70 p-3 sm:p-4 dark:border-zinc-800 dark:bg-zinc-950/50" dir="ltr">
    @if ($trails ?? false)
        <div
            class="note-trails relative mx-auto h-28 max-w-5xl overflow-hidden"
            aria-hidden="true"
            x-bind:style="{ minWidth: `${tool.keys.filter((key) => ! key.black).length * 2.25}rem` }"
        >
            <template x-for="trail in tool.trails" x-bind:key="trail.id">
                <span
                    class="note-trail"
                    x-bind:class="`is-${trail.kind}`"
                    x-bind:style="{ left: `${trail.left + trail.width * 0.2}%`, width: `${trail.width * 0.6}%` }"
                    x-on:animationend="tool.removeTrail(trail.id)"
                ></span>
            </template>
        </div>
    @endif
    <div
        class="relative mx-auto h-48 max-w-5xl touch-pan-x select-none sm:h-56"
        role="group"
        aria-label="{{ $labels['keyboard'] }}"
        x-bind:style="{ minWidth: `${tool.keys.filter((key) => ! key.black).length * 2.25}rem` }"
        x-on:contextmenu.prevent
    >
        <template x-for="key in tool.keys" x-bind:key="key.midi">
            <button
                type="button"
                class="absolute top-0 flex flex-col items-center justify-end gap-1 rounded-b-lg border pb-2 text-xs font-semibold transition-colors duration-75 focus-visible:z-20 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-accent"
                x-bind:class="[
                    key.black ? 'z-10 h-[62%] border-zinc-950 shadow-md' : 'h-full border-zinc-300 dark:border-zinc-500',
                    {
                        root: 'bg-fuchsia-600 text-white',
                        member: 'bg-indigo-500 text-white',
                        correct: 'bg-emerald-500 text-white',
                        wrong: 'bg-red-500 text-white',
                    }[tool.keyState(key)] ?? (tool.isDown(key.midi)
                        ? (key.black ? 'bg-indigo-500 text-white' : 'bg-indigo-200 text-indigo-900')
                        : (key.black ? 'bg-zinc-900 text-zinc-300' : 'bg-white text-zinc-500')),
                    tool.keyState(key) && tool.isDown(key.midi) ? 'brightness-125' : '',
                ]"
                x-bind:style="{ left: `${key.left}%`, width: `${key.width}%` }"
                x-bind:aria-label="key.name"
                x-on:pointerdown="$event.button === 0 && ($event.target.releasePointerCapture?.($event.pointerId), tool.down(key.midi))"
                x-on:pointerenter="$event.pointerType === 'mouse' && $event.buttons === 1 && tool.down(key.midi)"
                x-on:pointerup="tool.up(key.midi)"
                x-on:pointerleave="tool.up(key.midi)"
                x-on:pointercancel="tool.up(key.midi)"
                x-on:click="$event.detail === 0 && tool.tap(key.midi)"
            >
                <span
                    class="flex size-5 items-center justify-center rounded-full bg-black/10 text-[11px]"
                    x-show="tool.keyBadge(key) !== ''"
                    x-bind:class="key.black && 'bg-white/20'"
                    x-text="tool.keyBadge(key)"
                ></span>
                <span class="text-[11px] leading-none" x-show="tool.keyLabel(key) !== ''" x-text="tool.keyLabel(key)"></span>
            </button>
        </template>
    </div>
</div>
