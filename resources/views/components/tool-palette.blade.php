{{-- Quick tool search, opened with Cmd/Ctrl + K or the header search button. --}}
@php
    $registry = app(\App\Tools\ToolRegistry::class);
@endphp

<div
    x-data="toolPalette"
    x-on:open-tool-palette.window="show()"
    x-on:keydown.escape.window="hide()"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-start justify-center p-4 pt-[12vh]"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('Search tools') }}"
>
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-zinc-950/40 backdrop-blur-sm" x-on:click="hide()"></div>

    <div
        x-show="open"
        x-transition:enter="transition duration-150 ease-out"
        x-transition:enter-start="scale-95 opacity-0"
        x-transition:enter-end="scale-100 opacity-100"
        x-trap.noscroll="open"
        class="relative w-full max-w-xl overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl shadow-zinc-950/20 dark:border-zinc-700 dark:bg-zinc-900"
    >
        <div class="flex items-center gap-3 border-b border-zinc-200 px-4 dark:border-zinc-800">
            <flux:icon.magnifying-glass class="size-5 text-zinc-400" />
            <input
                x-ref="search"
                x-model="query"
                x-on:input="active = 0"
                x-on:keydown.arrow-down.prevent="move(1)"
                x-on:keydown.arrow-up.prevent="move(-1)"
                x-on:keydown.enter.prevent="go()"
                type="search"
                class="h-14 w-full border-0 bg-transparent text-base text-zinc-900 placeholder:text-zinc-400 focus:ring-0 focus:outline-none dark:text-white"
                placeholder="{{ __('Search tools…') }}"
                aria-label="{{ __('Search tools') }}"
                aria-controls="tool-palette-results"
                autocomplete="off"
            />
            <kbd class="rounded-md border border-zinc-200 px-1.5 py-0.5 font-sans text-[11px] text-zinc-400 dark:border-zinc-700">Esc</kbd>
        </div>

        <ul id="tool-palette-results" x-ref="list" class="max-h-[min(60vh,26rem)] overflow-y-auto p-2" role="listbox">
            @foreach ($registry->tools() as $tool)
                @php($category = $registry->findCategory($tool->category))

                <li
                    x-show="matches($el)"
                    data-palette-item
                    data-search="{{ mb_strtolower($tool->name().' '.$tool->description().' '.$category->name().' '.$tool->slug) }}"
                    role="option"
                    x-bind:aria-selected="isActive($el)"
                >
                    <a
                        href="{{ route('tools.show', ['tool' => $tool->slug]) }}"
                        x-on:mousemove="activate($el.parentElement)"
                        x-bind:class="isActive($el.parentElement) && 'bg-zinc-100 dark:bg-zinc-800'"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5"
                        tabindex="-1"
                    >
                        <x-category-icon :category="$category" size="sm" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $tool->name() }}</span>
                            <span class="block truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $tool->description() }}</span>
                        </span>
                        <span class="shrink-0 text-xs text-zinc-400 max-sm:hidden">{{ $category->name() }}</span>
                    </a>
                </li>
            @endforeach

            <li x-show="results().length === 0" class="px-3 py-10 text-center text-sm text-zinc-500">
                {{ __('No tools match your search.') }}
            </li>
        </ul>

        <div class="flex items-center gap-4 border-t border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
            <span class="flex items-center gap-1.5"><kbd class="rounded border border-zinc-200 bg-white px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↑</kbd><kbd class="rounded border border-zinc-200 bg-white px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↓</kbd> {{ __('to navigate') }}</span>
            <span class="flex items-center gap-1.5"><kbd class="rounded border border-zinc-200 bg-white px-1 font-sans dark:border-zinc-700 dark:bg-zinc-800">↵</kbd> {{ __('to open') }}</span>
        </div>
    </div>
</div>
