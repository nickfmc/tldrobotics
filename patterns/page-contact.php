<?php
/**
 * Title: Page — Contact
 * Slug: launchpad/page-contact
 * Categories: featured
 * Description: Contact page: page heading and intro, a short "what to expect" block with three points, and the Contact form (Gravity Forms) on a card over a full-height photo.
 */

defined( 'ABSPATH' ) || exit;

$points = array(
	array( 'Sales and Demos', 'Tell us about your routes and loads, and we’ll show you how driverless towing could fit your site.' ),
	array( 'Customer Support', 'Already running our vehicles? Our regional teams keep your fleet moving, wherever you operate.' ),
	array( 'Press and Partners', 'For media requests and partnership ideas, send us a note and the right person will reply.' ),
);

// The Contact form: first Gravity Forms form titled "Contact", else form 1.
$form_id = 1;
if ( class_exists( 'GFAPI' ) ) {
	foreach ( GFAPI::get_forms() as $form ) {
		if ( 'Contact' === $form['title'] ) {
			$form_id = (int) $form['id'];
			break;
		}
	}
}
?>
<!-- wp:generateblocks/element {"uniqueId":"f2000100","tagName":"div","align":"full","className":"alignfull c-brand c-contact pat-contact","styles":{"display":"grid","gridTemplateColumns":"minmax(0,1216fr) minmax(0,1184fr)","@media (max-width:991px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f2000100{display:grid;grid-template-columns:minmax(0,1216fr) minmax(0,1184fr)}@media (max-width:991px){.gb-element-f2000100{grid-template-columns:minmax(0,1fr)}}"} -->
<div class="gb-element-f2000100 alignfull c-brand c-contact pat-contact">

    <!-- wp:generateblocks/element {"uniqueId":"f2000200","tagName":"div","className":"pat-contact__intro","styles":{"display":"flex","flexDirection":"column","justifyContent":"center","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f2000200{display:flex;flex-direction:column;justify-content:center;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f2000200 pat-contact__intro">
        <!-- wp:launchpad/eyebrow-heading {"tagName":"h1","className":"is-style-display"} -->
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Talk to Our Team</span><span class="c-eyebrow-heading__text">Contact TLD Robotics</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph {"className":"pat-contact__lede"} -->
        <p class="pat-contact__lede">Whether you’re planning a first driverless route or expanding an existing fleet, we’re ready to help. Send us a few details about your airport or industrial operation and a member of our team will be in touch.</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f2000300","tagName":"div","className":"pat-contact__form-col pat-contact-form","styles":{"gridColumn":"2","gridRow":"1 / span 2","@media (max-width:991px)":{"gridColumn":"auto","gridRow":"auto"}},"css":".gb-element-f2000300{grid-column:2;grid-row:1 / span 2}@media (max-width:991px){.gb-element-f2000300{grid-column:auto;grid-row:auto}}"} -->
    <div class="gb-element-f2000300 pat-contact__form-col pat-contact-form">
        <?php echo launchpad_pattern_image_block( 'application-airport.webp', array( 'class' => 'pat-contact__photo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <!-- wp:generateblocks/element {"uniqueId":"f2000400","tagName":"div","className":"pat-contact__card","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1.25vw,30px)"},"css":".gb-element-f2000400{display:flex;flex-direction:column;row-gap:clamp(16px,1.25vw,30px)}"} -->
        <div class="gb-element-f2000400 pat-contact__card">
            <!-- wp:heading {"className":"pat-contact__card-title"} -->
            <h2 class="wp-block-heading pat-contact__card-title">Get In Touch With Us</h2>
            <!-- /wp:heading -->

            <!-- wp:gravityforms/form {"formId":"<?php echo (int) $form_id; ?>","title":false,"description":false} /-->
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

    <!-- wp:generateblocks/element {"uniqueId":"f2000500","tagName":"div","className":"pat-contact__info","styles":{"display":"flex","flexDirection":"column","rowGap":"clamp(16px,1vw,24px)"},"css":".gb-element-f2000500{display:flex;flex-direction:column;row-gap:clamp(16px,1vw,24px)}"} -->
    <div class="gb-element-f2000500 pat-contact__info">
        <!-- wp:heading {"className":"is-style-h3"} -->
        <h2 class="wp-block-heading is-style-h3">One Team for Your Driverless Operations</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>TLD Robotics supports airport and industrial customers at more than 35 sites in over 10 countries, with local teams in every region where our vehicles operate. Tell us what you need and we’ll route your message to the right people.</p>
        <!-- /wp:paragraph -->

        <!-- wp:generateblocks/element {"uniqueId":"f2000600","tagName":"div","className":"pat-contact__points","styles":{"display":"grid","gridTemplateColumns":"repeat(3,minmax(0,1fr))","columnGap":"clamp(20px,1.208vw,29px)","rowGap":"24px","@media (max-width:599px)":{"gridTemplateColumns":"minmax(0,1fr)"}},"css":".gb-element-f2000600{column-gap:clamp(20px,1.208vw,29px);display:grid;grid-template-columns:repeat(3,minmax(0,1fr));row-gap:24px}@media (max-width:599px){.gb-element-f2000600{grid-template-columns:minmax(0,1fr)}}"} -->
        <div class="gb-element-f2000600 pat-contact__points">
            <?php foreach ( $points as $i => $point ) : ?>
            <?php $gb = sprintf( 'f20007%02x', $i + 1 ); ?>
            <!-- wp:generateblocks/element {"uniqueId":"<?php echo esc_attr( $gb ); ?>","tagName":"div","className":"pat-contact__point","styles":{"display":"flex","flexDirection":"column","rowGap":"14px"},"css":".gb-element-<?php echo esc_attr( $gb ); ?>{display:flex;flex-direction:column;row-gap:14px}"} -->
            <div class="gb-element-<?php echo esc_attr( $gb ); ?> pat-contact__point">
                <!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
                <h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html( $point[0] ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph -->
                <p><?php echo esc_html( $point[1] ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
