<?php
/**
 * Title: EZDolly — More Products (EZFleet / EZTow)
 * Slug: launchpad/dolly-products
 * Categories: columns, call-to-action
 * Inserter: no
 * Description: The two-up promo layout (eyebrow heading, intro, button, wide image) with the EZFleet and EZTow copy.
 */

defined( 'ABSPATH' ) || exit;

$promos = array(
	array(
		'Take Repetitive Cargo Runs Off Your Drivers’ Schedule',
		'Move cargo through indoor and outdoor work areas without assigning a driver to every trip. Our automated driving system (ADS) guides EZDolly with centimeter-level positioning, detects people and obstacles with 360° perception, and plans a safe path forward.',
		'Explore EZFleet',
		'ezdolly/ezdolly-promo-ezfleet.webp',
		'/products/autonomous-driving-system/',
	),
	array(
		'Automate Your Indoor and Outdoor Towing Routes With EZTow',
		'Bring more pulling power to your operation with EZTow, an electric, driverless tow tractor for indoor and outdoor routes. Add up to {{30,865 lbs|14 t}} of towing capacity alongside EZDolly’s powered cargo handling to automate more of the material movement across your site.',
		'Explore EZTow',
		'technology/ezfleet-promo-eztow.webp',
		'/products/autonomous-tow-tractor/',
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3800100","tagName":"div","align":"full","className":"alignfull o-section c-promo-two-up pat-tech-products"} -->
<div class="alignfull o-section c-promo-two-up pat-tech-products">

    <!-- wp:generateblocks/element {"uniqueId":"f3800200","tagName":"div","className":"c-promo-two-up__inner pat-tech-products__grid"} -->
    <div class="c-promo-two-up__inner pat-tech-products__grid">
        <?php foreach ( $promos as $promo ) : ?>
        <?php $gb = sprintf( 'f38003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-promo-two-up__item pat-tech-products__item"} -->
        <div class="c-promo-two-up__item pat-tech-products__item">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">More Products From TLD Robotics</span><span class="c-eyebrow-heading__text"><?php echo esc_html( $promo[0] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p><?php echo launchpad_unit_text( $promo[1] ); ?></p>
            <!-- /wp:paragraph -->
            <?php $gb = sprintf( 'f39001%02x', $b1 = ( $b1 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> c-buttons pat-buttons">
                <?php $gb = sprintf( 'f39002%02x', $b2 = ( $b2 ?? 0 ) + 1 ); ?>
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
