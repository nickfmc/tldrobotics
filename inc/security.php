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


/*------------------------------------*\
    AUTHOR DETAILS
\*------------------------------------*/

// Content on this site is published by the company, not by named people, and
// an account's display name can be its e-mail address. So nothing a visitor
// (or a scraper) can request names an account: every author name reads as the
// site name, avatars carry no e-mail hash, and SEO markup and the REST API
// leave the author out. The admin area is untouched.

/**
 * True for requests that should not see account details: the front end, feeds
 * and REST requests from visitors who cannot edit.
 *
 * @return bool
 */
function launchpad_hide_author_details() {
	if ( wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return false;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return ! current_user_can( 'edit_posts' );
	}
	return ! is_admin();
}

/**
 * Author names (bylines, the Post Author block, comment authors who are
 * registered users) read as the site name.
 *
 * @param string $name Display name.
 * @return string
 */
function launchpad_author_name_is_site( $name ) {
	return launchpad_hide_author_details() ? get_bloginfo( 'name' ) : $name;
}
add_filter( 'the_author', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_display_name', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_nickname', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_user_nicename', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_user_login', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_first_name', 'launchpad_author_name_is_site', 20 );
add_filter( 'get_the_author_last_name', '__return_empty_string', 20 );

/**
 * E-mail and website of an account are never printed on the front end.
 *
 * @param string $value Stored value.
 * @return string
 */
function launchpad_author_contact_is_empty( $value ) {
	return launchpad_hide_author_details() ? '' : $value;
}
add_filter( 'get_the_author_user_email', 'launchpad_author_contact_is_empty', 20 );
add_filter( 'get_the_author_user_url', 'launchpad_author_contact_is_empty', 20 );
add_filter( 'get_the_author_description', 'launchpad_author_contact_is_empty', 20 );

/**
 * Comments left by a registered user show the site name, not the account's.
 *
 * @param string     $author  Comment author name.
 * @param string     $id      Comment ID.
 * @param WP_Comment $comment Comment.
 * @return string
 */
function launchpad_comment_author_is_site( $author, $id = '', $comment = null ) {
	if ( $comment instanceof WP_Comment && $comment->user_id && launchpad_hide_author_details() ) {
		return get_bloginfo( 'name' );
	}
	return $author;
}
add_filter( 'get_comment_author', 'launchpad_comment_author_is_site', 20, 3 );

/**
 * Author links point at the home page (the archives are 404s, and the real
 * address spells out the account's slug).
 *
 * @param string $link Author archive URL.
 * @return string
 */
function launchpad_author_link_is_home( $link ) {
	return launchpad_hide_author_details() ? home_url( '/' ) : $link;
}
add_filter( 'author_link', 'launchpad_author_link_is_home', 20 );

/**
 * A Gravatar address is a hash of the e-mail, which can be matched back to
 * it. Outside the admin area every avatar is the generic silhouette.
 *
 * @param array $args Avatar arguments.
 * @return array
 */
function launchpad_avatar_without_email_hash( $args ) {
	if ( launchpad_hide_author_details() ) {
		$size        = isset( $args['size'] ) ? (int) $args['size'] : 96;
		$args['url'] = 'https://secure.gravatar.com/avatar/?d=mm&s=' . $size;
	}
	return $args;
}
add_filter( 'pre_get_avatar_data', 'launchpad_avatar_without_email_hash', 20 );

/**
 * REST: posts carry no author ID or author link for visitors.
 *
 * @param WP_REST_Response $response Response.
 * @return WP_REST_Response
 */
function launchpad_rest_hide_post_author( $response ) {
	if ( $response instanceof WP_REST_Response && ! current_user_can( 'edit_posts' ) ) {
		$data = $response->get_data();
		if ( is_array( $data ) && array_key_exists( 'author', $data ) ) {
			unset( $data['author'] );
			$response->set_data( $data );
		}
		$response->remove_link( 'author' );
	}
	return $response;
}

function launchpad_rest_hide_post_author_hooks() {
	foreach ( get_post_types( array( 'show_in_rest' => true ) ) as $type ) {
		add_filter( "rest_prepare_{$type}", 'launchpad_rest_hide_post_author', 20 );
	}
}
add_action( 'rest_api_init', 'launchpad_rest_hide_post_author_hooks', 20 );

// Yoast SEO: no <meta name="author">, no "Written by" label for Slack / X, and
// no author Person in the schema graph (the publisher stays the organisation).
add_filter( 'wpseo_meta_author', '__return_false' );

function launchpad_yoast_no_written_by( $data ) {
	if ( is_array( $data ) ) {
		unset( $data[ __( 'Written by', 'wordpress-seo' ) ], $data['Written by'] );
	}
	return $data;
}
add_filter( 'wpseo_enhanced_slack_data', 'launchpad_yoast_no_written_by' );

function launchpad_yoast_no_author_piece( $pieces ) {
	return array_filter(
		(array) $pieces,
		function ( $piece ) {
			return ! ( is_object( $piece ) && 'Yoast\WP\SEO\Generators\Schema\Author' === get_class( $piece ) );
		}
	);
}
add_filter( 'wpseo_schema_graph_pieces', 'launchpad_yoast_no_author_piece', 20 );

function launchpad_yoast_article_no_author( $data ) {
	if ( is_array( $data ) ) {
		unset( $data['author'] );
	}
	return $data;
}
add_filter( 'wpseo_schema_article', 'launchpad_yoast_article_no_author', 20 );


/*------------------------------------*\
    LOGIN
\*------------------------------------*/

/**
 * The sign-in and lost-password screens say whether an account exists ("the
 * password for … is incorrect", "there is no account with that e-mail"), which
 * lets anyone test an address. One message for all of those cases.
 *
 * @param WP_Error $errors Login errors.
 * @return WP_Error
 */
function launchpad_generic_login_errors( $errors ) {
	if ( ! $errors instanceof WP_Error ) {
		return $errors;
	}
	$telling = array( 'invalid_username', 'invalid_email', 'incorrect_password', 'invalidcombo' );

	if ( array_intersect( $telling, $errors->get_error_codes() ) ) {
		foreach ( $telling as $code ) {
			$errors->remove( $code );
		}
		$errors->add( 'launchpad_login_failed', __( 'Those details were not recognised. Please check them and try again.', 'launchpad' ) );
	}
	return $errors;
}
add_filter( 'wp_login_errors', 'launchpad_generic_login_errors' );

/**
 * REST: a comment left by a registered user names the site, and carries no
 * user ID. (The REST API reads the stored name directly, so the comment
 * filter above does not reach it.)
 *
 * @param WP_REST_Response $response Response.
 * @param WP_Comment       $comment  Comment.
 * @return WP_REST_Response
 */
function launchpad_rest_hide_comment_author( $response, $comment ) {
	if ( $response instanceof WP_REST_Response && $comment->user_id && ! current_user_can( 'edit_posts' ) ) {
		$data = $response->get_data();
		if ( is_array( $data ) ) {
			if ( isset( $data['author_name'] ) ) {
				$data['author_name'] = get_bloginfo( 'name' );
			}
			unset( $data['author'], $data['author_url'] );
			$response->set_data( $data );
		}
		$response->remove_link( 'author' );
	}
	return $response;
}
add_filter( 'rest_prepare_comment', 'launchpad_rest_hide_comment_author', 20, 2 );

// Yoast also points each page's WebPage entry at the author.
add_filter( 'wpseo_schema_webpage', 'launchpad_yoast_article_no_author', 20 );
