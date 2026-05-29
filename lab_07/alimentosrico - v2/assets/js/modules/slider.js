/**
 * slider.js – Slider de marcas (drag + botones)
 * Rico Alimentos Theme
 */

(function () {
  'use strict';

  const wrap   = document.querySelector('[data-module="marcas"]');
  if (!wrap) return;

  const slider = wrap.querySelector('.marcas__slider');
  const btnPrev = wrap.querySelector('.slider-btn--prev');
  const btnNext = wrap.querySelector('.slider-btn--next');
  if (!slider) return;

  const SCROLL_STEP = 220;

  // ── Botones ──────────────────────────────────────────────
  btnNext && btnNext.addEventListener('click', () => {
    slider.scrollBy({ left: SCROLL_STEP, behavior: 'smooth' });
  });
  btnPrev && btnPrev.addEventListener('click', () => {
    slider.scrollBy({ left: -SCROLL_STEP, behavior: 'smooth' });
  });

  // ── Drag to scroll ───────────────────────────────────────
  let isDragging = false;
  let startX, scrollLeft;

  slider.addEventListener('mousedown', (e) => {
    isDragging = true;
    startX     = e.pageX - slider.offsetLeft;
    scrollLeft = slider.scrollLeft;
    slider.style.userSelect = 'none';
  });

  slider.addEventListener('mouseleave', () => { isDragging = false; });
  slider.addEventListener('mouseup',    () => {
    isDragging = false;
    slider.style.userSelect = '';
  });

  slider.addEventListener('mousemove', (e) => {
    if (!isDragging) return;
    e.preventDefault();
    const x    = e.pageX - slider.offsetLeft;
    const walk = (x - startX) * 1.5;
    slider.scrollLeft = scrollLeft - walk;
  });

  // ── Auto-scroll suave (loop) ─────────────────────────────
  let autoTimer;

  function startAuto() {
    autoTimer = setInterval(() => {
      const maxScroll = slider.scrollWidth - slider.clientWidth;
      if (slider.scrollLeft >= maxScroll - 4) {
        slider.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        slider.scrollBy({ left: SCROLL_STEP, behavior: 'smooth' });
      }
    }, 3200);
  }

  function stopAuto() { clearInterval(autoTimer); }

  startAuto();
  slider.addEventListener('mouseenter', stopAuto);
  slider.addEventListener('mouseleave', startAuto);
  slider.addEventListener('touchstart',  stopAuto, { passive: true });

})();
