<?php
/**
 * Accessibility widget markup (moved from the legacy footer.php).
 *
 * NOT currently output anywhere — under the block templates footer.php never
 * rendered, so the widget was already absent from the live site. The JS in
 * src/js/scripts.js initialises it only if #a11y-widget exists. To enable it,
 * hook this into wp_footer, e.g. in inc/gdt-custom.php:
 *
 *   add_action( 'wp_footer', function () {
 *       get_template_part( 'template-part/a11y-widget' );
 *   } );
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- Accessibility Widget -->
<button class="a11y-widget" id="a11y-widget" aria-label="Accessibility options" aria-expanded="false" aria-controls="a11y-popup">
    <span class="a11y-widget__icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 8v4"></path>
            <path d="M12 16h.01"></path>
        </svg>
    </span>
</button>

<div class="a11y-popup" id="a11y-popup" aria-hidden="true" inert>
    <div class="a11y-popup__header">
        <h3>Accessibility Options</h3>
        <button id="a11y-close" aria-label="Close accessibility options">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    <div class="a11y-popup__options">
        <div class="a11y-popup__option">
            <label for="a11y-high-contrast">High Contrast</label>
            <label class="switch"><input type="checkbox" id="a11y-high-contrast"><span class="slider"></span></label>
        </div>
        <div class="a11y-popup__option">
            <label for="a11y-larger-text">Larger Text</label>
            <label class="switch"><input type="checkbox" id="a11y-larger-text"><span class="slider"></span></label>
        </div>
        <div class="a11y-popup__option">
            <label for="a11y-reduced-motion">Reduce Motion</label>
            <label class="switch"><input type="checkbox" id="a11y-reduced-motion"><span class="slider"></span></label>
        </div>
        <div class="a11y-popup__option">
            <label for="a11y-focus-visible">Enhanced Focus</label>
            <label class="switch"><input type="checkbox" id="a11y-focus-visible"><span class="slider"></span></label>
        </div>
    </div>
</div>
<!-- End Accessibility Widget -->
