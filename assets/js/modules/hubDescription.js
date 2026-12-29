// Описание хаба рубрики услуг (pages/sections/service-hub-description.php):
// сворачивание по высоте с затемнением снизу и кнопкой «Читать полностью» / «Свернуть»
// по логике «SEO-наполнение» (modules/seoSection.js), без зависимости от Fancybox.
document.querySelectorAll('[data-hub-desc-wrap]').forEach((wrap) => {
  const body = wrap.querySelector('[data-hub-desc-body]');
  const btn = wrap.querySelector('[data-hub-desc-more]');
  const textEl = btn?.querySelector('.seo-section__more-text');
  const hiddenTextEl = btn?.querySelector('.seo-section__more-text-hidden');

  if (!body || !btn || btn.dataset.ready) {
    return;
  }

  btn.dataset.ready = '1';

  // Содержимое помещается без обрезки — затемнение и кнопка не нужны.
  const syncOverflow = () => {
    if (wrap.classList.contains('is-expanded')) {
      return;
    }
    wrap.classList.remove('is-short');
    wrap.classList.toggle('is-short', body.scrollHeight <= body.clientHeight + 4);
  };

  syncOverflow();
  window.addEventListener('resize', syncOverflow, { passive: true });

  // Высота может вырасти после загрузки шрифтов и картинок — проверяем ещё раз.
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(syncOverflow);
  }
  body.querySelectorAll('img').forEach((img) => {
    if (!img.complete) {
      img.addEventListener('load', syncOverflow, { once: true });
    }
  });

  btn.addEventListener('click', () => {
    const expanded = wrap.classList.toggle('is-expanded');
    btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    if (textEl && hiddenTextEl) {
      const tmp = textEl.textContent;
      textEl.textContent = hiddenTextEl.textContent;
      hiddenTextEl.textContent = tmp;
    }
  });
});
