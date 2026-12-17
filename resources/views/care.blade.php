@php
    $hours = config('school.hours');
    $options = [
        ['Full day', $hours, 'For working parents', ['Breakfast, lunch and afternoon tea', 'Nap time in a quiet room', 'Morning and afternoon play', 'Bath and freshen-up before home', 'Daily photo update on WhatsApp']],
        ['Half day', 'Morning until after lunch', 'For part-time work', ['Breakfast and lunch', 'Morning play and activities', 'Outdoor time', 'Daily photo update on WhatsApp']],
    ];
    $activities = [
        ['Free play', 'Blocks, pretend play, puzzles and toys chosen for their age.'],
        ['Arts & crafts', 'Colouring, painting and simple crafts to take home.'],
        ['Stories & songs', 'Picture books, nursery rhymes and nasyid.'],
        ['Doa & adab', 'Short daily doa and good manners, learnt naturally through the day.'],
        ['Outdoor play', 'Running, climbing and fresh air in a safe play area.'],
        ['Rest & quiet time', 'A proper nap after lunch so they stay happy all afternoon.'],
    ];
    $bring = ['Two sets of spare clothes', 'Diapers and wipes (if your child still uses them)', 'A water bottle with their name on it', 'A small blanket or comfort toy for nap time', 'Any medicine, with written instructions'];
@endphp

<x-layout title="Care & Hours" description="Full-day and half-day childcare for children aged 2 to 6. Open {{ config('school.days') }}, {{ $hours }}. Meals, nap time, play and daily updates included.">
    <x-page-hero eyebrow="Care & hours" title="Care that fits your working day" emoji="⏰">
        Open {{ config('school.days') }}, {{ $hours }}. Choose full day or half day, and we'll look after the rest.
    </x-page-hero>

    <section class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        <div class="mx-auto grid max-w-4xl gap-6 md:grid-cols-2">
            @foreach ($options as $i => [$name, $time, $for, $points])
                <div style="--d: {{ $i * 120 }}ms" @class(['reveal rounded-3xl p-8 shadow-sm ring-1 transition duration-300 hover:-translate-y-2 hover:shadow-xl', 'bg-leaf-600 text-white ring-leaf-600' => $i === 0, 'bg-white ring-ink/5' => $i === 1])>
                    <p @class(['text-sm font-extrabold uppercase tracking-wide', 'text-sun-300' => $i === 0, 'text-coral-500' => $i === 1])>{{ $for }}</p>
                    <h2 class="mt-1 font-display text-3xl font-extrabold">{{ $name }}</h2>
                    <p @class(['mt-1 font-bold', 'text-white/80' => $i === 0, 'text-leaf-600' => $i === 1])>{{ $time }}</p>
                    <ul class="mt-6 space-y-2">
                        @foreach ($points as $point)
                            <li class="flex gap-2"><svg class="mt-1 size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M8 14.6 3.4 10l1.4-1.4L8 11.8l7.2-7.2 1.4 1.4Z"/></svg>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}" @class(['mt-8 w-full', 'btn-sun' => $i === 0, 'btn-primary' => $i === 1])>Register interest</a>
                </div>
            @endforeach
        </div>
        <p class="mt-6 text-center text-ink/60">Fees will be announced before opening.</p>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="reveal text-center">
            <p class="font-extrabold tracking-wide text-coral-500 uppercase">How they spend the day</p>
            <h2 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Play, rest and good habits</h2>
            <p class="mx-auto mt-3 max-w-2xl text-lg text-ink/70">No pressure, no exams. Just a happy routine where children play, make friends and pick up good habits.</p>
        </div>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($activities as $i => [$name, $text])
                <div class="group reveal flex gap-4 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:rotate-[-1deg] hover:shadow-lg" style="--d: {{ $i * 80 }}ms">
                    <span @class(['group-hover-wiggle grid size-12 shrink-0 place-items-center rounded-2xl text-2xl', ['bg-leaf-100 text-leaf-700', 'bg-sun-100 text-ink', 'bg-sky-100 text-sky-400', 'bg-coral-100 text-coral-500', 'bg-grape-100 text-grape-400', 'bg-leaf-100 text-leaf-700'][$i]]) aria-hidden="true">{{ ['🧸', '🎨', '📚', '🤲', '🛝', '😴'][$i] }}</span>
                    <div>
                        <h3 class="font-display text-lg font-bold">{{ $name }}</h3>
                        <p class="mt-1 text-ink/70">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="reveal grid gap-8 rounded-[2.5rem] bg-sun-100 p-8 sm:p-12 md:grid-cols-2 md:items-center">
            <div>
                <h2 class="font-display text-3xl font-extrabold sm:text-4xl">What to bring <span class="animate-wiggle inline-block" aria-hidden="true">🎒</span></h2>
                <p class="mt-3 text-lg text-ink/75">Meals, snacks and activity materials are on us. Please label everything with your child's name.</p>
            </div>
            <ul class="space-y-3">
                @foreach ($bring as $item)
                    <li class="flex items-start gap-3 rounded-2xl bg-white/80 p-3 font-bold"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-sun-400 text-ink"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor"><path d="M8 14.6 3.4 10l1.4-1.4L8 11.8l7.2-7.2 1.4 1.4Z"/></svg></span>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layout>
