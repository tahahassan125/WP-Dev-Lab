<?php

/**
 * Header V2 - Layout Controller
 *
 * Purpose:
 * Controls the overall structure and rendering order
 * of Header V2 components.
 *
 * Responsibilities:
 * - Render the announcement bar.
 * - Render the main header.
 * - Maintain the overall header component structure.
 *
 * Components:
 * - header-announcement.php
 * - header-main.php
 *
 * @package Designces_Core
 */

defined('ABSPATH') || exit;
?>

<div class="site-header-wrapper">

    <?php
    // Announcement Bar.
    get_template_part(
        'template-parts/header/v2/header-announcement'
    );

    // Main Header.
    get_template_part(
        'template-parts/header/v2/header-main'
    );
    ?>

</div>