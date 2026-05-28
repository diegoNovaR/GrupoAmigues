/**
 * animations.js – Animaciones con GSAP + ScrollTrigger
 * Rico Alimentos Theme
 *
 * Convención de data attributes en el HTML (PHP):
 *   data-anim="fade-up"        → elemento que aparece al hacer scroll
 *   data-anim="stagger-grid"   → contenedor: hijos aparecen en cascada
 *   data-anim="parallax-img"   → efecto parallax en fondo
 *   data-anim-item="card"      → hijo de un contenedor stagger
 *   data-anim-delay="0.2"      → delay opcional en segundos
 */

(function () {
  'use strict';

  // Respetar prefers-reduced-motion
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || typeof gsap === 'undefined') {
    // Hacer visibles todos los elementos sin animación
    document.querySelectorAll('[data-anim],[data-anim-item]').forEach((el) => {
      el.classList.add('is-visible');
    });
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // ── Helper: trigger por defecto ──────────────────────────
  function defaultTrigger(el, opts = {}) {
    return {
      trigger: el,
      start: 'top 88%',
      toggleActions: 'play none none none',
      ...opts,
    };
  }

  // ── 1. Fade-up ───────────────────────────────────────────
  document.querySelectorAll('[data-anim="fade-up"]').forEach((el) => {
    const delay = parseFloat(el.dataset.animDelay || 0);
    gsap.fromTo(el,
      { opacity: 0, y: 50 },
      {
        opacity: 1, y: 0,
        duration: 0.9,
        delay,
        ease: 'power3.out',
        scrollTrigger: defaultTrigger(el),
      }
    );
  });

  // ── 2. Fade-right ────────────────────────────────────────
  document.querySelectorAll('[data-anim="fade-right"]').forEach((el) => {
    const delay = parseFloat(el.dataset.animDelay || 0);
    gsap.fromTo(el,
      { opacity: 0, x: -60 },
      {
        opacity: 1, x: 0,
        duration: 0.9,
        delay,
        ease: 'power3.out',
        scrollTrigger: defaultTrigger(el),
      }
    );
  });

  // ── 3. Fade-in simple ────────────────────────────────────
  document.querySelectorAll('[data-anim="fade-in"]').forEach((el) => {
    gsap.fromTo(el,
      { opacity: 0 },
      {
        opacity: 1,
        duration: 1,
        ease: 'power2.out',
        scrollTrigger: defaultTrigger(el),
      }
    );
  });

  // ── 4. Stagger grid (tarjetas de productos) ──────────────
  document.querySelectorAll('[data-anim="stagger-grid"]').forEach((container) => {
    const items = container.querySelectorAll('[data-anim-item]');
    if (!items.length) return;

    gsap.fromTo(items,
      { opacity: 0, y: 40, scale: 0.96 },
      {
        opacity: 1, y: 0, scale: 1,
        duration: 0.7,
        stagger: 0.1,
        ease: 'power3.out',
        scrollTrigger: defaultTrigger(container),
      }
    );
  });

  // ── 5. Stagger stats ─────────────────────────────────────
  document.querySelectorAll('[data-anim="stagger-stats"]').forEach((container) => {
    const items = container.querySelectorAll('[data-anim-item="stat"]');
    if (!items.length) return;

    gsap.fromTo(items,
      { opacity: 0, x: -30 },
      {
        opacity: 1, x: 0,
        duration: 0.6,
        stagger: 0.12,
        ease: 'power2.out',
        scrollTrigger: defaultTrigger(container),
      }
    );

    // Animación de contadores numéricos
    items.forEach((item) => {
      const numEl = item.querySelector('[data-counter]');
      if (!numEl) return;
      const raw    = numEl.dataset.counter;         // ej: "+50" o "3"
      const prefix = raw.replace(/[\d.]/g, '');      // ej: "+"
      const end    = parseFloat(raw) || 0;

      gsap.fromTo({ val: 0 },
        { val: 0 },
        {
          val: end,
          duration: 1.8,
          ease: 'power2.out',
          onUpdate: function () {
            numEl.textContent = prefix + Math.round(this.targets()[0].val);
          },
          scrollTrigger: defaultTrigger(item),
        }
      );
    });
  });

  // ── 6. Parallax en imagen nosotros ───────────────────────
  document.querySelectorAll('[data-anim="parallax-img"]').forEach((el) => {
    gsap.to(el, {
      backgroundPositionY: '30%',
      ease: 'none',
      scrollTrigger: {
        trigger: el,
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1.5,
      },
    });
  });

  // ── 7. Hero content (controlado desde hero.js) ───────────
  // Las animaciones del hero se gestionan en assets/js/modules/hero.js

})();
