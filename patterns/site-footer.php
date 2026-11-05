<?php
/**
 * Title: Site Footer
 * Slug: launchpad/site-footer
 * Inserter: no
 * Description: Logo + description, two link columns, social links and the copyright bar. A pattern so the logo can use the theme URL.
 */

$columns = array(
	array(
		'Autonomous Driving System' => '/ezfleet/',
		'Autonomous Tow Tractor'    => '/eztow/',
		'Autonomous Cargo Dolly'    => '/ezdolly/',
	),
	array(
		'Use Cases'          => '/use-cases/',
		'About TLD Robotics' => '/about-us/',
		'News &amp; Insights' => '/news/',
		'Contact'            => '/contact/',
	),
);
$social  = array(
	'icon-linkedin.svg' => array( 'Follow Us On LinkedIn', 'https://www.linkedin.com/' ),
	'icon-youtube.svg'  => array( 'Follow Us On YouTube', 'https://www.youtube.com/' ),
);
?>
<!-- wp:group {"className":"c-site-footer","layout":{"type":"default"}} -->
<div class="wp-block-group c-site-footer">

    <!-- wp:group {"className":"c-site-footer__top","layout":{"type":"default"}} -->
    <div class="wp-block-group c-site-footer__top">

        <!-- wp:group {"className":"c-site-footer__brand","layout":{"type":"default"}} -->
        <div class="wp-block-group c-site-footer__brand">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"c-site-footer__logo"} -->
            <figure class="wp-block-image size-full c-site-footer__logo"><a href="/"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/logo-tld.svg' ) ); ?>" alt="TLD Robotics"/></a></figure>
            <!-- /wp:image -->
            <!-- wp:paragraph -->
            <p>Fully driverless towing and handling equipment for airports and industry. Certified, manufactured at scale, proven across 35+ sites worldwide. We turn autonomous possibility into operational progress.</p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"className":"c-site-footer__group"} -->
            <p class="c-site-footer__group"><a href="https://alvest.fr/" target="_blank" rel="noreferrer noopener">An Alvest Group Company</a></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"className":"c-site-footer__nav","layout":{"type":"default"}} -->
        <div class="wp-block-group c-site-footer__nav">
            <?php foreach ( $columns as $links ) : ?>
            <!-- wp:list {"className":"c-site-footer__links"} -->
            <ul class="wp-block-list c-site-footer__links">
                <?php foreach ( $links as $label => $url ) : ?>
                <!-- wp:list-item -->
                <li><a href="<?php echo esc_url( $url ); ?>"><?php echo $label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- literal array above. ?></a></li>
                <!-- /wp:list-item -->
                <?php endforeach; ?>
            </ul>
            <!-- /wp:list -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:group -->

        <!-- wp:list {"className":"c-site-footer__social"} -->
        <ul class="wp-block-list c-site-footer__social">
            <?php foreach ( $social as $icon => $item ) : ?>
            <!-- wp:list-item -->
            <li><a href="<?php echo esc_url( $item[1] ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $icon ) ); ?>" alt="" width="24" height="24"/><?php echo esc_html( $item[0] ); ?></a></li>
            <!-- /wp:list-item -->
            <?php endforeach; ?>
        </ul>
        <!-- /wp:list -->

    </div>
    <!-- /wp:group -->

    <!-- wp:paragraph {"align":"center","className":"c-site-footer__copyright"} -->
    <p class="has-text-align-center c-site-footer__copyright">Copyright © <?php echo esc_html( gmdate( 'Y' ) ); ?> TLD Robotics. All Rights Reserved. <a href="/terms-and-conditions/">Terms and Conditions</a> | <a href="/privacy-policy/">Privacy Policy</a></p>
    <!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
