<?php
/**
 * The template for displaying comments
 *
 * @package StarterKit
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area mt-12">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title text-2xl font-bold text-gray-900 mb-6">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				printf(
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'starterkit' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $comment_count, 'comments title', 'starterkit' ) ),
					number_format_i18n( $comment_count ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list space-y-6">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'callback'   => 'starterkit_comment',
			) );
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();
		// If comments are closed and there are comments, let's leave a little note, shall we?
		if ( ! comments_open() ) :
			?>
			<p class="no-comments text-gray-600 mt-6"><?php esc_html_e( 'Comments are closed.', 'starterkit' ); ?></p>
			<?php
		endif;
	endif; // Check for have_comments().

	comment_form();
	?>
</div><!-- #comments -->

<?php
/**
 * Custom comment callback
 */
function starterkit_comment( $comment, $args, $depth ) {
	if ( 'div' === $args['style'] ) {
		$tag       = 'div';
		$add_below = 'comment';
	} else {
		$tag       = 'li';
		$add_below = 'div-comment';
	}
	?>
	<<?php echo $tag; ?> <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?> id="comment-<?php comment_ID(); ?>">
	<?php if ( 'div' !== $args['style'] ) : ?>
		<div id="div-comment-<?php comment_ID(); ?>" class="comment-body border-b border-gray-200 pb-6 mb-6">
	<?php endif; ?>
	<div class="comment-author vcard flex items-start gap-4">
		<?php if ( $args['avatar_size'] != 0 ) echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'class' => 'rounded-full' ) ); ?>
		<div class="flex-1">
			<div class="comment-meta commentmetadata text-sm text-gray-600 mb-2">
				<?php
				printf( __( '<cite class="fn font-semibold text-gray-900">%s</cite> <span class="says">says:</span>', 'starterkit' ), get_comment_author_link() );
				?>
				<a href="<?php echo htmlspecialchars( get_comment_link( $comment->comment_ID ) ); ?>" class="text-gray-500 hover:text-gray-700">
					<?php
					printf( __( '%1$s at %2$s', 'starterkit' ), get_comment_date(), get_comment_time() );
					?>
				</a>
				<?php edit_comment_link( __( '(Edit)', 'starterkit' ), '  ', '' ); ?>
			</div>

			<?php if ( $comment->comment_approved == '0' ) : ?>
				<em class="comment-awaiting-moderation text-yellow-600"><?php _e( 'Your comment is awaiting moderation.', 'starterkit' ); ?></em>
				<br />
			<?php endif; ?>

			<div class="comment-content text-gray-700 mt-2">
				<?php comment_text(); ?>
			</div>

			<div class="reply mt-4">
				<?php
				comment_reply_link( array_merge( $args, array(
					'add_below' => $add_below,
					'depth'     => $depth,
					'max_depth' => $args['max_depth'],
					'class'     => 'text-blue-600 hover:text-blue-800 text-sm font-medium'
				) ) );
				?>
			</div>
		</div>
	</div>
	<?php if ( 'div' !== $args['style'] ) : ?>
		</div>
	<?php endif; ?>
	<?php
}

