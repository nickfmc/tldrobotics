<?php
/**
 * Title: Section — Text + Image Bleeding Right
 * Slug: launchpad/section-split-bleed
 * Categories: featured, columns
 * Description: Full-width section. Copy starts on the content column's left edge; the image runs to the right edge of the viewport.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"d0900100","tagName":"div","align":"full","className":"alignfull o-section pat-section-split-bleed"} -->
<div class="alignfull o-section pat-section-split-bleed">

    <!-- wp:generateblocks/element {"uniqueId":"d0900200","tagName":"div","className":"bleed-right c-split-bleed pat-split-bleed","styles":{"display":"grid","gridTemplateColumns":"minmax(0,45fr) minmax(0,55fr)","columnGap":"var(--wp--preset--spacing--16)","rowGap":"var(--wp--style--block-gap,1.5rem)","alignItems":"center","@media (max-width:781px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-d0900200{align-items:center;column-gap:var(--wp--preset--spacing--16);display:grid;grid-template-columns:minmax(0,45fr) minmax(0,55fr);row-gap:var(--wp--style--block-gap,1.5rem)}@media (max-width:781px){.gb-element-d0900200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-d0900200 bleed-right c-split-bleed pat-split-bleed">

        <!-- wp:generateblocks/element {"uniqueId":"d0900300","tagName":"div","className":"pat-section-split-bleed__col","styles":{"alignSelf":"center"},"css":".gb-element-d0900300{align-self:center}"} -->
        <div class="gb-element-d0900300 pat-section-split-bleed__col">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">Section heading goes here</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p>Supporting copy stays aligned to the content column while the image fills the space out to the edge of the screen.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"e1400100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1400100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e1400100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e1400200","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--blue"} -->
                <a class="gb-text c-btn c-btn--blue" href="#">Learn More</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"d0900400","tagName":"div","className":"pat-section-split-bleed__col-2","styles":{"alignSelf":"center"},"css":".gb-element-d0900400{align-self:center}"} -->
        <div class="gb-element-d0900400 pat-section-split-bleed__col-2">
            <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
            <figure class="wp-block-image size-large"><img src="" alt="Describe the image"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
