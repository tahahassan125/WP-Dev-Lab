<?php

/**
 * Header V2 - Announcement Bar
 *
 * Purpose:
 * Displays promotional messages and important
 * store announcements above the main header.
 *
 * Responsibilities:
 * - Display announcement messages.
 * - Provide previous and next navigation controls.
 * - Support announcement rotation.
 * - Maintain accessible announcement markup.
 *
 * JavaScript:
 * Announcement rotation and navigation controls.
 *
 * SCSS:
 * assets/scss/header/v2/_header.scss
 *
 * @package Designces_Core
 */

defined('ABSPATH') || exit;
?>

<aside
	class="announcement-bar"
	aria-label="<?php esc_attr_e('Store announcements', 'designces-core'); ?>"
	data-announcement-bar
	data-announcement-interval="5000">

	<div class="announcement-bar__container">

		<!-- Previous Announcement -->
		<button
			type="button"
			class="announcement-bar__arrow announcement-bar__arrow--previous"
			aria-label="<?php esc_attr_e('Previous announcement', 'designces-core'); ?>"
			aria-controls="announcement-bar-slides"
			data-announcement-prev>

			<i class="bi bi-chevron-left" aria-hidden="true"></i>

		</button>

		<!-- Announcement Slider -->
		<div
			class="announcement-bar__slider"
			aria-live="off"
			aria-atomic="true">

			<div
				class="announcement-bar__slides"
				id="announcement-bar-slides">

				<!-- Announcement 1 -->
				<div
					class="announcement-bar__slide"
					aria-hidden="false"
					data-announcement-slide>

					<p class="announcement-bar__message">
						<?php esc_html_e('Cash on delivery & bank transfer available', 'designces-core'); ?>
					</p>

				</div>

				<!-- Announcement 2 -->
				<div
					class="announcement-bar__slide"
					aria-hidden="true"
					data-announcement-slide>

					<p class="announcement-bar__message">
						<?php esc_html_e('Easy exchanges within 7 days', 'designces-core'); ?>
					</p>

				</div>

				<!-- Announcement 3 -->
				<div
					class="announcement-bar__slide"
					aria-hidden="true"
					data-announcement-slide>

					<p class="announcement-bar__message">
						<?php esc_html_e('Need help? Contact our customer support', 'designces-core'); ?>
					</p>

				</div>

			</div>

		</div>

		<!-- Next Announcement -->
		<button
			type="button"
			class="announcement-bar__arrow announcement-bar__arrow--next"
			aria-label="<?php esc_attr_e('Next announcement', 'designces-core'); ?>"
			aria-controls="announcement-bar-slides"
			data-announcement-next>

			<i class="bi bi-chevron-right" aria-hidden="true"></i>

		</button>

	</div>

</aside>