/**
 * tiendas.js – Tabs de regiones en sección Tiendas
 * Rico Alimentos Theme
 */

(function () {
  'use strict';

  const section = document.querySelector('[data-module="tiendas"]');
  if (!section) return;

  const tabs   = section.querySelectorAll('.tiendas__tab');
  const panels = section.querySelectorAll('.tiendas__panel');

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.getAttribute('aria-controls');

      tabs.forEach((t)   => { t.classList.remove('tiendas__tab--active');   t.setAttribute('aria-selected', 'false'); });
      panels.forEach((p) => p.classList.remove('tiendas__panel--active'));

      tab.classList.add('tiendas__tab--active');
      tab.setAttribute('aria-selected', 'true');

      const panel = document.getElementById(target);
      if (panel) panel.classList.add('tiendas__panel--active');
    });
  });

})();
