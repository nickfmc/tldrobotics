<?php
/**
 * Title: Home — Intro + Stats
 * Slug: launchpad/home-intro
 * Categories: text
 * Inserter: no
 * Description: Dark band with intro copy, two buttons and four headline stats.
 */

$stats = array(
	array( '50,000+', 'autonomous missions' ),
	array( '10+', 'Countries' ),
	array( '35+', 'active sites' ),
	array( '75 YEARS', 'of TLD manufacturing' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"a0200100","tagName":"div","align":"full","className":"alignfull o-section pat-home-intro"} -->
<div class="alignfull o-section pat-home-intro">

    <!-- wp:generateblocks/element {"uniqueId":"a0200200","tagName":"div","className":"pat-home-intro__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,686fr) minmax(0,1340fr)","columnGap":"clamp(32px,3.333vw,80px)","rowGap":"clamp(32px,3.333vw,80px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0200200{align-items:start;column-gap:clamp(32px,3.333vw,80px);display:grid;grid-template-columns:minmax(0,686fr) minmax(0,1340fr);row-gap:clamp(32px,3.333vw,80px)}@media (max-width:991px){.gb-element-a0200200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0200200 pat-home-intro__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0200300","tagName":"div","className":"pat-home-intro__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"16px"},"css":".gb-element-a0200300{display:flex;flex-direction:column;row-gap:16px}"} -->
        <div class="gb-element-a0200300 pat-home-intro__copy">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">40 Name congue mollis heading</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">230 Sed varius aliquet dui, non laoreet mi pharetra vitae. Lorem etore est sodales, auctor nisl et efficitur massa integ molestie. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mialiquam in hendrerit urna.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--white"} -->
                <div class="wp-block-button c-btn--white"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"c-btn--outline-light"} -->
                <div class="wp-block-button c-btn--outline-light"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"a0200400","tagName":"div","className":"pat-home-intro__stats","styles":{"display":"flex","flexWrap":"wrap","columnGap":"clamp(24px,3.333vw,80px)","rowGap":"clamp(24px,3.333vw,80px)","justifyContent":"space-between"},"css":".gb-element-a0200400{column-gap:clamp(24px,3.333vw,80px);display:flex;flex-wrap:wrap;justify-content:space-between;row-gap:clamp(24px,3.333vw,80px)}"} -->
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
