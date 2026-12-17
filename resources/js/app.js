// Mobile menu
const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.getElementById('mobile-menu');

toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden') === false;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
});

// WhatsApp: open a chat when a number is set, otherwise show the preview note.
const waDemo = document.getElementById('wa-demo');

const closeWaDemo = () => {
    waDemo.classList.add('hidden');
    waDemo.classList.remove('grid');
};

document.querySelectorAll('[data-whatsapp]').forEach((button) => {
    button.addEventListener('click', () => {
        const number = window.SCHOOL_WHATSAPP;

        if (number) {
            const text = encodeURIComponent('Assalamualaikum, I would like to know more about Wiggle & Giggle childcare.');
            window.open(`https://wa.me/${number}?text=${text}`, '_blank', 'noopener');

            return;
        }

        waDemo.classList.remove('hidden');
        waDemo.classList.add('grid');
        waDemo.querySelector('a, button')?.focus();
    });
});

waDemo?.querySelector('[data-wa-close]')?.addEventListener('click', closeWaDemo);
waDemo?.addEventListener('click', (event) => {
    if (event.target === waDemo) closeWaDemo();
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && waDemo && !waDemo.classList.contains('hidden')) closeWaDemo();
});

// FAQ: only one answer open at a time
document.querySelectorAll('[data-faq] details').forEach((item, _, all) => {
    item.addEventListener('toggle', () => {
        if (item.open) all.forEach((other) => other !== item && (other.open = false));
    });
});

// Scroll reveal: sections pop in as they come into view.
const reveals = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    reveals.forEach((el) => observer.observe(el));
} else {
    reveals.forEach((el) => el.classList.add('is-visible'));
}

// Tiny confetti burst when a "Register" button is pressed.
document.querySelectorAll('[data-confetti]').forEach((button) => {
    button.addEventListener('click', () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const rect = button.getBoundingClientRect();
        const colors = ['#ff8a7a', '#fcc419', '#14a37f', '#5cb8f0', '#a07cf0'];

        for (let i = 0; i < 24; i++) {
            const bit = document.createElement('span');
            const angle = Math.random() * Math.PI * 2;
            const distance = 60 + Math.random() * 90;

            bit.className = 'confetti-bit';
            bit.style.left = `${rect.left + rect.width / 2}px`;
            bit.style.top = `${rect.top + rect.height / 2}px`;
            bit.style.background = colors[i % colors.length];
            bit.style.setProperty('--x', `${Math.cos(angle) * distance}px`);
            bit.style.setProperty('--y', `${Math.sin(angle) * distance - 40}px`);
            bit.style.setProperty('--r', `${Math.random() * 720 - 360}deg`);
            document.body.appendChild(bit);
            setTimeout(() => bit.remove(), 900);
        }
    });
});
