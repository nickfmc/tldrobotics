<?php
/**
 * Title: Home — Hero
 * Slug: launchpad/home-hero
 * Categories: featured
 * Inserter: no
 * Description: Full-width hero with a background video (Video block; the Media block image is the poster and fallback), eyebrow, H1 and intro. The gradient and circuit graphic are overlays from _home.scss.
 */

defined( 'ABSPATH' ) || exit;

?>
<!-- wp:generateblocks/element {"uniqueId":"a0100100","tagName":"div","align":"full","className":"alignfull pat-home-hero","styles":{"alignItems":"flex-end","display":"flex","overflow":"hidden","position":"relative"},"css":".gb-element-a0100100{align-items:flex-end;display:flex;overflow:hidden;position:relative}"} -->
<div class="gb-element-a0100100 alignfull pat-home-hero">

    <?php echo launchpad_pattern_media_block( 'hero-standin.webp', 'a0100200', 'pat-home-hero__bg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <!-- wp:video {"className":"pat-home-hero__video"} -->
    <figure class="wp-block-video pat-home-hero__video"></figure>
    <!-- /wp:video -->

    <!-- wp:generateblocks/element {"uniqueId":"a0100300","tagName":"div","className":"pat-home-hero__inner"} -->
    <div class="pat-home-hero__inner">

    <!-- wp:launchpad/eyebrow-heading {"tagName":"h1"} -->
    <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Autonomous Material Handling Systems</span><span class="c-eyebrow-heading__text">Driverless Solutions, Real-World Operations</span></h1>
    <!-- /wp:launchpad/eyebrow-heading -->

    <!-- wp:paragraph {"className":"pat-home-hero__intro"} -->
    <p class="pat-home-hero__intro">TLD Robotics provides fully driverless vehicles and intelligent fleet management for airport and industrial sites. Engineered, deployed and supported by one partner.</p>
    <!-- /wp:paragraph -->

    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
