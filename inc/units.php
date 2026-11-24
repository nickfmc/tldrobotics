<?php
/**
 * US / Metric unit values.
 *
 * One markup contract, produced three ways (editor format button, [unit]
 * shortcode, launchpad_unit() helper):
 *
 *   <span class="unit-value" data-us="30,865 lbs" data-metric="14 t">30,865 lbs</span>
 *
 * The text node is the US value (default, SEO and no-JS fallback). The header
 * toggle swaps it client-side — see src/js/modules/unit-toggle.js. Values are
 * stored as hand-written pairs; nothing is converted automatically.
 */

defined( 'ABSPATH' ) || exit;


/**
 * Build a toggleable unit value.
 *
 * @param string $us     US value including its unit, e.g. "30,865 lbs".
 * @param string $metric Metric value including its unit, e.g. "14 t".
 * @return string Escaped span markup.
 */
function launchpad_unit( string $us, string $metric ): string {
	$us     = trim( $us );
	$metric = trim( $metric );

	if ( '' === $us || '' === $metric ) {
		return esc_html( '' !== $us ? $us : $metric );
	}

	return sprintf(
		'<span class="unit-value" data-us="%1$s" data-metric="%2$s">%3$s</span>',
		esc_attr( $us ),
		esc_attr( $metric ),
		esc_html( $us )
	);
}


/**
 * Escape a plain-text string for output, expanding {{US|Metric}} tokens into
 * toggleable unit values. For pattern copy kept in PHP arrays:
 *
 *   launchpad_unit_text( 'Handles up to {{15,432 lbs|7 t}} per trip.' )
 *
 * Use in place of esc_html() wherever the copy may carry a measurement.
 *
 * @param string $text Plain text, optionally with {{US|Metric}} tokens.
 * @return string Escaped HTML.
 */
function launchpad_unit_text( string $text ): string {
	$parts = preg_split( '/\{\{([^|{}]+)\|([^|{}]+)\}\}/', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
	$html  = '';

	// preg_split yields: text, us, metric, text, us, metric, text…
	for ( $i = 0, $count = count( $parts ); $i < $count; $i += 3 ) {
		$html .= esc_html( $parts[ $i ] );

		if ( isset( $parts[ $i + 2 ] ) ) {
			$html .= launchpad_unit( $parts[ $i + 1 ], $parts[ $i + 2 ] );
		}
	}

	return $html;
}


/**
 * [unit us="30,865 lbs" metric="14 t"]
 *
 * For places the editor's "US / Metric value" button can't reach.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function launchpad_unit_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'us'     => '',
			'metric' => '',
		),
		$atts,
		'unit'
	);

	return launchpad_unit( (string) $atts['us'], (string) $atts['metric'] );
}
add_shortcode( 'unit', 'launchpad_unit_shortcode' );


/**
 * Tiny render-blocking script that sets <html data-units="metric"> before
 * first paint for visitors who chose Metric, so US values never flash.
 * External file on purpose: the site's CSP blocks inline scripts.
 */
function launchpad_units_head_script() {
	$path = get_theme_file_path( 'build/units-head.js' );

	if ( is_admin() || ! file_exists( $path ) ) {
		return;
	}

	wp_enqueue_script( 'launchpad-units-head', get_theme_file_uri( 'build/units-head.js' ), array(), filemtime( $path ), false );
}
add_action( 'wp_enqueue_scripts', 'launchpad_units_head_script', 1 );
