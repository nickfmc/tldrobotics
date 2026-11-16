<?php
/**
 * Title: Home — Testimonials
 * Slug: launchpad/home-testimonials
 * Categories: text, testimonials
 * Inserter: no
 * Description: Quote slider beside an image. Prev/next behaviour lives in src/js/modules/testimonials.js.
 */

$quote = '“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.”';
$names = array( 'Brian Clark, VP of Marketing, XYZ Company', 'Name Surname, Job Title, Company', 'Name Surname, Job Title, Company' );
?>
<!-- wp:generateblocks/element {"uniqueId":"a0700100","tagName":"div","align":"full","className":"alignfull o-section pat-home-testimonials"} -->
<div class="alignfull o-section pat-home-testimonials">

    <!-- wp:generateblocks/element {"uniqueId":"a0700200","tagName":"div","className":"pat-home-testimonials__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1403fr) minmax(0,684fr)","columnGap":"clamp(24px,1.333vw,32px)","rowGap":"clamp(24px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0700200{align-items:start;column-gap:clamp(24px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,1403fr) minmax(0,684fr);row-gap:clamp(24px,1.333vw,32px)}@media (max-width:991px){.gb-element-a0700200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0700200 pat-home-testimonials__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0700300","tagName":"div","className":"pat-home-testimonials__body","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0700300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a0700300 pat-home-testimonials__body">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">45 Testimonials lorem ipsum dolor sit ametes</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->

            <!-- wp:generateblocks/element {"uniqueId":"a0700400","tagName":"div","className":"c-testimonials js-testimonials pat-home-testimonials__slider"} -->
            <div class="c-testimonials js-testimonials pat-home-testimonials__slider">
                <?php foreach ( $names as $name ) : ?>
                <?php $gb = sprintf( 'a07005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"c-testimonial pat-home-testimonials__item"} -->
                <div class="c-testimonial pat-home-testimonials__item">
                    <!-- wp:paragraph {"className":"c-testimonial__quote is-style-subhead"} -->
                    <p class="c-testimonial__quote is-style-subhead"><?php echo esc_html( $quote ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-testimonial__name"} -->
                    <p class="c-testimonial__name"><?php echo esc_html( $name ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:generateblocks/element -->
                <?php endforeach; ?>

                <!-- wp:html -->
                <div class="c-testimonials__nav">
                    <button type="button" class="c-icon-btn c-icon-btn--prev js-testimonials-prev" aria-label="Previous testimonial"><span class="c-icon-btn__icon" aria-hidden="true"></span></button>
                    <button type="button" class="c-icon-btn js-testimonials-next" aria-label="Next testimonial"><span class="c-icon-btn__icon" aria-hidden="true"></span></button>
                </div>
                <!-- /wp:html -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div>
        <!-- /wp:generateblocks/element -->

        <?php echo launchpad_pattern_image_block( 'testimonial.webp', array( 'class' => 'pat-home-testimonials__media' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
