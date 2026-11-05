<?php
/**
 * Title: Home — Industry Applications
 * Slug: launchpad/home-applications
 * Categories: columns
 * Inserter: no
 * Description: Two application panels: copy, a featured use-case box and a large image.
 */

$applications = array(
	array( 'Airport', 'application-airport.webp', 'logo-bosch.svg', 'Bosch' ),
	array( 'Industrial', 'application-industrial.webp', 'logo-lufthansa-cargo.svg', 'Lufthansa Cargo' ),
);
?>
<!-- wp:group {"align":"full","className":"o-section c-home-applications","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-applications">

    <?php foreach ( $applications as $application ) : ?>
    <!-- wp:group {"className":"c-home-application","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-application">

        <!-- wp:group {"className":"c-home-application__body","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-application__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">70 Industry Applications <?php echo esc_html( $application[0] ); ?> lorem ipsum heading ligula consection</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p>~430 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu. Curabitur pellentesque nibh nibh, at maximus ante fermentum sit amet. Pellentesque commodo lacus at sodales sodales.</p>
            <!-- /wp:paragraph -->
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--blue"} -->
                <div class="wp-block-button c-btn--blue"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:group {"className":"c-home-usecase","layout":{"type":"default"}} -->
            <div class="wp-block-group c-home-usecase">
                <!-- wp:group {"className":"c-home-usecase__copy","layout":{"type":"default"}} -->
                <div class="wp-block-group c-home-usecase__copy">
                    <!-- wp:paragraph {"className":"c-home-usecase__label"} -->
                    <p class="c-home-usecase__label">Featured Use Case</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-home-usecase__text"} -->
                    <p class="c-home-usecase__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna.</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-link-arrow"} -->
                    <p class="c-link-arrow"><a href="#">Read More</a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-home-usecase__logo"} -->
                <figure class="wp-block-image size-full c-home-usecase__logo"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $application[2] ) ); ?>" alt="<?php echo esc_attr( $application[3] ); ?>"/></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-home-application__media"} -->
        <figure class="wp-block-image size-full c-home-application__media"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $application[1] ) ); ?>" alt=""/></figure>
        <!-- /wp:image -->

    </div>
    <!-- /wp:group -->
    <?php endforeach; ?>

</div>
<!-- /wp:group -->
