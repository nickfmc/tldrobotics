<?php
/**
 * Title: Home — Industry Applications
 * Slug: launchpad/home-applications
 * Categories: columns
 * Inserter: no
 * Description: Two application panels: copy, a featured use-case box and a large image.
 */

defined( 'ABSPATH' ) || exit;

// Heading, text, image, case-study label, case-study text, case-study link, logo, logo name.
$applications = array(
	array(
		'Powering Production Lines With Driverless Towing Built for Industry Applications',
		'From automotive assembly to heavy equipment manufacturing, TLD Robotics automates the repetitive material flows between storage, supplier zones, and production lines. EZTow works alongside forklifts and manual trucks in mixed traffic, handles rain and winter weather, and fits sites of any size. Manufacturers including BMW Group, Daimler Truck, Bosch, John Deere, and Airbus use it to cut transport costs and free up teams for higher-value work.',
		'application-industrial.webp',
		'Bosch Case Study',
		'See how Bosch is using the EZTow tow tractor to automate a critical manufacturing process at its facility in Blaj, Romania.',
		'/success-stories/bosch-autonomous-tow-tractor/',
		'logo-bosch.svg',
		'Bosch',
	),
	array(
		'Streamlining Operations with Driverless Towing Built for Busy Airport Environments',
		'From baggage halls to cargo hubs, TLD Robotics automates the ground transport that keeps airport operations on schedule. EZTow and EZDolly move baggage and cargo between terminals, warehouses, and aircraft, navigating gates, pedestrians, and busy ramp traffic. Airports and operators including Narita International, Munich Airport, Lufthansa Cargo, and dnata use it to ease workloads and keep every flight moving.',
		'application-airport.webp',
		'Lufthansa Cargo Case Study',
		'At one of the world’s busiest airports, two EZTow vehicles run 24/7 and complete up to 120 missions a day.',
		'/news-insights/frankfurt-airport-autonomous-cargo-towing/',
		'logo-lufthansa-cargo.svg',
		'Lufthansa Cargo',
	),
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
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">TLD Robotics Success Stories</span><span class="c-eyebrow-heading__text"><?php echo esc_html( $application[0] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p><?php echo esc_html( $application[1] ); ?></p>
            <!-- /wp:paragraph -->
            <?php $gb = sprintf( 'e07001%02x', $b1 = ( $b1 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> c-buttons pat-buttons">
                <?php $gb = sprintf( 'e07002%02x', $b2 = ( $b2 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/text {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"/success-stories/"},"className":"c-btn c-btn--blue"} -->
                <a class="gb-text c-btn c-btn--blue" href="/success-stories/">See Autonomy at Work</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->

            <?php $gb = sprintf( 'a06004%02x', $n4 = ( $n4 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-usecase","styles":{"display":"flex","alignItems":"center","justifyContent":"space-between","columnGap":"clamp(20px,1.417vw,34px)","rowGap":"clamp(20px,1.417vw,34px)","@media (max-width:1200px)":{"alignItems":"flex-start","flexDirection":"column-reverse"}},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:clamp(20px,1.417vw,34px);display:flex;justify-content:space-between;row-gap:clamp(20px,1.417vw,34px)}@media (max-width:1200px){.gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;flex-direction:column-reverse}}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-usecase">
                <?php $gb = sprintf( 'a06005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-usecase__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{display:flex;flex-direction:column;row-gap:12px}"} -->
                <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-home-usecase__copy">
                    <!-- wp:paragraph {"className":"pat-home-usecase__label"} -->
                    <p class="pat-home-usecase__label"><?php echo esc_html( $application[3] ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"pat-home-usecase__text"} -->
                    <p class="pat-home-usecase__text"><?php echo esc_html( $application[4] ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-link-arrow"} -->
                    <p class="c-link-arrow"><a href="<?php echo esc_url( $application[5] ); ?>">Read More</a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-home-usecase__logo"} -->
                <figure class="wp-block-image size-full pat-home-usecase__logo"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $application[6] ) ); ?>" alt="<?php echo esc_attr( $application[7] ); ?>"/></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_image_block( $application[2], array( 'class' => 'pat-home-application__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    </div>
    <!-- /wp:generateblocks/element -->
    <?php endforeach; ?>

</div>
<!-- /wp:generateblocks/element -->
