<?php
/**
 * Title: EZDolly — FAQ
 * Slug: launchpad/dolly-faq
 * Categories: text
 * Inserter: no
 * Description: Light FAQ section: bordered intro panel with a contact button beside two Accordion blocks.
 */

defined( 'ABSPATH' ) || exit;

$columns = array(
	array(
		array( 'What is EZDolly?', 'EZDolly is an all-electric, fully driverless cargo dolly that moves unit load device (ULD) containers and pallets between storage and loading points. With up to {{15,432 lbs|7 t}} of capacity, turn-in-place maneuverability, and powered load transfer, EZDolly handles both the trip and the transfer. Airport and industrial operations teams use EZDolly to automate repeatable cargo routes and reduce manual handling where loads move between the vehicle and loading equipment.', false ),
		array( 'What is an autonomous cargo dolly?', 'An autonomous cargo dolly is a self-propelled vehicle that carries cargo directly on its deck and follows defined routes without an onboard driver. With EZDolly, you can automate both the movement of ULDs and pallets and their transfer to compatible loading equipment. Operators assign missions and oversee vehicle activity through EZFleet instead of driving each trip.', true ),
		array( 'How does TLD Robotics’ EZDolly work?', 'EZDolly works by following planned routes via autonomous navigation and multi-sensor localization during missions scheduled by operators. Centimeter-level positioning and turn-in-place maneuverability help the vehicle align with cargo loaders and caster decks for powered load transfer in tight spaces. Obstacle detection and fail-safe braking support safe travel, while EZFleet provides real-time vehicle tracking and connects fleet data with existing operations systems.', false ),
		array( 'What is EZDolly’s payload capacity, what types of cargo can it hold, and how maneuverable is it?', 'EZDolly is built on TLD’s rugged TF transporter platform and has a maximum load capacity of {{15,432 lbs|7 t}}. It is versatile and universally compatible with all major upper and lower deck Unit Load Devices (ULDs) and cargo pallet types, explicitly supporting full-width 96-inch ULDs. It also features a Zero Meter turning radius (360° maneuverability). Because it can rotate entirely on its own axis, EZDolly can navigate exceptionally cramped corridors, tightly packed aircraft stands, and complex baggage facilities where traditional tractor-and-trailer setups would get trapped or require wide-berth turns.', false ),
	),
	array(
		array( 'How does EZDolly transfer cargo and materials to and from other machinery?', 'EZDolly features an integrated, powered conveyance system. When EZDolly approaches cargo loaders or stationary caster decks, it utilizes advanced navigation software to achieve centimeter-level precision docking. Once aligned, its automated rollers transfer the ULDs or pallets directly onto the receiving deck without requiring manual human intervention or separate forklift usage.', false ),
		array( 'How are pallets and ULDs secured during transit?', 'To prevent cargo shifting during outdoor transit across bumpy airport ramps, EZDolly is equipped with heavy-duty automatic ULD/pallet locks rated for up to 5,000 kg (11,020 lbs). The locks automatically engage as soon as the cargo is fully loaded onto the dolly and disengage only when a secure docking and transfer sequence is initialized.', true ),
		array( 'What is EZDolly’s power source and battery life?', 'EZDolly runs on a zero-emission, high-capacity iBS Lithium-Ion battery. Designed for continuous fleet use, it utilizes an automatic charging setup. This allows the dolly to autonomously pull into designated charging pads for opportunistic fast-charging bursts during operational lulls, enabling 24/7 material handling.', false ),
		array( 'Can a human manually drive EZDolly if needed?', 'No. EZDolly does not have a manual driver’s station. Unlike EZTow, which has a steering wheel and pedals for hybrid operation, EZDolly is a purpose-built Level 4 autonomous vehicle. By eliminating the cabin entirely, the platform maximizes physical cargo space, optimizes loading efficiency, and reduces structural weight. If it needs to be relocated outside of its autonomous system, it is managed via remote supervisory control or specialized maintenance inputs.', false ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f3c00100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-faq"} -->
<div class="alignfull o-section pat-tech-faq">

    <!-- wp:generateblocks/element {"uniqueId":"f3c00200","tagName":"div","className":"pat-tech-faq__inner","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.583vw,38px)","rowGap":"clamp(24px,1.583vw,38px)","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3c00200{align-items:start;column-gap:clamp(24px,1.583vw,38px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.583vw,38px)}@media (max-width:1319px){.gb-element-f3c00200{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-f3c00200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f3c00200 pat-tech-faq__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f3c00300","tagName":"div","className":"pat-tech-faq__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-f3c00300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-f3c00300 pat-tech-faq__intro">
            <!-- wp:heading {"className":"pat-tech-faq__title"} -->
            <h2 class="wp-block-heading pat-tech-faq__title">Frequently Asked Questions</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Get answers about EZDolly’s load capacity, cargo transfers, charging, and operator controls.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"f3d00100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f3d00100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-f3d00100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"f3d00200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
                <a class="gb-text c-btn c-btn--white" href="/contact/">Contact Us</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php foreach ( $columns as $items ) : ?>
        <!-- wp:launchpad/accordion -->
        <div class="wp-block-launchpad-accordion c-accordion">
            <?php foreach ( $items as $item ) : ?>
            <!-- wp:launchpad/accordion-item<?php echo $item[2] ? ' {"isOpen":true}' : ''; ?> -->
            <details class="wp-block-launchpad-accordion-item c-accordion__item"<?php echo $item[2] ? ' open' : ''; ?>><summary class="c-accordion__summary"><h3 class="c-accordion__title"><?php echo esc_html( $item[0] ); ?></h3><span class="c-accordion__icon" aria-hidden="true"></span></summary><div class="c-accordion__content">
                <!-- wp:paragraph -->
                <p><?php echo launchpad_unit_text( $item[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div></details>
            <!-- /wp:launchpad/accordion-item -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:launchpad/accordion -->
        <?php endforeach; ?>

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
