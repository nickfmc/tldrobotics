<?php
/**
 * Favicon set, shipped with the theme (img/favicon/): white TLD mark on TLD Blue.
 * Printed in the <head> of the site, the admin and the login screen by
 * launchpad_favicon_head() (inc/gdt-custom.php), unless a Site Icon is set in
 * Settings → General, which then takes over.
 *
 * - favicon.ico (16/32/48): legacy browsers and anything asking for /favicon.ico
 * - favicon.svg: modern browsers, sharp at any size
 * - apple-touch-icon.png (180): iOS home screen
 * - manifest.json (192/512): Android / installed shortcut
 */

defined( 'ABSPATH' ) || exit;

$dir = get_theme_file_uri( 'img/favicon/' );
?>
<link rel="icon" href="<?php echo esc_url( $dir . 'favicon.ico' ); ?>" sizes="48x48">
<link rel="icon" href="<?php echo esc_url( $dir . 'favicon.svg' ); ?>" type="image/svg+xml" sizes="any">
<link rel="apple-touch-icon" href="<?php echo esc_url( $dir . 'apple-touch-icon.png' ); ?>">
<link rel="manifest" href="<?php echo esc_url( $dir . 'manifest.json' ); ?>">
<meta name="theme-color" content="#014F9A">
