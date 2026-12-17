<x-layouts::site
    :title="$title . ' - ' . config('app.name')"
    :description="$description"
    :alternates="$alternates"
>
    <section class="border-b border-zinc-200/70 dark:border-zinc-800/80">
        <div class="mx-auto max-w-7xl px-4 pt-8 pb-10 sm:px-6 lg:px-8">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('site.home')">{{ __('Home') }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ $title }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <h1 class="mt-8 text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">{{ $title }}</h1>

            @if ($updated)
                <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Last updated: :date', ['date' => $updated]) }}</p>
            @endif
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <article class="tool-prose max-w-3xl">
            @include($contentView, ['contactEmail' => $contactEmail])
        </article>
    </div>
</x-layouts::site>
