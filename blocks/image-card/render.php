<?php
/**
 * Image Card — front-end render template.
 *
 * Two faces share one grid cell. The photo face (photo, eyebrow, large title)
 * shows by default; the reveal face (gradient, cut-out image, eyebrow, title,
 * text and button) fades in on hover or keyboard focus. A card with no inner
 * blocks has only the photo face.
 *
 * Variables available:
 *   $attributes  array     Block attributes
 *   $content     string    Rendered inner blocks (the revealed text and button)
 *   $block       WP_Block
 */

defined( 'ABSPATH' ) || exit;

$eyebrow  = wp_kses_post( $attributes['eyebrow'] ?? '' );
$title    = wp_kses_post( $attributes['title'] ?? '' );
$level    = $attributes['headingLevel'] ?? 'h3';
$tag      = in_array( $level, array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ? $level : 'h3';
$has_more = '' !== trim( $content );
$has_text = '' !== $eyebrow || '' !== $title;

/**
 * Card image from the Media Library (responsive), or a plain <img> for a URL.
 */
$card_image = static function ( $id, $url, $alt, $class ) {
	$id = absint( $id );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, 'large', false, array( 'class' => $class, 'alt' => $alt, 'loading' => 'lazy' ) );
	}
	if ( $url ) {
		return sprintf( '<img class="%s" src="%s" alt="%s" loading="lazy">', esc_attr( $class ), esc_url( $url ), esc_attr( $alt ) );
	}
	return '';
};

// Eyebrow + title, as the card heading or (photo face of a two-face card) as plain text.
$card_title = static function ( $el, $class ) use ( $eyebrow, $title ) {
	$html = '<' . $el . ' class="' . esc_attr( $class ) . ' c-eyebrow-heading">';
	if ( '' !== $eyebrow ) {
		$html .= '<span class="is-eyebrow">' . $eyebrow . '</span>';
	}
	return $html . '<span class="c-eyebrow-heading__text">' . $title . '</span></' . $el . '>';
};

$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => 'c-image-card' . ( $has_more ? ' has-reveal' : '' ) ) );
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $card_image( $attributes['imageId'] ?? 0, $attributes['imageUrl'] ?? '', $attributes['imageAlt'] ?? '', 'c-image-card__bg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

	<?php if ( $has_text ) : ?>
	<?php // With a reveal face the heading lives there; this copy is visual only. ?>
	<div class="c-image-card__face"<?php echo $has_more ? ' aria-hidden="true"' : ''; ?>>
		<?php echo $card_title( $has_more ? 'p' : $tag, 'c-image-card__face-title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<?php endif; ?>

	<?php if ( $has_more ) : ?>
	<div class="c-image-card__reveal">
		<?php echo $card_image( $attributes['revealImageId'] ?? 0, $attributes['revealImageUrl'] ?? '', $attributes['revealImageAlt'] ?? '', 'c-image-card__cutout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="c-image-card__body">
			<?php
			if ( $has_text ) {
				echo $card_title( $tag, 'c-image-card__title' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
			<div class="c-image-card__more-inner">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>
	<?php endif; ?>
</div>
