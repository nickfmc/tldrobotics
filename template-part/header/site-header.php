<?php
/**
 * Site Header — classic PHP markup (ported from header.php).
 *
 * Rendered into the FSE "header" template-part slot via the
 * render_block_core/template-part filter in inc/gdt-custom.php, so the rest
 * of the site (templates, footer, Site Editor) stays block-theme driven.
 *
 * The <header> is the edge-to-edge flex row itself — no inner wrapper. Skip
 * links are output on wp_body_open by inc/gdt-cleanup.php.
 */

defined( 'ABSPATH' ) || exit;
?>
<header id="c-page-header" class="c-page-header" role="banner" itemscope itemtype="https://schema.org/WPHeader">
	<?php get_template_part( 'template-part/header/logo' ); ?>
	<?php get_template_part( 'template-part/navigation/nav-main' ); ?>
	<?php get_template_part( 'template-part/navigation/nav-tertiary' ); ?>

	<div class="c-cl-mobile-nav">
		<button href="#" id="open-modal-nav" class="c-modal-nav-button" aria-expanded="false" aria-haspopup="menu" aria-label="Open menu">
			<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
				<path d="M3 12H21M3 6H21M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>
		<?php get_template_part( 'template-part/navigation/nav-mobile' ); ?>
	</div>
</header>
