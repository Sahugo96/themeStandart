const situations_Splide = new Splide(".situations__splide", {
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