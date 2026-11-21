<?php
/**
 * Title: About — Hero
 * Slug: launchpad/about-hero
 * Categories: featured
 * Inserter: no
 * Description: Two-row split hero on the Technology hero layout: headline beside an autoplay video panel (Video block; the gradient and circuit graphic are overlays), then a photo beside the company intro, closed by a band of three icon statements.
 */

defined( 'ABSPATH' ) || exit;

$stats = array(
	array( 'icon-missions.svg', '250,000+ autonomous missions with a ~95% availability rate.' ),
	array( 'icon-global.svg', 'Operating across 10 countries on four continents.' ),
	array( 'icon-expertise.svg', '75 years of expertise across airports and industry worldwide.' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"c0100100","tagName":"div","align":"full","className":"alignfull pat-tech-hero pat-about-hero","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1216fr) minmax(0,1184fr)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0100100{display:grid;grid-template-columns:minmax(0,1216fr) minmax(0,1184fr)}@media (max-width:991px){.gb-element-c0100100{grid-template-columns:minmax(0,1fr)}}"} -->
<div class="gb-element-c0100100 alignfull pat-tech-hero pat-about-hero">

    <!-- wp:generateblocks/element {"uniqueId":"c0100200","tagName":"div","className":"pat-tech-hero__copy pat-tech-hero__copy--intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-c0100200{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-c0100200 pat-tech-hero__copy pat-tech-hero__copy--intro">
        <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Industrial Robotics Company</span><span class="c-eyebrow-heading__text">Autonomy Shouldn’t Stop at Proof of Concept. We Built It for the Ramp and the Factory Floor.</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"c0100300","tagName":"div","className":"pat-about-hero__art"} -->
    <div class="pat-about-hero__art">
        <!-- wp:video {"className":"pat-about-hero__video"} -->
        <figure class="wp-block-video pat-about-hero__video"></figure>
        <!-- /wp:video -->
    </div>
    <!-- /wp:generateblocks/element -->

    <?php echo launchpad_pattern_image_block( 'about/about-hero.webp', array( 'class' => 'pat-tech-hero__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <!-- wp:generateblocks/element {"uniqueId":"c0100400","tagName":"div","className":"pat-tech-hero__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-c0100400{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-c0100400 pat-tech-hero__copy">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">About TLD Robotics</span><span class="c-eyebrow-heading__text">Driverless Systems, Already at Work Across 35+ Sites Worldwide</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph -->
        <p>TLD Robotics, a division of TLD, develops fully driverless ground support equipment (GSE) vehicles and fleet-management technology for airport and industrial operations. Every day, our self-driving GSE vehicles move baggage between terminals, cargo to the warehouse, and parts from storage to the production line, across complete routes indoors and outdoors. Built fully electric on TLD production lines, our haulers and handlers arrive with autonomy engineered in at the factory. We design, manufacture, deploy, and support every solution as one accountable partner, from the first route to the full fleet.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->

<!-- wp:generateblocks/element {"uniqueId":"c0100500","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-tech-features pat-about-stats"} -->
<div class="alignfull o-section o-section--flush pat-tech-features pat-about-stats">

    <!-- wp:generateblocks/element {"uniqueId":"c0100600","tagName":"div","className":"pat-tech-features__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0100600{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-c0100600{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0100600 pat-tech-features__list">
        <?php foreach ( $stats as $stat ) : ?>
        <?php $gb = sprintf( 'c01007%02x', $n7 = ( $n7 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-feature","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(16px,1.167vw,28px)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;column-gap:clamp(16px,1.167vw,28px);display:flex}"} -->
        <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-tech-feature">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
            <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/about/' . $stat[0] ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:paragraph {"className":"pat-tech-feature__text"} -->
            <p class="pat-tech-feature__text"><?php echo esc_html( $stat[1] ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
