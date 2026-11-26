<?php
/**
 * Title: Use Case — Contact Module
 * Slug: launchpad/use-case-cta
 * Categories: call-to-action
 * Inserter: no
 * Description: The gradient contact module for a single use case: the heading comes from the use case's own "CTA heading" field (launchpad/use-case-copy binding), with one button to the Contact page.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f1500100","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-home-cta pat-use-case-cta"} -->
<div class="alignfull o-section o-section--flush pat-home-cta pat-use-case-cta">

    <!-- wp:generateblocks/element {"uniqueId":"f1500200","tagName":"div","className":"pat-home-cta__panel","styles":{"display":"grid","gridTemplateColumns":"minmax(0,685fr) minmax(0,1372fr)","columnGap":"clamp(24px,2.625vw,63px)","rowGap":"clamp(24px,2.625vw,63px)","alignItems":"center","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f1500200{align-items:center;column-gap:clamp(24px,2.625vw,63px);display:grid;grid-template-columns:minmax(0,685fr) minmax(0,1372fr);row-gap:clamp(24px,2.625vw,63px)}@media (max-width:991px){.gb-element-f1500200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f1500200 pat-home-cta__panel">

        <?php echo launchpad_pattern_image_block( 'cta-contact.webp', array( 'class' => 'pat-home-cta__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"f1500300","tagName":"div","className":"pat-home-cta__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-f1500300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-f1500300 pat-home-cta__body">
            <!-- wp:generateblocks/element {"uniqueId":"f1500400","tagName":"div","className":"pat-home-cta__row","styles":{"display":"flex","alignItems":"center","columnGap":"clamp(20px,2.5vw,60px)","rowGap":"clamp(20px,2.5vw,60px)","@media (max-width:991px)":{"alignItems":"flex-start","flexDirection":"column"}},"css":".gb-element-f1500400{align-items:center;column-gap:clamp(20px,2.5vw,60px);display:flex;row-gap:clamp(20px,2.5vw,60px)}@media (max-width:991px){.gb-element-f1500400{align-items:flex-start;flex-direction:column}}"} -->
            <div class="gb-element-f1500400 pat-home-cta__row">
                <!-- wp:heading {"metadata":{"bindings":{"content":{"source":"launchpad/use-case-copy","args":{"key":"cta_heading","fallback":"Contact Us"}}}},"className":"pat-use-case-cta__title"} -->
                <h2 class="wp-block-heading pat-use-case-cta__title">Contact Us</h2>
                <!-- /wp:heading -->
                <!-- wp:generateblocks/element {"uniqueId":"f1500500","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f1500500{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
                <div class="gb-element-f1500500 c-buttons pat-buttons">
                    <!-- wp:generateblocks/text {"uniqueId":"f1500600","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
                    <a class="gb-text c-btn c-btn--white" href="/contact/">Talk to Our Team</a>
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
