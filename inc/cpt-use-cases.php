<?php
/**
 * Success Stories: the "use-case" custom post type + its category taxonomy.
 * (Shown to visitors and editors as Success Stories; the internal names keep "use-case".)
 *
 * URLs: /success-stories/ (archive), /success-stories/{slug}/ (single), /success-story-category/{term}/ (term archive).
 * Built the same way as News (inc/cpt-news.php) and shares its layouts and
 * styles: templates/archive-use-case.html, taxonomy-use-case-category.html and
 * single-use-case.html, with patterns/use-cases-archive.php.
 * Slugs follow the keyword map; old tracteasy.com /use-cases/{slug}/ URLs need 301s.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'gdt_use_case_reg' );

function gdt_use_case_reg() {
  $singular = 'Success Story';
  $plural = 'Success Stories';
  $labels = array(
    'name'                 => "$plural",
    'singular_name'        => "$singular",
    'menu_name'            => "$plural",
    'name_admin_bar'       => "$singular",
    'add_new'              => 'Add New',
    'add_new_item'         => "Add New $singular",
    'new_item'             => "New $singular",
    'edit_item'            => "Edit $singular",
    'view_item'            => "View $singular",
    'all_items'            => "All $plural",
    'search_items'         => "Search $plural",
    'parent_item_colon'    => "Parent $plural:",
    'not_found'            => "No $plural Found",
    'not_found_in_trash'   => "No $plural Found in Trash",
  );
  $args = array(
    'labels'               => $labels,
    'public'               => true,
    'show_in_rest'         => true,
    'publicly_queryable'   => true,
    'exclude_from_search'  => false,
    'show_ui'              => true,
    'show_in_menu'         => true,
    'query_var'            => true,
    'menu_position'        => 6,
    'menu_icon'            => 'dashicons-location-alt',
    'rewrite'              => array( 'slug' => 'success-stories', 'with_front' => false ),
    'capability_type'      => 'post',
    'has_archive'          => 'success-stories',
    'hierarchical'         => false,
    'supports'             => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'revisions', 'custom-fields' )
  );
  register_post_type( 'use-case', $args );

  // Use Case Category taxonomy (Airport, Industrial)
  $singular = 'Success Story Category';
  $plural = 'Success Story Categories';
  $labels = array(
    'name'              => "$plural",
    'singular_name'     => "$singular",
    'search_items'      => "Search $plural",
    'all_items'         => "All $plural",
    'parent_item'       => "Parent $singular",
    'parent_item_colon' => "Parent $singular:",
    'edit_item'         => "Edit $singular",
    'update_item'       => "Update $singular",
    'add_new_item'      => "Add New $singular",
    'new_item_name'     => "New $singular Name",
    'menu_name'         => "Categories"
  );
  $args = array(
    'public'            => true,
    'show_in_rest'      => true,
    'hierarchical'      => true,
    'labels'            => $labels,
    'show_ui'           => true,
    'show_admin_column' => true,
    'query_var'         => true,
    'rewrite'           => array( 'slug' => 'success-story-category', 'with_front' => false )
  );
  register_taxonomy( 'use-case-category', array( 'use-case' ), $args );

  // Migration data: where the copy came from. Server-side only.
  register_post_meta( 'use-case', 'use_case_source_url', array(
    'type'              => 'string',
    'single'            => true,
    'show_in_rest'      => false,
    'sanitize_callback' => 'sanitize_text_field',
    'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
  ) );
}


/**
 * Flush rewrites once after the CPT is first registered (or its rules change).
 */
function gdt_use_case_flush_rewrites() {
  $version = '2';
  if ( get_option( 'gdt_use_case_rewrite_version' ) !== $version ) {
    flush_rewrite_rules( false );
    update_option( 'gdt_use_case_rewrite_version', $version );
  }
}
add_action( 'init', 'gdt_use_case_flush_rewrites', 20 );


/**
 * Use Cases archive and category archives: 9 per page, and the newest use case
 * (shown in the hero's featured card) is skipped so it never repeats in the grid.
 * Same approach as the News archive (gdt_news_archive_query()).
 */
function gdt_use_case_is_archive_query( WP_Query $query ): bool {
  return ! is_admin() && $query->is_main_query()
    && ( $query->is_post_type_archive( 'use-case' ) || $query->is_tax( 'use-case-category' ) );
}

function gdt_use_case_archive_query( WP_Query $query ) {
  if ( ! gdt_use_case_is_archive_query( $query ) ) {
    return;
  }
  $per_page = 9;
  $paged    = max( 1, (int) $query->get( 'paged' ) );
  $query->set( 'posts_per_page', $per_page );
  $query->set( 'offset', 1 + ( $paged - 1 ) * $per_page );
}
add_action( 'pre_get_posts', 'gdt_use_case_archive_query' );

function gdt_use_case_archive_found_posts( $found, WP_Query $query ) {
  return gdt_use_case_is_archive_query( $query ) ? max( 0, $found - 1 ) : $found;
}
add_filter( 'found_posts', 'gdt_use_case_archive_found_posts', 10, 2 );


/**
 * The grid's "no results" note is wrong when the only use case in view is
 * already showing in the hero's featured card: drop it then, and keep it for a
 * category with no use cases at all.
 */
