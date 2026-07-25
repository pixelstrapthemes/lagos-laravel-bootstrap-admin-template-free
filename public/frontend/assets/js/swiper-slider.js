(function () {
    const support_slider = new Swiper(".support-slider", {
      loop: true,
      spaceBetween: 15,
      pagination: {
        el: ".swiper-pagination",
        dynamicBullets: true,
      },
      autoplay: {
        delay: 2000,
      },
      autoHeight: true,
      navigation: {
        prevEl: ".slidePrev-btn",
        nextEl: ".slideNext-btn",
      },
      breakpoints: {
        320: {
          slidesPerView: 2,
        },
        992: {
          slidesPerView: 3,
        },
        1200: {
          slidesPerView: 4,
        },
      },
    });

    const layout_slider = new Swiper(".layout-slider", {
      loop: true,
      spaceBetween: 45,
      pagination: {
        el: ".swiper-pagination",
        dynamicBullets: true,
      },
      autoplay: {
        delay: 3000,
      },
      autoHeight: true,
      navigation: {
        prevEl: ".slidePrev-btn",
        nextEl: ".slideNext-btn",
      },
      breakpoints: {
        676: {
          slidesPerView: 2,
        },
        979: {
          slidesPerView: 3,
        },
      },
    });
  })();
  