<x-layout title="Thank you">
    <section class="mx-auto max-w-2xl px-4 py-20 text-center sm:px-6">
        <div class="relative mx-auto w-fit">
            <x-logo-mark class="mx-auto size-24 animate-float" />
            <span aria-hidden="true" class="animate-twinkle absolute -top-2 -right-6 text-3xl">✨</span>
            <span aria-hidden="true" class="animate-bob absolute -bottom-1 -left-8 text-3xl">🎉</span>
        </div>
        <h1 class="reveal mt-6 font-display text-4xl font-extrabold sm:text-5xl">
            Thank you{{ session('enquiry_name') ? ', '.session('enquiry_name') : '' }}!
        </h1>
        <p class="mt-4 text-lg text-ink/75">We've received your registration of interest. We'll contact you soon with the opening date, fees and a time to visit, insya-Allah.</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('care') }}" class="btn-primary">See care &amp; hours</a>
            <a href="{{ route('home') }}" class="btn-ghost">Back to home</a>
        </div>
    </section>
</x-layout>
