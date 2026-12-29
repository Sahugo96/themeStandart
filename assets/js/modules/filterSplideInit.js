// Горизонтальный слайдер Splide для всех фильтров (.filter .filter__form).
// Оборачивает пункты фильтра в .filter__splide.splide без правки PHP-шаблонов;
// стрелки — общие .splide__arrow (цвета подстраиваются через --arrow-* в _splide.scss).
(function () {
  var ARROW_SVG =
    '<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">' +
      '<path d="M15.8332 10H4.99987M9.16654 5L4.7558 9.41074C4.43036 9.73618 4.43036 10.2638 4.7558 10.5893L9.16654 15" stroke-width="2" stroke-linecap="round" />' +
    '</svg>';

  function createArrows() {
    var arrows = document.createElement('div');
    arrows.className = 'splide__arrows splide__arrows--ltr';
    arrows.innerHTML =
      '<button class="splide__arrow splide__arrow--prev" type="button" aria-label="Предыдущие пункты фильтра">' +
      ARROW_SVG +
      '</button>' +
      '<button class="splide__arrow splide__arrow--next" type="button" aria-label="Следующие пункты фильтра">' +
      ARROW_SVG +
      '</button>';
    return arrows;
  }

  function findActiveIndex(slides) {
    for (var i = 0; i < slides.length; i++) {
      var slide = slides[i];
      if (slide.classList.contains('active') || slide.querySelector('input:checked')) {
        return i;
      }
    }
    return 0;
  }

  function initFilter(form) {
    if (!form || !form.parentNode || form.closest('.filter__splide, .splide')) {
      return;
    }

    var swiperWrapper = form.querySelector(':scope > .swiper-wrapper');
    var list = swiperWrapper || form;
    var slides = Array.prototype.slice.call(list.children);
    if (slides.length < 2) {
      return;
    }

    var root = document.createElement('div');
    root.className = 'filter__splide splide';

    var track;
    if (swiperWrapper) {
      form.parentNode.insertBefore(root, form);
      form.classList.add('splide__track');
      root.appendChild(form);
      track = form;
    } else {
      track = document.createElement('div');
      track.className = 'splide__track';
      form.parentNode.insertBefore(root, form);
      track.appendChild(form);
      root.appendChild(track);
    }

    list.classList.add('splide__list');
    slides.forEach(function (slide) {
      slide.classList.add('splide__slide');
    });

    root.appendChild(createArrows());

    var splide = new Splide(root, {
      type: 'slide',
      autoWidth: true,
      perMove: 1,
      focus: 0,
      omitEnd: true,
      trimSpace: true,
      drag: 'free',
      pagination: false,
      arrows: true,
      gap: '10px',
      speed: 400,
      easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
      breakpoints: {
        991: {
          gap: '8px',
        },
      },
    });

    splide.mount();
    root.splide = splide;

    var activeIndex = findActiveIndex(slides);
    if (activeIndex > 0) {
      splide.go(activeIndex);
    }

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(function () {
        splide.refresh();
      });
    }
  }

  function initAll() {
    if (typeof Splide === 'undefined') {
      return;
    }
    document.querySelectorAll('.filter .filter__form').forEach(initFilter);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
