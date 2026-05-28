/**
 * utils.js – Funciones de utilidad reutilizables
 * Rico Alimentos Theme
 */

(function (window) {
  'use strict';

  const Rico = window.Rico || {};

  /**
   * Debounce: retrasa ejecución de fn
   */
  Rico.debounce = function (fn, wait = 200) {
    let timer;
    return function (...args) {
      clearTimeout(timer);
      timer = setTimeout(() => fn.apply(this, args), wait);
    };
  };

  /**
   * Throttle: limita frecuencia de fn
   */
  Rico.throttle = function (fn, limit = 100) {
    let inThrottle;
    return function (...args) {
      if (!inThrottle) {
        fn.apply(this, args);
        inThrottle = true;
        setTimeout(() => (inThrottle = false), limit);
      }
    };
  };

  /**
   * Petición AJAX al endpoint WordPress
   */
  Rico.ajax = function (action, data = {}) {
    const body = new FormData();
    body.append('action', action);
    body.append('nonce', ricoData.nonce);
    Object.entries(data).forEach(([k, v]) => body.append(k, v));

    return fetch(ricoData.ajaxUrl, { method: 'POST', body })
      .then((r) => {
        if (!r.ok) throw new Error('Network error');
        return r.json();
      });
  };

  /**
   * Observador de intersección simple para animaciones CSS
   */
  Rico.observe = function (selector, callback, options = {}) {
    const els = document.querySelectorAll(selector);
    if (!els.length) return;

    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          callback(entry.target);
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, ...options });

    els.forEach((el) => io.observe(el));
  };

  window.Rico = Rico;
})(window);
