<?php
/**
 * Template Name: Events / Tour Dates
 * Template Post Type: page
 *
 * Tour dates and live shows page.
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

		<h2 class="ll-display ll-display-small"><?php esc_html_e('Upcoming Shows', 'limelight'); ?></h2>
		<?php
		$events = new WP_Query(
			array(
				'post_type'      => 'event',
				'posts_per_page' => -1,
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
				?>
			</div>
			<?php
		else :
			?>
			<p class="ll-muted"><?php esc_html_e('No upcoming shows announced yet.', 'limelight'); ?></p>
		<?php endif;
		wp_reset_postdata();
		?>

		<h2 class="ll-display ll-display-small"><?php esc_html_e('Past Shows', 'limelight'); ?></h2>
		<?php
		$past_events = new WP_Query(
			array(
				'post_type'      => 'event',
				'posts_per_page' => 10,
				'meta_key'       => '_limelight_event_date',
				'orderby'        => 'meta_value',
				'order'          => 'DESC',
				'meta_query'     => array(
					array(
						'key'     => '_limelight_event_date',
						'value'   => gmdate('Y-m-d'),
						'compare' => '<',
						'type'    => 'DATE',
					),
				),
			)
		);
		if ($past_events->have_posts()) :
			?>
			<div class="ll-event-list">
				<?php
				while ($past_events->have_posts()) {
					$past_events->the_post();
					limelight_event_row();
				}
				?>
			</div>
			<?php
		else :
			?>
			<p class="ll-muted"><?php esc_html_e('No past shows to show yet.', 'limelight'); ?></p>
		<?php endif;
		wp_reset_postdata();
		?>
	</div>
</section>

<?php get_footer(); ?>
