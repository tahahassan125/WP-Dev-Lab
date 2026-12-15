/**
 * Header V2 - Announcement Bar
 *
 * Purpose:
 * Controls the interactive behavior of the announcement bar.
 *
 * Responsibilities:
 * - Initialize announcement bar components.
 * - Handle automatic slide rotation.
 * - Handle previous and next navigation.
 * - Support infinite slide looping.
 * - Reset autoplay timer after manual navigation.
 * - Pause autoplay when the browser tab is hidden.
 * - Respect the user's reduced-motion preference.
 * - Prevent duplicate component initialization.
 *
 * Dependencies:
 * - header-announcement.php
 * - Bootstrap Icons (icon presentation only).
 *
 * HTML Data Attributes:
 * - data-announcement-bar
 * - data-announcement-interval
 * - data-announcement-slide
 * - data-announcement-prev
 * - data-announcement-next
 *
 * @package Designces_Core
 */


(() => {
    'use strict';

    /**
     * Initialize an announcement bar.
     *
     * @param {HTMLElement} announcementBar
     */
    const initAnnouncementBar = (announcementBar) => {

        // Prevent duplicate initialization.
        if (announcementBar.dataset.initialized === 'true') {
            return;
        }

        const slides = Array.from(
            announcementBar.querySelectorAll('[data-announcement-slide]')
        );

        const previousButton = announcementBar.querySelector(
            '[data-announcement-prev]'
        );

        const nextButton = announcementBar.querySelector(
            '[data-announcement-next]'
        );

        // No slides: nothing to initialize.
        if (!slides.length) {
            return;
        }

        // Mark component as initialized.
        announcementBar.dataset.initialized = 'true';

        // Read autoplay interval from HTML.
        const interval = Math.max(
            1000,
            Number(announcementBar.dataset.announcementInterval) || 5000
        );

        const prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        let currentIndex = Math.max(
            0,
            slides.findIndex(
                (slide) => slide.getAttribute('aria-hidden') === 'false'
            )
        );

        let timerId = null;

        /**
         * Update the active slide.
         *
         * @param {number} index
         */
        const showSlide = (index) => {

            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {

                const isActive = slideIndex === currentIndex;

                slide.setAttribute(
                    'aria-hidden',
                    String(!isActive)
                );

            });

        };

        /**
         * Stop the autoplay timer.
         */
        const stopAutoplay = () => {

            if (timerId !== null) {
                window.clearTimeout(timerId);
                timerId = null;
            }

        };

        /**
         * Schedule the next slide.
         */
        const startAutoplay = () => {

            stopAutoplay();

            if (
                slides.length <= 1 ||
                prefersReducedMotion.matches ||
                document.hidden
            ) {
                return;
            }

            timerId = window.setTimeout(() => {

                showSlide(currentIndex + 1);

                startAutoplay();

            }, interval);

        };

        /**
         * Navigate to another slide.
         *
         * @param {number} direction
         */
        const navigate = (direction) => {

            if (slides.length <= 1) {
                return;
            }

            showSlide(currentIndex + direction);

            // Restart the autoplay countdown.
            startAutoplay();

        };

        // Hide navigation when only one slide exists.
        if (slides.length <= 1) {

            if (previousButton) {
                previousButton.hidden = true;
            }

            if (nextButton) {
                nextButton.hidden = true;
            }

        } else {

            // Previous button.
            previousButton?.addEventListener('click', () => {
                navigate(-1);
            });

            // Next button.
            nextButton?.addEventListener('click', () => {
                navigate(1);
            });

        }

        // Pause autoplay when browser tab becomes hidden.
        document.addEventListener('visibilitychange', () => {

            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }

        });

        // Respond to reduced-motion preference changes.
        prefersReducedMotion.addEventListener('change', () => {
            startAutoplay();
        });

        // Normalize initial slide state.
        showSlide(currentIndex);

        // Start automatic rotation.
        startAutoplay();

    };


    /**
     * Initialize all announcement bars on the page.
     */
    const initAnnouncementBars = () => {

        const announcementBars = document.querySelectorAll(
            '[data-announcement-bar]'
        );

        announcementBars.forEach(initAnnouncementBar);

    };


    // Initialize after the DOM is ready.
    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initAnnouncementBars,
            { once: true }
        );

    } else {

        initAnnouncementBars();

    }

})();
