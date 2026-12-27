<?php
/**
 * LimeLight main template (blog / fallback).
 *
 * @package LimeLight
 */

get_header();
?>

<section class="ll-page-hero">
	<div class="ll-container">
		<h1 class="ll-display"><?php esc_html_e('Journal', 'limelight'); ?></h1>
	</div>
</section>

<section class="ll-section">
	<div class="ll-container">
		<?php if (have_posts()) : ?>
			<div class="ll-grid ll-grid-3">
				<?php
				while (have_posts()) {
					the_post();
					?>
					<article <?php post_class('ll-card'); ?>>
						<a href="<?php the_permalink(); ?>" class="ll-card-media" aria-hidden="true" tabindex="-1">
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('large'); ?>
							<?php else : ?>
								<span class="ll-card-placeholder" aria-hidden="true">✦</span>
							<?php endif; ?>
						</a>
						<div class="ll-card-body">
							<p class="ll-card-meta"><?php echo esc_html(get_the_date()); ?></p>
							<h3 class="ll-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php the_excerpt(); ?>
						</div>
					</article>
					<?php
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
			<p class="ll-muted"><?php esc_html_e('Nothing here yet.', 'limelight'); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
