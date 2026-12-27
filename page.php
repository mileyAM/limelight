<?php
/**
 * LimeLight page template.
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
	<div class="ll-container ll-narrow">
		<?php
		while (have_posts()) {
			the_post();
			if (has_post_thumbnail()) {
				the_post_thumbnail('large');
			}
			the_content();
			comments_template();
		}
		?>
	</div>
</section>

<?php get_footer(); ?>
