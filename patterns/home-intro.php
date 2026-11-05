<?php
/**
 * Title: Home — Intro + Stats
 * Slug: launchpad/home-intro
 * Categories: text
 * Inserter: no
 * Description: Dark band with intro copy, two buttons and four headline stats.
 */

$stats = array(
	array( '50,000+', 'autonomous missions' ),
	array( '10+', 'Countries' ),
	array( '35+', 'active sites' ),
	array( '75 YEARS', 'of TLD manufacturing' ),
);
?>
<!-- wp:group {"align":"full","className":"o-section c-home-intro","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-intro">

    <!-- wp:group {"className":"c-home-intro__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-intro__inner">

        <!-- wp:group {"className":"c-home-intro__copy","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-intro__copy">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">40 Name congue mollis heading</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"className":"is-style-subhead"} -->
            <p class="is-style-subhead">230 Sed varius aliquet dui, non laoreet mi pharetra vitae. Lorem etore est sodales, auctor nisl et efficitur massa integ molestie. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mialiquam in hendrerit urna.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--white"} -->
                <div class="wp-block-button c-btn--white"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"c-btn--outline-light"} -->
                <div class="wp-block-button c-btn--outline-light"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"c-home-intro__stats","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-intro__stats">
            <?php foreach ( $stats as $stat ) : ?>
            <!-- wp:group {"className":"c-home-stat","layout":{"type":"default"}} -->
            <div class="wp-block-group c-home-stat">
                <!-- wp:paragraph {"className":"c-home-stat__value"} -->
                <p class="c-home-stat__value"><?php echo esc_html( $stat[0] ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"c-home-stat__label"} -->
                <p class="c-home-stat__label"><?php echo esc_html( $stat[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
