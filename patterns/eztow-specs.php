<?php
/**
 * Title: EZTow — System Specifications
 * Slug: launchpad/eztow-specs
 * Categories: text, columns
 * Inserter: no
 * Description: Eyebrow heading beside the intro and spec-sheet button, a specification table in groups (specification, value, details), closed by a heading and text on safety.
 */

defined( 'ABSPATH' ) || exit;

// Group title => rows of specification, value, details.
$groups = array(
	'Capacity & Towing' => array(
		array( 'Towing capacity', '{{30,865 lbs|14 t}}', 'Autonomous towing capacity' ),
		array( 'Drawbar pull', '{{4,500 lbf|2,000 daN}}', 'Rated drawbar pull for towing carts and trailers' ),
		array( 'Hitch', '2-Level Hitch', 'Manual rear hitch at {{13.8 or 17.1 in|350 or 435 mm}}; automatic coupling optional' ),
	),
	'Movement & Size' => array(
		array( 'Turning radius', '{{15 ft 7 in|4,750 mm}}', 'Turning radius in autonomous mode; {{11 ft 10 in|3,600 mm}} in manual mode' ),
		array( 'Top speed', '11.2 mph', 'Maximum autonomous speed; load and route limits apply' ),
		array( 'Ground clearance', '{{6.3 in|160 mm}}', 'Ground clearance at the center of the wheelbase' ),
	),
	'Sensing & Safety' => array(
		array( 'Navigation', '5 Navigation Inputs', 'GNSS, LiDAR, camera, odometry, radar, and inertial measurement unit' ),
		array( 'Safety', 'PL d', 'Engineered to PL d with full sensor redundancy' ),
		array( 'Driving modes', '2 Driving Modes', 'Autonomous and manual operation options' ),
	),
	'Power & Environment' => array(
		array( 'Battery', '80-Volt Battery Options', 'Choose from lead-acid or lithium-ion for power that lasts a full shift on a single charge' ),
		array( 'Operating temperature', '{{-4 to 113 °F|-20 to +45 °C}}', 'Specified operating temperature range' ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0400100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-specs pat-product-specs"} -->
<div class="alignfull o-section pat-tech-specs pat-product-specs">

    <!-- wp:generateblocks/element {"uniqueId":"f0400200","tagName":"div","className":"pat-product-specs__inner","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(32px,2.667vw,64px)"},"css":".gb-element-f0400200{display:flex;flex-direction:column;row-gap:clamp(32px,2.667vw,64px)}"} -->
    <div class="gb-element-f0400200 pat-product-specs__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f0400300","tagName":"div","className":"pat-product-specs__head","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(32px,4vw,96px)","rowGap":"20px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0400300{align-items:start;column-gap:clamp(32px,4vw,96px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:20px}@media (max-width:991px){.gb-element-f0400300{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f0400300 pat-product-specs__head">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Specifications</span><span class="c-eyebrow-heading__text">Bring Driverless Control and Electric Power and to Your Towing Operations</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:generateblocks/element {"uniqueId":"f0400310","tagName":"div","className":"pat-product-specs__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f0400310{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
            <div class="gb-element-f0400310 pat-product-specs__intro">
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
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_spec_table( $groups, 'f0400a' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"f0400900","tagName":"div","className":"pat-product-specs__safety","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(32px,4vw,96px)","rowGap":"16px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0400900{align-items:start;column-gap:clamp(32px,4vw,96px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:16px}@media (max-width:991px){.gb-element-f0400900{grid-template-columns:minmax(0,1fr)}}"} -->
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
