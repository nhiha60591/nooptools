@props(['url', 'placement'])

{{--
    Main button of a landing page. It opens in the same tab, because Microsoft Ads does not
    allow landing pages to open more windows. Each click sends "affiliate_click" to the
    dataLayer (Google Tag Manager) and to the Microsoft Ads tag in layouts/site, whose
    conversion goal has the same event action.
--}}
<a
    href="{{ $url }}"
    rel="sponsored noopener"
    x-data
    x-on:click="
        (window.dataLayer ??= []).push({ event: 'affiliate_click', placement: '{{ $placement }}' });
        (window.uetq ??= []).push('event', 'affiliate_click', { event_label: '{{ $placement }}' });
    "
    {{ $attributes->class('sheen group inline-flex items-center justify-center gap-2 rounded-xl bg-fuchsia-700 px-6 py-3.5 text-base font-semibold text-white shadow-sm transition hover:bg-fuchsia-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent') }}
>
    {{ $slot }}
    <flux:icon.arrow-right variant="mini" class="transition group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1" aria-hidden="true" />
</a>
