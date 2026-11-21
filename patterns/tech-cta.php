<?php
/**
 * Title: Technology — Contact Module
 * Slug: launchpad/tech-cta
 * Categories: call-to-action
 * Inserter: no
 * Description: The homepage contact module (image, heading, text, two buttons) with the Technology page copy. Straddles the dark and light sections.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"b0500100","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-home-cta"} -->
<div class="alignfull o-section o-section--flush pat-home-cta">

    <!-- wp:generateblocks/element {"uniqueId":"b0500200","tagName":"div","className":"pat-home-cta__panel","styles":{"display":"grid","gridTemplateColumns":"minmax(0,685fr) minmax(0,1372fr)","columnGap":"clamp(24px,2.625vw,63px)","rowGap":"clamp(24px,2.625vw,63px)","alignItems":"center","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0500200{align-items:center;column-gap:clamp(24px,2.625vw,63px);display:grid;grid-template-columns:minmax(0,685fr) minmax(0,1372fr);row-gap:clamp(24px,2.625vw,63px)}@media (max-width:991px){.gb-element-b0500200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0500200 pat-home-cta__panel">

        <?php echo launchpad_pattern_image_block( 'technology/ezfleet-cta.webp', array( 'class' => 'pat-home-cta__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"b0500300","tagName":"div","className":"pat-home-cta__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-b0500300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-b0500300 pat-home-cta__body">
            <!-- wp:heading {"level":2,"className":"pat-home-cta__title"} -->
            <h2 class="wp-block-heading pat-home-cta__title">Want More Control Over Your Driverless Fleet?</h2>
            <!-- /wp:heading -->

            <!-- wp:generateblocks/element {"uniqueId":"b0500400","tagName":"div","className":"pat-home-cta__row","styles":{"display":"flex","alignItems":"center","columnGap":"clamp(20px,2.5vw,60px)","rowGap":"clamp(20px,2.5vw,60px)","@media (max-width:991px)":{"alignItems":"flex-start","flexDirection":"column"}},"css":".gb-element-b0500400{align-items:center;column-gap:clamp(20px,2.5vw,60px);display:flex;row-gap:clamp(20px,2.5vw,60px)}@media (max-width:991px){.gb-element-b0500400{align-items:flex-start;flex-direction:column}}"} -->
            <div class="gb-element-b0500400 pat-home-cta__row">
                <!-- wp:paragraph -->
                <p>Talk with our team about the vehicles you need to manage and how work gets assigned across your operation. We’ll show you how our ADS technology, including EZFleet, can support your specific site needs, and discuss integrations to the systems your team already uses.</p>
                <!-- /wp:paragraph -->
                <!-- wp:generateblocks/element {"uniqueId":"e1500100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1500100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
                <div class="gb-element-e1500100 c-buttons pat-buttons">
                    <!-- wp:generateblocks/text {"uniqueId":"e1500200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
                    <a class="gb-text c-btn c-btn--white" href="/contact/">Contact Us</a>
                    <!-- /wp:generateblocks/text -->
                    <!-- wp:generateblocks/text {"uniqueId":"e1500300","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--outline-light"} -->
                    <a class="gb-text c-btn c-btn--outline-light" href="#">Learn More</a>
                    <!-- /wp:generateblocks/text -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
