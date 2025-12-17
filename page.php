<?php
/**
 * The template for displaying all pages
 *
 * @package StarterKit
 */

get_header();
?>

	<main id="primary" class="site-main container mx-auto px-4 py-8">
		<div class="flex flex-col md:flex-row gap-8">
			<div class="content-area flex-1">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumbnail mb-6">
								<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto rounded-lg' ) ); ?>
							</div>
						<?php endif; ?>

						<header class="entry-header mb-6">
							<?php the_title( '<h1 class="entry-title text-4xl font-bold text-gray-900">', '</h1>' ); ?>
						</header><!-- .entry-header -->

						<div class="entry-content text-gray-700 leading-relaxed">
							<?php
							the_content();
							wp_link_pages( array(
								'before' => '<div class="page-links mt-6">' . esc_html__( 'Pages:', 'starterkit' ),
								'after'  => '</div>',
							) );
							?>
						</div><!-- .entry-content -->

						<?php if ( get_edit_post_link() ) : ?>
							<footer class="entry-footer mt-6">
								<?php
								edit_post_link(
									sprintf(
										wp_kses(
											/* translators: %s: Name of current post. Only visible to screen readers */
											__( 'Edit <span class="screen-reader-text">%s</span>', 'starterkit' ),
											array(
												'span' => array(
													'class' => array(),
												),
											)
										),
										get_the_title()
									),
									'<span class="edit-link text-sm text-gray-600">',
									'</span>'
								);
								?>
							</footer><!-- .entry-footer -->
						<?php endif; ?>
					</article><!-- #post-<?php the_ID(); ?> -->

					<?php
					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;
				endwhile; // End of the loop.
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</main><!-- #main -->

<?php
get_footer();

