<?php
/**
 * Template part for displaying single posts
 *
 * @package StarterKit
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail mb-6">
			<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto rounded-lg' ) ); ?>
		</div>
	<?php endif; ?>

	<header class="entry-header mb-6">
		<?php the_title( '<h1 class="entry-title text-4xl font-bold text-gray-900 mb-4">', '</h1>' ); ?>

		<div class="entry-meta text-sm text-gray-600 mb-4">
			<span class="posted-on">
				<?php echo get_the_date(); ?>
			</span>
			<span class="byline ml-4">
				<?php esc_html_e( 'by', 'starterkit' ); ?> 
				<span class="author vcard">
					<a class="url fn n text-blue-600 hover:text-blue-800" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
						<?php echo get_the_author(); ?>
					</a>
				</span>
			</span>
		</div>
	</header><!-- .entry-header -->

	<div class="entry-content text-gray-700 leading-relaxed prose max-w-none">
		<?php
		the_content();
		wp_link_pages( array(
			'before' => '<div class="page-links mt-6">' . esc_html__( 'Pages:', 'starterkit' ),
			'after'  => '</div>',
		) );
		?>
	</div><!-- .entry-content -->

	<footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
		<div class="flex flex-wrap gap-4 text-sm text-gray-600">
			<?php
			$categories_list = get_the_category_list( esc_html__( ', ', 'starterkit' ) );
			if ( $categories_list ) {
				printf( '<span class="cat-links"><span class="font-semibold">' . esc_html__( 'Categories:', 'starterkit' ) . '</span> %s</span>', $categories_list );
			}

			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'starterkit' ) );
			if ( $tags_list ) {
				printf( '<span class="tags-links"><span class="font-semibold">' . esc_html__( 'Tags:', 'starterkit' ) . '</span> %s</span>', $tags_list );
			}
			?>
		</div>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->

