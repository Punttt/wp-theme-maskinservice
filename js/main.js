/**
 * main.js – Maskinservice
 * Öppnar och stänger mobilmenyn.
 */
const navToggle = document.querySelector('.nav-toggle');
const mainNav = document.getElementById('main-nav');

if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
        const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
        navToggle.setAttribute('aria-expanded', String(!isOpen));
        navToggle.setAttribute('aria-label', isOpen ? 'Öppna meny' : 'Stäng meny');
        mainNav.classList.toggle('is-open');
    });
}
