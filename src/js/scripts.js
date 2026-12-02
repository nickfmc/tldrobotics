/**
 * LaunchPad theme — main script entry point.
 * Imports and initialises all modules on DOMContentLoaded.
 */

import AccessibilityWidget        from './modules/accessibility.js';
import { AccessibilityEnhancer }  from './modules/accessibility-enhancer.js';
import { initModalNav }           from './modules/modal-nav.js';
import { initMobileMenu }         from './modules/mobile-menu.js';
import { initSearchPopup }        from './modules/search-popup.js';
import { initDropdownMenu }       from './modules/dropdown-menu.js';
import { initTestimonials }       from './modules/testimonials.js';
import { initHeroVideo }          from './modules/hero-video.js';
import { initTeamCards }          from './modules/team-cards.js';
import { initImageCards }         from './modules/image-cards.js';
import { initBarReveal }          from './modules/bar-reveal.js';
import { initLogoCarousels }      from './modules/logo-carousel.js';
import { initAccordions }         from './modules/accordion.js';
import { initModelViewers }       from './modules/model-viewer.js';
import { initVideoPlay }          from './modules/video-play.js';
import { initApplicationPanels }  from './modules/application-panels.js';
import { initUnitToggle }         from './modules/unit-toggle.js';

document.addEventListener( 'DOMContentLoaded', () => {
	// US / Metric values — first, so held-back metric values show at once
	initUnitToggle();

	// Accessibility widget (floating panel)
	if ( document.getElementById( 'a11y-widget' ) ) {
		new AccessibilityWidget();
	}

	// Auto-label external / new-tab / PDF links
	const enhancer = new AccessibilityEnhancer();
	enhancer.enhanceLinks();
	enhancer.observe();

	// Navigation
	initModalNav();
	initMobileMenu();
	initSearchPopup();
	initDropdownMenu();

	// Homepage
	initTestimonials();
	initHeroVideo();
	initImageCards();
	initTeamCards();
	initBarReveal();
	initLogoCarousels();
	initApplicationPanels();

	// Accordion blocks
	initAccordions();
	initModelViewers();
	initVideoPlay();
} );
