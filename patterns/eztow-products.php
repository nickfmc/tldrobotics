<?php
/**
 * Title: EZTow — More Products (EZFleet / EZDolly)
 * Slug: launchpad/eztow-products
 * Categories: columns, call-to-action
 * Inserter: no
 * Description: The two-up promo layout (eyebrow heading, intro, button, wide image) with the EZFleet and EZDolly copy.
 */

defined( 'ABSPATH' ) || exit;

$promos = array(
	array(
		'Power Driverless Towing With Precise, Safety-Controlled ADS Technology',
		'Automate towing runs with centimeter-level positioning, 360° perception, and intelligent path planning. Our automated driving system (ADS) gives EZTow the ability to locate itself, detect obstacles, and plan a safe path without a driver on board. Integrated safety controls govern how it moves and stops to help protect the people and equipment that share its routes.',
		'Explore EZFleet',
		'ezdolly/ezdolly-promo-ezfleet.webp',
		'/products/autonomous-driving-system/',
	),
	array(
		'Carry, Deliver, and Transfer Containers and Pallets With EZDolly',
		'EZDolly is an all-electric, driverless cargo dolly that carries containers and pallets up to {{15,432 lbs|7 t}} on its own deck. Complement EZTow’s trailer-based towing with precise docking and powered load transfers, so your team can automate more of the handling work at loading points.',
		'Explore EZDolly',
		'technology/ezfleet-promo-ezdolly.webp',
		'/products/autonomous-cargo-dolly/',
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0800100","tagName":"div","align":"full","className":"alignfull o-section c-promo-two-up pat-tech-products"} -->
<div class="alignfull o-section c-promo-two-up pat-tech-products">

    <!-- wp:generateblocks/element {"uniqueId":"f0800200","tagName":"div","className":"c-promo-two-up__inner pat-tech-products__grid"} -->
    <div class="c-promo-two-up__inner pat-tech-products__grid">
        <?php foreach ( $promos as $promo ) : ?>
        <?php $gb = sprintf( 'f08003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-promo-two-up__item pat-tech-products__item"} -->
        <div class="c-promo-two-up__item pat-tech-products__item">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">More Products From TLD Robotics</span><span class="c-eyebrow-heading__text"><?php echo esc_html( $promo[0] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p><?php echo launchpad_unit_text( $promo[1] ); ?></p>
            <!-- /wp:paragraph -->
            <?php $gb = sprintf( 'f09001%02x', $b1 = ( $b1 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> c-buttons pat-buttons">
                <?php $gb = sprintf( 'f09002%02x', $b2 = ( $b2 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/text {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"<?php echo esc_attr( $promo[4] ); ?>"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="<?php echo esc_attr( $promo[4] ); ?>"><?php echo esc_html( $promo[2] ); ?></a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php echo launchpad_pattern_image_block( $promo[3], array( 'class' => 'c-promo-two-up__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
