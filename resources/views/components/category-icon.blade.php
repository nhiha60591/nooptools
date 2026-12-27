@props([
    'category',
    'size' => 'md',
])

@php
    /** Full class strings so Tailwind can find them when scanning views. */
    $palette = [
        'violet' => 'bg-violet-50 text-violet-600 ring-violet-200/70 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-200/70 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-200/70 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-200/70 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-200/70 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
        'pink' => 'bg-pink-50 text-pink-600 ring-pink-200/70 dark:bg-pink-500/10 dark:text-pink-300 dark:ring-pink-400/20',
        'teal' => 'bg-teal-50 text-teal-600 ring-teal-200/70 dark:bg-teal-500/10 dark:text-teal-300 dark:ring-teal-400/20',
        'orange' => 'bg-orange-50 text-orange-600 ring-orange-200/70 dark:bg-orange-500/10 dark:text-orange-300 dark:ring-orange-400/20',
        'cyan' => 'bg-cyan-50 text-cyan-600 ring-cyan-200/70 dark:bg-cyan-500/10 dark:text-cyan-300 dark:ring-cyan-400/20',
        'fuchsia' => 'bg-fuchsia-50 text-fuchsia-600 ring-fuchsia-200/70 dark:bg-fuchsia-500/10 dark:text-fuchsia-300 dark:ring-fuchsia-400/20',
        'indigo' => 'bg-indigo-50 text-indigo-600 ring-indigo-200/70 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20',
        'zinc' => 'bg-zinc-100 text-zinc-600 ring-zinc-200/70 dark:bg-zinc-500/10 dark:text-zinc-300 dark:ring-zinc-400/20',
    ];

    $sizes = [
        'sm' => ['box' => 'size-7 rounded-lg', 'icon' => 'size-4'],
        'md' => ['box' => 'size-10 rounded-xl', 'icon' => 'size-5'],
        'lg' => ['box' => 'size-14 rounded-2xl', 'icon' => 'size-7'],
    ];
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center ring-1 ring-inset', $sizes[$size]['box'], $palette[$category->color] ?? $palette['zinc']]) }} aria-hidden="true">
    <flux:icon :icon="$category->icon" class="{{ $sizes[$size]['icon'] }}" />
</span>
