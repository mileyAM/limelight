<?php
/**
 * LimeLight header.
 *
 * @package LimeLight
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ll-skip-link screen-reader-text" href="#ll-main"><?php esc_html_e('Skip to content', 'limelight'); ?></a>

<header class="ll-site-header" id="ll-top">
	<div class="ll-header-inner">
		<div class="ll-site-branding">
			<?php if (has_custom_logo()) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="ll-site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
			<?php endif; ?>
		</div>

		<button class="ll-nav-toggle" type="button" aria-expanded="false" aria-controls="ll-primary-nav">
			<span class="ll-nav-toggle-bar"></span>
			<span class="ll-nav-toggle-bar"></span>
			<span class="ll-nav-toggle-bar"></span>
			<span class="screen-reader-text"><?php esc_html_e('Toggle navigation', 'limelight'); ?></span>
		</button>

		<nav class="ll-main-nav" id="ll-primary-nav" aria-label="<?php esc_attr_e('Primary', 'limelight'); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'll-nav-menu',
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="ll-main" class="ll-main">
