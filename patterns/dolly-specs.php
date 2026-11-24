<?php
/**
 * Title: EZDolly — System Specifications
 * Slug: launchpad/dolly-specs
 * Categories: text, columns
 * Inserter: no
 * Description: Eyebrow heading, intro and spec-sheet button beside a four-column grid of specification cards (the first is the tall lead card), closed by a heading and text on complex cargo operations.
 */

defined( 'ABSPATH' ) || exit;

// The tall lead card, then the rest in grid row order.
$lead  = array( '{{15,432 lbs|7 t}}', 'Maximum load capacity' );
$specs = array(
	array( 'Zero-Meter', 'Turning radius with up to 360° maneuverability' ),
	array( 'cm-Level', 'Positioning and vehicle localization using multi-sensor fusion' ),
	array( 'Fail-Safe', 'Obstacle detection and fail-safe braking' ),
	array( '11,020-Pound', 'Rating for ULD/pallet locks' ),
	array( '{{9.3 mph|15 kph}}', 'Maximum speed for moving cargo between transfer points' ),
	array( 'API Integration', 'EZFleet telemetry and operations system connectivity' ),
	array( '{{96 x 125 in|2,438 x 3,175 mm}}', 'Load space for standard ULDs and pallets' ),
	array( 'iBS Li-ion', 'All-electric powertrain with automatic charging' ),
	array( 'Two-Way Transfer', 'Automated conveyance moves ULDs and pallets on and off the dolly' ),
	array( '{{19 ft 0 in|5,800 mm}}', 'Overall length; {{8 ft 2 in|2,500 mm}} wide and {{10 ft 6 in|3,200 mm}} high' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3400100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-specs pat-product-specs"} -->
<div class="alignfull o-section pat-tech-specs pat-product-specs">

    <!-- wp:generateblocks/element {"uniqueId":"f3400200","tagName":"div","className":"pat-tech-specs__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,506fr) minmax(0,1568fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3400200{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,506fr) minmax(0,1568fr);row-gap:32px}@media (max-width:1319px){.gb-element-f3400200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f3400200 pat-tech-specs__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f3400300","tagName":"div","className":"pat-tech-specs__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f3400300{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
        <div class="gb-element-f3400300 pat-tech-specs__copy">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Specifications</span><span class="c-eyebrow-heading__text">Put Capacity, Precision, and Power To Work</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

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

        <!-- wp:generateblocks/element {"uniqueId":"f3400400","tagName":"div","className":"pat-tech-specs__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(4,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","gridAutoRows":"minmax(clamp(150px,8.833vw,212px),auto)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:499px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3400400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-auto-rows:minmax(clamp(150px,8.833vw,212px),auto);grid-template-columns:repeat(4,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:991px){.gb-element-f3400400{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:499px){.gb-element-f3400400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f3400400 pat-tech-specs__grid">
            <!-- wp:generateblocks/element {"uniqueId":"f3400500","tagName":"div","className":"pat-tech-spec pat-tech-spec--feature"} -->
            <div class="pat-tech-spec pat-tech-spec--feature">
                <!-- wp:paragraph {"className":"pat-tech-spec__title"} -->
                <p class="pat-tech-spec__title"><?php echo launchpad_unit_text( $lead[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"pat-tech-spec__text"} -->
                <p class="pat-tech-spec__text"><?php echo launchpad_unit_text( $lead[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php foreach ( $specs as $i => $spec ) : ?>
            <?php $gb = sprintf( 'f34006%02x', $i + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-spec"} -->
            <div class="pat-tech-spec">
                <!-- wp:paragraph {"className":"pat-tech-spec__title"} -->
                <p class="pat-tech-spec__title"><?php echo launchpad_unit_text( $spec[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"pat-tech-spec__text"} -->
                <p class="pat-tech-spec__text"><?php echo launchpad_unit_text( $spec[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"f3400900","tagName":"div","className":"pat-product-specs__safety","styles":{"display":"grid","gridColumn":"2","gridTemplateColumns":"minmax(0,500fr) minmax(0,1041fr)","columnGap":"32px","rowGap":"16px","alignItems":"start","@media (max-width:1319px)":{"gridColumn":"auto"},"@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3400900{align-items:start;column-gap:32px;display:grid;grid-column:2;grid-template-columns:minmax(0,500fr) minmax(0,1041fr);row-gap:16px}@media (max-width:1319px){.gb-element-f3400900{grid-column:auto}}@media (max-width:991px){.gb-element-f3400900{grid-template-columns:minmax(0,1fr)}}"} -->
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
