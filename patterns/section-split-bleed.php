<?php
/**
 * Title: Section — Text + Image Bleeding Right
 * Slug: launchpad/section-split-bleed
 * Categories: featured, columns
 * Description: Full-width section. Copy starts on the content column's left edge; the image runs to the right edge of the viewport.
 */
?>
<!-- wp:group {"align":"full","className":"o-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section">

    <!-- wp:columns {"verticalAlignment":"center","className":"bleed-right c-split-bleed","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|16"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center bleed-right c-split-bleed">

        <!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">Section heading goes here</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p>Supporting copy stays aligned to the content column while the image fills the space out to the edge of the screen.</p>
            <!-- /wp:paragraph -->
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"primary","textColor":"white"} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" href="#">Learn More</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
            <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
            <figure class="wp-block-image size-large"><img src="" alt="Describe the image"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
