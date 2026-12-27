<?php
/**
 * Template Name: Store
 * Template Post Type: page
 *
 * Store page powered by WooCommerce. Create products in
 * Products → Add New and tick "Downloadable" to sell digital
 * downloads (beats, sample packs, presets, instrumentals).
 *
 * @package LimeLight
 */

get_header();
?>

<section class="ll-page-hero">
	<div class="ll-container">
		<h1 class="ll-display"><?php the_title(); ?></h1>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container">
		<?php while (have_posts()) : the_post(); ?>
			<div class="ll-entry-content"><?php the_content(); ?></div>
		<?php endwhile; ?>

		<?php if (class_exists('WooCommerce')) : ?>
			<div class="ll-store-products">
				<?php echo do_shortcode('[products limit="12" columns="4"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output. ?>
			</div>
			<p class="ll-muted"><?php esc_html_e('Digital downloads are delivered by email immediately after purchase. Merch ships worldwide.', 'limelight'); ?></p>
		<?php else : ?>
			<div class="ll-notice">
				<p><?php esc_html_e('The store needs WooCommerce. Install and activate WooCommerce to sell beats, sample packs, presets and merch.', 'limelight'); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
