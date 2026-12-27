<?php
/**
 * LimeLight front page.
 *
 * @package LimeLight
 */

get_header();

$hero_image = get_theme_mod('limelight_hero_image', '');
$hero_title = get_theme_mod('limelight_hero_title', '');
if ('' === $hero_title) {
	$hero_title = __('FEEL THE LIMELIGHT.', 'limelight');
}
$contact_page = get_page_by_path('contact');
$about_page   = get_page_by_path('about');
?>

<section class="ll-hero"<?php if ($hero_image) : ?> style="background-image: linear-gradient(rgba(4, 10, 6, 0.55), rgba(4, 10, 6, 0.85)), url('<?php echo esc_url($hero_image); ?>');"<?php endif; ?>>
	<div class="ll-hero-inner">
		<p class="ll-hero-kicker"><?php bloginfo('description'); ?></p>
		<h1 class="ll-hero-title"><?php echo esc_html($hero_title); ?></h1>
		<div class="ll-hero-actions">
			<a class="ll-btn" href="<?php echo esc_url(get_post_type_archive_link('release') ? get_post_type_archive_link('release') : home_url('/music/')); ?>"><?php esc_html_e('Listen To The Music', 'limelight'); ?></a>
			<?php if ($contact_page) : ?>
				<a class="ll-btn ll-btn-ghost" href="<?php echo esc_url(get_permalink($contact_page)); ?>"><?php esc_html_e('Book Me', 'limelight'); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="ll-section" id="latest-releases">
	<div class="ll-container">
		<div class="ll-section-head">
			<h2 class="ll-display"><?php esc_html_e('Latest Releases', 'limelight'); ?></h2>
			<a class="ll-link-arrow" href="<?php echo esc_url(get_post_type_archive_link('release') ? get_post_type_archive_link('release') : home_url('/music/')); ?>"><?php esc_html_e('All music', 'limelight'); ?> →</a>
		</div>
		<?php
		$releases = new WP_Query(
			array(
				'post_type'      => 'release',
				'posts_per_page' => 3,
			)
		);
		if ($releases->have_posts()) :
			?>
			<div class="ll-grid ll-grid-3">
				<?php
				while ($releases->have_posts()) {
					$releases->the_post();
					limelight_release_card();
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="ll-muted"><?php esc_html_e('New music dropping soon. Check back shortly.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="ll-section ll-section-alt" id="tour-dates">
	<div class="ll-container">
		<div class="ll-section-head">
			<h2 class="ll-display"><?php esc_html_e('Upcoming Shows', 'limelight'); ?></h2>
			<a class="ll-link-arrow" href="<?php echo esc_url(get_post_type_archive_link('event') ? get_post_type_archive_link('event') : home_url('/events/')); ?>"><?php esc_html_e('All dates', 'limelight'); ?> →</a>
		</div>
		<?php
		$events = new WP_Query(
			array(
				'post_type'      => 'event',
				'posts_per_page' => 4,
				'meta_key'       => '_limelight_event_date',
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
				'meta_query'     => array(
					array(
						'key'     => '_limelight_event_date',
						'value'   => gmdate('Y-m-d'),
						'compare' => '>=',
						'type'    => 'DATE',
					),
				),
			)
		);
		if ($events->have_posts()) :
			?>
			<div class="ll-event-list">
				<?php
				while ($events->have_posts()) {
					$events->the_post();
					limelight_event_row();
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="ll-muted"><?php esc_html_e('No shows announced yet — join the mailing list via the contact page to hear first.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="ll-section" id="store">
	<div class="ll-container">
		<div class="ll-section-head">
			<h2 class="ll-display"><?php esc_html_e('The Store', 'limelight'); ?></h2>
			<?php $store_page = get_page_by_path('store'); ?>
			<?php if ($store_page) : ?>
				<a class="ll-link-arrow" href="<?php echo esc_url(get_permalink($store_page)); ?>"><?php esc_html_e('Visit the store', 'limelight'); ?> →</a>
			<?php endif; ?>
		</div>
		<p class="ll-section-lead"><?php esc_html_e('Beats, sample packs, presets, merch and more — instant downloads straight after checkout.', 'limelight'); ?></p>
		<?php if (class_exists('WooCommerce')) : ?>
			<div class="ll-store-products">
				<?php echo do_shortcode('[products limit="4" columns="4"]'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output. ?>
			</div>
		<?php else : ?>
			<p class="ll-muted"><?php esc_html_e('Store products are coming soon.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php if ($about_page) : ?>
<section class="ll-section ll-section-alt" id="about">
	<div class="ll-container ll-about">
		<div class="ll-about-media">
			<?php if (has_post_thumbnail($about_page->ID)) : ?>
				<?php echo get_the_post_thumbnail($about_page->ID, 'large'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>
		<div class="ll-about-body">
			<h2 class="ll-display"><?php esc_html_e('About', 'limelight'); ?></h2>
			<?php echo apply_filters('the_content', $about_page->post_content); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<a class="ll-btn ll-btn-ghost" href="<?php echo esc_url(get_permalink($about_page)); ?>"><?php esc_html_e('More About Me', 'limelight'); ?></a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
