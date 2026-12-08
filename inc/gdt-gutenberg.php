<?php
/**
 * Block editor theme support and customizations.
 */

defined( 'ABSPATH' ) || exit;


/**
 * Enqueue block editor customization script.
 * Uses the wp-scripts built file so WP package dependencies are auto-declared
 * via the generated .asset.php file.
 */
function launchpad_block_editor_scripts() {
	$asset_file = get_stylesheet_directory() . '/build/editor.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}
	$asset = include $asset_file;
	wp_enqueue_script(
		'launchpad-block-editor',
		get_stylesheet_directory_uri() . '/build/editor.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'launchpad_block_editor_scripts' );


/**
 * Register the patterns/ directory so WP auto-loads theme patterns.
 * Each pattern declares its own title, slug, and categories via file header.
 */
function launchpad_register_patterns() {
	register_block_pattern_category(
		'launchpad',
		array( 'label' => __( 'LaunchPad', 'launchpad' ) )
	);
}
add_action( 'init', 'launchpad_register_patterns' );


/**
 * Add a custom block category.
 *
 * @param array $categories Array of block categories.
 * @return array
 */
function launchpad_block_category( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'myblocks',
				'title' => __( 'Custom Blocks', 'launchpad' ),
			),
		),
		$categories
	);
}
add_filter( 'block_categories_all', 'launchpad_block_category', 10, 2 );


/**
 * Return the filemtime version for a theme asset, or false if file not found.
 *
 * @param string $script_path Path relative to the theme root (e.g. '/src/js/splide.min.js').
 * @return int|false
 */
function launchpad_asset_version( $script_path ) {
	$file_path = get_template_directory() . $script_path;
	if ( file_exists( $file_path ) ) {
		return filemtime( $file_path );
	}
	return false;
}


/**
 * Register native block types.
 */
function launchpad_register_blocks() {
	register_block_type( get_stylesheet_directory() . '/blocks/search-trigger/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/eyebrow-heading/block.json' );

	// Accordions: the parent's editor script registers both parent and item.
	register_block_type( get_stylesheet_directory() . '/blocks/accordion/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/accordion/item/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/media-accordion/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/media-accordion/item/block.json' );

	// Testimonials: the parent's editor script registers both parent and item.
	register_block_type( get_stylesheet_directory() . '/blocks/testimonials/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/testimonials/item/block.json' );

	register_block_type( get_stylesheet_directory() . '/blocks/image-card/block.json' );
	register_block_type( get_stylesheet_directory() . '/blocks/logo-carousel/block.json' );
}
add_action( 'init', 'launchpad_register_blocks', 5 );


/**
 * Resolve a pattern's content image to the Media Library.
 *
 * Patterns ship with stand-in photos in img/home/. Content images belong in the
 * Media Library (responsive srcset, alt text, replaceable by editors), so this
 * looks for an attachment with the same file name and falls back to the theme
 * copy when none has been uploaded. Icons, logos and decoration stay theme files.
 *
 * @param string $file File name inside img/home/, e.g. 'hero-standin.webp', or with another
 *                     img/ folder in front, e.g. 'about/about-hero.webp'.
 * @return array { id: int (0 when not in the library), url: string }
 */
function launchpad_pattern_image( $file ) {
	static $resolved = array();

	$path = wp_normalize_path( (string) $file );
	$dir  = false !== strpos( $path, '/' ) ? sanitize_key( dirname( $path ) ) : 'home';
	$file = basename( $path );
	if ( isset( $resolved[ $file ] ) ) {
		return $resolved[ $file ];
	}

	$key = 'launchpad_pattern_image_' . md5( $file );
	$id  = get_transient( $key );

	if ( false === $id ) {
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'meta_query'     => array(
					'relation' => 'OR',
					array( 'key' => '_wp_attached_file', 'value' => $file ),
					array( 'key' => '_wp_attached_file', 'value' => '/' . $file, 'compare' => 'LIKE' ),
				),
			)
		);
		$id    = $found ? (int) $found[0] : 0;
		set_transient( $key, $id, $id ? DAY_IN_SECONDS : 5 * MINUTE_IN_SECONDS );
	}

	$url = $id ? wp_get_attachment_url( $id ) : false;
	if ( ! $url ) {
		$id  = 0;
		$url = get_theme_file_uri( 'img/' . ( $dir ? $dir : 'home' ) . '/' . $file );
	}

	$resolved[ $file ] = array( 'id' => (int) $id, 'url' => $url );
	return $resolved[ $file ];
}


