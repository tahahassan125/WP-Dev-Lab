<?php

/**
 * Main header.
 *
 * @package Designces_Core
 */
?>

<header id="masthead" class="site-header">

	<div class="container-fluid px-3 px-lg-4 pt-2 pb-2">

		<div class="row align-items-center">

			<!-- =====================================================
			     Logo / Site Identity
			     ===================================================== -->

			<div class="col d-flex justify-content-center justify-content-md-start site-header__logo">

				<?php
				if (has_custom_logo()) :
					the_custom_logo();
				else :
				?>
					<a
						class="site-header__site-title"
						href="<?php echo esc_url(home_url('/')); ?>" 
						rel="home">
						<?php bloginfo('name'); ?>
					</a>
				<?php
				endif;
				?>

			</div>


			<!-- =====================================================
			     Search
			     ===================================================== -->

			<div class="col-sm-12 col-md-5 site-header__search">

				<?php
				if (function_exists('aws_get_search_form')) {
					aws_get_search_form();
				}
				?>

			</div>




			<!-- =====================================================
             Header Actions: Track Order, Account & Cart
            ===================================================== -->

			<div class="col site-header__actions d-flex justify-content-end align-items-center pt-2">

				<!-- Track Order -->
				<span
					class="site-header__action site-header__track"
					title="<?php esc_attr_e('Track Order (Coming Soon)', 'designces-core'); ?>"
					aria-label="<?php esc_attr_e('Track Order (Coming Soon)', 'designces-core'); ?>">

					<i class="bi bi-truck" aria-hidden="true"></i>

				</span>


				<!-- My Account -->
				<?php if (function_exists('wc_get_page_permalink')) : ?>

					<a
						class="site-header__action site-header__account"
						href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"
						aria-label="<?php esc_attr_e('My Account', 'designces-core'); ?>"
						title="<?php esc_attr_e('My Account', 'designces-core'); ?>">

						<i class="bi bi-person" aria-hidden="true"></i>

					</a>

				<?php endif; ?>


				<!-- Shopping Cart -->
				<div class="site-header__cart">

					<?php if (function_exists('WC') && WC()->cart) : ?>

						<?php $cart_count = WC()->cart->get_cart_contents_count(); ?>

						<a
							class="site-header__cart-icon"
							href="<?php echo esc_url(wc_get_cart_url()); ?>"
							aria-label="<?php esc_attr_e('View shopping cart', 'designces-core'); ?>"
							title="<?php esc_attr_e('View shopping cart', 'designces-core'); ?>">

							<i class="bi bi-bag-dash" aria-hidden="true"></i>

							<?php if ($cart_count > 0) : ?>
								<span class="site-header__cart-count">
									<?php echo esc_html($cart_count); ?>
								</span>
							<?php endif; ?>

						</a>

					<?php endif; ?>

				</div>

			</div>



			<!-- =====================================================
			     Mobile Navigation Toggle
			     ===================================================== -->

			<div class="col-auto site-header__menu-toggle">

				<button
					class="menu-toggle"
					type="button"
					data-bs-toggle="offcanvas"
					data-bs-target="#site-navigation"
					aria-controls="site-navigation"
					aria-expanded="false"
					aria-label="<?php esc_attr_e('Open navigation menu', 'designces-core'); ?>">
					<i class="bi bi-list" aria-hidden="true"></i>
				</button>

			</div>

		</div>

	</div>

</header><!-- #masthead -->