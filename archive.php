<?php
/**
 * The template for displaying archive pages
 *
 * @package StarterKit
 */

get_header();
?>

	<main id="primary" class="site-main container mx-auto px-4 py-8">
		<div class="flex flex-col md:flex-row gap-8">
			<div class="content-area flex-1">
				<?php if ( have_posts() ) : ?>
					<header class="page-header mb-8">
						<?php
						the_archive_title( '<h1 class="page-title text-3xl font-bold text-gray-900">', '</h1>' );
						the_archive_description( '<div class="archive-description text-gray-600 mt-2">', '</div>' );
						?>
					</header><!-- .page-header -->

					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;

					the_posts_navigation( array(
						'prev_text' => esc_html__( '&larr; Older Posts', 'starterkit' ),
						'next_text' => esc_html__( 'Newer Posts &rarr;', 'starterkit' ),
					) );

				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</main><!-- #main -->

<?php
get_footer();

