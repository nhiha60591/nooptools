@props([
    'tool',
    'category',
])

<a
    href="{{ route('tools.show', ['tool' => $tool->slug]) }}"
    {{ $attributes->class('group relative flex flex-col gap-4 rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-500/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-indigo-500/50') }}
>
    <span class="flex items-start justify-between gap-3">
        <x-category-icon :category="$category" />
        <flux:icon.arrow-up-right variant="mini" class="size-4 text-zinc-300 transition duration-200 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-indigo-500 rtl:-scale-x-100 dark:text-zinc-600" />
    </span>
    <span class="min-w-0">
        <span class="block font-semibold tracking-tight text-zinc-900 dark:text-white">{{ $tool->name() }}</span>
        <span class="mt-1 line-clamp-2 block text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">{{ $tool->description() }}</span>
    </span>
</a>
