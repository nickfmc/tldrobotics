<?php
/**
 * Title: Home — Hero
 * Slug: launchpad/home-hero
 * Categories: featured
 * Inserter: no
 * Description: Full-width image hero with eyebrow, H1 and intro. Gradient overlays and the circuit graphic come from _home.scss.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'img/home/hero-standin.webp' ) ); ?>","dimRatio":0,"contentPosition":"bottom left","align":"full","className":"c-home-hero"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left c-home-hero"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'img/home/hero-standin.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

    <!-- wp:launchpad/eyebrow-heading {"tagName":"h1"} -->
    <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading"><span class="is-eyebrow">Autonomous Material Handling Systems</span><span class="c-eyebrow-heading__text">Driverless Solutions, Real-World Operations</span></h1>
    <!-- /wp:launchpad/eyebrow-heading -->

    <!-- wp:paragraph {"className":"c-home-hero__intro"} -->
    <p class="c-home-hero__intro">TLD Robotics provides fully driverless vehicles and intelligent fleet management for airport and industrial sites. Engineered, deployed and supported by one partner.</p>
    <!-- /wp:paragraph -->

</div></div>
<!-- /wp:cover -->
