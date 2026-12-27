<?php
/**
 * LimeLight archive template.
 *
 * @package LimeLight
 */

get_header();
?>

<section class="ll-page-hero">
	<div class="ll-container">
		<h1 class="ll-display"><?php the_archive_title(); ?></h1>
		<?php the_archive_description('<div class="ll-archive-description">', '</div>'); ?>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container">
		<?php if (have_posts()) : ?>
			<?php $is_events = is_post_type_archive('event'); ?>
			<div class="<?php echo $is_events ? 'll-event-list' : 'll-grid ll-grid-3'; ?>">
				<?php
				while (have_posts()) {
					the_post();
					if ('release' === get_post_type()) {
						limelight_release_card();
					} elseif ('event' === get_post_type()) {
						limelight_event_row();
					} else {
						?>
						<article <?php post_class('ll-card'); ?>>
							<div class="ll-card-body">
								<h3 class="ll-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<?php the_excerpt(); ?>
							</div>
						</article>
						<?php
					}
				}
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __('← Newer', 'limelight'),
					'next_text' => __('Older →', 'limelight'),
				)
			);
		else :
			?>
			<p class="ll-muted"><?php esc_html_e('Nothing found.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
