<?php
/**
 * Title: Page — Contact
 * Slug: launchpad/page-contact
 * Categories: featured
 * Description: Contact page: page heading and intro, a short "what to expect" block with three points, and the Contact form (Gravity Forms) on a card over a full-height photo.
 */

defined( 'ABSPATH' ) || exit;

// Heading, then one paragraph per entry (HTML allowed: line breaks, links).
$points = array(
	array(
		'Physical Address',
		array(
			'<strong>FRANCE</strong><br>21 Boulevard de la Marquette, Hall B<br>31000 Toulouse, France',
			'<strong>GERMANY</strong><br>Kastanienallee 84<br>10435 Berlin-Bezirk Pankow, Germany',
			'<strong>USA</strong><br>1350 East Touhy Avenue, Suite 200,<br>Des Plaines, Illinois 60018,<br>USA',
		),
	),
	array( 'Email Address', array( '<a href="mailto:info@tld-robotics.com">info@tld-robotics.com</a>' ) ),
	array( 'Phone Number', array( '<a href="tel:+33532108190">+33 (0)5 3210 8190</a>' ) ),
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
        <h1 class="wp-block-launchpad-eyebrow-heading c-eyebrow-heading is-style-display"><span class="is-eyebrow">Connect With Us</span><span class="c-eyebrow-heading__text">Contact TLD Robotics</span></h1>
        <!-- /wp:launchpad/eyebrow-heading -->

        <!-- wp:paragraph {"className":"pat-contact__lede"} -->
        <p class="pat-contact__lede">Get the TLD Robotics contact information you need, including physical address, email address, and phone number details. To reach out directly, complete and submit the short form. A member of our team will respond shortly.</p>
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
        <h2 class="wp-block-heading is-style-h3">TLD Robotics. Real autonomy at work.</h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>Every operation exists at the edge of what it believes is possible. TLD Robotics helps move that edge by building fully driverless towing and material-handling equipment for complete operational routes, indoors and outdoors. By bringing vehicle engineering, autonomy, fleet software, deployment, and support together, we turn the first route into a measurable, repeatable foundation for expansion. Today, our vehicles operate at more than 35 sites in 10+ countries and have completed over 50,000 autonomous missions. Backed by TLD’s industrial manufacturing capabilities, we deliver autonomy customers can operate and scale — not another technology project to manage.</p>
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
                <?php foreach ( $point[1] as $line ) : ?>
                <!-- wp:paragraph -->
                <p><?php echo wp_kses_post( $line ); ?></p>
                <!-- /wp:paragraph -->
                <?php endforeach; ?>
            </div>
            <!-- /wp:generateblocks/element -->
            <?php endforeach; ?>
        </div>
        <!-- /wp:generateblocks/element -->
    </div>
    <!-- /wp:generateblocks/element -->

</div>
<!-- /wp:generateblocks/element -->
