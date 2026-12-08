<?php
/**
 * One-off content migration: point the links inside news posts at the new
 * site's URLs. The posts were imported with the old site's paths (/news/…,
 * /product/, /ezdolly/, /use-category/…, old use-case slugs), which no longer
 * exist, plus one dead external link.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/fix-news-links.php
 *
 * Apply (each post gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/fix-news-links.php apply
 *
 * Safe to re-run: a link that is already updated is reported and skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$tow   = '/products/autonomous-tow-tractor/';
$dolly = '/products/autonomous-cargo-dolly/';

// News post slug => old href => new href.
$posts = array(
	'level-4-autonomous-towing-narita-airport' => array(
		'/news/dnata-first-to-deploy-multiple-autonomous-vehicles-in-live-airport-baggage-operations/' => '/news-insights/dubai-autonomous-baggage-tractors/',
		'/news/tld-robotics-announces-partnership-with-munich-airport-to-advance-autonomous-cargo-towing/' => '/news-insights/munich-airport-autonomous-cargo-towing/',
	),
	'autonomous-towing-solutions-germany' => array(
		'/product/'     => $tow,
		'/ezdolly/'     => $dolly,
		// The BMW Group Plant Dingolfing news story.
		'/news/news-1/' => '/news-insights/level-4-autonomous-tow-tractor-manufacturing/',
		// The EasyMile page is gone (404); our own Daimler Truck use case covers it.
		'https://easymile.com/news/new-pilot-project-tracteasy' => '/success-stories/daimler-truck-autonomous-material-handling/',
	),
	'autonomous-vehicles-airport-sustainability' => array(
		'/product/' => $tow,
	),
	'autonomous-tow-tractor-joint-venture' => array(
		'/use-cases/john-deere-adopts-driverless-eztow-for-efficient-logistics-and-tractor-parts-transport/' => '/success-stories/john-deere-autonomous-tow-tractor/',
		'/use-cases/bmw/' => '/success-stories/dingolfing-autonomous-tow-tractor/',
		'/use-cases/tracteasy-rolls-out-at-daimler-truck-ag-plant-in-germany/' => '/success-stories/daimler-truck-autonomous-material-handling/',
		'/use-cases/narita-international-airport-enhances-efficiency-with-driverless-baggage-handling/' => '/success-stories/narita-airport-autonomous-baggage-tractor/',
	),
	'autonomous-tow-tractors-at-airports' => array(
		'/use-category/industrial/' => '/success-story-category/industrial/',
		'/use-category/airport/'    => '/success-story-category/airport/',
		'/#section_colored_title'   => '/',
	),
);

foreach ( $posts as $slug => $links ) {
	$found = get_posts( array( 'post_type' => 'news', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( ! $found ) {
		WP_CLI::warning( "{$slug}: post not found." );
		continue;
	}

	$post    = $found[0];
	$content = $post->post_content;
	$changed = 0;

	foreach ( $links as $old => $new ) {
		$count   = 0;
		$content = str_replace( 'href="' . $old . '"', 'href="' . $new . '"', $content, $count );

		if ( $count ) {
			$changed += $count;
			WP_CLI::log( "{$slug}: {$old} -> {$new}" . ( $count > 1 ? " ({$count} links)" : '' ) );
		} elseif ( false !== strpos( $content, 'href="' . $new . '"' ) ) {
			WP_CLI::log( "{$slug}: {$new} already in place, skipped." );
		} else {
			WP_CLI::warning( "{$slug}: {$old} not found." );
		}
	}

	if ( $apply && $changed ) {
		$result = wp_update_post( array( 'ID' => $post->ID, 'post_content' => wp_slash( $content ) ), true );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( "{$slug}: " . $result->get_error_message() );
		} else {
			WP_CLI::success( "{$slug}: {$changed} link(s) updated." );
		}
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
