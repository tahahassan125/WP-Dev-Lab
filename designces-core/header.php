<?php

/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Designces_Core
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<div id="page" class="site">

		<a class="skip-link screen-reader-text" href="#primary">
			<?php esc_html_e('Skip to content', 'designces-core'); ?>
		</a>

		<?php
		/**
		 * Header V1 components.
		 */
		//get_template_part('template-parts/header/v1/announcement-bar');

		//get_template_part('template-parts/header/v1/main-header');

		//get_template_part('template-parts/header/v1/navigation');


		/**
		 * Active Header Version.
		 */
		$header_version = designces_core_get_header_version();


		/**
		 * Header components.
		 */
		get_template_part(
			'template-parts/header/' . $header_version . '/announcement-bar'
		);

		get_template_part(
			'template-parts/header/' . $header_version . '/main-header'
		);

		get_template_part(
			'template-parts/header/' . $header_version . '/navigation'
		);
