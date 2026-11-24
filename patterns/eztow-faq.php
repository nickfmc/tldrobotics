<?php
/**
 * Title: EZTow — FAQ
 * Slug: launchpad/eztow-faq
 * Categories: text
 * Inserter: no
 * Description: Dark FAQ section: bordered intro panel with a contact button beside two Accordion blocks.
 */

defined( 'ABSPATH' ) || exit;

// Question, answer parts (a string is a paragraph, an array an ordered list), open on load.
$columns = array(
	array(
		array( 'What is EZTow?', array( 'EZTow is an all-electric, driverless tow tractor for airports, industrial facilities, and logistics sites. It pulls baggage carts and material-handling trailers along defined indoor and outdoor routes, including routes shared with other vehicles and pedestrians. Automating these towing runs reduces repetitive driving, controls transport costs, and frees your team for other work on site. Manual driving remains available for tasks that call for an operator at the wheel.' ), false ),
		array( 'What is an autonomous driving tow tractor?', array( 'An autonomous driving tow tractor uses onboard sensors and navigation software to pull carts or trailers along defined routes without a person driving each trip. It automates the driving portion of material transport. Loading, unloading, and trailer connections may still involve manual intervention unless those tasks are also automated.' ), true ),
		array( 'How does TLD Robotics’ EZTow work?', array( 'EZTow works by using LiDAR, cameras, satellite positioning, and motion sensors to locate itself, detect obstacles, and follow defined towing routes. Its autonomous driving system controls steering, speed, and braking while the tractor pulls attached carts or trailers between designated points. A safety controller, emergency stops, and audible and visual signals support operation in mixed traffic, within specified load, speed, and environmental limits. By integrating EZTow with TLD Robotics’ EZFleet, your team can assign missions and monitor vehicle activity from one control center.' ), false ),
		array( 'What is EZTow’s physical towing capacity?', array( 'EZTow has an autonomous towing capacity of up to {{30,865 lbs|14 t}} for standard ongoing autonomous logistics. Under specific configurations, its maximum physical towing threshold can reach up to {{55,116 lbs|25 t}}. It generates a rated drawbar pull of {{4,500 lbf|2,000 daN}}, allowing it to haul multiple heavy baggage or cargo carts simultaneously, far outperforming standard forklifts or pickup trucks.' ), false ),
	),
	array(
		array( 'Does EZTow operate reliably in inclement weather?', array( 'Yes. Unlike older Automated Guided Vehicles (AGVs) restricted to climate-controlled indoor environments, EZTow features a ruggedized, rainproof design specifically engineered for outdoor flightlines and industrial yards. Its sensor shielding mechanisms prevent water infiltration, and its autonomous driving software is uniquely programmed to filter out and analyze raindrops, heavy fog, and snow to ensure it won’t trigger false obstacle stops.' ), false ),
		array( 'What is EZTow’s turning radius and space requirement?', array( 'Despite its heavy pulling power, the vehicle is remarkably compact (measuring roughly {{10 ft 0 in|3,040 mm}} long by {{6 ft 2 in|1,889 mm}} wide). It has a turning radius of {{15 ft 7 in|4,750 mm}}, which allows it to navigate tight U-turns inside factory aisles and tightly packed airport gate corridors.' ), true ),
		array( 'What is EZTow’s battery type, runtime, and charging setup?', array( 'EZTow is entirely electric and zero-emission, offering two main battery configurations:', array( 'Lead-acid (80V / 620Ah)', 'Lithium-ion (80V / 544Ah)' ), 'Its heavy-duty power cycle is built to sustain 24/7 continuous operations. For organizations operating across three non-stop shifts, the autonomous tow tractor supports rapid battery swapping or opportunistic fast-charging schedules to eliminate extended downtime.' ), false ),
		array( 'Can a human driver still step in to operate EZTow?', array( 'Yes. EZTow features a hybrid operation mode. It is fully equipped with a standard driver’s cabin, complete with a steering wheel, pedals, and physical seating. If an operator needs to manually move the tractor out of a maintenance bay or drive it down an unmapped roadway, they can instantly toggle manual mode and drive it like a traditional utility vehicle.' ), false ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"f0c00100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-faq"} -->
<div class="alignfull o-section pat-tech-faq">

    <!-- wp:generateblocks/element {"uniqueId":"f0c00200","tagName":"div","className":"pat-tech-faq__inner","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.583vw,38px)","rowGap":"clamp(24px,1.583vw,38px)","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0c00200{align-items:start;column-gap:clamp(24px,1.583vw,38px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.583vw,38px)}@media (max-width:1319px){.gb-element-f0c00200{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-f0c00200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0c00200 pat-tech-faq__inner">

        <!-- wp:generateblocks/element {"uniqueId":"f0c00300","tagName":"div","className":"pat-tech-faq__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-f0c00300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-f0c00300 pat-tech-faq__intro">
            <!-- wp:heading {"className":"pat-tech-faq__title"} -->
            <h2 class="wp-block-heading pat-tech-faq__title">Frequently Asked Questions</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Get answers to some of the most frequently asked questions about EZTow. From how driverless towing works to where it fits in your operation, if you’re asking, we’re answering.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"f0d00100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f0d00100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-f0d00100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"f0d00200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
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
                <?php foreach ( $item[1] as $part ) : ?>
                <?php if ( is_array( $part ) ) : ?>
                <!-- wp:list {"ordered":true} -->
                <ol class="wp-block-list">
                    <?php foreach ( $part as $entry ) : ?>
                    <!-- wp:list-item -->
                    <li><?php echo launchpad_unit_text( $entry ); ?></li>
                    <!-- /wp:list-item -->
                    <?php endforeach; ?>
                </ol>
                <!-- /wp:list -->
                <?php else : ?>
                <!-- wp:paragraph -->
                <p><?php echo launchpad_unit_text( $part ); ?></p>
                <!-- /wp:paragraph -->
                <?php endif; ?>
                <?php endforeach; ?>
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
