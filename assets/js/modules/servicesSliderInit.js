window.themeServicesSliderOptions = {
  perPage: 3,
  perMove: 1,
  gap: "20px",
  pagination: true,
  arrows: true,
  updateOnMove: true,
  breakpoints: {
    991.9: {
      perPage: 1,
      perMove: 1,
      gap: "16px",
      arrows: false,
    },
  },
};

document.querySelectorAll(".services--slider .services__slider").forEach((el) => {
  if (el.splide) {
    return;
  }

  el.splide = new Splide(el, window.themeServicesSliderOptions).mount();
});
