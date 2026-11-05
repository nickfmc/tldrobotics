<?php
/**
 * Asset registration and enqueuing.
 */


/**
 * Google Fonts stylesheet URL for the brand fonts.
 */
function launchpad_fonts_url(): string {
	return 'https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&display=swap';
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
		wp_enqueue_style( 'launchpad-fonts', launchpad_fonts_url(), array(), null );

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
	add_editor_style( launchpad_fonts_url() );
}
add_action( 'after_setup_theme', 'launchpad_editor_fonts' );
