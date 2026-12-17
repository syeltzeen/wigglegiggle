@props(['set' => 'a'])
{{-- Floating decorative shapes behind a section. Hidden from screen readers. --}}
<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
    @if ($set === 'a')
        <svg class="animate-float absolute top-[5%] right-[30%] hidden size-10 sm:block" viewBox="0 0 24 24"><path d="m12 2 3 6.5 7 1-5 5 1.2 7L12 18l-6.2 3.5 1.2-7-5-5 7-1Z" fill="#fcc419"/></svg>
        <svg class="animate-twinkle absolute top-[18%] right-[6%] size-6" viewBox="0 0 24 24"><path d="m12 2 2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5Z" fill="#a07cf0"/></svg>
        <svg class="animate-float-slow absolute right-[14%] bottom-[8%] hidden size-10 sm:block" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="#5cb8f0" stroke-width="3"/></svg>
        <svg class="animate-bob absolute right-[3%] bottom-[22%] hidden h-6 w-14 sm:block" viewBox="0 0 56 20"><path d="M2 10c6-8 12-8 18 0s12 8 18 0 12-8 16 0" fill="none" stroke="#ff8a7a" stroke-width="4" stroke-linecap="round"/></svg>
    @else
        <svg class="animate-twinkle absolute top-[10%] right-[8%] size-7" viewBox="0 0 24 24"><path d="m12 2 2.5 7.5L22 12l-7.5 2.5L12 22l-2.5-7.5L2 12l7.5-2.5Z" fill="#fcc419"/></svg>
        <svg class="animate-float absolute top-[30%] left-[3%] hidden size-9 sm:block" viewBox="0 0 24 24"><path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-3 4.5 4.5 0 0 1 8 3c0 6-8 11-8 11Z" fill="#ff8a7a"/></svg>
        <svg class="animate-float-slow absolute right-[5%] bottom-[12%] hidden size-9 sm:block" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="#14a37f" stroke-width="3"/></svg>
        <svg class="animate-bob absolute bottom-[8%] left-[10%] h-6 w-14" viewBox="0 0 56 20"><path d="M2 10c6-8 12-8 18 0s12 8 18 0 12-8 16 0" fill="none" stroke="#5cb8f0" stroke-width="4" stroke-linecap="round"/></svg>
    @endif
</div>
