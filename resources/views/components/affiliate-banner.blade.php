@props(['affiliate'])

{{-- Banner for the piano course in config/affiliates.php. The whole banner is one link that opens in a new tab. --}}
<aside {{ $attributes }}>
    <a
        href="{{ $affiliate['url'] }}"
        target="_blank"
        rel="sponsored noopener"
        class="group flex flex-wrap items-center gap-x-6 gap-y-4 rounded-2xl border border-fuchsia-200/70 bg-gradient-to-r from-fuchsia-50 via-violet-50 to-indigo-50 p-5 transition hover:border-fuchsia-300 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:p-6 dark:border-fuchsia-500/20 dark:from-fuchsia-500/10 dark:via-violet-500/10 dark:to-indigo-500/10 dark:hover:border-fuchsia-500/40"
    >
        <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-fuchsia-600 text-white max-sm:hidden" aria-hidden="true">
            <flux:icon.musical-note />
        </span>
        <span class="min-w-0 flex-1 basis-64">
            <span class="block text-lg font-semibold tracking-tight text-zinc-900 dark:text-white">{{ __('Want to learn piano step by step?') }}</span>
            <span class="mt-1 block text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">{{ __(':name is an online video course for adult beginners. You start with chords and rhythm, and learn to read music as you go.', ['name' => $affiliate['name']]) }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 rounded-lg bg-fuchsia-700 px-4 py-2 text-sm font-semibold text-white transition group-hover:bg-fuchsia-800">
            {{ __('See the course') }}
            <flux:icon.arrow-top-right-on-square variant="micro" aria-hidden="true" />
            <span class="sr-only">{{ __('(opens in a new tab)') }}</span>
        </span>
    </a>
    <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Affiliate link: we may earn a commission if you buy.') }}</p>
</aside>
