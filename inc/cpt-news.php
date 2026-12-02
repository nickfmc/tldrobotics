<?php
/**
 * News custom post type + News Category taxonomy.
 *
 * URLs: /news-insights/ (archive), /news-insights/{slug}/ (single), /news-category/{term}/ (term archive).
 * Follows the keyword map (PAN, 11.12.2026); old tracteasy.com /news/{slug}/ URLs need 301s.
 */

defined( 'ABSPATH' ) || exit;

// register News custom post type
add_action( 'init', 'gdt_news_reg' );

function gdt_news_reg() {
  $singular = 'News';
  $plural = 'News';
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
    'menu_position'        => 5,
    'menu_icon'            => 'dashicons-megaphone',
    'rewrite'              => array( 'slug' => 'news-insights', 'with_front' => false ),
    'capability_type'      => 'post',
    'has_archive'          => 'news-insights',
    'hierarchical'         => false,
    'supports'             => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'revisions', 'custom-fields' )
  );
  register_post_type( 'news', $args );

  // News Category taxonomy
  $singular = 'News Category';
  $plural = 'News Categories';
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
    'rewrite'           => array( 'slug' => 'news-category', 'with_front' => false )
  );
  register_taxonomy( 'news-category', array( 'news' ), $args );

  // Meta (read-only migration data + read time for the single hero).
  // Only the keys bound in templates are exposed over REST; the migration
  // source URL and original author stay server-side.
  $news_meta = array(
    'news_location'        => true,
    'news_read_time'       => true,
    'news_source_url'      => false,
    'news_original_author' => false,
  );
  foreach ( $news_meta as $key => $in_rest ) {
    register_post_meta( 'news', $key, array(
      'type'              => 'string',
      'single'            => true,
      'show_in_rest'      => $in_rest,
      'sanitize_callback' => 'sanitize_text_field',
      'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
    ) );
  }
}


/**
 * Flush rewrites once after the CPT is first registered (or its rules change).
 */
function gdt_news_flush_rewrites() {
  $version = '2';
  if ( get_option( 'gdt_news_rewrite_version' ) !== $version ) {
    flush_rewrite_rules( false );
    update_option( 'gdt_news_rewrite_version', $version );
  }
}
add_action( 'init', 'gdt_news_flush_rewrites', 20 );


/**
 * Estimated read time ("5 min read") stored on save, shown in the single hero.
 */
function gdt_news_read_time( string $content ): string {
  $words = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
  return max( 1, (int) ceil( $words / 200 ) ) . ' min read';
}

function gdt_news_save_read_time( int $post_id, WP_Post $post ) {
  if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
    return;
  }
  update_post_meta( $post_id, 'news_read_time', gdt_news_read_time( $post->post_content ) );
}
add_action( 'save_post_news', 'gdt_news_save_read_time', 10, 2 );


/**
 * Read time binding source — avoids exposing the meta key name in templates
 * and falls back to computing it for posts saved before the meta existed.
 */
function gdt_news_register_binding_source() {
  if ( ! function_exists( 'register_block_bindings_source' ) ) {
    return;
  }
  register_block_bindings_source( 'launchpad/news-read-time', array(
    'label'              => 'News read time',
    'uses_context'       => array( 'postId' ),
    'get_value_callback' => function ( array $args, WP_Block $block ) {
      $post_id = $block->context['postId'] ?? get_the_ID();
      $value   = get_post_meta( $post_id, 'news_read_time', true );
      return $value ?: gdt_news_read_time( (string) get_post_field( 'post_content', $post_id ) );
    },
  ) );
}
add_action( 'init', 'gdt_news_register_binding_source' );


/**
 * News archive and category archives: 9 per page, and the newest post (shown
 * in the hero's featured card) is skipped so it never repeats in the grid.
 * `offset` disables WP's own paging maths, so it's rebuilt here and
 * found_posts is reduced to match.
 */
function gdt_news_is_archive_query( WP_Query $query ): bool {
  return ! is_admin() && $query->is_main_query()
    && ( $query->is_post_type_archive( 'news' ) || $query->is_tax( 'news-category' ) );
}

