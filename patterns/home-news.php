<?php
/**
 * Title: Home — News & Insights
 * Slug: launchpad/home-news
 * Categories: query
 * Inserter: no
 * Description: Heading, link to the News archive and the three latest News posts (dynamic query).
 */
?>
<!-- wp:generateblocks/element {"uniqueId":"a1000100","tagName":"div","align":"full","className":"alignfull o-section pat-home-news"} -->
<div class="alignfull o-section pat-home-news">

    <!-- wp:generateblocks/element {"uniqueId":"a1000200","tagName":"div","className":"pat-home-news__head","styles":{"display":"flex","alignItems":"flex-end","flexWrap":"wrap","columnGap":"clamp(16px,1.667vw,40px)","rowGap":"clamp(16px,1.667vw,40px)"},"css":".gb-element-a1000200{align-items:flex-end;column-gap:clamp(16px,1.667vw,40px);display:flex;flex-wrap:wrap;row-gap:clamp(16px,1.667vw,40px)}"} -->
    <div class="gb-element-a1000200 pat-home-news__head">
        <!-- wp:generateblocks/element {"uniqueId":"a1000300","tagName":"div","className":"pat-home-news__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a1000300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a1000300 pat-home-news__intro">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">Latest TLD Robotics News &amp; Insights</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:buttons -->
        <div class="wp-block-buttons">
            <!-- wp:button {"className":"c-btn--white-blue"} -->
            <div class="wp-block-button c-btn--white-blue"><a class="wp-block-button__link wp-element-button" href="/news/">View All News &amp; Insights</a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":1,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":false},"className":"pat-home-news__list"} -->
    <div class="wp-block-query pat-home-news__list">
        <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->

            <!-- wp:generateblocks/element {"uniqueId":"a1000400","tagName":"article","className":"pat-home-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-element-a1000400{display:flex;flex-direction:column;row-gap:8px}"} -->
            <article class="gb-element-a1000400 pat-home-news-card">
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
