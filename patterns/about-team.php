<?php
/**
 * Title: About — Team
 * Slug: launchpad/about-team
 * Categories: text, columns
 * Inserter: no
 * Description: Team intro with a careers button beside a three-column grid of flip cards: a portrait with name and role on the front; name, LinkedIn link, role and bio on the back (long bios scroll inside the card).
 */

defined( 'ABSPATH' ) || exit;

// Photo, name, role, bio, LinkedIn URL ('' = no LinkedIn link on the card).
$members = array(
	array( 'team-richard-reno.webp', 'Richard Reno', 'Chief Executive Officer (CEO)', 'Richard Reno leads TLD Robotics with an extensive global leadership track record and a strong foundation in engineering. He has built and transformed international businesses, product lines and teams across complex industries. As CEO, he brings strategic direction and operational focus to the company’s growth, helping turn autonomous technology into dependable, scalable solutions for airports and industrial customers around the world today.', 'https://www.linkedin.com/in/richard-reno/' ),
	array( 'team-benedikt-sperling.webp', 'Benedikt Sperling', 'Chief Commercial Officer (CCO)', 'Benedikt Sperling leads commercial growth at TLD Robotics, drawing on experience in renewable energy, construction engineering and autonomous mobility. He has built international teams, forged strategic partnerships and opened new markets for complex technologies. As Chief Commercial Officer, he connects customer needs with practical solutions, helping airports and industrial operators adopt and scale driverless operations across global markets.', 'https://ae.linkedin.com/in/benedikt-sperling-zikesch-2432554b' ),
	array( 'team-benieke-schott.webp', 'Benieke Schott', 'Communications Director', 'Benieke Schott leads marketing at TLD Robotics, bringing global communications and leadership experience and years at EasyMile and TractEasy. She combines clear storytelling with relationship-building, brand strategy and practical hands-on execution. As Communications Director, she helps make the value of autonomy tangible to customers, partners, teams and media, building its position as driverless operations scale across airports and industrial sites.', 'https://www.linkedin.com/in/beniekeschott/' ),
	array( 'team-morgan-gresens.webp', 'Morgan Gresens', 'Chief Strategy Officer (CSO)', 'Morgan Gresens leads strategy at TLD Robotics, bringing more than a decade of experience in product management, marketing, operations and business transformation. She has helped businesses improve performance, deliver growth and build strong teams. As Chief Strategy Officer, she turns priorities into action, supporting the company’s international expansion while keeping operational excellence and customer outcomes at the heart of decision-making.', 'https://www.linkedin.com/in/morgan-gresens-1a14438a' ),
	array( 'team-shailesh-kumar.webp', 'Shailesh Kumar', 'Chief Customer Success Officer (CCSO)', 'Shailesh Kumar leads customer success at TLD Robotics, drawing on experience in aviation, air cargo and ground operations, including leadership roles at Amazon Air and United Airlines. He has helped launch equipment programs and develop practical customer-focused logistics solutions at scale. As Chief Customer Success Officer, he oversees deployment, service and fleet performance, ensuring autonomous operations deliver lasting value for customers around the world.', 'https://lu.linkedin.com/in/shailesh-k-b9581221' ),
	array( 'team-richard-florent.webp', 'Florent Richard', 'Chief Product Development Officer (CPDO)', 'Florent Richard leads technology at TLD Robotics, drawing on engineering leadership in autonomous mobility and industrial systems. His focus is on connecting software development, vehicle integration and validation with the realities of daily operations. As Chief Product Development Officer, he guides engineering and development teams, helping customers deploy driverless technology safely, reliably and at scale in demanding operational environments worldwide.', 'https://www.linkedin.com/in/florent-richard-61b4a944/' ),
	array( 'team-edouard-booss.webp', 'Edouard Booss', 'Chief Financial Officer (CFO)', 'Edouard Booss leads finance at TLD Robotics, bringing experience in financial management across technology and industrial businesses. Before joining, he held senior finance roles at blue chip multinationals. As Chief Financial Officer, he supports sound financial planning, strong financial discipline and informed investment decisions, helping the company build a resilient foundation for sustainable growth.', 'https://fr.linkedin.com/in/edouard-booss-9199939' ),
	array( 'team-yury-rodriguez.webp', 'Yury Rodriguez', 'HR Director', 'Yury Rodriguez leads human resources at TLD Robotics, bringing more than 15 years of experience supporting people and organizations in international business environments. With a broad HR background and a multilingual perspective, she focuses on building effective teams and a strong, inclusive culture. As HR Director, she supports talent development, organizational change and collaboration as the company grows across international markets.', 'https://fr.linkedin.com/in/yuryrodriguez' ),
	array( 'team-zohra-sadouki.webp', 'Zohra Sadouki', 'Legal Director', 'Zohra Sadouki leads legal affairs at TLD Robotics, building on her experience supporting corporate and business activities. Her work helps teams navigate legal obligations, manage business risk and establish clear frameworks for collaboration. As Legal Director, she supports contracts, governance and strategic partnerships behind international operations, enabling the company to grow responsibly while keeping legal considerations aligned with its broader business priorities.', 'https://www.linkedin.com/in/zohra-sadouki/' ),
	array( 'team-hani-majzoub.webp', 'Hani Majzoub', 'Executive Director, Strategic Partnerships', 'Hani Majzoub leads strategic partnerships at TLD Robotics, bringing more than 20 years of international experience across mobility, energy and technology. Before joining TLD, he held senior roles with leading automotive companies and multinational conglomerates, driving enterprise sales and energy activities across the Middle East, North Africa and Turkey, with additional international exposure to Europe, Germany and Japan. As Executive Director, Strategic Partnerships, he builds relationships that accelerate autonomous ground operations, drawing on his experience bringing new technologies to market across complex international environments.', 'https://ae.linkedin.com/in/majzoub' ),
	array( 'team-jin-gao.webp', 'Jin Gao', 'Director Sales and Service, China', 'Jin Gao leads sales and service for TLD Robotics in China, connecting customers with the commercial, technical and operational support needed to deploy autonomous solutions successfully. With a strong understanding of the Chinese market and customer environment, he supports opportunities from early engagement through deployment and ongoing service. As Director Sales and Service, China, he helps build long-term customer relationships and expand the adoption of driverless ground operations across this important market.', 'https://www.linkedin.com/in/jin-gao-237728454' ),
	array( 'team-david-croenne.webp', 'David Croenne', 'Chief of Staff', 'David Croenne serves as Chief of Staff and strategic advisor to the CEO of TLD Robotics, bringing extensive experience across autonomous mobility, software product management, quality and business operations. He has been with the company for more than 10 years, with roles spanning product management, fleet management and operational excellence. He coordinates leadership governance, oversees business operations, quality management and drives continuous improvement. His role focuses on strengthening organizational effectiveness, cross-functional alignment and the operating discipline needed to support TLD Robotics’ international growth and scalability.', 'https://www.linkedin.com/in/davidcroenne/' ),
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
                        <?php if ( ! empty( $member[4] ) ) : ?>
                        <!-- wp:generateblocks/text {"uniqueId":"c03009<?php echo esc_attr( $gb ); ?>","tagName":"a","htmlAttributes":{"href":"<?php echo esc_url( $member[4] ); ?>"},"className":"pat-about-member__linkedin"} -->
                        <a class="gb-text pat-about-member__linkedin" href="<?php echo esc_url( $member[4] ); ?>"><?php echo esc_html( $member[1] ); ?> on LinkedIn</a>
                        <!-- /wp:generateblocks/text -->
                        <?php endif; ?>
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
