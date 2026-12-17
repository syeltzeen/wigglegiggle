@php
    $hours = config('school.hours');
    $days = config('school.days');
    $pillars = [
        ['Safe & secure', 'CCTV, a locked entrance and pick-up only by people you name. You always know who is with your child.', 'coral', 'M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6Z'],
        ['Warm, caring staff', 'Patient caregivers who treat every child like their own, with a small number of children per adult.', 'leaf', 'M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z'],
        ['Healthy halal meals', 'Breakfast, lunch and tea cooked fresh every day. Tell us about allergies and we\'ll plan around them.', 'sun', 'M4 11h16a8 8 0 0 1-16 0Zm4-4c0-1.5 1-2 1-3.5M12 7c0-1.5 1-2 1-3.5M16 7c0-1.5 1-2 1-3.5'],
        ['Daily updates', 'Photos and a short note on WhatsApp, so you can see how their day is going while you work.', 'sky', 'M4 5h16v11H9l-5 4Z'],
    ];
    $tones = [
        'leaf' => 'bg-leaf-100 text-leaf-700',
        'sky' => 'bg-sky-100 text-sky-400',
        'sun' => 'bg-sun-100 text-sun-400',
        'coral' => 'bg-coral-100 text-coral-500',
    ];
    $day = [
        ['7:30', 'Drop-off', 'A quick hello at the door, then breakfast and free play.'],
        ['9:00', 'Morning circle', 'Doa together, songs and a story.'],
        ['9:30', 'Play & activities', 'Colouring, blocks, puzzles and simple crafts.'],
        ['10:30', 'Snack & outdoor time', 'Fresh air and running around in our play area.'],
        ['12:00', 'Lunch', 'A cooked halal lunch, then wash up.'],
        ['1:00', 'Nap time', 'A quiet, comfy rest in a calm room.'],
        ['3:30', 'Tea & bath', 'Afternoon tea and a freshen-up before going home.'],
        ['4:30', 'Free play & pick-up', 'Quiet play until you arrive, any time up to closing.'],
    ];
    $faqs = [
        ['What are your hours?', 'We are open '.$days.', '.$hours.', so you can drop off before work and pick up after. Half-day care in the morning is also available.'],
        ['What ages do you take?', 'Children aged 2 to 6. Tell us your child\'s age when you register and we\'ll let you know which group they will join.'],
        ['When do you open?', 'We plan to open in '.config('school.opening').'. Families who register their interest now hear the exact date first and are invited to visit before we open.'],
        ['What is included?', 'Meals, snacks, nap time and all activities. You only need to bring a change of clothes, diapers if needed, and any medicine with instructions.'],
        ['What if my child is sick?', 'For everyone\'s safety, children with fever or anything contagious should stay home. If your child feels unwell during the day, we will call you straight away.'],
        ['How much are the fees?', 'Fees will be announced before opening. Founding families get priority places and an opening offer.'],
        ['Does registering interest cost anything?', 'No. It\'s free and doesn\'t commit you to anything. We\'ll contact you with fees and a visit date.'],
    ];
@endphp

