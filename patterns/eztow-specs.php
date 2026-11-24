<?php
/**
 * Title: EZTow — System Specifications
 * Slug: launchpad/eztow-specs
 * Categories: text, columns
 * Inserter: no
 * Description: Eyebrow heading, intro and spec-sheet button beside a four-column grid of specification cards (the first is the tall lead card), closed by a heading and text on safety.
 */

defined( 'ABSPATH' ) || exit;

// The tall lead card, then the rest in grid row order.
$lead  = array( '{{30,865 lbs|14 t}}', 'Autonomous towing capacity' );
$specs = array(
	array( '80-Volt Battery Options', 'Choose from lead-acid or lithium-ion for power that lasts a full shift on a single charge' ),
	array( '{{4,500 lbf|2,000 daN}}', 'Rated drawbar pull for towing carts and trailers' ),
	array( '{{6.3 in|160 mm}}', 'Ground clearance at the center of the wheelbase' ),
	array( '{{15 ft 7 in|4,750 mm}}', 'Turning radius in autonomous mode; {{11 ft 10 in|3,600 mm}} in manual mode' ),
	array( '{{-4 to 113 °F|-20 to +45 °C}}', 'Specified operating temperature range' ),
	array( '2-Level Hitch', 'Manual rear hitch at {{13.8 or 17.1 in|350 or 435 mm}}; automatic coupling optional' ),
	array( '2 Driving Modes', 'Autonomous and manual operation options' ),
	array( '11.2 mph', 'Maximum autonomous speed; load and route limits apply' ),
	array( '5 Navigation Inputs', 'GNSS, LiDAR, camera, odometry, radar, and inertial measurement unit' ),
	array( 'PL d', 'Engineered to PL d with full sensor redundancy' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0400100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-specs pat-product-specs"} -->
<div class="alignfull o-section pat-tech-specs pat-product-specs">

    <!-- wp:generateblocks/element {"uniqueId":"f0400200","tagName":"div","className":"pat-tech-specs__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,506fr) minmax(0,1568fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0400200{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,506fr) minmax(0,1568fr);row-gap:32px}@media (max-width:1319px){.gb-element-f0400200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0400200 pat-tech-specs__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f0400300","tagName":"div","className":"pat-tech-specs__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f0400300{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
        <div class="gb-element-f0400300 pat-tech-specs__copy">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Specifications</span><span class="c-eyebrow-heading__text">Bring Driverless Control and Electric Power and to Your Towing Operations</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:paragraph -->
            <p>EZTow is an autonomous tow tractor that uses advanced sensors to navigate complex environments with ease. Its self-driving capability is built on established safety standards and years of real-world deployment experience. Connect indoor and outdoor routes, move multiple carts or trailers in a single run, and free your team from driving the same routes day after day.</p>
            <!-- /wp:paragraph -->

            <!-- wp:generateblocks/element {"uniqueId":"f0400700","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f0400700{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-f0400700 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"f0400800","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="#">Download EZTow Spec Sheet</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"f0400400","tagName":"div","className":"pat-tech-specs__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(4,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","gridAutoRows":"minmax(clamp(150px,8.833vw,212px),auto)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:499px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0400400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-auto-rows:minmax(clamp(150px,8.833vw,212px),auto);grid-template-columns:repeat(4,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:991px){.gb-element-f0400400{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:499px){.gb-element-f0400400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f0400400 pat-tech-specs__grid">
            <!-- wp:generateblocks/element {"uniqueId":"f0400500","tagName":"div","className":"pat-tech-spec pat-tech-spec--feature"} -->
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
            <?php $gb = sprintf( 'f04006%02x', $i + 1 ); ?>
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

        <!-- wp:generateblocks/element {"uniqueId":"f0400900","tagName":"div","className":"pat-product-specs__safety","styles":{"display":"grid","gridColumn":"2","gridTemplateColumns":"minmax(0,500fr) minmax(0,1041fr)","columnGap":"32px","rowGap":"16px","alignItems":"start","@media (max-width:1319px)":{"gridColumn":"auto"},"@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0400900{align-items:start;column-gap:32px;display:grid;grid-column:2;grid-template-columns:minmax(0,500fr) minmax(0,1041fr);row-gap:16px}@media (max-width:1319px){.gb-element-f0400900{grid-column:auto}}@media (max-width:991px){.gb-element-f0400900{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f0400900 pat-product-specs__safety">
            <!-- wp:heading {"level":3,"className":"pat-product-specs__safety-title"} -->
            <h3 class="wp-block-heading pat-product-specs__safety-title">The Self-Driving Tow Tractor With Safety Built In</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Automated towing needs to adapt to shared spaces where people and vehicles are constantly moving. EZTow combines LiDAR sensing, a dedicated safety controller, emergency stops, and audible and visual signals to support safe operation in mixed traffic. Documented limits for load, speed, weather, and visibility give your team clear requirements for planning routes and managing daily workflows.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
