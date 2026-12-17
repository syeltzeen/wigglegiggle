@props(['class' => 'size-10'])
{{-- Pelita mark: a glowing lantern with a crescent on top. --}}
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 64 64" fill="none" aria-hidden="true">
    <circle cx="32" cy="32" r="31" fill="#ecfdf7"/>
    <circle cx="32" cy="35" r="18" fill="#fcc419" opacity=".3"/>
    <g transform="translate(32 32) scale(1.1) translate(-32 -27)">
    <path d="M36.5 6.5a5 5 0 1 0 0 8 4 4 0 1 1 0-8Z" fill="#fcc419"/>
    <path d="M32 15v4" stroke="#1f3b4d" stroke-width="2.4" stroke-linecap="round"/>
    <path d="M24 22h16l-2-3H26Z" fill="#0e8a6b"/>
    <path d="M24 22c-3 5-3 17 0 22h16c3-5 3-17 0-22Z" fill="#14a37f"/>
    <path d="M28 25c-1.5 4-1.5 12 0 16h8c1.5-4 1.5-12 0-16Z" fill="#fff4cc"/>
    <path d="M32 29c-2 2.5-2.5 4.5-1 6.5a1.6 1.6 0 0 0 2 0c1.5-2 1-4-1-6.5Z" fill="#ff8a7a"/>
    <path d="M24 44h16l-2 4H26Z" fill="#0e8a6b"/>
    </g>
</svg>
