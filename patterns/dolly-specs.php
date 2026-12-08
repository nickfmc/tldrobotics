<?php
/**
 * Title: EZDolly — System Specifications
 * Slug: launchpad/dolly-specs
 * Categories: text, columns
 * Inserter: no
 * Description: Eyebrow heading beside the intro and spec-sheet button, a specification table in groups (specification, value, details), closed by a heading and text on complex cargo operations.
 */

defined( 'ABSPATH' ) || exit;

// Group title => rows of specification, value, details.
$groups = array(
	'Capacity & Load' => array(
		array( 'Load capacity', '{{15,432 lbs|7 t}}', 'Maximum load capacity' ),
		array( 'Lock rating', '11,020-Pound', 'Rating for ULD/pallet locks' ),
		array( 'Load space', '{{96 x 125 in|2,438 x 3,175 mm}}', 'Load space for standard ULDs and pallets' ),
		array( 'Load transfer', 'Two-Way Transfer', 'Automated conveyance moves ULDs and pallets on and off the dolly' ),
	),
	'Movement & Size' => array(
		array( 'Turning radius', 'Zero-Meter', 'Turning radius with up to 360° maneuverability' ),
		array( 'Top speed', '{{9.3 mph|15 kph}}', 'Maximum speed for moving cargo between transfer points' ),
		array( 'Dimensions', '{{19 ft 0 in|5,800 mm}}', 'Overall length; {{8 ft 2 in|2,500 mm}} wide and {{10 ft 6 in|3,200 mm}} high' ),
	),
	'Sensing & Safety' => array(
		array( 'Positioning', 'cm-Level', 'Positioning and vehicle localization using multi-sensor fusion' ),
		array( 'Safety', 'Fail-Safe', 'Obstacle detection and fail-safe braking' ),
	),
	'Power & Systems' => array(
		array( 'Powertrain', 'iBS Li-ion', 'All-electric powertrain with automatic charging' ),
		array( 'Integration', 'API Integration', 'EZFleet telemetry and operations system connectivity' ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3400100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-specs pat-product-specs"} -->
<div class="alignfull o-section pat-tech-specs pat-product-specs">

    <!-- wp:generateblocks/element {"uniqueId":"f3400200","tagName":"div","className":"pat-product-specs__inner","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(32px,2.667vw,64px)"},"css":".gb-element-f3400200{display:flex;flex-direction:column;row-gap:clamp(32px,2.667vw,64px)}"} -->
    <div class="gb-element-f3400200 pat-product-specs__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f3400300","tagName":"div","className":"pat-product-specs__head","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(32px,4vw,96px)","rowGap":"20px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3400300{align-items:start;column-gap:clamp(32px,4vw,96px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:20px}@media (max-width:991px){.gb-element-f3400300{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f3400300 pat-product-specs__head">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Specifications</span><span class="c-eyebrow-heading__text">Put Capacity, Precision, and Power To Work</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:generateblocks/element {"uniqueId":"f3400310","tagName":"div","className":"pat-product-specs__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f3400310{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
            <div class="gb-element-f3400310 pat-product-specs__intro">
                <!-- wp:paragraph -->
                <p>EZDolly combines driverless transport, powered load transfer, and fleet control in one all-electric vehicle. It helps your team handle different cargo types, work within confined loading areas, and complete more transfers with less manual handling and downtime.</p>
                <!-- /wp:paragraph -->

                <!-- wp:generateblocks/element {"uniqueId":"f3400700","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f3400700{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
                <div class="gb-element-f3400700 c-buttons pat-buttons">
                    <!-- wp:generateblocks/text {"uniqueId":"f3400800","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--white"} -->
                    <a class="gb-text c-btn c-btn--white" href="#">Download Spec Sheet</a>
                    <!-- /wp:generateblocks/text -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_spec_table( $groups, 'f3400a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"f3400900","tagName":"div","className":"pat-product-specs__safety","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(32px,4vw,96px)","rowGap":"16px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3400900{align-items:start;column-gap:clamp(32px,4vw,96px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:16px}@media (max-width:991px){.gb-element-f3400900{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f3400900 pat-product-specs__safety">
            <!-- wp:heading {"level":3,"className":"pat-product-specs__safety-title"} -->
            <h3 class="wp-block-heading pat-product-specs__safety-title">Built for Complex, High-Volume Cargo Operations</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">EZDolly is designed around the load, the route, and the work at each end. Vehicle capacity, maneuverability, load restraint, and powered transfer come together with fleet control so your team can coordinate a complete cargo movement, from dispatch through the handoff.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
