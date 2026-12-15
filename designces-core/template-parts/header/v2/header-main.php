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


?>


<!-- ==================================================
     Header Markup
     ================================================== -->


<header class="site-header">

    <div class="site-header__container">

        <!-- ==========================================
             ROW 1: MAIN HEADER
             ========================================== -->
        <div class="site-header__main">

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

                <?php
                /* ==============================================
                   Brand Configuration
                ============================================== */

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


                <?php
                /* ==================================================
                   Header Actions Configuration
                ================================================== */

                // Search URL.
                $search_url = get_search_link();

                // Track Order page.
                $track_page = get_page_by_path('track-order');

                $track_url = $track_page
                    ? get_permalink($track_page->ID)
                    : home_url('/track-order/');

                // WooCommerce Account URL.
                $account_url = function_exists('wc_get_page_permalink')
                    ? wc_get_page_permalink('myaccount')
                    : wp_login_url();

                // WooCommerce Cart URL.
                $cart_url = function_exists('wc_get_cart_url')
                    ? wc_get_cart_url()
                    : home_url('/cart/');

                // WooCommerce Cart Count.
                $cart_count = (
                    function_exists('WC') &&
                    WC()->cart
                )
                    ? WC()->cart->get_cart_contents_count()
                    : 0;
                ?>

                <div class="site-header__actions">

                    <!-- Search -->
                    <a
                        class="site-header__action site-header__action--search"
                        href="<?php echo esc_url($search_url); ?>"
                        aria-label="<?php esc_attr_e('Search', 'designces-core'); ?>">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </a>

                    <!-- Track Order -->
                    <a
                        class="site-header__action site-header__action--track"
                        href="<?php echo esc_url($track_url); ?>"
                        aria-label="<?php esc_attr_e('Track your order', 'designces-core'); ?>">
                        <i class="bi bi-truck" aria-hidden="true"></i>
                    </a>

                    <!-- Account -->
                    <a
                        class="site-header__action site-header__action--account"
                        href="<?php echo esc_url($account_url); ?>"
                        aria-label="<?php esc_attr_e('My account', 'designces-core'); ?>">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </a>

                    <!-- Shopping Bag -->
                    <a
                        class="site-header__action site-header__action--cart"
                        href="<?php echo esc_url($cart_url); ?>"
                        aria-label="<?php echo esc_attr(sprintf(__('Shopping bag, %d items', 'designces-core'), $cart_count)); ?>">
                        <i class="bi bi-bag" aria-hidden="true"></i>

                        <?php if ($cart_count > 0) : ?>
                            <span class="site-header__cart-count">
                                <?php echo esc_html($cart_count); ?>
                            </span>
                        <?php endif; ?>
                    </a>

                </div>


            </div>

        </div>

        <!-- ==========================================
               ROW 2: DESKTOP NAVIGATION
               ========================================== -->

        <!-- Desktop Navigation -->
        <?php
        get_template_part(
            'template-parts/header/v2/header-navigation'
        );
        ?>

    </div>


</header>