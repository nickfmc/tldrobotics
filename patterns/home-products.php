<?php
/**
 * Title: Home — Products
 * Slug: launchpad/home-products
 * Categories: columns
 * Inserter: no
 * Description: Section heading and three image cards. Hover or focus reveals the gradient, copy and button (_home.scss).
 */

$products = array(
	array( 'product-eztow.webp', 'Autonomous Tow Tractor', '50 EZTow congue mollis risuse steas heading lore' ),
	array( 'product-ezdolly.webp', 'Autonomous Cargo Dolly', '50 EZDolly congue mollis risuse steas heading lore' ),
	array( 'product-ezfleet.webp', 'Autonomous Driving System', '50 EZFleet congue mollis risuse steas heading lore' ),
);?>
<!-- wp:group {"align":"full","className":"o-section c-home-products","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section c-home-products">

    <!-- wp:group {"className":"c-home-products__intro","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-products__intro">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">80 Products Lorem ipsum dolor sit amet consect adipiscing elitete massa mialz</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"className":"c-home-products__grid","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-products__grid">

        <?php foreach ( $products as $product ) : ?>
        <!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'img/home/' . $product[0] ) ); ?>","dimRatio":0,"contentPosition":"bottom left","className":"c-home-product"} -->
        <div class="wp-block-cover has-custom-content-position is-position-bottom-left c-home-product"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $product[0] ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
            <!-- wp:launchpad/eyebrow-heading {"tagName":"h3"} -->
            <h3 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow"><?php echo esc_html( $product[1] ); ?></span><span class="c-eyebrow-heading__text"><?php echo esc_html( $product[2] ); ?></span></h3>
            <!-- /wp:launchpad/eyebrow-heading -->
            <!-- wp:group {"className":"c-home-product__more","layout":{"type":"default"}} -->
            <div class="wp-block-group c-home-product__more">
                <!-- wp:group {"className":"c-home-product__more-inner","layout":{"type":"default"}} -->
                <div class="wp-block-group c-home-product__more-inner">
                    <!-- wp:paragraph -->
                    <p>Up to 375 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna. Pellentesque sit amet sapien fringilla, mattis ligula consectetur, ultrices mauris. Maecenas vitae mattis tellus.</p>
                    <!-- /wp:paragraph -->
                    <!-- wp:buttons -->
                    <div class="wp-block-buttons">
                        <!-- wp:button {"className":"c-btn--outline-light"} -->
                        <div class="wp-block-button c-btn--outline-light"><a class="wp-block-button__link wp-element-button" href="#">Button CTA</a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div></div>
        <!-- /wp:cover -->
        <?php endforeach; ?>

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
