<?php
/**
 * One-off content migration: wrap the measurements on the product pages in
 * US / Metric toggle spans (inc/units.php), using the client's conversion
 * sheet (TLDR_ProductPages_MetricUSConversion.xlsx).
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/migrate-unit-values.php
 *
 * Apply (each page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/migrate-unit-values.php apply
 *
 * Safe to re-run: a string that is already converted is reported and skipped.
 * Every search string must match exactly once, or that page is left untouched.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

// The pairs, US first — straight from the conversion sheet.
$tow        = launchpad_unit( '30,865 lbs', '14 t' );
$tow_manual = launchpad_unit( '55,116 lbs', '25 t' );
$drawbar    = launchpad_unit( '4,500 lbf', '2,000 daN' );
$temp       = launchpad_unit( '-4 to 113 °F', '-20 to +45 °C' );
$clearance  = launchpad_unit( '6.3 in', '160 mm' );
$turn_auto  = launchpad_unit( '15 ft 7 in', '4,750 mm' );
$turn_man   = launchpad_unit( '11 ft 10 in', '3,600 mm' );
$hitch      = launchpad_unit( '13.8 or 17.1 in', '350 or 435 mm' );
$tow_length = launchpad_unit( '10 ft 0 in', '3,040 mm' );
$tow_width  = launchpad_unit( '6 ft 2 in', '1,889 mm' );
$dolly      = launchpad_unit( '15,432 lbs', '7 t' );
$speed      = launchpad_unit( '9.3 mph', '15 kph' );
$load_space = launchpad_unit( '96 x 125 in', '2,438 x 3,175 mm' );
$d_length   = launchpad_unit( '19 ft 0 in', '5,800 mm' );
$d_width    = launchpad_unit( '8 ft 2 in', '2,500 mm' );
$d_height   = launchpad_unit( '10 ft 6 in', '3,200 mm' );

// Page slug => list of [ search, replacement ].
$pages = array(
	'home' => array(
		array( 'with 14 metric tons of towing capacity', "with {$tow} of towing capacity" ),
		array( 'handles up to 15,000 lbs,', "handles up to {$dolly}," ),
	),
	'autonomous-driving-system' => array(
		array( 'pallets up to 15,000 lbs with', "pallets up to {$dolly} with" ),
	),
	'autonomous-tow-tractor' => array(
		array( 'range of -4°F to 113°F,', "range of {$temp}," ),
		array( '>14 metric tons (~44klbs)</p>', ">{$tow}</p>" ),
		array( '>2,000 daN (~4,000 lbf)</p>', ">{$drawbar}</p>" ),
		array( '>6.3 in</p>', ">{$clearance}</p>" ),
		array( '>15.6 ft</p>', ">{$turn_auto}</p>" ),
		array( 'autonomous mode; 11.8 ft in manual mode', "autonomous mode; {$turn_man} in manual mode" ),
		array( '>-4°F to 113°F</p>', ">{$temp}</p>" ),
		array( 'at 13.8 or 17.1 in;', "at {$hitch};" ),
		array( 'pallets up to 15,000 lbs on', "pallets up to {$dolly} on" ),
		array( 'up to 14 metric tons (28,000 lbs) for', "up to {$tow} for" ),
		array( 'up to 20 tons (40,000 lbs).', "up to {$tow_manual}." ),
		array( 'of 2,000 daN (4,500 lbf),', "of {$drawbar}," ),
		array( 'roughly 3.2 meters long by 1.9 meters wide)', "roughly {$tow_length} long by {$tow_width} wide)" ),
		array( 'of 4,750 mm (approx. 15.5 feet),', "of {$turn_auto}," ),
	),
	'autonomous-cargo-dolly' => array(
		array( 'trips with up to 15,000 lbs of capacity', "trips with up to {$dolly} of capacity" ),
		array( '>15,000 lbs</p>', ">{$dolly}</p>" ),
		array( '>9.3 mph</p>', ">{$speed}</p>" ),
		array( '>96 x 125 in</p>', ">{$load_space}</p>" ),
		array( '>19 ft</p>', ">{$d_length}</p>" ),
		array( '8’ 2” wide and 10’ 6” high', "{$d_width} wide and {$d_height} high" ),
		array( 'up to 28,000 lbs of towing', "up to {$tow} of towing" ),
		array( 'With up to 15,000 lbs of capacity', "With up to {$dolly} of capacity" ),
		array( 'of seven metric tonnes (15,000 lbs).', "of {$dolly}." ),
	),
);

foreach ( $pages as $slug => $replacements ) {
	$page = get_page_by_path( $slug ) ?: get_page_by_path( "products/{$slug}" );

	if ( ! $page ) {
		$found = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 ) );
		$page  = $found ? $found[0] : null;
	}
	if ( ! $page ) {
		WP_CLI::warning( "{$slug}: page not found, skipped." );
		continue;
	}

	$content = $page->post_content;
	$changed = 0;
	$ok      = true;

	foreach ( $replacements as list( $search, $replace ) ) {
		$count = substr_count( $content, $search );

		if ( 1 === $count ) {
			$content = str_replace( $search, $replace, $content );
			$changed++;
		} elseif ( 0 === $count && false !== strpos( $content, $replace ) ) {
			WP_CLI::log( "  {$slug}: already converted — {$search}" );
		} else {
			WP_CLI::warning( "{$slug}: expected 1 match, found {$count} — {$search}" );
			$ok = false;
		}
	}

	if ( ! $ok ) {
		WP_CLI::warning( "{$slug} (#{$page->ID}): left untouched." );
		continue;
	}
	if ( 0 === $changed ) {
		WP_CLI::log( "{$slug} (#{$page->ID}): nothing to do." );
		continue;
	}
	if ( ! $apply ) {
		WP_CLI::log( "{$slug} (#{$page->ID}): would convert {$changed} value(s)." );
		continue;
	}

	// Block markup must be stored exactly as written; no kses on save.
	kses_remove_filters();
	$result = wp_update_post(
		wp_slash(
			array(
				'ID'           => $page->ID,
				'post_content' => $content,
			)
		),
		true
	);

	if ( is_wp_error( $result ) ) {
		WP_CLI::warning( "{$slug}: " . $result->get_error_message() );
	} else {
		WP_CLI::success( "{$slug} (#{$page->ID}): converted {$changed} value(s)." );
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run only. Add "apply" to write the changes.' );
}
