<?php
/**
 * Template part for displaying search results
 *
 * @package StarterKit
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8 pb-8 border-b border-gray-200' ); ?>>
	<header class="entry-header mb-4">
		<?php
		the_title( sprintf( '<h2 class="entry-title text-2xl font-bold text-gray-900 mb-2"><a href="%s" rel="bookmark" class="text-gray-900 hover:text-blue-600 no-underline">', esc_url( get_permalink() ) ), '</a></h2>' );
		?>

		<div class="entry-meta text-sm text-gray-600">
			<span class="posted-on">
				<?php echo get_the_date(); ?>
			</span>
			<?php if ( 'post' === get_post_type() ) : ?>
				<span class="byline ml-4">
					<?php esc_html_e( 'by', 'starterkit' ); ?> 
					<span class="author vcard">
						<a class="url fn n text-blue-600 hover:text-blue-800" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
							<?php echo get_the_author(); ?>
						</a>
					</span>
				</span>
			<?php endif; ?>
		</div>
	</header><!-- .entry-header -->

	<div class="entry-summary text-gray-700 leading-relaxed">
		<?php the_excerpt(); ?>
	</div><!-- .entry-summary -->
</article><!-- #post-<?php the_ID(); ?> -->

