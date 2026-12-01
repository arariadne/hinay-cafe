<?php
/**
 * Theme supports, menus and assets.
 *
 * @package hinay-cafe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HINAY_FONTS = 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700&family=Shrikhand&display=swap';

function hinay_theme_setup() {
	load_theme_textdomain( 'hinay-cafe', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array( 'height' => 104, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( HINAY_FONTS, 'assets/css/editor.css' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'hinay-cafe' ),
			'footer'  => __( 'Footer menu', 'hinay-cafe' ),
		)
	);
}
add_action( 'after_setup_theme', 'hinay_theme_setup' );

/** Let menu items from the plugin carry a photo. */
function hinay_menu_photos() {
	if ( post_type_exists( 'hinay_menu' ) ) {
		add_post_type_support( 'hinay_menu', 'thumbnail' );
	}
}
add_action( 'init', 'hinay_menu_photos', 20 );

function hinay_theme_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'hinay-fonts', HINAY_FONTS, array(), null );
	wp_enqueue_style( 'hinay-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script( 'hinay-main', get_template_directory_uri() . '/assets/js/main.js', array(), $version, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hinay_theme_assets' );

/** Connect early to the font host. */
function hinay_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'hinay_resource_hints', 10, 2 );
