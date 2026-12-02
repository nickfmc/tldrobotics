<?php
/**
 * Mobile Navigation Modal
 *
 * Sliding panel menu with overlay for mobile devices.
 * Supports both accordion and sliding panel styles.
 */

defined( 'ABSPATH' ) || exit;

// Get the menu style from the data attribute (set by shortcode)
$menu_style = isset( $args['menu_style'] ) ? $args['menu_style'] : 'accordion';
$style_class = 'accordion' === $menu_style ? 'c-mobile-menu-accordion' : 'c-mobile-menu-sliding';
?>

<div class="x-body-wrapper"></div>
<div id="modal-nav-wrap" class="c-modal-nav-wrap <?php echo esc_attr( $style_class ); ?>" data-menu-style="<?php echo esc_attr( $menu_style ); ?>" tabindex="-1">
		<button id="close-modal-nav" class="c-close-modal-nav" aria-label="Close menu">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>

		<nav class="c-modal-nav" role="navigation" itemscope itemtype="https://schema.org/SiteNavigationElement">
			<div class="c-modal-nav-header">
				<div class="c-modal-nav-logo">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="nofollow">
						<img src="<?php echo esc_url( get_theme_file_uri( 'img/home/logo-tld.svg' ) ); ?>" alt="TLD Robotics" width="286" height="63" />
					</a>
				</div>
			</div>

			<?php
			// Output mobile menu using basic wp_nav_menu
			if ( has_nav_menu( 'mobile-menu' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'mobile-menu',
						'menu_class'     => 'c-mobile-menu',
						'container'      => false,
					)
				);
			}
			?>

			<div class="c-cl-mobile-nav-footer">
				<?php get_template_part( 'template-part/navigation/unit-toggle', null, array( 'label' => true ) ); ?>

				<div class="wp-block-button c-btn--white">
					<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get in Touch</a>
				</div>

				<ul class="c-cl-mobile-nav-footer-social">
					<li><a target="_blank" rel="noreferrer noopener" href="https://www.linkedin.com/company/tld-robotics/home/"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/icon-linkedin.svg' ) ); ?>" alt="" width="24" height="24" />Follow Us on LinkedIn</a></li>
					<li><a target="_blank" rel="noreferrer noopener" href="https://www.youtube.com/@tld-robotics"><img src="<?php echo esc_url( get_theme_file_uri( 'img/home/icon-youtube.svg' ) ); ?>" alt="" width="24" height="24" />Follow Us on YouTube</a></li>
				</ul>

				<p class="c-cl-mobile-nav-footer-group"><a href="https://alvest.fr/" target="_blank" rel="noreferrer noopener">An Alvest Group Company</a></p>
			</div>
		</nav>
	</div>
