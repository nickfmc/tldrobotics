<?php
/**
 * Title: News — Archive layout
 * Slug: launchpad/news-archive
 * Inserter: no
 * Description: Shared body for the News archive and News Category templates: dark hero (intro, category filters, featured post), 3-column card grid with pagination (GenerateBlocks Query, Looper and Loop Item), contact module and Use Cases / About promos.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"d0600100","tagName":"div","align":"full","className":"alignfull c-brand c-news-archive pat-news-archive"} -->
<div class="alignfull c-brand c-news-archive pat-news-archive">

    <!-- wp:generateblocks/element {"uniqueId":"d0600200","tagName":"div","align":"full","className":"alignfull o-section c-news-hero pat-news-hero"} -->
    <div class="alignfull o-section c-news-hero pat-news-hero">

        <!-- wp:generateblocks/element {"uniqueId":"d0600300","tagName":"div","className":"c-news-hero__inner pat-news-hero__inner"} -->
        <div class="c-news-hero__inner pat-news-hero__inner">

            <!-- wp:generateblocks/element {"uniqueId":"d0600400","tagName":"div","className":"c-news-hero__intro pat-news-hero__intro"} -->
            <div class="c-news-hero__intro pat-news-hero__intro">
                <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
                <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">All the latest from TLD Robotics</span><span class="c-eyebrow-heading__text">Driverless Towing News &amp; Insights</span></h1>
                <!-- /wp:launchpad/eyebrow-heading -->

                <!-- wp:paragraph {"className":"c-news-hero__lede"} -->
                <p class="c-news-hero__lede">All the latest from TLD Robotics: your trusted source for driverless towing news and insights. Check out the newest advancements in autonomous tug tractors, cargo and material handling technology, and more.</p>
                <!-- /wp:paragraph -->

                <!-- wp:generateblocks/element {"uniqueId":"d0600500","tagName":"div","className":"c-news-filters pat-news-filters"} -->
                <div class="c-news-filters pat-news-filters">
                    <!-- wp:heading {"className":"c-news-filters__title"} -->
                    <h2 class="wp-block-heading c-news-filters__title">Filter Categories</h2>
                    <!-- /wp:heading -->
                    <!-- wp:categories {"taxonomy":"news-category","showEmpty":true,"className":"c-news-filters__list"} /-->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->

            <!-- wp:generateblocks/query {"uniqueId":"d0601000","tagName":"div","className":"c-news-featured pat-news-featured","query":{"post_type":["news"],"posts_per_page":1,"order":"DESC","orderby":"date","newsFeatured":true}} -->
            <div class="c-news-featured pat-news-featured">
                <!-- wp:generateblocks/looper {"uniqueId":"d0601100","tagName":"div","className":"pat-news-featured__loop"} -->
                <div class="pat-news-featured__loop">
                    <!-- wp:generateblocks/loop-item {"uniqueId":"d0600600","tagName":"article","className":"c-news-featured__card pat-news-featured__card"} -->
                    <article class="gb-loop-item c-news-featured__card pat-news-featured__card">
                        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"725/480","scale":"cover","sizeSlug":"large","className":"c-news-featured__media"} /-->
                        <!-- wp:generateblocks/element {"uniqueId":"d0600700","tagName":"div","className":"c-news-featured__body pat-news-featured__body"} -->
                        <div class="c-news-featured__body pat-news-featured__body">
                            <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                            <!-- wp:post-title {"isLink":true,"level":2} /-->
                            <!-- wp:post-excerpt {"excerptLength":32} /-->
                            <!-- wp:read-more {"content":"Read More"} /-->
                        </div>
                        <!-- /wp:generateblocks/element -->
                    </article>
                    <!-- /wp:generateblocks/loop-item -->
                </div>
                <!-- /wp:generateblocks/looper -->
            </div>
            <!-- /wp:generateblocks/query -->

        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"d0600800","tagName":"div","align":"full","className":"alignfull o-section c-news-list pat-news-list"} -->
    <div class="alignfull o-section c-news-list pat-news-list">
        <!-- wp:generateblocks/query {"uniqueId":"d0601200","tagName":"div","className":"c-news-grid pat-news-grid","query":{"post_type":["news"],"posts_per_page":9},"inheritQuery":true} -->
        <div class="c-news-grid pat-news-grid">

            <!-- wp:generateblocks/looper {"uniqueId":"d0601300","tagName":"div","className":"pat-news-grid__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(48px,4.583vw,110px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-looper-d0601300{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(48px,4.583vw,110px)}@media (max-width:991px){.gb-looper-d0601300{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-looper-d0601300{grid-template-columns:minmax(0,1fr)}}"} -->
            <div class="gb-looper-d0601300 pat-news-grid__list">
                <!-- wp:generateblocks/loop-item {"uniqueId":"d0601400","tagName":"article","className":"c-news-card pat-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-d0601400{display:flex;flex-direction:column;row-gap:8px}"} -->
                <article class="gb-loop-item gb-loop-item-d0601400 c-news-card pat-news-card">

                    <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","scale":"cover","sizeSlug":"large","className":"c-news-card__media"} /-->

                    <!-- wp:post-terms {"term":"news-category","className":"c-news-card__eyebrow is-style-eyebrow"} /-->

                    <!-- wp:post-title {"isLink":true,"level":3,"className":"c-news-card__title"} /-->

                    <!-- wp:read-more {"content":"Read More","className":"c-news-card__link"} /-->

                </article>
                <!-- /wp:generateblocks/loop-item -->
            </div>
            <!-- /wp:generateblocks/looper -->

            <!-- wp:generateblocks/query-page-numbers {"uniqueId":"d0601500","tagName":"nav","htmlAttributes":{"aria-label":"Pagination"},"className":"pat-news-grid__pagination has-prev-next","styles":{"alignItems":"center","display":"flex","flexWrap":"wrap","justifyContent":"center"},"css":".gb-query-page-numbers-d0601500{align-items:center;display:flex;flex-wrap:wrap;justify-content:center}"} -->
            <nav class="gb-query-page-numbers-d0601500 pat-news-grid__pagination has-prev-next" aria-label="Pagination"></nav>
            <!-- /wp:generateblocks/query-page-numbers -->

            <!-- wp:generateblocks/query-no-results -->
                <!-- wp:paragraph {"className":"pat-news-grid__empty"} -->
                <p class="pat-news-grid__empty">No stories here yet. Try another category.</p>
                <!-- /wp:paragraph -->
            <!-- /wp:generateblocks/query-no-results -->

        </div>
        <!-- /wp:generateblocks/query -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"d0600900","tagName":"div","align":"full","className":"alignfull pat-home-light"} -->
    <div class="alignfull pat-home-light">
        <!-- wp:pattern {"slug":"launchpad/home-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/promo-two-up"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
