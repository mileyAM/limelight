<?php
/**
 * LimeLight single post template (also used for releases and events).
 *
 * @package LimeLight
 */

get_header();
?>

<section class="ll-page-hero">
	<div class="ll-container ll-narrow">
		<p class="ll-card-meta"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?> · <?php echo esc_html(get_the_date()); ?></p>
		<h1 class="ll-display"><?php the_title(); ?></h1>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container ll-narrow">
		<?php
		while (have_posts()) {
			the_post();
			if (has_post_thumbnail()) {
				the_post_thumbnail('large');
			}
			the_content();

			if ('release' === get_post_type()) {
				limelight_audio_player();
				$link_url = get_post_meta(get_the_ID(), '_limelight_link_url', true);
				if ($link_url) {
					?>
					<p><a class="ll-btn" href="<?php echo esc_url($link_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Listen / Buy Now', 'limelight'); ?></a></p>
					<?php
				}
			}

			if ('event' === get_post_type()) {
				$venue   = get_post_meta(get_the_ID(), '_limelight_event_venue', true);
				$tickets = get_post_meta(get_the_ID(), '_limelight_event_tickets', true);
				$date    = limelight_event_date(get_the_ID());
				?>
				<ul class="ll-event-facts">
					<?php if ($date) : ?><li><strong><?php esc_html_e('Date:', 'limelight'); ?></strong> <?php echo esc_html($date); ?></li><?php endif; ?>
					<?php if ($venue) : ?><li><strong><?php esc_html_e('Venue:', 'limelight'); ?></strong> <?php echo esc_html($venue); ?></li><?php endif; ?>
				</ul>
				<?php if ($tickets) : ?>
					<p><a class="ll-btn" href="<?php echo esc_url($tickets); ?>" target="_blank" rel="noopener"><?php esc_html_e('Get Tickets', 'limelight'); ?></a></p>
				<?php endif; ?>
				<?php
			}

			if (is_singular('post')) {
				comments_template();
			}
		}
		?>
	</div>
</section>

<?php get_footer(); ?>
