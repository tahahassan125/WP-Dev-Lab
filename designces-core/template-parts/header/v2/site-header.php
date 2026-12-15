<?php

/**
 * Site Header Component
 *
 * @package Designces_Core
 */

?>

<header id="site-header" class="site-header">

    <!-- =========================================
     Announcement Bar
    ========================================= -->

    <div class="site-header__announcement">

        <div class="container-fluid">

            <div
                class="site-header__announcement-slider"
                data-announcement-slider
                data-autoplay="5000"
                role="region"
                aria-label="<?php esc_attr_e('Store announcements', 'designces-core'); ?>">

                <!-- Previous -->
                <button
                    class="site-header__announcement-control site-header__announcement-control--prev"
                    type="button"
                    data-announcement-prev
                    aria-label="<?php esc_attr_e('Previous announcement', 'designces-core'); ?>">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </button>


                <!-- Slides -->
                <div
                    class="site-header__announcement-slides"
                    data-announcement-slides>

                    <!-- Announcement 1 -->
                    <div
                        class="site-header__announcement-slide is-active"
                        data-announcement-slide
                        aria-hidden="false">
                        <p class="site-header__announcement-text">
                            <?php esc_html_e('Cash on delivery & bank transfer available', 'designces-core'); ?>
                        </p>
                    </div>


                    <!-- Announcement 2 -->
                    <div
                        class="site-header__announcement-slide"
                        data-announcement-slide
                        aria-hidden="true"
                        inert>
                        <p class="site-header__announcement-text">
                            <?php esc_html_e('Easy exchanges within 7 days', 'designces-core'); ?>
                        </p>
                    </div>


                    <!-- Announcement 3 -->
                    <div
                        class="site-header__announcement-slide"
                        data-announcement-slide
                        aria-hidden="true"
                        inert>
                        <p class="site-header__announcement-text">
                            <?php
                            printf(
                                /* translators: %s: WhatsApp contact number. */
                                esc_html__('WhatsApp us: %s', 'designces-core'),
                                esc_html('0349 2340409')
                            );
                            ?>
                        </p>
                    </div>

                </div>


                <!-- Next -->
                <button
                    class="site-header__announcement-control site-header__announcement-control--next"
                    type="button"
                    data-announcement-next
                    aria-label="<?php esc_attr_e('Next announcement', 'designces-core'); ?>">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>

            </div>

        </div>

    </div>



    <!-- =========================================
     Main Header
     ========================================= -->

    <div class="site-header__main">

        <div class="container-fluid">

            <div class="site-header__inner">


                <!-- Branding -->
                <div class="site-header__branding">

                    <?php if (has_custom_logo()) : ?>

                        <?php the_custom_logo(); ?>

                    <?php else : ?>

                        <a
                            href="<?php echo esc_url(home_url('/')); ?>"
                            class="site-header__logo"
                            rel="home">
                            <span class="site-header__site-title">
                                <?php echo esc_html(get_bloginfo('name')); ?>
                            </span>
                        </a>

                    <?php endif; ?>

                </div>


                <!-- Desktop Navigation -->
                <nav
                    class="site-header__navigation"
                    aria-label="<?php esc_attr_e('Primary Navigation', 'designces-core'); ?>">

                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary-navigation',
                            'container'      => false,
                            'menu_class'     => 'site-header__menu',
                            'fallback_cb'    => false,
                            'depth'          => 3,
                        )
                    );
                    ?>

                </nav>


                <!-- Header Actions -->
                <div class="site-header__actions">


                    <!-- Search -->
                    <button
                        class="site-header__search"
                        type="button"
                        aria-label="<?php esc_attr_e('Search', 'designces-core'); ?>">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>


                    <!-- Tracking -->
                    <a
                        class="site-header__tracking"
                        href="#"
                        aria-label="<?php esc_attr_e('Track Order', 'designces-core'); ?>">
                        <i class="bi bi-truck" aria-hidden="true"></i>
                    </a>


                    <!-- Account -->
                    <a
                        class="site-header__account"
                        href="#"
                        aria-label="<?php esc_attr_e('My Account', 'designces-core'); ?>">
                        <i class="bi bi-person" aria-hidden="true"></i>
                    </a>


                    <!-- Cart -->
                    <a
                        class="site-header__cart"
                        href="#"
                        aria-label="<?php esc_attr_e('Shopping Cart', 'designces-core'); ?>">
                        <i class="bi bi-bag" aria-hidden="true"></i>
                    </a>

                </div>


                <!-- Mobile Navigation -->
                <div class="site-header__mobile-navigation">


                    <!-- Menu Toggle -->
                    <button
                        class="site-header__menu-toggle"
                        type="button"
                        aria-label="<?php esc_attr_e('Open Menu', 'designces-core'); ?>"
                        aria-expanded="false"
                        aria-controls="site-header-mobile-menu">
                        <i class="bi bi-list" aria-hidden="true"></i>
                    </button>


                    <!-- Navigation Drawer -->
                    <div
                        class="site-header__mobile-menu"
                        id="site-header-mobile-menu"
                        hidden>

                        <!-- Mobile Menu Content -->

                    </div>

                </div>


            </div>

        </div>

    </div>


</header>