<?php
/**
 * Title: Home — Benefits
 * Slug: launchpad/home-benefits
 * Categories: text, columns
 * Inserter: no
 * Description: Large intro heading beside four icon + title + text benefits.
 */
?>
<!-- wp:generateblocks/element {"uniqueId":"a0300100","tagName":"div","align":"full","className":"alignfull o-section pat-home-benefits"} -->
<div class="alignfull o-section pat-home-benefits">

    <!-- wp:generateblocks/element {"uniqueId":"a0300200","tagName":"div","className":"pat-home-benefits__inner","styles":{"display":"grid","gridTemplateColumns":"minmax(0,462fr) minmax(0,1632fr)","columnGap":"32px","rowGap":"32px","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0300200{align-items:start;column-gap:32px;display:grid;grid-template-columns:minmax(0,462fr) minmax(0,1632fr);row-gap:32px}@media (max-width:991px){.gb-element-a0300200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-a0300200 pat-home-benefits__inner">

        <!-- wp:generateblocks/element {"uniqueId":"a0300300","tagName":"div","className":"pat-home-benefits__intro","styles":{"display":"flex","flexDirection":"column","rowGap":"12px"},"css":".gb-element-a0300300{display:flex;flex-direction:column;row-gap:12px}"} -->
        <div class="gb-element-a0300300 pat-home-benefits__intro">
            <!-- wp:launchpad/eyebrow-heading {"className":"is-style-display"} -->
            <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Eyebrow heading</span><span class="c-eyebrow-heading__text">55 Benefits intro congue mollis risuse stease</span></h2>
            <!-- /wp:launchpad/eyebrow-heading -->
        </div>
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"a0300400","tagName":"div","className":"pat-home-benefits__list","styles":{"display":"grid","gridTemplateColumns":"repeat(4,minmax(0,1fr))","columnGap":"clamp(24px,1.458vw,35px)","rowGap":"clamp(24px,1.458vw,35px)","@media (max-width:991px)":{"gridTemplateColumns":"repeat(2,minmax(0,1fr))"},"@media (max-width:767px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-a0300400{column-gap:clamp(24px,1.458vw,35px);display:grid;grid-template-columns:repeat(4,minmax(0,1fr));row-gap:clamp(24px,1.458vw,35px)}@media (max-width:991px){.gb-element-a0300400{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width:767px){.gb-element-a0300400{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-a0300400 pat-home-benefits__list">
            <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
            <?php $gb = sprintf( 'a03005%02x', $n5 = ( $n5 ?? 0 ) + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-home-benefit"} -->
            <div class="pat-home-benefit">
                <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"pat-home-benefit__icon"} -->
                <figure class="wp-block-image size-full pat-home-benefit__icon"><img src="<?php echo esc_url( get_theme_file_uri( "img/home/icon-benefit-$i.svg" ) ); ?>" alt=""/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"className":"pat-home-benefit__title"} -->
                <h3 class="wp-block-heading pat-home-benefit__title">Benefit <?php echo (int) $i; ?> XYZ</h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"className":"is-style-subhead"} -->
                <p class="is-style-subhead">up to 120 Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut et massa mi. Aliquam in hendrerit urna pellentes.</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endfor; ?>
        </div>
        <!-- /wp:generateblocks/element -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
