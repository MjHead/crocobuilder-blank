<?php
/**
 * CrocoBuilder Blank theme functions.
 *
 * @package crocobuilder_blank
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme defaults and register WordPress features.
 */
function crocobuilder_blank_setup() {
	load_theme_textdomain( 'crocobuilder-blank', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'search-form',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'crocobuilder-blank' ),
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// The theme already wraps page content in a main element and has no sidebar.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'after_setup_theme', 'crocobuilder_blank_setup' );

/**
 * Set a conservative default content width for embeds and media.
 */
function crocobuilder_blank_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'crocobuilder_blank_content_width', 960 );
}
add_action( 'after_setup_theme', 'crocobuilder_blank_content_width', 0 );

/**
 * Enqueue the main stylesheet.
 */
function crocobuilder_blank_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'crocobuilder-blank-style',
		get_stylesheet_uri(),
		array(),
		$theme->get( 'Version' )
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'crocobuilder_blank_enqueue_assets' );
