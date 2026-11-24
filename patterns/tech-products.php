<?php
/**
 * Title: Technology — Products Two-up (EZTow / EZDolly)
 * Slug: launchpad/tech-products
 * Categories: columns, call-to-action
 * Inserter: no
 * Description: The two-up promo layout (eyebrow heading, intro, button, wide image) with the EZTow and EZDolly copy.
 */

defined( 'ABSPATH' ) || exit;

$promos = array(
	array(
		'Add Towing Capacity Without Adding Drivers with EZTow',
		'Free drivers from manual, repetitive towing runs with EZTow, our all-electric, driverless tow tractor. Move materials through buildings and across outdoor work areas in rain or shine with ADS technology that supports each trip with precise positioning, obstacle detection, and integrated safety control.',
		'Explore EZTow',
		'technology/ezfleet-promo-eztow.webp',
	),
	array(
		'Automate Cargo Loading and Transfers With EZDolly',
		'Carry containers and pallets up to {{15,432 lbs|7 t}} with EZDolly, an all-electric, fully driverless dolly with powered load transfer and ADS technology. Connect EZDolly to EZFleet to manage missions and monitor vehicle activity alongside the rest of your compatible fleet.',
		'Explore EZDolly',
		'technology/ezfleet-promo-ezdolly.webp',
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0600100","tagName":"div","align":"full","className":"alignfull o-section c-promo-two-up pat-tech-products"} -->
<div class="alignfull o-section c-promo-two-up pat-tech-products">

    <!-- wp:generateblocks/element {"uniqueId":"b0600200","tagName":"div","className":"c-promo-two-up__inner pat-tech-products__grid"} -->
    <div class="c-promo-two-up__inner pat-tech-products__grid">
        <?php foreach ( $promos as $promo ) : ?>
        <?php $gb = sprintf( 'b06003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-promo-two-up__item pat-tech-products__item"} -->
        <div class="c-promo-two-up__item pat-tech-products__item">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Powered by ADS Technology</span><span class="c-eyebrow-heading__text"><?php echo esc_html( $promo[0] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p><?php echo launchpad_unit_text( $promo[1] ); ?></p>
            <!-- /wp:paragraph -->
            <?php $gb = sprintf( 'e18001%02x', $b1 = ( $b1 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> c-buttons pat-buttons">
                <?php $gb = sprintf( 'e18002%02x', $b2 = ( $b2 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/text {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="#"><?php echo esc_html( $promo[2] ); ?></a>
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
