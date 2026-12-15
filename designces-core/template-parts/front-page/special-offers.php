<?php

/**
 * Special offers section.
 *
 * Displays published products currently on sale.
 * Reuses the shared WooCommerce product-card component.
 *
 * @package Designces_Core
 */
?>

<section class="container-fluid  special-offers"> <!--pt-5--> 

	<!-- Section header -->
	<div class="special-offers__header">

		<div class="special-offers__intro">

			<h2 class="special-offers__title">
				<?php esc_html_e('Special Offers', 'designces-core'); ?>
			</h2>

			<p class="special-offers__description">
				We offer a number of high quality toys to help keep
				your pets healthy and spoiled!
			</p>

		</div>

		<!-- Shop all offers link -->
		<a
			class="special-offers__link"
			href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
			Shop All Offers
		</a>

	</div>

	<!-- Product grid -->
	<div class="pt-5 pb-5 special-offers__grid">

		<?php
		if (class_exists('WooCommerce')) {

			$sale_products = wc_get_products(
				array(
					'limit'   => 6,
					'status'  => 'publish',
					'on_sale' => true,
					'return'  => 'objects',
				)
			);

			foreach ($sale_products as $product) {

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