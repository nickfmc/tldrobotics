<?php
/**
 * Title: EZTow — Video
 * Slug: launchpad/eztow-video
 * Categories: featured, text
 * Inserter: no
 * Description: Split section head (eyebrow heading left, intro right) above a wide Video block. Plays the EZTow overview video from the Media Library with a poster frame.
 */

defined( 'ABSPATH' ) || exit;

// Video and its poster come from the Media Library; without them the Video block is left empty.
$video  = launchpad_pattern_image( 'eztow/eztow-overview.mp4' );
$poster = launchpad_pattern_image( 'eztow/eztow-overview-poster.webp' );
?>
<!-- wp:generateblocks/element {"uniqueId":"f0200100","tagName":"div","align":"full","className":"alignfull o-section pat-product-video"} -->
<div class="alignfull o-section pat-product-video">

    <!-- wp:generateblocks/element {"uniqueId":"f0200200","tagName":"div","className":"pat-tech-split-head","styles":{"display":"grid","gridTemplateColumns":"minmax(0,680fr) minmax(0,1060fr)","columnGap":"clamp(20px,1.333vw,32px)","rowGap":"clamp(20px,1.333vw,32px)","alignItems":"start","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f0200200{align-items:start;column-gap:clamp(20px,1.333vw,32px);display:grid;grid-template-columns:minmax(0,680fr) minmax(0,1060fr);row-gap:clamp(20px,1.333vw,32px)}@media (max-width:991px){.gb-element-f0200200{grid-template-columns:minmax(0,1fr)}}"} -->
    <div class="gb-element-f0200200 pat-tech-split-head">
        <!-- wp:launchpad/eyebrow-heading {"className":"is-style-h2-lg"} -->
        <h2 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-h2-lg"><span class="is-eyebrow">Self-Driving Tow Tractor</span><span class="c-eyebrow-heading__text">See How EZTow Puts Driverless Towing to Work</span></h2>
        <!-- /wp:launchpad/eyebrow-heading -->
        <!-- wp:paragraph {"className":"pat-tech-split-head__lede is-style-subhead"} -->
        <p class="pat-tech-split-head__lede is-style-subhead">Meet the self-driving tow tractor built to move materials through buildings and across outdoor work areas. See how EZTow supports airport and industrial operations, keeping materials moving without assigning a driver to every towing run.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <?php if ( $video['id'] ) : ?>
    <!-- wp:video {"id":<?php echo (int) $video['id']; ?>,"className":"pat-product-video__player"} -->
    <figure class="wp-block-video pat-product-video__player"><video controls<?php echo $poster['id'] ? ' poster="' . esc_url( $poster['url'] ) . '"' : ''; ?> preload="none" src="<?php echo esc_url( $video['url'] ); ?>"></video></figure>
    <!-- /wp:video -->
    <?php else : ?>
    <!-- wp:video {"className":"pat-product-video__player"} -->
    <figure class="wp-block-video pat-product-video__player"></figure>
    <!-- /wp:video -->
    <?php endif; ?>

</div>
<!-- /wp:generateblocks/element -->
