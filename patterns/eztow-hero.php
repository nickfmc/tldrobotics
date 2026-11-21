<?php
/**
 * Title: EZTow — Hero
 * Slug: launchpad/eztow-hero
 * Categories: featured
 * Inserter: no
 * Description: Product hero on the Technology hero layout: page heading beside a video poster, then an image beside the EZTow copy, closed by a band of three icon statements.
 */

defined( 'ABSPATH' ) || exit;

$icons    = array( 'icon-tow-shifts.svg', 'icon-tow-routing.svg', 'icon-tow-traffic.svg' );
$features = array(
	'Keep materials moving across shifts with autonomous towing built for always-on operation.',
	'Enable continuous routing across locations using existing infrastructure and systems.',
	'Support safer towing in mixed traffic with sensor-based navigation and safety controls.',
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0100100","tagName":"div","align":"full","className":"alignfull pat-tech-hero pat-product-hero","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1216fr) minmax(0,1184fr)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0100100{display:grid;grid-template-columns:minmax(0,1216fr) minmax(0,1184fr)}@media (max-width:991px){.gb-element-f0100100{grid-template-columns:minmax(0,1fr)}}"} -->
<div class="gb-element-f0100100 alignfull pat-tech-hero pat-product-hero">

    <!-- wp:generateblocks/element {"uniqueId":"f0100200","tagName":"div","className":"pat-tech-hero__copy pat-tech-hero__copy--intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"end"},"css":".gb-element-f0100200{align-self:end;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f0100200 pat-tech-hero__copy pat-tech-hero__copy--intro">
        <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Autonomous Tow Tractor</span><span class="c-eyebrow-heading__text">Drive More Output With 24/7 Driverless Towing</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:generateblocks/element -->

    <?php echo launchpad_pattern_image_block( 'hero-standin.webp', array( 'class' => 'pat-tech-hero__media pat-tech-hero__media--video', 'alt' => 'Play the EZTow video', 'href' => '#' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php echo launchpad_pattern_image_block( 'eztow/eztow-hero-side.webp', array( 'class' => 'pat-tech-hero__media', 'alt' => 'EZTow autonomous tow tractor seen from the side' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <!-- wp:generateblocks/element {"uniqueId":"f0100300","tagName":"div","className":"pat-tech-hero__copy","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)","alignSelf":"center"},"css":".gb-element-f0100300{align-self:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f0100300 pat-tech-hero__copy">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZTow</span><span class="c-eyebrow-heading__text">Connect Indoor and Outdoor Routes With One Electric Tow Tractor</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph -->
        <p>EZTow is an all-electric, autonomous tow tractor for airports and industrial sites. Run repeatable driverless towing routes alongside people and vehicles in concert with your existing logistics workflows. Your team can coordinate baggage, cargo, and material handling without driving every trip.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->

<!-- wp:generateblocks/element {"uniqueId":"f0100400","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-tech-features"} -->
<div class="alignfull o-section o-section--flush pat-tech-features">

    <!-- wp:generateblocks/element {"uniqueId":"f0100500","tagName":"div","className":"pat-tech-features__list","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0100500{column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-f0100500{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0100500 pat-tech-features__list">
        <?php foreach ( $features as $i => $feature ) : ?>
        <?php $gb = sprintf( 'f01006%02x', $i + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-tech-feature","styles":{"display":"flex","alignItems":"flex-start","columnGap":"clamp(16px,1.167vw,28px)"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{align-items:flex-start;column-gap:clamp(16px,1.167vw,28px);display:flex}"} -->
        <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-tech-feature">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-tech-icon"} -->
            <figure class="wp-block-image size-full pat-tech-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'img/eztow/' . $icons[ $i ] ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
            <!-- wp:paragraph {"className":"pat-tech-feature__text"} -->
            <p class="pat-tech-feature__text"><?php echo esc_html( $feature ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
