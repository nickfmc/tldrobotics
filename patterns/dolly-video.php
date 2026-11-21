<?php
/**
 * Title: EZDolly — Video
 * Slug: launchpad/dolly-video
 * Categories: featured, text
 * Inserter: no
 * Description: Split section head (eyebrow heading left, intro right) above a wide Video block. The Video block is empty until a file is chosen.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f3200100","tagName":"div","align":"full","className":"alignfull o-section pat-product-video"} -->
<div class="alignfull o-section pat-product-video">

    <!-- wp:generateblocks/element {"uniqueId":"f3200200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,680fr) minmax(0,1060fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3200200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,680fr) minmax(0,1060fr);row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-f3200200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f3200200 pat-tech-split-head">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">Industrial Material &amp; Air Cargo Handling System</span><span class="c-eyebrow-heading__text">See EZDolly Take Cargo From Loading to Transfer</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph {"className":"pat-tech-split-head__lede is-style-subhead"} -->
        <p class="pat-tech-split-head__lede is-style-subhead">EZDolly combines automated cargo loading with driverless transport to move ULD containers and pallets between airport handling points. Watch it at work and see how connecting these tasks can reduce manual handling and free drivers from repetitive cargo runs.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:video {"className":"pat-product-video__player"} -->
    <figure class="wp-block-video pat-product-video__player"></figure>
    <!-- /wp:video -->

</div>
<!-- /wp:generateblocks/element -->
