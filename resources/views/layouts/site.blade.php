@props([
    'title',
    'description',
    'alternates' => [],
    'jsonLd' => [],
    'focused' => false, // Landing pages: a header without menus, search and login.
])

@php
    $locales = config('app.supported_locales');
    $currentLocale = app()->getLocale();
    $categories = app(\App\Tools\ToolRegistry::class)->categories();
@endphp

<!DOCTYPE html>
<html lang="{{ $locales[$currentLocale]['hreflang'] }}" dir="{{ $locales[$currentLocale]['dir'] }}">
    <head>
        <meta charset="utf-8" />
        @include('partials.consent-defaults')
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>{{ $title }}</title>
        <meta name="description" content="{{ $description }}" />

        @if (isset($alternates[$currentLocale]))
            <link rel="canonical" href="{{ $alternates[$currentLocale] }}" />
            @foreach ($alternates as $locale => $url)
                <link rel="alternate" hreflang="{{ $locales[$locale]['hreflang'] }}" href="{{ $url }}" />
            @endforeach
            <link rel="alternate" hreflang="x-default" href="{{ $alternates[array_key_first($locales)] }}" />

            <meta property="og:type" content="website" />
            <meta property="og:title" content="{{ $title }}" />
            <meta property="og:description" content="{{ $description }}" />
            <meta property="og:url" content="{{ $alternates[$currentLocale] }}" />
            <meta property="og:site_name" content="{{ config('app.name') }}" />
            <meta property="og:locale" content="{{ $locales[$currentLocale]['og_locale'] }}" />
            @foreach (array_keys($alternates) as $locale)
                @if ($locale !== $currentLocale)
                    <meta property="og:locale:alternate" content="{{ $locales[$locale]['og_locale'] }}" />
                @endif
            @endforeach
        @endif

        <meta property="og:image" content="{{ asset('og-image.png') }}" />
        <meta property="og:image:type" content="image/png" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:image:alt" content="{{ config('app.name') }}" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="{{ $title }}" />
        <meta name="twitter:description" content="{{ $description }}" />
        <meta name="twitter:image" content="{{ asset('og-image.png') }}" />

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)" />
        <meta name="theme-color" content="#09090b" media="(prefers-color-scheme: dark)" />

        @foreach ($jsonLd as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endforeach

        @fonts

        @vite(['resources/css/app.css', 'resources/js/site.js'])
        @livewireStyles
        @fluxAppearance
    </head>
    <body class="flex min-h-screen flex-col bg-white text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-3 focus:py-2 focus:shadow-lg dark:focus:bg-zinc-800">
            {{ __('Skip to content') }}
        </a>

        <header class="site-header sticky top-0 z-40 border-b border-zinc-200/70 bg-white/80 backdrop-blur-xl supports-[backdrop-filter]:bg-white/70 dark:border-zinc-800/80 dark:bg-zinc-950/70">
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('site.home') }}" class="group flex shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent">
                    <x-app-logo-icon class="size-8 transition duration-300 ease-out-expo group-hover:scale-105 group-hover:-rotate-6 group-hover:shadow-indigo-500/40" />
                    <span @class(['text-[15px] font-semibold tracking-tight', 'max-sm:hidden' => ! $focused])>{{ config('app.name') }}</span>
                </a>

                @unless ($focused)
                <flux:dropdown position="bottom" align="start" class="ms-2 max-md:hidden">
                    <flux:button variant="ghost" size="sm" icon:trailing="chevron-down">{{ __('Categories') }}</flux:button>

                    <flux:navmenu class="min-w-64">
                        @foreach ($categories as $category)
                            <flux:navmenu.item :href="route('site.category', ['category' => $category->slug])">
                                <span class="flex items-center gap-3">
                                    <x-category-icon :category="$category" size="sm" />
                                    {{ $category->name() }}
                                </span>
                            </flux:navmenu.item>
                        @endforeach
                    </flux:navmenu>
                </flux:dropdown>

                <div class="flex flex-1 justify-end md:justify-center">
                    <button
                        type="button"
                        x-data
                        x-on:click="$dispatch('open-tool-palette')"
                        class="group flex h-9 items-center gap-2 rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 text-sm text-zinc-500 transition hover:border-zinc-300 hover:bg-white hover:text-zinc-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent md:w-full md:max-w-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:border-zinc-700 dark:hover:text-zinc-200"
                        aria-haspopup="dialog"
                        data-test="open-tool-palette"
                    >
                        <flux:icon.magnifying-glass variant="mini" class="size-4" />
                        <span class="max-md:sr-only">{{ __('Search tools…') }}</span>
                        <kbd class="ms-auto hidden rounded-md border border-zinc-200 bg-white px-1.5 font-sans text-[11px] font-medium text-zinc-400 md:inline-block dark:border-zinc-700 dark:bg-zinc-800" x-text="/Mac|iPhone|iPad/.test(navigator.platform) ? '⌘K' : 'Ctrl K'">⌘K</kbd>
                    </button>
                </div>
                @endunless

                <div class="ms-auto flex items-center gap-1">
                    @unless ($focused)
                    <flux:dropdown position="bottom" align="end">
                        <flux:button variant="ghost" size="sm" icon="language" icon:trailing="chevron-down" :aria-label="__('Language')" data-test="language-switcher">
                            <span class="max-lg:hidden">{{ $locales[$currentLocale]['name'] }}</span>
                        </flux:button>

                        <flux:navmenu class="max-h-[70vh] overflow-y-auto">
                            @foreach ($locales as $locale => $details)
                                <flux:navmenu.item
                                    :href="$alternates[$locale] ?? route('site.home', ['locale' => $locale])"
                                    lang="{{ $details['hreflang'] }}"
                                    hreflang="{{ $details['hreflang'] }}"
                                    :icon:trailing="$locale === $currentLocale ? 'check' : null"
                                >
                                    {{ $details['name'] }}
                                </flux:navmenu.item>
                            @endforeach
                        </flux:navmenu>
                    </flux:dropdown>
                    @endunless

                    <flux:tooltip :content="__('Toggle dark mode')" position="bottom">
                        <flux:button variant="ghost" size="sm" square x-data x-on:click="$flux.dark = ! $flux.dark" :aria-label="__('Toggle dark mode')">
                            <flux:icon.moon variant="mini" class="dark:hidden" />
                            <flux:icon.sun variant="mini" class="hidden dark:block" />
                        </flux:button>
                    </flux:tooltip>

                    @unless ($focused)
                    @auth
                        <flux:button variant="primary" size="sm" :href="route('dashboard')" class="ms-1 max-sm:hidden">{{ __('Dashboard') }}</flux:button>
                    @else
                        <flux:button variant="primary" size="sm" :href="route('login')" class="ms-1 max-sm:hidden">{{ __('Log in') }}</flux:button>
                    @endauth
                    @endunless
                </div>
            </div>
        </header>

        <main id="main" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-24 border-t border-zinc-200/80 bg-zinc-50/60 dark:border-zinc-800 dark:bg-zinc-900/40">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-12 lg:px-8">
                <div class="md:col-span-6">
                    <a href="{{ route('site.home') }}" class="inline-flex items-center gap-2.5">
                        <x-app-logo-icon class="size-8" />
                        <span class="text-[15px] font-semibold tracking-tight">{{ config('app.name') }}</span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        {{ __('Count words, convert colors and dates, tidy up text and more, right in your browser. Fast, free and private.') }}
                    </p>
                    <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <flux:icon.shield-check variant="micro" />
                        {{ __('Your data stays private') }}
                    </div>
                    <p class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-400 dark:text-zinc-500">
                        {{ __('Tools run in your browser. What you type is never sent to our servers.') }}
                    </p>
                </div>

                <nav class="md:col-span-3" aria-labelledby="footer-categories">
                    <h2 id="footer-categories" class="text-xs font-semibold tracking-wider text-zinc-400 uppercase dark:text-zinc-500">{{ __('Categories') }}</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('site.category', ['category' => $category->slug]) }}" class="text-zinc-600 transition hover:text-indigo-600 dark:text-zinc-300 dark:hover:text-indigo-400">{{ $category->name() }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <nav class="md:col-span-3" aria-labelledby="footer-company">
                    <h2 id="footer-company" class="text-xs font-semibold tracking-wider text-zinc-400 uppercase dark:text-zinc-500">{{ __('Company') }}</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ([
                            'site.about' => __('About'),
                            'site.contact' => __('Contact'),
                            'site.privacy' => __('Privacy Policy'),
                            'site.terms' => __('Terms of Use'),
                        ] as $routeName => $label)
                            <li>
                                <a href="{{ route($routeName) }}" class="text-zinc-600 transition hover:text-indigo-600 dark:text-zinc-300 dark:hover:text-indigo-400">{{ $label }}</a>
                            </li>
                        @endforeach
                        <li>
                            <button type="button" x-data x-on:click="$dispatch('cookie-consent:open')" class="cursor-pointer text-zinc-600 transition hover:text-indigo-600 dark:text-zinc-300 dark:hover:text-indigo-400">{{ __('Cookie settings') }}</button>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="border-t border-zinc-200/80 dark:border-zinc-800">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <p class="text-xs text-zinc-400 dark:text-zinc-500">
                        &copy; {{ now()->year }} {{ config('app.name') }}
                    </p>

                    <flux:dropdown position="top" align="end">
                        <flux:button variant="ghost" size="sm" icon="language" icon:trailing="chevron-up" :aria-label="__('Language')" data-test="footer-language-switcher">
                            {{ $locales[$currentLocale]['name'] }}
                        </flux:button>

                        <flux:navmenu class="max-h-[60vh] overflow-y-auto">
                            @foreach ($locales as $locale => $details)
                                <flux:navmenu.item
                                    :href="$alternates[$locale] ?? route('site.home', ['locale' => $locale])"
                                    lang="{{ $details['hreflang'] }}"
                                    hreflang="{{ $details['hreflang'] }}"
                                    :icon:trailing="$locale === $currentLocale ? 'check' : null"
                                >
                                    {{ $details['name'] }}
                                </flux:navmenu.item>
                            @endforeach
                        </flux:navmenu>
                    </flux:dropdown>
                </div>
            </div>
        </footer>

        <x-tool-palette />
        <x-cookie-consent />

        @production
            <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5K3VMSWD"></script>
            <script>(function(w,d,t,u,o){w[u]=w[u]||[],o.ts=(new Date).getTime();var n=d.createElement(t); n.src="https://bat.bing.net/bat.js?ti="+o.ti+("uetq"!=u?"&q="+u:""),n.async=1, n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&"loaded"!==s&&"complete"!==s||( o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad"),n.onload=n.onreadystatechange=null)}; var i=d.getElementsByTagName(t)[0];i.parentNode.insertBefore(n,i); })(window,document,"script","uetq",{ti:"187308494", enableAutoSpaTracking: true});</script>
        @endproduction

        @livewireScripts
        @fluxScripts
    </body>
</html>
