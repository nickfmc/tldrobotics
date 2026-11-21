<?php
/**
 * Title: EZDolly — News & Insights
 * Slug: launchpad/dolly-news
 * Categories: query
 * Inserter: no
 * Description: Light version of the homepage News section: heading, link to the News archive and the three latest News posts (dynamic query).
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f3a00100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-news"} -->
<div class="alignfull o-section pat-tech-news">

    <!-- wp:generateblocks/element {"uniqueId":"f3a00200","tagName":"div","className":"pat-tech-news__head","styles":{"display":"flex","alignItems":"flex-end","flexWrap":"wrap","columnGap":"clamp(16px,1.667vw,40px)","rowGap":"clamp(16px,1.667vw,40px)"},"css":".gb-element-f3a00200{align-items:flex-end;column-gap:clamp(16px,1.667vw,40px);display:flex;flex-wrap:wrap;row-gap:clamp(16px,1.667vw,40px)}"} -->
    <div class="gb-element-f3a00200 pat-tech-news__head">
        <!-- wp:launchpad/eyebrow-heading -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">TLD Robotics News and Insights</span><span class="c-eyebrow-heading__text">See What’s Making Headlines at TLD Robotics</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:generateblocks/element {"uniqueId":"f3b00100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f3b00100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
        <div class="gb-element-f3b00100 c-buttons pat-buttons">
            <!-- wp:generateblocks/text {"uniqueId":"f3b00200","tagName":"a","htmlAttributes":{"href":"/news-insights/"},"className":"c-btn c-btn--white"} -->
            <a class="gb-text c-btn c-btn--white" href="/news-insights/">Read More</a>
            <!-- /wp:generateblocks/text -->
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/query {"uniqueId":"f3a00700","tagName":"div","className":"pat-tech-news__list","query":{"post_type":["news"],"posts_per_page":3,"order":"DESC","orderby":"date"}} -->
    <div class="pat-tech-news__list">
        <!-- wp:generateblocks/looper {"uniqueId":"f3a00800","tagName":"div","className":"pat-tech-news__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-looper-f3a00800{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:767px){.gb-looper-f3a00800{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-looper-f3a00800 pat-tech-news__grid">

            <!-- wp:generateblocks/loop-item {"uniqueId":"f3a00900","tagName":"article","className":"pat-home-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-f3a00900{display:flex;flex-direction:column;row-gap:8px}"} -->
            <article class="gb-loop-item gb-loop-item-f3a00900 pat-home-news-card">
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
