<?php
/**
 * LimeLight helper functions.
 *
 * @package LimeLight
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Get the configured social networks as a list of links.
 *
 * @return string HTML list of social links (empty when none are set).
 */
function limelight_social_links() {
	$networks = array(
		'instagram' => __('Instagram', 'limelight'),
		'youtube'   => __('YouTube', 'limelight'),
		'tiktok'    => __('TikTok', 'limelight'),
		'spotify'   => __('Spotify', 'limelight'),
		'twitter'   => __('X / Twitter', 'limelight'),
	);

	$html = '';
	foreach ($networks as $key => $label) {
		$url = get_theme_mod('limelight_social_' . $key, '');
		if ($url) {
			$html .= '<a class="ll-social-link" href="' . esc_url($url) . '" target="_blank" rel="noopener">' . esc_html($label) . '</a>';
		}
	}
	return $html;
}

/**
 * Format an event date for display.
 *
 * @param int $post_id Post ID.
 * @return string Formatted date, or empty string.
 */
function limelight_event_date($post_id) {
	$date = get_post_meta($post_id, '_limelight_event_date', true);
	if (!$date) {
		return '';
	}
	$timestamp = strtotime($date);
	return $timestamp ? date_i18n(get_option('date_format'), $timestamp) : $date;
}

/**
 * Render the audio player for the current release, if an audio URL is set.
 */
function limelight_audio_player() {
	$audio_url = get_post_meta(get_the_ID(), '_limelight_audio_url', true);
	if (!$audio_url) {
		return;
	}
	?>
	<div class="ll-audio-player">
		<p class="ll-audio-label"><?php esc_html_e('Now Playing', 'limelight'); ?></p>
		<audio controls preload="none" src="<?php echo esc_url($audio_url); ?>">
			<?php esc_html_e('Your browser does not support the audio element.', 'limelight'); ?>
		</audio>
	</div>
	<?php
}

/**
 * Render a release card (cover art, title, listen button).
 */
function limelight_release_card() {
	$link_url = get_post_meta(get_the_ID(), '_limelight_link_url', true);
	?>
	<article <?php post_class('ll-card'); ?>>
		<a href="<?php the_permalink(); ?>" class="ll-card-media" aria-hidden="true" tabindex="-1">
			<?php if (has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('large'); ?>
			<?php else : ?>
				<span class="ll-card-placeholder" aria-hidden="true">♪</span>
			<?php endif; ?>
		</a>
		<div class="ll-card-body">
			<h3 class="ll-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php if ($link_url) : ?>
				<a class="ll-btn ll-btn-small" href="<?php echo esc_url($link_url); ?>" target="_blank" rel="noopener"><?php esc_html_e('Listen Now', 'limelight'); ?></a>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Render an event row (date, title, venue, ticket button).
 */
function limelight_event_row() {
	$venue   = get_post_meta(get_the_ID(), '_limelight_event_venue', true);
	$tickets = get_post_meta(get_the_ID(), '_limelight_event_tickets', true);
	$date    = limelight_event_date(get_the_ID());
	?>
	<article <?php post_class('ll-event-row'); ?>>
		<div class="ll-event-date">
			<?php if ($date) : ?>
				<time><?php echo esc_html($date); ?></time>
			<?php else : ?>
				<time><?php echo esc_html(get_the_date()); ?></time>
			<?php endif; ?>
		</div>
		<div class="ll-event-info">
			<h3 class="ll-event-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php if ($venue) : ?>
				<p class="ll-event-venue"><?php echo esc_html($venue); ?></p>
			<?php endif; ?>
		</div>
		<?php if ($tickets) : ?>
			<a class="ll-btn ll-btn-small" href="<?php echo esc_url($tickets); ?>" target="_blank" rel="noopener"><?php esc_html_e('Tickets', 'limelight'); ?></a>
		<?php endif; ?>
	</article>
	<?php
}
