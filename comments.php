<?php
/**
 * LimeLight comments template.
 *
 * @package LimeLight
 */

if (post_password_required()) {
	return;
}
?>

<div id="comments" class="ll-comments">
	<?php if (have_comments()) : ?>
		<h2 class="ll-display ll-display-small"><?php esc_html_e('Comments', 'limelight'); ?></h2>
		<ol class="ll-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
		<p class="ll-muted"><?php esc_html_e('Comments are closed.', 'limelight'); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
