<?php
/**
 * LimeLight footer.
 *
 * @package LimeLight
 */
?>
</main>

<footer class="ll-site-footer">
	<div class="ll-footer-cta">
		<h2 class="ll-display"><?php esc_html_e('READY WHEN YOU ARE.', 'limelight'); ?></h2>
		<p><?php esc_html_e('Bookings, press, collabs or just to say hi.', 'limelight'); ?></p>
		<?php $contact_page = get_page_by_path('contact'); ?>
		<a class="ll-btn" href="<?php echo esc_url($contact_page ? get_permalink($contact_page) : home_url('/')); ?>"><?php esc_html_e('Get In Touch', 'limelight'); ?></a>
	</div>

	<div class="ll-footer-main">
		<nav class="ll-footer-nav" aria-label="<?php esc_attr_e('Footer', 'limelight'); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'll-footer-menu',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="ll-footer-social">
			<?php echo limelight_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in helper. ?>
		</div>

		<p class="ll-footer-copy">
			&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>.
			<?php esc_html_e('Powered by WordPress.', 'limelight'); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
