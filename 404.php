<?php
/**
 * LimeLight 404 template.
 *
 * @package LimeLight
 */

get_header();
?>

<section class="ll-hero ll-hero-404">
	<div class="ll-hero-inner">
		<h1 class="ll-hero-title">404</h1>
		<p class="ll-hero-kicker"><?php esc_html_e('This page dropped off the setlist.', 'limelight'); ?></p>
		<div class="ll-hero-actions">
			<a class="ll-btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back To The Start', 'limelight'); ?></a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
