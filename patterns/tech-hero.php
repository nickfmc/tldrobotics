<?php
/**
 * Title: Technology — Hero
 * Slug: launchpad/tech-hero
 * Categories: featured
 * Inserter: no
 * Description: Two-row split hero: intro copy beside a video poster, then an image beside the EZFleet copy, closed by a band of three icon statements. Images bleed to the viewport edges.
 */

defined( 'ABSPATH' ) || exit;

$icons    = array( 'icon-fleet-live.svg', 'icon-fleet-interface.svg', 'icon-fleet-alerts.svg' );
$features = array(
	'See vehicle locations, alerts, mission progress, battery levels, and arrival estimates live.',
	'Manage your entire driverless fleet from one intuitive interface.',
	'Receive alerts in real-time and resolve issues remotely, without sending someone into the field.',
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0100100","tagName":"div","align":"full","className":"alignfull pat-tech-hero","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1216fr) minmax(0,1184fr)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0100100{display:grid;grid-template-columns:minmax(0,1216fr) minmax(0,1184fr)}@media (max-width:991px){.gb-element-b0100100{grid-template-columns:minmax(0,1fr)}}"} -->
<div class="gb-element-b0100100 alignfull pat-tech-hero">

    <!-- wp:generateblocks/element {"uniqueId":"b0100200","tagName":"div","className":"pat-tech-hero__copy pat-tech-hero__copy--intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-b0100200{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-b0100200 pat-tech-hero__copy pat-tech-hero__copy--intro">
        <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Autonomous Driving System</span><span class="c-eyebrow-heading__text">Put Driverless Technology to Work on Your Site</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph {"className":"pat-tech-hero__lede"} -->
        <p class="pat-tech-hero__lede">Move materials with software that’s built for the demands of airport and industrial operations. TLD Robotics’ automated driving system brings together precise positioning, up to 360° perception, path planning, and an integrated safety chain to guide vehicles through their working environment safely and efficiently.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <?php echo launchpad_pattern_image_block( 'hero-standin.webp', array( 'class' => 'pat-tech-hero__media pat-tech-hero__media--video', 'alt' => 'Play the autonomous driving system video', 'href' => '#' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php echo launchpad_pattern_image_block( 'technology/ezfleet-control-center.webp', array( 'class' => 'pat-tech-hero__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <!-- wp:generateblocks/element {"uniqueId":"b0100300","tagName":"div","className":"pat-tech-hero__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-b0100300{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-b0100300 pat-tech-hero__copy">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZFleet</span><span class="c-eyebrow-heading__text">Assign Missions, Adjust Routes, and Keep Vehicles Moving</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph -->
        <p>EZFleet is a fleet management system for planning missions, supervising driverless vehicles, and reviewing operational performance. Track vehicle locations, mission progress, battery status, and arrival estimates in real time, then assign work and adjust routes as conditions change.</p>
        <!-- /wp:paragraph -->
        <!-- wp:paragraph -->
        <p>Area Management prevents blockages on busy routes with controlled access to defined zones so only one vehicle enters at a time. Fleets move safely and predictably, even as traffic and mission volumes increase.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->

<!-- wp:generateblocks/element {"uniqueId":"b0100400","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-tech-features"} -->
<div class="alignfull o-section o-section--flush pat-tech-features">

    <!-- wp:generateblocks/element {"uniqueId":"b0100500","tagName":"div","className":"pat-tech-features__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0100500{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-b0100500{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0100500 pat-tech-features__list">
        <?php foreach ( $features as $i => $feature ) : ?>
        <?php $gb = sprintf( 'b01006%02x', $n6 = ( $n6 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-feature","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(16px,1.167vw,28px)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;column-gap:clamp(16px,1.167vw,28px);display:flex}"} -->
        <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-tech-feature">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
            <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/technology/' . $icons[ $i ] ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:paragraph {"className":"pat-tech-feature__text"} -->
            <p class="pat-tech-feature__text"><?php echo esc_html( $feature ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
