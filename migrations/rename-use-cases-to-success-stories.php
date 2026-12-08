<?php
/**
 * One-off content migration: "Use Cases" is now "Success Stories".
 * The theme renames the section and moves its URLs (inc/cpt-use-cases.php):
 *   /use-cases/…            -> /success-stories/…
 *   /use-case-category/…    -> /success-story-category/…
 * This script brings saved content in line: links in posts, pages and template
 * parts, the "Use Cases" menu item, the section labels saved in pages, and the
 * listing's Yoast title, description and focus keyphrase.
 * No redirects: the old URLs were never live on this site.
 *
 * Run migrations/fix-news-links.php first where it has not run yet: only links
 * to the archive and to stories that exist on this site are moved, so the old
 * tracteasy.com slugs that script looks for are left alone.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/rename-use-cases-to-success-stories.php
 *
 * Apply (posts get a revision, so they can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/rename-use-cases-to-success-stories.php apply
 *
 * Safe to re-run: content that is already updated no longer matches.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

global $wpdb;

// Links: the archive itself, each story on this site, and the two category bases.
$slugs = $wpdb->get_col( "SELECT post_name FROM {$wpdb->posts} WHERE post_type = 'use-case' AND post_status NOT IN ( 'trash', 'auto-draft' ) AND post_name <> ''" );
$links = array(
	'"/use-cases/"'       => '"/success-stories/"',
	'/use-case-category/' => '/success-story-category/',
);
foreach ( $slugs as $slug ) {
	$links[ '/use-cases/' . $slug . '/' ] = '/success-stories/' . $slug . '/';
}

// Labels saved in page content (pattern copies).
$labels = array(
	'>TLD Robotics Use Cases<' => '>TLD Robotics Success Stories<',
	'>System Use Cases<'       => '>EZTow Success Stories<',
	'>See Use Cases<'          => '>See Success Stories<',
	'>All Use Cases<'          => '>All Success Stories<',
	'>More Use Cases<'         => '>More Success Stories<',
	'>Use Cases</a>'           => '>Success Stories</a>',
);

$replace = $links + $labels;
$total   = 0;

$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ( 'revision', 'nav_menu_item' ) AND post_status NOT IN ( 'trash', 'auto-draft' ) AND ( post_content LIKE '%/use-case%' OR post_content LIKE '%Use Cases<%' )" );

foreach ( $ids as $id ) {
	$post    = get_post( (int) $id );
	$count   = 0;
	$content = str_replace( array_keys( $replace ), array_values( $replace ), $post->post_content, $count );

	if ( ! $count ) {
		continue;
	}
	$total += $count;
	WP_CLI::log( "{$post->post_type} {$post->ID} ({$post->post_name}): {$count} change(s)." );

	if ( $apply ) {
		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( "{$post->post_name}: " . $result->get_error_message() );
		}
	}
}

// Menu items: custom links to the archive, and their label.
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any' ) ) as $item ) {
	$url     = (string) get_post_meta( $item->ID, '_menu_item_url', true );
	$new_url = preg_replace( '#/use-cases/$#', '/success-stories/', $url );
	$title   = 'Use Cases' === $item->post_title ? 'Success Stories' : $item->post_title;

	if ( $new_url === $url && $title === $item->post_title ) {
		continue;
	}
	$total++;
	WP_CLI::log( "menu item {$item->ID}: \"{$item->post_title}\" {$url} -> \"{$title}\" {$new_url}" );

	if ( $apply ) {
		update_post_meta( $item->ID, '_menu_item_url', $new_url );
		if ( $title !== $item->post_title ) {
			wp_update_post( array( 'ID' => $item->ID, 'post_title' => wp_slash( $title ) ) );
		}
	}
}

// SEO fields (Yoast): the listing's title and description, and the same fields
// on any page still carrying the old wording.
$seo = array(
	'Autonomous Material Handling Use Cases - TLD Robotics' => 'Autonomous Material Handling Success Stories - TLD Robotics',
	'Explore autonomous material handling use cases, including real-world cargo and container transport success stories, from airport and industrial operations.' => 'Explore autonomous material handling success stories, including real-world cargo and container transport, from airport and industrial operations.',
	'autonomous material handing use cases'                 => 'autonomous material handling success stories',
);

$titles  = (array) get_option( 'wpseo_titles', array() );
$changed = 0;
foreach ( array( 'title-ptarchive-use-case', 'metadesc-ptarchive-use-case' ) as $key ) {
	if ( isset( $titles[ $key ], $seo[ $titles[ $key ] ] ) ) {
		$titles[ $key ] = $seo[ $titles[ $key ] ];
		$changed++;
	}
}
if ( $changed ) {
	$total += $changed;
	WP_CLI::log( "Yoast listing title / description: {$changed} field(s)." );
	if ( $apply ) {
		update_option( 'wpseo_titles', $titles );
	}
}

foreach ( $seo as $old => $new ) {
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_key FROM {$wpdb->postmeta} WHERE meta_key IN ( '_yoast_wpseo_title', '_yoast_wpseo_metadesc', '_yoast_wpseo_focuskw' ) AND meta_value = %s", $old ) );
	foreach ( $rows as $row ) {
		$total++;
		WP_CLI::log( "post {$row->post_id} {$row->meta_key} updated." );
		if ( $apply ) {
			update_post_meta( (int) $row->post_id, $row->meta_key, wp_slash( $new ) );
		}
	}
}

if ( ! $total ) {
	WP_CLI::log( 'Nothing to change.' );
}

if ( $apply ) {
	flush_rewrite_rules( false );
	WP_CLI::success( 'Done. Permalinks flushed.' );
} else {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
