<?php
/**
 * Title: EZDolly — Hero
 * Slug: launchpad/dolly-hero
 * Categories: featured
 * Inserter: no
 * Description: Product hero on the Technology hero layout: page heading beside a video poster, then an image beside the EZDolly copy, closed by a band of three icon statements.
 */

defined( 'ABSPATH' ) || exit;

$icons    = array( 'icon-dolly-capacity.svg', 'icon-dolly-maneuver.svg', 'icon-dolly-positioning.svg' );
$features = array(
	'Transfer more cargo in fewer trips with up to {{15,432 lbs|7 t}} of capacity.',
	'Navigate tight spaces with 360° turn-in-place maneuverability.',
	'Make handoffs smoother with centimeter-level vehicle positioning.',
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3100100","tagName":"div","align":"full","className":"alignfull pat-tech-hero pat-product-hero","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1216fr) minmax(0,1184fr)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3100100{display:grid;grid-template-columns:minmax(0,1216fr) minmax(0,1184fr)}@media (max-width:991px){.gb-element-f3100100{grid-template-columns:minmax(0,1fr)}}"} -->
<div class="gb-element-f3100100 alignfull pat-tech-hero pat-product-hero">

    <!-- wp:generateblocks/element {"uniqueId":"f3100200","tagName":"div","className":"pat-tech-hero__copy pat-tech-hero__copy--intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"end"},"css":".gb-element-f3100200{align-self:end;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f3100200 pat-tech-hero__copy pat-tech-hero__copy--intro">
        <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Autonomous Dolly for Cargo Handling</span><span class="c-eyebrow-heading__text">Put Driverless Cargo Handling To Work Across Your Airport or Industrial Site</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:generateblocks/element -->

    <?php echo launchpad_pattern_image_block( 'hero-standin.webp', array( 'class' => 'pat-tech-hero__media pat-tech-hero__media--video', 'alt' => 'Play the EZDolly video', 'href' => '#' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php echo launchpad_pattern_image_block( 'ezdolly/ezdolly-hero.webp', array( 'class' => 'pat-tech-hero__media', 'alt' => 'EZDolly autonomous cargo dolly on an airport apron' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <!-- wp:generateblocks/element {"uniqueId":"f3100300","tagName":"div","className":"pat-tech-hero__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-f3100300{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f3100300 pat-tech-hero__copy">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZDolly</span><span class="c-eyebrow-heading__text">Keep Cargo Moving Where Space Is Tight and Positioning Matters</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph -->
        <p>EZDolly is an all-electric, fully driverless cargo dolly that moves containers and pallets between storage and loading points. Built for airports and industrial sites, the automated load transfer system handles tight turns with 360° maneuverability, has a maximum load capacity of 15,000 pounds, and docks with pinpoint accuracy to maximize throughput and eliminate manual intervention.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->

<!-- wp:generateblocks/element {"uniqueId":"f3100400","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-tech-features"} -->
<div class="alignfull o-section o-section--flush pat-tech-features">

    <!-- wp:generateblocks/element {"uniqueId":"f3100500","tagName":"div","className":"pat-tech-features__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3100500{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-f3100500{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f3100500 pat-tech-features__list">
        <?php foreach ( $features as $i => $feature ) : ?>
        <?php $gb = sprintf( 'f31006%02x', $i + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-feature","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(16px,1.167vw,28px)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;column-gap:clamp(16px,1.167vw,28px);display:flex}"} -->
        <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-tech-feature">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
            <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/ezdolly/' . $icons[ $i ] ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:paragraph {"className":"pat-tech-feature__text"} -->
            <p class="pat-tech-feature__text"><?php echo launchpad_unit_text( $feature ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
