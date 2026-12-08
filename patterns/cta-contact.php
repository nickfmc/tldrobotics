<?php
/**
 * Title: CTA — Contact module
 * Slug: launchpad/cta-contact
 * Categories: call-to-action
 * Description: Image left, heading + text + two buttons right. Used on News archive and single (wireframe placeholder copy).
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"d0300100","tagName":"div","align":"wide","className":"alignwide c-cta-contact pat-cta-contact"} -->
<div class="alignwide c-cta-contact pat-cta-contact">

    <!-- wp:generateblocks/element {"uniqueId":"d0300200","tagName":"div","align":"wide","className":"alignwide c-cta-contact__inner pat-cta-contact__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,33.33fr) minmax(0,66.66fr)","columnGap":"0","rowGap":"var(--wp--style--block-gap,1.5rem)","alignItems":"center","@media (max-width:781px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-d0300200{align-items:center;column-gap:0;display:grid;grid-template-columns:minmax(0,33.33fr) minmax(0,66.66fr);row-gap:var(--wp--style--block-gap,1.5rem)}@media (max-width:781px){.gb-element-d0300200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-d0300200 alignwide c-cta-contact__inner pat-cta-contact__inner">

        <!-- wp:generateblocks/element {"uniqueId":"d0300300","tagName":"div","className":"c-cta-contact__media pat-cta-contact__media","styles":{"alignSelf":"center"},"css":".gb-element-d0300300{align-self:center}"} -->
        <div class="gb-element-d0300300 c-cta-contact__media pat-cta-contact__media">
            <!-- wp:image {"sizeSlug":"large"} -->
            <figure class="wp-block-image size-large"><img alt=""/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"d0300400","tagName":"div","className":"c-cta-contact__body pat-cta-contact__body","styles":{"paddingTop":"var(--wp--preset--spacing--6)","paddingRight":"var(--wp--preset--spacing--6)","paddingBottom":"var(--wp--preset--spacing--6)","paddingLeft":"var(--wp--preset--spacing--6)","alignSelf":"center"},"css":".gb-element-d0300400{align-self:center;padding-bottom:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--6);padding-right:var(--wp--preset--spacing--6);padding-top:var(--wp--preset--spacing--6)}"} -->
        <div class="gb-element-d0300400 c-cta-contact__body pat-cta-contact__body">
            <!-- wp:heading {"level":2,"className":"c-cta-contact__title"} -->
            <h2 class="wp-block-heading c-cta-contact__title">Talk to the TLD Robotics team</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit massa aliquam. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices.</p>
            <!-- /wp:paragraph -->

            <!-- wp:generateblocks/element {"uniqueId":"e0500100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0500100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e0500100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e0500200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--blue"} -->
                <a class="gb-text c-btn c-btn--blue" href="/contact/">Contact Us</a>
                <!-- /wp:generateblocks/text -->
                <!-- wp:generateblocks/text {"uniqueId":"e0500300","tagName":"a","htmlAttributes":{"href":"/success-stories/"},"className":"c-btn c-btn--outline"} -->
                <a class="gb-text c-btn c-btn--outline" href="/success-stories/">See Success Stories</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
