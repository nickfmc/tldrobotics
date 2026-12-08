<?php
/**
 * Title: Promo — Two-up (Use Cases / About)
 * Slug: launchpad/promo-two-up
 * Categories: columns, call-to-action
 * Description: Two promo columns (eyebrow heading, intro, button, wide image) for a light section. Used under the News archive.
 */

defined( 'ABSPATH' ) || exit;

$promos = array(
	array( 'Success Stories', '70 Success Stories Lorem ipsum dolor site amet consect adipise elit mattis ligula', 'CTA to Success Stories', '/success-stories/', 'application-industrial.webp' ),
	array( 'About', '70 About Lorem ipsum dolor site amet consect adipise elit mattis ligula', 'CTA to About', '/about-us/', 'company-1.webp' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"d0800100","tagName":"div","align":"full","className":"alignfull o-section c-promo-two-up pat-promo-two-up"} -->
<div class="alignfull o-section c-promo-two-up pat-promo-two-up">

    <!-- wp:generateblocks/element {"uniqueId":"d0800200","tagName":"div","className":"c-promo-two-up__inner pat-promo-two-up__inner"} -->
    <div class="c-promo-two-up__inner pat-promo-two-up__inner">
        <?php foreach ( $promos as $promo ) : ?>
        <?php $gb = sprintf( 'd08003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-promo-two-up__item pat-promo-two-up__item"} -->
        <div class="c-promo-two-up__item pat-promo-two-up__item">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow"><?php echo esc_html( $promo[0] ); ?></span><span class="c-eyebrow-heading__text"><?php echo esc_html( $promo[1] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"c-promo-two-up__lede"} -->
            <p class="c-promo-two-up__lede">Up to 180 lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla mattis ligula consecteture.</p>
            <!-- /wp:paragraph -->
            <?php $gb = sprintf( 'e13001%02x', $b1 = ( $b1 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> c-buttons pat-buttons">
                <?php $gb = sprintf( 'e13002%02x', $b2 = ( $b2 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/text {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"<?php echo esc_url( $promo[3] ); ?>"},"className":"c-btn c-btn--blue"} -->
                <a class="gb-text c-btn c-btn--blue" href="<?php echo esc_url( $promo[3] ); ?>"><?php echo esc_html( $promo[2] ); ?></a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php echo launchpad_pattern_image_block( $promo[4], array( 'class' => 'c-promo-two-up__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
