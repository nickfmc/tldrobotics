<?php
/**
 * Title: Page — Home
 * Slug: launchpad/page-home
 * Categories: featured
 * Description: Full homepage: every section below, in design order. Only the News & Insights cards are dynamic.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"a0000100","tagName":"div","align":"full","className":"alignfull c-home pat-home"} -->
<div class="alignfull c-home pat-home">

    <!-- wp:pattern {"slug":"launchpad/home-hero"} /-->
    <!-- wp:pattern {"slug":"launchpad/home-intro"} /-->
    <!-- wp:pattern {"slug":"launchpad/home-benefits"} /-->
    <!-- wp:pattern {"slug":"launchpad/home-products"} /-->
    <!-- wp:pattern {"slug":"launchpad/home-logos"} /-->

    <!-- wp:generateblocks/element {"uniqueId":"a0000200","tagName":"div","align":"full","className":"alignfull pat-home-light"} -->
    <div class="alignfull pat-home-light">
        <!-- wp:pattern {"slug":"launchpad/home-applications"} /-->
        <!-- wp:pattern {"slug":"launchpad/home-testimonials"} /-->
        <!-- wp:pattern {"slug":"launchpad/home-cta"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:pattern {"slug":"launchpad/home-company"} /-->
    <!-- wp:pattern {"slug":"launchpad/home-news"} /-->

</div>
<!-- /wp:generateblocks/element -->
