<?php
/**
 * The template for displaying search results pages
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
						<h1 class="page-title text-3xl font-bold text-gray-900">
							<?php
							/* translators: %s: search query. */
							printf( esc_html__( 'Search Results for: %s', 'starterkit' ), '<span class="text-blue-600">' . get_search_query() . '</span>' );
							?>
						</h1>
					</header><!-- .page-header -->

					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'search' );
					endwhile;

					the_posts_navigation( array(
						'prev_text' => esc_html__( '&larr; Older Results', 'starterkit' ),
						'next_text' => esc_html__( 'Newer Results &rarr;', 'starterkit' ),
					) );

				else :
					?>
					<section class="no-results not-found">
						<header class="page-header mb-8">
							<h1 class="page-title text-2xl font-bold text-gray-900"><?php esc_html_e( 'Nothing Found', 'starterkit' ); ?></h1>
						</header>

						<div class="page-content">
							<p class="text-gray-700 mb-4"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'starterkit' ); ?></p>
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

