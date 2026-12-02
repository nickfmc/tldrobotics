<?php
/**
 * Title: Benefits — Media Accordion
 * Slug: launchpad/benefits-media-accordion
 * Categories: featured, text
 * Description: Centred eyebrow heading and intro, then a Media Accordion: one shared image on the right (an item can still be given its own). On small screens the image sits above the list.
 */

defined( 'ABSPATH' ) || exit;

$items = array(
	array( 'Tow Without Tailpipe Emissions' ),
	array( 'Reduce Hands-on Work at the Hitch' ),
	array( 'Connect Indoor and Outdoor Routes', 'Run routes through buildings and across outdoor work areas with the same tractor. EZTow’s specified operating range of {{-4 to 113 °F|-20 to +45 °C}} supports indoor and outdoor use, with rain and visibility limits defined for deployment planning.' ),
	array( 'Share Routes With Site Traffic' ),
	array( 'Consolidate Material Runs' ),
	array( 'Take the Wheel When Needed' ),
);
$placeholder = 'Up to 200 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur.';
$image = launchpad_pattern_image( 'application-airport.webp' );
?>
<!-- wp:generateblocks/element {"uniqueId":"d0200100","tagName":"div","align":"full","className":"alignfull o-section c-benefits pat-benefits","styles":{"backgroundColor":"var(--wp--preset--color--tld-black)","color":"var(--wp--preset--color--white)"},"css":".gb-element-d0200100{background-color:var(--wp--preset--color--tld-black);color:var(--wp--preset--color--white)}"} -->
<div class="gb-element-d0200100 alignfull o-section c-benefits pat-benefits">

    <!-- wp:generateblocks/element {"uniqueId":"d0200200","tagName":"div","className":"c-benefits__intro has-text-align-center pat-benefits__intro"} -->
    <div class="c-benefits__intro has-text-align-center pat-benefits__intro">
        <!-- wp:launchpad/eyebrow-heading -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">EZTow Benefits</span><span class="c-eyebrow-heading__text">Get More From Every Towing Route</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph -->
        <p>Driverless towing has to fit the work already happening on site. EZTow is an autonomous tow tractor that runs indoor and outdoor routes, works in dynamic environments, and connects with existing logistics systems. Airport and industrial operations teams use the baggage, cargo, and material handling tugger to manage deliveries with less manual oversight.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:launchpad/media-accordion<?php echo ( $block_attrs = array_filter( array( 'align' => 'wide', 'mediaId' => $image['id'] ) ) ) ? ' ' . wp_json_encode( $block_attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
    <div class="wp-block-launchpad-media-accordion alignwide c-media-accordion"><figure class="c-media-accordion__media c-media-accordion__media--shared"><img src="<?php echo esc_url( $image['url'] ); ?>" alt=""<?php echo $image['id'] ? ' class="wp-image-' . (int) $image['id'] . '"' : ''; ?>/></figure><div class="c-media-accordion__list">
        <?php foreach ( $items as $i => $item ) : ?>
        <?php
        $attrs = array_filter( array( 'isOpen' => 2 === $i ) );
        ?>
        <!-- wp:launchpad/media-accordion-item<?php echo $attrs ? ' ' . wp_json_encode( $attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
        <details class="wp-block-launchpad-media-accordion-item c-media-accordion__item"<?php echo 2 === $i ? ' open' : ''; ?>><summary class="c-media-accordion__summary"><h3 class="c-media-accordion__title"><?php echo esc_html( $item[0] ); ?></h3></summary><div class="c-media-accordion__panel"><div class="c-media-accordion__content">
            <!-- wp:paragraph -->
            <p><?php echo launchpad_unit_text( $item[1] ?? $placeholder ); ?></p>
            <!-- /wp:paragraph -->
        </div></div></details>
        <!-- /wp:launchpad/media-accordion-item -->
        <?php endforeach; ?>
    </div></div>
    <!-- /wp:launchpad/media-accordion -->

</div>
<!-- /wp:generateblocks/element -->
