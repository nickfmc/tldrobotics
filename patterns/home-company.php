<?php
/**
 * Title: Home — Company
 * Slug: launchpad/home-company
 * Categories: columns
 * Inserter: no
 * Description: Company copy and button beside two images, over the world map.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"a0900100","tagName":"div","align":"full","className":"alignfull o-section pat-home-company"} -->
<div class="alignfull o-section pat-home-company">

    <!-- wp:generateblocks/element {"uniqueId":"a0900200","tagName":"div","className":"pat-home-company__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1003fr) minmax(0,1043fr)","columnGap":"clamp(32px,3.083vw,74px)","rowGap":"clamp(32px,3.083vw,74px)","alignItems":"center","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0900200{align-items:center;column-gap:clamp(32px,3.083vw,74px);display:grid;grid-template-columns:minmax(0,1003fr) minmax(0,1043fr);row-gap:clamp(32px,3.083vw,74px)}@media (max-width:991px){.gb-element-a0900200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0900200 pat-home-company__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0900300","tagName":"div","className":"pat-home-company__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0900300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a0900300 pat-home-company__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">About TLD Robotics</span><span class="c-eyebrow-heading__text">Autonomous Towing and Cargo Handling: From Proof of Concept To Proven at Scale</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p>TLD Robotics, a division of TLD, builds fully driverless ground support equipment and fleet-management technology for airports and industrial sites. We bring together proven autonomy and decades of manufacturing and global service, so one accountable partner owns the vehicle, the technology, the deployment, and the support that follows. Today, our vehicles run at more than 35 active sites across four continents, moving materials safely, reliably, and at scale.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"e0800100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0800100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e0800100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e0800200","tagName":"a","htmlAttributes":{"href":"/about-us/"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="/about-us/">Get to Know Us</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"a0900400","tagName":"div","className":"pat-home-company__media","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:1200px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0900400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:1200px){.gb-element-a0900400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-a0900400 pat-home-company__media">
            <?php echo launchpad_pattern_image_block( 'company-1.webp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php echo launchpad_pattern_image_block( 'company-2.webp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
