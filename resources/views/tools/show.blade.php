@php
    $locale = app()->getLocale();

    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $tool->name(),
            'description' => $tool->description(),
            'url' => $alternates[$locale],
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Any',
            'inLanguage' => $locale,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            'publisher' => ['@type' => 'Organization', '@id' => url('/#organization'), 'name' => config('app.name'), 'url' => url('/')],
            'isPartOf' => ['@id' => url('/#website')],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('site.home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name(), 'item' => route('site.category', ['category' => $category->slug])],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $tool->name()],
            ],
        ],
    ];

    if ($tool->faq() !== []) {
        $jsonLd[] = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
            ], $tool->faq()),
        ];
    }

    $workspace = [
        'slug' => $tool->slug,
        'locale' => $locale,
        'options' => $tool->defaultOptions(),
        'sample' => $tool->sample,
        'hasInput' => $tool->hasInput,
        'inputType' => $tool->inputType,
        'labels' => $tool->labels(),
    ];

    $contentView = $tool->contentView($locale);
    $hasArticle = $contentView !== null || $tool->faq() !== [];

    $numberClasses = 'w-20 rounded-lg border border-zinc-200 bg-white px-2.5 py-1.5 text-sm font-medium text-zinc-800 shadow-xs focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100';
    $paneHeaderClasses = 'flex h-12 items-center justify-between gap-2 border-b border-zinc-200/80 px-4 dark:border-zinc-800';
    $kbdClasses = 'rounded border border-zinc-200 bg-white px-1 font-sans text-[11px] text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400';
@endphp

<x-layouts::site
    :title="$tool->title() . ' - ' . config('app.name')"
    :description="$tool->description()"
    :alternates="$alternates"
    :json-ld="$jsonLd"
