<?php
/**
 * Title: News — Archive layout
 * Slug: launchpad/news-archive
 * Inserter: no
 * Description: Shared body for the News archive and News Category templates: hero + filters + featured, 3-col grid, CTA, promos.
 */
?>
<!-- wp:group {"align":"full","className":"c-news-archive","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull c-news-archive">

    <!-- wp:columns {"align":"wide","className":"c-news-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|16","bottom":"var:preset|spacing|12"}}}} -->
    <div class="wp-block-columns alignwide c-news-hero" style="padding-top:var(--wp--preset--spacing--16);padding-bottom:var(--wp--preset--spacing--12)">

        <!-- wp:column {"width":"40%","className":"c-news-hero__intro"} -->
        <div class="wp-block-column c-news-hero__intro" style="flex-basis:40%">
            <!-- wp:launchpad/eyebrow-heading {"tagName":"h1"} -->
            <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Newsroom</span><span class="c-eyebrow-heading__text">News &amp; Insights</span></h1>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:paragraph -->
            <p>The latest announcements, deployments and perspectives from TLD Robotics on autonomous ground operations for airports and industry.</p>
            <!-- /wp:paragraph -->

            <!-- wp:group {"className":"c-news-filters","style":{"spacing":{"padding":{"top":"var:preset|spacing|5","right":"var:preset|spacing|5","bottom":"var:preset|spacing|5","left":"var:preset|spacing|5"}},"border":{"width":"1px"}},"layout":{"type":"flow"}} -->
            <div class="wp-block-group c-news-filters" style="border-width:1px;padding-top:var(--wp--preset--spacing--5);padding-right:var(--wp--preset--spacing--5);padding-bottom:var(--wp--preset--spacing--5);padding-left:var(--wp--preset--spacing--5)">
                <!-- wp:heading {"level":2,"className":"c-news-filters__title","fontSize":"base"} -->
                <h2 class="wp-block-heading c-news-filters__title has-base-font-size">Filter Categories</h2>
                <!-- /wp:heading -->

                <!-- wp:categories {"taxonomy":"news-category","showEmpty":true,"className":"c-news-filters__list c-pill-wrap"} /-->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"width":"60%","className":"c-news-hero__featured"} -->
        <div class="wp-block-column c-news-hero__featured" style="flex-basis:60%">
            <!-- wp:query {"queryId":11,"query":{"perPage":1,"pages":1,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":false},"className":"c-news-featured"} -->
            <div class="wp-block-query c-news-featured">
                <!-- wp:post-template -->
                    <!-- wp:columns {"className":"c-news-featured__card"} -->
                    <div class="wp-block-columns c-news-featured__card">
                        <!-- wp:column {"width":"55%"} -->
                        <div class="wp-block-column" style="flex-basis:55%">
                            <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","scale":"cover","sizeSlug":"large"} /-->
                        </div>
                        <!-- /wp:column -->
                        <!-- wp:column {"width":"45%"} -->
                        <div class="wp-block-column" style="flex-basis:45%">
                            <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                            <!-- wp:post-title {"isLink":true,"level":2,"fontSize":"lg"} /-->
                            <!-- wp:post-excerpt {"excerptLength":30} /-->
                            <!-- wp:read-more {"content":"Read More →"} /-->
                        </div>
                        <!-- /wp:column -->
                    </div>
                    <!-- /wp:columns -->
                <!-- /wp:post-template -->
            </div>
            <!-- /wp:query -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    <!-- wp:query {"queryId":12,"query":{"perPage":9,"pages":0,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":true},"align":"wide","className":"c-news-grid"} -->
    <div class="wp-block-query alignwide c-news-grid">

        <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
            <!-- wp:pattern {"slug":"launchpad/news-card"} /-->
        <!-- /wp:post-template -->

        <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|12"}}}} -->
            <!-- wp:query-pagination-previous /-->
            <!-- wp:query-pagination-numbers /-->
            <!-- wp:query-pagination-next /-->
        <!-- /wp:query-pagination -->

        <!-- wp:query-no-results -->
            <!-- wp:paragraph {"align":"center"} -->
            <p class="has-text-align-center">No news found in this category yet.</p>
            <!-- /wp:paragraph -->
        <!-- /wp:query-no-results -->

    </div>
    <!-- /wp:query -->

    <!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|16","bottom":"var:preset|spacing|16"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--16);margin-bottom:var(--wp--preset--spacing--16)">
        <!-- wp:pattern {"slug":"launchpad/cta-contact"} /-->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"launchpad/promo-two-up"} /-->