function gdt_use_case_no_results( string $html ): string {
  if ( ! is_post_type_archive( 'use-case' ) && ! is_tax( 'use-case-category' ) ) {
    return $html;
  }
  $total = is_tax( 'use-case-category' )
    ? (int) ( get_queried_object()->count ?? 0 )
    : (int) wp_count_posts( 'use-case' )->publish;
  return $total > 0 && ! is_paged() ? '' : $html;
}
add_filter( 'render_block_generateblocks/query-no-results', 'gdt_use_case_no_results' );


/**
 * Filter pills (core/categories for use-case-category with class
 * c-news-filters__list): prepend an "All" pill that links to the archive and
 * is current on /use-cases/.
 */
function gdt_use_case_filters_all_pill( string $html, array $block ): string {
  if ( 'use-case-category' !== ( $block['attrs']['taxonomy'] ?? '' )
    || false === strpos( $block['attrs']['className'] ?? '', 'c-news-filters__list' ) ) {
    return $html;
  }
  $current = is_post_type_archive( 'use-case' ) ? ' current-cat' : '';
  $all     = '<li class="cat-item cat-item-all' . $current . '"><a href="' . esc_url( get_post_type_archive_link( 'use-case' ) ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>All</a></li>';
  return preg_replace( '/(<ul[^>]*>)/', '$1' . $all, $html, 1 );
}
add_filter( 'render_block_core/categories', 'gdt_use_case_filters_all_pill', 10, 2 );




/**
 * GenerateBlocks Query tweaks keyed off a custom flag in the block's "query" attribute:
 * - "useCaseFeatured": true → the newest use case, within the current category
 *   on category archives (the archive grid skips this same post).
 * - "useCaseRelated": true → up to 3 other use cases, same category first.
 */
function gdt_use_case_gb_query_args( array $args, array $attributes ): array {
  $flags = $attributes['query'] ?? array();
  unset( $args['useCaseFeatured'], $args['useCaseRelated'] );

  if ( ! empty( $flags['useCaseFeatured'] ) ) {
    if ( is_tax( 'use-case-category' ) ) {
      $args['tax_query'] = array( array( 'taxonomy' => 'use-case-category', 'terms' => get_queried_object_id() ) );
    }
    return $args;
  }

  if ( empty( $flags['useCaseRelated'] ) ) {
    return $args;
  }

  $current = get_queried_object_id();
  $args['post_type']      = 'use-case';
  $args['posts_per_page'] = 3;
  $args['post__not_in']   = array( $current );

  $terms = wp_get_post_terms( $current, 'use-case-category', array( 'fields' => 'ids' ) );
  if ( $terms && ! is_wp_error( $terms ) ) {
    $same = get_posts( array(
      'post_type'      => 'use-case',
      'posts_per_page' => 3,
      'post__not_in'   => array( $current ),
      'fields'         => 'ids',
      'tax_query'      => array( array( 'taxonomy' => 'use-case-category', 'terms' => $terms ) ),
    ) );
    // Top up with the latest use cases from any category when the term has fewer than 3.
    if ( count( $same ) < 3 ) {
      $same = array_merge( $same, get_posts( array(
        'post_type'      => 'use-case',
        'posts_per_page' => 3 - count( $same ),
        'post__not_in'   => array_merge( array( $current ), $same ),
        'fields'         => 'ids',
      ) ) );
    }
    $args['post__in'] = $same ?: array( 0 );
    $args['orderby']  = 'post__in';
  }

  return $args;
}
add_filter( 'generateblocks_query_wp_query_args', 'gdt_use_case_gb_query_args', 10, 2 );


/**
 * Per-use-case copy that sits outside the post body, from the approved content
 * docs: the large hero headline (the post title is the short eyebrow / H1 above
 * it) and the heading of the closing contact banner. Edited in the editor's
 * Custom Fields panel.
 */
function gdt_use_case_register_copy_meta() {
  foreach ( array( 'use_case_hero_heading', 'use_case_cta_heading' ) as $key ) {
    register_post_meta( 'use-case', $key, array(
      'type'              => 'string',
      'single'            => true,
      'show_in_rest'      => true,
      'sanitize_callback' => 'sanitize_text_field',
      'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
    ) );
  }
}
add_action( 'init', 'gdt_use_case_register_copy_meta' );


/**
 * Binding source for those fields:
 *   {"source":"launchpad/use-case-copy","args":{"key":"cta_heading","fallback":"Contact Us"}}
 * Keys: hero_heading, cta_heading. "fallback" is used when the field is empty.
 */
function gdt_use_case_register_binding_source() {
  if ( ! function_exists( 'register_block_bindings_source' ) ) {
    return;
  }
  register_block_bindings_source( 'launchpad/use-case-copy', array(
    'label'              => 'Use case copy',
    'uses_context'       => array( 'postId' ),
    'get_value_callback' => function ( array $args, WP_Block $block ) {
      $keys = array( 'hero_heading' => 'use_case_hero_heading', 'cta_heading' => 'use_case_cta_heading' );
      $key  = $keys[ $args['key'] ?? '' ] ?? '';
      if ( ! $key ) {
        return '';
      }
      $post_id = $block->context['postId'] ?? get_the_ID();
      $value   = (string) get_post_meta( $post_id, $key, true );
      return esc_html( wptexturize( '' !== $value ? $value : (string) ( $args['fallback'] ?? '' ) ) );
    },
  ) );
}
add_action( 'init', 'gdt_use_case_register_binding_source' );
