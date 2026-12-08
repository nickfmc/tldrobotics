<?php
/**
 * Title: EZTow — Benefits
 * Slug: launchpad/eztow-benefits
 * Categories: featured, text
 * Inserter: no
 * Description: Centred section head (eyebrow heading and intro) above a Media Accordion: a 3D model viewer on the right, shared by every item.
 */

defined( 'ABSPATH' ) || exit;

// Title, copy. One image is shared by every item.
$items = array(
	array( 'Consolidate Material Runs', 'Group compatible carts or trailers into a single towing run instead of moving each load separately. EZTow supports trailer-based material transport, with towing load and train configuration assessed against the route and required clearances.' ),
	array( 'Choose Battery Options That Fit Your Fleet', 'Choose lead-acid or lithium-ion battery power to match your fleet’s charging plans and operational needs. EZTow gives you the flexibility to select the battery option that works for your site.' ),
	array( 'Connect Indoor and Outdoor Routes', 'Run routes through buildings and across outdoor work areas with the same tractor. EZTow’s specified operating range of {{-4 to 113 °F|-20 to +45 °C}}, along with rain and visibility parameters, supports reliable material handling across diverse weather conditions.' ),
	array( 'Reduce Hands-on Work at the Hitch', 'Spend less time connecting and disconnecting trailers. Equip EZTow with optional automatic hooking and unhooking to automate the coupling step as well as the towing route.' ),
	array( 'Share Routes With Site Traffic', 'Introduce manual or driverless towing alongside vehicles already working on site. EZTow is designed for mixed traffic, with LiDAR, a dedicated safety controller, emergency stops, and audible and visual signals supporting vehicle safety.' ),
	array( 'Take the Wheel When Needed', 'Automate regular towing routes and retain an onboard driving option for other tasks or interventions. EZTow supports autonomous and manual operation, with in-cabin controls that keep manual driving available when needed.' ),
);
$image = launchpad_pattern_image( 'product-eztow-cutout.webp' );
// 3D model from the Media Library (eztow-v2.glb); the image shows while it loads, or alone when the model is missing.
$model = launchpad_pattern_image( 'eztow/eztow-v2.glb' );
?>
<!-- wp:generateblocks/element {"uniqueId":"f0300100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-benefits pat-product-benefits"} -->
<div class="alignfull o-section pat-tech-benefits pat-product-benefits">

        <!-- wp:generateblocks/element {"uniqueId":"f0300200","tagName":"div","className":"pat-product-center-head","styles":{"display":"flex","flexDirection":"column","alignItems":"center","rowGap":"clamp(16px,1vw,24px)","textAlign":"center"},"css":".gb-element-f0300200{align-items:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px);text-align:center}"} -->
        <div class="gb-element-f0300200 pat-product-center-head">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZTow Benefits</span><span class="c-eyebrow-heading__text">Get More From Every Route</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Driverless towing has to fit the work already happening on site. EZTow is an autonomous tow tractor that runs indoor and outdoor routes, works in dynamic environments, and connects with existing logistics systems. Airport and industrial operations teams use the baggage, cargo, and material handling tugger to manage deliveries with less manual oversight.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:launchpad/media-accordion<?php echo ( $block_attrs = array_filter( array( 'mediaId' => $image['id'], 'modelId' => $model['id'] ) ) ) ? ' ' . wp_json_encode( $block_attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
        <div class="wp-block-launchpad-media-accordion c-media-accordion"><figure class="c-media-accordion__media c-media-accordion__media--shared"<?php echo $model['id'] ? ' data-model-src="' . esc_url( $model['url'] ) . '"' : ''; ?>><img src="<?php echo esc_url( $image['url'] ); ?>" alt=""<?php echo $image['id'] ? ' class="wp-image-' . (int) $image['id'] . '"' : ''; ?>/></figure><div class="c-media-accordion__list">
            <?php foreach ( $items as $i => $item ) : ?>
            <?php
            $attrs = array_filter( array( 'isOpen' => 0 === $i ) );
            ?>
            <!-- wp:launchpad/media-accordion-item<?php echo $attrs ? ' ' . wp_json_encode( $attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
            <details class="wp-block-launchpad-media-accordion-item c-media-accordion__item"<?php echo 0 === $i ? ' open' : ''; ?>><summary class="c-media-accordion__summary"><h3 class="c-media-accordion__title"><?php echo esc_html( $item[0] ); ?></h3></summary><div class="c-media-accordion__panel"><div class="c-media-accordion__content">
                <!-- wp:paragraph -->
                <p><?php echo launchpad_unit_text( $item[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div></div></details>
            <!-- /wp:launchpad/media-accordion-item -->
            <?php endforeach; ?>
        </div></div>
        <!-- /wp:launchpad/media-accordion -->

</div>
<!-- /wp:generateblocks/element -->
