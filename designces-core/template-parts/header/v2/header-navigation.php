<?php

/**
 * Header V2 - Desktop Navigation
 *
 * Purpose:
 * Displays the primary desktop navigation menu.
 *
 * Responsibilities:
 * - Render the registered WordPress navigation menu.
 * - Support nested navigation items.
 * - Provide accessible navigation markup.
 * - Provide a structure for dropdown and mega menus.
 *
 * Menu Location:
 * - primary-navigation
 *
 * JavaScript:
 * - Dropdown and mega menu interactions, if required.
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
   Navigation Markup
   ================================================== */
?>


<div class="site-header__navigation-wrapper">

    <nav
        class="site-header__navigation"
        aria-label="<?php esc_attr_e('Primary navigation', 'designces-core'); ?>">

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary-navigation',
                'container'      => false,
                'menu_id'        => 'site-header-primary-menu',
                'menu_class'     => 'site-header__menu',
                'fallback_cb'    => false,
                'depth'          => 3,
            )
        );
        ?>

    </nav>

</div>