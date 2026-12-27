<?php
/**
 * Template Name: Booking / Contact
 * Template Post Type: page
 *
 * Booking and contact page with a working enquiry form.
 * Submissions are emailed to the site admin address
 * (Settings → General → Administration Email Address).
 *
 * @package LimeLight
 */

get_header();

$booking_status = isset($_GET['booking']) ? sanitize_text_field(wp_unslash($_GET['booking'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Status display only.
?>

<section class="ll-page-hero">
	<div class="ll-container">
		<h1 class="ll-display"><?php the_title(); ?></h1>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container ll-contact">
		<div class="ll-contact-info">
			<?php while (have_posts()) : the_post(); ?>
				<div class="ll-entry-content"><?php the_content(); ?></div>
			<?php endwhile; ?>

			<h2 class="ll-display ll-display-small"><?php esc_html_e('Elsewhere', 'limelight'); ?></h2>
			<div class="ll-footer-social">
				<?php echo limelight_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
			</div>
		</div>

		<div class="ll-contact-form">
			<h2 class="ll-display ll-display-small"><?php esc_html_e('Booking Enquiry', 'limelight'); ?></h2>

			<?php if ('success' === $booking_status) : ?>
				<p class="ll-notice ll-notice-success"><?php esc_html_e('Thanks — your message is on its way. I’ll be in touch soon.', 'limelight'); ?></p>
			<?php elseif ('error' === $booking_status) : ?>
				<p class="ll-notice ll-notice-error"><?php esc_html_e('Something went wrong. Please check your details and try again, or email directly.', 'limelight'); ?></p>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="ll-form">
				<input type="hidden" name="action" value="limelight_booking">

				<p class="ll-field">
					<label for="limelight_name"><?php esc_html_e('Name', 'limelight'); ?> *</label>
					<input type="text" id="limelight_name" name="limelight_name" required>
				</p>
				<p class="ll-field">
					<label for="limelight_email"><?php esc_html_e('Email', 'limelight'); ?> *</label>
					<input type="email" id="limelight_email" name="limelight_email" required>
				</p>
				<p class="ll-field">
					<label for="limelight_message"><?php esc_html_e('Tell me about the gig / project', 'limelight'); ?></label>
					<textarea id="limelight_message" name="limelight_message" rows="6"></textarea>
				</p>

				<p class="ll-field ll-honeypot" aria-hidden="true">
					<label for="limelight_website"><?php esc_html_e('Website', 'limelight'); ?></label>
					<input type="text" id="limelight_website" name="limelight_website" tabindex="-1" autocomplete="off">
				</p>

				<button type="submit" class="ll-btn"><?php esc_html_e('Send Enquiry', 'limelight'); ?></button>
			</form>
		</div>
	</div>
</section>

<?php get_footer(); ?>
