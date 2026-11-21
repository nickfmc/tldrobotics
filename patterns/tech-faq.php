<?php
/**
 * Title: Technology — FAQ
 * Slug: launchpad/tech-faq
 * Categories: text
 * Inserter: no
 * Description: Light FAQ section: bordered intro panel with a contact button beside two Accordion blocks.
 */

defined( 'ABSPATH' ) || exit;

$columns = array(
	array(
		array( 'What is EZFleet?', 'EZFleet is TLD Robotics’ fleet management software for coordinating driverless vehicles, including EZTow and EZDolly. It brings mission assignment, live vehicle supervision, and performance reporting into one system. Operators can see where vehicles are, what they’re working on, and how missions are progressing, helping teams coordinate material movement across airport and industrial sites.', false ),
		array( 'What is an autonomous driving system?', 'An autonomous driving system, also called an automated driving system (ADS), combines hardware and software to perform a vehicle’s driving tasks. It interprets the surroundings and controls steering, acceleration, and braking within defined operating conditions. Fleet management software has a different role, coordinating the missions assigned to those vehicles.', true ),
		array( 'How does TLD Robotics’ ADS technology work?', 'TLD Robotics’ ADS technology works by combing sensor data with navigation software to determine the vehicle’s position, detect obstacles, and guide movement along a qualified route. On EZTow, navigation inputs include LiDAR, camera data, GNSS, odometry, and an inertial measurement unit. Vehicle safety systems support controlled stopping, while EZFleet handles mission coordination and gives operators visibility into fleet activity.', false ),
		array( 'How does TLD Robotics’ fleet management system work?', 'TLD Robotics’ fleet management system, EZFleet, works by receiving location, operating status, battery level, and mission information from connected vehicles. Its dispatcher assigns missions to available vehicles, plans paths through the configured route network, and calculates arrival estimates. Operators follow progress and manage missions through the control center or mobile Field App. Reporting tools show usage and performance over time, while APIs share selected fleet data with compatible site systems.', false ),
	),
	array(
		array( 'How do I connect EZFleet to my existing systems and technology?', 'To connect EZFleet to your existing technology stack, you will primarily utilize its built-in, developer-friendly Application Programming Interfaces (APIs) and integration frameworks. Because EZFleet is built on TLD Robotics’ autonomous driving technology, it is purpose-built to act as a bridge between driverless ground support equipment, like EZTow tractor or EZDolly, and existing facilities. If you are preparing for deployment, it is highly recommended to reach out to the TLD Robotics engineering team via the contact page.', false ),
		array( 'Does EZFleet require facility or infrastructure modifications?', 'No infrastructure changes are required. EZFleet relies on a vehicle’s onboard sensor suite (such as 3D/2D lidars, GPS, odometry, and depth cameras). Because connected vehicles map and understand their environment in real time, you do not need to install magnetic tape, reflective targets, or specialized beacons in your warehouse or airfield.', true ),
		array( 'How does the system handle mixed traffic and unexpected obstacles?', 'EZFleet is built for Level 4 autonomous driving, meaning it operates completely driverless within designated environments. The system continuously processes data from the surrounding environment. If a pedestrian, manual forklift, or baggage cart crosses its path, the software initiates an immediate slowdown or full stop. Once the path is clear, it automatically resumes its mission.', false ),
		array( 'Is the system restricted to TLD vehicles?', 'No. EZFleet is an open architecture system. While it is natively optimized for EZTow or EZDolly, the system is designed to integrate with different types of autonomous vehicle classes and legacy transport systems to enable management of an entire heterogeneous fleet from a single screen.', false ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"b0800100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-faq"} -->
<div class="alignfull o-section pat-tech-faq">

    <!-- wp:generateblocks/element {"uniqueId":"b0800200","tagName":"div","className":"pat-tech-faq__inner","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.583vw,38px)","rowGap":"clamp(24px,1.583vw,38px)","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0800200{align-items:start;column-gap:clamp(24px,1.583vw,38px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.583vw,38px)}@media (max-width:1319px){.gb-element-b0800200{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-b0800200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-b0800200 pat-tech-faq__inner">

        <!-- wp:generateblocks/element {"uniqueId":"b0800300","tagName":"div","className":"pat-tech-faq__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-b0800300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-b0800300 pat-tech-faq__intro">
            <!-- wp:heading {"className":"pat-tech-faq__title"} -->
            <h2 class="wp-block-heading pat-tech-faq__title">Frequently Asked Questions</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Learn how our ADS technology guides vehicle movement and how EZFleet supports fleet oversight. For questions about a particular route or operating environment, talk with our team.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"e1600100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e1600100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e1600100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e1600200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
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
                <p><?php echo esc_html( $item[1] ); ?></p>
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
