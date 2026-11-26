<?php
/**
 * One-off content update: remove the product cut-out images from the hover
 * face of the homepage product cards (image-card blocks in .pat-home-products).
 * The cards are otherwise unchanged.
 *
 * Dry run:  wp eval-file wp-content/themes/tldrobotics/migrations/remove-home-product-cutouts.php
 * Apply:    wp eval-file wp-content/themes/tldrobotics/migrations/remove-home-product-cutouts.php apply
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$home  = get_post( (int) get_option( 'page_on_front' ) ) ?: get_page_by_path( 'home' );

if ( ! $home ) {
	WP_CLI::error( 'Home page not found.' );
}

$count   = 0;
$content = preg_replace_callback(
	'/<!-- wp:launchpad\/image-card (\{.*?\}) -->/s',
	function ( $match ) use ( &$count ) {
		$attrs = json_decode( $match[1], true );

		// Only the product cards: their cut-outs are the "product-*-cutout" images.
		if ( ! is_array( $attrs ) || false === strpos( $attrs['revealImageUrl'] ?? '', 'product-' ) ) {
			return $match[0];
		}
		unset( $attrs['revealImageId'], $attrs['revealImageUrl'], $attrs['revealImageAlt'] );
		$count++;

		return '<!-- wp:launchpad/image-card ' . serialize_block_attributes( $attrs ) . ' -->';
	},
	$home->post_content
);

if ( 0 === $count ) {
	WP_CLI::log( "home (#{$home->ID}): no product cut-outs found, nothing to do." );
	return;
}

WP_CLI::log( "home (#{$home->ID}): {$count} product cut-out(s) to remove." );

if ( ! $apply ) {
	WP_CLI::log( 'Dry run only. Add "apply" to write the changes.' );
	return;
}

kses_remove_filters();
$result = wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ), true );
is_wp_error( $result ) ? WP_CLI::error( $result->get_error_message() ) : WP_CLI::success( "home (#{$home->ID}) updated." );
