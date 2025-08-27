<?php
/**
 * The template for displaying comments
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package customTheme
 */

if (post_password_required()) {
	return;
}
?>

<?php if (have_comments()): ?>
	<h3 class="comment_area_title">Comments (<?php echo get_comments_number(); ?>)</h3>
	<ul class="comment_list_wrap unordered_list_block">
		<?php
		wp_list_comments(array(
			'style' => 'ul',
			'callback' => 'custom_comment',
			'type' => 'comment',
			'short_ping' => true,
			'max_depth' => 3
		));
		?>
	</ul>

	<?php if (get_comment_pages_count() > 1 && get_option('page_comments')): ?>
		<div class="comment_navigation">
			<div class="nav-previous"><?php previous_comments_link(__('&larr; Older Comments', 'customtheme')); ?></div>
			<div class="nav-next"><?php next_comments_link(__('Newer Comments &rarr;', 'customtheme')); ?></div>
		</div>
	<?php endif; ?>

	<?php if (!comments_open()): ?>
		<p class="no-comments"><?php esc_html_e('Comments are closed.', 'customtheme'); ?></p>
	<?php endif; ?>
<?php endif; ?>

<?php if (comments_open()): ?>
	<div class="comment_form section_space_lg pb-0">
		<?php
		comment_form(array(
			'class_form' => 'row',
			'title_reply_before' => '',
			'title_reply_after' => '',
			'cancel_reply_before' => '',
			'cancel_reply_after' => '',
			'label_submit' => 'Post Comment'
		));
		?>
	</div>
<?php endif; ?>
