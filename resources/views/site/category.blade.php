<x-layouts::site
    :title="$category->name() . ' - ' . config('app.name')"
    :description="$category->description()"
    :alternates="$alternates"
>
    <section class="relative isolate overflow-hidden border-b border-zinc-200/70 dark:border-zinc-800/80">
        <div class="bg-grid absolute inset-0 -z-10 text-zinc-900 dark:text-white" aria-hidden="true"></div>

        <div class="mx-auto max-w-7xl px-4 pt-8 pb-12 sm:px-6 lg:px-8">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('site.home')">{{ __('Home') }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ $category->name() }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <div class="mt-8 flex items-start gap-5">
                <x-category-icon :category="$category" size="lg" />
                <div class="max-w-3xl">
                    <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">{{ $category->name() }}</h1>
                    <p class="mt-2 text-base leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $category->description() }}</p>
                    <p class="mt-3 text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ trans_choice(':count tool|:count tools', $tools->count()) }}</p>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto mt-10 grid max-w-7xl gap-4 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-3 lg:px-8">
        @foreach ($tools as $tool)
            <x-tool-card :tool="$tool" :category="$category" class="motion-safe:animate-fade-up" style="--stagger: {{ $loop->index }}" />
        @endforeach
    </div>
</x-layouts::site>
