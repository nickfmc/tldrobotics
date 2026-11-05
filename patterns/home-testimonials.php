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
<!-- wp:group {"align":"full","className":"o-section c-home-testimonials","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-testimonials">

    <!-- wp:group {"className":"c-home-testimonials__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-testimonials__inner">

        <!-- wp:group {"className":"c-home-testimonials__body","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-testimonials__body">
            <!-- wp:paragraph {"className":"is-eyebrow"} -->
            <p class="is-eyebrow">Eyebrow heading</p>
            <!-- /wp:paragraph -->
            <!-- wp:heading -->
            <h2 class="wp-block-heading">45 Testimonials lorem ipsum dolor sit ametes</h2>
            <!-- /wp:heading -->

            <!-- wp:group {"className":"c-testimonials js-testimonials","layout":{"type":"default"}} -->
            <div class="wp-block-group c-testimonials js-testimonials">
                <?php foreach ( $names as $name ) : ?>
                <!-- wp:group {"className":"c-testimonial","layout":{"type":"default"}} -->
                <div class="wp-block-group c-testimonial">
                    <!-- wp:paragraph {"className":"c-testimonial__quote is-style-subhead"} -->
                    <p class="c-testimonial__quote is-style-subhead"><?php echo esc_html( $quote ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"className":"c-testimonial__name"} -->
                    <p class="c-testimonial__name"><?php echo esc_html( $name ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
                <?php endforeach; ?>

                <!-- wp:html -->
                <div class="c-testimonials__nav">
                    <button type="button" class="c-icon-btn js-testimonials-prev" aria-label="Previous testimonial"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/icon-arrow-teal.svg' ) ); ?>" alt="" width="15" height="14" style="transform:rotate(180deg)"/></button>
                    <button type="button" class="c-icon-btn c-icon-btn--solid js-testimonials-next" aria-label="Next testimonial"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/icon-arrow-white.svg' ) ); ?>" alt="" width="15" height="14"/></button>
                </div>
                <!-- /wp:html -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->

        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-home-testimonials__media"} -->
        <figure class="wp-block-image size-full c-home-testimonials__media"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/testimonial.webp' ) ); ?>" alt=""/></figure>
        <!-- /wp:image -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
