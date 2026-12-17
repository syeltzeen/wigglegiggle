@props(['eyebrow', 'title'])
<section class="wave-bottom bg-gradient-to-b from-leaf-50 to-cream" style="--wave-color: var(--color-cream)">
    <div class="mx-auto max-w-3xl px-4 pt-12 pb-20 text-center sm:px-6 md:pt-16">
        <p class="font-extrabold tracking-wide text-coral-500 uppercase">{{ $eyebrow }}</p>
        <h1 class="mt-2 font-display text-4xl font-extrabold sm:text-5xl">{{ $title }}</h1>
        @if ($slot->isNotEmpty())
            <p class="mt-4 text-lg text-ink/75">{{ $slot }}</p>
        @endif
    </div>
</section>
