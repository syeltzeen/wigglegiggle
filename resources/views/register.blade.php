<x-layout title="Register interest" description="Register your interest for Wiggle & Giggle childcare. Free, no commitment. Founding families get priority places and a visit before opening.">
    <x-page-hero eyebrow="Founding families" title="Register your interest" emoji="📝">
        It's free and takes one minute. We'll contact you with fees, the opening date and a time to come and visit.
    </x-page-hero>

    <section class="mx-auto grid max-w-6xl gap-8 px-4 pb-8 sm:px-6 lg:grid-cols-[1.5fr_1fr]">
        <form method="POST" action="{{ route('register.store') }}" class="reveal rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-ink/5 sm:p-10" novalidate>
            @csrf

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-coral-100 p-4 font-bold text-coral-500" role="alert">
                    Please check the highlighted fields below.
                </div>
            @endif

            {{-- Honeypot --}}
            <div class="hidden" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <fieldset>
                <legend class="font-display text-2xl font-extrabold">About you</legend>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="parent_name" class="field-label">Your name</label>
                        <input id="parent_name" name="parent_name" type="text" class="field" value="{{ old('parent_name') }}" required autocomplete="name" @error('parent_name') aria-invalid="true" aria-describedby="parent_name-error" @enderror>
                        @error('parent_name') <p id="parent_name-error" class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="field-label">Phone (WhatsApp)</label>
                        <input id="phone" name="phone" type="tel" inputmode="tel" class="field" placeholder="012-345 6789" value="{{ old('phone') }}" required autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                        @error('phone') <p id="phone-error" class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="field-label">Email <span class="font-normal text-ink/50">(optional)</span></label>
                        <input id="email" name="email" type="email" class="field" value="{{ old('email') }}" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email') <p id="email-error" class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-10">
                <legend class="font-display text-2xl font-extrabold">About your child</legend>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="child_name" class="field-label">Child's name</label>
                        <input id="child_name" name="child_name" type="text" class="field" value="{{ old('child_name') }}" required @error('child_name') aria-invalid="true" aria-describedby="child_name-error" @enderror>
                        @error('child_name') <p id="child_name-error" class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="child_dob" class="field-label">Date of birth</label>
                        <input id="child_dob" name="child_dob" type="date" class="field" value="{{ old('child_dob') }}" max="{{ now()->toDateString() }}" required @error('child_dob') aria-invalid="true" aria-describedby="child_dob-error" @enderror>
                        @error('child_dob') <p id="child_dob-error" class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <span class="field-label" id="programme-label">Care needed</span>
                        <div class="grid gap-3 sm:grid-cols-3" role="radiogroup" aria-labelledby="programme-label">
                            @foreach ($programmes as $value => $label)
                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-leaf-100 p-4 font-bold transition hover:-translate-y-0.5 hover:border-leaf-500/50 has-checked:scale-[1.02] has-checked:border-leaf-500 has-checked:bg-leaf-50">
                                    <input type="radio" name="programme" value="{{ $value }}" class="mt-1 size-4 accent-leaf-600" @checked(old('programme', 'full_day') === $value)>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('programme') <p class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="start_term" class="field-label">When would you like to start?</label>
                        <select id="start_term" name="start_term" class="field">
                            @foreach ($startTerms as $value => $label)
                                <option value="{{ $value }}" @selected(old('start_term') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="field-label">Anything we should know? <span class="font-normal text-ink/50">(optional)</span></label>
                        <textarea id="message" name="message" rows="3" class="field" placeholder="e.g. your working hours, allergies, anything about your child">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1.5 text-sm font-bold text-coral-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <button type="submit" data-confetti class="btn-primary mt-8 w-full text-lg sm:w-auto">Register my interest 🎉</button>
            <p class="mt-3 text-sm text-ink/60">We only use your details to contact you about Wiggle &amp; Giggle. No spam.</p>
        </form>

        <aside class="reveal space-y-5" style="--d: 150ms">
            <div class="rounded-[2rem] bg-sun-100 p-7">
                <h2 class="font-display text-2xl font-extrabold">Founding-family perks <span class="animate-twinkle inline-block" aria-hidden="true">⭐</span></h2>
                <ul class="mt-4 space-y-3 font-bold">
                    @foreach (['A priority place when we open', 'A visit to see the centre before opening', 'Our opening offer', 'First to know the opening date'] as $perk)
                        <li class="flex gap-3"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full bg-sun-400 text-ink"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor"><path d="M8 14.6 3.4 10l1.4-1.4L8 11.8l7.2-7.2 1.4 1.4Z"/></svg></span>{{ $perk }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-[2rem] bg-white p-7 shadow-sm ring-1 ring-ink/5">
                <h2 class="font-display text-xl font-extrabold">Prefer to chat?</h2>
                <p class="mt-2 text-ink/70">Ask us anything about hours, fees or location.</p>
                <button type="button" data-whatsapp class="btn mt-4 w-full bg-[#25D366] text-white hover:bg-[#1ebe5a]">WhatsApp us</button>
            </div>
        </aside>
    </section>
</x-layout>
