<?php
/**
 * Asset registration and enqueuing.
 */

defined( 'ABSPATH' ) || exit;


/**
 * Theme-relative path of the self-hosted brand fonts stylesheet.
 * The font files sit next to it in fonts/ and are referenced relatively.
 */
function launchpad_fonts_path(): string {
	return 'fonts/fonts.css';
}


/**
 * Register and enqueue front-end scripts and styles.
 */
function launchpad_scripts_and_styles() {
	if ( ! is_admin() ) {
		// Comment reply script for threaded comments.
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}

		// Brand fonts (Google Sans body, Space Grotesk headings).
		$fonts_ver = filemtime( get_theme_file_path( launchpad_fonts_path() ) );
		wp_enqueue_style( 'launchpad-fonts', get_theme_file_uri( launchpad_fonts_path() ), array(), $fonts_ver );

		// Main stylesheet (compiled from src/site.scss via wp-scripts).
		$css_ver = filemtime( get_stylesheet_directory() . '/build/site.css' );
		wp_register_style( 'launchpad-styles', get_stylesheet_directory_uri() . '/build/site.css', array(), $css_ver, 'all' );

		// Main JS bundle (compiled from src/site.js via wp-scripts).
		$js_ver = filemtime( get_stylesheet_directory() . '/build/site.js' );
		wp_register_script( 'launchpad-scripts', get_stylesheet_directory_uri() . '/build/site.js', array(), $js_ver, true );

		wp_enqueue_style( 'launchpad-styles' );
		wp_enqueue_script( 'launchpad-scripts' );
	}
}
add_action( 'wp_enqueue_scripts', 'launchpad_scripts_and_styles', 999 );


/**
 * Load the brand fonts in the block editor too.
 */
function launchpad_editor_fonts() {
	add_editor_style( launchpad_fonts_path() );
}
add_action( 'after_setup_theme', 'launchpad_editor_fonts' );
