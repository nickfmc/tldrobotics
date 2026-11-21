<?php
/**
 * Title: Technology — How It Works
 * Slug: launchpad/tech-how
 * Categories: text, columns
 * Inserter: no
 * Description: Split section head (heading left, wide intro right) above an image and four icon + title + text steps.
 */

defined( 'ABSPATH' ) || exit;

$icons = array( 'icon-how-localization.svg', 'icon-how-path-planning.svg', 'icon-how-perception.svg', 'icon-how-safety-chain.svg' );
$steps = array(
	array( 'Localization: Pinpoint the Vehicle’s Position', 'The vehicle continuously checks its location using detailed maps, combined sensor data, and measurements of its own movement, with satellite positioning when available. Centimeter-level accuracy helps it stay on course through indoor and outdoor routes.' ),
	array( 'Path Planning: Determine a Safe, Efficient Route', 'The automated driving system evaluates the vehicle’s surroundings and determines a safe, efficient path forward. Certified safety logic governs those decisions to connect what the vehicle detects with how it moves.' ),
	array( 'Perception: Detect People, Objects, and Obstacles', 'Cameras, LiDAR, and radar provide an up to 360° view of the surrounding area. The system detects people, objects, and obstacles in real time, giving the vehicle the information it needs to navigate spaces shared with other traffic and pedestrians.' ),
	array( 'Safety Chain: Keep Vehicle Responses Under Control', 'A dedicated safety chain combines hardware and software to control the vehicle’s responses. Redundant braking paths, certified safety controllers, and continuous self-checks provide safeguards throughout operation.' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0400100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-how"} -->
<div class="alignfull o-section pat-tech-how">

    <!-- wp:generateblocks/element {"uniqueId":"b0400200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,684fr) minmax(0,1404fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0400200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,684fr) minmax(0,1404fr);row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-b0400200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0400200 pat-tech-split-head">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">How it works</span><span class="c-eyebrow-heading__text">How Our ADS Makes Driverless Movement Possible</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph {"className":"pat-tech-split-head__lede"} -->
        <p class="pat-tech-split-head__lede">Before a vehicle can move materials without a driver, it needs to know where it is, what’s around it, and how to proceed safely. Our ADS technology brings those functions together in a system that works across different vehicle platforms and fits into existing logistics processes. Explore how localization, perception, path planning, safety controls, and vehicle integration work together to make that possible.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"b0400300","tagName":"div","className":"pat-tech-how__body","styles":{"display":"grid","gridTemplateColumns":"minmax(0,684fr) minmax(0,1404fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0400300{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,684fr) minmax(0,1404fr);row-gap:32px}@media (max-width:991px){.gb-element-b0400300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0400300 pat-tech-how__body">

        <?php echo launchpad_pattern_image_block( 'technology/ezfleet-how-it-works.webp', array( 'class' => 'pat-tech-how__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"b0400400","tagName":"div","className":"pat-tech-how__list","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(32px,2vw,48px)","@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0400400{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(32px,2vw,48px)}@media (max-width:767px){.gb-element-b0400400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-b0400400 pat-tech-how__list">
            <?php foreach ( $steps as $i => $step ) : ?>
            <?php $gb = sprintf( 'b04005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-how-item"} -->
            <div class="pat-tech-how-item">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
                <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/technology/' . $icons[ $i ] ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"className":"pat-tech-how-item__title"} -->
                <h3 class="wp-block-heading pat-tech-how-item__title"><?php echo esc_html( $step[0] ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $step[1] ); ?></p>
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
