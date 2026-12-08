<?php
/**
 * One-off content migration: the three testimonials get a new image wherever the
 * testimonials slider is saved (pattern: patterns/home-testimonials.php).
 *   - Munich Airport (Thomas Hoff Andersson)      -> eztow-munich-apron.webp
 *   - dnata (Jaffar Dawood)                       -> eztow-fleet-dnata.webp
 *   - Major European Tier 1 automotive supplier   -> eztow-towing-trailer.webp
 * Where a changed quote is the first slide, the image block beside the slider
 * (what shows before the script runs) is swapped too.
 *
 * The photos must be in the Media Library first, under those file names.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/replace-testimonial-images.php
 *
 * Apply (each page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/replace-testimonial-images.php apply
 *
 * Safe to re-run: a slide already using its image is left alone.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

// Text in the slide's name => image file, alt text.
$swaps = array(
	'Thomas Hoff Andersson'                     => array( 'eztow-munich-apron.webp', 'TLD autonomous tow tractor towing cargo containers on the apron at Munich Airport' ),
	'Jaffar Dawood'                             => array( 'eztow-fleet-dnata.webp', 'Three TLD autonomous tow tractors in dnata livery parked in front of a dnata building' ),
	'Major European Tier 1 automotive supplier' => array( 'eztow-towing-trailer.webp', 'EZTow autonomous tow tractor pulling a covered trailer past an industrial building' ),
);

foreach ( $swaps as $who => $swap ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => '/' . $swap[0], 'compare' => 'LIKE' ) ) ) );
	if ( ! $found ) {
		WP_CLI::warning( "{$swap[0]} is not in the Media Library; \"{$who}\" is left as it is." );
		unset( $swaps[ $who ] );
		continue;
	}
	$swaps[ $who ][2] = (int) $found[0];
	$swaps[ $who ][3] = wp_get_attachment_url( (int) $found[0] );
}

global $wpdb;
$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type <> 'revision' AND post_status <> 'trash' AND post_content LIKE '%wp:launchpad/testimonial %'" );

foreach ( $ids as $id ) {
	$post    = get_post( (int) $id );
	$content = $post->post_content;
	$items   = 0;
	$index   = 0;
	$first   = null; // array( old image ID, new ID, new URL, new alt ) when the first slide changed.

	$content = preg_replace_callback(
		'#<!-- wp:launchpad/testimonial (\{.*?\}) /-->#s',
		static function ( $m ) use ( $swaps, &$items, &$index, &$first ) {
			$is_first = 0 === $index++;
			$attrs    = json_decode( $m[1], true );
			if ( ! is_array( $attrs ) ) {
				return $m[0];
			}
			foreach ( $swaps as $who => $swap ) {
				if ( false === strpos( $attrs['name'] ?? '', $who ) || (int) ( $attrs['imageId'] ?? 0 ) === $swap[2] ) {
					continue;
				}
				if ( $is_first ) {
					$first = array( (int) ( $attrs['imageId'] ?? 0 ), $swap[2], $swap[3], $swap[1] );
				}
				$attrs['imageId']  = $swap[2];
				$attrs['imageUrl'] = $swap[3];
				$attrs['imageAlt'] = $swap[1];
				$items++;
				return '<!-- wp:launchpad/testimonial ' . serialize_block_attributes( $attrs ) . ' /-->';
			}
			return $m[0];
		},
		$content
	);

	// The image block beside the slider holds the first slide's image.
	$static = 0;
	if ( $first ) {
		$content = preg_replace_callback(
			'#<!-- wp:image \{"id":' . $first[0] . ',([^>]*"className":"pat-home-testimonials__media"[^>]*)\} -->\s*<figure class="([^"]*)"><img src="[^"]*" alt="[^"]*" class="wp-image-' . $first[0] . '"/></figure>#',
			static function ( $m ) use ( $first ) {
				return '<!-- wp:image {"id":' . $first[1] . ',' . $m[1] . '} -->' . "\n" . '<figure class="' . $m[2] . '"><img src="' . esc_url( $first[2] ) . '" alt="' . esc_attr( $first[3] ) . '" class="wp-image-' . $first[1] . '"/></figure>';
			},
			$content,
			1,
			$static
		);
	}

	if ( ! $items ) {
		WP_CLI::log( "{$post->post_type} {$post->ID} ({$post->post_name}): nothing to change, skipped." );
		continue;
	}
	WP_CLI::log( "{$post->post_type} {$post->ID} ({$post->post_name}): {$items} slide(s)" . ( $first ? ", image block beside the slider: {$static}" : '' ) . '.' );

	if ( $apply ) {
		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$post->post_name}: updated." );
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
