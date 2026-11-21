<?php
/**
 * Title: News — Card
 * Slug: launchpad/news-card
 * Inserter: no
 * Description: News card for query loops (image, category eyebrow, title, Read More). A GenerateBlocks Loop Item: insert it inside a Looper. Inlined in news-archive.php and single-news.html, because a pattern reference inside a Looper loses the post context.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/loop-item {"uniqueId":"d0700100","tagName":"article","className":"c-news-card pat-news-card","styles":{"display":"flex","flexDirection":"column","rowGap":"8px"},"css":".gb-loop-item-d0700100{display:flex;flex-direction:column;row-gap:8px}"} -->
<article class="gb-loop-item gb-loop-item-d0700100 c-news-card pat-news-card">

    <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","scale":"cover","sizeSlug":"large","className":"c-news-card__media"} /-->

    <!-- wp:post-terms {"term":"news-category","className":"c-news-card__eyebrow is-style-eyebrow"} /-->

    <!-- wp:post-title {"isLink":true,"level":3,"className":"c-news-card__title"} /-->

    <!-- wp:read-more {"content":"Read More","className":"c-news-card__link"} /-->

</article>
<!-- /wp:generateblocks/loop-item -->
