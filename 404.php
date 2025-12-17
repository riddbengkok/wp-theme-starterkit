<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package StarterKit
 */

get_header();
?>

	<main id="primary" class="site-main container mx-auto px-4 py-8">
		<section class="error-404 not-found text-center py-16">
			<header class="page-header mb-8">
				<h1 class="page-title text-6xl font-bold text-gray-900 mb-4">404</h1>
				<p class="text-2xl text-gray-600 mb-8"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'starterkit' ); ?></p>
			</header><!-- .page-header -->

			<div class="page-content max-w-2xl mx-auto">
				<p class="text-gray-700 mb-8"><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'starterkit' ); ?></p>

				<?php get_search_form(); ?>

				<div class="mt-12">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
						<?php esc_html_e( 'Go to Homepage', 'starterkit' ); ?>
					</a>
				</div>
			</div><!-- .page-content -->
		</section><!-- .error-404 -->
	</main><!-- #main -->

<?php
get_footer();