<x-layout>
    {{-- Hero --}}
    <section class="wave-bottom relative overflow-hidden bg-gradient-to-b from-leaf-50 to-cream" style="--wave-color: var(--color-cream)">
        <div aria-hidden="true" class="bg-dots absolute inset-0"></div>
        <x-doodles />
        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 pt-10 pb-20 sm:px-6 md:grid-cols-2 md:pt-16 md:pb-28">
            <div>
                <span class="reveal inline-flex items-center gap-2 rounded-full bg-sun-100 px-4 py-1.5 text-sm font-extrabold text-ink">
                    <span class="relative flex size-2.5"><span class="absolute inline-flex size-full animate-ping rounded-full bg-coral-400 opacity-75"></span><span class="relative inline-flex size-2.5 rounded-full bg-coral-500"></span></span>
                    Opening {{ config('school.opening') }}
                </span>
                <h1 class="reveal mt-5 font-display text-4xl leading-[1.05] font-extrabold text-ink sm:text-5xl lg:text-6xl">
                    Go to work with <span class="text-leaf-600">peace of mind</span>. We'll take <span class="relative whitespace-nowrap text-coral-500">good care<svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 120 12" fill="none" aria-hidden="true"><path d="M2 9c30-6 80-8 116-3" stroke="#fcc419" stroke-width="5" stroke-linecap="round"/></svg></span> of them.
                </h1>
                <p class="reveal mt-6 max-w-lg text-lg text-ink/75" style="--d: 120ms">
                    Wiggle &amp; Giggle is a new childcare centre{{ config('school.area') ? ' in '.config('school.area') : '' }} for children aged 2 to 6. Open {{ $days }}, {{ $hours }}, with home-cooked meals, nap time and lots of play in a caring Islamic environment.
                </p>
                <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap [&>a]:whitespace-nowrap" style="--d: 220ms">
                    <a href="{{ route('register') }}" class="btn-primary text-lg">Register interest, it's free</a>
                    <a href="{{ route('care') }}" class="btn-ghost text-lg">Care & hours</a>
                </div>
                <ul class="reveal mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-bold text-ink/70" style="--d: 320ms">
                    @foreach (['Open '.$hours, 'Full or half day', 'Meals included'] as $point)
                        <li class="flex items-center gap-1.5"><svg class="size-5 text-leaf-500" viewBox="0 0 20 20" fill="currentColor"><path d="M8 14.6 3.4 10l1.4-1.4L8 11.8l7.2-7.2 1.4 1.4Z"/></svg>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
            <x-hero-art class="reveal mx-auto w-full max-w-md md:max-w-none" style="--d: 150ms" />
        </div>
    </section>

    {{-- Pillars --}}
    <section class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <x-doodles set="b" />
        <div class="reveal relative mx-auto max-w-2xl text-center">
            <p class="font-extrabold tracking-wide text-coral-500 uppercase">Why parents choose us</p>
            <h2 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">A second home while you're at work</h2>
            <p class="mt-4 text-lg text-ink/70">Everything a working parent worries about, taken care of.</p>
        </div>
        <div class="relative mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pillars as $i => [$title, $text, $tone, $icon])
                <div class="group reveal rounded-3xl bg-white p-6 shadow-sm ring-1 ring-ink/5 transition duration-300 hover:-translate-y-2 hover:rotate-[-1.5deg] hover:shadow-xl" style="--d: {{ $i * 110 }}ms">
                    <div class="group-hover-wiggle grid size-14 place-items-center rounded-2xl {{ $tones[$tone] }}">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    </div>
                    <h3 class="mt-5 font-display text-xl font-bold">{{ $title }}</h3>
                    <p class="mt-2 text-ink/70">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Care options teaser --}}
    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="group reveal relative overflow-hidden rounded-[2rem] bg-sun-100 p-8 transition duration-300 hover:-rotate-1 hover:scale-[1.02] sm:p-10">
                <span class="rounded-full bg-white px-3 py-1 text-sm font-extrabold text-coral-500">Most popular</span>
                <h3 class="mt-4 font-display text-3xl font-extrabold">Full day care</h3>
                <p class="mt-1 font-bold text-ink/70">{{ $hours }}</p>
                <p class="mt-3 max-w-sm text-ink/75">Made for working parents. Breakfast, lunch, nap and tea, with play in between until you pick them up.</p>
                <a href="{{ route('care') }}" class="mt-6 inline-flex items-center gap-1 font-extrabold text-ink hover:text-leaf-700">See what's included <span aria-hidden="true">&rarr;</span></a>
                <div class="pointer-events-none absolute -right-6 -bottom-6 size-36 rounded-full bg-sun-400/25 transition duration-500 group-hover:scale-125"></div>
                <span aria-hidden="true" class="animate-bob absolute top-6 right-6 text-5xl">☀️</span>
            </div>
            <div class="group reveal relative overflow-hidden rounded-[2rem] bg-sky-100 p-8 transition duration-300 hover:rotate-1 hover:scale-[1.02] sm:p-10" style="--d: 120ms">
                <span class="rounded-full bg-white px-3 py-1 text-sm font-extrabold text-sky-400">Mornings</span>
                <h3 class="mt-4 font-display text-3xl font-extrabold">Half day care</h3>
                <p class="mt-1 font-bold text-ink/70">Morning until after lunch</p>
                <p class="mt-3 max-w-sm text-ink/75">For part-time work or a gentle start. Morning play, snack and lunch, then home for an afternoon with family.</p>
                <a href="{{ route('care') }}" class="mt-6 inline-flex items-center gap-1 font-extrabold text-ink hover:text-leaf-700">See what's included <span aria-hidden="true">&rarr;</span></a>
                <div class="pointer-events-none absolute -right-6 -bottom-6 size-36 rounded-full bg-sky-400/20 transition duration-500 group-hover:scale-125"></div>
                <span aria-hidden="true" class="animate-bob absolute top-6 right-6 text-5xl" style="animation-delay: -1s">🌤️</span>
            </div>
        </div>
    </section>

    {{-- A day at Wiggle & Giggle --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr] lg:items-start">
            <div class="reveal lg:sticky lg:top-28">
                <p class="font-extrabold tracking-wide text-coral-500 uppercase">A day with us</p>
                <h2 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Happy, calm and busy days</h2>
                <p class="mt-4 text-lg text-ink/70">A steady routine helps young children feel safe. Here's what a full day looks like.</p>
                <a href="{{ route('register') }}" class="btn-primary mt-6">Book a visit before we open</a>
            </div>
            <ol class="relative ml-4 space-y-4 border-l-4 border-dashed border-leaf-100 pl-8">
                @foreach ($day as $i => [$time, $title, $text])
                    <li class="group reveal relative rounded-2xl bg-white p-5 pl-6 shadow-sm ring-1 ring-ink/5 transition hover:translate-x-1 hover:shadow-md" style="--d: {{ $i * 70 }}ms">
                        <span aria-hidden="true" class="group-hover-wiggle absolute top-4 -left-[3rem] grid size-10 place-items-center rounded-full border-4 border-cream bg-white text-xl shadow-sm">{{ ['🚗', '🤲', '🧩', '🌳', '🍛', '😴', '🛁', '🎈'][$i] }}</span>
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <span class="font-display text-lg font-extrabold text-leaf-600">{{ $time }}</span>
                            <h3 class="font-display text-lg font-bold">{{ $title }}</h3>
                        </div>
                        <p class="mt-1 text-ink/70">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Founding families --}}
    <section class="px-4 sm:px-6">
        <div class="reveal relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-leaf-600 px-6 py-14 text-center text-white sm:px-12">
            <span aria-hidden="true" class="animate-float absolute top-8 left-[8%] hidden text-5xl sm:block">🎈</span>
            <span aria-hidden="true" class="animate-float-slow absolute right-[8%] bottom-10 hidden text-5xl sm:block">🧸</span>
            <span aria-hidden="true" class="animate-twinkle absolute top-10 right-[20%] text-3xl">✨</span>
            <div class="pointer-events-none absolute -top-10 -left-10 size-40 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -right-8 -bottom-16 size-56 rounded-full bg-sun-400/20"></div>
            <p class="relative font-extrabold tracking-wide text-sun-300 uppercase">Founding families</p>
            <h2 class="relative mx-auto mt-2 max-w-2xl font-display text-3xl font-extrabold sm:text-5xl">Save your child's place early</h2>
            <p class="relative mx-auto mt-4 max-w-xl text-lg text-white/85">We're taking a small number of children when we open. Register your interest today for a priority place, a visit before opening and our opening offer.</p>
            <div class="relative mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="btn-sun text-lg">Register interest 🎉</a>
                <button type="button" data-whatsapp class="btn border-2 border-white/40 text-lg text-white hover:bg-white/10">Ask us on WhatsApp</button>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="mx-auto max-w-3xl px-4 py-20 sm:px-6">
        <div class="reveal text-center">
            <p class="font-extrabold tracking-wide text-coral-500 uppercase">Questions</p>
            <h2 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Parents often ask</h2>
        </div>
        <div class="mt-10 space-y-3" data-faq>
            @foreach ($faqs as [$q, $a])
                <details class="group reveal rounded-2xl bg-white p-5 shadow-sm ring-1 ring-ink/5 transition hover:shadow-md open:ring-leaf-500/40" style="--d: {{ $loop->index * 60 }}ms">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-lg font-bold [&::-webkit-details-marker]:hidden">
                        {{ $q }}
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-leaf-100 text-leaf-700 transition group-open:rotate-45">
                            <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M8 3v10M3 8h10"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-ink/75">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>
</x-layout>
