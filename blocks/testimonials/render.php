<?php
/**
 * Testimonials — front-end render template.
 *
 * Variables available:
 *   $attributes  array     Block attributes
 *   $content     string    Rendered Testimonial children
 *   $block       WP_Block
 *
 * The prev/next behaviour lives in src/js/modules/testimonials.js. Without
 * JavaScript every quote is shown, one under the other.
 */

defined( 'ABSPATH' ) || exit;

$slide_count   = count( $block->inner_blocks );
$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => 'c-testimonials js-testimonials' ) );
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php if ( $slide_count > 1 ) : ?>
	<div class="c-testimonials__nav">
		<button type="button" class="c-icon-btn c-icon-btn--prev js-testimonials-prev" aria-label="<?php esc_attr_e( 'Previous testimonial', 'launchpad' ); ?>"><span class="c-icon-btn__icon" aria-hidden="true"></span></button>
		<button type="button" class="c-icon-btn c-icon-btn--next js-testimonials-next" aria-label="<?php esc_attr_e( 'Next testimonial', 'launchpad' ); ?>"><span class="c-icon-btn__icon" aria-hidden="true"></span></button>
	</div>
	<?php endif; ?>
</div>
