<?php
/**
 * Title: Use Cases — Archive layout
 * Slug: launchpad/use-cases-archive
 * Inserter: no
 * Description: Shared body for the Use Cases archive and Use Case Category templates, on the News archive layout and styles (c-news-*): dark hero (intro, category filters, newest use case), 3-column card grid with pagination (GenerateBlocks Query, Looper and Loop Item), contact module and Use Cases / About promos.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f1000100","tagName":"div","align":"full","className":"alignfull c-brand c-news-archive c-use-cases-archive pat-news-archive"} -->
<div class="alignfull c-brand c-news-archive c-use-cases-archive pat-news-archive">

    <!-- wp:generateblocks/element {"uniqueId":"f1000200","tagName":"div","align":"full","className":"alignfull o-section c-news-hero pat-news-hero"} -->
    <div class="alignfull o-section c-news-hero pat-news-hero">

        <!-- wp:generateblocks/element {"uniqueId":"f1000300","tagName":"div","className":"c-news-hero__inner pat-news-hero__inner"} -->
        <div class="c-news-hero__inner pat-news-hero__inner">

            <!-- wp:generateblocks/element {"uniqueId":"f1000400","tagName":"div","className":"c-news-hero__intro pat-news-hero__intro"} -->
            <div class="c-news-hero__intro pat-news-hero__intro">
                <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
                <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">TLD Robotics Use Cases</span><span class="c-eyebrow-heading__text">Autonomy at Work</span></h1>
                <!-- /wp:launchpad/eyebrow-heading -->

                <!-- wp:paragraph {"className":"c-news-hero__lede"} -->
                <p class="c-news-hero__lede">See how airports and industrial sites put driverless towing to work. Each use case covers the route, the vehicles and how TLD Robotics fit into the operation already running on site.</p>
                <!-- /wp:paragraph -->

                <!-- wp:generateblocks/element {"uniqueId":"f1000500","tagName":"div","className":"c-news-filters pat-news-filters"} -->
                <div class="c-news-filters pat-news-filters">
                    <!-- wp:heading {"className":"c-news-filters__title"} -->
                    <h2 class="wp-block-heading c-news-filters__title">Filter Categories</h2>
                    <!-- /wp:heading -->
                    <!-- wp:categories {"taxonomy":"use-case-category","showEmpty":true,"className":"c-news-filters__list"} /-->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->

            <!-- wp:generateblocks/query {"uniqueId":"f1001000","tagName":"div","className":"c-news-featured pat-news-featured","query":{"post_type":["use-case"],"posts_per_page":1,"order":"DESC","orderby":"date","useCaseFeatured":true}} -->
            <div class="c-news-featured pat-news-featured">
                <!-- wp:generateblocks/looper {"uniqueId":"f1001100","tagName":"div","className":"pat-news-featured__loop"} -->
                <div class="pat-news-featured__loop">
                    <!-- wp:generateblocks/loop-item {"uniqueId":"f1000600","tagName":"article","className":"c-news-featured__card pat-news-featured__card"} -->
                    <article class="gb-loop-item c-news-featured__card pat-news-featured__card">
                        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"725/480","scale":"cover","sizeSlug":"large","className":"c-news-featured__media"} /-->
                        <!-- wp:generateblocks/element {"uniqueId":"f1000700","tagName":"div","className":"c-news-featured__body pat-news-featured__body"} -->
                        <div class="c-news-featured__body pat-news-featured__body">
                            <!-- wp:post-terms {"term":"use-case-category","className":"is-style-eyebrow"} /-->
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

    <!-- wp:generateblocks/element {"uniqueId":"f1000800","tagName":"div","align":"full","className":"alignfull o-section c-news-list pat-news-list"} -->
    <div class="alignfull o-section c-news-list pat-news-list">
        <!-- wp:generateblocks/query {"uniqueId":"f1001200","tagName":"div","className":"c-news-grid pat-news-grid","query":{"post_type":["use-case"],"posts_per_page":9},"inheritQuery":true} -->
        <div class="c-news-grid pat-news-grid">

            <!-- wp:generateblocks/looper {"uniqueId":"f1001300","tagName":"div","className":"pat-news-grid__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(48px,4.583vw,110px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-looper-f1001300{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(48px,4.583vw,110px)}@media (max-width:991px){.gb-looper-f1001300{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-looper-f1001300{grid-template-columns:minmax(0,1fr)}}"} -->
            <div class="gb-looper-f1001300 pat-news-grid__list">
                <!-- wp:generateblocks/loop-item {"uniqueId":"f1001400","tagName":"article","className":"c-news-card pat-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-f1001400{display:flex;flex-direction:column;row-gap:8px}"} -->
                <article class="gb-loop-item gb-loop-item-f1001400 c-news-card pat-news-card">

                    <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","scale":"cover","sizeSlug":"large","className":"c-news-card__media"} /-->

                    <!-- wp:post-terms {"term":"use-case-category","className":"c-news-card__eyebrow is-style-eyebrow"} /-->

                    <!-- wp:post-title {"isLink":true,"level":3,"className":"c-news-card__title"} /-->

                    <!-- wp:read-more {"content":"Read More","className":"c-news-card__link"} /-->

                </article>
                <!-- /wp:generateblocks/loop-item -->
            </div>
            <!-- /wp:generateblocks/looper -->

            <!-- wp:generateblocks/query-page-numbers {"uniqueId":"f1001500","tagName":"nav","htmlAttributes":{"aria-label":"Pagination"},"className":"pat-news-grid__pagination has-prev-next","styles":{"alignItems":"center","display":"flex","flexWrap":"wrap","justifyContent":"center"},"css":".gb-query-page-numbers-f1001500{align-items:center;display:flex;flex-wrap:wrap;justify-content:center}"} -->
            <nav class="gb-query-page-numbers-f1001500 pat-news-grid__pagination has-prev-next" aria-label="Pagination"></nav>
            <!-- /wp:generateblocks/query-page-numbers -->

            <!-- wp:generateblocks/query-no-results -->
                <!-- wp:paragraph {"className":"pat-news-grid__empty"} -->
                <p class="pat-news-grid__empty">No use cases here yet. Try another category.</p>
                <!-- /wp:paragraph -->
            <!-- /wp:generateblocks/query-no-results -->

        </div>
        <!-- /wp:generateblocks/query -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f1000900","tagName":"div","align":"full","className":"alignfull pat-home-light"} -->
    <div class="alignfull pat-home-light">
        <!-- wp:pattern {"slug":"launchpad/home-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/promo-two-up"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
