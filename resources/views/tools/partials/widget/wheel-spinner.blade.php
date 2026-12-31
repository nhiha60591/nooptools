<div class="grid lg:grid-cols-5">
    <div class="flex flex-col items-center gap-6 px-4 py-8 sm:px-6 lg:col-span-3">
        <div class="relative w-full max-w-md">
            <span class="absolute -top-2 left-1/2 z-10 h-0 w-0 -translate-x-1/2 border-x-[14px] border-t-[24px] border-x-transparent border-t-zinc-900 drop-shadow dark:border-t-white" aria-hidden="true"></span>
            <button
                type="button"
                class="block w-full cursor-pointer rounded-full focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent disabled:cursor-default"
                aria-label="{{ $labels['spin'] }}"
                x-on:click="tool.spin()"
                x-bind:disabled="tool.isSpinning || tool.entries.length < 2"
            >
                <canvas
                    width="900"
                    height="900"
                    class="block aspect-square w-full rounded-full bg-zinc-100 shadow-lg dark:bg-zinc-800"
                    x-effect="tool.draw($el)"
                    x-bind:style="{ transform: `rotate(${tool.angle}deg)`, transition: `transform ${tool.duration}ms cubic-bezier(0.12, 0.8, 0.12, 1)` }"
                ></canvas>
            </button>
        </div>

        <div class="flex min-h-16 flex-col items-center justify-center text-center" aria-live="polite">
            <template x-if="tool.winner">
                <div class="motion-safe:animate-pop">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $labels['winner'] }}</p>
                    <p class="text-3xl font-semibold tracking-tight break-words text-zinc-900 dark:text-white" dir="auto" x-text="tool.winner"></p>
                </div>
            </template>
            <p class="text-sm text-zinc-500 dark:text-zinc-400" x-show="tool.entries.length < 2 && ! tool.winner">{{ $labels['need_two'] }}</p>
        </div>

        <flux:button variant="primary" icon="arrow-path" x-on:click="tool.spin()" x-bind:disabled="tool.isSpinning || tool.entries.length < 2">{{ $labels['spin'] }}</flux:button>
    </div>

    <div class="flex flex-col gap-4 border-t border-zinc-200/80 p-4 sm:p-6 lg:col-span-2 lg:border-s lg:border-t-0 dark:border-zinc-800">
        <div class="flex flex-1 flex-col">
            <label for="wheel-entries" class="mb-1.5 flex items-baseline justify-between gap-2 text-sm font-medium text-zinc-700 dark:text-zinc-300">
                {{ $labels['entries'] }}
                <span class="text-xs text-zinc-400 tabular-nums dark:text-zinc-500" x-text="tool.entries.length"></span>
            </label>
            <textarea
                id="wheel-entries"
                x-model="tool.text"
                x-bind:disabled="tool.isSpinning"
                rows="12"
                dir="auto"
                autocomplete="off"
                spellcheck="false"
                class="w-full flex-1 resize-y rounded-lg border border-zinc-200 bg-white px-3 py-2.5 text-sm leading-6 text-zinc-800 shadow-xs focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100"
            ></textarea>
        </div>

        <div x-show="tool.history.length > 0" x-cloak>
            <h3 class="mb-1.5 text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $labels['history'] }}</h3>
            <ol class="flex flex-wrap gap-1.5">
                <template x-for="(name, index) in tool.history" x-bind:key="index">
                    <li class="max-w-full truncate rounded-md bg-zinc-100 px-2 py-1 text-xs text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200" dir="auto" x-text="name"></li>
                </template>
            </ol>
        </div>
    </div>
</div>
