<?php
/**
 * Title: Home — Benefits
 * Slug: launchpad/home-benefits
 * Categories: text, columns
 * Inserter: no
 * Description: Large intro heading beside four icon + title + text benefits.
 */
?>
<!-- wp:group {"align":"full","className":"o-section c-home-benefits","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-benefits">

    <!-- wp:group {"className":"c-home-benefits__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-benefits__inner">

        <!-- wp:group {"className":"c-home-benefits__intro","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-benefits__intro">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-display"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">55 Benefits intro congue mollis risuse stease</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"c-home-benefits__list","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-benefits__list">
            <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
            <!-- wp:group {"className":"c-home-benefit","layout":{"type":"default"}} -->
            <div class="wp-block-group c-home-benefit">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"c-home-benefit__icon"} -->
                <figure class="wp-block-image size-full c-home-benefit__icon"><img src="<?php echo esc_url( get_theme_file_uri( "img/home/icon-benefit-$i.svg" ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"className":"c-home-benefit__title"} -->
                <h3 class="wp-block-heading c-home-benefit__title">Benefit <?php echo (int) $i; ?> XYZ</h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"className":"is-style-subhead"} -->
                <p class="is-style-subhead">up to 120 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna pellentes.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
            <?php endfor; ?>
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
