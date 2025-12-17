<?php
/**
 * The header for our theme
 *
 * @package StarterKit
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site min-h-screen flex flex-col">
	<a class="skip-link screen-reader-text sr-only" href="#primary"><?php esc_html_e( 'Skip to content', 'starterkit' ); ?></a>

	<header id="masthead" class="site-header bg-white shadow-md">
		<div class="container mx-auto px-4 py-4">
			<div class="flex items-center justify-between">
				<div class="site-branding">
					<?php
					if ( has_custom_logo() ) {
						the_custom_logo();
					} else {
						?>
						<h1 class="site-title text-2xl font-bold">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="text-gray-900 hover:text-gray-700 no-underline">
								<?php bloginfo( 'name' ); ?>
							</a>
						</h1>
						<?php
						$description = get_bloginfo( 'description', 'display' );
						if ( $description || is_customize_preview() ) {
							?>
							<p class="site-description text-sm text-gray-600 mt-1"><?php echo $description; ?></p>
							<?php
						}
					}
					?>
				</div><!-- .site-branding -->

				<nav id="site-navigation" class="main-navigation relative">
					<button class="menu-toggle md:hidden p-2 text-gray-700 hover:text-gray-900 focus:outline-none" aria-controls="primary-menu" aria-expanded="false">
						<span class="sr-only"><?php esc_html_e( 'Primary Menu', 'starterkit' ); ?></span>
						<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
						</svg>
					</button>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'hidden md:flex md:items-center md:space-x-6',
						'container'      => false,
						'fallback_cb'    => 'starterkit_fallback_menu',
						'depth'          => 2,
						'walker'         => new StarterKit_Walker_Nav_Menu(),
					) );
					?>
				</nav><!-- #site-navigation -->
			</div>
		</div>
	</header><!-- #masthead -->

	<div id="content" class="site-content flex-grow">

