<?php
/**
 * Title: Promo — Two-up (Use Cases / About)
 * Slug: launchpad/promo-two-up
 * Categories: columns, call-to-action
 * Description: Two promo columns (eyebrow heading, intro, button, wide image) for a light section. Used under the News archive.
 */

$promos = array(
	array( 'Use Cases', '70 Use Cases Lorem ipsum dolor site amet consect adipise elit mattis ligula', 'CTA to Use Cases', '/use-cases/', 'application-industrial.webp' ),
	array( 'About', '70 About Lorem ipsum dolor site amet consect adipise elit mattis ligula', 'CTA to About', '/about-us/', 'company-1.webp' ),
);
?>
<!-- wp:group {"align":"full","className":"o-section c-promo-two-up","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-promo-two-up">

    <!-- wp:group {"className":"c-promo-two-up__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-promo-two-up__inner">
        <?php foreach ( $promos as $promo ) : ?>
        <!-- wp:group {"className":"c-promo-two-up__item","layout":{"type":"default"}} -->
        <div class="wp-block-group c-promo-two-up__item">
            <!-- wp:launchpad/eyebrow-heading -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow"><?php echo esc_html( $promo[0] ); ?></span><span class="c-eyebrow-heading__text"><?php echo esc_html( $promo[1] ); ?></span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:paragraph {"className":"c-promo-two-up__lede"} -->
            <p class="c-promo-two-up__lede">Up to 180 lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla mattis ligula consecteture.</p>
            <!-- /wp:paragraph -->
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"c-btn--blue"} -->
                <div class="wp-block-button c-btn--blue"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $promo[3] ); ?>"><?php echo esc_html( $promo[2] ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-promo-two-up__media"} -->
            <figure class="wp-block-image size-full c-promo-two-up__media"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $promo[4] ) ); ?>" alt=""/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
