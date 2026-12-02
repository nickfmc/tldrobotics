<?php
/**
 * US / Metric unit toggle.
 *
 * Rendered in the desktop header (nav-main.php) and the mobile menu
 * (nav-mobile.php). Behaviour: src/js/modules/unit-toggle.js.
 *
 * Args: 'label' (bool) — show a visible "Units" label before the switch.
 */

defined( 'ABSPATH' ) || exit;

$show_label = ! empty( $args['label'] );
?>
<div class="c-unit-toggle" role="group" aria-label="<?php esc_attr_e( 'Measurement units', 'launchpad' ); ?>">
	<?php if ( $show_label ) : ?>
		<span class="c-unit-toggle__label" aria-hidden="true"><?php esc_html_e( 'Units', 'launchpad' ); ?></span>
	<?php endif; ?>
	<span class="c-unit-toggle__options">
		<button type="button" class="c-unit-toggle__option" data-unit="us" aria-pressed="true" data-tip="<?php esc_attr_e( 'Specifications will be converted to US units sitewide', 'launchpad' ); ?>" data-tip-on="<?php esc_attr_e( 'Specifications are shown in US units sitewide', 'launchpad' ); ?>" aria-description="<?php esc_attr_e( 'Specifications will be converted to US units sitewide', 'launchpad' ); ?>"><?php esc_html_e( 'US', 'launchpad' ); ?></button>
		<button type="button" class="c-unit-toggle__option" data-unit="metric" aria-pressed="false" data-tip="<?php esc_attr_e( 'Specifications will be converted to metric units sitewide', 'launchpad' ); ?>" data-tip-on="<?php esc_attr_e( 'Specifications are shown in metric units sitewide', 'launchpad' ); ?>" aria-description="<?php esc_attr_e( 'Specifications will be converted to metric units sitewide', 'launchpad' ); ?>"><?php esc_html_e( 'Metric', 'launchpad' ); ?></button>
	</span>
</div>
