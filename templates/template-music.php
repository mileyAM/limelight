<?php
/**
 * Template Name: Music
 * Template Post Type: page
 *
 * Full discography / releases page.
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

		<?php
		$releases = new WP_Query(
			array(
				'post_type'      => 'release',
				'posts_per_page' => 9,
				'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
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
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __('← Newer', 'limelight'),
					'next_text' => __('Older →', 'limelight'),
					'current'   => max(1, (int) get_query_var('paged')),
					'total'     => $releases->max_num_pages,
				)
			);
			wp_reset_postdata();
		else :
			?>
			<p class="ll-muted"><?php esc_html_e('Releases are being mastered as we speak. Check back soon.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
