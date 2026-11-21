<?php
/**
 * Title: Page — EZDolly
 * Slug: launchpad/page-dolly
 * Categories: featured
 * Description: Full EZDolly (Autonomous Cargo Dolly) product page: every section below, in design order. The contact module and testimonials sit on a light band; products, news and FAQ return to dark. Only the News & Insights cards are dynamic.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f3000100","tagName":"div","align":"full","className":"alignfull c-brand c-tech c-product pat-product pat-dolly"} -->
<div class="alignfull c-brand c-tech c-product pat-product pat-dolly">

    <!-- wp:pattern {"slug":"launchpad/dolly-hero"} /-->
    <!-- wp:pattern {"slug":"launchpad/dolly-video"} /-->
    <!-- wp:pattern {"slug":"launchpad/dolly-benefits"} /-->
    <!-- wp:pattern {"slug":"launchpad/dolly-specs"} /-->

    <!-- wp:generateblocks/element {"uniqueId":"f3000200","tagName":"div","align":"full","className":"alignfull pat-home-light pat-product__light"} -->
    <div class="alignfull pat-home-light pat-product__light">
        <!-- wp:pattern {"slug":"launchpad/dolly-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/home-testimonials"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f3000300","tagName":"div","align":"full","className":"alignfull pat-tech__dark"} -->
    <div class="alignfull pat-tech__dark">
        <!-- wp:pattern {"slug":"launchpad/dolly-products"} /-->
        <!-- wp:pattern {"slug":"launchpad/dolly-news"} /-->
        <!-- wp:pattern {"slug":"launchpad/dolly-faq"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