/**
 * Core Image block markup for a pattern's content image (see launchpad_pattern_image()).
 *
 * @param string $file File name inside img/home/.
 * @param array  $args { class: string, alt: string, href: string (wraps the image in a link) }
 * @return string Serialized block markup.
 */
function launchpad_pattern_image_block( $file, $args = array() ) {
	$args  = wp_parse_args( $args, array( 'class' => '', 'alt' => '', 'href' => '' ) );
	$image = launchpad_pattern_image( $file );

	$attrs = array();
	if ( $image['id'] ) {
		$attrs['id'] = $image['id'];
	}
	$attrs['sizeSlug']        = 'full';
	$attrs['linkDestination'] = $args['href'] ? 'custom' : 'none';
	if ( $args['class'] ) {
		$attrs['className'] = $args['class'];
	}

	$img = sprintf(
		'<img src="%s" alt="%s"%s/>',
		esc_url( $image['url'] ),
		esc_attr( $args['alt'] ),
		$image['id'] ? ' class="wp-image-' . $image['id'] . '"' : ''
	);
	if ( $args['href'] ) {
		$img = '<a href="' . esc_url( $args['href'] ) . '">' . $img . '</a>';
	}

	return sprintf(
		"<!-- wp:image %s -->\n<figure class=\"%s\">%s</figure>\n<!-- /wp:image -->",
		wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ),
		esc_attr( trim( 'wp-block-image size-full ' . $args['class'] ) ),
		$img
	);
}


/**
 * Specification table markup for a product page (patterns/eztow-specs.php,
 * dolly-specs.php): a row of column labels, then one heading and one core
 * Table block per group. Styled by .pat-spec-table in _product.scss.
 *
 * Each table carries its own header row for screen readers (hidden on
 * screen); the visible column labels are decorative, so they are aria-hidden.
 *
 * @param array  $groups Group title => rows of [ specification, value, details ].
 *                       Copy may carry {{US|Metric}} tokens (launchpad_unit_text()).
 * @param string $prefix Six hex characters that start this pattern's uniqueIds.
 * @return string Serialized block markup.
 */
function launchpad_pattern_spec_table( array $groups, string $prefix ): string {
	$prefix  = preg_replace( '/[^a-f0-9]/', '', $prefix );
	$columns = array( 'Specification', 'Value', 'Details' );

	$out  = "<!-- wp:generateblocks/element {\"uniqueId\":\"{$prefix}01\",\"tagName\":\"div\",\"className\":\"pat-spec-table\"} -->\n";
	$out .= "<div class=\"pat-spec-table\">\n";

	$out .= "<!-- wp:generateblocks/element {\"uniqueId\":\"{$prefix}02\",\"tagName\":\"div\",\"htmlAttributes\":{\"aria-hidden\":\"true\"},\"className\":\"pat-spec-table__cols\"} -->\n";
	$out .= "<div class=\"pat-spec-table__cols\" aria-hidden=\"true\">\n";
	foreach ( $columns as $column ) {
		$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $column ) . "</p>\n<!-- /wp:paragraph -->\n";
	}
	$out .= "</div>\n<!-- /wp:generateblocks/element -->\n";

	$head = '<thead><tr><th>' . implode( '</th><th>', array_map( 'esc_html', $columns ) ) . '</th></tr></thead>';

	foreach ( $groups as $title => $rows ) {
		$out .= "<!-- wp:heading {\"level\":3,\"className\":\"pat-spec-table__group\"} -->\n";
		$out .= '<h3 class="wp-block-heading pat-spec-table__group">' . esc_html( $title ) . "</h3>\n<!-- /wp:heading -->\n";

		$body = '';
		foreach ( $rows as $row ) {
			$body .= '<tr><td>' . implode( '</td><td>', array_map( 'launchpad_unit_text', $row ) ) . '</td></tr>';
		}

		$out .= "<!-- wp:table {\"className\":\"pat-spec-table__table\"} -->\n";
		$out .= '<figure class="wp-block-table pat-spec-table__table"><table class="has-fixed-layout">' . $head . '<tbody>' . $body . "</tbody></table></figure>\n";
		$out .= "<!-- /wp:table -->\n";
	}

	return $out . "</div>\n<!-- /wp:generateblocks/element -->";
}


