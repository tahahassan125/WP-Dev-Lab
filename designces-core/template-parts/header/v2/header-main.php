<?php

/**
 * Header V2 - Main Header
 *
 * Purpose:
 * Provides the primary header layout and organizes
 * its main components.
 *
 * Responsibilities:
 * - Render the three-column header layout.
 * - Display the WordPress Custom Logo.
 * - Load the mobile navigation drawer.
 * - Provide a container for header actions.
 * - Load the desktop navigation component.
 *
 * Components:
 * - header-mobile-drawer.php
 * - header-navigation.php
 *
 * CSS:
 * assets/scss/header/v2/_header.scss
 *
 * CSS Methodology:
 * BEM (Block Element Modifier)
 *
 * @package Designces_Core
 */


/* ==================================================
   Security Check
   ================================================== */

defined('ABSPATH') || exit;


/* ==================================================
   Component Configuration
   ================================================== */

// Retrieve site identity.
$custom_logo_id = get_theme_mod('custom_logo');
$site_name      = get_bloginfo('name');

// Retrieve logo alternative text.
$logo_alt = $custom_logo_id
    ? get_post_meta($custom_logo_id, '_wp_attachment_image_alt', true)
    : '';

// Fallback to site name if logo alt text is unavailable.
$logo_alt = $logo_alt ? $logo_alt : $site_name;

?>


<!-- ==================================================
     Header Markup
     ================================================== -->


<header class="site-header">

    <div class="site-header__container">

        <!-- Left Column: Mobile Drawer -->
        <div class="site-header__column site-header__column--left">

            <?php
            get_template_part(
                'template-parts/header/v2/header-mobile-drawer'
            );
            ?>

        </div>

        <!-- Center Column: Brand Logo -->
        <div class="site-header__column site-header__column--center">

            <div class="site-header__brand">

                <a
                    class="site-header__brand-link"
                    href="<?php echo esc_url(home_url('/')); ?>"
                    aria-label="<?php echo esc_attr($site_name); ?>">

                    <?php if ($custom_logo_id) : ?>

                        <?php
                        echo wp_get_attachment_image(
                            $custom_logo_id,
                            'full',
                            false,
                            array(
                                'class' => 'site-header__logo-image',
                                'alt'   => $logo_alt,
                            )
                        );
                        ?>

                    <?php else : ?>

                        <span class="site-header__site-title">
                            <?php echo esc_html($site_name); ?>
                        </span>

                    <?php endif; ?>

                </a>

            </div>

        </div>

        <!-- Right Column: Header Actions -->
        <div class="site-header__column site-header__column--right">

            <!-- Search, Account and Cart will be added here. -->

        </div>

    </div>

    <!-- Desktop Navigation -->
    <?php
    get_template_part(
        'template-parts/header/v2/header-navigation'
    );
    ?>

</header>