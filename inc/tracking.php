<?php
/**
 * Google Tag Manager / Google tag.
 *
 * Settings → Tracking holds one ID. A Tag Manager container ID (GTM-XXXXXXX)
 * loads Tag Manager; a Google Analytics measurement ID (G-XXXXXXXXXX) loads
 * the Google tag directly. Empty = nothing is printed.
 *
 * With Complianz active the script is printed blocked and Complianz releases
 * it on Statistics consent (launchpad_tracking_needs_consent()).
 *
 * The site runs a strict CSP, so there is no inline snippet: the start-up code
 * is build/tracking-head.js (src/js/tracking-head.js). The server's CSP must
 * still allow Google's hosts — see README.md → Security.
 */

defined( 'ABSPATH' ) || exit;


/**
 * The saved ID, or '' when none (or an invalid one) is stored.
 *
 * @return string
 */
function launchpad_tracking_id() {
	return launchpad_sanitize_tracking_id( get_option( 'launchpad_tracking_id', '' ) );
}

/**
 * Accept GTM-XXXXXXX or G-XXXXXXXXXX only; anything else is dropped.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function launchpad_sanitize_tracking_id( $value ) {
	$value = strtoupper( trim( (string) $value ) );
	return preg_match( '/^(GTM|G)-[A-Z0-9]{4,20}$/', $value ) ? $value : '';
}

/**
 * Sanitize on save, and say so when the value was refused.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function launchpad_save_tracking_id( $value ) {
	$clean = launchpad_sanitize_tracking_id( $value );

	if ( '' === $clean && '' !== trim( (string) $value ) ) {
		add_settings_error( 'launchpad_tracking_id', 'launchpad_tracking_id_invalid', __( 'That ID was not saved. It should look like GTM-XXXXXXX (Tag Manager) or G-XXXXXXXXXX (Google Analytics).', 'launchpad' ) );
		return launchpad_tracking_id(); // Keep the previous value.
	}
	return $clean;
}


/*------------------------------------*\
    SETTINGS PAGE
\*------------------------------------*/

function launchpad_tracking_register_setting() {
	register_setting(
		'launchpad_tracking',
		'launchpad_tracking_id',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'launchpad_save_tracking_id',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);

	add_settings_section( 'launchpad_tracking_main', '', '__return_false', 'launchpad-tracking' );
	add_settings_field( 'launchpad_tracking_id', __( 'Tag Manager or measurement ID', 'launchpad' ), 'launchpad_tracking_field', 'launchpad-tracking', 'launchpad_tracking_main', array( 'label_for' => 'launchpad_tracking_id' ) );
}
add_action( 'admin_init', 'launchpad_tracking_register_setting' );

function launchpad_tracking_field() {
	?>
	<input type="text" id="launchpad_tracking_id" name="launchpad_tracking_id" value="<?php echo esc_attr( launchpad_tracking_id() ); ?>" class="regular-text code" placeholder="GTM-XXXXXXX" autocomplete="off" spellcheck="false">
	<p class="description">
		<?php esc_html_e( 'A Google Tag Manager container ID (GTM-XXXXXXX) or a Google Analytics measurement ID (G-XXXXXXXXXX). Leave empty to switch tracking off.', 'launchpad' ); ?>
	</p>
	<p class="description">
		<?php
		echo esc_html(
			launchpad_tracking_needs_consent()
				? __( 'Complianz is active: tracking stays off for each visitor until they accept the Statistics category.', 'launchpad' )
				: __( 'No consent plugin detected: tracking loads for every visitor. With Complianz active it waits for Statistics consent.', 'launchpad' )
		);
		?>
	</p>
	<?php
}

function launchpad_tracking_menu() {
	add_options_page( __( 'Tracking', 'launchpad' ), __( 'Tracking', 'launchpad' ), 'manage_options', 'launchpad-tracking', 'launchpad_tracking_page' );
}
add_action( 'admin_menu', 'launchpad_tracking_menu' );

function launchpad_tracking_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Tracking', 'launchpad' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'launchpad_tracking' );
			do_settings_sections( 'launchpad-tracking' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}


/*------------------------------------*\
    FRONT END
\*------------------------------------*/

/**
 * Whether tracking waits for consent. On whenever Complianz is active: the
 * script is then printed in the form Complianz holds back (text/plain +
 * data-category) and releases once the visitor accepts Statistics.
 *
 * @return bool
 */
function launchpad_tracking_needs_consent() {
	$complianz = defined( 'cmplz_version' ) || defined( 'CMPLZ_VERSION' ) || function_exists( 'cmplz_get_option' );

	return (bool) apply_filters( 'launchpad_tracking_needs_consent', $complianz );
}

/**
 * Start-up script, as high in <head> as Google asks for. Printed by hand so the
 * tag can carry the ID as a data attribute (no inline script, no localized data).
 */
function launchpad_tracking_head() {
	$id   = launchpad_tracking_id();
	$path = get_theme_file_path( 'build/tracking-head.js' );

	if ( '' === $id || is_preview() || is_customize_preview() || ! file_exists( $path ) ) {
		return;
	}

	$src = add_query_arg( 'ver', filemtime( $path ), get_theme_file_uri( 'build/tracking-head.js' ) );

	if ( launchpad_tracking_needs_consent() ) {
		// Complianz reads data-cmplz-src (not src) for a blocked external script,
		// and copies the other attributes to the script it creates on consent.
		printf(
			'<script type="text/plain" data-category="statistics" data-cmplz-src="%s" data-tracking-id="%s"></script>' . "\n",
			esc_url( $src ),
			esc_attr( $id )
		);
		return;
	}

	printf(
		'<script src="%s" data-tracking-id="%s"></script>' . "\n", // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- needs the data attribute and an early position.
		esc_url( $src ),
		esc_attr( $id )
	);
}
add_action( 'wp_head', 'launchpad_tracking_head', 1 );

/**
 * Tag Manager's no-JavaScript fallback, right after <body>.
 */
function launchpad_tracking_noscript() {
	$id = launchpad_tracking_id();

	// Not when consent is required: an iframe cannot wait for it.
	if ( 0 !== strpos( $id, 'GTM-' ) || launchpad_tracking_needs_consent() || is_preview() || is_customize_preview() ) {
		return;
	}

	printf(
		'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . rawurlencode( $id ) )
	);
}
add_action( 'wp_body_open', 'launchpad_tracking_noscript', 1 );