/**
 * GenerateBlocks Media block markup for a pattern image that fills its container
 * (the background of a hero or card). See launchpad_pattern_image().
 *
 * @param string $file      File name inside img/home/, or 'folder/file' for another img/ folder.
 * @param string $unique_id The block's 8-character hex uniqueId.
 * @param string $class     The block's pat- class.
 * @param string $alt       Alt text; empty for a decorative background.
 * @return string Serialized block markup.
 */
function launchpad_pattern_media_block( $file, $unique_id, $class, $alt = '' ) {
	$image = launchpad_pattern_image( $file );
	$id    = preg_replace( '/[^a-f0-9]/', '', (string) $unique_id );
	$class = trim( $class . ( $image['id'] ? ' wp-image-' . $image['id'] : '' ) );

	$attrs = array(
		'uniqueId'       => $id,
		'mediaId'        => $image['id'],
		'tagName'        => 'img',
		'htmlAttributes' => array(
			'src' => esc_url( $image['url'] ),
			'alt' => $alt,
		),
		'className'      => $class,
		'styles'         => array(
			'height'    => '100%',
			'left'      => '0',
			'objectFit' => 'cover',
			'position'  => 'absolute',
			'top'       => '0',
			'width'     => '100%',
		),
		'css'            => ".gb-media-{$id}{height:100%;left:0;object-fit:cover;position:absolute;top:0;width:100%}",
	);

	return sprintf(
		"<!-- wp:generateblocks/media %s -->\n<img class=\"%s\" src=\"%s\" alt=\"%s\"/>\n<!-- /wp:generateblocks/media -->",
		wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ),
		esc_attr( "gb-media-{$id} {$class}" ),
		esc_url( $image['url'] ),
		esc_attr( $alt )
	);
}


/**
 * GenerateBlocks Page Numbers prints numbers only. Add the class `has-prev-next`
 * to the block to get Previous / Next links as well. Main-query loops only
 * (a Query block with "Inherit query from template" on): it re-runs
 * paginate_links() for the global query.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function launchpad_gb_page_numbers_prev_next( $html, $block ) {
	if ( '' === trim( (string) $html ) || false === strpos( $block['attrs']['className'] ?? '', 'has-prev-next' ) ) {
		return $html;
	}

	$links = paginate_links(
		array(
			'prev_text' => __( 'Previous', 'launchpad' ),
			'next_text' => __( 'Next', 'launchpad' ),
		)
	);
	if ( ! $links ) {
		return $html;
	}

	return preg_replace_callback(
		'#(<(nav|div|section)\b[^>]*>).*(</\2>)\s*$#s',
		function ( $m ) use ( $links ) {
			return $m[1] . $links . $m[3];
		},
		$html,
		1
	);
}
add_filter( 'render_block_generateblocks/query-page-numbers', 'launchpad_gb_page_numbers_prev_next', 10, 2 );

/**
 * Hero background video: whatever the editor's Video settings say, a video in
 * a hero plays silently on a loop with no controls, and uses the hero's
 * background image as its poster.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 */
function launchpad_hero_video_attributes( $html, $block ) {
	// Home and About heroes, and the video tile in the product / technology hero.
	if ( ! preg_match( '/pat-(home|about|tech)-hero__video/', $block['attrs']['className'] ?? '' ) ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'video' ) ) {
		$tags->remove_attribute( 'controls' );
		$tags->set_attribute( 'autoplay', true );
		$tags->set_attribute( 'loop', true );
		$tags->set_attribute( 'muted', true );
		$tags->set_attribute( 'playsinline', true );
		$tags->set_attribute( 'preload', 'metadata' );
		$tags->set_attribute( 'aria-hidden', 'true' );
		$tags->set_attribute( 'tabindex', '-1' );
		$tags->add_class( 'js-hero-video' );
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/video', 'launchpad_hero_video_attributes', 10, 2 );


/**
 * About team cards: the LinkedIn link (GenerateBlocks Text with the class
 * pat-about-member__linkedin) opens in a new tab. Added on render so it holds
 * whenever an editor changes the URL; placeholder "#" links are left alone.
 */
function launchpad_about_linkedin_new_tab( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'pat-about-member__linkedin' ) ) {
		return $html;
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'a' ) ) {
		$href = (string) $tags->get_attribute( 'href' );
		if ( '' !== $href && '#' !== $href[0] ) {
			$tags->set_attribute( 'target', '_blank' );
			$tags->set_attribute( 'rel', 'noopener noreferrer' );
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block_generateblocks/text', 'launchpad_about_linkedin_new_tab', 10, 2 );
