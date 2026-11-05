<?php
/**
 * Import scraped tracteasy.com news into the News CPT.
 *
 * Run from the site root with WP-CLI (Local: "Open site shell"):
 *   wp eval-file wp-content/themes/tldrobotics/tools/news-migration/import.php wp-content/themes/tldrobotics/tools/news-migration/data/manifest.json
 *
 * Idempotent: posts match on the `news_source_url` meta, attachments on `_news_source_url`,
 * so re-running updates in place instead of duplicating.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file import.php <manifest.json>\n" );
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$manifest_path = $args[0] ?? __DIR__ . '/data/manifest.json';
$posts         = json_decode( file_get_contents( $manifest_path ), true );
if ( ! is_array( $posts ) ) {
	WP_CLI::error( "Could not read manifest: $manifest_path" );
}

// Run as the first administrator so kses doesn't touch content and posts get an author.
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID' ) );
if ( ! $admins ) {
	WP_CLI::error( 'No administrator user found.' );
}
wp_set_current_user( $admins[0]->ID );

// News Category terms (wireframe filters). Old "insights" maps to "articles" in the manifest.
$terms = array(
	'press-releases' => 'Press Releases',
	'news'           => 'News',
	'articles'       => 'Articles',
	'product-sheets' => 'Product Sheets',
);
foreach ( $terms as $slug => $name ) {
	if ( ! term_exists( $slug, 'news-category' ) ) {
		wp_insert_term( $name, 'news-category', array( 'slug' => $slug ) );
	}
}

/**
 * Sideload a remote image once; returns attachment ID or 0.
 */
function tld_news_import_image( string $url, int $parent, string $alt = '' ): int {
	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_news_source_url',
		'meta_value'  => $url,
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}

	$tmp = download_url( $url, 120 );
	if ( is_wp_error( $tmp ) ) {
		WP_CLI::warning( "Image download failed: $url — " . $tmp->get_error_message() );
		return 0;
	}

	// Drop the old brand from file names; keep everything else as uploaded.
	$name = rawurldecode( wp_basename( wp_parse_url( $url, PHP_URL_PATH ) ) );
	$name = preg_replace( '/tract[\s_-]?easy/i', 'TLD-Robotics', $name );
	$name = sanitize_file_name( $name );

	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), $parent );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp );
		WP_CLI::warning( "Image import failed: $url — " . $id->get_error_message() );
		return 0;
	}

	update_post_meta( $id, '_news_source_url', $url );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

$created = $updated = $images = 0;

foreach ( $posts as $item ) {
	$found = get_posts( array(
		'post_type'   => 'news',
		'post_status' => 'any',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => 'news_source_url',
		'meta_value'  => $item['source_url'],
	) );

	$postarr = array(
		'post_type'     => 'news',
		'post_status'   => 'publish',
		'post_author'   => $admins[0]->ID,
		'post_title'    => $item['title'],
		'post_name'     => $item['slug'],
		'post_excerpt'  => $item['excerpt'],
		'post_content'  => '',
		'post_date'     => str_replace( 'T', ' ', $item['date'] ),
		'post_date_gmt' => get_gmt_from_date( str_replace( 'T', ' ', $item['date'] ) ),
	);
	if ( $found ) {
		$postarr['ID'] = $found[0];
	}

	$post_id = wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $post_id ) ) {
		WP_CLI::warning( "{$item['slug']}: " . $post_id->get_error_message() );
		continue;
	}
	$found ? $updated++ : $created++;

	// Inline images → local attachments with proper core/image attributes.
	$content = preg_replace_callback(
		'#<!-- wp:image \{"sizeSlug":"large","linkDestination":"none"\} -->\s*<figure class="wp-block-image size-large"><img src="([^"]+)" alt="([^"]*)"/></figure>#',
		function ( $m ) use ( $post_id, &$images ) {
			$src = html_entity_decode( $m[1] );
			$alt = html_entity_decode( $m[2] );
			$id  = tld_news_import_image( $src, $post_id, $alt );
			if ( ! $id ) {
				return $m[0];
			}
			$images++;
			$url = wp_get_attachment_image_url( $id, 'large' ) ?: wp_get_attachment_url( $id );
			return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"none"} -->' . "\n"
				. '<figure class="wp-block-image size-large"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>';
		},
		$item['content']
	);

	wp_update_post( wp_slash( array( 'ID' => $post_id, 'post_content' => $content ) ) );

	if ( $item['featured_image'] ) {
		$thumb = tld_news_import_image( $item['featured_image'], $post_id, html_entity_decode( $item['featured_alt'] ) );
		if ( $thumb ) {
			set_post_thumbnail( $post_id, $thumb );
			$images++;
		}
	}

	wp_set_object_terms( $post_id, $item['categories'], 'news-category' );

	update_post_meta( $post_id, 'news_source_url', $item['source_url'] );
	update_post_meta( $post_id, 'news_location', $item['location'] );
	update_post_meta( $post_id, 'news_original_author', $item['original_author'] );

	WP_CLI::log( ( $found ? 'Updated ' : 'Created ' ) . "#$post_id /news/{$item['slug']}/" );
}

WP_CLI::success( "Created $created, updated $updated news posts; $images images linked." );
