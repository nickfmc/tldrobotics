<?php
/**
 * Logo Carousel — front-end render template.
 *
 * The logos (Image blocks) are output once, in one "set". The script
 * (src/js/modules/logo-carousel.js) copies the set until the row is wider than
 * the carousel and scrolls it in an endless loop. Without the script, or for
 * visitors who ask for reduced motion, the row can be scrolled by hand.
 *
 * Variables available:
 *   $attributes  array     Block attributes
 *   $content     string    Rendered inner blocks (the logos)
 *   $block       WP_Block
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( $content ) ) {
	return;
}

$speed         = max( 10, min( 200, (int) ( $attributes['speed'] ?? 40 ) ) );
$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class'      => 'c-logo-carousel',
		'data-speed' => (string) $speed,
	)
);
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="c-logo-carousel__track">
		<div class="c-logo-carousel__set">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</div>
