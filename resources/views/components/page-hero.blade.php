@props(['eyebrow', 'title', 'emoji' => null])
<section class="wave-bottom relative overflow-hidden bg-gradient-to-b from-leaf-50 to-cream" style="--wave-color: var(--color-cream)">
    <div aria-hidden="true" class="bg-dots absolute inset-0"></div>
    <x-doodles />
    <div class="relative mx-auto max-w-3xl px-4 pt-12 pb-20 text-center sm:px-6 md:pt-16">
        @if ($emoji)
            <span aria-hidden="true" class="reveal mb-2 inline-block"><span class="animate-bob inline-block text-5xl">{{ $emoji }}</span></span>
        @endif
        <p class="reveal font-extrabold tracking-wide text-coral-500 uppercase">{{ $eyebrow }}</p>
        <h1 class="reveal mt-2 font-display text-4xl font-extrabold sm:text-5xl" style="--d: 80ms">{{ $title }}</h1>
        @if ($slot->isNotEmpty())
            <p class="reveal mt-4 text-lg text-ink/75" style="--d: 160ms">{{ $slot }}</p>
        @endif
    </div>
</section>
