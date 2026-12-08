<?php
/**
 * One-off content migration: on the Autonomous Driving System page, move the
 * "How it works" section so it sits directly under the benefits section.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/move-tech-how-below-benefits.php
 *
 * Apply (the page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/move-tech-how-below-benefits.php apply
 *
 * Safe to re-run: a page where How it works already follows the benefits is skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

/**
 * Start and end offsets of the GenerateBlocks element with this uniqueId
 * (opening comment to the end of its closing comment), or null.
 */
$find_block = function ( $content, $unique_id ) {
	$start = strpos( $content, '<!-- wp:generateblocks/element {"uniqueId":"' . $unique_id . '"' );
	if ( false === $start ) {
		return null;
	}
	$depth  = 0;
	$offset = $start;
	while ( preg_match( '#<!-- (/?)wp:generateblocks/element\b[^>]*?(/?)-->#', $content, $m, PREG_OFFSET_CAPTURE, $offset ) ) {
		$offset = $m[0][1] + strlen( $m[0][0] );
		if ( '/' === $m[2][0] ) {
			continue; // self-closing
		}
		$depth += '/' === $m[1][0] ? -1 : 1;
		if ( 0 === $depth ) {
			return array( $start, $offset );
		}
	}
	return null;
};

global $wpdb;
$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status <> 'trash' AND post_content LIKE '%\"uniqueId\":\"b0400100\"%' AND post_content LIKE '%\"uniqueId\":\"b0200100\"%'" );

if ( ! $ids ) {
	WP_CLI::log( 'No page with both sections found.' );
}

foreach ( $ids as $id ) {
	$post    = get_post( (int) $id );
	$content = $post->post_content;
	$how     = $find_block( $content, 'b0400100' );
	$benefit = $find_block( $content, 'b0200100' );

	if ( ! $how || ! $benefit ) {
		WP_CLI::warning( "page {$post->ID} ({$post->post_name}): sections are not in the expected shape; move it by hand." );
		continue;
	}
	if ( '' === trim( substr( $content, $benefit[1], max( 0, $how[0] - $benefit[1] ) ) ) && $how[0] >= $benefit[1] ) {
		WP_CLI::log( "page {$post->ID} ({$post->post_name}): How it works already follows the benefits, skipped." );
		continue;
	}
	WP_CLI::log( "page {$post->ID} ({$post->post_name}): How it works moves to just below the benefits." );

	if ( $apply ) {
		$block   = substr( $content, $how[0], $how[1] - $how[0] );
		$content = rtrim( substr( $content, 0, $how[0] ) ) . "\n\n" . ltrim( substr( $content, $how[1] ) );
		$benefit = $find_block( $content, 'b0200100' );
		$content = substr( $content, 0, $benefit[1] ) . "\n\n" . $block . substr( $content, $benefit[1] );

		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$post->post_name}: updated." );
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
