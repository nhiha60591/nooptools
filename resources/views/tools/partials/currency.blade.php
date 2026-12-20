{{--
    Currency converter layout (config/tools.php "layout" => "currency"): an amount and
    two currency pickers, then the converted amount, unit rates, common amounts in both
    directions and the amount in other popular currencies. Rates load from our server;
    the conversion runs in the browser (resources/js/site.js toolCurrency).
--}}
@use('App\Support\Currencies')
@php
    $codes = $tool->options['from']['choices'];
    $from = $tool->options['from']['default'];
    $to = Currencies::defaultTarget($locale, $from, $codes, $tool->options['to']['default']);
    $names = Currencies::names($codes, $locale);

    $currency = [
        'slug' => $tool->slug,
        'locale' => $locale,
        'amount' => 100,
        'from' => $from,
        'to' => $to,
        'names' => $names,
        'labels' => $tool->labels(),
    ];

    $labels = $tool->labels();
    /* The amount field and both currency pickers share one height, shape and type size, so the row lines up. */
    $controlSize = 'h-14 rounded-xl text-base font-semibold';
    $fieldClasses = "{$controlSize} w-full border border-zinc-200 bg-white px-4 text-zinc-900 shadow-xs focus:outline-2 focus:outline-offset-1 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-white";
    /* .tool-select is unlayered CSS, so its own padding, radius and size need ! to give way. */
    $selectClasses = 'tool-select w-full h-14! rounded-xl! py-0! ps-4! pe-10! text-base! font-semibold!';
    $sectionHeadingClasses = 'mb-3 text-xs font-semibold tracking-wide text-zinc-500 uppercase dark:text-zinc-400';
@endphp

<div
    style="--stagger: 2"
    class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-xl motion-safe:animate-fade-up shadow-zinc-900/[0.04] dark:border-zinc-800 dark:bg-zinc-900 dark:shadow-black/20"
    x-data="toolCurrency({{ \Illuminate\Support\Js::from($currency) }})"
    data-tool="{{ $tool->slug }}"
