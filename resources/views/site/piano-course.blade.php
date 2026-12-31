@php
    $appName = config('app.name');

    $lesson = [
        'slug' => 'four-chord-lesson',
        'locale' => 'en',
        'options' => ['rhythm' => 'held'],
        'labels' => [
            'keyboard' => 'Piano keyboard',
            'find_keys' => ':chord uses :notes. Tap the three colored keys, together or one at a time.',
            'chord_done' => 'That was :chord.',
            'finished' => 'You have found all four chords. Now play them in a rhythm below.',
            'listening' => 'Listen, and watch which keys move from chord to chord.',
        ],
    ];

    $facts = [
        'Price' => "{$course['price']}, paid once. No subscription.",
        'Refunds' => "Money back within {$course['refund_days']} days of buying, even if you have not finished the course.",
        'Access' => 'For life, including future updates.',
        'Lessons' => 'Nine modules with 300 videos, about 25 hours in total. They are in English, with subtitles in six languages.',
        'Where it works' => 'Online on a phone, tablet or computer. You can also download ebooks for offline use. Their built-in video and audio need a compatible ebook reader.',
        'What you need' => 'A piano, or a keyboard with full-size keys. 61 keys are enough to start.',
        'Teacher' => 'Robin Hall, who answers lesson questions by email. There is also a student community.',
    ];

    $modules = [
        'Rhythm-style piano' => 'Party rhythms, ballad patterns and common song progressions.',
        'Blues and rock ’n’ roll' => 'Rhythms you can reuse across many classic songs.',
        'Chords' => 'Inversions, so you can change chords without jumping around the keyboard.',
        'Advanced chords' => 'Richer chords, learned through practice progressions.',
        'Ballads and improvisation' => 'Making up your own melodies over chords.',
        'Jazz' => 'Jazz chords, runs, riffs and blues scales.',
        'Advanced blues' => 'Improvising over blues progressions.',
        'Classical and reading music' => 'Sheet music, with pieces by Beethoven, Bach, Chopin and others.',
        'Scales and exercises' => 'Practice in every key, plus ways to remember it.',
    ];

    $week = [
        ['days' => 'Days 1 and 2', 'title' => 'Learn the four chord shapes', 'text' => 'Play C, G, Am and F with your right hand until you can find each one without looking it up.', 'tool' => 'piano-chord-finder', 'link' => 'Look up any chord'],
        ['days' => 'Days 3 and 4', 'title' => 'Change chords in time', 'text' => 'Set 60 beats per minute and play one chord every four beats. If a change is late, slow down.', 'tool' => 'metronome', 'link' => 'Open the metronome'],
        ['days' => 'Days 5 and 6', 'title' => 'Read a few notes', 'text' => 'Spend five minutes a day naming notes on the treble staff. Reading gets easier in small doses.', 'tool' => 'piano-note-trainer', 'link' => 'Practice reading notes'],
        ['days' => 'Day 7', 'title' => 'Play a song', 'text' => 'Look for a song that uses these four chords, and hum the tune while you play them.', 'tool' => 'virtual-piano', 'link' => 'Play the online piano'],
    ];

    $faq = [
        'Do I have to read music first?' => 'No. Pianoforall starts with chord shapes and rhythms you copy from video, and brings in reading music gradually. If reading is your main goal, a course that starts with notation will suit you better.',
        'Am I too old to start?' => 'The course is made for adult beginners, and Pianoforall says it has students in their 60s, 70s and 80s. There is no timetable, so you can repeat a lesson as often as you like.',
        'How long does it take?' => 'It depends on how often you practice. Pianoforall says the full course typically takes months rather than years. Short daily practice usually works better than one long session a week.',
        'Can I use a small keyboard?' => 'Yes, if the keys are full size. 61 keys are enough to start. For the classical module, 88 weighted keys are better.',
        'Who do I pay, and who handles refunds?' => "You buy from Pianoforall, and ClickBank processes the payment and any refund. {$appName} does not take payments or see your card details.",
    ];

    /* Word for word from the affiliate pack (docs/AFFILIATE-PACK); its rules do not allow changes. */
    $testimonials = [
        ['quote' => 'The lessons allow you to play and hear recognizable rhythms, while at the same time you are learning chords and music theory: a great way to learn! I actually look forward to practice every day.', 'name' => 'John Cheeseman', 'place' => 'Michigan, USA'],
        ['quote' => 'I find your videos along with the books so easy to understand, though I have to practice many, many times before I get my hands working together!! I am plodding along at my own pace and even like practicing! Can’t thank you enough!', 'name' => 'Ann Thomas', 'place' => 'Ross-on-Wye, England'],
        ['quote' => 'The video clips are also excellent — actually to see what I should be doing is so helpful. The fact that I can return over and again to any part I feel I need to improve is a much better way of proceeding. You can’t phone up a piano tutor every five minutes if you have forgotten something.', 'name' => 'Rosalind Smith', 'place' => 'East Ayrshire, Scotland'],
    ];

    /* The modules are drawn as white keys C to D; these white keys have a black key on their right. */
    $blackKeysAfter = [1, 2, 4, 5, 6, 8];

    $headingClasses = 'text-2xl font-semibold tracking-tight text-balance text-zinc-900 sm:text-3xl dark:text-white';
