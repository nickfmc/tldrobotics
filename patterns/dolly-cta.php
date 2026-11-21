<?php
/**
 * Title: EZDolly — Contact Module
 * Slug: launchpad/dolly-cta
 * Categories: call-to-action
 * Inserter: no
 * Description: The homepage contact module (image, heading, text, two buttons) with the EZDolly page copy. Straddles the dark and light sections.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"f3600100","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-home-cta"} -->
<div class="alignfull o-section o-section--flush pat-home-cta">

    <!-- wp:generateblocks/element {"uniqueId":"f3600200","tagName":"div","className":"pat-home-cta__panel","styles":{"display":"grid","gridTemplateColumns":"minmax(0,685fr) minmax(0,1372fr)","columnGap":"clamp(24px,2.625vw,63px)","rowGap":"clamp(24px,2.625vw,63px)","alignItems":"center","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f3600200{align-items:center;column-gap:clamp(24px,2.625vw,63px);display:grid;grid-template-columns:minmax(0,685fr) minmax(0,1372fr);row-gap:clamp(24px,2.625vw,63px)}@media (max-width:991px){.gb-element-f3600200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f3600200 pat-home-cta__panel">

        <?php echo launchpad_pattern_image_block( 'ezdolly/ezdolly-cta.webp', array( 'class' => 'pat-home-cta__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"f3600300","tagName":"div","className":"pat-home-cta__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-f3600300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-f3600300 pat-home-cta__body">
            <!-- wp:heading {"level":2,"className":"pat-home-cta__title"} -->
            <h2 class="wp-block-heading pat-home-cta__title">Ready To Streamline How You Handle and Transfer Cargo?</h2>
            <!-- /wp:heading -->

            <!-- wp:generateblocks/element {"uniqueId":"f3600400","tagName":"div","className":"pat-home-cta__row","styles":{"display":"flex","alignItems":"center","columnGap":"clamp(20px,2.5vw,60px)","rowGap":"clamp(20px,2.5vw,60px)","@media (max-width:991px)":{"alignItems":"flex-start","flexDirection":"column"}},"css":".gb-element-f3600400{align-items:center;column-gap:clamp(20px,2.5vw,60px);display:flex;row-gap:clamp(20px,2.5vw,60px)}@media (max-width:991px){.gb-element-f3600400{align-items:flex-start;flex-direction:column}}"} -->
            <div class="gb-element-f3600400 pat-home-cta__row">
                <!-- wp:paragraph -->
                <p>Reach out to learn how EZDolly can cut transfer times and increase throughput for your airport or industrial site. Talk to our team today.</p>
                <!-- /wp:paragraph -->
                <!-- wp:generateblocks/element {"uniqueId":"f3700100","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-f3700100{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
                <div class="gb-element-f3700100 c-buttons pat-buttons">
                    <!-- wp:generateblocks/text {"uniqueId":"f3700200","tagName":"a","htmlAttributes":{"href":"/contact/"},"className":"c-btn c-btn--white"} -->
                    <a class="gb-text c-btn c-btn--white" href="/contact/">Contact Us</a>
                    <!-- /wp:generateblocks/text -->
                    <!-- wp:generateblocks/text {"uniqueId":"f3700300","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--outline-light"} -->
                    <a class="gb-text c-btn c-btn--outline-light" href="#">Learn More</a>
                    <!-- /wp:generateblocks/text -->
                </div>
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
