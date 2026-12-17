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
            const text = encodeURIComponent('Assalamualaikum, I would like to know more about Pelita Kids childcare.');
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
