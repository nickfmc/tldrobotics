<?php
/**
 * Title: Three Columns — Icon, Heading, Text
 * Slug: launchpad/three-columns
 * Categories: columns, text
 * Description: Three-column layout with heading and body text per column. Good for features or services.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"d1100100","tagName":"div","align":"full","className":"alignfull o-section pat-three-columns"} -->
<div class="alignfull o-section pat-three-columns">

    <!-- wp:generateblocks/element {"uniqueId":"d1100200","tagName":"div","align":"wide","className":"alignwide pat-three-columns__cols","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"var(--wp--style--block-gap,1.5rem)","rowGap":"var(--wp--style--block-gap,1.5rem)","@media (max-width:781px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-d1100200{column-gap:var(--wp--style--block-gap,1.5rem);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:var(--wp--style--block-gap,1.5rem)}@media (max-width:781px){.gb-element-d1100200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-d1100200 alignwide pat-three-columns__cols">

        <!-- wp:generateblocks/element {"uniqueId":"d1100300","tagName":"div","className":"pat-three-columns__col"} -->
        <div class="pat-three-columns__col">
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading">Feature One</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p>Describe the first feature or service here. Focus on the benefit to the reader, not the technical details.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"d1100400","tagName":"div","className":"pat-three-columns__col-2"} -->
        <div class="pat-three-columns__col-2">
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading">Feature Two</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p>Describe the second feature or service here. Focus on the benefit to the reader, not the technical details.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"d1100500","tagName":"div","className":"pat-three-columns__col-3"} -->
        <div class="pat-three-columns__col-3">
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading">Feature Three</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p>Describe the third feature or service here. Focus on the benefit to the reader, not the technical details.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
