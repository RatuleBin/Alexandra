<?php
/**
 * Comments for bundled and editor-created posts.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( post_password_required() ) {
	return;
}
if ( ! have_comments() && ! comments_open() ) {
	return;
}
?>
<div class="ara-comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php echo esc_html( get_comments_number_text( __( 'No comments', 'alexandra' ), __( '1 Comment', 'alexandra' ), __( '% Comments', 'alexandra' ) ) ); ?></h2>
		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<nav class="ara-comment-navigation" aria-label="<?php esc_attr_e( 'Comment navigation', 'alexandra' ); ?>">
				<?php previous_comments_link( __( 'Older comments', 'alexandra' ) ); ?>
				<?php next_comments_link( __( 'Newer comments', 'alexandra' ) ); ?>
			</nav>
		<?php endif; ?>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'type' => 'comment', 'avatar_size' => 44, 'short_ping' => true ) ); ?>
		</ol>
		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<nav class="ara-comment-navigation" aria-label="<?php esc_attr_e( 'Comment navigation', 'alexandra' ); ?>">
				<?php previous_comments_link( __( 'Older comments', 'alexandra' ) ); ?>
				<?php next_comments_link( __( 'Newer comments', 'alexandra' ) ); ?>
			</nav>
		<?php endif; ?>
	<?php endif; ?>
	<?php if ( comments_open() ) : ?>
		<?php comment_form( array( 'title_reply' => __( 'Leave a Reply', 'alexandra' ), 'class_form' => 'ara-comment-form', 'class_submit' => 'ara-comment-submit', 'label_submit' => __( 'Post Comment', 'alexandra' ) ) ); ?>
	<?php elseif ( have_comments() ) : ?>
		<p class="ara-comments-closed"><?php esc_html_e( 'Comments are closed.', 'alexandra' ); ?></p>
	<?php endif; ?>
</div>