function gdt_news_archive_query( WP_Query $query ) {
  if ( ! gdt_news_is_archive_query( $query ) ) {
    return;
  }
  $per_page = 9;
  $paged    = max( 1, (int) $query->get( 'paged' ) );
  $query->set( 'posts_per_page', $per_page );
  $query->set( 'offset', 1 + ( $paged - 1 ) * $per_page );
}
add_action( 'pre_get_posts', 'gdt_news_archive_query' );

function gdt_news_archive_found_posts( $found, WP_Query $query ) {
  return gdt_news_is_archive_query( $query ) ? max( 0, $found - 1 ) : $found;
}
add_filter( 'found_posts', 'gdt_news_archive_found_posts', 10, 2 );


/**
 * Filter pills (core/categories with class c-news-filters__list): prepend an
 * "All" pill that links to the archive and is current on /news-insights/.
 */
function gdt_news_filters_all_pill( string $html, array $block ): string {
  if ( 'news-category' !== ( $block['attrs']['taxonomy'] ?? '' )
    || false === strpos( $block['attrs']['className'] ?? '', 'c-news-filters__list' ) ) {
    return $html;
  }
  $current = is_post_type_archive( 'news' ) ? ' current-cat' : '';
  $all     = '<li class="cat-item cat-item-all' . $current . '"><a href="' . esc_url( get_post_type_archive_link( 'news' ) ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>All</a></li>';
  return preg_replace( '/(<ul[^>]*>)/', '$1' . $all, $html, 1 );
}
add_filter( 'render_block_core/categories', 'gdt_news_filters_all_pill', 10, 2 );


/**
 * News and use case categories are plain labels, not links to the term archive:
 * on listing cards (core/post-terms with the eyebrow style) and in the single
 * post hero (class c-news-post-hero__category).
 */
function gdt_news_hero_category_unlink( string $html, array $block ): string {
  if ( ! preg_match( '/c-news-post-hero__category|is-style-eyebrow/', $block['attrs']['className'] ?? '' ) ) {
    return $html;
  }
  return preg_replace( '#<a\b[^>]*>(.*?)</a>#s', '$1', $html );
}
add_filter( 'render_block_core/post-terms', 'gdt_news_hero_category_unlink', 10, 2 );


/**
 * GenerateBlocks Query tweaks keyed off a custom flag in the block's "query" attribute
 * (the editor keeps unknown keys):
 * - "newsFeatured": true → the newest news post, within the current category on
 *   category archives (the archive grid skips this same post).
 * - "newsRelated": true → 3 news posts excluding the current one, same category first.
 */
function gdt_news_gb_query_args( array $args, array $attributes ): array {
  $flags = $attributes['query'] ?? array();
  unset( $args['newsFeatured'], $args['newsRelated'] );

  if ( ! empty( $flags['newsFeatured'] ) ) {
    if ( is_tax( 'news-category' ) ) {
      $args['tax_query'] = array( array( 'taxonomy' => 'news-category', 'terms' => get_queried_object_id() ) );
    }
    return $args;
  }

  if ( empty( $flags['newsRelated'] ) ) {
    return $args;
  }

  $current = get_queried_object_id();
  $args['post_type']      = 'news';
  $args['posts_per_page'] = 3;
  $args['post__not_in']   = array( $current );

  $terms = wp_get_post_terms( $current, 'news-category', array( 'fields' => 'ids' ) );
  if ( $terms && ! is_wp_error( $terms ) ) {
    $same = get_posts( array(
      'post_type'      => 'news',
      'posts_per_page' => 3,
      'post__not_in'   => array( $current ),
      'fields'         => 'ids',
      'tax_query'      => array( array( 'taxonomy' => 'news-category', 'terms' => $terms ) ),
    ) );
    // Top up with latest posts from any category when the term has fewer than 3.
    if ( count( $same ) < 3 ) {
      $same = array_merge( $same, get_posts( array(
        'post_type'      => 'news',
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
add_filter( 'generateblocks_query_wp_query_args', 'gdt_news_gb_query_args', 10, 2 );
