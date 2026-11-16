<?php
/**
 * Title: Technology — News & Insights
 * Slug: launchpad/tech-news
 * Categories: query
 * Inserter: no
 * Description: Light version of the homepage News section: heading, link to the News archive and the three latest News posts (dynamic query).
 */
?>
<!-- wp:generateblocks/element {"uniqueId":"b0700100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-news"} -->
<div class="alignfull o-section pat-tech-news">

    <!-- wp:generateblocks/element {"uniqueId":"b0700200","tagName":"div","className":"pat-tech-news__head","styles":{"display":"flex","alignItems":"flex-end","flexWrap":"wrap","columnGap":"clamp(16px,1.667vw,40px)","rowGap":"clamp(16px,1.667vw,40px)"},"css":".gb-element-b0700200{align-items:flex-end;column-gap:clamp(16px,1.667vw,40px);display:flex;flex-wrap:wrap;row-gap:clamp(16px,1.667vw,40px)}"} -->
    <div class="gb-element-b0700200 pat-tech-news__head">
        <!-- wp:launchpad/eyebrow-heading -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">TLD Robotics News and Insights</span><span class="c-eyebrow-heading__text">Explore ADS Technology News and Insights</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:buttons -->
        <div class="wp-block-buttons">
            <!-- wp:button {"className":"c-btn--blue"} -->
            <div class="wp-block-button c-btn--blue"><a class="wp-block-button__link wp-element-button" href="/news/">Read More</a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:query {"queryId":41,"query":{"perPage":3,"pages":1,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":false},"className":"pat-tech-news__list"} -->
    <div class="wp-block-query pat-tech-news__list">
        <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->

            <!-- wp:generateblocks/element {"uniqueId":"b0700300","tagName":"article","className":"pat-home-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-element-b0700300{display:flex;flex-direction:column;row-gap:8px}"} -->
            <article class="gb-element-b0700300 pat-home-news-card">
                <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"685/360","scale":"cover","sizeSlug":"large"} /-->
                <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                <!-- wp:post-title {"isLink":true,"level":3} /-->
            </article>
            <!-- /wp:generateblocks/element -->

        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->

</div>
<!-- /wp:generateblocks/element -->
