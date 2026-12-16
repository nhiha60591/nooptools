@props(['tool'])

{{-- The worked example from config/tools.php ("example"), as input and output side by side. --}}
@if ($tool->example !== null)
    <div {{ $attributes->class('tool-example') }}>
        <div class="grid gap-4 xl:grid-cols-2">
            @foreach (['Input' => $tool->example['input'], 'Output' => $tool->example['output']] as $label => $code)
                <figure class="min-w-0 overflow-hidden rounded-2xl border border-zinc-200/80 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                    <figcaption class="border-b border-zinc-200/80 px-4 py-2 text-xs font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">{{ __($label) }}</figcaption>
                    <pre class="overflow-x-auto p-4 font-mono text-[13px] leading-6 text-zinc-800 dark:text-zinc-200"><code>{{ $code }}</code></pre>
                </figure>
            @endforeach
        </div>

        @if ($tool->sample !== null)
            <flux:button size="sm" variant="ghost" icon="light-bulb" class="mt-3" x-data x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' }); $dispatch('tool-load-sample')">{{ __('Try the sample') }}</flux:button>
        @endif
    </div>
@endif
