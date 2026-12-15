<?php

/**
 * Header V2 - Mobile Navigation Drawer
 *
 * Purpose:
 * Provides the responsive navigation drawer interface
 * for mobile and tablet devices.
 *
 * Responsibilities:
 * - Render the menu toggle button.
 * - Render the mobile drawer panel.
 * - Provide drawer close controls.
 * - Provide the drawer backdrop.
 * - Render the WordPress mobile navigation menu.
 * - Support nested navigation items.
 * - Maintain accessible drawer markup.
 *
 * Menu Location:
 * - primary-navigation
 *
 * Menu Depth:
 * - 3 levels
 *
 * JavaScript:
 * - Drawer open/close.
 * - Escape key handling.
 * - Focus management.
 * - Body scroll locking.
 * - Backdrop interaction.
 *
 * CSS:
 * - assets/scss/header/v2/_header.scss
 *
 * CSS Methodology:
 * - BEM (Block Element Modifier)
 *
 * @package Designces_Core
 */


/* ==================================================
   Security Check
   ================================================== */

defined('ABSPATH') || exit;


/* ==================================================
   Drawer Markup
   ================================================== */
?>

<div class="site-header__drawer">

    <!-- Menu Toggle -->
    <button
        class="site-header__menu-toggle"
        type="button"
        aria-label="<?php esc_attr_e('Open menu', 'designces-core'); ?>"
        aria-expanded="false"
        aria-controls="site-header-mobile-menu"
        data-drawer-toggle>

        <span
            class="site-header__menu-icon site-header__menu-icon--open"
            aria-hidden="true">
            <i class="bi bi-list"></i>
        </span>

        <span
            class="site-header__menu-icon site-header__menu-icon--close"
            aria-hidden="true">
            <i class="bi bi-x-lg"></i>
        </span>

    </button>


    <!-- Drawer Panel -->
    <div
        class="site-header__drawer-panel"
        id="site-header-mobile-menu"
        role="dialog"
        aria-modal="true"
        aria-labelledby="site-header-drawer-title"
        tabindex="-1"
        hidden
        data-drawer-panel>

        <!-- Drawer Header -->
        <div class="site-header__drawer-header">

            <span
                class="site-header__drawer-title"
                id="site-header-drawer-title">
                <?php esc_html_e('Menu', 'designces-core'); ?>
            </span>

            <button
                class="site-header__drawer-close"
                type="button"
                aria-label="<?php esc_attr_e('Close menu', 'designces-core'); ?>"
                data-drawer-close>

                <i class="bi bi-x-lg" aria-hidden="true"></i>

            </button>

        </div>


        <!-- Drawer Navigation -->
        <nav
            class="site-header__drawer-navigation"
            aria-label="<?php esc_attr_e('Mobile navigation', 'designces-core'); ?>">

            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary-navigation',
                    'container'      => false,
                    'menu_id'        => 'site-header-mobile-menu-list',
                    'menu_class'     => 'site-header__drawer-menu',
                    'fallback_cb'    => false,
                    'depth'          => 3,
                )
            );
            ?>

        </nav>

    </div>


    <!-- Drawer Backdrop -->
    <div
        class="site-header__drawer-backdrop"
        aria-hidden="true"
        hidden
        data-drawer-backdrop>
    </div>

</div>