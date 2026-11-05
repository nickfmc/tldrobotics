<?php
/**
 * Title: CTA — Contact module
 * Slug: launchpad/cta-contact
 * Categories: call-to-action
 * Description: Image left, heading + text + two buttons right. Used on News archive and single (wireframe placeholder copy).
 */
?>
<!-- wp:group {"align":"wide","className":"c-cta-contact","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide c-cta-contact">

    <!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"c-cta-contact__inner","style":{"spacing":{"blockGap":{"left":"0"}}}} -->
    <div class="wp-block-columns alignwide are-vertically-aligned-center c-cta-contact__inner">

        <!-- wp:column {"verticalAlignment":"center","width":"33.33%","className":"c-cta-contact__media"} -->
        <div class="wp-block-column is-vertically-aligned-center c-cta-contact__media" style="flex-basis:33.33%">
            <!-- wp:image {"sizeSlug":"large"} -->
            <figure class="wp-block-image size-large"><img alt=""/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"66.66%","className":"c-cta-contact__body","style":{"spacing":{"padding":{"top":"var:preset|spacing|6","right":"var:preset|spacing|6","bottom":"var:preset|spacing|6","left":"var:preset|spacing|6"}}}} -->
        <div class="wp-block-column is-vertically-aligned-center c-cta-contact__body" style="padding-top:var(--wp--preset--spacing--6);padding-right:var(--wp--preset--spacing--6);padding-bottom:var(--wp--preset--spacing--6);padding-left:var(--wp--preset--spacing--6);flex-basis:66.66%">
            <!-- wp:heading {"level":2,"className":"c-cta-contact__title"} -->
            <h2 class="wp-block-heading c-cta-contact__title">Talk to the TLD Robotics team</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit massa aliquam. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button -->
                <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Contact Us</a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/use-cases/">See Use Cases</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
