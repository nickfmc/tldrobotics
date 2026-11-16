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
<!-- wp:generateblocks/element {"uniqueId":"a0400100","tagName":"div","align":"full","className":"alignfull o-section pat-home-products"} -->
<div class="alignfull o-section pat-home-products">

    <!-- wp:generateblocks/element {"uniqueId":"a0400200","tagName":"div","className":"pat-home-products__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0400200{display:flex;flex-direction:column;row-gap:12px}"} -->
    <div class="gb-element-a0400200 pat-home-products__intro">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">80 Products Lorem ipsum dolor sit amet consect adipiscing elitete massa mialz</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"a0400300","tagName":"div","className":"pat-home-products__grid","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(16px,1.417vw,34px)","rowGap":"clamp(16px,1.417vw,34px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0400300{column-gap:clamp(16px,1.417vw,34px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:clamp(16px,1.417vw,34px)}@media (max-width:991px){.gb-element-a0400300{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-a0400300{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0400300 pat-home-products__grid">

        <?php foreach ( $products as $product ) : ?>
        <?php $image = launchpad_pattern_image( $product[0] ); ?>
        <!-- wp:cover {"url":"<?php echo esc_url( $image['url'] ); ?>",<?php echo $image['id'] ? '"id":' . (int) $image['id'] . ',' : ''; ?>"dimRatio":0,"contentPosition":"bottom left","className":"pat-home-product"} -->
        <div class="wp-block-cover has-custom-content-position is-position-bottom-left pat-home-product"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background<?php echo $image['id'] ? ' wp-image-' . (int) $image['id'] : ''; ?>" alt="" src="<?php echo esc_url( $image['url'] ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
            <!-- wp:launchpad/eyebrow-heading {"tagName":"h3"} -->
            <h3 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow"><?php echo esc_html( $product[1] ); ?></span><span class="c-eyebrow-heading__text"><?php echo esc_html( $product[2] ); ?></span></h3>
            <!-- /wp:launchpad/eyebrow-heading -->
            <?php $gb = sprintf( 'a04004%02x', $n4 = ( $n4 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-product__more"} -->
            <div class="pat-home-product__more">
                <?php $gb = sprintf( 'a04005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
                <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-product__more-inner"} -->
                <div class="pat-home-product__more-inner">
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
                <!-- /wp:generateblocks/element -->
            </div>
            <!-- /wp:generateblocks/element -->
        </div></div>
        <!-- /wp:cover -->
        <?php endforeach; ?>

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
