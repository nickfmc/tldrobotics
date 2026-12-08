<?php
/**
 * One-off content migration: the eyebrow "More Products From TLD Robotics"
 * becomes "More From TLD Robotics" wherever it is saved in content.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/rename-more-products-heading.php
 *
 * Apply (each post gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/rename-more-products-heading.php apply
 *
 * Safe to re-run: content that is already updated no longer matches.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

global $wpdb;
$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type <> 'revision' AND post_content LIKE '%More Products From TLD Robotics%'" );

if ( ! $ids ) {
	WP_CLI::log( 'Nothing to change.' );
}

foreach ( $ids as $id ) {
	$post    = get_post( (int) $id );
	$count   = 0;
	$content = str_ireplace( 'More Products From TLD Robotics', 'More From TLD Robotics', $post->post_content, $count );
	WP_CLI::log( "{$post->post_type} {$post->ID} ({$post->post_name}): {$count} heading(s)." );

	if ( $apply ) {
		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( "{$post->post_name}: " . $result->get_error_message() );
		} else {
			WP_CLI::success( "{$post->post_name}: updated." );
		}
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
