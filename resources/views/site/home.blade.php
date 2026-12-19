@php
    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/#website'),
            'name' => config('app.name'),
            'alternateName' => config('app.alternate_names'),
            'url' => route('site.home'),
            'description' => __('Count words, convert colors and dates, tidy up text and more, right in your browser. Fast, free and private.'),
            'inLanguage' => app()->getLocale(),
            'publisher' => ['@id' => url('/#organization')],
        ],
        array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/#organization'),
            'name' => config('app.name'),
            'alternateName' => config('app.alternate_names'),
            'url' => url('/'),
            'logo' => asset('icon-512.png'),
            'description' => __('Free online tools for everyone'),
            'email' => config('app.contact_email'),
            'sameAs' => config('app.profiles'),
        ]),
    ];
@endphp

<x-layouts::site
    :title="config('app.name') . ' - ' . __('Free online tools for everyone')"
    :description="__('Count words, convert colors and dates, tidy up text and more, right in your browser. Fast, free and private.')"
    :alternates="$alternates"
    :json-ld="$jsonLd"
>
    <div x-data="toolSearch">
        <section class="relative isolate overflow-hidden border-b border-zinc-200/70 dark:border-zinc-800/80">
            <div class="bg-grid absolute inset-0 -z-10 text-zinc-900 dark:text-white" aria-hidden="true"></div>
            <div class="absolute -top-48 left-1/2 -z-10 h-[32rem] w-[64rem] max-w-[200vw] -translate-x-1/2 rounded-full bg-gradient-to-tr motion-safe:animate-drift from-indigo-400/30 via-violet-400/25 to-fuchsia-300/20 blur-3xl dark:from-indigo-600/25 dark:via-violet-600/20 dark:to-fuchsia-500/10" aria-hidden="true"></div>

            <div class="mx-auto max-w-3xl px-4 pt-16 pb-14 text-center sm:px-6 sm:pt-24 sm:pb-20">
                <span class="inline-flex items-center gap-2 rounded-full border motion-safe:animate-fade-down border-indigo-200/80 bg-white/70 px-3 py-1 text-xs font-medium text-indigo-700 shadow-xs backdrop-blur dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300">
                    <flux:icon.shield-check variant="micro" />
                    {{ __('Runs 100% in your browser') }}
                    <span class="text-indigo-300 dark:text-indigo-500/60" aria-hidden="true">•</span>
                    {{ __('No sign-up') }}
                </span>

                <h1 class="mt-6 text-4xl font-semibold tracking-tight text-balance text-zinc-900 sm:text-6xl dark:text-white">
                    {{ __('Free online tools for everyone') }}
                </h1>

                <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-pretty text-zinc-600 sm:text-lg dark:text-zinc-400">
                    {{ __('Count words, convert colors and dates, tidy up text and more, right in your browser. Fast, free and private.') }}
                </p>

                <div class="relative mx-auto mt-9 max-w-xl motion-safe:animate-fade-up" style="--stagger: 2">
                    <flux:icon.magnifying-glass class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-zinc-400" />
                    <input
                        type="search"
                        x-model="query"
                        placeholder="{{ __('Search tools…') }}"
                        aria-label="{{ __('Search tools') }}"
                        class="h-14 w-full rounded-2xl border border-zinc-200 bg-white ps-12 pe-4 text-base text-zinc-900 shadow-lg shadow-zinc-900/5 transition placeholder:text-zinc-400 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/15 focus:outline-none dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:shadow-black/20 dark:focus:border-indigo-500"
                    />
                </div>

                <nav class="mt-8 flex flex-wrap justify-center gap-2" aria-label="{{ __('Categories') }}">
                    @foreach ($categories as $category)
                        <a
                            href="#category-{{ $category->slug }}"
                            style="--stagger: {{ $loop->index + 4 }}"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white/80 py-1 ps-1 pe-3 text-sm font-medium text-zinc-700 shadow-xs backdrop-blur transition hover:-translate-y-0.5 motion-safe:animate-fade-up hover:border-zinc-300 hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-900/80 dark:text-zinc-300 dark:hover:border-zinc-700 dark:hover:text-white"
                        >
                            <x-category-icon :category="$category" size="sm" class="!size-6 !rounded-full" />
                            {{ $category->name() }}
                            <span class="text-xs text-zinc-400">{{ $registry->inCategory($category->slug)->count() }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @foreach ($categories as $category)
                @php($tools = $registry->inCategory($category->slug))

                <section
                    class="scroll-mt-24 pt-16"
                    id="category-{{ $category->slug }}"
                    aria-labelledby="category-{{ $category->slug }}-heading"
                    x-show="{{ \Illuminate\Support\Js::from($tools->map(fn ($tool) => $tool->name().' '.$tool->description())->values()) }}.some((text) => matches(text))"
                >
                    <div class="reveal flex flex-wrap items-end justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <x-category-icon :category="$category" />
                            <div>
                                <h2 id="category-{{ $category->slug }}-heading" class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-white">{{ $category->name() }}</h2>
                                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $category->description() }}</p>
                            </div>
                        </div>
                        <a href="{{ route('site.category', ['category' => $category->slug]) }}" class="group inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">
                            {{ __('View all') }}
                            <flux:icon.arrow-right variant="micro" class="transition group-hover:translate-x-0.5 rtl:-scale-x-100" />
                        </a>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($tools as $tool)
                            <x-tool-card
                                :tool="$tool"
                                :category="$category"
                                class="reveal"
                                x-show="matches({{ \Illuminate\Support\Js::from($tool->name().' '.$tool->description()) }})"
                            />
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div
                x-show="{{ \Illuminate\Support\Js::from($registry->tools()->map(fn ($tool) => $tool->name().' '.$tool->description())->values()) }}.every((text) => ! matches(text))"
                x-cloak
                class="mt-16 rounded-2xl border border-dashed motion-safe:animate-fade-up border-zinc-300 px-6 py-16 text-center dark:border-zinc-700"
            >
                <flux:icon.magnifying-glass class="mx-auto size-8 text-zinc-300 dark:text-zinc-600" />
                <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">{{ __('No tools match your search.') }}</p>
            </div>
        </div>
    </div>
</x-layouts::site>
