<?php
/**
 * Title: About — What Makes Us Different
 * Slug: launchpad/about-difference
 * Categories: text, columns
 * Inserter: no
 * Description: Split section head, three bordered value cards (Mission and Vision stacked beside the taller Excellence card with its values list) and a three-photo strip.
 */

defined( 'ABSPATH' ) || exit;

$photos = array(
	array( 'about-strip-1.webp', 'Engineer working on a laptop beside a TLD Robotics vehicle' ),
	array( 'about-strip-2.webp', 'TLD Robotics logo on the side of a driverless vehicle' ),
	array( 'about-strip-3.webp', 'Team members monitoring vehicles from the operations room' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"c0200100","tagName":"div","align":"full","className":"alignfull o-section pat-about-difference"} -->
<div class="alignfull o-section pat-about-difference">

    <!-- wp:generateblocks/element {"uniqueId":"c0200200","tagName":"div","className":"pat-tech-split-head pat-about-difference__head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,732fr) minmax(0,1322fr)","columnGap":"clamp(20px,1.625vw,39px)","rowGap":"clamp(20px,1.625vw,39px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0200200{align-items:start;column-gap:clamp(20px,1.625vw,39px);display:grid;grid-template-columns:minmax(0,732fr) minmax(0,1322fr);row-gap:clamp(20px,1.625vw,39px)}@media (max-width:991px){.gb-element-c0200200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0200200 pat-tech-split-head pat-about-difference__head">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">What Makes TLD Robotics Different</span><span class="c-eyebrow-heading__text">Manufacturing, Technology, and Support Combined</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph {"className":"pat-tech-split-head__lede is-style-subhead"} -->
        <p class="pat-tech-split-head__lede is-style-subhead">We not only operate the world’s most widely distributed fleet of GSE vehicles, but with 95% availability and fewer than two manual takeovers per week, our autonomous solutions deliver reliable service with minimal manual intervention. From hooking and unhitching trailers to handling long-distance routes of up to 5km with ease, even in inclement weather, our self-drivers are built to safely navigate complex airport and industrial environments. They’re also backed by local teams on the ground and real-time remote monitoring fleet management technology. At TLD Robotics, the support we provide covers your every need, from installation to route planning and daily operations.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"c0200300","tagName":"div","className":"pat-about-values","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(16px,1.417vw,34px)","rowGap":"clamp(16px,1.417vw,34px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0200300{column-gap:clamp(16px,1.417vw,34px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(16px,1.417vw,34px)}@media (max-width:991px){.gb-element-c0200300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0200300 pat-about-values">

        <!-- wp:generateblocks/element {"uniqueId":"c0200400","tagName":"div","className":"pat-about-values__stack","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1.375vw,33px)"},"css":".gb-element-c0200400{display:flex;flex-direction:column;row-gap:clamp(16px,1.375vw,33px)}"} -->
        <div class="gb-element-c0200400 pat-about-values__stack">

            <!-- wp:generateblocks/element {"uniqueId":"c0200500","tagName":"div","className":"pat-about-value","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(20px,1.667vw,40px)","rowGap":"20px","@media (max-width:767px)":{"flexDirection":"column"}},"css":".gb-element-c0200500{align-items:flex-start;column-gap:clamp(20px,1.667vw,40px);display:flex;row-gap:20px}@media (max-width:767px){.gb-element-c0200500{flex-direction:column}}"} -->
            <div class="gb-element-c0200500 pat-about-value">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-about-value__icon"} -->
                <figure class="wp-block-image size-full pat-about-value__icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/about/icon-mission.svg' ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:generateblocks/element {"uniqueId":"c0200600","tagName":"div","className":"pat-about-value__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-c0200600{display:flex;flex-direction:column;row-gap:12px}"} -->
                <div class="gb-element-c0200600 pat-about-value__body">
                    <!-- wp:heading {"level":3,"className":"pat-about-value__title"} -->
                    <h3 class="wp-block-heading pat-about-value__title">Our Mission</h3>
                    <!-- /wp:heading -->
                    <!-- wp:paragraph {"className":"is-style-subhead"} -->
                    <p class="is-style-subhead">TLD Robotics brings vehicle engineering, autonomy, fleet software, deployment, and support together to help customers move from their first route to scaled operations without unnecessary systems, handoffs, or complexity.</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->

            <!-- wp:generateblocks/element {"uniqueId":"c0200700","tagName":"div","className":"pat-about-value","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(20px,1.667vw,40px)","rowGap":"20px","@media (max-width:767px)":{"flexDirection":"column"}},"css":".gb-element-c0200700{align-items:flex-start;column-gap:clamp(20px,1.667vw,40px);display:flex;row-gap:20px}@media (max-width:767px){.gb-element-c0200700{flex-direction:column}}"} -->
            <div class="gb-element-c0200700 pat-about-value">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-about-value__icon"} -->
                <figure class="wp-block-image size-full pat-about-value__icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/about/icon-vision.svg' ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:generateblocks/element {"uniqueId":"c0200800","tagName":"div","className":"pat-about-value__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-c0200800{display:flex;flex-direction:column;row-gap:12px}"} -->
                <div class="gb-element-c0200800 pat-about-value__body">
                    <!-- wp:heading {"level":3,"className":"pat-about-value__title"} -->
                    <h3 class="wp-block-heading pat-about-value__title">Our Vision</h3>
                    <!-- /wp:heading -->
                    <!-- wp:paragraph {"className":"is-style-subhead"} -->
                    <p class="is-style-subhead">We make autonomous operations a practical, scalable reality across airports and industrial sites worldwide.</p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->

        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"c0200900","tagName":"div","className":"pat-about-value pat-about-value--lead","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(20px,1.667vw,40px)","rowGap":"20px","@media (max-width:767px)":{"flexDirection":"column"}},"css":".gb-element-c0200900{align-items:flex-start;column-gap:clamp(20px,1.667vw,40px);display:flex;row-gap:20px}@media (max-width:767px){.gb-element-c0200900{flex-direction:column}}"} -->
        <div class="gb-element-c0200900 pat-about-value pat-about-value--lead">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-about-value__icon"} -->
            <figure class="wp-block-image size-full pat-about-value__icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/about/icon-excellence.svg' ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:generateblocks/element {"uniqueId":"c0201000","tagName":"div","className":"pat-about-value__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-c0201000{display:flex;flex-direction:column;row-gap:12px}"} -->
            <div class="gb-element-c0201000 pat-about-value__body">
                <!-- wp:heading {"level":3,"className":"pat-about-value__title"} -->
                <h3 class="wp-block-heading pat-about-value__title">Driven by Excellence</h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"className":"is-style-subhead"} -->
                <p class="is-style-subhead">We build ground support equipment for places that can’t afford downtime, from airport ramps and cargo hubs to three-shift production lines. Drawing on TLD’s 75 years of industrial experience, our solutions grow from a single route to a full fleet as your needs change. And with service teams and remote monitoring across more than 35 sites on four continents, we’re there to keep your operations running around the clock.</p>
                <!-- /wp:paragraph -->
                <!-- wp:list {"className":"pat-about-value__tags"} -->
                <ul class="wp-block-list pat-about-value__tags"><!-- wp:list-item -->
                <li>Excellence</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li>Expertise</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li>Trust</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li>Performance</li>
                <!-- /wp:list-item --></ul>
                <!-- /wp:list -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"c0201100","tagName":"div","className":"pat-about-strip","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0201100{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:767px){.gb-element-c0201100{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0201100 pat-about-strip">
        <?php foreach ( $photos as $photo ) : ?>
        <?php echo launchpad_pattern_image_block( 'about/' . $photo[0], array( 'class' => 'pat-about-strip__photo', 'alt' => $photo[1] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
