<?php
/**
 * Title: News — Archive layout
 * Slug: launchpad/news-archive
 * Inserter: no
 * Description: Shared body for the News archive and News Category templates: dark hero (intro, category filters, featured post), 3-column card grid with pagination, contact module and Use Cases / About promos.
 */
?>
<!-- wp:group {"align":"full","className":"c-brand c-news-archive","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull c-brand c-news-archive">

    <!-- wp:group {"align":"full","className":"o-section c-news-hero","layout":{"type":"default"}} -->
    <div class="wp-block-group alignfull o-section c-news-hero">

        <!-- wp:group {"className":"c-news-hero__inner","layout":{"type":"default"}} -->
        <div class="wp-block-group c-news-hero__inner">

            <!-- wp:group {"className":"c-news-hero__intro","layout":{"type":"default"}} -->
            <div class="wp-block-group c-news-hero__intro">
                <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
                <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">TLD Robotics Newsroom</span><span class="c-eyebrow-heading__text">News &amp; Insights</span></h1>
                <!-- /wp:launchpad/eyebrow-heading -->

                <!-- wp:paragraph {"className":"c-news-hero__lede"} -->
                <p class="c-news-hero__lede">Announcements, deployments and perspectives from TLD Robotics on driverless towing and material handling for airports and industry.</p>
                <!-- /wp:paragraph -->

                <!-- wp:group {"className":"c-news-filters","layout":{"type":"default"}} -->
                <div class="wp-block-group c-news-filters">
                    <!-- wp:heading {"className":"c-news-filters__title"} -->
                    <h2 class="wp-block-heading c-news-filters__title">Filter Categories</h2>
                    <!-- /wp:heading -->
                    <!-- wp:categories {"taxonomy":"news-category","showEmpty":true,"className":"c-news-filters__list"} /-->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:query {"queryId":11,"query":{"perPage":1,"pages":1,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":false,"newsFeatured":true},"className":"c-news-featured"} -->
            <div class="wp-block-query c-news-featured">
                <!-- wp:post-template -->
                    <!-- wp:group {"tagName":"article","className":"c-news-featured__card","layout":{"type":"default"}} -->
                    <article class="wp-block-group c-news-featured__card">
                        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"725/480","scale":"cover","sizeSlug":"large","className":"c-news-featured__media"} /-->
                        <!-- wp:group {"className":"c-news-featured__body","layout":{"type":"default"}} -->
                        <div class="wp-block-group c-news-featured__body">
                            <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                            <!-- wp:post-title {"isLink":true,"level":2} /-->
                            <!-- wp:post-excerpt {"excerptLength":32} /-->
                            <!-- wp:read-more {"content":"Read More"} /-->
                        </div>
                        <!-- /wp:group -->
                    </article>
                    <!-- /wp:group -->
                <!-- /wp:post-template -->
            </div>
            <!-- /wp:query -->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

    <!-- wp:group {"align":"full","className":"o-section c-news-list","layout":{"type":"default"}} -->
    <div class="wp-block-group alignfull o-section c-news-list">
        <!-- wp:query {"queryId":12,"query":{"perPage":9,"pages":0,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":true},"className":"c-news-grid"} -->
        <div class="wp-block-query c-news-grid">

            <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
                <!-- wp:pattern {"slug":"launchpad/news-card"} /-->
            <!-- /wp:post-template -->

            <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
                <!-- wp:query-pagination-previous {"label":"Previous"} /-->
                <!-- wp:query-pagination-numbers /-->
                <!-- wp:query-pagination-next {"label":"Next"} /-->
            <!-- /wp:query-pagination -->

            <!-- wp:query-no-results -->
                <!-- wp:paragraph -->
                <p>No stories here yet. Try another category.</p>
                <!-- /wp:paragraph -->
            <!-- /wp:query-no-results -->

        </div>
        <!-- /wp:query -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"align":"full","className":"pat-home-light","layout":{"type":"default"}} -->
    <div class="wp-block-group alignfull pat-home-light">
        <!-- wp:pattern {"slug":"launchpad/home-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/promo-two-up"} /-->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
