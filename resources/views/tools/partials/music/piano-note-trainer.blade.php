<div class="grid items-center gap-6 p-4 sm:p-6 md:grid-cols-2">
    <div class="mx-auto w-full max-w-sm rounded-xl border border-zinc-200/80 bg-white p-4 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100" dir="ltr" role="img" aria-label="{{ $labels['staff'] }}" x-html="tool.staff"></div>

    <div class="flex flex-col gap-5">
        <p
            class="min-h-7 text-lg font-semibold"
            role="status"
            x-bind:class="{ correct: 'text-emerald-600 dark:text-emerald-400', wrong: 'text-red-600 dark:text-red-400' }[tool.status] ?? 'text-zinc-900 dark:text-white'"
            x-text="tool.message"
        ></p>

        <dl class="grid grid-cols-2 gap-2 sm:grid-cols-4 md:grid-cols-2 lg:grid-cols-4">
            @foreach (['score' => '`${tool.correct} / ${tool.answered}`', 'accuracy' => 'tool.accuracy', 'streak' => 'tool.streak', 'best_streak' => 'tool.best'] as $stat => $value)
                <div class="rounded-xl border border-zinc-200/80 px-3 py-2 dark:border-zinc-700">
                    <dt class="text-xs text-zinc-500 dark:text-zinc-400">{{ $labels[$stat] }}</dt>
                    <dd class="text-xl font-semibold text-zinc-900 tabular-nums dark:text-white" x-text="{{ $value }}"></dd>
                </div>
            @endforeach
        </dl>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button size="sm" icon="light-bulb" x-on:click="tool.hint()">{{ $labels['hint'] }}</flux:button>
            <flux:button size="sm" icon="forward" x-on:click="tool.next()">{{ $labels['skip'] }}</flux:button>
            <flux:button size="sm" variant="ghost" icon="arrow-path" x-on:click="tool.reset()">{{ $labels['reset'] }}</flux:button>
            @include('tools.partials.music.midi')
        </div>
    </div>
</div>

@include('tools.partials.music.keyboard')
