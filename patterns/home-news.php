<?php
/**
 * Title: Home — News & Insights
 * Slug: launchpad/home-news
 * Categories: query
 * Inserter: no
 * Description: Heading, link to the News archive and the three latest News posts (dynamic query).
 */
?>
<!-- wp:group {"align":"full","className":"o-section c-home-news","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-news">

    <!-- wp:group {"className":"c-home-news__head","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-news__head">
        <!-- wp:group {"className":"c-home-news__intro","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-news__intro">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">Latest TLD Robotics News &amp; Insights</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
        </div>
        <!-- /wp:group -->

        <!-- wp:buttons -->
        <div class="wp-block-buttons">
            <!-- wp:button {"className":"c-btn--white-blue"} -->
            <div class="wp-block-button c-btn--white-blue"><a class="wp-block-button__link wp-element-button" href="/news/">View All News &amp; Insights</a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->

    <!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":1,"offset":0,"postType":"news","order":"desc","orderBy":"date","inherit":false},"className":"c-home-news__list"} -->
    <div class="wp-block-query c-home-news__list">
        <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->

            <!-- wp:group {"tagName":"article","className":"c-home-news-card","layout":{"type":"default"}} -->
            <article class="wp-block-group c-home-news-card">
                <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"685/360","scale":"cover","sizeSlug":"large"} /-->
                <!-- wp:post-terms {"term":"news-category","className":"is-style-eyebrow"} /-->
                <!-- wp:post-title {"isLink":true,"level":3} /-->
            </article>
            <!-- /wp:group -->

        <!-- /wp:post-template -->
    </div>
    <!-- /wp:query -->

</div>
<!-- /wp:group -->
