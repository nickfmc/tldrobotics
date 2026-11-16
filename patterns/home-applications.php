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
<!-- wp:generateblocks/element {"uniqueId":"a0600100","tagName":"div","align":"full","className":"alignfull o-section pat-home-applications"} -->
<div class="alignfull o-section pat-home-applications">

    <?php foreach ( $applications as $application ) : ?>
    <?php $gb = sprintf( 'a06002%02x', $n2 = ( $n2 ?? 0 ) + 1 ); ?>
    <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-application","styles":{"display":"grid","gridTemplateColumns":"minmax(0,930fr) minmax(0,1033fr)","columnGap":"clamp(24px,1.5vw,36px)","rowGap":"clamp(24px,1.5vw,36px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{column-gap:clamp(24px,1.5vw,36px);display:grid;grid-template-columns:minmax(0,930fr) minmax(0,1033fr);row-gap:clamp(24px,1.5vw,36px)}@media (max-width:991px){.gb-element-<?php echo esc_attr( $gb ); ?>{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-application">

        <?php $gb = sprintf( 'a06003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-application__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-application__body">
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

            <?php $gb = sprintf( 'a06004%02x', $n4 = ( $n4 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-usecase","styles":{"display":"flex","alignItems":"center","justifyContent":"space-between","columnGap":"clamp(20px,1.417vw,34px)","rowGap":"clamp(20px,1.417vw,34px)","@media (max-width:767px)":{"alignItems":"flex-start","flexDirection":"column"}},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:clamp(20px,1.417vw,34px);display:flex;justify-content:space-between;row-gap:clamp(20px,1.417vw,34px)}@media (max-width:767px){.gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;flex-direction:column}}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-usecase">
                <?php $gb = sprintf( 'a06005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-usecase__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{display:flex;flex-direction:column;row-gap:12px}"} -->
                <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-usecase__copy">
                    <!-- wp:paragraph {"className":"pat-home-usecase__label"} -->
                    <p class="pat-home-usecase__label">Featured Use Case</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"pat-home-usecase__text"} -->
                    <p class="pat-home-usecase__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna.</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-link-arrow"} -->
                    <p class="c-link-arrow"><a href="#">Read More</a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-home-usecase__logo"} -->
                <figure class="wp-block-image size-full pat-home-usecase__logo"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $application[2] ) ); ?>" alt="<?php echo esc_attr( $application[3] ); ?>"/></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_image_block( $application[1], array( 'class' => 'pat-home-application__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    </div>
    <!-- /wp:generateblocks/element -->
    <?php endforeach; ?>

</div>
<!-- /wp:generateblocks/element -->
