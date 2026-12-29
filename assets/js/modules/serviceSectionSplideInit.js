document.querySelectorAll(".service-section__splide").forEach((el) => {
  if (el.splide || el.classList.contains("is-initialized")) {
    return;
  }

  el.splide = new Splide(el, {
    perPage: 3,
    perMove: 1,
    gap: "20px",
    pagination: false,
    arrows: true,
    updateOnMove: true,
    breakpoints: {
      991.9: {
        perPage: 1,
        perMove: 1,
        gap: "20px",
        arrows: false,
        pagination: true,
      },
    },
  }).mount();
});

