<?php
/**
 * Title: About — News & Insights
 * Slug: launchpad/about-news
 * Categories: query
 * Inserter: no
 * Description: Light News section with the heading stacked above its button, then the three latest News posts (dynamic query).
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"c0500100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-news pat-about-news"} -->
<div class="alignfull o-section pat-tech-news pat-about-news">

    <!-- wp:generateblocks/element {"uniqueId":"c0500200","tagName":"div","className":"pat-tech-news__head pat-about-news__head","styles":{"display":"flex","flexDirection":"column","alignItems":"flex-start","rowGap":"20px"},"css":".gb-element-c0500200{align-items:flex-start;display:flex;flex-direction:column;row-gap:20px}"} -->
    <div class="gb-element-c0500200 pat-tech-news__head pat-about-news__head">
        <!-- wp:launchpad/eyebrow-heading -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">TLD Robotics News and Insights</span><span class="c-eyebrow-heading__text">See What’s Making Headlines at TLD Robotics</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:generateblocks/element {"uniqueId":"e0300100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0300100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
        <div class="gb-element-e0300100 c-buttons pat-buttons">
            <!-- wp:generateblocks/text {"uniqueId":"e0300200","tagName":"a","htmlAttributes":{"href":"/news-insights/"},"className":"c-btn c-btn--blue"} -->
            <a class="gb-text c-btn c-btn--blue" href="/news-insights/">Read More</a>
            <!-- /wp:generateblocks/text -->
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/query {"uniqueId":"c0500700","tagName":"div","className":"pat-tech-news__list","query":{"post_type":["news"],"posts_per_page":3,"order":"DESC","orderby":"date"}} -->
    <div class="pat-tech-news__list">
        <!-- wp:generateblocks/looper {"uniqueId":"c0500800","tagName":"div","className":"pat-tech-news__grid pat-about-news__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-looper-c0500800{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:767px){.gb-looper-c0500800{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-looper-c0500800 pat-tech-news__grid pat-about-news__grid">

            <!-- wp:generateblocks/loop-item {"uniqueId":"c0500900","tagName":"article","className":"pat-home-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-c0500900{display:flex;flex-direction:column;row-gap:8px}"} -->
            <article class="gb-loop-item gb-loop-item-c0500900 pat-home-news-card">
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
