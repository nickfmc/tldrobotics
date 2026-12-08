<?php
/**
 * One-off content migration: add three team members to the About page team
 * grid (pattern: patterns/about-team.php) — Hani Majzoub, Jin Gao and
 * David Croenne — after the existing cards.
 *
 * Their photos must be in the Media Library first, under these file names:
 *   team-hani-majzoub.webp, team-jin-gao.webp, team-david-croenne.webp
 *
 * Dry run (prints what would change, writes nothing):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/add-team-members.php
 *
 * Apply (the page gets a revision, so it can be rolled back):
 *   wp eval-file wp-content/themes/tldrobotics/migrations/add-team-members.php apply
 *
 * Safe to re-run: a member already on the page is reported and skipped.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

// Photo, name, role, bio, LinkedIn URL ('' = no link).
$members = array(
	array( 'team-hani-majzoub.webp', 'Hani Majzoub', 'Executive Director, Strategic Partnerships', 'Hani Majzoub leads strategic partnerships at TLD Robotics, bringing more than 20 years of international experience across mobility, energy and technology. Before joining TLD, he held senior roles with leading automotive companies and multinational conglomerates, driving enterprise sales and energy activities across the Middle East, North Africa and Turkey, with additional international exposure to Europe, Germany and Japan. As Executive Director, Strategic Partnerships, he builds relationships that accelerate autonomous ground operations, drawing on his experience bringing new technologies to market across complex international environments.', 'https://ae.linkedin.com/in/majzoub' ),
	array( 'team-jin-gao.webp', 'Jin Gao', 'Director Sales and Service, China', 'Jin Gao leads sales and service for TLD Robotics in China, connecting customers with the commercial, technical and operational support needed to deploy autonomous solutions successfully. With a strong understanding of the Chinese market and customer environment, he supports opportunities from early engagement through deployment and ongoing service. As Director Sales and Service, China, he helps build long-term customer relationships and expand the adoption of driverless ground operations across this important market.', 'https://www.linkedin.com/in/jin-gao-237728454' ),
	array( 'team-david-croenne.webp', 'David Croenne', 'Chief of Staff', 'David Croenne serves as Chief of Staff and strategic advisor to the CEO of TLD Robotics, bringing extensive experience across autonomous mobility, software product management, quality and business operations. He has been with the company for more than 10 years, with roles spanning product management, fleet management and operational excellence. He coordinates leadership governance, oversees business operations, quality management and drives continuous improvement. His role focuses on strengthening organizational effectiveness, cross-functional alignment and the operating discipline needed to support TLD Robotics’ international growth and scalability.', 'https://www.linkedin.com/in/davidcroenne/' ),
);

global $wpdb;
$page_id = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%pat-about-team__grid%' LIMIT 1" );
if ( ! $page_id ) {
	WP_CLI::error( 'About page team grid not found.' );
}
$content = get_post( $page_id )->post_content;

// The grid's closing comment: the cards go in just before it.
$grid_at = strpos( $content, 'pat-about-team__grid' );
$start   = strrpos( substr( $content, 0, $grid_at ), '<!-- wp:generateblocks/element' );
$depth   = 0;
$offset  = $start;
$close   = null;
while ( preg_match( '#<!-- (/?)wp:generateblocks/element\b#', $content, $m, PREG_OFFSET_CAPTURE, $offset ) ) {
	$depth += '/' === $m[1][0] ? -1 : 1;
	$offset = $m[0][1] + strlen( $m[0][0] );
	if ( 0 === $depth ) {
		$close = $m[0][1];
		break;
	}
}
if ( null === $close ) {
	WP_CLI::error( 'Team grid is not in the expected shape.' );
}
// </div> that closes the grid sits right before its closing comment.
$insert_at = strrpos( substr( $content, 0, $close ), '</div>' );

$n     = preg_match_all( '#"uniqueId":"c03005[0-9a-f]{2}"#', $content );
$cards = '';
$added = 0;

foreach ( $members as $member ) {
	list( $file, $name, $role, $bio, $linkedin ) = $member;

	if ( false !== strpos( $content, 'pat-about-member__name">' . $name . '<' ) ) {
		WP_CLI::log( "{$name}: already on the page, skipped." );
		continue;
	}

	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_wp_attached_file', 'value' => '/' . $file, 'compare' => 'LIKE' ) ) ) );
	if ( ! $found ) {
		WP_CLI::warning( "{$name}: {$file} is not in the Media Library, skipped." );
		continue;
	}
	$image = (int) $found[0];
	$src   = esc_url( wp_get_attachment_url( $image ) );
	$x     = sprintf( '%02x', ++$n );
	$n_    = esc_html( $name );
	$r_    = esc_html( $role );
	$b_    = esc_html( $bio );
	$link  = '';
	if ( $linkedin ) {
		$href = esc_url( $linkedin );
		$link = "\n\n" . '<!-- wp:generateblocks/text {"uniqueId":"c03009' . $x . '","tagName":"a","htmlAttributes":{"href":"' . $href . '"},"className":"pat-about-member__linkedin"} -->' . "\n"
			. '<a class="gb-text pat-about-member__linkedin" href="' . $href . '">' . $n_ . ' on LinkedIn</a>' . "\n"
			. '<!-- /wp:generateblocks/text -->';
	}

	$cards .= "\n\n" . '<!-- wp:generateblocks/element {"uniqueId":"c03005' . $x . '","tagName":"div","className":"pat-about-member"} -->' . "\n"
		. '<div class="pat-about-member"><!-- wp:image {"id":' . $image . ',"sizeSlug":"full","linkDestination":"none","className":"pat-about-member__photo"} -->' . "\n"
		. '<figure class="wp-block-image size-full pat-about-member__photo"><img src="' . $src . '" alt="' . esc_attr( $name ) . '" class="wp-image-' . $image . '"/></figure>' . "\n"
		. '<!-- /wp:image -->' . "\n\n"
		. '<!-- wp:generateblocks/element {"uniqueId":"c03006' . $x . '","tagName":"div","className":"pat-about-member__body"} -->' . "\n"
		. '<div class="pat-about-member__body"><!-- wp:heading {"level":3,"className":"pat-about-member__name"} -->' . "\n"
		. '<h3 class="wp-block-heading pat-about-member__name">' . $n_ . '</h3>' . "\n"
		. '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"pat-about-member__role"} -->' . "\n"
		. '<p class="pat-about-member__role">' . $r_ . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:generateblocks/element -->' . "\n\n"
		. '<!-- wp:generateblocks/element {"uniqueId":"c03007' . $x . '","tagName":"div","className":"pat-about-member__back"} -->' . "\n"
		. '<div class="pat-about-member__back"><!-- wp:generateblocks/element {"uniqueId":"c03008' . $x . '","tagName":"div","className":"pat-about-member__back-name"} -->' . "\n"
		. '<div class="pat-about-member__back-name"><!-- wp:paragraph {"className":"pat-about-member__name"} -->' . "\n"
		. '<p class="pat-about-member__name">' . $n_ . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . $link . '</div>' . "\n"
		. '<!-- /wp:generateblocks/element -->' . "\n\n"
		. '<!-- wp:paragraph {"className":"pat-about-member__role"} -->' . "\n"
		. '<p class="pat-about-member__role">' . $r_ . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:generateblocks/element {"uniqueId":"c0300a' . $x . '","tagName":"div","className":"pat-about-member__bio"} -->' . "\n"
		. '<div class="pat-about-member__bio"><!-- wp:paragraph -->' . "\n"
		. '<p>' . $b_ . '</p>' . "\n"
		. '<!-- /wp:paragraph --></div>' . "\n"
		. '<!-- /wp:generateblocks/element --></div>' . "\n"
		. '<!-- /wp:generateblocks/element --></div>' . "\n"
		. '<!-- /wp:generateblocks/element -->';

	WP_CLI::log( "{$name}: card {$x}, photo #{$image}" . ( $linkedin ? '' : ' (no LinkedIn link)' ) . '.' );
	$added++;
}

if ( $apply && $added ) {
	$updated = substr( $content, 0, $insert_at ) . $cards . substr( $content, $insert_at );
	$result  = wp_update_post( array( 'ID' => $page_id, 'post_content' => wp_slash( $updated ) ), true );
	is_wp_error( $result ) ? WP_CLI::warning( $result->get_error_message() ) : WP_CLI::success( "{$added} team member(s) added to page {$page_id}." );
}

if ( ! $apply ) {
	WP_CLI::log( 'Dry run. Add "apply" to write the changes.' );
}
