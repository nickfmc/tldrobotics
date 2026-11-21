<?php
/**
 * Title: Technology — System Specifications
 * Slug: launchpad/tech-specs
 * Categories: text, columns
 * Inserter: no
 * Description: Eyebrow heading, intro and spec-sheet button beside a four-column grid of specification cards. The first card is the tall lead card.
 */

defined( 'ABSPATH' ) || exit;

// The tall lead card, then the rest in grid row order.
$lead  = array( 'Centimeter-Level Positioning', 'Mapping and sensor fusion establish the vehicle’s location' );
$specs = array(
	array( 'Level 4', 'Autonomous vehicle safety operations' ),
	array( 'CE-Marked Safety Chain', 'A dedicated safety controller oversees the vehicle, adding a second layer of safety' ),
	array( 'Self-Diagnostics', 'Continuously monitors the safety system' ),
	array( 'Layered Obstacle Detection', 'Volumetric LiDAR slows the vehicle, and independent safety LiDARs stop it if needed' ),
	array( 'Redundant Braking Paths', 'Built into the safety architecture' ),
	array( 'Integrated Autonomy', 'Localization, perception, planning, and safety work together' ),
	array( 'Up to 360° Perception', 'Sensors monitor the environment around the vehicle' ),
	array( '10+ Years', 'Of autonomous driving proven on public roads, factories, ports, and airports' ),
	array( 'Intelligent Path Planning', 'Evaluates conditions and determines a path' ),
	array( '35+', 'Active airport and industrial sites where autonomous vehicles are already at work' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0300100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-specs"} -->
<div class="alignfull o-section pat-tech-specs">

    <!-- wp:generateblocks/element {"uniqueId":"b0300200","tagName":"div","className":"pat-tech-specs__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,506fr) minmax(0,1568fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0300200{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,506fr) minmax(0,1568fr);row-gap:32px}@media (max-width:1319px){.gb-element-b0300200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0300200 pat-tech-specs__inner">

        <!-- wp:generateblocks/element {"uniqueId":"b0300300","tagName":"div","className":"pat-tech-specs__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-b0300300{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
        <div class="gb-element-b0300300 pat-tech-specs__copy">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Specifications</span><span class="c-eyebrow-heading__text">The Capabilities Behind Safe, Precise Fleet Automation</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:paragraph -->
            <p>Centimeter-level positioning, up to 360° perception, and redundant safety controls support precise, predictable vehicle movement. Explore the technical capabilities that make driverless operation possible across airport and industrial environments.</p>
            <!-- /wp:paragraph -->

            <!-- wp:generateblocks/element {"uniqueId":"e1900100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1900100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e1900100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e1900200","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="#">Download ADS Spec Sheet</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"b0300400","tagName":"div","className":"pat-tech-specs__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(4,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","gridAutoRows":"minmax(clamp(150px,8.833vw,212px),auto)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:499px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0300400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-auto-rows:minmax(clamp(150px,8.833vw,212px),auto);grid-template-columns:repeat(4,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:991px){.gb-element-b0300400{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:499px){.gb-element-b0300400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-b0300400 pat-tech-specs__grid">
            <!-- wp:generateblocks/element {"uniqueId":"b0300500","tagName":"div","className":"pat-tech-spec pat-tech-spec--feature"} -->
            <div class="pat-tech-spec pat-tech-spec--feature">
                <!-- wp:paragraph {"className":"pat-tech-spec__title"} -->
                <p class="pat-tech-spec__title"><?php echo esc_html( $lead[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"pat-tech-spec__text"} -->
                <p class="pat-tech-spec__text"><?php echo esc_html( $lead[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php foreach ( $specs as $spec ) : ?>
            <?php $gb = sprintf( 'b03006%02x', $n6 = ( $n6 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-spec"} -->
            <div class="pat-tech-spec">
                <!-- wp:paragraph {"className":"pat-tech-spec__title"} -->
                <p class="pat-tech-spec__title"><?php echo esc_html( $spec[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"pat-tech-spec__text"} -->
                <p class="pat-tech-spec__text"><?php echo esc_html( $spec[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
