<?php
/**
 * The main template file
 *
 * @package StarterKit
 */

get_header();
?>

	<main id="primary" class="site-main container mx-auto px-4 py-8">
		<div class="flex flex-col md:flex-row gap-8">
			<div class="content-area flex-1">
				<?php
				if ( have_posts() ) :
					if ( is_home() && ! is_front_page() ) :
						?>
						<header class="page-header mb-8">
							<h1 class="page-title text-3xl font-bold text-gray-900"><?php single_post_title(); ?></h1>
						</header>
						<?php
					endif;

					/* Start the Loop */
					while ( have_posts() ) :
						the_post();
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
								if ( is_singular() ) :
									the_title( '<h1 class="entry-title text-3xl font-bold text-gray-900 mb-2">', '</h1>' );
								else :
									the_title( '<h2 class="entry-title text-2xl font-bold text-gray-900 mb-2"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="text-gray-900 hover:text-blue-600 no-underline">', '</a></h2>' );
								endif;
								?>

								<div class="entry-meta text-sm text-gray-600">
									<span class="posted-on">
										<?php echo get_the_date(); ?>
									</span>
									<span class="byline ml-4">
										<?php esc_html_e( 'by', 'starterkit' ); ?> 
										<span class="author vcard">
											<a class="url fn n" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
												<?php echo get_the_author(); ?>
											</a>
										</span>
									</span>
								</div>
							</header><!-- .entry-header -->

							<div class="entry-content text-gray-700 leading-relaxed">
								<?php
								if ( is_singular() ) {
									the_content();
									wp_link_pages( array(
										'before' => '<div class="page-links mt-6">' . esc_html__( 'Pages:', 'starterkit' ),
										'after'  => '</div>',
									) );
								} else {
									the_excerpt();
									?>
									<a href="<?php the_permalink(); ?>" class="read-more inline-block mt-4 text-blue-600 hover:text-blue-800 font-medium">
										<?php esc_html_e( 'Read More', 'starterkit' ); ?> &rarr;
									</a>
									<?php
								}
								?>
							</div><!-- .entry-content -->

							<?php if ( is_singular() ) : ?>
								<footer class="entry-footer mt-6 pt-6 border-t border-gray-200">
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
							<?php endif; ?>
						</article><!-- #post-<?php the_ID(); ?> -->
						<?php
					endwhile;

					the_posts_navigation( array(
						'prev_text' => esc_html__( '&larr; Older Posts', 'starterkit' ),
						'next_text' => esc_html__( 'Newer Posts &rarr;', 'starterkit' ),
					) );

				else :
					?>
					<section class="no-results not-found">
						<header class="page-header">
							<h1 class="page-title text-2xl font-bold text-gray-900"><?php esc_html_e( 'Nothing Found', 'starterkit' ); ?></h1>
						</header>

						<div class="page-content">
							<p class="text-gray-700"><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'starterkit' ); ?></p>
							<?php get_search_form(); ?>
						</div>
					</section>
					<?php
				endif;
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</main><!-- #main -->

<?php
get_footer();