>
    <form class="grid items-end gap-4 p-4 sm:p-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_auto_minmax(0,1.25fr)]" x-on:submit.prevent>
        <label for="currency-amount" class="block">
            <span class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $labels['amount'] }}</span>
            <span class="relative block">
                <input
                    id="currency-amount"
                    type="text"
                    inputmode="decimal"
                    autocomplete="off"
                    x-model="amountText"
                    value="100"
                    class="{{ $fieldClasses }} pe-16 tabular-nums"
                    x-bind:aria-invalid="! isValidAmount && amountText.trim() !== ''"
                />
                <span class="pointer-events-none absolute end-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-zinc-400" x-text="from" aria-hidden="true">{{ $from }}</span>
            </span>
        </label>

        @foreach (['from' => $from, 'to' => $to] as $key => $selected)
            @if ($key === 'to')
                <div class="flex justify-center lg:h-14 lg:items-center">
                    <button
                        type="button"
                        x-on:click="swap()"
                        class="group inline-flex size-12 items-center justify-center rounded-full border border-zinc-200 bg-white text-zinc-600 shadow-xs transition hover:border-indigo-300 hover:text-indigo-600 focus:outline-2 focus:outline-offset-2 focus:outline-accent dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:border-indigo-500/50 dark:hover:text-indigo-300"
                        title="{{ __('Swap') }}"
                    >
                        <flux:icon.arrows-right-left variant="mini" class="transition-transform duration-300 group-active:rotate-180 max-lg:rotate-90" />
                        <span class="sr-only">{{ __('Swap') }}</span>
                    </button>
                </div>
            @endif

            <label for="currency-{{ $key }}" class="block">
                <span class="mb-1.5 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ $tool->optionLabel($key) }}</span>
                <select id="currency-{{ $key }}" x-model="{{ $key }}" class="{{ $selectClasses }}">
                    @foreach ($codes as $code)
                        <option value="{{ $code }}" @selected($code === $selected)>{{ Currencies::flag($code) }} {{ $code }} – {{ $names[$code] }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
    </form>

    <section class="border-t border-zinc-200/80 bg-gradient-to-br from-indigo-50/60 via-white to-white px-4 py-6 sm:px-6 dark:border-zinc-800 dark:from-indigo-500/5 dark:via-zinc-900 dark:to-zinc-900" aria-live="polite">
        <p x-show="loading" class="text-sm text-zinc-400 motion-safe:animate-pulse">{{ __('Loading…') }}</p>

        <p x-show="error" x-cloak class="flex items-start gap-2 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-300">
            <flux:icon.exclamation-triangle variant="micro" class="mt-0.5 shrink-0" />
            <span x-text="error"></span>
        </p>

        <p x-show="ready && ! isValidAmount && amountText.trim() !== ''" x-cloak class="text-sm text-red-600 dark:text-red-400" x-text="@js($labels['invalid']).replace(':value', amountText)"></p>

        <div x-show="result !== null" x-cloak class="flex flex-wrap items-end justify-between gap-6">
            <div class="min-w-0">
                <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    <span class="tabular-nums" x-text="money(amount, from)"></span>
                    <span x-text="name(from)"></span> =
                </p>
                <p class="mt-1 text-4xl font-semibold tracking-tight break-words text-zinc-900 tabular-nums sm:text-5xl dark:text-white">
                    <span x-text="result !== null ? money(result, to) : ''"></span>
                    <span class="text-2xl font-medium text-zinc-400 sm:text-3xl" x-text="to"></span>
                </p>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400" x-text="name(to)"></p>

                <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium">
                    <span class="rounded-full border border-zinc-200 bg-white px-2.5 py-1 text-zinc-700 tabular-nums dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300" x-text="rate(from, to)"></span>
                    <span class="rounded-full border border-zinc-200 bg-white px-2.5 py-1 text-zinc-700 tabular-nums dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300" x-text="rate(to, from)"></span>
                </div>
            </div>

            <flux:button size="sm" variant="primary" x-on:click="copy()">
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
    </section>

    <div x-show="ready" x-cloak class="grid gap-6 border-t border-zinc-200/80 p-4 sm:p-6 lg:grid-cols-3 dark:border-zinc-800">
        <template x-for="(direction, index) in [{ source: from, target: to, rows: table }, { source: to, target: from, rows: reverseTable }]" x-bind:key="index">
            <div>
                <h3 class="{{ $sectionHeadingClasses }}">
                    {{ $labels['common_amounts'] }}
                    <span class="ms-1 text-zinc-400 normal-case" x-text="`${direction.source} → ${direction.target}`"></span>
                </h3>
                <table class="w-full overflow-hidden rounded-xl border border-zinc-200/80 text-sm dark:border-zinc-800">
                    <tbody class="divide-y divide-zinc-200/80 dark:divide-zinc-800">
                        <template x-for="row in direction.rows" x-bind:key="row.value">
                            <tr class="even:bg-zinc-50/70 dark:even:bg-zinc-950/30">
                                <td class="px-3 py-2 text-zinc-600 tabular-nums dark:text-zinc-400" x-text="`${money(row.value, direction.source)} ${direction.source}`"></td>
                                <td class="px-3 py-2 text-end font-medium text-zinc-900 tabular-nums dark:text-white" x-text="`${money(row.converted, direction.target)} ${direction.target}`"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </template>

        <div>
            <h3 class="{{ $sectionHeadingClasses }}">{{ $labels['other_currencies'] }}</h3>
            <ul class="grid grid-cols-2 gap-2">
                <template x-for="item in others" x-bind:key="item.code">
                    <li>
                        <button
                            type="button"
                            x-on:click="to = item.code"
                            class="w-full rounded-xl border px-3 py-2 text-start transition focus:outline-2 focus:outline-offset-1 focus:outline-accent"
                            x-bind:class="item.code === to ? 'border-indigo-300 bg-indigo-50 dark:border-indigo-500/40 dark:bg-indigo-500/10' : 'border-zinc-200/80 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:hover:border-zinc-700 dark:hover:bg-zinc-800/50'"
                            x-bind:title="name(item.code)"
                        >
                            <span class="flex items-center gap-1.5 text-xs font-semibold text-zinc-500 dark:text-zinc-400">
                                <span aria-hidden="true" x-text="flag(item.code)"></span>
                                <span x-text="item.code"></span>
                            </span>
                            <span class="mt-0.5 block truncate text-sm font-semibold text-zinc-900 tabular-nums dark:text-white" x-text="money(item.value, item.code)"></span>
                        </button>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-t border-zinc-200/80 bg-zinc-50/70 px-4 py-2.5 text-xs text-zinc-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
        <p class="flex items-center gap-1.5">
            <flux:icon.lock-closed variant="micro" class="text-emerald-500" />
            {{ __('Runs in your browser. Your data is never sent to our servers.') }}
        </p>
        <p class="flex items-center gap-1.5" x-show="updatedText" x-cloak>
            <flux:icon.clock variant="micro" />
            <span x-text="updatedText"></span>
        </p>
    </div>
</div>
