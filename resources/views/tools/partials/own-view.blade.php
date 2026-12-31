{{--
    Music and widget layouts (config/tools.php "layout" => "music" or "widget"): the
    options bar over the tool's own view, tools/partials/{layout}/{slug}, which uses the
    "tool" object that the module's createTool() returns (resources/js/site.js toolOwnView).
--}}
@php
    $ownView = [
        'slug' => $tool->slug,
        'locale' => $locale,
        'options' => $tool->defaultOptions(),
        'labels' => $tool->labels(),
    ];
@endphp

<div
    style="--stagger: 2"
    class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xl motion-safe:animate-fade-up shadow-zinc-900/[0.04] dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20"
    x-data="toolOwnView({{ \Illuminate\Support\Js::from($ownView) }})"
    data-tool="{{ $tool->slug }}"
>
    @include('tools.partials.options-bar')

    <div class="min-h-96">
        <p x-show="! tool && ! error" class="p-6 text-sm text-zinc-400 motion-safe:animate-pulse">{{ __('Loading…') }}</p>
        <p x-show="error" x-cloak class="m-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-300" x-text="error"></p>

        <template x-if="tool">
            <div>
                @include("tools.partials.{$tool->layout}.{$tool->slug}", ['labels' => $tool->labels()])
            </div>
        </template>
    </div>

    <div class="border-t border-zinc-200/80 bg-zinc-50/70 px-4 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
        <p class="flex items-center gap-1.5">
            <flux:icon.lock-closed variant="micro" class="text-emerald-500" />
            {{ __('Runs in your browser. Your data is never sent to our servers.') }}
        </p>
    </div>
</div>
