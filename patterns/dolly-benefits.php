<?php
/**
 * Title: EZDolly — Benefits
 * Slug: launchpad/dolly-benefits
 * Categories: featured, text
 * Inserter: no
 * Description: Centred section head (eyebrow heading and intro) above a Media Accordion: opening an item swaps the image on the right.
 */

defined( 'ABSPATH' ) || exit;

// Title, image, copy. Every item uses the EZDolly render from the design.
$items = array(
	array( 'Power Faster, More Precise Cargo Transfers', 'ezdolly/ezdolly-render.webp', 'Reduce the manual work at each handoff. EZDolly uses multiple sensors for centimeter-level vehicle positioning and docks precisely even when loader locations vary. Powered conveyance moves cargo to and from loaders and caster decks.' ),
	array( 'Take on a Wider Mix of Cargo', 'ezdolly/ezdolly-render.webp', 'Handle a range of ULD containers and pallets with the same driverless vehicle. EZDolly supports major upper- and lower-deck ULD types and accommodates 96 × 125-inch loads, so you can change the load without changing the dolly.' ),
	array( 'Stay in Control With Real-Time Tracking', 'ezdolly/ezdolly-render.webp', 'Coordinate cargo transfers with a clear view of your fleet. EZFleet lets operators track vehicles in real time, schedule missions, and optimize routes. API integration connects fleet activity with existing operations management systems.' ),
	array( 'Make Tight Spaces More Accessible', 'ezdolly/ezdolly-render.webp', 'Reach loading points where room to move is limited. With up to 360-degree maneuverability, EZDolly can turn in place to navigate confined cargo areas and align with loading equipment for cargo transfer.' ),
	array( 'Keep Cargo Secure From Pickup to Handoff', 'ezdolly/ezdolly-render.webp', 'Automatic ULD and pallet stops use fail-safe activation to help restrain loads during travel. Obstacle detection and fail-safe braking add protection as EZDolly moves between loading points.' ),
	array( 'Simplify Charging, Reduce Downtime', 'ezdolly/ezdolly-render.webp', 'EZDolly runs on a lithium-ion battery and charges automatically. That means fewer charging tasks for your team and more time to keep cargo moving.' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3300100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-benefits pat-product-benefits"} -->
<div class="alignfull o-section pat-tech-benefits pat-product-benefits">

        <!-- wp:generateblocks/element {"uniqueId":"f3300200","tagName":"div","className":"pat-product-center-head","styles":{"display":"flex","flexDirection":"column","alignItems":"center","rowGap":"clamp(16px,1vw,24px)","textAlign":"center"},"css":".gb-element-f3300200{align-items:center;display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px);text-align:center}"} -->
        <div class="gb-element-f3300200 pat-product-center-head">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">EZDolly Benefits</span><span class="c-eyebrow-heading__text">Move More Cargo Through Every Shift With Automated Transfers</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Loads vary, loading points shift, and the next transfer is always waiting. EZDolly helps you make better use of confined spaces, handle different cargo types, and coordinate the vehicles that keep work moving through your site.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:launchpad/media-accordion -->
        <div class="wp-block-launchpad-media-accordion c-media-accordion"><div class="c-media-accordion__list">
            <?php foreach ( $items as $i => $item ) : ?>
            <?php
            $image = launchpad_pattern_image( $item[1] );
            $attrs = array_filter( array( 'mediaId' => $image['id'], 'isOpen' => 0 === $i ) );
            ?>
            <!-- wp:launchpad/media-accordion-item<?php echo $attrs ? ' ' . wp_json_encode( $attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
            <details class="wp-block-launchpad-media-accordion-item c-media-accordion__item"<?php echo 0 === $i ? ' open' : ''; ?>><summary class="c-media-accordion__summary"><h3 class="c-media-accordion__title"><?php echo esc_html( $item[0] ); ?></h3></summary><div class="c-media-accordion__panel"><figure class="c-media-accordion__media"><img src="<?php echo esc_url( $image['url'] ); ?>" alt=""<?php echo $image['id'] ? ' class="wp-image-' . (int) $image['id'] . '"' : ''; ?>/></figure><div class="c-media-accordion__content">
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $item[2] ); ?></p>
                <!-- /wp:paragraph -->
            </div></div></details>
            <!-- /wp:launchpad/media-accordion-item -->
            <?php endforeach; ?>
        </div></div>
        <!-- /wp:launchpad/media-accordion -->

</div>
<!-- /wp:generateblocks/element -->
