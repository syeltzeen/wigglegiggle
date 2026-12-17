<svg {{ $attributes }} viewBox="0 0 520 460" fill="none" role="img" aria-label="Illustration of a cheerful childcare house with a child on a swing, balloons, toy blocks and butterflies">
    <defs>
        <clipPath id="hero-sky"><path d="M60 210C40 110 140 30 260 36s230 60 226 180-70 210-220 214S80 330 60 210Z"/></clipPath>
    </defs>

    {{-- backdrop blob --}}
    <path d="M60 210C40 110 140 30 260 36s230 60 226 180-70 210-220 214S80 330 60 210Z" fill="#d1fae9"/>

    {{-- drifting clouds (clipped to the blob) --}}
    <g clip-path="url(#hero-sky)">
        <g class="svg-drift"><path d="M10 120h96a22 22 0 0 0-5-44 31 31 0 0 0-59-5 24 24 0 0 0-32 49Z" fill="#fff"/></g>
        <g class="svg-drift-slow"><path d="M0 70h70a16 16 0 0 0-4-32 23 23 0 0 0-43-4 18 18 0 0 0-23 36Z" fill="#fff" opacity=".85"/></g>
    </g>

    {{-- sun with turning rays and blinking eyes --}}
    <g class="animate-float-slow" style="transform-origin: 420px 80px">
        <g class="svg-part animate-spin-slow">
            <g stroke="#fcc419" stroke-width="7" stroke-linecap="round">
                <path d="M420 18v12M420 130v12M358 80h12M470 80h12M376 36l9 9M455 115l9 9M376 124l9-9M455 45l9-9"/>
            </g>
        </g>
        <circle cx="420" cy="80" r="38" fill="#fcc419"/>
        <g class="svg-part svg-blink"><circle cx="408" cy="74" r="4" fill="#1f3b4d"/><circle cx="432" cy="74" r="4" fill="#1f3b4d"/></g>
        <circle cx="400" cy="88" r="5" fill="#ff8a7a" opacity=".55"/><circle cx="440" cy="88" r="5" fill="#ff8a7a" opacity=".55"/>
        <path d="M408 90c7 7 17 7 24 0" stroke="#1f3b4d" stroke-width="4" stroke-linecap="round"/>
    </g>

    {{-- balloons --}}
    <g class="svg-part svg-rise">
        <path d="M118 196c0 20 6 36 2 58" stroke="#1f3b4d" stroke-width="1.6" opacity=".5"/>
        <ellipse cx="118" cy="174" rx="18" ry="22" fill="#ff8a7a"/>
        <path d="m114 196 4 4 4-4Z" fill="#ff8a7a"/>
        <ellipse cx="111" cy="166" rx="4" ry="7" fill="#fff" opacity=".5"/>
    </g>
    <g class="svg-part svg-rise" style="animation-delay: -1.8s">
        <path d="M150 182c-2 22 4 44 -2 72" stroke="#1f3b4d" stroke-width="1.6" opacity=".5"/>
        <ellipse cx="150" cy="160" rx="16" ry="20" fill="#5cb8f0"/>
        <path d="m146 180 4 4 4-4Z" fill="#5cb8f0"/>
        <ellipse cx="144" cy="153" rx="3.5" ry="6" fill="#fff" opacity=".5"/>
    </g>

    {{-- house --}}
    <rect x="150" y="190" width="220" height="170" rx="14" fill="#fff"/>
    <path d="M136 200 260 110l124 90Z" fill="#ff8a7a" stroke="#ff8a7a" stroke-width="10" stroke-linejoin="round"/>
    {{-- giggling face window on the roof --}}
    <circle cx="260" cy="162" r="20" fill="#fff4cc"/>
    <g class="svg-part animate-wiggle">
        <circle cx="260" cy="162" r="13" fill="#ffd95a"/>
        <path d="M253 159q2.5-3.5 5 0M262 159q2.5-3.5 5 0" stroke="#1f3b4d" stroke-width="2" stroke-linecap="round"/>
        <path d="M254 164h12q-1 7-6 7t-6-7Z" fill="#1f3b4d"/>
        <circle cx="251.5" cy="165" r="2" fill="#ff8a7a" opacity=".6"/><circle cx="268.5" cy="165" r="2" fill="#ff8a7a" opacity=".6"/>
    </g>
    {{-- windows with curtains --}}
    <rect x="175" y="220" width="56" height="48" rx="10" fill="#dff3ff"/>
    <rect x="289" y="220" width="56" height="48" rx="10" fill="#dff3ff"/>
    <path d="M175 230c10 10 18 10 28-10h-28Zm56 0c-10 10-18 10-28-10h28Z" fill="#ffe3e0"/>
    <path d="M289 230c10 10 18 10 28-10h-28Zm56 0c-10 10-18 10-28-10h28Z" fill="#ffe3e0"/>
    {{-- smiling faces peeking in the windows --}}
    <g class="svg-part animate-bob" style="animation-delay: -.6s">
        <circle cx="203" cy="258" r="11" fill="#f6c9a0"/>
        <path d="M192 254a11 11 0 0 1 22 0c-4-5-18-5-22 0Z" fill="#1f3b4d"/>
        <circle cx="199" cy="258" r="1.6" fill="#1f3b4d"/><circle cx="207" cy="258" r="1.6" fill="#1f3b4d"/>
        <path d="M199 262c2 2 6 2 8 0" stroke="#1f3b4d" stroke-width="1.6" stroke-linecap="round"/>
    </g>
    <g class="svg-part animate-bob" style="animation-delay: -1.4s">
        <circle cx="317" cy="258" r="11" fill="#e0a77a"/>
        <path d="M305 258a12 12 0 0 1 24 0c0-10-6-14-12-14s-12 4-12 14Z" fill="#a07cf0"/>
        <circle cx="313" cy="259" r="1.6" fill="#1f3b4d"/><circle cx="321" cy="259" r="1.6" fill="#1f3b4d"/>
        <path d="M313 263c2 2 6 2 8 0" stroke="#1f3b4d" stroke-width="1.6" stroke-linecap="round"/>
    </g>
    <rect x="175" y="266" width="56" height="6" rx="3" fill="#ffd95a"/>
    <rect x="289" y="266" width="56" height="6" rx="3" fill="#ffd95a"/>
    {{-- door --}}
    <path d="M232 360v-58a28 28 0 0 1 56 0v58Z" fill="#14a37f"/>
    <circle cx="276" cy="332" r="4" fill="#fcc419"/>
    <path d="M247 300a13 13 0 0 1 26 0" stroke="#fff" stroke-width="3" opacity=".5"/>

    {{-- ground --}}
    <path d="M40 372c80-14 360-14 440 0v14H40Z" fill="#14a37f"/>
    <path d="M20 382h480" stroke="#0e8a6b" stroke-width="6" stroke-linecap="round"/>

    {{-- blocks --}}
    <g class="svg-part animate-wiggle" style="animation-duration: 3.4s">
        <g transform="rotate(-6 92 330)">
            <rect x="62" y="300" width="58" height="58" rx="10" fill="#5cb8f0"/>
            <text x="91" y="342" text-anchor="middle" font-family="Baloo 2, sans-serif" font-size="36" font-weight="800" fill="#fff">A</text>
        </g>
    </g>
    <rect x="114" y="324" width="44" height="44" rx="9" fill="#a07cf0"/>
    <text x="136" y="355" text-anchor="middle" font-family="Baloo 2, sans-serif" font-size="27" font-weight="800" fill="#fff">ب</text>
    <g class="svg-part animate-bob" style="animation-duration: 2s">
        <g transform="rotate(8 92 270)">
            <rect x="70" y="248" width="44" height="44" rx="9" fill="#fcc419"/>
            <text x="92" y="281" text-anchor="middle" font-family="Baloo 2, sans-serif" font-size="27" font-weight="800" fill="#1f3b4d">1</text>
        </g>
    </g>

    {{-- tree with a swing --}}
    <rect x="432" y="250" width="14" height="122" rx="7" fill="#b7794a"/>
    <path d="M440 262c-20-4-38-2-52 6" stroke="#b7794a" stroke-width="9" stroke-linecap="round"/>
    <circle cx="440" cy="232" r="44" fill="#14a37f"/>
    <circle cx="410" cy="246" r="28" fill="#0e8a6b"/>
    <circle cx="462" cy="250" r="24" fill="#0e8a6b"/>
    <circle cx="452" cy="216" r="6" fill="#ff8a7a"/><circle cx="420" cy="222" r="6" fill="#ff8a7a"/><circle cx="466" cy="242" r="6" fill="#ff8a7a"/>
    <g class="svg-swing" style="transform-origin: 398px 266px">
        <path d="M390 266v66M406 266v66" stroke="#1f3b4d" stroke-width="2"/>
        <rect x="382" y="330" width="32" height="6" rx="3" fill="#ff8a7a"/>
        {{-- child on the swing --}}
        <path d="M391 330c-2-10 0-22 7-24s9 14 7 24Z" fill="#fcc419"/>
        <path d="M392 331l-8 12M404 331l8 10" stroke="#f6c9a0" stroke-width="5" stroke-linecap="round"/>
        <path d="M393 314l-3-12M403 314l3-12" stroke="#f6c9a0" stroke-width="4" stroke-linecap="round"/>
        <circle cx="398" cy="296" r="11" fill="#f6c9a0"/>
        <path d="M386 296a12 12 0 0 1 24 0c0-11-6-15-12-15s-12 4-12 15Z" fill="#14a37f"/>
        <circle cx="394" cy="297" r="1.6" fill="#1f3b4d"/><circle cx="402" cy="297" r="1.6" fill="#1f3b4d"/>
        <path d="M394 301c2 3 6 3 8 0" stroke="#1f3b4d" stroke-width="1.6" stroke-linecap="round"/>
    </g>

    {{-- flowers that sway --}}
    <g class="svg-part animate-wiggle" style="transform-origin: bottom; animation-duration: 3s"><path d="M372 372v-22" stroke="#0e8a6b" stroke-width="4"/><circle cx="372" cy="346" r="9" fill="#ff8a7a"/><circle cx="372" cy="346" r="4" fill="#fcc419"/></g>
    <g class="svg-part animate-wiggle" style="transform-origin: bottom; animation-duration: 3.6s; animation-delay: -1s"><path d="M196 372v-18" stroke="#0e8a6b" stroke-width="4"/><circle cx="196" cy="350" r="8" fill="#a07cf0"/><circle cx="196" cy="350" r="3.5" fill="#fcc419"/></g>
    <g class="svg-part animate-wiggle" style="transform-origin: bottom; animation-duration: 3.2s; animation-delay: -2s"><path d="M342 372v-14" stroke="#0e8a6b" stroke-width="4"/><circle cx="342" cy="354" r="7" fill="#5cb8f0"/><circle cx="342" cy="354" r="3" fill="#fff"/></g>

    {{-- butterflies flying around --}}
    <g class="svg-fly">
        <g class="svg-part svg-flap">
            <path d="M470 180c-6-14-22-16-22-6s12 10 22 6Zm0 0c6-14 22-16 22-6s-12 10-22 6Zm0 2c-10 0-16 6-12 10s10 0 12-10Zm0 0c10 0 16 6 12 10s-10 0-12-10Z" fill="#a07cf0"/>
        </g>
    </g>
    <g class="svg-fly" style="animation-duration: 12s; animation-direction: reverse">
        <g class="svg-part svg-flap" style="animation-duration: .4s">
            <path d="M80 190c-5-12-19-14-19-5s10 9 19 5Zm0 0c5-12 19-14 19-5s-10 9-19 5Zm0 2c-9 0-14 5-10 9s9 0 10-9Zm0 0c9 0 14 5 10 9s-9 0-10-9Z" fill="#ff8a7a"/>
        </g>
    </g>

    {{-- twinkling stars --}}
    <path class="svg-part animate-twinkle" d="m330 60 4 9 9 4-9 4-4 9-4-9-9-4 9-4Z" fill="#fcc419"/>
    <path class="svg-part animate-twinkle" style="animation-delay: -1s" d="m200 74 3 6 6 3-6 3-3 6-3-6-6-3 6-3Z" fill="#a07cf0"/>
</svg>
