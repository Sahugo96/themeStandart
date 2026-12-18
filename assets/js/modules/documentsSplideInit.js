// Слайдер «Документы»: инициализируем каждый экземпляр блока на странице.
document.querySelectorAll(".documents__splide").forEach((el) => {
  if (el.splide || el.classList.contains("is-initialized")) {
    return;
  }

  el.splide = new Splide(el, {
    perPage: 4,
    perMove: 1,
    gap: "20px",
    arrows: true,
    pagination: true,
    updateOnMove: true,
    breakpoints: {
      991.9: {
        perPage: 1,
        perMove: 1,
        gap: "20px",
        arrows: false,
      },
    },
  }).mount();
});
