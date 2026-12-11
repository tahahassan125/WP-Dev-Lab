<?php

/**
 * Header V2 - Mobile Navigation Drawer
 *
 * Purpose:
 * Provides the mobile navigation drawer interface.
 *
 * Responsibilities:
 * - Render the menu toggle button.
 * - Render the mobile drawer panel.
 * - Provide drawer close controls.
 * - Provide the drawer backdrop.
 * - Render the mobile navigation menu.
 * - Maintain accessible navigation markup.
 *
 * JavaScript:
 * Drawer open/close, Escape key, focus management
 * and body scroll locking.
 *
 * SCSS:
 * assets/scss/header/v2/_mobile-drawer.scss
 *
 * @package Designces_Core
 */

defined('ABSPATH') || exit;
?>


<div class="site-header__drawer">

    <!-- Menu Toggle -->
    <button
        class="site-header__menu-toggle"
        type="button"
        aria-label="<?php esc_attr_e('Open menu', 'designces-core'); ?>"
        aria-expanded="false"
        aria-controls="site-header-mobile-menu">

        <span class="site-header__menu-icon site-header__menu-icon--open" aria-hidden="true">
            <i class="bi bi-list"></i>
        </span>

        <span class="site-header__menu-icon site-header__menu-icon--close" aria-hidden="true">
            <i class="bi bi-x-lg"></i>
        </span>

    </button>

    <!-- Drawer Panel -->
    <div
        class="site-header__drawer-panel"
        id="site-header-mobile-menu"
        hidden>

        <!-- Drawer Header -->
        <div class="site-header__drawer-header">

            <span class="site-header__drawer-title">
                <?php esc_html_e('Menu', 'designces-core'); ?>
            </span>

            <button
                class="site-header__drawer-close"
                type="button"
                aria-label="<?php esc_attr_e('Close menu', 'designces-core'); ?>">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>

        </div>

        <!-- Drawer Navigation -->
        <nav
            class="site-header__drawer-navigation"
            aria-label="<?php esc_attr_e('Mobile navigation', 'designces-core'); ?>">

            <!-- Mobile navigation menu will be implemented here. -->

        </nav>

    </div>

    <!-- Drawer Backdrop -->
    <div class="site-header__drawer-backdrop" hidden></div>

</div>