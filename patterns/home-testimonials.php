<?php
/**
 * Title: Home — Testimonials
 * Slug: launchpad/home-testimonials
 * Categories: text, testimonials
 * Inserter: no
 * Description: Testimonials block (quote slider) beside an image. Each quote has its own image; the image changes with the quote.
 */

defined( 'ABSPATH' ) || exit;

// Quote, who said it, and the image shown beside the slider while that quote is up.
// The same three run on every page that has this section;
// the product pages lead with a different one each (set per page in the editor).
$testimonials = array(
	array( '“Autonomous towing is a key building block for the future of airport operations. At Munich Airport, we are continuously exploring technologies that make our processes safer, more resilient, and more efficient. Partnering with TLD Robotics allows us to gain valuable operational insights and assess how driverless towing can support our long-term goals in digitalization and sustainable ground handling.”', 'Thomas Hoff Andersson, COO of Munich Airport', 'eztow/eztow-testimonial.webp' ),
	array( '“The project’s decisive factors included TLD Robotics’ ability to meet lead time expectations and infrastructure requirements, as well as the suitability of its vehicles for our specific logistics challenges.”', 'Major European Tier 1 automotive supplier', 'dolly/ezdolly-testimonial.webp' ),
	array( '“This is an important step forward for both dnata and the wider aviation industry … While autonomous vehicles have largely been limited to trials, this deployment brings the technology into regular, day-to-day operations. As global travel continues to rebound and operational demands increase, automation could be key to building smarter, safer and more resilient infrastructure.”', 'Jaffar Dawood, Divisional Senior Vice President for UAE Airport Operations at dnata', 'technology/ezfleet-testimonial.webp' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"a0700100","tagName":"div","align":"full","className":"alignfull o-section pat-home-testimonials"} -->
<div class="alignfull o-section pat-home-testimonials">

    <!-- wp:generateblocks/element {"uniqueId":"a0700200","tagName":"div","className":"pat-home-testimonials__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1403fr) minmax(0,684fr)","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0700200{align-items:start;column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,1403fr) minmax(0,684fr);row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-a0700200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0700200 pat-home-testimonials__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0700300","tagName":"div","className":"pat-home-testimonials__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0700300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a0700300 pat-home-testimonials__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Testimonials</span><span class="c-eyebrow-heading__text">What Our Customers Have To Say</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:launchpad/testimonials -->
            <?php foreach ( $testimonials as $testimonial ) : ?>
            <?php $quote_image = launchpad_pattern_image( $testimonial[2] ); ?>
            <!-- wp:launchpad/testimonial <?php echo serialize_block_attributes( array( 'quote' => $testimonial[0], 'name' => $testimonial[1], 'imageId' => $quote_image['id'], 'imageUrl' => $quote_image['url'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> /-->
            <?php endforeach; ?>
            <!-- /wp:launchpad/testimonials -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_image_block( $testimonials[0][2], array( 'class' => 'pat-home-testimonials__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