>
    <section class="relative isolate overflow-hidden">
        <div class="bg-grid absolute inset-0 -z-10 text-zinc-900 dark:text-white" aria-hidden="true"></div>
        <div class="absolute -top-64 left-1/2 -z-10 h-80 w-[56rem] max-w-[200vw] -translate-x-1/2 rounded-full bg-gradient-to-tr from-indigo-400/20 via-violet-400/15 to-fuchsia-300/10 blur-3xl dark:from-indigo-600/20 dark:via-violet-600/10 dark:to-transparent" aria-hidden="true"></div>

        <div class="mx-auto max-w-7xl px-4 pt-8 pb-8 sm:px-6 lg:px-8">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('site.home')">{{ __('Home') }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('site.category', ['category' => $category->slug])">{{ $category->name() }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ $tool->name() }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <div class="mt-6 flex flex-wrap items-start justify-between gap-6">
                <div class="flex items-start gap-4">
                    <x-category-icon :category="$category" size="lg" />
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-zinc-900 sm:text-3xl dark:text-white">{{ $tool->name() }}</h1>
                        <p class="mt-1.5 max-w-2xl text-base leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $tool->description() }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 text-xs font-medium">
                    <span style="--stagger: 1" class="inline-flex items-center gap-1.5 rounded-full border motion-safe:animate-fade-down border-emerald-200 bg-emerald-50 px-2.5 py-1 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <flux:icon.shield-check variant="micro" />
                        {{ __('Private') }}
                    </span>
                    <span style="--stagger: 2" class="inline-flex items-center gap-1.5 rounded-full border motion-safe:animate-fade-down border-zinc-200 bg-white px-2.5 py-1 text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                        <flux:icon.bolt variant="micro" />
                        {{ __('Instant') }}
                    </span>
                    <span style="--stagger: 3" class="inline-flex items-center gap-1.5 rounded-full border motion-safe:animate-fade-down border-zinc-200 bg-white px-2.5 py-1 text-zinc-600 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300">
                        <flux:icon.gift variant="micro" />
                        {{ __('Free') }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($tool->isCalculator())
            @include('tools.partials.calculator')
        @elseif ($tool->isCurrencyConverter())
            @include('tools.partials.currency')
        @else
        <div
            style="--stagger: 2"
            class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xl motion-safe:animate-fade-up shadow-zinc-900/[0.04] dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20"
            x-data="toolWorkspace({{ \Illuminate\Support\Js::from($workspace) }})"
            x-on:keydown.ctrl.enter="run()"
            x-on:keydown.meta.enter="run()"
            x-on:tool-load-sample.window="loadSample()"
            data-tool="{{ $tool->slug }}"
        >
            @if ($tool->barOptions() !== [])
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3 border-b border-zinc-200/80 bg-zinc-50/70 px-4 py-3 dark:border-zinc-800 dark:bg-zinc-900/60" role="group" aria-label="{{ __('Options') }}">
                    <flux:icon.adjustments-horizontal variant="mini" class="size-4 text-zinc-400 max-sm:hidden" />

                    @foreach ($tool->barOptions() as $key => $option)
                        @php($fieldId = "option-{$key}")

                        @if ($option['type'] === 'select')
                            <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $tool->optionLabel($key) }}
                                <select id="{{ $fieldId }}" x-model="options.{{ $key }}" class="tool-select">
                                    @foreach ($option['choices'] as $choice)
                                        <option value="{{ $choice }}">{{ $tool->choiceLabel($choice) }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @elseif ($option['type'] === 'number')
                            <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $tool->optionLabel($key) }}
                                <input id="{{ $fieldId }}" type="number" x-model.number="options.{{ $key }}" min="{{ $option['min'] }}" max="{{ $option['max'] }}" step="{{ $option['step'] ?? 1 }}" class="{{ $numberClasses }}" />
                            </label>
                        @elseif ($option['type'] === 'color')
                            <label for="{{ $fieldId }}" class="flex cursor-pointer items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $tool->optionLabel($key) }}
                                <span class="flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white py-1 ps-1 pe-2.5 shadow-xs focus-within:outline-2 focus-within:outline-offset-1 focus-within:outline-accent dark:border-zinc-700 dark:bg-zinc-800">
                                    <input
                                        id="{{ $fieldId }}"
                                        type="color"
                                        x-model="options.{{ $key }}"
                                        class="size-6 cursor-pointer rounded-md border-0 bg-transparent p-0 [&::-moz-color-swatch]:rounded-md [&::-moz-color-swatch]:border-black/10 [&::-webkit-color-swatch]:rounded-md [&::-webkit-color-swatch]:border [&::-webkit-color-swatch]:border-black/10 [&::-webkit-color-swatch-wrapper]:p-0 dark:[&::-webkit-color-swatch]:border-white/10"
                                    />
                                    <span class="font-mono text-xs text-zinc-700 uppercase dark:text-zinc-200" x-text="options.{{ $key }}"></span>
                                </span>
                            </label>
                        @elseif ($option['type'] === 'image')
                            {{-- An image picked from disk, kept in the option as a data URL; it never leaves the browser. --}}
                            <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                                <label for="{{ $fieldId }}">{{ $tool->optionLabel($key) }}</label>
                                <input id="{{ $fieldId }}" type="file" accept="image/*" class="sr-only" x-ref="option_{{ $key }}" x-on:change="readOptionImage('{{ $key }}', $event)" />
                                <img x-show="options.{{ $key }}" x-cloak x-bind:src="options.{{ $key }}" alt="" class="size-7 rounded-md bg-white object-contain ring-1 ring-black/10 dark:ring-white/10" />
                                <flux:button size="xs" icon="photo" x-on:click="$refs.option_{{ $key }}.click()">{{ __('Open file') }}</flux:button>
                                <flux:tooltip :content="__('Clear')">
                                    <flux:button size="xs" variant="ghost" icon="x-mark" x-show="options.{{ $key }}" x-cloak x-on:click="options.{{ $key }} = ''" :aria-label="__('Clear')" />
                                </flux:tooltip>
                            </div>
                        @elseif ($option['type'] === 'text')
                            <label for="{{ $fieldId }}" class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $tool->optionLabel($key) }}
                                <input
                                    id="{{ $fieldId }}"
                                    type="{{ ($option['secret'] ?? false) ? 'password' : 'text' }}"
                                    x-model="options.{{ $key }}"
                                    autocomplete="off"
                                    spellcheck="false"
                                    class="{{ $numberClasses }} w-48"
                                />
                            </label>
                        @else
                            <label for="{{ $fieldId }}" class="flex cursor-pointer items-center gap-2.5 text-sm text-zinc-600 select-none dark:text-zinc-300">
                                <span class="relative inline-flex shrink-0">
                                    <input id="{{ $fieldId }}" type="checkbox" role="switch" x-model="options.{{ $key }}" class="peer sr-only" />
                                    <span class="h-5 w-9 rounded-full bg-zinc-300 transition peer-checked:bg-indigo-600 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent dark:bg-zinc-700 dark:peer-checked:bg-indigo-500"></span>
                                    <span class="absolute start-0.5 top-0.5 size-4 rounded-full bg-white shadow-sm transition peer-checked:translate-x-4 rtl:peer-checked:-translate-x-4"></span>
                                </span>
                                {{ $tool->optionLabel($key) }}
                            </label>
                        @endif
                    @endforeach
                </div>
            @endif

            <div @class(['grid divide-y divide-zinc-200/80 dark:divide-zinc-800', 'lg:grid-cols-2 lg:divide-x lg:divide-y-0 rtl:lg:divide-x-reverse' => $tool->hasInput || $tool->hasFormInput()])>
                @if ($tool->hasFormInput())
                    @include('tools.partials.form-input')
                @elseif ($tool->hasInput)
                    <div class="flex min-w-0 flex-col">
                        <div class="{{ $paneHeaderClasses }}">
                            <label for="tool-input" class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                <span class="size-2 rounded-full bg-zinc-300 dark:bg-zinc-600" aria-hidden="true"></span>
                                {{ __('Input') }}
                            </label>
                            <div class="flex gap-1">
                                <input type="file" x-ref="file" class="sr-only" tabindex="-1" aria-hidden="true" x-on:change="openFile($event)" @if ($tool->inputType === 'image') accept="image/*" @endif />
                                <flux:button size="xs" variant="ghost" icon="folder-open" x-on:click="$refs.file.click()">{{ __('Open file') }}</flux:button>
                                @if ($tool->sample !== null)
                                    <flux:button size="xs" variant="ghost" icon="light-bulb" x-on:click="loadSample()">{{ __('Sample') }}</flux:button>
                                @endif
                                <flux:button size="xs" variant="ghost" icon="x-mark" x-on:click="clear()">{{ __('Clear') }}</flux:button>
                            </div>
                        </div>
                        @if ($tool->inputType === 'image')
                            {{-- Image tools: drop or pick a file; it is read in the browser as a data URL. --}}
                            <button
                                type="button"
                                id="tool-input"
                                class="group m-4 flex min-h-72 flex-1 flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-zinc-300 p-6 text-center transition hover:border-indigo-400 hover:bg-indigo-50/40 focus-visible:outline-2 focus-visible:outline-accent lg:min-h-[26rem] dark:border-zinc-700 dark:hover:border-indigo-500/60 dark:hover:bg-indigo-500/5"
                                x-data="{ dragging: false }"
                                x-bind:class="dragging && 'border-indigo-500 bg-indigo-50/60 dark:bg-indigo-500/10'"
                                x-on:click="$refs.file.click()"
                                x-on:dragover.prevent="dragging = true"
                                x-on:dragleave="dragging = false"
                                x-on:drop.prevent="dragging = false; openFile($event)"
                            >
                                <template x-if="input">
                                    <img x-bind:src="input" alt="" class="max-h-64 max-w-full rounded-lg object-contain shadow-sm ring-1 ring-black/5" />
                                </template>
                                <flux:icon.photo x-show="! input" class="size-10 text-zinc-300 transition group-hover:text-indigo-400 dark:text-zinc-600" />
                                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-200" x-text="fileName || {{ \Illuminate\Support\Js::from(__('Drop an image here or click to choose one')) }}"></span>
                                <span class="text-xs text-zinc-400 dark:text-zinc-500">PNG, JPG, GIF, WebP, SVG</span>
                            </button>
                            <div class="flex h-9 items-center gap-3 border-t border-zinc-200/80 px-4 text-xs text-zinc-400 tabular-nums dark:border-zinc-800 dark:text-zinc-500">
                                <span x-show="input" x-text="$bytes(Math.floor((input.length - input.indexOf(',') - 1) * 3 / 4))"></span>
                            </div>
                        @else
                            <textarea
                                id="tool-input"
                                x-ref="input"
                                x-model="input"
                                class="tool-pane flex-1"
                                spellcheck="false"
                                autocomplete="off"
                                autocapitalize="off"
                                placeholder="{{ __('Paste or type here…') }}"
                            ></textarea>
                            <div class="flex h-9 items-center gap-3 border-t border-zinc-200/80 px-4 text-xs text-zinc-400 tabular-nums dark:border-zinc-800 dark:text-zinc-500">
                                <span>{{ __('Characters') }}: <span x-text="$stats(input).characters.toLocaleString()">0</span></span>
                                <span>{{ __('Lines') }}: <span x-text="$stats(input).lines.toLocaleString()">0</span></span>
                                <span x-text="$bytes($stats(input).bytes)">0 B</span>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="flex min-w-0 flex-col bg-zinc-50/50 dark:bg-zinc-950/30">
                    <div class="{{ $paneHeaderClasses }}">
                        <label for="tool-output" class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            <span
                                class="size-2 rounded-full transition"
                                x-bind:class="error ? 'bg-red-500 motion-safe:animate-pop' : (output ? 'bg-emerald-500 motion-safe:animate-pop' : 'bg-zinc-300 dark:bg-zinc-600')"
                                aria-hidden="true"
                            ></span>
                            {{ __('Output') }}
                        </label>
                        <div class="flex gap-1">
                            @unless ($tool->hasInput || $tool->hasFormInput())
                                <flux:button size="xs" variant="ghost" icon="arrow-path" x-on:click="run()">{{ __('Generate') }}</flux:button>
                            @endunless
                            @if ($tool->isSwappable)
                                <flux:tooltip :content="__('Swap')">
                                    <flux:button size="xs" variant="ghost" icon="arrows-right-left" x-on:click="swap()" :aria-label="__('Swap')" />
                                </flux:tooltip>
                            @endif
                            <flux:tooltip :content="__('Download')">
                                <flux:button size="xs" variant="ghost" icon="arrow-down-tray" x-on:click="download()" :aria-label="__('Download')" />
                            </flux:tooltip>
                            <flux:button size="xs" variant="primary" x-on:click="copy()">
                                <span class="flex items-center gap-1" x-show="! copied">
                                    <flux:icon.clipboard-document variant="micro" />
                                    {{ __('Copy') }}
                                </span>
                                <span class="flex items-center gap-1 motion-safe:animate-pop" x-show="copied" x-cloak>
                                    <flux:icon.check variant="micro" />
                                    {{ __('Copied!') }}
                                </span>
                            </flux:button>
                        </div>
                    </div>
                    @if ($tool->preview === 'tree')
                        {{-- Interactive tree drawn by the tool module's renderPreview(); the formatted text stays in "output" for Copy and Download. --}}
                        <div
                            class="flex min-h-80 flex-1 flex-col lg:min-h-[28rem]"
                            x-data="{ query: '', path: '', matches: null, pathCopied: false }"
                            x-on:tree-select="path = $event.detail.path"
                            x-on:tree-render="path = ''; matches = query ? module.search($refs.tree, query) : null"
                        >
                            <div class="flex flex-wrap items-center gap-2 border-b border-zinc-200/80 px-3 py-2 dark:border-zinc-800">
                                <flux:tooltip :content="__('Expand all')">
                                    <flux:button size="xs" variant="ghost" icon="arrows-pointing-out" x-on:click="module?.expandAll($refs.tree)" :aria-label="__('Expand all')" />
                                </flux:tooltip>
                                <flux:tooltip :content="__('Collapse all')">
                                    <flux:button size="xs" variant="ghost" icon="arrows-pointing-in" x-on:click="module?.collapseAll($refs.tree)" :aria-label="__('Collapse all')" />
                                </flux:tooltip>
                                <div class="relative min-w-40 flex-1">
                                    <flux:icon.magnifying-glass variant="micro" class="pointer-events-none absolute start-2.5 top-1/2 -translate-y-1/2 text-zinc-400" />
                                    <input
                                        type="search"
                                        x-model="query"
                                        x-on:input.debounce.200ms="matches = module?.search($refs.tree, query) ?? null"
                                        placeholder="{{ __('Search keys and values') }}"
                                        aria-label="{{ __('Search keys and values') }}"
                                        class="w-full rounded-lg border border-zinc-200 bg-white py-1 ps-8 pe-2.5 text-sm text-zinc-800 shadow-xs focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100"
                                    />
                                </div>
                                <span
                                    x-show="matches !== null"
                                    x-cloak
                                    class="text-xs text-zinc-500 tabular-nums dark:text-zinc-400"
                                    x-text="matches === 0 ? {{ \Illuminate\Support\Js::from(__('No matches')) }} : {{ \Illuminate\Support\Js::from(__(':count matches')) }}.replace(':count', matches)"
                                ></span>
                            </div>
                            <div
                                id="tool-output"
                                x-ref="tree"
                                data-tool-preview
                                class="json-tree max-h-[40rem] flex-1 overflow-auto p-3"
                                aria-describedby="tool-status"
                            ></div>
                            <p x-show="! output && ! error" class="px-4 pb-4 text-sm text-zinc-400 dark:text-zinc-500">{{ __('Paste data on the left to see it as a tree.') }}</p>
                            <div class="flex h-9 items-center gap-2 border-t border-zinc-200/80 px-4 text-xs dark:border-zinc-800">
                                <code class="min-w-0 flex-1 truncate font-mono text-zinc-600 dark:text-zinc-300" x-show="path" x-text="path" x-bind:title="path"></code>
                                <span class="flex-1 text-zinc-400 dark:text-zinc-500" x-show="! path">{{ __('Click a node to see its path') }}</span>
                                <flux:button
                                    size="xs"
                                    variant="ghost"
                                    icon="clipboard-document"
                                    x-show="path"
                                    x-cloak
                                    x-on:click="navigator.clipboard.writeText(path); pathCopied = true; setTimeout(() => (pathCopied = false), 1500)"
                                >
                                    <span x-text="pathCopied ? {{ \Illuminate\Support\Js::from(__('Copied!')) }} : {{ \Illuminate\Support\Js::from(__('Copy path')) }}"></span>
                                </flux:button>
                            </div>
                        </div>
                    @elseif ($tool->preview === 'totp')
                        {{-- Time-based codes: one card per secret with the code, a countdown ring and the next code; "output" holds the plain codes for Copy and Download. --}}
                        <div id="tool-output" class="flex min-h-80 flex-1 flex-col gap-3 overflow-auto p-4 lg:min-h-[28rem]" aria-describedby="tool-status">
                            <p x-show="! preview && ! error && ! loading" class="m-auto max-w-xs text-center text-sm text-zinc-400 dark:text-zinc-500">{{ $tool->labels()['empty'] ?? '' }}</p>
                            <template x-for="(item, index) in preview?.items ?? []" x-bind:key="index">
                                <div class="flex items-center gap-4 rounded-xl border border-zinc-200/80 bg-white p-4 shadow-xs dark:border-zinc-800 dark:bg-zinc-900" x-data="{ copied: false }">
                                    <div class="relative size-12 shrink-0" role="timer" x-bind:aria-label="{{ \Illuminate\Support\Js::from($tool->labels()['refreshes'] ?? '') }}.replace(':seconds', item.remaining)">
                                        <svg viewBox="0 0 40 40" class="size-12 -rotate-90" aria-hidden="true">
                                            <circle cx="20" cy="20" r="17" fill="none" stroke-width="3" class="stroke-zinc-200 dark:stroke-zinc-700" />
                                            <circle
                                                cx="20"
                                                cy="20"
                                                r="17"
                                                fill="none"
                                                stroke-width="3"
                                                stroke-linecap="round"
                                                stroke-dasharray="106.8"
                                                class="transition-[stroke-dashoffset] duration-1000 ease-linear"
                                                x-bind:class="item.remaining <= 5 ? 'stroke-red-500' : 'stroke-indigo-500'"
                                                x-bind:stroke-dashoffset="106.8 * (1 - item.remaining / item.period)"
                                            />
                                        </svg>
                                        <span class="absolute inset-0 flex items-center justify-center text-xs font-semibold tabular-nums" x-bind:class="item.remaining <= 5 ? 'text-red-600 dark:text-red-400' : 'text-zinc-600 dark:text-zinc-300'" x-text="item.remaining"></span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-medium text-zinc-500 dark:text-zinc-400" x-text="item.label"></p>
                                        <p class="font-mono text-3xl font-semibold tracking-[0.15em] text-zinc-900 tabular-nums dark:text-white" x-text="item.display"></p>
                                        <p class="text-xs text-zinc-400 tabular-nums dark:text-zinc-500">
                                            {{ $tool->labels()['next'] ?? '' }} <span class="font-mono" x-text="item.next"></span>
                                        </p>
                                    </div>
                                    <flux:button
                                        size="sm"
                                        variant="ghost"
                                        icon="clipboard-document"
                                        x-on:click="navigator.clipboard.writeText(item.code); copied = true; setTimeout(() => (copied = false), 1500)"
                                    >
                                        <span x-text="copied ? {{ \Illuminate\Support\Js::from(__('Copied!')) }} : {{ \Illuminate\Support\Js::from(__('Copy')) }}"></span>
                                    </flux:button>
                                </div>
                            </template>
                        </div>
                    @elseif ($tool->preview === 'image-output')
                        {{-- Generated image shown in the output pane; "output" keeps its text (e.g. SVG markup) for Copy and Download. --}}
                        <div id="tool-output" class="bg-checkerboard relative flex min-h-80 flex-1 items-center justify-center p-6 lg:min-h-[28rem]" aria-describedby="tool-status">
                            @if ($tool->inputType === 'image')
                                <flux:icon.photo x-show="! preview && ! working" class="size-16 text-zinc-300 dark:text-zinc-600" />
                                <span x-show="working" x-cloak class="flex flex-col items-center gap-3 text-sm text-zinc-500 dark:text-zinc-400">
                                    <flux:icon.arrow-path class="size-10 motion-safe:animate-spin text-indigo-400" />
                                    {{ __('Processing…') }}
                                </span>
                            @else
                                <flux:icon.qr-code x-show="! preview" class="size-16 text-zinc-300 dark:text-zinc-600" />
                            @endif
                            <img
                                x-show="preview && ! working"
                                x-cloak
                                x-bind:src="preview?.src ?? ''"
                                alt="{{ __('Preview') }}"
                                class="max-h-[24rem] max-w-full rounded-sm object-contain shadow-sm ring-1 ring-black/5 motion-safe:animate-pop"
                            />
                            <span
                                x-show="preview"
                                x-cloak
                                class="absolute end-3 bottom-3 rounded-md bg-white/90 px-2 py-1 font-mono text-[11px] text-zinc-500 shadow-xs ring-1 ring-black/5 dark:bg-zinc-900/90 dark:text-zinc-400 dark:ring-white/10"
                                x-text="preview?.details"
                            ></span>
                        </div>
                    @else
                        <textarea
                            id="tool-output"
                            x-model="output"
                            readonly
                            class="tool-pane flex-1"
                            spellcheck="false"
                            aria-describedby="tool-status"
                        ></textarea>
                    @endif
                    <div id="tool-status" aria-live="polite" class="border-t border-zinc-200/80 text-xs dark:border-zinc-800">
                        <p x-show="error" x-cloak class="flex items-start gap-2 motion-safe:animate-fade-down bg-red-50 px-4 py-2.5 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-300">
                            <flux:icon.exclamation-triangle variant="micro" class="mt-0.5 shrink-0" />
                            <span x-text="error"></span>
                        </p>
                        <div x-show="! error" class="flex h-9 items-center gap-3 px-4 text-zinc-400 tabular-nums dark:text-zinc-500">
                            <span x-show="loading" class="motion-safe:animate-pulse">{{ __('Loading…') }}</span>
                            <span x-show="! loading">{{ __('Characters') }}: <span x-text="$stats(output).characters.toLocaleString()">0</span></span>
                            <span x-show="! loading">{{ __('Lines') }}: <span x-text="$stats(output).lines.toLocaleString()">0</span></span>
                            <span x-show="! loading" x-text="$bytes($stats(output).bytes)">0 B</span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($tool->preview === 'html')
                <div class="border-t border-zinc-200/80 motion-safe:animate-fade-up dark:border-zinc-800" x-show="preview" x-cloak>
                    <div class="{{ $paneHeaderClasses }}">
                        <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            <flux:icon.eye variant="mini" class="size-4 text-zinc-400" />
                            {{ __('Preview') }}
                        </h2>
                    </div>
                    {{-- No allow-scripts: raw HTML in the Markdown can never run here. --}}
                    <iframe
                        sandbox=""
                        title="{{ __('Preview') }}"
                        x-bind:srcdoc="preview?.html ?? ''"
                        class="h-96 w-full bg-white"
                    ></iframe>
                </div>
            @elseif ($tool->preview === 'image')
                <div class="border-t border-zinc-200/80 motion-safe:animate-fade-up dark:border-zinc-800" x-show="preview" x-cloak>
                    <div class="{{ $paneHeaderClasses }}">
                        <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            <flux:icon.eye variant="mini" class="size-4 text-zinc-400" />
                            {{ __('Preview') }}
                        </h2>
                        <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400" x-text="preview?.details"></span>
                    </div>
                    <div class="bg-checkerboard flex justify-center p-6">
                        <img x-bind:src="preview?.src ?? ''" alt="{{ __('Preview') }}" class="max-h-[28rem] max-w-full object-contain" />
                    </div>
                </div>
            @elseif ($tool->preview === 'swatches')
                <div class="border-t border-zinc-200/80 motion-safe:animate-fade-up dark:border-zinc-800" x-show="preview" x-cloak>
                    <div class="{{ $paneHeaderClasses }}">
                        <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            <flux:icon.swatch variant="mini" class="size-4 text-zinc-400" />
                            {{ __('Preview') }}
                        </h2>
                    </div>
                    <div class="space-y-4 p-4">
                        <template x-for="group in preview?.groups ?? []" x-bind:key="group.label">
                            <div>
                                <p class="mb-2 text-xs font-semibold text-zinc-500 dark:text-zinc-400" x-text="group.label"></p>
                                <div class="grid grid-cols-5 gap-2 sm:grid-cols-11">
                                    <template x-for="color in group.colors" x-bind:key="color">
                                        <button
                                            type="button"
                                            class="group/swatch flex flex-col items-center gap-1 rounded-lg focus-visible:outline-2 focus-visible:outline-accent"
                                            x-on:click="navigator.clipboard.writeText(color)"
                                            x-bind:title="color"
                                        >
                                            <span class="h-12 w-full rounded-lg ring-1 ring-black/10 transition group-hover/swatch:scale-105 ring-inset dark:ring-white/10" x-bind:style="{ backgroundColor: color }"></span>
                                            <span class="font-mono text-[11px] text-zinc-500 dark:text-zinc-400" x-text="color"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            @elseif ($tool->preview === 'color')
                <div class="flex items-center gap-4 border-t border-zinc-200/80 px-4 py-4 motion-safe:animate-fade-up dark:border-zinc-800" x-show="preview" x-cloak>
                    <span class="size-16 rounded-2xl transition-colors duration-300 shadow-inner ring-1 ring-black/10 ring-inset dark:ring-white/10" x-bind:style="{ backgroundColor: preview?.color }" role="img" aria-label="{{ __('Preview') }}"></span>
                    <div>
                        <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ __('Preview') }}</p>
                        <p class="font-mono text-xs text-zinc-500" x-text="preview?.color"></p>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-t border-zinc-200/80 bg-zinc-50/70 px-4 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
                <p class="flex items-center gap-1.5">
                    <flux:icon.lock-closed variant="micro" class="text-emerald-500" />
                    @if ($tool->runsOnServer)
                        {{ __('Processed on our server over HTTPS. Your file is deleted within 1 hour.') }}
                    @else
                        {{ __('Runs in your browser. Your data is never sent to our servers.') }}
                    @endif
                </p>
                <p class="flex items-center gap-1.5 max-sm:hidden">
                    <kbd class="{{ $kbdClasses }}" x-text="/Mac|iPhone|iPad/.test(navigator.platform) ? '⌘' : 'Ctrl'">Ctrl</kbd>
                    <kbd class="{{ $kbdClasses }}">↵</kbd>
                    {{ __('to run') }}
                </p>
            </div>
        </div>
        @endif

        <div class="mt-16 grid grid-cols-1 gap-12 lg:grid-cols-12">
            @if ($hasArticle)
                <div class="min-w-0 space-y-14 lg:col-span-7">
            @endif

            @if ($contentView !== null)
                <article class="tool-prose" aria-label="{{ $tool->name() }}">
                    @include($contentView, ['tool' => $tool])
                </article>
            @endif

            @if ($tool->faq() !== [])
                <section class="min-w-0" aria-labelledby="faq-heading">
                    <h2 id="faq-heading" class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-white">{{ __('Frequently asked questions') }}</h2>
                    <div class="mt-5 space-y-3">
                        @foreach ($tool->faq() as $item)
                            <details class="reveal group rounded-2xl border border-zinc-200/80 bg-white px-5 py-4 transition open:shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-medium text-zinc-900 marker:hidden dark:text-white [&::-webkit-details-marker]:hidden">
                                    {{ $item['question'] }}
                                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 transition group-open:rotate-45 group-open:bg-indigo-50 group-open:text-indigo-600 dark:bg-zinc-800 dark:text-zinc-400 dark:group-open:bg-indigo-500/15 dark:group-open:text-indigo-300">
                                        <flux:icon.plus variant="micro" />
                                    </span>
                                </summary>
                                <p class="mt-3 text-sm leading-relaxed text-zinc-600 motion-safe:group-open:animate-fade-down dark:text-zinc-400">{{ $item['answer'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($hasArticle)
                </div>
            @endif

            <section @class(['min-w-0', 'lg:col-span-5' => $hasArticle, 'lg:col-span-12' => ! $hasArticle]) aria-labelledby="related-heading">
                <h2 id="related-heading" class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-white">{{ __('Related tools') }}</h2>
                <ul class="reveal mt-5 divide-y divide-zinc-200/80 overflow-hidden rounded-2xl border border-zinc-200/80 bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
                    @foreach ($related as $relatedTool)
                        @php($relatedCategory = app(\App\Tools\ToolRegistry::class)->findCategory($relatedTool->category))

                        <li>
                            <a href="{{ route('tools.show', ['tool' => $relatedTool->slug]) }}" class="group flex items-center gap-3 px-4 py-3 transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <x-category-icon :category="$relatedCategory" size="sm" />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $relatedTool->name() }}</span>
                                    <span class="block truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $relatedTool->description() }}</span>
                                </span>
                                <flux:icon.chevron-right variant="mini" class="size-4 shrink-0 text-zinc-300 transition group-hover:translate-x-0.5 group-hover:text-indigo-500 rtl:-scale-x-100 dark:text-zinc-600" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
</x-layouts::site>
