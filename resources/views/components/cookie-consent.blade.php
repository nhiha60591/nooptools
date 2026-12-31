{{-- Cookie banner: shown until the visitor accepts or declines analytics and ad measurement; reopened from the footer's "Cookie settings". --}}
<div
    x-data="cookieConsent"
    x-show="open"
    x-on:cookie-consent:open.window="open = true"
    x-transition.opacity.duration.200ms
    x-cloak
    role="dialog"
    aria-live="polite"
    aria-label="{{ __('Cookie settings') }}"
    class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-xl rounded-2xl border border-zinc-200 bg-white/95 p-4 shadow-lg backdrop-blur sm:inset-x-6 dark:border-zinc-700 dark:bg-zinc-900/95"
    data-test="cookie-consent"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
        <p class="flex-1 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">
            {{ __('We use cookies for analytics and to measure our ads. What you enter into tools never leaves your browser.') }}
            <a href="{{ route('site.privacy') }}" class="font-medium text-indigo-600 underline decoration-indigo-300 underline-offset-2 hover:decoration-indigo-600 dark:text-indigo-400 dark:decoration-indigo-500/40">{{ __('Privacy Policy') }}</a>
        </p>

        <div class="flex shrink-0 gap-2">
            <flux:button size="sm" variant="ghost" x-on:click="choose(false)">{{ __('Decline') }}</flux:button>
            <flux:button size="sm" variant="primary" x-on:click="choose(true)">{{ __('Accept') }}</flux:button>
        </div>
    </div>
</div>
