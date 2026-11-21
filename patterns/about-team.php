<?php
/**
 * Title: About — Team
 * Slug: launchpad/about-team
 * Categories: text, columns
 * Inserter: no
 * Description: Team intro with a careers button beside a three-column grid of flip cards: a portrait with name and role on the front; name, LinkedIn link, role and bio on the back (long bios scroll inside the card).
 */

defined( 'ABSPATH' ) || exit;

$members = array(
	array( 'team-richard-reno.webp', 'Richard Reno', 'Chief Executive Officer (CEO)', 'With 25 years of global leadership experience, Rich brings a strong engineering foundation coupled with deep business acumen. He has a proven track record of transforming, growing, and managing diverse global product lines, functions, and business segments. His leadership style and strategic approach have consistently driven success across various industries, positioning him as a key driver in TractEasy’s continued growth and innovation.' ),
	array( 'team-benedikt-sperling.webp', 'Benedikt Sperling', 'Chief Commercial Officer (CCO)', 'As a specialist in business development, from a background in the renewable energy industry and construction engineering, Benedikt is experienced at building teams, processes, creating alliances and partnerships, and entering new markets with complex technologies.' ),
	array( 'team-benieke-schott.webp', 'Benieke Schott', 'Chief Marketing Officer (CMO)', 'Driving the company’s marketing strategy as it scales and evolves, Benieke is focused on solidifying TractEasy’s position as a leader in autonomous technology. She excels in relationship-building, project management, and creating authentic messaging that delivers results. A fearless optimist and strategist, she is committed to continuing to take the autonomous towing narrative to the next level.' ),
	array( 'team-morgan-gresens.webp', 'Morgan Gresens', 'Chief Strategy Officer (CSO)', 'Morgan brings more than a decade of leadership experience across product management, marketing, operations, and business transformation. Known for building high-performing teams, enhancing customer experiences, translating strategy into execution, Morgan plays a key role in ensuring the organization scales effectively – delivering exceptional customer outcomes and reinforcing TractEasy’s position as a leader in autonomous solutions.' ),
	array( 'team-shailesh-kumar.webp', 'Shailesh Kumar', 'Chief Customer Success Officer (CCSO)', 'Bio coming soon.' ),
	array( 'team-richard-florent.webp', 'Richard Florent', 'Chief Technical Officer (CTO)', 'Bio coming soon.' ),
	array( 'team-edouard-booss.webp', 'Edouard Booss', 'Chief Financial Officer (CFO)', 'Bio coming soon.' ),
	array( 'team-yury-rodriguez.webp', 'Yury Rodriguez', 'HR Director', 'Bio coming soon.' ),
	array( 'team-zohra-sadouki.webp', 'Zohra Sadouki', 'Legal Director', 'Bio coming soon.' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"c0300100","tagName":"div","align":"full","className":"alignfull o-section pat-about-team"} -->
<div class="alignfull o-section pat-about-team">

    <!-- wp:generateblocks/element {"uniqueId":"c0300200","tagName":"div","className":"pat-about-team__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,506fr) minmax(0,1584fr)","columnGap":"clamp(24px,1.375vw,33px)","rowGap":"clamp(24px,1.375vw,33px)","alignItems":"start","@media (max-width:1319px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0300200{align-items:start;column-gap:clamp(24px,1.375vw,33px);display:grid;grid-template-columns:minmax(0,506fr) minmax(0,1584fr);row-gap:clamp(24px,1.375vw,33px)}@media (max-width:1319px){.gb-element-c0300200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-c0300200 pat-about-team__inner">

        <!-- wp:generateblocks/element {"uniqueId":"c0300300","tagName":"div","className":"pat-about-team__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(12px,0.833vw,20px)"},"css":".gb-element-c0300300{display:flex;flex-direction:column;row-gap:clamp(12px,0.833vw,20px)}"} -->
        <div class="gb-element-c0300300 pat-about-team__intro">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">TLD Robotics Team</span><span class="c-eyebrow-heading__text">Meet the People Moving Autonomy Forward</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">TLD Robotics is growing fast, with vehicles running at more than 35 sites across four continents and new deployments underway. Meet the leaders guiding that growth, and explore opportunities to join a team whose work shows up on real ramps and production floors every day.</p>
            <!-- /wp:paragraph -->

            <!-- wp:generateblocks/element {"uniqueId":"e0400100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-e0400100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
            <div class="gb-element-e0400100 c-buttons pat-buttons">
                <!-- wp:generateblocks/text {"uniqueId":"e0400200","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--teal-2"} -->
                <a class="gb-text c-btn c-btn--teal-2" href="#">Join Our Team</a>
                <!-- /wp:generateblocks/text -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"c0300400","tagName":"div","className":"pat-about-team__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:499px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-c0300400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}@media (max-width:991px){.gb-element-c0300400{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:499px){.gb-element-c0300400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-c0300400 pat-about-team__grid">
            <?php foreach ( $members as $member ) : ?>
            <?php $gb = sprintf( 'c03005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-about-member"} -->
            <div class="pat-about-member">
                <?php echo launchpad_pattern_image_block( 'about/' . $member[0], array( 'class' => 'pat-about-member__photo', 'alt' => $member[1] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                <?php $gb = sprintf( 'c03006%02x', $n6 = ( $n6 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-about-member__body"} -->
                <div class="pat-about-member__body">
                    <!-- wp:heading {"level":3,"className":"pat-about-member__name"} -->
                    <h3 class="wp-block-heading pat-about-member__name"><?php echo esc_html( $member[1] ); ?></h3>
                    <!-- /wp:heading -->
                    <!-- wp:paragraph {"className":"pat-about-member__role"} -->
                    <p class="pat-about-member__role"><?php echo esc_html( $member[2] ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->

                <?php // Back of the card: shown on hover, focus or tap (src/js/modules/team-cards.js). ?>
                <?php $gb = sprintf( '%02x', $n6 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"c03007<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-about-member__back"} -->
                <div class="pat-about-member__back">
                    <!-- wp:generateblocks/element {"uniqueId":"c03008<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-about-member__back-name"} -->
                    <div class="pat-about-member__back-name">
                        <!-- wp:paragraph {"className":"pat-about-member__name"} -->
                        <p class="pat-about-member__name"><?php echo esc_html( $member[1] ); ?></p>
                        <!-- /wp:paragraph -->
                        <!-- wp:generateblocks/text {"uniqueId":"c03009<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"#"},"className":"pat-about-member__linkedin"} -->
                        <a class="gb-text pat-about-member__linkedin" href="#"><?php echo esc_html( $member[1] ); ?> on LinkedIn</a>
                        <!-- /wp:generateblocks/text -->
                    </div>
                    <!-- /wp:generateblocks/element -->
                    <!-- wp:paragraph {"className":"pat-about-member__role"} -->
                    <p class="pat-about-member__role"><?php echo esc_html( $member[2] ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:generateblocks/element {"uniqueId":"c0300a<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-about-member__bio"} -->
                    <div class="pat-about-member__bio">
                        <!-- wp:paragraph -->
                        <p><?php echo esc_html( $member[3] ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:generateblocks/element -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
