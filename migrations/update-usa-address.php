<?php
/**
 * One-off content migration: new USA office address on the Contact page
 * (pattern: patterns/page-contact.php). France and Germany are untouched.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/update-usa-address.php
 *
 * Apply (each post gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/update-usa-address.php apply
 *
 * Safe to re-run: content that is already updated no longer matches.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$old   = '812 Bloomfield Avenue<br>Windsor, CT 06095, USA';
$new   = '1350 East Touhy Avenue, Suite 200,<br>Des Plaines, Illinois 60018,<br>USA';

global $wpdb;
$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type <> 'revision' AND post_status <> 'trash' AND post_content LIKE '%812 Bloomfield Avenue%'" );

if ( ! $ids ) {
	WP_CLI::log( 'Nothing to change.' );
}

foreach ( $ids as $id ) {
	$post    = get_post( (int) $id );
	$count   = 0;
	$content = str_replace( $old, $new, $post->post_content, $count );

	if ( ! $count ) {
		WP_CLI::warning( "{$post->post_type} {$post->ID} ({$post->post_name}): mentions the old street but not in the expected form; check it by hand." );
		continue;
	}
	WP_CLI::log( "{$post->post_type} {$post->ID} ({$post->post_name}): {$count} address(es)." );

	if ( $apply ) {
		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$post->post_name}: updated." );
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
