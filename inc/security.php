<?php
/**
 * Hardening: close the places WordPress hands account names to anonymous
 * visitors, and switch off XML-RPC. Nothing here changes what signed-in
 * editors can do.
 *
 * Server-level items (security headers, CSP, hiding dev files, TLS) are not
 * handled here: see README.md → Security.
 */

defined( 'ABSPATH' ) || exit;


/*------------------------------------*\
    USER ENUMERATION
\*------------------------------------*/

/**
 * REST: /wp/v2/users lists every author's name and slug to anyone. Require a
 * signed-in user who can edit (the block editor still needs the route).
 *
 * @param mixed           $result  Response to send instead, or null to carry on.
 * @param WP_REST_Server  $server  Server instance.
 * @param WP_REST_Request $request Request.
 * @return mixed
 */
function launchpad_rest_hide_users( $result, $server, $request ) {
	if ( 0 === strpos( $request->get_route(), '/wp/v2/users' ) && ! current_user_can( 'edit_posts' ) ) {
		return new WP_Error( 'rest_forbidden', __( 'Sorry, you are not allowed to do that.', 'launchpad' ), array( 'status' => rest_authorization_required_code() ) );
	}
	return $result;
}
add_filter( 'rest_pre_dispatch', 'launchpad_rest_hide_users', 10, 3 );

/**
 * Author archives are not part of this site, and /?author=1 redirects to a URL
 * that spells out the login name. Answer both with a 404. Runs before
 * redirect_canonical (priority 10).
 */
function launchpad_no_author_archives() {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check, value unused.
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'launchpad_no_author_archives', 1 );

/**
 * oEmbed responses name the author and link to the author archive.
 *
 * @param array $data oEmbed response data.
 * @return array
 */
function launchpad_oembed_hide_author( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}
add_filter( 'oembed_response_data', 'launchpad_oembed_hide_author' );

/**
 * Feeds print the author's display name in <dc:creator> / <author>; show the
 * site name instead.
 *
 * @param string $name Author display name.
 * @return string
 */
function launchpad_feed_hide_author( $name ) {
	return is_feed() ? get_bloginfo( 'name' ) : $name;
}
add_filter( 'the_author', 'launchpad_feed_hide_author' );

/**
 * Core XML sitemap: no users sitemap. (Yoast has its own setting for this.)
 *
 * @param WP_Sitemaps_Provider $provider Provider.
 * @param string               $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function launchpad_sitemap_no_users( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'launchpad_sitemap_no_users', 10, 2 );


/*------------------------------------*\
    XML-RPC
\*------------------------------------*/

// Nothing on this site uses XML-RPC (no Jetpack, no mobile app publishing).
// Off: authenticated methods, pingbacks (a known DDoS relay), and the header
// and <head> link that advertise the endpoint.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'pings_open', '__return_false' );

/**
 * The filters above still leave xmlrpc.php answering its built-in system.*
 * methods (system.multicall among them). Refuse the request outright.
 */
function launchpad_block_xmlrpc() {
	if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
		status_header( 403 );
		nocache_headers();
		exit( 'XML-RPC is disabled on this site.' );
	}
}
add_action( 'after_setup_theme', 'launchpad_block_xmlrpc', 0 );

/**
 * Drop the X-Pingback response header.
 *
 * @param array $headers Response headers.
 * @return array
 */
function launchpad_no_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'launchpad_no_pingback_header' );
