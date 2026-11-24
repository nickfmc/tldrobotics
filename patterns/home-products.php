<?php
/**
 * Title: Home — Products
 * Slug: launchpad/home-products
 * Categories: columns
 * Inserter: no
 * Description: Section heading and three Image Card blocks. Hover or focus reveals the gradient, copy and button (_home.scss).
 */

defined( 'ABSPATH' ) || exit;

// Image, eyebrow, title, text, button label, link.
$products = array(
	array( 'product-eztow.webp', 'EZTow Autonomous Tow Tractor', 'A Hauler That Moves Materials Indoors and Out, 24/7', 'Reduce costs, improve safety, and keep materials moving around the clock. EZTow is a turnkey autonomous towing solution for airport and industrial sites with {{30,865 lbs|14 t}} of towing capacity, indoor and outdoor flexibility, and seamless integration with the logistics systems your teams already use.', 'Discover the Benefits', '/products/autonomous-tow-tractor/' ),
	array( 'product-ezdolly.webp', 'EZDolly Autonomous Cargo Dolly', 'A Handler That Docks, Loads, and Delivers Cargo With Pinpoint Accuracy', 'Cut transfer times, boost throughput, and keep cargo moving safely. EZDolly is an autonomous cargo dolly that handles up to {{15,432 lbs|7 t}}, moves through tight spaces with up to 360° maneuverability, and connects to EZFleet or your existing operations system for full tracking and oversight.', 'Explore its Capabilities', '/products/autonomous-cargo-dolly/' ),
	array( 'product-ezfleet.webp', 'EZFleet Autonomous Driving System', 'Tech That Keeps Your Driverless Operations Moving', 'Bring autonomous driving and fleet management together to keep vehicles on task and people and assets safe. Our Autonomous Driving System supports vehicle operation, mission coordination, and fleet oversight, giving your team the technology to move materials and the visibility to manage operations.', 'See How it Works', '/products/autonomous-driving-system/' ),
);?>
<!-- wp:generateblocks/element {"uniqueId":"a0400100","tagName":"div","align":"full","className":"alignfull o-section pat-home-products"} -->
<div class="alignfull o-section pat-home-products">

    <!-- wp:generateblocks/element {"uniqueId":"a0400200","tagName":"div","className":"pat-home-products__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0400200{display:flex;flex-direction:column;row-gap:12px}"} -->
    <div class="gb-element-a0400200 pat-home-products__intro">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">What TLD Robotics Does</span><span class="c-eyebrow-heading__text">Automated Towing, Cargo Handling, and Fleet Management With One Accountable Partner</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"a0400300","tagName":"div","className":"pat-home-products__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.417vw,34px)","rowGap":"clamp(16px,1.417vw,34px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0400300{column-gap:clamp(16px,1.417vw,34px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.417vw,34px)}@media (max-width:991px){.gb-element-a0400300{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-a0400300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0400300 pat-home-products__grid">

        <?php foreach ( $products as $product ) : ?>
        <?php
        $n     = sprintf( '%02x', $card = ( $card ?? 0 ) + 1 );
        $image  = launchpad_pattern_image( $product[0] );
        $cutout = launchpad_pattern_image( str_replace( '.webp', '-cutout.webp', $product[0] ) );
        $attrs  = array(
            'imageId'        => $image['id'],
            'imageUrl'       => $image['url'],
            'revealImageId'  => $cutout['id'],
            'revealImageUrl' => $cutout['url'],
            'eyebrow'  => $product[1],
            'title'    => $product[2],
        );
        ?>
        <!-- wp:launchpad/image-card <?php echo serialize_block_attributes( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
        <!-- wp:paragraph -->
        <p><?php echo launchpad_unit_text( $product[3] ); ?></p>
        <!-- /wp:paragraph -->
        <!-- wp:generateblocks/element {"uniqueId":"a04010<?php echo esc_attr( $n ); ?>","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-a04010<?php echo esc_attr( $n ); ?>{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
        <div class="gb-element-a04010<?php echo esc_attr( $n ); ?> c-buttons pat-buttons">
            <!-- wp:generateblocks/text {"uniqueId":"a04011<?php echo esc_attr( $n ); ?>","tagName":"a","htmlAttributes":{"href":"<?php echo esc_attr( $product[5] ); ?>"},"className":"c-btn c-btn--outline-light"} -->
            <a class="gb-text c-btn c-btn--outline-light" href="<?php echo esc_url( $product[5] ); ?>"><?php echo esc_html( $product[4] ); ?></a>
            <!-- /wp:generateblocks/text -->
        </div>
        <!-- /wp:generateblocks/element -->
        <!-- /wp:launchpad/image-card -->
        <?php endforeach; ?>

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
