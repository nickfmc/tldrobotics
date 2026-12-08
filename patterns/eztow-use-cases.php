<?php
/**
 * Title: EZTow — Use Cases
 * Slug: launchpad/eztow-use-cases
 * Categories: featured, columns
 * Inserter: no
 * Description: Light section: split head (eyebrow heading left, intro right) above two white use-case cards, each a photo beside a title, summary and button.
 */

defined( 'ABSPATH' ) || exit;

// Title, summary, link, image, alt.
$cases = array(
	array(
		'Bosch Automates Towing Across Three Shifts for 24/7 Operations',
		'At its Blaj facility in Romania, Bosch uses EZTow to automate towing along a 1.6-mile route across three shifts, seven days a week. Explore how the deployment fits into the plant’s existing manufacturing flow and supports Bosch’s goals to improve efficiency and safety while reducing operating costs.',
		'/success-stories/bosch-autonomous-tow-tractor/',
		'eztow/eztow-case-bosch.webp',
		'EZTow towing a cargo container across a concrete yard',
	),
	array(
		'Lufthansa Cargo Runs up to 120 Missions a Day',
		'At Frankfurt Airport, two EZTow vehicles operate around the clock, navigating gates and indoor and outdoor routes alongside other vehicles and pedestrians. See how Lufthansa Cargo made driverless towing part of its daily operations to ease the workload on employees, with up to 120 autonomous missions completed on peak days.',
		'#',
		'eztow/eztow-case-lufthansa.webp',
		'EZTow vehicles at an airport cargo area',
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0500100","tagName":"div","align":"full","className":"alignfull o-section pat-product-cases"} -->
<div class="alignfull o-section pat-product-cases">

    <!-- wp:generateblocks/element {"uniqueId":"f0500200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,508fr) minmax(0,1578fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0500200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,508fr) minmax(0,1578fr);row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-f0500200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0500200 pat-tech-split-head">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZTow Success Stories</span><span class="c-eyebrow-heading__text">See EZTow in Action</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph {"className":"pat-tech-split-head__lede is-style-subhead"} -->
        <p class="pat-tech-split-head__lede is-style-subhead">Learn how airport and industrial teams are putting EZTow to work in their day-to-day operations. Explore the challenges that led them to driverless towing, how they introduced the vehicles into existing workflows, and what deployment looks like on a working site. These stories connect the technology with the people, processes, and decisions behind it. Discover how EZTow could support your own routes and needs.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f0500300","tagName":"div","className":"pat-product-cases__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:1319px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0500300{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:1319px){.gb-element-f0500300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0500300 pat-product-cases__grid">
        <?php foreach ( $cases as $i => $case ) : ?>
        <?php
        $card = sprintf( 'f05004%02x', $i + 1 );
        $body = sprintf( 'f05005%02x', $i + 1 );
        $btns = sprintf( 'f05006%02x', $i + 1 );
        $btn  = sprintf( 'f05007%02x', $i + 1 );
        ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $card ); ?>","tagName":"article","className":"pat-product-case","styles":{"display":"grid","gridTemplateColumns":"minmax(0,455fr) minmax(0,450fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"20px","alignItems":"center","@media (max-width:599px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-<?php echo esc_attr( $card ); ?>{align-items:center;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,455fr) minmax(0,450fr);row-gap:20px}@media (max-width:599px){.gb-element-<?php echo esc_attr( $card ); ?>{grid-template-columns:minmax(0,1fr)}}"} -->
        <article class="gb-element-<?php echo esc_attr( $card ); ?> pat-product-case">
            <?php echo launchpad_pattern_image_block( $case[3], array( 'class' => 'pat-product-case__media', 'alt' => $case[4] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $body ); ?>","tagName":"div","className":"pat-product-case__body","styles":{"display":"flex","flexDirection":"column","alignItems":"flex-start","rowGap":"clamp(12px,0.833vw,20px)"},"css":".gb-element-<?php echo esc_attr( $body ); ?>{align-items:flex-start;display:flex;flex-direction:column;row-gap:clamp(12px,0.833vw,20px)}"} -->
            <div class="gb-element-<?php echo esc_attr( $body ); ?> pat-product-case__body">
                <!-- wp:heading {"level":3,"className":"pat-product-case__title"} -->
                <h3 class="wp-block-heading pat-product-case__title"><?php echo esc_html( $case[0] ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $case[1] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $btns ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $btns ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
                <div class="gb-element-<?php echo esc_attr( $btns ); ?> c-buttons pat-buttons">
                    <!-- wp:generateblocks/text {"uniqueId":"<?php echo esc_attr( $btn ); ?>","tagName":"a","htmlAttributes":{"href":"<?php echo esc_attr( $case[2] ); ?>","aria-label":"<?php echo esc_attr( 'Learn more: ' . $case[0] ); ?>"},"className":"c-btn c-btn--blue"} -->
                    <a class="gb-text c-btn c-btn--blue" href="<?php echo esc_attr( $case[2] ); ?>" aria-label="<?php echo esc_attr( 'Learn more: ' . $case[0] ); ?>">Learn More</a>
                    <!-- /wp:generateblocks/text -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
        </article>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
