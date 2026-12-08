# LaunchPad: Ready for takeoff

Get ready to launch into Full Site Editing with style. Credit goes to Trevor Robertson(CreativeLogic) and to Eddie Machado who created the [Bones Theme](https://themble.com/bones/), which provided the inspiration and original structure of this theme years ago.

## THEME SETUP
* This theme uses the new theme.json setup, start here and setup your theme defualts.
* Hop over to variables.scss and match up your layout widths and colors etc.
* gdt-plugins in Functions.php is there to make some plugin installs faster, you can comment it out once you setup your theme, no reason to leave that in there for a live site unless you want to just leave in the REQUIRE ACF message when someone deactives it.


## LAYOUT MODEL (full width)
* Block theme only — all views render from `templates/*.html` + `parts/*.html`. There are no PHP page templates. For a page with no header or footer, pick the **Blank Canvas** template.
* Pages are built from full-width **sections**: ONE GenerateBlocks Element set to *Full width* with the `o-section` class (or the **Section** block style). Backgrounds run edge to edge; the section's direct children are held to the 1180px content column by a CSS grid. **No inner max-width wrappers.**
* Children opt into wider tracks with `alignwide`, `alignfull`, `bleed-right`, `bleed-left`, `grid-narrow`. Full reference: `src/scss/objects/GRID.md`. Pattern authoring: `patterns.md`.
* One gutter value: `theme.json → styles.spacing.padding` (exposed as `--grid-gutter`). Header and footer run edge to edge with that gutter.
* The live header is the PHP partial `template-part/header/site-header.php`, swapped into the header template-part slot by `inc/gdt-custom.php`.

## DETAILS & TIPS
* Custom ACF blocks are registerd in gdt-gutenberg.php and managed in template-part/block/blockname 
* Theme supports Toolset blocks and WP Stackable blocks.

## SECURITY
* **In the theme** (`inc/security.php`): the users REST route needs a signed-in editor, author archives and `/?author=N` return 404, oEmbed and feeds do not name authors, the core users sitemap is off, and XML-RPC is refused. No account is named anywhere public: author and comment-author names read as the site name, avatars carry no e-mail hash, the REST API drops author IDs, Yoast prints no author meta or schema, and the sign-in screen gives one message whether or not an account exists. Still set each account's "Display name publicly as" to something other than its e-mail address.
* **Theme code rules**: every PHP file starts with an `ABSPATH` (or `WP_CLI`) guard; output is escaped at the point of output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`); the theme reads no `$_GET` / `$_POST` data, registers no AJAX or REST routes, and prints no inline scripts (the site runs a strict CSP). Uploads: `.glb` only, checked against the glTF file signature; SVG uploads stay off.
* **Third parties**: fonts and scripts are self-hosted. `@google/model-viewer` is bundled and makes no third-party requests: its built-in Google / jsDelivr CDN fallbacks are removed at build time (`webpack.local-decoders.js`, which fails the build if they reappear after an update) and the Draco and KTX2 decoders ship in `build/decoders/`. Meshopt decoding is inside the bundle. The decoders are WebAssembly, so the CSP needs `'wasm-unsafe-eval'` in `script-src` (and `worker-src 'self' blob:` for Draco / KTX2 models).
* **Tracking** (`inc/tracking.php`, Settings → Tracking): one field for a Tag Manager container ID (`GTM-…`) or a Google Analytics measurement ID (`G-…`); empty prints nothing. With Complianz active the script is printed as `type="text/plain" data-category="statistics" data-cmplz-src="…"`, so it runs only after Statistics consent, and the no-JS iframe is left out. The start-up code is `build/tracking-head.js`, not Google's inline snippet. This is the one third-party script, and the CSP must allow it: `script-src https://www.googletagmanager.com`, `frame-src https://www.googletagmanager.com` (no-JS fallback), plus `connect-src` / `img-src` for whatever the container fires (for GA4: `https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com`). Custom HTML tags inside a container are inline scripts and stay blocked unless the CSP uses a nonce.
* **Deploy only what runs**: `build/`, `blocks/`, `fonts/`, `img/`, `inc/`, `parts/`, `patterns/`, `template-part/`, `templates/`, `functions.php`, `style.css`, `theme.json`, `screenshot.png`. Leave out `src/`, `node_modules/`, `tools/`, `migrations/`, `docs/`, `*.md`, `package*.json`, `webpack.config.js`, `bs-config.js` — or deny them at the web server. They hold no secrets, but they are readable by URL.
* **Server, not theme**: security headers (CSP, HSTS, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`), hiding `Server` / `X-Powered-By`, removing `/readme.html`, TLS, login rate limiting / 2FA, and `DISALLOW_FILE_EDIT` in `wp-config.php`.

## TO DO
* nothing...

## KNOWN ISSUES
* Gutenberg defualt blocks are pushing towards an "inner block inherit width" setting which is not what most 3rd party plugins are using so our block-dufualts.scss is complex to accomodate the best nesting of blocks I could manage.

## SOURCES & REFERENCE
* 


## Project Setup
* Theme has now been converted to use [Prepros.io](https://prepros.io/), for ease of setup. Config file is ready to use. Just edit the server -> External Server and update it to your dev URL. and you can get going.