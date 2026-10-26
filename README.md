# LaunchPad: Ready for takeoff

Get ready to launch into Full Site Editing with style. Credit goes to Trevor Robertson(CreativeLogic) and to Eddie Machado who created the [Bones Theme](https://themble.com/bones/), which provided the inspiration and original structure of this theme years ago.

## THEME SETUP
* This theme uses the new theme.json setup, start here and setup your theme defualts.
* Hop over to variables.scss and match up your layout widths and colors etc.
* gdt-plugins in Functions.php is there to make some plugin installs faster, you can comment it out once you setup your theme, no reason to leave that in there for a live site unless you want to just leave in the REQUIRE ACF message when someone deactives it.


## LAYOUT MODEL (full width)
* Block theme only — all views render from `templates/*.html` + `parts/*.html`. There are no PHP page templates. For a page with no header or footer, pick the **Blank Canvas** template.
* Pages are built from full-width **sections**: ONE element (GenerateBlocks Element or Group) set to *Full width* with the `o-section` class (or the **Section** block style). Backgrounds run edge to edge; the section's direct children are held to the 1180px content column by a CSS grid. **No inner max-width wrappers.**
* Children opt into wider tracks with `alignwide`, `alignfull`, `bleed-right`, `bleed-left`, `grid-narrow`. Full reference: `src/scss/objects/GRID.md`. Pattern authoring: `patterns.md`.
* One gutter value: `theme.json → styles.spacing.padding` (exposed as `--grid-gutter`). Header and footer run edge to edge with that gutter.
* The live header is the PHP partial `template-part/header/site-header.php`, swapped into the header template-part slot by `inc/gdt-custom.php`.

## DETAILS & TIPS
* Custom ACF blocks are registerd in gdt-gutenberg.php and managed in template-part/block/blockname 
* Theme supports Toolset blocks and WP Stackable blocks.

## TO DO
* nothing...

## KNOWN ISSUES
* Gutenberg defualt blocks are pushing towards an "inner block inherit width" setting which is not what most 3rd party plugins are using so our block-dufualts.scss is complex to accomodate the best nesting of blocks I could manage.

## SOURCES & REFERENCE
* 


## Project Setup
* Theme has now been converted to use [Prepros.io](https://prepros.io/), for ease of setup. Config file is ready to use. Just edit the server -> External Server and update it to your dev URL. and you can get going.