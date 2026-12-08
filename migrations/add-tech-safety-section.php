<?php
/**
 * One-off content migration: add the Safety section (pattern:
 * patterns/tech-safety.php) to the Autonomous Driving System page, directly
 * above "How it works".
 *
 * Its photo must be in the Media Library first: eztow-hero-yard.webp.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/add-tech-safety-section.php
 *
 * Apply (the page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/add-tech-safety-section.php apply
 *
 * Safe to re-run: a page that already has the section is skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

// Read the pattern file itself: WordPress caches the theme's pattern list, so a
// pattern added in this deploy may not be registered yet.
$file = get_theme_file_path( 'patterns/tech-safety.php' );
if ( ! file_exists( $file ) ) {
	WP_CLI::error( 'patterns/tech-safety.php is missing.' );
}
ob_start();
include $file;
$section = trim( ob_get_clean() );

// Clear that cache so the pattern also shows up for the full-page pattern.
wp_get_theme()->delete_pattern_cache();

if ( false === strpos( $section, 'wp-image-' ) ) {
	WP_CLI::warning( 'eztow-hero-yard.webp is not in the Media Library: the section would use the theme copy of the photo, if there is one. Upload it first.' );
}

// "How it works" opens with this block; the page keeps its own copy of it.
$anchor = '<!-- wp:generateblocks/element {"uniqueId":"b0400100"';

global $wpdb;
$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status <> 'trash' AND post_content LIKE '%\"uniqueId\":\"b0400100\"%'" );

if ( ! $ids ) {
	WP_CLI::log( 'No page with the How it works section found.' );
}

foreach ( $ids as $id ) {
	$post = get_post( (int) $id );

	if ( false !== strpos( $post->post_content, '"uniqueId":"b0900100"' ) ) {
		WP_CLI::log( "page {$post->ID} ({$post->post_name}): Safety section already there, skipped." );
		continue;
	}

	$at = strpos( $post->post_content, $anchor );
	if ( false === $at ) {
		WP_CLI::warning( "page {$post->ID} ({$post->post_name}): How it works is not in the expected shape; add the section by hand." );
		continue;
	}
	WP_CLI::log( "page {$post->ID} ({$post->post_name}): Safety section goes in above How it works." );

	if ( $apply ) {
		$content = substr( $post->post_content, 0, $at ) . $section . "\n\n" . substr( $post->post_content, $at );
		$result  = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$post->post_name}: updated." );
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
