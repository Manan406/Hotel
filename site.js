const header = document.querySelector('.site-header');
const toggle = header.querySelector('.nav-toggle');
const nav = document.getElementById(toggle.getAttribute('aria-controls'));
const compact = window.matchMedia('(max-width: 850px)');

function setMenu(open) {
    nav.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
}

toggle.hidden = false;
header.classList.add('has-menu');
toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
compact.addEventListener('change', () => setMenu(false));
header.addEventListener('keydown', event => {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        setMenu(false);
        toggle.focus();
    }
});

document.querySelectorAll('img[data-photo]').forEach(image => {
    const hideBrokenImage = () => {
        image.hidden = true;
        if (image.alt && !image.closest('.menu-item, .special-item')) {
            image.parentElement.setAttribute('role', 'img');
            image.parentElement.setAttribute('aria-label', image.alt + ' (photo unavailable)');
        }
    };
    image.addEventListener('error', hideBrokenImage);
    if (image.complete && !image.naturalWidth) hideBrokenImage();
});

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        }
    });
    document.querySelectorAll('[data-reveal]').forEach(section => observer.observe(section));
}
