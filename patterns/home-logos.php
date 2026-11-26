<?php
/**
 * Title: Home — Customer Logos
 * Slug: launchpad/home-logos
 * Categories: text
 * Inserter: no
 * Description: Teal band with a heading and the customer logos in a Logo Carousel block (endless loop).
 */

defined( 'ABSPATH' ) || exit;

$logos = array(
	'logo-bmw.svg'            => 'BMW Group',
	'logo-dnata.svg'          => 'dnata',
	'logo-john-deere.svg'     => 'John Deere',
	'logo-daimler-truck.svg'  => 'Daimler Truck',
	'logo-japan-airlines.svg' => 'Japan Airlines',
	'logo-munich-airport.svg'  => 'Munich Airport',
	'logo-bosch.svg'           => 'Bosch',
	'logo-lufthansa-cargo.svg' => 'Lufthansa Cargo',
);
?>
<!-- wp:generateblocks/element {"uniqueId":"a0500100","tagName":"div","align":"full","className":"alignfull o-section o-section--flush pat-home-logos"} -->
<div class="alignfull o-section o-section--flush pat-home-logos">

    <!-- wp:generateblocks/element {"uniqueId":"a0500200","tagName":"div","className":"pat-home-logos__inner","styles":{"display":"flex","alignItems":"center","justifyContent":"center","columnGap":"clamp(24px,3.083vw,74px)","rowGap":"clamp(24px,3.083vw,74px)","@media (max-width:991px)":{"flexDirection":"column"}},"css":".gb-element-a0500200{align-items:center;column-gap:clamp(24px,3.083vw,74px);display:flex;justify-content:center;row-gap:clamp(24px,3.083vw,74px)}@media (max-width:991px){.gb-element-a0500200{flex-direction:column}}"} -->
    <div class="gb-element-a0500200 pat-home-logos__inner">

        <!-- wp:heading {"level":2,"className":"pat-home-logos__title"} -->
        <h2 class="wp-block-heading pat-home-logos__title">Trusted by Companies Worldwide</h2>
        <!-- /wp:heading -->

        <!-- wp:launchpad/logo-carousel {"className":"pat-home-logos__list"} -->
            <?php foreach ( $logos as $file => $name ) : ?>
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $file ) ); ?>" alt="<?php echo esc_attr( $name ); ?>"/></figure>
            <!-- /wp:image -->
            <?php endforeach; ?>
        <!-- /wp:launchpad/logo-carousel -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
