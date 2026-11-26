<?php
/**
 * One-off content update: add the Munich Airport, Bosch and Lufthansa Cargo
 * logos to the end of the homepage customer logo carousel
 * (launchpad/logo-carousel in .pat-home-logos). Logos already there are skipped.
 *
 * Dry run:  wp eval-file wp-content/themes/tldrobotics/migrations/add-home-carousel-logos.php
 * Apply:    wp eval-file wp-content/themes/tldrobotics/migrations/add-home-carousel-logos.php apply
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$home  = get_post( (int) get_option( 'page_on_front' ) ) ?: get_page_by_path( 'home' );

if ( ! $home ) {
	WP_CLI::error( 'Home page not found.' );
}

$logos = array(
	'logo-munich-airport.svg'  => 'Munich Airport',
	'logo-bosch.svg'           => 'Bosch',
	'logo-lufthansa-cargo.svg' => 'Lufthansa Cargo',
);

$closing = '<!-- /wp:launchpad/logo-carousel -->';
if ( 1 !== substr_count( $home->post_content, $closing ) ) {
	WP_CLI::error( 'Expected exactly one logo carousel on the home page.' );
}

// Only the carousel counts: the same logo files are used elsewhere on the page.
$start    = strpos( $home->post_content, '<!-- wp:launchpad/logo-carousel' );
$carousel = false === $start ? '' : substr( $home->post_content, $start, strpos( $home->post_content, $closing ) - $start );

$added = array();
$new   = '';
foreach ( $logos as $file => $name ) {
	if ( false !== strpos( $carousel, '/' . $file ) ) {
		continue;
	}
	if ( ! file_exists( get_theme_file_path( 'img/home/' . $file ) ) ) {
		WP_CLI::error( "Missing theme file img/home/{$file}." );
	}
	$added[] = $name;
	$new    .= "\n<!-- wp:image {\"sizeSlug\":\"full\",\"linkDestination\":\"none\"} -->\n"
		. '<figure class="wp-block-image size-full"><img src="' . esc_url( get_theme_file_uri( 'img/home/' . $file ) ) . '" alt="' . esc_attr( $name ) . '"/></figure>' . "\n"
		. "<!-- /wp:image -->\n";
}

if ( ! $added ) {
	WP_CLI::log( "home (#{$home->ID}): all three logos are already in the carousel, nothing to do." );
	return;
}

WP_CLI::log( "home (#{$home->ID}): adding " . implode( ', ', $added ) . '.' );

if ( ! $apply ) {
	WP_CLI::log( 'Dry run only. Add "apply" to write the changes.' );
	return;
}

kses_remove_filters();
$content = str_replace( $closing, $new . $closing, $home->post_content );
$result  = wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ), true );
is_wp_error( $result ) ? WP_CLI::error( $result->get_error_message() ) : WP_CLI::success( "home (#{$home->ID}) updated." );
