/**
 * newsletter.js – Suscripción al newsletter via AJAX
 * Rico Alimentos Theme
 */

(function () {
  'use strict';

  const form    = document.getElementById('newsletter-form');
  if (!form) return;

  const input   = form.querySelector('.newsletter__input');
  const submit  = form.querySelector('.newsletter__submit');
  const msgEl   = form.querySelector('.newsletter__msg');

  function setMsg(text, isError = false) {
    msgEl.textContent = text;
    msgEl.classList.toggle('is-error', isError);
  }

  function setLoading(loading) {
    submit.classList.toggle('is-loading', loading);
    submit.disabled = loading;
    input.disabled  = loading;
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    setMsg('');

    const email = input.value.trim();
    if (!email) {
      input.focus();
      return;
    }

    setLoading(true);

    try {
      const data = await Rico.ajax('rico_newsletter', { email });

      if (data.success) {
        setMsg(data.data?.msg || ricoData.i18n.newsletterOk);
        form.reset();
      } else {
        setMsg(data.data?.msg || ricoData.i18n.newsletterErr, true);
      }
    } catch {
      setMsg(ricoData.i18n.newsletterErr, true);
    } finally {
      setLoading(false);
    }
  });

  // Validación en tiempo real
  input.addEventListener('input', Rico.debounce(() => {
    const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim());
    input.style.borderColor = input.value ? (valid ? '' : 'var(--color-primary)') : '';
  }, 400));

})();
