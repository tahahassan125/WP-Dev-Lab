<?php

/**
 * Enqueue scripts and styles.
 *
 * @package Designces_Core
 */

/**
 * Get the active header version.
 *
 * @return string
 */
function designces_core_get_header_version()
{

	return 'v2';
}

function designces_core_enqueue_assets()
{
	/**
	 * Custom Google Font: Montserrat.
	 */
	wp_enqueue_style(
		'designces-core-montserrat',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	/**
	 * Custom Google Font: DM Sans.
	 */
	wp_enqueue_style(
		'designces-core-dm-sans',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);



	/**
	 * Custom Google Font: Source Sans Pro.
	 */
	//wp_enqueue_style(
	//	'designces-core-source-sans-pro',
	//	'https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,400;0,700;1,600&display=swap',
	//	array(),
	//	null
	//);


	/**
	 * Custom Google Font: Nunito.
	 */
	//wp_enqueue_style(
	//	'designces-core-nunito',
	//	'https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap',
	//	array(),
	//	null
	//);





	/**
	 * Bootstrap Icons.
	 */
	wp_enqueue_style(
		'designces-core-bootstrap-icons',
		get_template_directory_uri() . '/assets/icons/bootstrap-icons-1.13.1/bootstrap-icons.css',
		array(),
		'1.13.1'
	);


	/**
	 * Enqueue the theme stylesheet (style.css).
	 *
	 * This is the root stylesheet required by WordPress and contains
	 * the theme's base/Underscores styles.
	 */
	wp_enqueue_style(
		'designces-core-style',
		get_stylesheet_uri(),
		array(),
		_S_VERSION
	);


	/**
	 * Enqueue the compiled main stylesheet (main.css).
	 *
	 * This file is generated from assets/css/main.scss and contains
	 * Bootstrap plus the theme's custom styles.
	 */
	wp_enqueue_style(
		'designces-core-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(
			'designces-core-style',
			'designces-core-montserrat',
			'designces-core-dm-sans',
		),
		filemtime(get_template_directory() . '/assets/css/main.css')
	);


	/**
	 * Navigation script.
	 */
	//wp_enqueue_script(
	//	'designces-core-navigation',
	//	get_template_directory_uri() . '/js/navigation.js',
	//	array(),
	//	_S_VERSION,
	//	true
	//);

	/**
	 * Bootstrap JavaScript.
	 *
	 * Includes Popper.
	 */
	wp_enqueue_script(
		'designces-core-bootstrap',
		get_template_directory_uri() . '/assets/css/bootstrap-5.3.8/dist/js/bootstrap.bundle.min.js',
		array(),
		'5.3.8',
		true
	);


	/**
	 * Custom theme JavaScript.
	 */

	wp_enqueue_script(
		'designces-core-script',
		get_template_directory_uri() . '/assets/js/script.js',
		array('designces-core-bootstrap'),
		filemtime(get_template_directory() . '/assets/js/script.js'),
		true
	);

	if ('v2' === designces_core_get_header_version()) {

		$announcement_bar_js = get_template_directory()
			. '/assets/js/header/v2/announcement-bar.js';

		if (file_exists($announcement_bar_js)) {

			wp_enqueue_script(
				'designces-core-header-v2-announcement-bar',
				get_template_directory_uri() . '/assets/js/header/v2/announcement-bar.js',
				array(),
				filemtime($announcement_bar_js),
				true
			);
		}
	}



	/**
	 * Category Slider JavaScript.
	 *
	 * Controls the Previous and Next buttons
	 * for the WooCommerce category slider.
	 */
	wp_enqueue_script(
		'designces-core-category-slider',
		get_template_directory_uri() . '/assets/js/category-slider.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/category-slider.js'),
		true
	);

	/**
	 * Campaign Product Slider JavaScript.
	 *
	 * Handles Previous and Next navigation
	 * for campaign products.
	 */
	wp_enqueue_script(
		'designces-core-campaign-slider',
		get_template_directory_uri() . '/assets/js/campaign-slider.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/campaign-slider.js'),
		true
	);


	/**
	 * Campaign Countdown JavaScript.
	 *
	 * Updates the countdown timer for the active
	 * front-page campaign.
	 */
	wp_enqueue_script(
		'designces-core-campaign-countdown',
		get_template_directory_uri() . '/assets/js/campaign-countdown.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/campaign-countdown.js'),
		true
	);



	/**
	 * Comment reply script.
	 */
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}

add_action('wp_enqueue_scripts', 'designces_core_enqueue_assets');
