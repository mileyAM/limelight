<?php
/**
 * LimeLight functions and definitions.
 *
 * @package LimeLight
 */

if (!defined('ABSPATH')) {
	exit;
}

define('LIMELIGHT_VERSION', '1.0.0');

require get_template_directory() . '/inc/helpers.php';

/**
 * Theme setup.
 */
function limelight_setup() {
	load_theme_textdomain('limelight', get_template_directory() . '/languages');

	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 200,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_theme_support('woocommerce');

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'limelight'),
			'footer'  => __('Footer Menu', 'limelight'),
		)
	);
}
add_action('after_setup_theme', 'limelight_setup');

/**
 * Enqueue frontend assets.
 */
function limelight_assets() {
	wp_enqueue_style(
		'limelight-fonts',
		'https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style('limelight-style', get_stylesheet_uri(), array(), LIMELIGHT_VERSION);
	wp_enqueue_style('limelight-main', get_template_directory_uri() . '/assets/css/main.css', array('limelight-style'), LIMELIGHT_VERSION);
	wp_enqueue_script('limelight-main', get_template_directory_uri() . '/assets/js/main.js', array(), LIMELIGHT_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'limelight_assets');

/**
 * Post types: releases (music) and events (tour dates / shows).
 */
function limelight_post_types() {
	register_post_type(
		'release',
		array(
			'labels'       => array(
				'name'          => __('Releases', 'limelight'),
				'singular_name' => __('Release', 'limelight'),
				'add_new_item'  => __('Add New Release', 'limelight'),
				'edit_item'     => __('Edit Release', 'limelight'),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array('slug' => 'music'),
			'supports'     => array('title', 'editor', 'excerpt', 'thumbnail'),
			'menu_icon'    => 'dashicons-format-audio',
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'event',
		array(
			'labels'       => array(
				'name'          => __('Events', 'limelight'),
				'singular_name' => __('Event', 'limelight'),
				'add_new_item'  => __('Add New Event', 'limelight'),
				'edit_item'     => __('Edit Event', 'limelight'),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array('slug' => 'events'),
			'supports'     => array('title', 'editor', 'thumbnail'),
			'menu_icon'    => 'dashicons-calendar-alt',
			'show_in_rest' => true,
		)
	);
}
add_action('init', 'limelight_post_types');

/**
 * Meta boxes for release links and event details.
 */
function limelight_meta_boxes() {
	add_meta_box('limelight_release_link', __('Release / Stream Link', 'limelight'), 'limelight_release_link_box', 'release', 'side');
	add_meta_box('limelight_event_details', __('Event Details', 'limelight'), 'limelight_event_details_box', 'event', 'normal');
}
add_action('add_meta_boxes', 'limelight_meta_boxes');

/**
 * Release link meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function limelight_release_link_box($post) {
	wp_nonce_field('limelight_meta_save', 'limelight_meta_nonce');
	$url   = get_post_meta($post->ID, '_limelight_link_url', true);
	$audio = get_post_meta($post->ID, '_limelight_audio_url', true);
	?>
	<p>
		<label for="limelight_link_url"><?php esc_html_e('Stream or buy link (Spotify, YouTube, Apple Music, Bandcamp…)', 'limelight'); ?></label>
	</p>
	<input type="url" id="limelight_link_url" name="limelight_link_url" value="<?php echo esc_attr($url); ?>" class="widefat" placeholder="https://open.spotify.com/…">
	<p>
		<label for="limelight_audio_url"><?php esc_html_e('Audio file URL (MP3) — displays a music player on the release page', 'limelight'); ?></label>
	</p>
	<input type="url" id="limelight_audio_url" name="limelight_audio_url" value="<?php echo esc_attr($audio); ?>" class="widefat" placeholder="https://…/track.mp3">
	<?php
}

/**
 * Event details meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function limelight_event_details_box($post) {
	wp_nonce_field('limelight_meta_save', 'limelight_meta_nonce');
	$date    = get_post_meta($post->ID, '_limelight_event_date', true);
	$venue   = get_post_meta($post->ID, '_limelight_event_venue', true);
	$tickets = get_post_meta($post->ID, '_limelight_event_tickets', true);
	?>
	<p>
		<label for="limelight_event_date"><strong><?php esc_html_e('Event date', 'limelight'); ?></strong></label>
		<input type="date" id="limelight_event_date" name="limelight_event_date" value="<?php echo esc_attr($date); ?>" class="widefat">
	</p>
	<p>
		<label for="limelight_event_venue"><?php esc_html_e('Venue / city', 'limelight'); ?></label>
		<input type="text" id="limelight_event_venue" name="limelight_event_venue" value="<?php echo esc_attr($venue); ?>" class="widefat" placeholder="The Fillmore, San Francisco">
	</p>
	<p>
		<label for="limelight_event_tickets"><?php esc_html_e('Ticket URL', 'limelight'); ?></label>
		<input type="url" id="limelight_event_tickets" name="limelight_event_tickets" value="<?php echo esc_attr($tickets); ?>" class="widefat" placeholder="https://…">
	</p>
	<?php
}

/**
 * Save meta box values.
 *
 * @param int $post_id Post ID.
 */
function limelight_save_meta($post_id) {
	if (!isset($_POST['limelight_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['limelight_meta_nonce'])), 'limelight_meta_save')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id)) {
		return;
	}

	$fields = array(
		'limelight_link_url'      => '_limelight_link_url',
		'limelight_audio_url'     => '_limelight_audio_url',
		'limelight_event_date'    => '_limelight_event_date',
		'limelight_event_venue'   => '_limelight_event_venue',
		'limelight_event_tickets' => '_limelight_event_tickets',
	);
	$url_fields = array('limelight_link_url', 'limelight_audio_url', 'limelight_event_tickets');

	foreach ($fields as $key => $meta_key) {
		if (!isset($_POST[$key])) {
			continue;
		}
		$value = sanitize_text_field(wp_unslash($_POST[$key]));
		if (in_array($key, $url_fields, true)) {
			$value = esc_url_raw($value);
		}
		if ('' === $value) {
			delete_post_meta($post_id, $meta_key);
		} else {
			update_post_meta($post_id, $meta_key, $value);
		}
	}
}
add_action('save_post', 'limelight_save_meta');

/**
 * Customizer options: hero and social links.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function limelight_customize_register($wp_customize) {
	$wp_customize->add_section(
		'limelight_hero',
		array(
			'title'    => __('LimeLight Hero', 'limelight'),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting('limelight_hero_image', array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'limelight_hero_image',
			array(
				'label'    => __('Hero background image', 'limelight'),
				'section'  => 'limelight_hero',
				'description' => __('Recommended: wide, dark stage or performer shots. A green gradient is used when no image is set.', 'limelight'),
			)
		)
	);

	$wp_customize->add_setting('limelight_hero_title', array('default' => '', 'sanitize_callback' => 'sanitize_text_field'));
	$wp_customize->add_control(
		'limelight_hero_title',
		array(
			'label'       => __('Hero headline override', 'limelight'),
			'description' => __('Leave empty to use the default headline.', 'limelight'),
			'section'     => 'limelight_hero',
		)
	);

	$wp_customize->add_section(
		'limelight_social',
		array(
			'title'    => __('Social Links', 'limelight'),
			'priority' => 31,
		)
	);

	$networks = array(
		'instagram' => __('Instagram URL', 'limelight'),
		'youtube'   => __('YouTube URL', 'limelight'),
		'tiktok'    => __('TikTok URL', 'limelight'),
		'spotify'   => __('Spotify URL', 'limelight'),
		'twitter'   => __('X / Twitter URL', 'limelight'),
	);
	foreach ($networks as $key => $label) {
		$wp_customize->add_setting('limelight_social_' . $key, array('default' => '', 'sanitize_callback' => 'esc_url_raw'));
		$wp_customize->add_control('limelight_social_' . $key, array('label' => $label, 'section' => 'limelight_social'));
	}
}
add_action('customize_register', 'limelight_customize_register');

/**
 * Handle booking / contact form submissions.
 */
function limelight_booking_handler() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url('/');

	// Honeypot: bots fill this in, humans never see it.
	if (!empty($_POST['limelight_website'])) {
		wp_safe_redirect($redirect);
		exit;
	}

	$name    = isset($_POST['limelight_name']) ? sanitize_text_field(wp_unslash($_POST['limelight_name'])) : '';
	$email   = isset($_POST['limelight_email']) ? sanitize_email(wp_unslash($_POST['limelight_email'])) : '';
	$message = isset($_POST['limelight_message']) ? sanitize_textarea_field(wp_unslash($_POST['limelight_message'])) : '';

	if ('' === $name || '' === $email || !is_email($email)) {
		wp_safe_redirect(add_query_arg('booking', 'error', $redirect));
		exit;
	}

	$subject = sprintf(__('LimeLight booking enquiry from %s', 'limelight'), $name);
	$body    = sprintf(__("Name: %s\nEmail: %s\n\nMessage:\n%s", 'limelight'), $name, $email, $message);
	$headers = array('Reply-To: ' . $name . ' <' . $email . '>');

	$sent = wp_mail(get_option('admin_email'), $subject, $body, $headers);

	wp_safe_redirect(add_query_arg('booking', $sent ? 'success' : 'error', $redirect));
	exit;
}
add_action('admin_post_limelight_booking', 'limelight_booking_handler');
add_action('admin_post_nopriv_limelight_booking', 'limelight_booking_handler');
