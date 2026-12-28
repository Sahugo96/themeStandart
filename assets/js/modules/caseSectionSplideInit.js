document.querySelectorAll(".case-section__splide").forEach((el) => {
  if (el.splide) {
    return;
  }

  el.splide = new Splide(el, {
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
        gap: "20px",
        arrows: false,
      },
    },
  }).mount();
});
