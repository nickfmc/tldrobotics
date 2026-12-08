<?php
/**
 * Title: Home — Intro + Stats
 * Slug: launchpad/home-intro
 * Categories: text
 * Inserter: no
 * Description: Dark band with intro copy, two buttons and four headline stats.
 */

defined( 'ABSPATH' ) || exit;

$stats = array(
	array( '250,000+', 'autonomous missions' ),
	array( '95%', 'mission success' ),
	array( '3 Weeks', 'from vehicle delivery to Level 4 operations' ),
	array( '35+', 'active sites' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"a0200100","tagName":"div","align":"full","className":"alignfull o-section pat-home-intro"} -->
<div class="alignfull o-section pat-home-intro">

    <!-- wp:generateblocks/element {"uniqueId":"a0200200","tagName":"div","className":"pat-home-intro__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,686fr) minmax(0,1340fr)","columnGap":"clamp(32px,3.333vw,80px)","rowGap":"clamp(32px,3.333vw,80px)","alignItems":"start","@media (max-width:1200px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0200200{align-items:start;column-gap:clamp(32px,3.333vw,80px);display:grid;grid-template-columns:minmax(0,686fr) minmax(0,1340fr);row-gap:clamp(32px,3.333vw,80px)}@media (max-width:1200px){.gb-element-a0200200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0200200 pat-home-intro__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0200300","tagName":"div","className":"pat-home-intro__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"16px"},"css":".gb-element-a0200300{display:flex;flex-direction:column;row-gap:16px}"} -->
        <div class="gb-element-a0200300 pat-home-intro__copy">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">Expect More From Every Mission</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">TLD Robotics provides autonomous material handing systems for airports and industrial sites, leveraging fully driverless vehicle technology across complete routes — indoors and out. Backed by 75 years of ground support or airport experience and counting, it’s no wonder organizations worldwide trust our solutions to automate material movement safely, reliably, and at scale.</p>
            <!-- /wp:paragraph -->

            <!-- wp:generateblocks/element {"uniqueId":"e1000100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1000100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e1000100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e1000200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="/contact/">Get in Touch</a>
                <!-- /wp:generateblocks/text -->
                <!-- wp:generateblocks/text {"uniqueId":"e1000300","tagName":"a","htmlAttributes":{"href":"/about-us/"},"className":"c-btn c-btn--outline-light"} -->
                <a class="gb-text c-btn c-btn--outline-light" href="/about-us/">Learn More</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"a0200400","tagName":"div","className":"pat-home-intro__stats","styles":{"display":"grid","gridTemplateColumns":"minmax(0,348fr) minmax(0,176fr) minmax(0,305fr) minmax(0,214fr)","columnGap":"clamp(24px,3.333vw,80px)","rowGap":"clamp(24px,3.333vw,80px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"}},"css":".gb-element-a0200400{align-items:start;column-gap:clamp(24px,3.333vw,80px);display:grid;grid-template-columns:minmax(0,348fr) minmax(0,176fr) minmax(0,305fr) minmax(0,214fr);row-gap:clamp(24px,3.333vw,80px)}@media (max-width:991px){.gb-element-a0200400{grid-template-columns:repeat(2,minmax(0,1fr))}}"} -->
        <div class="gb-element-a0200400 pat-home-intro__stats">
            <?php foreach ( $stats as $stat ) : ?>
            <?php $gb = sprintf( 'a02005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-stat"} -->
            <div class="pat-home-stat">
                <!-- wp:paragraph {"className":"pat-home-stat__value"} -->
                <p class="pat-home-stat__value"><?php echo esc_html( $stat[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"pat-home-stat__label"} -->
                <p class="pat-home-stat__label"><?php echo esc_html( $stat[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
