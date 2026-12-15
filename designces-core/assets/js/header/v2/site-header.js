/**
 * Site Header Functionality
 *
 * @package Designces_Core
 */

document.addEventListener("DOMContentLoaded", () => {
  /**
   * Announcement Slider
   */
  const initializeAnnouncementSlider = () => {
    const sliders = document.querySelectorAll("[data-announcement-slider]");

    sliders.forEach((slider) => {
      const slides = Array.from(
        slider.querySelectorAll("[data-announcement-slide]"),
      );

      const previousButton = slider.querySelector("[data-announcement-prev]");
      const nextButton = slider.querySelector("[data-announcement-next]");

      if (!slides.length) {
        return;
      }

      let currentIndex = slides.findIndex(
        (slide) => slide.getAttribute("aria-hidden") === "false",
      );

      if (currentIndex < 0) {
        currentIndex = 0;
      }

      const autoplayDelay = Math.max(
        1000,
        parseInt(slider.dataset.autoplay, 10) || 5000,
      );

      const prefersReducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
      );

      let autoplayTimer = null;

      let isHovered = false;
      let isFocused = false;
      let isPageVisible = !document.hidden;

      /**
       * Update active slide with fade transition.
       */
      const showSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
          const isActive = slideIndex === currentIndex;

          slide.classList.toggle("is-active", isActive);

          slide.setAttribute("aria-hidden", String(!isActive));

          slide.inert = !isActive;
        });
      };

      /**
       * Stop autoplay.
       */
      const stopAutoplay = () => {
        if (autoplayTimer !== null) {
          clearInterval(autoplayTimer);

          autoplayTimer = null;
        }
      };

      /**
       * Start autoplay.
       */
      const startAutoplay = () => {
        stopAutoplay();

        if (
          slides.length < 2 ||
          isHovered ||
          isFocused ||
          !isPageVisible ||
          prefersReducedMotion.matches
        ) {
          return;
        }

        autoplayTimer = setInterval(() => {
          showSlide(currentIndex + 1);
        }, autoplayDelay);
      };

      /**
       * Previous slide.
       */
      const previousSlide = () => {
        showSlide(currentIndex - 1);

        startAutoplay();
      };

      /**
       * Next slide.
       */
      const nextSlide = () => {
        showSlide(currentIndex + 1);

        startAutoplay();
      };

      /**
       * Initialize controls.
       */
      if (slides.length < 2) {
        if (previousButton) {
          previousButton.hidden = true;
        }

        if (nextButton) {
          nextButton.hidden = true;
        }
      } else {
        previousButton?.addEventListener("click", previousSlide);

        nextButton?.addEventListener("click", nextSlide);
      }

      /**
       * Pause on hover.
       */
      slider.addEventListener("mouseenter", () => {
        isHovered = true;

        stopAutoplay();
      });

      slider.addEventListener("mouseleave", () => {
        isHovered = false;

        startAutoplay();
      });

      /**
       * Pause while keyboard-focused.
       */
      slider.addEventListener("focusin", () => {
        isFocused = true;

        stopAutoplay();
      });

      slider.addEventListener("focusout", (event) => {
        if (!slider.contains(event.relatedTarget)) {
          isFocused = false;

          startAutoplay();
        }
      });

      /**
       * Pause when browser tab is inactive.
       */
      document.addEventListener("visibilitychange", () => {
        isPageVisible = !document.hidden;

        if (isPageVisible) {
          startAutoplay();
        } else {
          stopAutoplay();
        }
      });

      /**
       * Respect reduced motion preference.
       */
      prefersReducedMotion.addEventListener("change", () => {
        startAutoplay();
      });

      /**
       * Initialize slider.
       */
      showSlide(currentIndex);

      startAutoplay();
    });
  };

  // Initialize Announcement Slider.
  initializeAnnouncementSlider();
});
