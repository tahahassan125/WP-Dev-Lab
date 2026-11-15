<?php

/**
 * Popular products section.
 *
 * @package Designces_Core
 */
?>

<section class="container-fluid popular-products">

	<div class="popular-products__header">

		<!-- Section heading and description -->
		<div class="popular-products__intro">

			<h2 class="popular-products__title">
				The Crowd Favorites
			</h2>

			<p class="popular-products__description">
				See what everyone is adding to their cart right now.
			</p>

		</div>

		<!-- Best sellers link -->
		<a
			class="popular-products__link"
			href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
			Shop Best Sellers
		</a>

	</div>

	<div class="pt-5 pb-5 popular-products__grid">

		<?php
		if (class_exists('WooCommerce')) {

			$popular_products = wc_get_products(
				array(
					'limit'   => 6,
					'status'  => 'publish',
					'orderby' => 'popularity',
					'order'   => 'DESC',
					'return'  => 'objects',
				)
			);

			foreach ($popular_products as $product) {

				get_template_part(
					'template-parts/products/product-card',
					null,
					array(
						'product' => $product,
					)
				);
			}
		}
		?>

	</div>

</section>