<?php
/**
 * Title: Technology — System Benefits
 * Slug: launchpad/tech-benefits
 * Categories: featured, text
 * Inserter: no
 * Description: Split section head (eyebrow heading left, intro right) above a Media Accordion: one shared image on the right (an item can still be given its own).
 */

defined( 'ABSPATH' ) || exit;

$items = array(
	array( 'Keep Materials Flowing', 'Support continuous material movement with technology built for everyday operations. Precise positioning and intelligent path planning help vehicles navigate their routes safely and efficiently; and help teams focus on getting materials where they need to go.' ),
	array( 'Protect People in Shared Workspaces', 'Bring driverless vehicles into areas where people and other traffic are already working. Real-time, up to 360° obstacle detection and an integrated safety chain help vehicles respond predictably, with redundant braking paths and continuous self-diagnostics-built in.' ),
	array( 'Connect Indoor and Outdoor Routes, in Rain or Shine', 'Automate material movement through buildings and across outdoor work areas with automated driving technology built to operate in rain, fog, and snow. Mapping, sensor fusion, and positioning uses GNSS to support routes that extend beyond a single environment.' ),
	array( 'Match the Vehicle to the Work', 'Choose the vehicle platform your application needs without limiting the driving technology to a single vehicle type. Our platform-agnostic architecture supports tow tractors, cargo vehicles, and other industrial platforms.' ),
	array( 'Fit Automation into Your Existing Site', 'Build on the logistics processes you already use rather than designing your operation around a new system. Our automated driving system was built to integrate with existing workflows and install with minimal required infrastructure.' ),
	array( 'Support Your Safety and Compliance Requirements', 'Deploy technology with a CE-marked safety chain and adherence to standards covering functional safety (ISO 26262), machinery safety and risk reduction (ISO 12100 and ISO 13849-1), driverless industrial trucks (ISO 3691-4), and safety of the intended functionality (ISO 21448). These safeguards support predictable vehicle behavior in airport and industrial operations for safety and compliance.' ),
);
$image = launchpad_pattern_image( 'technology/ezfleet-benefit-routes.webp' );
?>
<!-- wp:generateblocks/element {"uniqueId":"b0200100","tagName":"div","align":"full","className":"alignfull o-section pat-tech-benefits"} -->
<div class="alignfull o-section pat-tech-benefits">

        <!-- wp:generateblocks/element {"uniqueId":"b0200200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-b0200200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-b0200200{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-b0200200 pat-tech-split-head">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">System Benefits</span><span class="c-eyebrow-heading__text">More Output. Safer Movement. Less Disruption.</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"pat-tech-split-head__lede"} -->
            <p class="pat-tech-split-head__lede">Keep materials moving, protect shared workspaces, and bring automation into the routes and processes your site already uses. TLD Robotics’ ADS technology combines autonomous navigation with integrated safety controls to support everyday airport and industrial work.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:launchpad/media-accordion<?php echo ( $block_attrs = array_filter( array( 'mediaId' => $image['id'] ) ) ) ? ' ' . wp_json_encode( $block_attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
        <div class="wp-block-launchpad-media-accordion c-media-accordion"><figure class="c-media-accordion__media c-media-accordion__media--shared"><img src="<?php echo esc_url( $image['url'] ); ?>" alt=""<?php echo $image['id'] ? ' class="wp-image-' . (int) $image['id'] . '"' : ''; ?>/></figure><div class="c-media-accordion__list">
            <?php foreach ( $items as $i => $item ) : ?>
            <?php
            $attrs = array_filter( array( 'isOpen' => 0 === $i ) );
            ?>
            <!-- wp:launchpad/media-accordion-item<?php echo $attrs ? ' ' . wp_json_encode( $attrs ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
            <details class="wp-block-launchpad-media-accordion-item c-media-accordion__item"<?php echo 0 === $i ? ' open' : ''; ?>><summary class="c-media-accordion__summary"><h3 class="c-media-accordion__title"><?php echo esc_html( $item[0] ); ?></h3></summary><div class="c-media-accordion__panel"><div class="c-media-accordion__content">
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $item[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div></div></details>
            <!-- /wp:launchpad/media-accordion-item -->
            <?php endforeach; ?>
        </div></div>
        <!-- /wp:launchpad/media-accordion -->

</div>
<!-- /wp:generateblocks/element -->
