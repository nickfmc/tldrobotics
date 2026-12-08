<?php
/**
 * Title: Page — Technology
 * Slug: launchpad/page-technology
 * Categories: featured
 * Description: Full Technology (Autonomous Driving System) page: every section below, in design order. The contact module and testimonials sit on a light band; products, news and FAQ return to dark. Only the News & Insights cards are dynamic.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"b0000100","tagName":"div","align":"full","className":"alignfull c-brand c-tech pat-tech"} -->
<div class="alignfull c-brand c-tech pat-tech">

    <!-- wp:pattern {"slug":"launchpad/tech-hero"} /-->
    <!-- wp:pattern {"slug":"launchpad/tech-safety"} /-->
    <!-- wp:pattern {"slug":"launchpad/tech-benefits"} /-->
    <!-- wp:pattern {"slug":"launchpad/tech-how"} /-->
    <!-- wp:pattern {"slug":"launchpad/tech-specs"} /-->

    <!-- wp:generateblocks/element {"uniqueId":"b0000200","tagName":"div","align":"full","className":"alignfull pat-home-light pat-tech__light"} -->
    <div class="alignfull pat-home-light pat-tech__light">
        <!-- wp:pattern {"slug":"launchpad/tech-cta"} /-->
        <!-- wp:pattern {"slug":"launchpad/home-testimonials"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"b0000300","tagName":"div","align":"full","className":"alignfull pat-tech__dark"} -->
    <div class="alignfull pat-tech__dark">
        <!-- wp:pattern {"slug":"launchpad/tech-products"} /-->
        <!-- wp:pattern {"slug":"launchpad/tech-news"} /-->
        <!-- wp:pattern {"slug":"launchpad/tech-faq"} /-->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
