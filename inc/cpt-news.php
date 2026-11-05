<?php
/**
 * News custom post type + News Category taxonomy.
 *
 * URLs: /news/ (archive), /news/{slug}/ (single), /news-category/{term}/ (term archive).
 * Matches the old tracteasy.com structure so redirects only need to cover changed slugs.
 */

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
    'rewrite'              => array( 'slug' => 'news', 'with_front' => false ),
    'capability_type'      => 'post',
    'has_archive'          => 'news',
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
  foreach ( array( 'news_location', 'news_read_time', 'news_source_url', 'news_original_author' ) as $key ) {
    register_post_meta( 'news', $key, array(
      'type'              => 'string',
      'single'            => true,
      'show_in_rest'      => true,
      'sanitize_callback' => 'sanitize_text_field',
      'auth_callback'     => function () { return current_user_can( 'edit_posts' ); },
    ) );
  }
}


/**
 * Flush rewrites once after the CPT is first registered (or its rules change).
 */
function gdt_news_flush_rewrites() {
  $version = '1';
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
 * 9 posts per page on the news archive and category archives.
 */
function gdt_news_archive_query( WP_Query $query ) {
  if ( is_admin() || ! $query->is_main_query() ) {
    return;
  }
  if ( $query->is_post_type_archive( 'news' ) || $query->is_tax( 'news-category' ) ) {
    $query->set( 'posts_per_page', 9 );
  }
}
add_action( 'pre_get_posts', 'gdt_news_archive_query' );


/**
 * Query loop tweaks keyed off a custom flag in the query block's "query" attribute
 * (the editor keeps unknown keys, and they reach post-template via context):
 * - "newsRelated": true → 3 news posts excluding the current one, same category first.
 */
function gdt_news_query_loop_vars( array $query, WP_Block $block ): array {
  if ( empty( $block->context['query']['newsRelated'] ) ) {
    return $query;
  }

  $current = get_queried_object_id();
  $query['post_type']      = 'news';
  $query['posts_per_page'] = 3;
  $query['post__not_in']   = array( $current );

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
    $query['post__in'] = $same ?: array( 0 );
    $query['orderby']  = 'post__in';
  }

  return $query;
}
add_filter( 'query_loop_block_query_vars', 'gdt_news_query_loop_vars', 10, 2 );
