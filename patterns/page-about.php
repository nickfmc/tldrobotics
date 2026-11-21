<?php
/**
 * Title: Page — About
 * Slug: launchpad/page-about
 * Categories: featured
 * Description: Full About page: every section below, in design order. Only the News & Insights cards are dynamic.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"c0000100","tagName":"div","align":"full","className":"alignfull c-brand c-about pat-about"} -->
<div class="alignfull c-brand c-about pat-about">

    <!-- wp:pattern {"slug":"launchpad/about-hero"} /-->
    <!-- wp:pattern {"slug":"launchpad/about-difference"} /-->
    <!-- wp:pattern {"slug":"launchpad/about-team"} /-->

    <!-- wp:generateblocks/element {"uniqueId":"c0000200","tagName":"div","align":"full","className":"alignfull pat-home-light pat-about__light"} -->
    <div class="alignfull pat-home-light pat-about__light">
        <!-- wp:pattern {"slug":"launchpad/about-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/about-news"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:pattern {"slug":"launchpad/about-faq"} /-->

</div>
<!-- /wp:generateblocks/element -->
