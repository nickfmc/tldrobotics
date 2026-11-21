<?php
/**
 * Title: FAQ — Two-column Accordion
 * Slug: launchpad/faq-accordion
 * Categories: text
 * Description: Dark section with two Accordion blocks side by side. Items open independently; every item shares the same open/closed styling.
 */

defined( 'ABSPATH' ) || exit;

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
<!-- wp:generateblocks/element {"uniqueId":"d0400100","tagName":"div","align":"full","className":"alignfull o-section c-faq pat-faq","styles":{"backgroundColor":"var(--wp--preset--color--tld-black)","color":"var(--wp--preset--color--white)"},"css":".gb-element-d0400100{background-color:var(--wp--preset--color--tld-black);color:var(--wp--preset--color--white)}"} -->
<div class="gb-element-d0400100 alignfull o-section c-faq pat-faq">

    <!-- wp:generateblocks/element {"uniqueId":"d0400200","tagName":"div","align":"wide","className":"alignwide pat-faq-accordion__cols","styles":{"display":"grid","gridTemplateColumns":"repeat(1,minmax(0,1fr))","columnGap":"clamp(2rem, 5vw, 6rem)","rowGap":"var(--wp--style--block-gap,1.5rem)","@media (max-width:781px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-d0400200{column-gap:clamp(2rem, 5vw, 6rem);display:grid;grid-template-columns:repeat(1,minmax(0,1fr));row-gap:var(--wp--style--block-gap,1.5rem)}@media (max-width:781px){.gb-element-d0400200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-d0400200 alignwide pat-faq-accordion__cols">
        <?php foreach ( $columns as $items ) : ?>
        <?php $gb = sprintf( 'd04003%02x', $n3 = ( $n3 ?? 0 ) + 1 ); ?>
        <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-faq-accordion__col"} -->
        <div class="pat-faq-accordion__col">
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
        <!-- /wp:generateblocks/element -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
