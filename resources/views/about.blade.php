@php
    $promises = [
        ['Safety first', 'CCTV in every room, a locked entrance, and children only go home with the adults you have named.', 'bg-coral-100 text-coral-500'],
        ['Small groups', 'Few children per caregiver, so every child gets attention, comfort and a cuddle when they need it.', 'bg-leaf-100 text-leaf-700'],
        ['Clean every day', 'Toys, floors and nap mats cleaned daily. Shoes off inside, hands washed before every meal.', 'bg-sky-100 text-sky-400'],
        ['Fresh halal food', 'Home-style meals cooked on site, with a weekly menu you can see in advance.', 'bg-sun-100 text-ink'],
        ['Islamic environment', 'Doa before meals and sleep, gentle reminders about good manners, and a caring Muslim team.', 'bg-grape-100 text-grape-400'],
        ['You\'re always in the loop', 'Daily photos and notes on WhatsApp, and we call you right away if anything comes up.', 'bg-leaf-100 text-leaf-700'],
    ];
@endphp

<x-layout title="Our Promise" description="Why working parents trust Wiggle & Giggle: safety first, small groups, clean rooms, fresh halal meals, a caring Islamic environment and daily updates.">
    <x-page-hero eyebrow="Our promise" title="Your child, cared for like family" emoji="🤗">
        Leaving your child while you work is never easy. Here's how we make sure they're safe, happy and well looked after every day.
    </x-page-hero>

    <section class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($promises as $i => [$title, $text, $tone])
                <div class="group reveal rounded-3xl bg-white p-7 shadow-sm ring-1 ring-ink/5 transition duration-300 hover:-translate-y-2 hover:rotate-[-1deg] hover:shadow-xl" style="--d: {{ ($i % 3) * 110 }}ms">
                    <span class="group-hover-wiggle grid size-12 place-items-center rounded-2xl {{ $tone }}">
                        <svg class="size-6" viewBox="0 0 20 20" fill="currentColor"><path d="M8 14.6 3.4 10l1.4-1.4L8 11.8l7.2-7.2 1.4 1.4Z"/></svg>
                    </span>
                    <h2 class="mt-5 font-display text-xl font-bold">{{ $title }}</h2>
                    <p class="mt-2 text-ink/70">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="reveal grid items-center gap-10 rounded-[2.5rem] bg-white p-8 shadow-sm ring-1 ring-ink/5 sm:p-12 md:grid-cols-[auto_1fr]">
            <x-logo-mark class="animate-wiggle mx-auto size-28 md:size-36" />
            <div>
                <p class="font-extrabold tracking-wide text-coral-500 uppercase">Why "Wiggle &amp; Giggle"?</p>
                <h2 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Because that's how childhood should feel</h2>
                <p class="mt-4 text-lg text-ink/70">Children are happiest when they're free to move, play and laugh. So we built our days around just that: plenty of wiggling, lots of giggling, and a calm, caring place to rest in between, while you're at work.</p>
                <a href="{{ route('register') }}" class="btn-primary mt-6">Register interest</a>
            </div>
        </div>
    </section>
</x-layout>
