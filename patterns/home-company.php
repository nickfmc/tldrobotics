<?php
/**
 * Title: Home — Company
 * Slug: launchpad/home-company
 * Categories: columns
 * Inserter: no
 * Description: Company copy and button beside two images, over the world map.
 */
?>
<!-- wp:generateblocks/element {"uniqueId":"a0900100","tagName":"div","align":"full","className":"alignfull o-section pat-home-company"} -->
<div class="alignfull o-section pat-home-company">

    <!-- wp:generateblocks/element {"uniqueId":"a0900200","tagName":"div","className":"pat-home-company__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1003fr) minmax(0,1043fr)","columnGap":"clamp(32px,3.083vw,74px)","rowGap":"clamp(32px,3.083vw,74px)","alignItems":"center","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0900200{align-items:center;column-gap:clamp(32px,3.083vw,74px);display:grid;grid-template-columns:minmax(0,1003fr) minmax(0,1043fr);row-gap:clamp(32px,3.083vw,74px)}@media (max-width:991px){.gb-element-a0900200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0900200 pat-home-company__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0900300","tagName":"div","className":"pat-home-company__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0900300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a0900300 pat-home-company__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">55 Company congue mollis risuse steas heading lorest pellentesque</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph -->
            <p>Up to ~560 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus. Nullam quis imperdiet augue. Vestibulum auctor ornare leo, non suscipit magna interdum eu. Curabitur pellentesque nibh nibh, at maximus ante fermentum sit amet. Pellentesque commodo lacus at sodales sodales. Quisque sagittis orci ut diam condimentum, vel euismod erat placerat. In iaculis arcu eros, eget tempus orci facilisis id.</p>
            <!-- /wp:paragraph -->
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--white-blue"} -->
                <div class="wp-block-button c-btn--white-blue"><a class="wp-block-button__link wp-element-button" href="/about-us/">Button CTA to About</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"a0900400","tagName":"div","className":"pat-home-company__media","styles":{"display":"grid","gridTemplateColumns":"repeat(2,minmax(0,1fr))","columnGap":"clamp(16px,1.333vw,32px)","rowGap":"clamp(16px,1.333vw,32px)"},"css":".gb-element-a0900400{column-gap:clamp(16px,1.333vw,32px);display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:clamp(16px,1.333vw,32px)}"} -->
        <div class="gb-element-a0900400 pat-home-company__media">
            <?php echo launchpad_pattern_image_block( 'company-1.webp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php echo launchpad_pattern_image_block( 'company-2.webp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
