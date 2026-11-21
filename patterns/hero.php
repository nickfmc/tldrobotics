<?php
/**
 * Title: Hero — Full-width with heading and CTA
 * Slug: launchpad/hero
 * Categories: featured, text
 * Description: Full-width hero band. One element: the section itself narrows its copy to 760px (no inner wrapper).
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"d0500100","tagName":"div","align":"full","className":"alignfull o-section pat-hero"} -->
<div class="alignfull o-section pat-hero">

    <!-- wp:heading {"level":1,"textAlign":"center","className":"grid-narrow","style":{"typography":{"fontSize":"var:preset|font-size|xxl"}}} -->
    <h1 class="wp-block-heading has-text-align-center grid-narrow" style="font-size:var(--wp--preset--font-size--heading-1)">Your Compelling Headline Here</h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","className":"grid-narrow"} -->
    <p class="has-text-align-center grid-narrow">A brief description that supports the headline and motivates the visitor to take action. Keep it concise and benefit-focused.</p>
    <!-- /wp:paragraph -->

    <!-- wp:generateblocks/element {"uniqueId":"e0600100","tagName":"div","className":"c-buttons pat-buttons grid-narrow","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","justifyContent":"center","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0600100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;justify-content:center;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
    <div class="gb-element-e0600100 c-buttons pat-buttons grid-narrow">
        <!-- wp:generateblocks/text {"uniqueId":"e0600200","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--blue"} -->
        <a class="gb-text c-btn c-btn--blue" href="#">Get Started</a>
        <!-- /wp:generateblocks/text -->
        <!-- wp:generateblocks/text {"uniqueId":"e0600300","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--outline"} -->
        <a class="gb-text c-btn c-btn--outline" href="#">Learn More</a>
        <!-- /wp:generateblocks/text -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
