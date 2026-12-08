<?php
/**
 * Title: Site Footer
 * Slug: launchpad/site-footer
 * Inserter: no
 * Description: Logo + description, two link columns, social links and the copyright bar. A pattern so the logo can use the theme URL.
 */

defined( 'ABSPATH' ) || exit;

$columns = array(
	array(
		'Autonomous Tow Tractor'    => '/products/autonomous-tow-tractor/',
		'Autonomous Cargo Dolly'    => '/products/autonomous-cargo-dolly/',
		'Autonomous Driving System' => '/products/autonomous-driving-system/',
	),
	array(
		'Success Stories'    => '/success-stories/',
		'About TLD Robotics' => '/about-us/',
		'News &amp; Insights' => '/news-insights/',
		'Contact'            => '/contact/',
	),
);
$social  = array(
	'icon-linkedin.svg' => array( 'Follow Us on LinkedIn', 'https://www.linkedin.com/company/tld-robotics/home/' ),
	'icon-youtube.svg'  => array( 'Follow Us on YouTube', 'https://www.youtube.com/@tld-robotics' ),
);
?>
<!-- wp:generateblocks/element {"uniqueId":"d1000100","tagName":"div","className":"c-site-footer pat-site-footer"} -->
<div class="c-site-footer pat-site-footer">

    <!-- wp:generateblocks/element {"uniqueId":"d1000200","tagName":"div","className":"c-site-footer__top pat-site-footer__top"} -->
    <div class="c-site-footer__top pat-site-footer__top">

        <!-- wp:generateblocks/element {"uniqueId":"d1000300","tagName":"div","className":"c-site-footer__brand pat-site-footer__brand"} -->
        <div class="c-site-footer__brand pat-site-footer__brand">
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
        <!-- /wp:generateblocks/element -->

        <!-- wp:generateblocks/element {"uniqueId":"d1000400","tagName":"div","className":"c-site-footer__nav pat-site-footer__nav"} -->
        <div class="c-site-footer__nav pat-site-footer__nav">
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
        <!-- /wp:generateblocks/element -->

        <!-- wp:list {"className":"c-site-footer__social"} -->
        <ul class="wp-block-list c-site-footer__social">
            <?php foreach ( $social as $icon => $item ) : ?>
            <!-- wp:list-item -->
            <li><a href="<?php echo esc_url( $item[1] ); ?>" target="_blank" rel="noreferrer noopener"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/' . $icon ) ); ?>" alt="" width="24" height="24"/><?php echo esc_html( $item[0] ); ?></a></li>
            <!-- /wp:list-item -->
            <?php endforeach; ?>
        </ul>
        <!-- /wp:list -->

    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:paragraph {"align":"center","className":"c-site-footer__copyright"} -->
    <p class="has-text-align-center c-site-footer__copyright">Copyright © <?php echo esc_html( gmdate( 'Y' ) ); ?> TLD Robotics. All Rights Reserved. <a href="/terms-and-conditions/">Terms and Conditions</a> | <a href="/privacy-policy/">Privacy Policy</a></p>
    <!-- /wp:paragraph -->

</div>
<!-- /wp:generateblocks/element -->
