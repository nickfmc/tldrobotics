<?php
/**
 * Title: Home — Customer Logos
 * Slug: launchpad/home-logos
 * Categories: text
 * Inserter: no
 * Description: Teal band with a heading and five customer logos.
 */

$logos = array(
	'logo-bmw.svg'            => 'BMW Group',
	'logo-dnata.svg'          => 'dnata',
	'logo-john-deere.svg'     => 'John Deere',
	'logo-daimler-truck.svg'  => 'Daimler Truck',
	'logo-japan-airlines.svg' => 'Japan Airlines',
);
?>
<!-- wp:group {"align":"full","className":"o-section o-section--flush c-home-logos","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section o-section--flush c-home-logos">

    <!-- wp:group {"className":"c-home-logos__inner","layout":{"type":"default"}} -->
    <div class="wp-block-group c-home-logos__inner">

        <!-- wp:heading {"level":2,"className":"c-home-logos__title"} -->
        <h2 class="wp-block-heading c-home-logos__title">Trusted by Companies Worldwide</h2>
        <!-- /wp:heading -->

        <!-- wp:group {"className":"c-home-logos__list","layout":{"type":"default"}} -->
        <div class="wp-block-group c-home-logos__list">
            <?php foreach ( $logos as $file => $name ) : ?>
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $file ) ); ?>" alt="<?php echo esc_attr( $name ); ?>"/></figure>
            <!-- /wp:image -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
