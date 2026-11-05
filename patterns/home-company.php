<?php
/**
 * Title: Home — Company
 * Slug: launchpad/home-company
 * Categories: columns
 * Inserter: no
 * Description: Company copy and button beside two images, over the world map.
 */
?>
<!-- wp:group {"align":"full","className":"o-section c-home-company","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-company">

    <!-- wp:group {"className":"c-home-company__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-company__inner">

        <!-- wp:group {"className":"c-home-company__body","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-company__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">55 Company congue mollis risuse steas heading lorest pellentesque</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p>Up to ~560 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu. Curabitur pellentesque nibh nibh, at maximus ante fermentum sit amet. Pellentesque commodo lacus at sodales sodales. Quisque sagittis orci ut diam condimentum, vel euismod erat placerat. In iaculis arcu eros, eget tempus orci facilisis id.</p>
            <!-- /wp:paragraph -->
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--white-blue"} -->
                <div class="wp-block-button c-btn--white-blue"><a class="wp-block-button__link wp-element-button" href="/about-us/">Button CTA to About</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"c-home-company__media","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-company__media">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/company-1.webp' ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/company-2.webp' ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
