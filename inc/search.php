<?php
/**
 * Search results (templates/search.html).
 *
 * Each result carries a small eyebrow label saying what it is. The template
 * holds a placeholder paragraph (class c-search-result__type); this fills it
 * with the current result's content type, e.g. Page, News, Use Case.
 */

defined( 'ABSPATH' ) || exit;

function gdt_search_result_type( string $html, array $block ): string {
  if ( false === strpos( $block['attrs']['className'] ?? '', 'c-search-result__type' ) ) {
    return $html;
  }
  $type = get_post_type_object( (string) get_post_type() );
  if ( ! $type ) {
    return '';
  }
  // News is filed under a plural label; the rest read better in the singular.
  $label = 'news' === $type->name ? $type->labels->name : $type->labels->singular_name;
  return preg_replace( '#(<p[^>]*>).*?(</p>)#s', '$1' . esc_html( $label ) . '$2', $html, 1 );
}
add_filter( 'render_block_core/paragraph', 'gdt_search_result_type', 10, 2 );
