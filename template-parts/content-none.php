<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @package StarterKit
 */
?>

<section class="no-results not-found">
	<header class="page-header mb-8">
		<h1 class="page-title text-2xl font-bold text-gray-900"><?php esc_html_e( 'Nothing Found', 'starterkit' ); ?></h1>
	</header><!-- .page-header -->

	<div class="page-content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p class="text-gray-700 mb-4">
				<?php
				printf(
					wp_kses(
						/* translators: 1: link to WP admin new post page. */
						__( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'starterkit' ),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php elseif ( is_search() ) : ?>
			<p class="text-gray-700 mb-4"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'starterkit' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p class="text-gray-700 mb-4"><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'starterkit' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div><!-- .page-content -->
</section><!-- .no-results -->

