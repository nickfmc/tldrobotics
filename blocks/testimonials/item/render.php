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

$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => 'c-testimonial' ) );
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $quote ) : ?>
	<p class="c-testimonial__quote is-style-subhead"><?php echo $quote; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>
	<?php if ( '' !== $name ) : ?>
	<p class="c-testimonial__name"><?php echo $name; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>
</div>
