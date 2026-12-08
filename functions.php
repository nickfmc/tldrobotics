<?php
/**
 * LaunchPad Theme — functions.php
 *
 * Loads all inc/ modules. Do not add functions here directly.
 */

defined( 'ABSPATH' ) || exit;

// Core theme functions.
require_once get_template_directory() . '/inc/gdt-cleanup.php';
require_once get_template_directory() . '/inc/gdt-gutenberg.php';
require_once get_template_directory() . '/inc/gdt-enqueues.php';
require_once get_template_directory() . '/inc/gdt-menus.php';
require_once get_template_directory() . '/inc/gdt-content.php';
require_once get_template_directory() . '/inc/gdt-images.php';
require_once get_template_directory() . '/inc/gdt-toolbelt.php';

// Custom post types / taxonomies (enable as needed).
// require_once get_template_directory() . '/inc/custom-post-type.php';
// require_once get_template_directory() . '/inc/custom-taxonomy.php';
require_once get_template_directory() . '/inc/cpt-news.php';
require_once get_template_directory() . '/inc/cpt-use-cases.php';
require_once get_template_directory() . '/inc/search.php';

// Hardening: user enumeration, XML-RPC.
require_once get_template_directory() . '/inc/security.php';

// Admin customizations.
require_once get_template_directory() . '/inc/admin.php';

// Per-project custom functions.
require_once get_template_directory() . '/inc/gdt-custom.php';

// US / Metric unit values (helper, [unit] shortcode, head script).
require_once get_template_directory() . '/inc/units.php';

// Google Tag Manager / Google tag (Settings → Tracking).
require_once get_template_directory() . '/inc/tracking.php';
