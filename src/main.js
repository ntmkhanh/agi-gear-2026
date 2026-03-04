document.addEventListener('alpine:init', () => {

    Alpine.directive('slider', (el, { value, modifiers, expression }, { Alpine, effect, evaluate, evaluateLater, cleanup }) => {
        console.log('Initializing slider on element:', el);
       const swiper = new Swiper(el, {
            // Optional parameters
            loop: true,
            effect: 'fade',
            fadeEffect: {
                crossFade: true,
            },
            speed: 800,
            // autoplay: {
            //     delay: 5000,
            //     disableOnInteraction: false,
            // },

            // If we need pagination
            pagination: {
                el: el.querySelector('.agi-pagination'),
            },

            // Navigation arrows
            navigation: {
                nextEl: el.querySelector('.agi-button-next'),
                prevEl: el.querySelector('.agi-button-prev'),
            },

            // And if we need scrollbar
            scrollbar: {
                el: el.querySelector('.swiper-scrollbar'),
            },

            on: {
                slideChangeTransitionStart() {
                    const activeSlide = this.slides[this.activeIndex];
                    if (!activeSlide) return;
                    const animEls = activeSlide.querySelectorAll('.slide-animate');
                    animEls.forEach(el => {
                        el.style.animation = 'none';
                        el.offsetHeight; // reflow
                        el.style.animation = '';
                    });
                },
            },
            });
    });

    Alpine.directive('knowledgeslider', (el) => {
        new Swiper(el, {
            slidesPerView: 1,
            spaceBetween: 0,
            speed: 600,
            pagination: {
                el: el.querySelector('.knowledge-pagination'),
                type: 'bullets',
                clickable: true,
            },
        });
    });

    Alpine.directive('newsslider', (el, { value, modifiers, expression }, { Alpine, effect, evaluate, evaluateLater, cleanup }) => {
        const swiper = new Swiper(el, {
            slidesPerView: 1,
            spaceBetween: 0,
            speed: 600,
            pagination: {
                el: el.querySelector('.agi-pagination'),
                clickable: true,
            },
            navigation: {
                nextEl: el.querySelector('.agi-button-next'),
                prevEl: el.querySelector('.agi-button-prev'),
            },
        });
    });

    Alpine.directive('scrollbar', (el, { value, modifiers, expression }, { Alpine, effect, evaluate, evaluateLater, cleanup }) => {
        if (OverlayScrollbars)
            OverlayScrollbars(el, {
                scrollbars: {
                    visibility: 'auto',
                    autoHide: 'scroll',
                },
            });
    });
});

document.addEventListener("DOMContentLoaded", () => {
  const blocks = document.querySelectorAll(".agi-compat");
  if (!blocks.length || !window.gsap) return;

  // Nếu bạn có ScrollTrigger thì register
  if (window.ScrollTrigger && gsap && gsap.registerPlugin) {
    gsap.registerPlugin(ScrollTrigger);
  }

  blocks.forEach((root) => {
    const title = root.querySelector(".agi-compat__title");
    const desc = root.querySelector(".agi-compat__desc");
    const pills = root.querySelector(".agi-compat__pills");

    gsap.from([title, desc, pills], {
      y: 16,
      opacity: 0,
      duration: 0.8,
      ease: "power2.out",
      stagger: 0.08,
      scrollTrigger: window.ScrollTrigger
        ? { trigger: root, start: "top 80%" }
        : undefined
    });
  });
});