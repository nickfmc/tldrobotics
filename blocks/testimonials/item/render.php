<?php
/**
 * Testimonial — front-end render template.
 *
 * Variables available:
 *   $attributes  array     Block attributes
 *   $content     string    (unused)
 *   $block       WP_Block
 */

defined( 'ABSPATH' ) || exit;

$quote = wp_kses_post( $attributes['quote'] ?? '' );
$name  = wp_kses_post( $attributes['name'] ?? '' );

if ( '' === trim( wp_strip_all_tags( $quote . $name ) ) ) {
	return;
}

// Optional image for this quote: testimonials.js swaps it into the image that
// sits beside the slider (an element with a "...testimonials__media" class).
$extra    = array( 'class' => 'c-testimonial' );
$image_id = absint( $attributes['imageId'] ?? 0 );
$image    = $image_id ? wp_get_attachment_image_src( $image_id, 'full' ) : false;
if ( $image ) {
	$extra['data-image-src']    = esc_url( $image[0] );
	$extra['data-image-srcset'] = (string) wp_get_attachment_image_srcset( $image_id, 'full' );
	$extra['data-image-alt']    = (string) ( $attributes['imageAlt'] ?? '' );
} elseif ( ! empty( $attributes['imageUrl'] ) ) {
	$extra['data-image-src'] = esc_url( $attributes['imageUrl'] );
	$extra['data-image-alt'] = (string) ( $attributes['imageAlt'] ?? '' );
}

$wrapper_attrs = get_block_wrapper_attributes( $extra );
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $quote ) : ?>
	<p class="c-testimonial__quote is-style-subhead"><?php echo $quote; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>
	<?php if ( '' !== $name ) : ?>
	<p class="c-testimonial__name"><?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>
</div>
