<?php
/**
 * Title: About — FAQ
 * Slug: launchpad/about-faq
 * Categories: text
 * Inserter: no
 * Description: Dark FAQ section: bordered intro panel with a contact button beside two Accordion blocks.
 */

defined( 'ABSPATH' ) || exit;

$columns = array(
	array(
		array( 'What does TLD Robotics do?', 'TLD Robotics builds fully driverless tow tractors, cargo-handling vehicles, and fleet-management software for airports and industrial sites. Our vehicles run complete routes indoors and outdoors at more than 35 sites in over 10 countries, with more than 250,000 autonomous missions completed.', false ),
		array( 'What happened to TractEasy?', 'TractEasy is now TLD Robotics. The vehicles, the people, and the deployment record are the same, now under one name with TLD’s industrial base behind them. Every site, mission, and performance figure earned as TractEasy carries over, and customers now have one name, one contract, and one accountable partner for their driverless operations.', true ),
		array( 'What happened to EasyMile?', 'EasyMile is now TLD Robotics, uniting its proven autonomous technology, team and deployment record with TLD’s industrial capabilities. The experience and performance established under EasyMile remain unchanged, while customers benefit from a single brand, contract and accountable partner for their driverless operations.', false ),
		array( 'How is TLD Robotics affiliated with TLD?', 'TLD Robotics is a division of TLD, one of the world’s largest manufacturers of ground support equipment and part of ALVEST Group. Our vehicles are built fully electric on TLD production lines and backed by 75 years of TLD manufacturing, a global factory footprint, and a service network with people in every region where our vehicles operate.', false ),
		array( 'Who does TLD Robotics serve?', 'TLD Robotics serves airport and industrial operations that move material at scale. That includes ground handlers, airlines, and cargo operators, as well as automotive, manufacturing, and logistics sites running repeatable flows from the line to the yard.', false ),
	),
	array(
		array( 'What makes TLD Robotics different?', 'TLD Robotics has over 10 years of experience in autonomous vehicle technology, backed by TLD’s manufacturing power and 75+ years of GSE expertise. TLD Robotics is one of the few companies that both manufactures the vehicle and builds the autonomy into it at the factory, instead of retrofitting someone else’s vehicle. One vehicle is qualified for the entire route, indoors and outdoors, with no handoff between systems. Our fleet runs at roughly 95% availability with fewer than two manual takeovers per week, and every first deployment to date has succeeded.', false ),
		array( 'When was TLD Robotics founded and where is it headquartered?', 'TLD Robotics launched in September 2026 with headquarters in Chicago, IL, Toulouse, France, and Berlin, Germany and customer support locations around the world. The company carries forward TractEasy’s vehicles, team, and deployment record, and it supports customers through local teams in every region where its vehicles operate.', true ),
		array( 'Has TLD Robotics received any industry awards or recognition?', 'TLD Robotics’ strongest recognition comes from the standards its vehicles meet and the groups that shape the industry. Our vehicles are engineered to Performance Level d (PL d) under ISO 13849-1, carry CE marking, and use full sensor redundancy instead of camera-only perception. We also hold a seat on IATA’s autonomous ground support equipment working group and have cleared approvals under some of the industry’s strictest regulatory requirements.', false ),
		array( 'What challenges does TLD Robotics help customers solve?', 'TLD Robotics helps airports and industrial sites add material-moving capacity when driver roles are hard to fill, and improve safety and efficiency across repetitive, overnight, and outdoor work. We help customers pick the first route that can deliver measurable value, run it across indoor and outdoor zones without a second system, and expand from one vehicle to a fleet. Today, roughly half of our sites run more than one unit.', false ),
	),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"c0600100","tagName":"div","align":"full","className":"alignfull o-section pat-about-faq"} -->
<div class="alignfull o-section pat-about-faq">

    <!-- wp:generateblocks/element {"uniqueId":"c0600200","tagName":"div","className":"pat-about-faq__inner","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(24px,1.583vw,38px)","rowGap":"clamp(24px,1.583vw,38px)","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0600200{align-items:start;column-gap:clamp(24px,1.583vw,38px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(24px,1.583vw,38px)}@media (max-width:1319px){.gb-element-c0600200{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-c0600200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0600200 pat-about-faq__inner">

        <!-- wp:generateblocks/element {"uniqueId":"c0600300","tagName":"div","className":"pat-about-faq__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-c0600300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-c0600300 pat-about-faq__intro">
            <!-- wp:heading {"className":"pat-about-faq__title"} -->
            <h2 class="wp-block-heading pat-about-faq__title">Frequently Asked Questions</h2>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">Find answers to some of the most frequently asked questions about TLD Robotics, an industrial robotics company.</p>
            <!-- /wp:paragraph -->
            <!-- wp:generateblocks/element {"uniqueId":"e0200100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0200100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e0200100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e0200200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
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
