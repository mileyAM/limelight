<?php
/**
 * LimeLight search results template.
 *
 * @package LimeLight
 */

get_header();

global $wp_query;
?>

<section class="ll-page-hero">
	<div class="ll-container">
		<h1 class="ll-display"><?php esc_html_e('Search', 'limelight'); ?></h1>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container ll-narrow">
		<?php get_search_form(); ?>

		<?php if (have_posts()) : ?>
			<p><?php printf(esc_html(_n('%s result found', '%s results found', (int) $wp_query->found_posts, 'limelight')), esc_html(number_format_i18n($wp_query->found_posts))); ?></p>
			<?php
			while (have_posts()) {
				the_post();
				?>
				<article <?php post_class('ll-search-result'); ?>>
					<h3 class="ll-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<?php the_excerpt(); ?>
				</article>
				<?php
			}
			the_posts_pagination();
		else :
			?>
			<p class="ll-muted"><?php esc_html_e('No results. Try another search.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
