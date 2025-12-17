<?php
/**
 * Template part for displaying posts
 *
 * @package StarterKit
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8 pb-8 border-b border-gray-200' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail mb-4">
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto rounded-lg' ) ); ?>
			</a>
		</div>
	<?php endif; ?>

	<header class="entry-header mb-4">
		<?php
		the_title( '<h2 class="entry-title text-2xl font-bold text-gray-900 mb-2"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-gray-900 hover:text-blue-600 no-underline">', '</a></h2>' );
		?>

		<div class="entry-meta text-sm text-gray-600">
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

	<div class="entry-content text-gray-700 leading-relaxed">
		<?php
		the_excerpt();
		?>
		<a href="<?php the_permalink(); ?>" class="read-more inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium">
			<?php esc_html_e( 'Read More', 'starterkit' ); ?> &rarr;
		</a>
	</div><!-- .entry-content -->
</article><!-- #post-<?php the_ID(); ?> -->

