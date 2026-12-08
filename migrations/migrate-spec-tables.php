<?php
/**
 * One-off content migration: replace the specification card grid on the EZTow
 * and EZDolly pages with the specification table (patterns/eztow-specs.php,
 * dolly-specs.php). The Autonomous Driving System page keeps its card grid.
 *
 * The section is rebuilt from the pattern, then the copy already on the page
 * is put back: the eyebrow heading, the intro paragraph, the spec-sheet button
 * (left out if the page has none) and the closing heading and text. Every
 * value and description from the old cards must appear in the new table, or
 * the page is left untouched.
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/migrate-spec-tables.php
 *
 * Apply (each page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/migrate-spec-tables.php apply
 *
 * Safe to re-run: a page that already has the table is reported and skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

// Page slug => pattern.
$pages = array(
	'autonomous-tow-tractor' => 'launchpad/eztow-specs',
	'autonomous-cargo-dolly' => 'launchpad/dolly-specs',
);

/**
 * The start and length of the GenerateBlocks element whose opening comment
 * holds $needle, nested elements included.
 */
$find_element = static function ( string $content, string $needle ) {
	$at = strpos( $content, $needle );
	if ( false === $at ) {
		return null;
	}
	$start = strrpos( substr( $content, 0, $at ), '<!-- wp:generateblocks/element' );
	if ( false === $start ) {
		return null;
	}

	$depth  = 0;
	$offset = $start;
	while ( preg_match( '#<!-- (/?)wp:generateblocks/element\b#', $content, $m, PREG_OFFSET_CAPTURE, $offset ) ) {
		$depth += '/' === $m[1][0] ? -1 : 1;
		$offset = $m[0][1] + strlen( $m[0][0] );
		if ( 0 === $depth ) {
			$end = strpos( $content, '-->', $offset ) + 3;
			return array( $start, $end - $start );
		}
	}
	return null;
};

$first = static function ( string $pattern, string $subject ) {
	return preg_match( $pattern, $subject, $m ) ? $m[0] : null;
};

$eyebrow_re   = '#<!-- wp:launchpad/eyebrow-heading.*?<!-- /wp:launchpad/eyebrow-heading -->#s';
$paragraph_re = '#<!-- wp:paragraph\b.*?<!-- /wp:paragraph -->#s';
$heading_re   = '#<!-- wp:heading\b.*?<!-- /wp:heading -->#s';
$button_re    = '#<!-- wp:generateblocks/text\b.*?<!-- /wp:generateblocks/text -->#s';

foreach ( $pages as $slug => $pattern_slug ) {
	$page = get_page_by_path( 'products/' . $slug ) ?: get_page_by_path( $slug );
	if ( ! $page ) {
		WP_CLI::warning( "{$slug}: page not found." );
		continue;
	}

	$content = $page->post_content;
	$found   = $find_element( $content, 'pat-tech-specs pat-product-specs' );
	if ( ! $found ) {
		WP_CLI::warning( "{$slug}: specification section not found." );
		continue;
	}
	$old = substr( $content, $found[0], $found[1] );

	if ( false !== strpos( $old, 'pat-spec-table' ) ) {
		WP_CLI::log( "{$slug}: already has the specification table, skipped." );
		continue;
	}

	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $pattern_slug );
	$new     = trim( $pattern['content'] ?? '' );
	if ( '' === $new ) {
		WP_CLI::warning( "{$slug}: pattern {$pattern_slug} not found." );
		continue;
	}

	// Split the old section: copy column, card grid, closing note.
	$grid_at   = strpos( $old, 'pat-tech-specs__grid' );
	$safety_at = strpos( $old, 'pat-product-specs__safety' );
	if ( false === $grid_at || false === $safety_at ) {
		WP_CLI::warning( "{$slug}: the section is not in the expected shape, skipped." );
		continue;
	}
	$old_copy   = substr( $old, 0, $grid_at );
	$old_grid   = substr( $old, $grid_at, $safety_at - $grid_at );
	$old_safety = substr( $old, $safety_at );

	$swap = static function ( string $re, ?string $with, string $html, int $after = 0 ) {
		if ( null === $with || ! preg_match( $re, $html, $m, PREG_OFFSET_CAPTURE, $after ) ) {
			return null;
		}
		return substr_replace( $html, $with, $m[0][1], strlen( $m[0][0] ) );
	};

	// Copy already on the page goes back in.
	$new = $swap( $eyebrow_re, $first( $eyebrow_re, $old_copy ), $new );
	$new = $new ? $swap( $paragraph_re, $first( $paragraph_re, substr( $old_copy, (int) strpos( $old_copy, '/wp:launchpad/eyebrow-heading' ) ) ), $new, (int) strpos( $new, 'pat-product-specs__intro' ) ) : null;

	if ( $new ) {
		$old_button = $first( $button_re, $old_copy );
		if ( $old_button ) {
			$new = $swap( $button_re, $old_button, $new, (int) strpos( $new, 'pat-product-specs__intro' ) );
		} else {
			$buttons = $find_element( $new, 'c-buttons pat-buttons' );
			$new     = $buttons ? rtrim( substr( $new, 0, $buttons[0] ) ) . "\n" . substr( $new, $buttons[0] + $buttons[1] ) : null;
		}
	}

	if ( $new ) {
		$at  = (int) strpos( $new, 'pat-product-specs__safety' );
		$new = $swap( $heading_re, $first( $heading_re, $old_safety ), $new, $at );
		$new = $new ? $swap( $paragraph_re, $first( $paragraph_re, $old_safety ), $new, (int) strpos( $new, 'pat-product-specs__safety' ) ) : null;
	}

	if ( ! $new ) {
		WP_CLI::warning( "{$slug}: could not carry the page's copy over, skipped." );
		continue;
	}

	// Nothing from the old cards may be lost.
	preg_match_all( '#<p class="pat-tech-spec__(?:title|text)">(.*?)</p>#s', $old_grid, $cards );
	$missing = array_filter(
		$cards[1],
		static function ( $text ) use ( $new ) {
			return false === strpos( $new, '>' . $text . '<' );
		}
	);
	if ( $missing ) {
		WP_CLI::warning( "{$slug}: not in the new table, page left untouched:\n  " . implode( "\n  ", array_map( 'wp_strip_all_tags', $missing ) ) );
		continue;
	}

	$rows = substr_count( $new, '<tr><td>' );
	WP_CLI::log( sprintf( '%s: %d cards -> %d table rows%s.', $slug, count( $cards[1] ) / 2, $rows, $first( $button_re, $old_copy ) ? '' : ' (no spec-sheet button on the page)' ) );

	if ( $apply ) {
		$updated = substr_replace( $content, $new, $found[0], $found[1] );
		$result  = wp_update_post( array( 'ID' => $page->ID, 'post_content' => wp_slash( $updated ) ), true );
		if ( is_wp_error( $result ) ) {
			WP_CLI::warning( "{$slug}: " . $result->get_error_message() );
		} else {
			WP_CLI::success( "{$slug}: updated." );
		}
	}
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
