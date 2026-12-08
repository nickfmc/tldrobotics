<?php
/**
 * One-off content migration: two edits to team cards already on the About
 * page (added by migrations/add-team-members.php before these changes).
 *   - Hani Majzoub: revised bio.
 *   - Jin Gao: LinkedIn link added to the back of his card.
 * Not needed where add-team-members.php runs for the first time after this
 * change: it already carries both.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/update-team-members.php
 *
 * Apply (the page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/update-team-members.php apply
 *
 * Safe to re-run: an edit that is already in place is reported and skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

global $wpdb;
$page_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%pat-about-team__grid%' LIMIT 1" );
if ( ! $page_id ) {
	WP_CLI::error( 'About page team grid not found.' );
}
$content = get_post( $page_id )->post_content;
$changes = 0;

// Hani Majzoub's bio.
$old_bio = 'Before joining TLD, he held senior roles automotive and multinational conglomerates, including leading enterprise sales and energy activities across the Middle East, North Africa and Turkey. As Executive Director, Strategic Partnerships, he builds relationships that help accelerate autonomous ground operations,';
$new_bio = 'Before joining TLD, he held senior roles with leading automotive companies and multinational conglomerates, driving enterprise sales and energy activities across the Middle East, North Africa and Turkey, with additional international exposure to Europe, Germany and Japan. As Executive Director, Strategic Partnerships, he builds relationships that accelerate autonomous ground operations,';

if ( false !== strpos( $content, $old_bio ) ) {
	$content = str_replace( $old_bio, $new_bio, $content );
	$changes++;
	WP_CLI::log( 'Hani Majzoub: bio updated.' );
} else {
	WP_CLI::log( 'Hani Majzoub: bio ' . ( false !== strpos( $content, $new_bio ) ? 'already updated, skipped.' : 'not found.' ) );
}

// Jin Gao's LinkedIn link, after the name on the back of his card.
$linkedin = 'https://www.linkedin.com/in/jin-gao-237728454';
$name     = '<p class="pat-about-member__name">Jin Gao</p>' . "\n" . '<!-- /wp:paragraph -->';
$name_at  = strpos( $content, $name );

if ( false === $name_at ) {
	WP_CLI::log( 'Jin Gao: card not found.' );
} elseif ( false !== strpos( $content, '>Jin Gao on LinkedIn<' ) ) {
	WP_CLI::log( 'Jin Gao: LinkedIn link already there, skipped.' );
} else {
	// His card's blocks end in the same two-digit number; reuse it for the link.
	$before = substr( $content, 0, $name_at );
	if ( ! preg_match_all( '#"uniqueId":"c03008([0-9a-f]{2})"#', $before, $m ) ) {
		WP_CLI::error( 'Jin Gao: card is not in the expected shape.' );
	}
	$x    = end( $m[1] );
	$link = "\n\n" . '<!-- wp:generateblocks/text {"uniqueId":"c03009' . $x . '","tagName":"a","htmlAttributes":{"href":"' . $linkedin . '"},"className":"pat-about-member__linkedin"} -->' . "\n"
		. '<a class="gb-text pat-about-member__linkedin" href="' . esc_url( $linkedin ) . '">Jin Gao on LinkedIn</a>' . "\n"
		. '<!-- /wp:generateblocks/text -->';

	$content = substr_replace( $content, $name . $link, $name_at, strlen( $name ) );
	$changes++;
	WP_CLI::log( "Jin Gao: LinkedIn link added (block c03009{$x})." );
}

if ( $apply && $changes ) {
	$result = wp_update_post( array( 'ID' => $page_id, 'post_content' => wp_slash( $content ) ), true );
	is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$changes} edit(s) saved to page {$page_id}." );
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
