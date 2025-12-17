<?php
/**
 * The footer for our theme
 *
 * @package StarterKit
 */
?>

	</div><!-- #content -->

	<footer id="colophon" class="site-footer bg-gray-900 text-white mt-auto">
		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
			<div class="footer-widgets container mx-auto px-4 py-12">
				<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-1' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-2' ); ?>
						</div>
					<?php endif; ?>

					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<div class="footer-widget-area">
							<?php dynamic_sidebar( 'footer-3' ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="site-info border-t border-gray-800">
			<div class="container mx-auto px-4 py-6">
				<div class="flex flex-col md:flex-row justify-between items-center">
					<div class="mb-4 md:mb-0">
						<p class="text-sm text-gray-400">
							&copy; <?php echo date( 'Y' ); ?> 
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white hover:text-gray-300">
								<?php bloginfo( 'name' ); ?>
							</a>
						</p>
					</div>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'menu_id'        => 'footer-menu',
							'menu_class'     => 'flex space-x-6',
							'container'      => false,
							'link_before'    => '<span class="text-sm text-gray-400 hover:text-white">',
							'link_after'     => '</span>',
						) );
					}
					?>
				</div>
			</div>
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>

