<?php
/**
 * Title: Home — Contact Module
 * Slug: launchpad/home-cta
 * Categories: call-to-action
 * Inserter: no
 * Description: Gradient contact module with image, heading, text and two buttons. Straddles the light and dark sections.
 */
?>
<!-- wp:group {"align":"full","className":"o-section o-section--flush c-home-cta","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section o-section--flush c-home-cta">

    <!-- wp:group {"className":"c-home-cta__panel","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-cta__panel">

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-home-cta__media"} -->
        <figure class="wp-block-image size-full c-home-cta__media"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/cta-contact.webp' ) ); ?>" alt=""/></figure>
        <!-- /wp:image -->

        <!-- wp:group {"className":"c-home-cta__body","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-cta__body">
            <!-- wp:heading {"level":2,"className":"c-home-cta__title"} -->
            <h2 class="wp-block-heading c-home-cta__title">Contact Module up to 40 heading lorem ipsum</h2>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"c-home-cta__row","layout":{"type":"default"}} -->
            <div class="wp-block-group c-home-cta__row">
                <!-- wp:paragraph -->
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit massa aliquam. Pellentesque sit amet sapien fringilla mattis ligula consecteture ultrices. Quisque sagittis orci ut diam condimentum.</p>
                <!-- /wp:paragraph -->
                <!-- wp:buttons -->
                <div class="wp-block-buttons">
                    <!-- wp:button {"className":"c-btn--white-blue"} -->
                    <div class="wp-block-button c-btn--white-blue"><a class="wp-block-button__link wp-element-button" href="/contact/">Get in Touch</a></div>
                    <!-- /wp:button -->
                    <!-- wp:button {"className":"c-btn--outline-light"} -->
                    <div class="wp-block-button c-btn--outline-light"><a class="wp-block-button__link wp-element-button" href="/about-us/">Learn More</a></div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
