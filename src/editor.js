/**
 * Block editor customizations.
 * Registers custom block styles and removes unused blocks.
 */
import { registerBlockStyle, unregisterBlockType, getBlockType } from '@wordpress/blocks';
import domReady from '@wordpress/dom-ready';

// "US / Metric value" inline format (toolbar button in RichText fields).
import './js/editor/unit-format.js';

registerBlockStyle( 'core/paragraph', {
	name: 'secondaryfont',
	label: 'Secondary Font',
} );

registerBlockStyle( 'core/columns', {
	name: 'no-gutter',
	label: 'No Gutters',
} );

// Full-width page section (.is-style-section = .o-section) — set the block to
// "Full width" alignment; children are contained without an inner wrapper.
[ 'core/group', 'generateblocks/element' ].forEach( ( blockName ) =>
	registerBlockStyle( blockName, {
		name: 'section',
		label: 'Section',
	} )
);

// Heading look overrides: the tag stays semantic (one h1, no skipped levels)
// while the heading takes another level's size. Same list on both blocks.
const headingStyles = [
	{ name: 'h1-style', label: 'H1 Style' },
	{ name: 'h2-style', label: 'H2 Style' },
	{ name: 'h3-style', label: 'H3 Style' },
	{ name: 'h4-style', label: 'H4 Style' },
	{ name: 'h5-style', label: 'H5 Style' },
	{ name: 'h6-style', label: 'H6 Style' },
];

// GenerateBlocks — text block styles
[ ...headingStyles, { name: 'eyebrow', label: 'Eyebrow Style' } ].forEach( ( style ) =>
	registerBlockStyle( 'generateblocks/text', style )
);

// GenerateBlocks — button and text-link looks for the Text block used as a link
// (Figma style guide "03 · Buttons & links"; CSS in components/_buttons.scss).
[
	{ name: 'btn-blue', label: 'Button: Primary (Blue)' },
	{ name: 'btn-white', label: 'Button: Reversed (White)' },
	{ name: 'btn-outline-light', label: 'Button: Outline (White)' },
	{ name: 'btn-teal-2', label: 'Button: Soft Accent (Teal 2)' },
	{ name: 'link-cta', label: 'Text Link' },
].forEach( ( style ) => registerBlockStyle( 'generateblocks/text', style ) );

// Eyebrow Heading block — the eyebrow span keeps its own typography
headingStyles.forEach( ( style ) => registerBlockStyle( 'launchpad/eyebrow-heading', style ) );

// Core paragraph — same eyebrow class, so the heading spacing rules treat it alike
registerBlockStyle( 'core/paragraph', { name: 'eyebrow', label: 'Eyebrow Style' } );

domReady( () => {
	// Unregister blocks not used in this theme.
	// NOTE: Do NOT unregister FSE-required blocks:
	//   core/site-logo, core/site-title, core/site-tagline — used in header template
	//   core/search, core/query-title                      — used in 404/search/archive templates
	//   core/social-links                                  — footer social icons
	//   core/categories                                    — News archive category filters
	const blocksToRemove = [
		// Buttons are GenerateBlocks buttons (patterns.md §7); the core pair only confuses editors.
		'core/button',
		'core/buttons',
		'core/preformatted',
		'core/verse',
		'core/pullquote',
		'core/media-text',
		'core/more',
		'core/calendar',
		'core/latest-comments',
		'core/tag-cloud',
		'core/rss',
		'core/latest-posts',
		'core/archives',
	];

	blocksToRemove.forEach( ( blockName ) => {
		if ( getBlockType( blockName ) ) {
			unregisterBlockType( blockName );
		}
	} );
} );
