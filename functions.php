<?php
/**
 * StarterKit Theme Functions
 *
 * @package StarterKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Theme Setup
 */
function starterkit_setup() {
	// Add theme support for various features
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'custom-background', apply_filters( 'starterkit_custom_background_args', array(
		'default-color' => 'ffffff',
		'default-image' => '',
	) ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor-style.css' );

	// Register navigation menus
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'starterkit' ),
		'footer'  => esc_html__( 'Footer Menu', 'starterkit' ),
	) );
}
add_action( 'after_setup_theme', 'starterkit_setup' );

/**
 * Set the content width in pixels
 */
function starterkit_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'starterkit_content_width', 1200 );
}
add_action( 'after_setup_theme', 'starterkit_content_width', 0 );

/**
 * Register widget areas
 */
function starterkit_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'starterkit' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'starterkit' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s mb-6">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title text-xl font-bold mb-4">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area 1', 'starterkit' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'Add widgets here.', 'starterkit' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area 2', 'starterkit' ),
		'id'            => 'footer-2',
		'description'   => esc_html__( 'Add widgets here.', 'starterkit' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area 3', 'starterkit' ),
		'id'            => 'footer-3',
		'description'   => esc_html__( 'Add widgets here.', 'starterkit' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title text-lg font-semibold mb-4">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'starterkit_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function starterkit_scripts() {
	// Enqueue Tailwind CSS
	wp_enqueue_style( 'starterkit-style', get_stylesheet_uri(), array(), '1.0.0' );
	wp_enqueue_style( 'starterkit-tailwind', get_template_directory_uri() . '/assets/css/tailwind.css', array(), '1.0.0' );

	// Enqueue JavaScript
	wp_enqueue_script( 'starterkit-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true );

	// Enqueue comment reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'starterkit_scripts' );

/**
 * Fallback menu - shows pages if no menu is assigned
 */
function starterkit_fallback_menu() {
	$pages = wp_list_pages( array(
		'title_li' => '',
		'echo'     => false,
		'depth'    => 1,
	) );
	
	if ( $pages ) {
		// Add classes to menu items
		$pages = str_replace( '<li', '<li class="menu-item"', $pages );
		$pages = str_replace( '<a', '<a class="text-gray-700 hover:text-gray-900 font-medium transition-colors duration-200 px-3 py-2 rounded-md hover:bg-gray-100"', $pages );
		echo '<ul id="primary-menu" class="hidden md:flex md:items-center md:space-x-6">' . $pages . '</ul>';
	} else {
		// If no pages, show at least home link
		echo '<ul id="primary-menu" class="hidden md:flex md:items-center md:space-x-6">
			<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '" class="text-gray-700 hover:text-gray-900 font-medium transition-colors duration-200 px-3 py-2 rounded-md hover:bg-gray-100">Beranda</a></li>
		</ul>';
	}
}

/**
 * Custom Walker for Navigation Menu
 */
class StarterKit_Walker_Nav_Menu extends Walker_Nav_Menu {
	
	/**
	 * Start the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names .'>';

		$attributes = ! empty( $item->attr_title ) ? ' title="'  . esc_attr( $item->attr_title ) .'"' : '';
		$attributes .= ! empty( $item->target )     ? ' target="' . esc_attr( $item->target     ) .'"' : '';
		$attributes .= ! empty( $item->xfn )        ? ' rel="'    . esc_attr( $item->xfn        ) .'"' : '';
		$attributes .= ! empty( $item->url )        ? ' href="'   . esc_attr( $item->url        ) .'"' : '';

		$item_output = isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attributes . ' class="text-gray-700 hover:text-gray-900 font-medium transition-colors duration-200 px-3 py-2 rounded-md hover:bg-gray-100">';
		$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . apply_filters( 'the_title', $item->title, $item->ID ) . ( isset( $args->link_after ) ? $args->link_after : '' );
		$item_output .= '</a>';
		$item_output .= isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}

/**
 * Custom template tags
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates
 */
require get_template_directory() . '/inc/extras.php';

