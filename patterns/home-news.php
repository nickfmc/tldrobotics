<?php
/**
 * Title: Home — News & Insights
 * Slug: launchpad/home-news
 * Categories: query
 * Inserter: no
 * Description: Heading, link to the News archive and the three latest News posts (dynamic query).
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"a1000100","tagName":"div","align":"full","className":"alignfull o-section pat-home-news"} -->
<div class="alignfull o-section pat-home-news">

    <!-- wp:generateblocks/element {"uniqueId":"a1000200","tagName":"div","className":"pat-home-news__head","styles":{"display":"flex","alignItems":"flex-start","flexDirection":"column","rowGap":"20px"},"css":".gb-element-a1000200{align-items:flex-start;display:flex;flex-direction:column;row-gap:20px}"} -->
    <div class="gb-element-a1000200 pat-home-news__head">
        <!-- wp:generateblocks/element {"uniqueId":"a1000300","tagName":"div","className":"pat-home-news__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a1000300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a1000300 pat-home-news__intro">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">TLD Robotics News and Insights</span><span class="c-eyebrow-heading__text">News and Insights From the Front Line of Autonomy</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"e1100100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1100100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
        <div class="gb-element-e1100100 c-buttons pat-buttons">
            <!-- wp:generateblocks/text {"uniqueId":"e1100200","tagName":"a","htmlAttributes":{"href":"/news-insights/"},"className":"c-btn c-btn--white"} -->
            <a class="gb-text c-btn c-btn--white" href="/news-insights/">Visit Resources</a>
            <!-- /wp:generateblocks/text -->
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/query {"uniqueId":"a1000700","tagName":"div","className":"pat-home-news__list","query":{"post_type":["news"],"posts_per_page":3,"order":"DESC","orderby":"date"}} -->
    <div class="pat-home-news__list">
        <!-- wp:generateblocks/looper {"uniqueId":"a1000800","tagName":"div","className":"pat-home-news__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-looper-a1000800{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:767px){.gb-looper-a1000800{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-looper-a1000800 pat-home-news__grid">

            <!-- wp:generateblocks/loop-item {"uniqueId":"a1000900","tagName":"article","className":"pat-home-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-a1000900{display:flex;flex-direction:column;row-gap:8px}"} -->
            <article class="gb-loop-item gb-loop-item-a1000900 pat-home-news-card">
                <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"685/360","scale":"cover","sizeSlug":"large"} /-->
                <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                <!-- wp:post-title {"isLink":true,"level":3} /-->
            </article>
            <!-- /wp:generateblocks/loop-item -->

        </div>
        <!-- /wp:generateblocks/looper -->
    </div>
    <!-- /wp:generateblocks/query -->

</div>
<!-- /wp:generateblocks/element -->