@endphp

<x-layouts::site
    :title="'Learn Piano at Home, Starting With Four Chords - ' . $appName"
    description="Try a free four-chord piano lesson in your browser, then see what the Pianoforall video course for adult beginners covers, what it costs and who it suits."
    :alternates="$alternates"
    focused
>
    {{-- Microsoft Ads: the label must be at the top, at least as large as the main text, and stand out from the background. --}}
    <div class="border-b border-amber-300 bg-amber-100 text-amber-950 dark:border-amber-500/30 dark:bg-amber-950 dark:text-amber-100">
        <p class="mx-auto max-w-7xl px-4 py-2.5 text-base sm:px-6 lg:px-8">
            <strong class="font-semibold">Advertisement.</strong>
            {{ $appName }} is an independent affiliate. We may earn a commission if you buy Pianoforall through links on this page, at no extra cost to you.
        </p>
    </div>

    {{-- "dark" keeps the stage dark in both themes. --}}
    <section
        class="stage dark"
        x-data
        x-on:pointermove="if ($event.pointerType === 'mouse') { const box = $el.getBoundingClientRect(); $el.style.setProperty('--x', `${$event.clientX - box.left}px`); $el.style.setProperty('--y', `${$event.clientY - box.top}px`) }"
    >
        <div class="stage-light -left-24" style="--aim: -16deg; --light-delay: 0.1s" aria-hidden="true"></div>
        <div class="stage-light -right-16" style="--aim: 12deg; --light-delay: 0.45s" aria-hidden="true"></div>
        <div class="stage-glow" aria-hidden="true"></div>

        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 pt-10 pb-16 sm:px-6 lg:grid-cols-2 lg:gap-14 lg:px-8 lg:pt-16 lg:pb-24">
            <div>
                <h1 class="text-4xl font-semibold tracking-tight text-balance text-white sm:text-5xl xl:text-6xl">
                    @foreach (explode(' ', 'Learn piano at home, starting with four chords') as $word)
                        <span class="inline-block motion-safe:animate-fade-up" style="--stagger: {{ $loop->index }}">{{ $word }}</span>
                    @endforeach
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-zinc-200">
                    C, G, Am and F are behind a great many pop songs. Try them on this keyboard now. If you like learning this way, Pianoforall is a video course for adult beginners that also starts with chords and rhythm, and leaves reading music for later.
                </p>
                <x-affiliate-button :url="$courseUrl" placement="hero" class="mt-7 max-sm:w-full">See the Pianoforall course</x-affiliate-button>
                <p class="mt-3 text-sm text-zinc-300">{{ $course['price'] }} once, with a {{ $course['refund_days'] }}-day refund. Checked on {{ $checkedAt }}.</p>
            </div>

            <div
                id="lesson"
                class="min-w-0 overflow-hidden rounded-2xl border border-white/15 bg-zinc-950/85 shadow-2xl shadow-black/50"
                x-data="toolOwnView({{ \Illuminate\Support\Js::from($lesson) }})"
            >
                <div class="min-h-[33rem]">
                    <p x-show="! tool && ! error" class="p-6 text-sm text-zinc-500 motion-safe:animate-pulse">Loading the keyboard…</p>
                    <p x-show="error" x-cloak class="p-6 text-sm text-red-700 dark:text-red-300" x-text="error"></p>

                    <template x-if="tool">
                        <div x-init="tool.preview()">
                            <div class="p-4 sm:p-5">
                                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Free lesson: your first four chords</h2>
                                <div class="mt-4 grid grid-cols-4 gap-2" role="group" aria-label="Chords">
                                    <template x-for="(chord, position) in tool.chords" x-bind:key="chord.symbol">
                                        <button
                                            type="button"
                                            class="flex h-12 cursor-pointer items-center justify-center gap-1 rounded-xl border text-lg font-semibold transition motion-safe:active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                            x-bind:class="tool.index === position
                                                ? 'border-fuchsia-600 bg-fuchsia-50 text-fuchsia-800 shadow-lg shadow-fuchsia-500/30 dark:border-fuchsia-500 dark:bg-fuchsia-500/15 dark:text-fuchsia-200'
                                                : 'border-zinc-200 text-zinc-700 hover:border-zinc-400 dark:border-zinc-700 dark:text-zinc-200 dark:hover:border-zinc-500'"
                                            x-bind:aria-pressed="tool.index === position"
                                            x-on:click="tool.choose(position)"
                                        >
                                            <span x-text="chord.symbol"></span>
                                            <span x-show="tool.done.includes(position)" class="text-emerald-600 motion-safe:animate-pop dark:text-emerald-400">
                                                <flux:icon.check variant="micro" aria-hidden="true" />
                                                <span class="sr-only">found</span>
                                            </span>
                                        </button>
                                    </template>
                                </div>
                                <p class="mt-4 min-h-12 text-base text-zinc-600 dark:text-zinc-300" role="status" x-text="tool.message"></p>
                            </div>

                            @include('tools.partials.music.keyboard', ['labels' => $lesson['labels'], 'trails' => true])

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-200/80 p-4 sm:p-5 dark:border-zinc-800">
                                <label class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                                    Rhythm
                                    <select x-model="options.rhythm" class="tool-select">
                                        <option value="held">Held chords</option>
                                        <option value="steady">Steady beat</option>
                                        <option value="broken">Broken chords</option>
                                    </select>
                                </label>
                                <flux:button icon="play" x-show="! tool.playing" x-on:click="tool.toggle()">Play all four</flux:button>
                                <flux:button icon="stop" x-show="tool.playing" x-on:click="tool.toggle()">Stop</flux:button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl items-center gap-x-14 gap-y-8 px-4 py-16 sm:px-6 lg:grid-cols-5 lg:px-8 lg:py-24">
        <div class="reveal lg:col-span-2">
            <h2 class="{{ $headingClasses }}">Watch a real lesson from the course</h2>
            <p class="mt-4 leading-relaxed text-zinc-600 dark:text-zinc-400">This sample teaches a ballad built on broken chords, the same idea as the “Broken chords” rhythm in the free lesson above. It runs for five and a half minutes, long enough to tell whether the teaching style suits you.</p>
            <x-affiliate-button :url="$courseUrl" placement="video" class="mt-6 max-sm:w-full">Explore Pianoforall</x-affiliate-button>
        </div>
        <div class="lay-flat lg:col-span-3" x-data="{ playing: false }">
            {{-- Vimeo is contacted only after a click, so visitors who do not watch are not tracked by it. --}}
            <div class="relative aspect-video overflow-hidden rounded-2xl bg-black">
                <button type="button" x-show="! playing" x-on:click="playing = true" class="group absolute inset-0 cursor-pointer focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-accent">
                    <img src="{{ asset('images/pianoforall/sample-lesson.webp') }}" width="1280" height="721" loading="lazy" alt="" class="size-full object-cover transition duration-700 ease-out-expo motion-safe:group-hover:scale-105" />
                    <span class="absolute inset-0 flex items-center justify-center">
                        <span class="ring-out absolute size-18 rounded-full bg-white opacity-0"></span>
                        <span class="relative flex size-18 items-center justify-center rounded-full bg-white text-zinc-900 shadow-lg transition group-hover:scale-110">
                            <flux:icon.play variant="solid" class="ms-1 size-8" aria-hidden="true" />
                        </span>
                    </span>
                    <span class="sr-only">Play the sample lesson, The Amazing Broken Chord Ballad</span>
                </button>
                <template x-if="playing">
                    <iframe src="https://player.vimeo.com/video/952479218?dnt=1&amp;autoplay=1&amp;autopause=0" title="Pianoforall sample lesson: The Amazing Broken Chord Ballad" allow="autoplay; fullscreen; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" class="absolute inset-0 size-full"></iframe>
                </template>
            </div>
            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Video by Pianoforall. It plays from Vimeo.</p>
        </div>
    </section>

    <section class="border-y border-zinc-200/70 bg-zinc-50/70 dark:border-zinc-800/80 dark:bg-zinc-900/40">
        <div class="mx-auto grid max-w-7xl gap-x-14 gap-y-8 px-4 py-16 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div>
                <h2 class="{{ $headingClasses }}">What you get with Pianoforall</h2>
                <p class="mt-4 leading-relaxed text-zinc-600 dark:text-zinc-400">These details come from Pianoforall’s website and affiliate guide, checked on {{ $checkedAt }}. The price can change, so confirm it there before you buy.</p>
                <figure class="lay-flat mt-6">
                    <img src="{{ asset('images/pianoforall/course-player.webp') }}" width="1200" height="663" loading="lazy" alt="The Pianoforall course player: a lesson list on the left and a video of a piano keyboard on the right" class="w-full rounded-xl border border-zinc-200 dark:border-zinc-800" />
                    <figcaption class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">The online course player</figcaption>
                </figure>
            </div>
            <dl class="divide-y divide-zinc-200 lg:col-span-2 dark:divide-zinc-800">
                @foreach ($facts as $term => $detail)
                    <div class="reveal grid gap-1 py-4 first:pt-0 last:pb-0 sm:grid-cols-[10rem_1fr] sm:gap-6">
                        <dt class="font-semibold text-zinc-900 dark:text-white">{{ $term }}</dt>
                        <dd class="leading-relaxed text-zinc-600 dark:text-zinc-300">{{ $detail }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="stage dark">
        <div class="stage-light left-1/4" style="--aim: -6deg" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 pt-16 pb-16 sm:px-6 lg:px-8 lg:pt-24 xl:pb-0">
            <h2 class="{{ $headingClasses }}">What the nine modules cover</h2>
            <div class="relative mt-10 border-t-4 border-rose-800">
                <ol class="grid gap-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-9">
                    @foreach ($modules as $module => $summary)
                        <li
                            class="key-drop group flex gap-4 rounded-md bg-linear-to-b from-zinc-200 to-white to-30% p-5 text-zinc-900 transition duration-150 hover:to-amber-100 sm:last:col-span-2 lg:last:col-span-1 xl:h-[27rem] xl:flex-col xl:justify-end xl:gap-2 xl:rounded-t-none xl:rounded-b-none xl:px-3 xl:pb-8 motion-safe:xl:hover:translate-y-2"
                            style="--key: {{ $loop->index }}"
                        >
                            <span class="w-5 shrink-0 text-lg font-semibold text-fuchsia-700 tabular-nums xl:text-2xl" aria-hidden="true">{{ $loop->iteration }}</span>
                            <div>
                                <h3 class="font-semibold xl:text-[15px] xl:leading-snug">{{ $module }}</h3>
                                <p class="mt-1 leading-relaxed text-zinc-600 xl:text-sm xl:leading-normal">{{ $summary }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="pointer-events-none absolute inset-x-0 top-0 h-40 max-xl:hidden" aria-hidden="true">
                    @foreach ($blackKeysAfter as $position)
                        <span class="absolute top-0 h-full w-[5.5%] -translate-x-1/2 rounded-b-md border-x-2 border-b-8 border-zinc-800 bg-zinc-950 shadow-xl shadow-black/60" style="left: {{ round($position / count($modules) * 100, 3) }}%"></span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:pt-24">
        <h2 class="{{ $headingClasses }}">Is it right for you?</h2>
        <div class="mt-8 grid gap-10 md:grid-cols-2">
            <div>
                <h3 class="font-semibold text-zinc-900 dark:text-white">A good fit if you</h3>
                <ul class="mt-4 space-y-3 text-zinc-600 dark:text-zinc-300">
                    @foreach (['want to play pop, blues, ballads or jazz rather than work through a classical method', 'would rather copy a rhythm from a video than start from a page of notes', 'want to pay once and learn at your own pace', 'played years ago and want to start again'] as $item)
                        <li class="reveal flex gap-3"><flux:icon.check variant="mini" class="mt-0.5 shrink-0 text-emerald-600 dark:text-emerald-400" aria-hidden="true" /><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-zinc-900 dark:text-white">Look elsewhere if you</h3>
                <ul class="mt-4 space-y-3 text-zinc-600 dark:text-zinc-300">
                    @foreach (['want someone to watch you play and correct your hands; a local teacher can do that and a video cannot', 'are preparing for graded classical exams', 'want to read sheet music from the first lesson', 'want an app that listens and scores your playing; these are video lessons', 'only want to learn one song; a free video may be all you need'] as $item)
                        <li class="reveal flex gap-3"><flux:icon.x-mark variant="mini" class="mt-0.5 shrink-0 text-zinc-400 dark:text-zinc-500" aria-hidden="true" /><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <h2 class="{{ $headingClasses }}">What students say</h2>
        <p class="mt-4 max-w-2xl leading-relaxed text-zinc-600 dark:text-zinc-400">Pianoforall chose and supplied these quotes. How far you get depends on how much you practice.</p>
        <div class="mt-8 grid gap-10 md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <figure class="reveal">
                    <blockquote class="text-lg leading-relaxed text-zinc-700 dark:text-zinc-300">“{{ $testimonial['quote'] }}”</blockquote>
                    <figcaption class="mt-4 text-sm text-zinc-500 dark:text-zinc-400"><span class="font-semibold text-zinc-900 dark:text-white">{{ $testimonial['name'] }}</span>, {{ $testimonial['place'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    <section class="border-y border-zinc-200/70 bg-zinc-50/70 dark:border-zinc-800/80 dark:bg-zinc-900/40">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="{{ $headingClasses }}">Not ready to buy? Try a free first week</h2>
            <p class="mt-4 max-w-2xl leading-relaxed text-zinc-600 dark:text-zinc-400">Fifteen minutes a day is enough to find out whether you enjoy it. The tools are free and need no account.</p>
            <div class="steps relative mt-10">
                <div class="steps-line absolute start-[7px] top-2 bottom-2 w-0.5 origin-top bg-fuchsia-600 lg:start-0 lg:end-0 lg:top-[7px] lg:bottom-auto lg:h-0.5 lg:w-auto lg:origin-left dark:bg-fuchsia-400" aria-hidden="true"></div>
                <ol class="grid gap-10 ps-8 lg:grid-cols-4 lg:gap-8 lg:ps-0 lg:pt-10">
                    @foreach ($week as $step)
                        <li class="reveal relative">
                            <span class="absolute -start-8 top-0.5 size-4 rounded-full border-4 border-fuchsia-600 bg-white lg:start-0 lg:-top-10 dark:border-fuchsia-400 dark:bg-zinc-900" aria-hidden="true"></span>
                            <p class="text-sm font-medium text-fuchsia-700 dark:text-fuchsia-400">{{ $step['days'] }}</p>
                            <h3 class="mt-1 font-semibold text-zinc-900 dark:text-white">{{ $step['title'] }}</h3>
                            <p class="mt-2 leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $step['text'] }}</p>
                            <a href="{{ route('tools.show', ['tool' => $step['tool']]) }}" class="mt-3 inline-block font-medium text-indigo-600 underline underline-offset-4 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">{{ $step['link'] }}</a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-x-14 gap-y-8 px-4 py-16 sm:px-6 lg:grid-cols-3 lg:px-8">
        <h2 class="{{ $headingClasses }}">Questions before you start</h2>
        <div class="divide-y divide-zinc-200 border-y border-zinc-200 lg:col-span-2 dark:divide-zinc-800 dark:border-zinc-800">
            @foreach ($faq as $question => $answer)
                <details class="faq-item group" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 font-semibold text-zinc-900 focus-visible:outline-2 focus-visible:outline-accent dark:text-white [&::-webkit-details-marker]:hidden">
                        {{ $question }}
                        <flux:icon.chevron-down variant="mini" class="shrink-0 text-zinc-400 transition duration-300 group-open:rotate-180" aria-hidden="true" />
                    </summary>
                    <p class="max-w-2xl pb-5 leading-relaxed text-zinc-600 dark:text-zinc-400">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </section>

    <section class="stage dark">
        <div class="stage-light right-[8%]" style="--aim: 8deg" aria-hidden="true"></div>
        <div class="reveal mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <h2 class="max-w-3xl text-3xl font-semibold tracking-tight text-balance text-white sm:text-5xl">Enjoyed the four chords? See where the course goes next.</h2>
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-zinc-200">If it turns out not to suit you, you have {{ $course['refund_days'] }} days from the purchase to ask for a refund.</p>
            <x-affiliate-button :url="$courseUrl" placement="footer" class="mt-7 max-sm:w-full">See the Pianoforall course</x-affiliate-button>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="mt-8 max-w-3xl text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
            The course buttons go through ClickBank, which sets a cookie so that we are credited if you buy. If you came from an ad, the link also passes on which ad you clicked. {{ $appName }} is not the official Pianoforall website. Read our <a href="{{ route('site.privacy') }}" class="underline underline-offset-4 hover:text-zinc-800 dark:hover:text-zinc-200">Privacy Policy</a> and <a href="{{ route('site.terms') }}" class="underline underline-offset-4 hover:text-zinc-800 dark:hover:text-zinc-200">Terms of Use</a>.
        </p>
    </section>
</x-layouts::site>
