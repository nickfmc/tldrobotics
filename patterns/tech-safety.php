<?php
/**
 * Title: Technology — Safety
 * Slug: launchpad/tech-safety
 * Categories: text, columns
 * Inserter: no
 * Description: Same layout as Technology — How It Works (split head above an image and four icon + title + text cards), with a lead-in sentence under the heading and a two-paragraph intro (copy, closing question).
 */

defined( 'ABSPATH' ) || exit;

$icons = array( 'icon-safety-certified.svg', 'icon-safety-functions.svg', 'icon-safety-validation.svg', 'icon-safety-cybersecurity.svg' );
$cards = array(
	array( 'Certified Design: Built to the Standards for Driverless Vehicles', 'Our vehicles are CE marked in accordance with Regulation (EU) 2023/1230, the legal safety benchmark for machinery in Europe. They are developed under ISO 12100, which requires hazards to be identified and reduced at the design stage, and ISO 3691-4, the standard written specifically for driverless industrial trucks and the environments they operate in.' ),
	array( 'Safety Functions: Reliability Measured, Not Assumed', 'ISO 13849 rates how reliably a safety function performs, from PLa to PLe. Our key functions, including trajectory deviation monitoring, emergency collision avoidance and speed monitoring, reach PLd, a level required where a failure could cause serious injury. An in-house safety computer works alongside the automated driving system, checking its decisions in real time.' ),
	array( 'Quality and Validation: Proven Before Deployment', 'Our development process runs under an ISO 9001:2015-certified Quality Management System, so every vehicle is designed, built and tested the same documented way. Each system is validated through simulation, testing on our own test site, and pilots and demonstrations on customer sites before it goes into operation.' ),
	array( 'Cybersecurity: Protected From Vehicle to Cloud', 'A vehicle that drives itself must also be protected from interference. Cybersecurity is built into our system development and covers onboard, offboard, cloud and operational environments. We align with IEC 62443, the international standard for industrial control system security, and run ongoing risk analysis, penetration testing and vulnerability monitoring as we prepare for the EU Cyber Resilience Act.' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0900100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-how pat-tech-safety"} -->
<div class="alignfull o-section pat-tech-how pat-tech-safety">

    <!-- wp:generateblocks/element {"uniqueId":"b0900200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,684fr) minmax(0,1404fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0900200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,684fr) minmax(0,1404fr);row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-b0900200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0900200 pat-tech-split-head">
        <!-- wp:generateblocks/element {"uniqueId":"b0900700","tagName":"div","className":"pat-tech-safety__title"} -->
        <div class="pat-tech-safety__title">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">Safety</span><span class="c-eyebrow-heading__text">Safety Engineered Into Every Movement</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"pat-tech-safety__lead"} -->
            <p class="pat-tech-safety__lead">Placing trust in autonomous vehicles means a safety system with a lot more than consumer-grade reliability.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
        <!-- wp:generateblocks/element {"uniqueId":"b0900600","tagName":"div","className":"pat-tech-split-head__lede pat-tech-safety__intro"} -->
        <div class="pat-tech-split-head__lede pat-tech-safety__intro">
            <!-- wp:paragraph -->
            <p>At TLD Robotics, we engineer and validate safety against internationally recognized standards used across heavy-duty vehicles, industrial machinery and driverless systems. They are supported by rigorous engineering, fault detection and independent safety monitoring. Our dedicated safety computer continuously monitors critical functions including speed, trajectory deviation and collision avoidance, independently of the autonomous driving system.</p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"className":"pat-tech-safety__question"} -->
            <p class="pat-tech-safety__question">Before deploying autonomy, one question matters above all: how safe is the technology you are trusting to operate without a driver?</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"b0900300","tagName":"div","className":"pat-tech-how__body","styles":{"display":"grid","gridTemplateColumns":"minmax(0,684fr) minmax(0,1404fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0900300{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,684fr) minmax(0,1404fr);row-gap:32px}@media (max-width:991px){.gb-element-b0900300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0900300 pat-tech-how__body">

        <?php echo launchpad_pattern_image_block( 'eztow/eztow-hero-yard.webp', array( 'class' => 'pat-tech-how__media', 'alt' => 'EZTow autonomous tow tractor pulling a cargo dolly across a test yard' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"b0900400","tagName":"div","className":"pat-tech-how__list","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(32px,2vw,48px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0900400{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(32px,2vw,48px)}@media (max-width:767px){.gb-element-b0900400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-b0900400 pat-tech-how__list">
            <?php foreach ( $cards as $i => $card ) : ?>
            <?php $gb = sprintf( 'b09005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-how-item"} -->
            <div class="pat-tech-how-item">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
                <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/technology/' . $icons[ $i ] ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"className":"pat-tech-how-item__title"} -->
                <h3 class="wp-block-heading pat-tech-how-item__title"><?php echo esc_html( $card[0] ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $card[1] ); ?></p>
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
