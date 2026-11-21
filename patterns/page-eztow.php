<?php
/**
 * Title: Page — EZTow
 * Slug: launchpad/page-eztow
 * Categories: featured
 * Description: Full EZTow (Autonomous Tow Tractor) product page: every section below, in design order. The contact module, use cases and testimonials sit on a light band; products, news and FAQ return to dark. Only the News & Insights cards are dynamic.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f0000100","tagName":"div","align":"full","className":"alignfull c-brand c-tech c-product pat-product pat-tow"} -->
<div class="alignfull c-brand c-tech c-product pat-product pat-tow">

    <!-- wp:pattern {"slug":"launchpad/eztow-hero"} /-->
    <!-- wp:pattern {"slug":"launchpad/eztow-video"} /-->
    <!-- wp:pattern {"slug":"launchpad/eztow-benefits"} /-->
    <!-- wp:pattern {"slug":"launchpad/eztow-specs"} /-->

    <!-- wp:generateblocks/element {"uniqueId":"f0000200","tagName":"div","align":"full","className":"alignfull pat-home-light pat-product__light"} -->
    <div class="alignfull pat-home-light pat-product__light">
        <!-- wp:pattern {"slug":"launchpad/eztow-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/eztow-use-cases"} /-->
        <!-- wp:pattern {"slug":"launchpad/home-testimonials"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f0000300","tagName":"div","align":"full","className":"alignfull pat-tech__dark"} -->
    <div class="alignfull pat-tech__dark">
        <!-- wp:pattern {"slug":"launchpad/eztow-products"} /-->
        <!-- wp:pattern {"slug":"launchpad/eztow-news"} /-->
        <!-- wp:pattern {"slug":"launchpad/eztow-faq"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
