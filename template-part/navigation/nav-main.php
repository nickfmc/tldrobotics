<?php defined( 'ABSPATH' ) || exit; ?>
<nav id="site-navigation" class="c-main-navigation" role="navigation" itemscope itemtype="https://schema.org/SiteNavigationElement">
   
   <?php 
   launchpad_nav_menu( 'main-menu', 'c-main-menu', array(
      'walker' => new Accessible_Nav_Walker(),
   ) ); // Adjust using Menus in WordPress Admin
   ?>
   

    <!-- popout search -->
    <button type="button" id="search-button" class="c-search-button" aria-expanded="false" aria-controls="search-popup"><?php esc_html_e( 'Search', 'launchpad' ); ?></button>

    <?php get_template_part( 'template-part/navigation/unit-toggle' ); ?>

    <div id="search-popup" role="dialog" aria-hidden="true" inert="true">
    <button type="button" id="close-search-popup" class="c-search-close-button" aria-label="Close search popup">
    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="m13.41 12l4.3-4.29a1 1 0 1 0-1.42-1.42L12 10.59l-4.29-4.3a1 1 0 0 0-1.42 1.42l4.3 4.29l-4.3 4.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l4.29-4.3l4.29 4.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42Z"/></svg>
    </button>
    <form role="search" method="get" id="search-form" class="c-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <div>
        <label for="s" class="u-visually-hidden">Search for:</label>
        <input type="search" id="s" name="s" value="" class="search-input" placeholder="Search..." />
        <button type="submit" id="search-submit" class="search-submit">Search</button>
        </div>
    </form>
    </div>
    <!-- popout search -->

</nav>
