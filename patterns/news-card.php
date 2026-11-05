<?php
/**
 * Title: News — Card
 * Slug: launchpad/news-card
 * Inserter: no
 * Description: News card for query loops (image, category eyebrow, title, Read More). Must sit inside a post-template.
 */
?>
<!-- wp:group {"tagName":"article","className":"c-news-card","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|3"}}} -->
<article class="wp-block-group c-news-card">

    <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","scale":"cover","sizeSlug":"large","className":"c-news-card__media"} /-->

    <!-- wp:post-terms {"term":"news-category","className":"c-news-card__eyebrow is-style-eyebrow"} /-->

    <!-- wp:post-title {"isLink":true,"level":3,"className":"c-news-card__title"} /-->

    <!-- wp:read-more {"content":"Read More →","className":"c-news-card__link"} /-->

</article>
<!-- /wp:group -->
