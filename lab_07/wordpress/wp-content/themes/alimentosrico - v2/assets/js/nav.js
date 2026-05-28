/**
 * nav.js – Comportamiento del header y menú mobile
 * Rico Alimentos Theme
 */

(function () {
  'use strict';

  const header  = document.getElementById('site-header');
  const burger  = document.querySelector('.header__burger');
  const nav     = document.querySelector('.header__nav');
  if (!header) return;

  // ── Header scroll ──────────────────────────────────────────
  const onScroll = Rico.throttle(() => {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }, 80);

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll(); // evaluar al cargar

  // ── Burger / menú mobile ───────────────────────────────────
  if (!burger || !nav) return;

  burger.addEventListener('click', () => {
    const isOpen = burger.getAttribute('aria-expanded') === 'true';
    burger.setAttribute('aria-expanded', String(!isOpen));
    nav.classList.toggle('is-open', !isOpen);
    document.body.style.overflow = !isOpen ? 'hidden' : '';
  });

  // Cerrar con Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      burger.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      document.body.style.overflow = '';
      burger.focus();
    }
  });

  // Cerrar al hacer clic fuera
  document.addEventListener('click', (e) => {
    if (nav.classList.contains('is-open') &&
        !header.contains(e.target)) {
      burger.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      document.body.style.overflow = '';
    }
  });
})();
