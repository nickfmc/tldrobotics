<?php
/**
 * Title: FAQ — Two-column Accordion
 * Slug: launchpad/faq-accordion
 * Categories: text
 * Description: Dark section with two Accordion blocks side by side. Items open independently; every item shares the same open/closed styling.
 */

$columns = array(
	array(
		array( 'What does TLD Robotics do?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
		array( 'What happened to TractEasy?', 'TractEasy is now TLD Robotics. The vehicles, the people, and the deployment record are the same, now under one name with TLD’s industrial base behind them. Every site, mission, and performance figure earned as TractEasy carries over, and customers now have one name, one contract, and one accountable partner for their driverless operations.', true ),
		array( 'What happened to EasyMile?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
		array( 'How is TLD Robotics affiliated with TLD?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
		array( 'Who does TLD Robotics serve?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
	),
	array(
		array( 'What makes TLD Robotics different?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
		array( 'When was TLD Robotics founded and where is it headquartered?', 'TLD Robotics launched in September 2026 and is headquartered in Toulouse, France. The company carries forward TractEasy’s vehicles, team, and deployment record, and it supports customers through local teams in every region where its vehicles operate.', true ),
		array( 'Has TLD Robotics received any industry awards or recognition?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
		array( 'What challenges does TLD Robotics help customers solve?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris.', false ),
	),
);
?>
<!-- wp:group {"align":"full","className":"o-section c-faq","backgroundColor":"tld-black","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-faq has-white-color has-tld-black-background-color has-text-color has-background">

    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"clamp(2rem, 5vw, 6rem)"}}}} -->
    <div class="wp-block-columns alignwide">
        <?php foreach ( $columns as $items ) : ?>
        <!-- wp:column -->
        <div class="wp-block-column">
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
        </div>
        <!-- /wp:column -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
