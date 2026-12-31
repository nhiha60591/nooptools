@props(['affiliate'])

{{-- Text link to the piano course in config/affiliates.php; opens in a new tab. --}}
<div {{ $attributes }}>
    <p class="mb-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Affiliate link: we may earn a commission if you buy.') }}</p>
    <a
        href="{{ $affiliate['url'] }}"
        target="_blank"
        rel="sponsored noopener"
        class="inline-flex items-center gap-1.5 font-medium text-indigo-600 underline underline-offset-4 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300"
    >
        {{ __('Learn piano with the :name course', ['name' => $affiliate['name']]) }}
        <flux:icon.arrow-top-right-on-square variant="micro" aria-hidden="true" />
        <span class="sr-only">{{ __('(opens in a new tab)') }}</span>
    </a>
</div>
