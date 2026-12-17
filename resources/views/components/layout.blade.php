@props(['title' => null, 'description' => null])
@php
    $area = config('school.area');
    $siteName = config('app.name');
    $pageTitle = $title ? $title.' | '.$siteName : $siteName.' | Opening '.config('school.opening').($area ? ' in '.$area : '');
    $pageDescription = $description ?? 'Pelita Kids is a new childcare centre for working parents. Safe, loving care for children aged 2 to 6, '.config('school.days').', '.config('school.hours').'. Meals, nap time, play and daily updates. Register your interest for a founding-family place.';
    $nav = [
        ['home', 'Home'],
        ['care', 'Care & Hours'],
        ['about', 'Our Promise'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @unless (app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @endunless
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0e8a6b">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>document.documentElement.classList.add('js')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Skip to content</a>

    {{-- Opening soon ribbon --}}
    <div class="bg-ink text-center text-sm font-bold text-white">
        <a href="{{ route('register') }}" class="block px-4 py-2 hover:underline">
            <span class="text-sun-300">Opening {{ config('school.opening') }}.</span>
            Founding-family places are limited. Register your interest &rarr;
        </a>
    </div>

    <header class="sticky top-0 z-40 border-b border-leaf-100/70 bg-cream/90 backdrop-blur" data-header>
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5" aria-label="{{ $siteName }} home">
                <x-logo-mark class="group-hover-wiggle size-11" />
                <span class="leading-none">
                    <x-rainbow-text :text="config('app.name')" class="block font-display text-2xl font-extrabold" />
                    <span class="block text-xs font-bold tracking-wide text-ink/60 uppercase">Childcare Centre{{ $area ? ' · '.$area : '' }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
                @foreach ($nav as [$route, $label])
                    <a href="{{ route($route) }}" @class([
                        'rounded-full px-4 py-2 font-bold transition',
                        'bg-leaf-100 text-leaf-700' => request()->routeIs($route),
                        'text-ink/80 hover:bg-white hover:text-leaf-700' => ! request()->routeIs($route),
                    ]) @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <a href="{{ route('register') }}" class="btn-sun ml-2 px-5 py-2.5">Register interest</a>
            </nav>

            <button type="button" class="grid size-11 place-items-center rounded-full bg-white text-ink shadow-sm md:hidden" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <nav id="mobile-menu" class="hidden border-t border-leaf-100 bg-cream px-4 pb-5 md:hidden" aria-label="Mobile">
            @foreach ($nav as [$route, $label])
                <a href="{{ route($route) }}" class="block rounded-2xl px-4 py-3 text-lg font-bold {{ request()->routeIs($route) ? 'bg-leaf-100 text-leaf-700' : 'text-ink' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('register') }}" class="btn-sun mt-3 w-full">Register interest</a>
        </nav>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="relative mt-40 bg-ink text-white/80">
        {{-- grassy hills with flowers --}}
        <svg aria-hidden="true" class="absolute bottom-full left-0 h-24 w-full" viewBox="0 0 1440 96" preserveAspectRatio="none" fill="none">
            <path d="M0 60c160-50 320-50 480-10s320 40 480 0 320-50 480-10v56H0Z" fill="#14a37f"/>
            <path d="M0 80c200-30 400-30 600 0s400 20 600-6 200-10 240-4v26H0Z" fill="#1f3b4d"/>
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute -top-20 left-0 flex w-full justify-around px-6">
            @foreach (['#ff8a7a', '#fcc419', '#a07cf0', '#5cb8f0', '#ff8a7a'] as $i => $petal)
                <svg class="animate-wiggle h-12 w-8 origin-bottom {{ $i > 2 ? 'hidden sm:block' : '' }}" style="animation-duration: {{ 2.6 + $i * 0.4 }}s" viewBox="0 0 32 48"><path d="M16 48V20" stroke="#0e8a6b" stroke-width="3"/><path d="M16 34c-6-6-10-2-8 2s8 2 8-2Z" fill="#0e8a6b"/><circle cx="16" cy="8" r="6" fill="{{ $petal }}"/><circle cx="8" cy="14" r="6" fill="{{ $petal }}"/><circle cx="24" cy="14" r="6" fill="{{ $petal }}"/><circle cx="11" cy="22" r="6" fill="{{ $petal }}"/><circle cx="21" cy="22" r="6" fill="{{ $petal }}"/><circle cx="16" cy="16" r="5" fill="#fff4cc"/></svg>
            @endforeach
        </div>
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <x-logo-mark class="size-11" />
                    <span class="font-display text-2xl font-extrabold text-white">{{ $siteName }}</span>
                </div>
                <p class="mt-4 max-w-xs">Childcare for working parents, ages 2 to 6. Opening {{ config('school.opening') }}.</p>
            </div>
            <div>
                <h2 class="font-display text-lg font-bold text-white">Explore</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($nav as [$route, $label])
                        <li><a href="{{ route($route) }}" class="hover:text-sun-300">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ route('register') }}" class="hover:text-sun-300">Register interest</a></li>
                </ul>
            </div>
            <div>
                <h2 class="font-display text-lg font-bold text-white">Contact</h2>
                <ul class="mt-3 space-y-2">
                    <li>{{ config('school.address') ?: 'Location to be announced soon' }}</li>
                    @if (config('school.email'))
                        <li><a href="mailto:{{ config('school.email') }}" class="hover:text-sun-300">{{ config('school.email') }}</a></li>
                    @endif
                    <li><button type="button" data-whatsapp class="font-bold text-sun-300 hover:underline">Chat with us on WhatsApp</button></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-sm text-white/50">
            &copy; {{ date('Y') }} {{ $siteName }}. Small hearts, bright lights.
        </div>
    </footer>

    {{-- Floating WhatsApp --}}
    <button type="button" data-whatsapp class="animate-bob fixed right-4 bottom-4 z-40 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-xl shadow-black/20 sm:right-6 sm:bottom-6" aria-label="Chat with us on WhatsApp">
        <span aria-hidden="true" class="absolute inset-0 animate-ping rounded-full bg-[#25D366] opacity-30" style="animation-duration: 2.5s"></span>
        <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8.2 8.2 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 0 0-.8.4 3.4 3.4 0 0 0-1 2.5 5.9 5.9 0 0 0 1.2 3.1 13.4 13.4 0 0 0 5.2 4.6c1.9.8 2.7.9 3.6.8a3.1 3.1 0 0 0 2-1.4 2.5 2.5 0 0 0 .2-1.4c-.1-.1-.3-.2-.6-.3ZM12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.8 9.8 0 1 1 8.3 4.6Zm0-21.6A11.8 11.8 0 0 0 1.8 17.9L.1 24l6.3-1.6A11.8 11.8 0 1 0 12 .2Z"/></svg>
    </button>

    <div id="wa-demo" class="fixed inset-0 z-50 hidden place-items-center bg-ink/50 p-4" role="dialog" aria-modal="true" aria-labelledby="wa-demo-title">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-2xl">
            <div class="mx-auto grid size-14 place-items-center rounded-full bg-[#25D366]/15 text-[#128C7E]">
                <svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.8 9.8 0 1 1 8.3 4.6Zm0-21.6A11.8 11.8 0 0 0 1.8 17.9L.1 24l6.3-1.6A11.8 11.8 0 1 0 12 .2Z"/></svg>
            </div>
            <h2 id="wa-demo-title" class="mt-4 font-display text-2xl font-bold">WhatsApp chat</h2>
            <p class="mt-2 text-ink/70">This is a preview. Once the centre's WhatsApp number is set, this button opens a chat with us straight away.</p>
            <div class="mt-6 flex flex-col gap-2">
                <a href="{{ route('register') }}" class="btn-primary">Register interest instead</a>
                <button type="button" class="btn-ghost" data-wa-close>Close</button>
            </div>
        </div>
    </div>

    <script>
        window.SCHOOL_WHATSAPP = @json(config('school.whatsapp'));
    </script>
</body>
</html>
