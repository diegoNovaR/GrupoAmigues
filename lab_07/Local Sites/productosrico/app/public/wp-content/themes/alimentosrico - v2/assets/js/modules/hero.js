/**
 * hero.js – Animación de entrada del hero
 * Rico Alimentos Theme
 */

(function () {
  'use strict';

  const hero = document.querySelector('[data-module="hero"]');
  if (!hero || typeof gsap === 'undefined') return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ── 1. Animación de entrada (secuencia al cargar página) ──
  if (!prefersReduced) {
    const eyebrow  = hero.querySelector('[data-anim-item="eyebrow"]');
    const title    = hero.querySelector('[data-anim-item="title"]');
    const subtitle = hero.querySelector('[data-anim-item="subtitle"]');
    const cta      = hero.querySelector('[data-anim-item="cta"]');
    const visual   = hero.querySelector('[data-anim-item="visual"]');

    const tl = gsap.timeline({ delay: 0.3 });

    if (eyebrow)  tl.fromTo(eyebrow,  { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out' });
    if (title)    tl.fromTo(title,    { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out' }, '-=0.3');
    if (subtitle) tl.fromTo(subtitle, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out' }, '-=0.5');
    if (cta)      tl.fromTo(cta,      { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out' }, '-=0.4');
    if (visual)   tl.fromTo(visual,   { opacity: 0, x: 60, scale: 0.9 }, { opacity: 1, x: 0, scale: 1, duration: 1.1, ease: 'power3.out' }, '-=0.9');
  } else {
    hero.querySelectorAll('[data-anim-item]').forEach((el) => { el.style.opacity = 1; });
  }

  // ── 2. Partículas decorativas ligeras ────────────────────
  const canvas = document.getElementById('hero-particles');
  if (!canvas || prefersReduced) return;

  const PARTICLE_COUNT = 28;
  const particles = [];

  for (let i = 0; i < PARTICLE_COUNT; i++) {
    const dot = document.createElement('span');
    dot.style.cssText = `
      position:absolute;
      width:${Math.random() * 5 + 2}px;
      height:${Math.random() * 5 + 2}px;
      border-radius:50%;
      background:rgba(255,255,255,${Math.random() * 0.25 + 0.05});
      left:${Math.random() * 100}%;
      top:${Math.random() * 100}%;
      pointer-events:none;
    `;
    canvas.appendChild(dot);
    particles.push(dot);

    gsap.to(dot, {
      y: `${(Math.random() - 0.5) * 80}px`,
      x: `${(Math.random() - 0.5) * 40}px`,
      opacity: Math.random() * 0.4 + 0.05,
      duration: Math.random() * 6 + 5,
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut',
      delay: Math.random() * 4,
    });
  }

})();
