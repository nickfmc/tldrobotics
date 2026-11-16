<?php
/**
 * Block editor theme support and customizations.
 */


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
 * @param string $file File name inside img/home/, e.g. 'hero-standin.webp'.
 * @return array { id: int (0 when not in the library), url: string }
 */
function launchpad_pattern_image( $file ) {
	static $resolved = array();

	$file = basename( (string) $file );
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
		$url = get_theme_file_uri( 'img/home/' . $file );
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
