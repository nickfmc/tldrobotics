# WordPress Block Pattern Authoring Guide

> How block patterns are authored in the TLD Robotics theme (`patterns/*.php`).
> The theme is a block theme and uses **GenerateBlocks Pro v2 (Blocks 2.0)** for every layout container.

---

## 1. How WordPress Discovers Patterns

Any `.php` file placed in `{theme}/patterns/` is **auto-registered** by WordPress 6.0+.  
No call to `register_block_pattern()` is needed — the file header is enough.

### Required file header

```php
<?php
/**
 * Title: Section — Hero
 * Slug: mytheme/section-hero
 * Categories: featured, text
 * Description: One-line description of what this pattern does.
 */
?>
<!-- block markup starts here -->
```

**Rules:**
- `Title` — shown in the block inserter. Use `Section — Name` convention.
- `Slug` — must be globally unique. Use `{theme-slug}/{pattern-name}` format. Hyphens only, no spaces.
- `Categories` — comma-separated. Built-ins: `featured`, `text`, `columns`, `header`, `footer`, `buttons`. You can also use a custom category registered in `functions.php`.
- No PHP code after `?>` — the pattern content is pure HTML block markup.

### Custom category registration (functions.php)

```php
function mytheme_register_pattern_category() {
    register_block_pattern_category(
        'mytheme',
        array( 'label' => __( 'My Theme', 'mytheme' ) )
    );
}
add_action( 'init', 'mytheme_register_pattern_category' );
```

### Troubleshooting: patterns not appearing

1. Hard-reload the WordPress admin (`Ctrl+Shift+R`) — the block editor caches patterns in the browser session.
2. Navigate to **Appearance → Editor → Patterns** (not the page editor) for a definitive test.
3. Run `php -l patterns/your-file.php` to check for PHP syntax errors.
4. Confirm the file header has a `Title:` and `Slug:` field — WordPress silently skips files missing either.

---

## 2. GenerateBlocks Pro v2 — Block Structure

GB Pro v2 uses a single block type for all containers: `generateblocks/element`.  
A heading/text element uses: `generateblocks/text`.

### The One-Shell Section Pattern (full-width, no inner wrapper)

This theme is a **full-width** site: every horizontal section is a **single**
element whose background runs edge to edge, with its content held to the
content column by the theme's section grid. There is **no inner max-width
container** — do not add one.

```
[section: alignfull + o-section]   ← background, vertical rhythm, AND content width
  [content]                        ← headings, paragraphs, grids — sit in the 1180px track
  [content.alignwide]              ← 1400px track
  [content.bleed-right]            ← content column's left edge → viewport's right edge
```

```html
<!-- wp:generateblocks/element {"uniqueId":"XXXXXXXX","tagName":"div","align":"full","className":"alignfull o-section pat-section-name"} -->
<div class="alignfull o-section pat-section-name">
  [content blocks — direct children]
</div>
<!-- /wp:generateblocks/element -->
```

- `"align":"full"` / `alignfull` — the section breaks out of post-content to the viewport edges (WP root-padding-aware alignment; no `100vw` tricks).
- `o-section` — turns the element into the named-line page grid (`src/scss/objects/_wrapper.scss`) and adds `padding-block: var(--section-space)`. Direct children land in the content track automatically.
- Editors can apply the same thing from the sidebar: **Styles → Section** (`is-style-section`) on a GB Element.
- Background colour/image goes on the section element. **Don't set horizontal padding** on it — the grid's gutter tracks handle that.
- Vertical padding: `o-section` supplies it. Use `o-section--tight` or `o-section--flush` instead of hard-coding `paddingTop/Bottom`, unless the design needs a one-off value.

#### Child placement classes

| Class on a direct child | Track |
|---|---|
| *(none)* | content (1180px) |
| `grid-narrow` | content, capped at 760px and centred |
| `alignwide` / `grid-wide` | wide (1400px) |
| `alignfull` / `grid-full` | full viewport width |
| `bleed-right` | content-start → right viewport edge (collapses to content below 768px) |
| `bleed-left` | left viewport edge → content-end (collapses to content below 768px) |

A child that spans more than the content track but whose own children must line
up with the page columns gets `o-subgrid` (opt-in).

#### Every layout block is a GenerateBlocks block

Do not use core **Group**, **Row**, **Stack**, **Columns**, **Cover** or **Spacer** for layout, in patterns, templates or template parts. Use the GenerateBlocks equivalent:

| Instead of | Use |
|---|---|
| Group / Row / Stack | `generateblocks/element` with flex styles |
| Columns + Column | `generateblocks/element` grid with child elements |
| Cover | `generateblocks/element` (`position:relative`) + a `generateblocks/media` background image — `launchpad_pattern_media_block()` |
| Spacer | `rowGap` / padding on the parent element |
| Query Loop + Post Template | `generateblocks/query` > `generateblocks/looper` > `generateblocks/loop-item` |
| `<main>` wrapper in a template | `generateblocks/element` with `"tagName":"main"` and `"htmlAttributes":{"id":"main-content"}` |

A constrained core Group is replaced by the page grid: `o-section` (with vertical rhythm) or `o-page-grid` (without) on the GB element.

Class prefixes on GB blocks: `gb-element-{id}`, `gb-media-{id}`, `gb-query-{id}`, `gb-looper-{id}`, and `gb-loop-item gb-loop-item-{id}` (Loop Item always carries the bare `gb-loop-item` class).

Loop notes:

- A Loop Item must be written inline inside its Looper. A `wp:pattern` reference inside a Looper loses the post context, so `patterns/news-card.php` is inlined in `news-archive.php` and `single-news.html`.
- Archive, search and blog loops use `"inheritQuery":true` so the main query (and the paging rules in `inc/cpt-news.php`) still apply.
- GenerateBlocks Page Numbers prints numbers only; add the class `has-prev-next` for Previous / Next links (`launchpad_gb_page_numbers_prev_next()` in `inc/gdt-gutenberg.php`, main-query loops only).
- Custom query rules hang off flags in the Query block's `query` attribute (`newsFeatured`, `newsRelated`) and are applied in `gdt_news_gb_query_args()`.

## 3. The `styles` and `css` Attributes

GB Pro v2 stores layout CSS in two parallel attributes:

| Attribute | Purpose |
|-----------|---------|
| `styles` | JSON object GB uses internally (camelCase property names) |
| `css` | Rendered CSS string (kebab-case, alphabetically ordered properties) |

**They must stay in sync.** If you add a property to `styles`, add it to `css` too.

### CSS string rules

- Properties are **alphabetically ordered**.
- No spaces inside values: `repeat(2,minmax(0,1fr))` not `repeat(2, minmax(0, 1fr))`.
- Media queries appended at the end: `@media (max-width:767px){.gb-element-ID{...}}`.
- The CSS class selector is always `.gb-element-{uniqueId}`.

### Example — outer wrapper with background and padding

```json
"styles": {
  "backgroundColor": "#131e29",
  "paddingTop": "120px",
  "paddingBottom": "60px"
}
"css": ".gb-element-XXXXXXXX{background-color:#131e29;padding-bottom:60px;padding-top:120px}"
```

HTML output: `<div class="alignfull pat-section-name gb-element-XXXXXXXX">`

### Example — CSS grid (2 columns, responsive)

```json
"styles": {
  "display": "grid",
  "gridTemplateColumns": "1fr 344px",
  "columnGap": "54px",
  "rowGap": "2em",
  "alignItems": "end",
  "@media (max-width:767px)": {
    "gridTemplateColumns": "1fr"
  }
}
"css": ".gb-element-XXXXXXXX{align-items:end;column-gap:54px;display:grid;grid-template-columns:1fr 344px;row-gap:2em}@media (max-width:767px){.gb-element-XXXXXXXX{grid-template-columns:1fr}}"
```

### When the CSS class appears on the HTML element

| Has `css` attribute? | Has `className`? | HTML output |
|---|---|---|
| No | No | `<div>` |
| No | Yes (`alignfull`) | `<div class="alignfull">` |
| Yes | No | `<div class="gb-element-ID">` |
| Yes | Yes (`alignfull pat-hero`) | `<div class="gb-element-ID alignfull pat-hero">` |

GenerateBlocks writes its own `gb-element-ID` class first, then the custom classes. Block validation ignores class order, but matching it means a re-save in the editor produces no diff.

---

## 4. The `uniqueId` Field

- Every `generateblocks/element` and `generateblocks/text` block requires a **unique 8-character hexadecimal ID**.
- Valid characters: `0–9`, `a–f`.
- IDs must be unique **across all pattern files** to prevent CSS class collisions.

### Recommended ID scheme

Use a per-pattern prefix to guarantee uniqueness at a glance:

```
a0100001  ← pattern 01 (hero), block 001
a0100002  ← pattern 01 (hero), block 002
a0200001  ← pattern 02 (quote), block 001
```

Or generate random 8-char hex (e.g. `f3a8c120`) — just keep a project-level log to avoid duplicates.

### IDs to avoid

Never reuse the IDs from the user's own editor content. If the user pastes their GB markup as a template, use different IDs in the pattern files.

---

## 5. Common Layout Patterns

### Single column (no grid)

```html
<!-- wp:generateblocks/element {section: alignfull o-section} -->
<div class="alignfull o-section pat-section gb-element-outer">
  <!-- wp:heading ... -->
  <!-- wp:paragraph ... -->
  <!-- wp:buttons ... -->
</div>
<!-- /wp:generateblocks/element -->
```

### Text + image bleeding to the edge

Put the two-column grid/columns block on a `bleed-right` child of the section — see `patterns/section-split-bleed.php`.

### Two columns — image left, text right

```
gridTemplateColumns: "1fr 344px"
```

### Two columns — text left, image right

```
gridTemplateColumns: "344px 1fr"
```

### Three columns (equal)

```
gridTemplateColumns: "repeat(3, minmax(0, 1fr))"
```

### Flex column with gap (for stacked content with controlled spacing)

```json
"styles": {"display":"flex","flexDirection":"column","gap":"40px"}
"css": ".gb-element-ID{display:flex;flex-direction:column;gap:40px}"
```

### CTA card (dark background, rounded, flex row)

```json
"styles": {
  "backgroundColor": "#131e29",
  "borderRadius": "8px",
  "display": "flex",
  "justifyContent": "space-between",
  "alignItems": "flex-end",
  "paddingTop": "48px",
  "paddingBottom": "48px",
  "paddingLeft": "56px",
  "paddingRight": "56px"
}
```

---

## 6. QA Classes — the `pat-` Prefix

Every `generateblocks/element` block must carry a `pat-` prefixed `className`. This makes elements selectable in DevTools, browser automation, and QA scripts without relying on generated `gb-element-{id}` hashes.

### Naming convention (BEM-style)

```
pat-{section}               ← the section element (alignfull o-section)
pat-{section}__grid         ← CSS grid wrapper
pat-{section}__col-image    ← image column
pat-{section}__col-text     ← text column
pat-{section}__card         ← repeating card item
pat-{section}__stat         ← stat item
pat-{section}__stat-line    ← decorative accent line
```

### How to add to the block attribute

```json
{"uniqueId":"a0100001","tagName":"div","align":"full","className":"alignfull o-section pat-hero","styles":{...},"css":"..."}
```

HTML: `<div class="alignfull o-section pat-hero gb-element-a0100001">`

For elements with **no styles** (plain structural divs):

```json
{"uniqueId":"a0300004","tagName":"div","className":"pat-home-company__col-image"}
```

HTML: `<div class="pat-home-company__col-image">`

**The `pat-` prefix guarantees no collision** with WP core classes (`wp-block-*`), GB classes (`gb-element-*`), or theme utility classes.

---

## 7. Core WordPress Blocks Inside GB Elements

Content inside `generateblocks/element` containers uses standard core WP blocks. No special treatment required.

### Heading with custom colour and size

```html
<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"60px","lineHeight":"1.3"},"color":{"text":"#ffffff"}}} -->
<h2 class="wp-block-heading has-text-color" style="color:#ffffff;font-size:60px;line-height:1.3">Section Title</h2>
<!-- /wp:heading -->
```

### Paragraph with colour

```html
<!-- wp:paragraph {"style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"16px","lineHeight":"1.5"}}} -->
<p class="has-text-color" style="color:#ffffff;font-size:16px;line-height:1.5">Body text here.</p>
<!-- /wp:paragraph -->
```

### Buttons are GenerateBlocks buttons

The core Button and Buttons blocks are removed from the editor (`src/editor.js`). A button is the GenerateBlocks **Button** — the Text block as an `<a>` — with `c-btn` plus one variant class from `_buttons.scss`. A row of buttons is a GB container with the class `c-buttons`.

Variants follow the Figma style guide ("03 · Buttons & links"). Use one primary action per decision area and pair it with an outline or text link.

| Variant | Pattern class | Editor style (Styles panel) | Look | Use on |
|---|---|---|---|---|
| Primary | `c-btn--blue` | Button: Primary (Blue) | TLD Blue fill, White label, 36px | light surfaces |
| Reversed | `c-btn--white` | Button: Reversed (White) | White fill, Navy label, 36px | dark surfaces |
| Outline | `c-btn--outline-light` | Button: Outline (White) | 2px White stroke, 36px | dark surfaces |
| Soft accent | `c-btn--teal-2` | Button: Soft Accent (Teal 2) | Teal 2 fill, TLD Black label, 36px | accents |
| Text link | `c-link-cta` | Text Link | Google Sans Bold 16/20 with arrow | cards, secondary actions |

`c-btn--teal` and `c-btn--outline` (blue stroke) are not in the style guide; they remain for existing sections only. The editor styles add `is-style-btn-{variant}` / `is-style-link-cta`, which render the same as the pattern classes.

```html
<!-- wp:generateblocks/element {"uniqueId":"XXXXXXX1","tagName":"div","className":"c-buttons pat-buttons","styles":{"alignItems":"center","columnGap":"var(--wp--style--block-gap,0.5em)","display":"flex","flexWrap":"wrap","rowGap":"var(--wp--style--block-gap,0.5em)"},"css":".gb-element-XXXXXXX1{align-items:center;column-gap:var(--wp--style--block-gap,0.5em);display:flex;flex-wrap:wrap;row-gap:var(--wp--style--block-gap,0.5em)}"} -->
<div class="gb-element-XXXXXXX1 c-buttons pat-buttons">
    <!-- wp:generateblocks/text {"uniqueId":"XXXXXXX2","tagName":"a","htmlAttributes":{"href":"#"},"className":"c-btn c-btn--blue"} -->
    <a class="gb-text c-btn c-btn--blue" href="#">Button Label</a>
    <!-- /wp:generateblocks/text -->
</div>
<!-- /wp:generateblocks/element -->
```

### Inline text link (underline style)

Used for subtle "Learn More →" style links in body copy — add `is-style-text-link` class and let the theme CSS handle the decorative underline.

```html
<!-- wp:paragraph {"className":"is-style-text-link","style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"16px","fontWeight":"500"}}} -->
<p class="has-text-color is-style-text-link" style="color:#ffffff;font-size:16px;font-weight:500"><a href="#" style="color:inherit">Link Label</a></p>
<!-- /wp:paragraph -->
```

### Content images come from the Media Library

Photos and other content images must be Media Library attachments, so they get a responsive `srcset`, editable alt text and can be swapped by editors. A pattern cannot hard-code an attachment ID, so use the helpers in `inc/gdt-gutenberg.php`: they look up an attachment with the same file name as the stand-in in `img/home/` and fall back to the theme copy when it has not been uploaded.

```php
<?php echo launchpad_pattern_image_block( 'company-1.webp', array( 'class' => 'pat-home-company__photo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
```

For a Cover or a custom block, call `launchpad_pattern_image( 'hero-standin.webp' )` and write its `id` and `url` into the block attributes and the `wp-image-{id}` class (see `patterns/home-hero.php`). Icons, logos and decorative graphics stay theme files (`get_theme_file_uri()`).

### Image with rounded corners

```html
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"8px"}}} -->
<figure class="wp-block-image size-large" style="border-radius:8px"><img src="" alt="Describe the image"/></figure>
<!-- /wp:image -->
```

### `generateblocks/text` (heading inside a GB element)

Used when GB needs to own the element (e.g. for GB-level styling on the text node itself):

```html
<!-- wp:generateblocks/text {"uniqueId":"XXXXXXXX","tagName":"h2"} -->
<h2 class="gb-text">Heading Text</h2>
<!-- /wp:generateblocks/text -->
```

### Heading tags are semantic; size comes from a style

Pick the tag from the page outline, never from the size in the design: one `h1` per page, and no skipped levels (`h2` → `h3` → `h4`). When the design draws a heading at another level's size, keep the tag and add the matching block style:

| Block style | Class | Figma text style |
|---|---|---|
| H1 Style | `is-style-h1-style` | Heading1_M_66 (66/70) |
| H2 Style | `is-style-h2-style` | Heading2_M_54 (54/66) |
| H3 Style | `is-style-h3-style` | Heading3_B_40 (40/50) |
| H4 Style | `is-style-h4-style` | Heading4_M_28 (28/40) |
| H5 Style | `is-style-h5-style` | Heading5_M_22 (22/34) |
| H6 Style | `is-style-h6-style` | Subhead_20_B (20/32, Google Sans) |

The styles are available on the GenerateBlocks Headline (`generateblocks/text`) and the Eyebrow Heading block (`launchpad/eyebrow-heading`), where the eyebrow line keeps its own typography. Example, an `h3` drawn at the H4 size:

```html
<!-- wp:generateblocks/text {"uniqueId":"XXXXXXXX","tagName":"h3","className":"is-style-h4-style"} -->
<h3 class="gb-text is-style-h4-style">Heading Text</h3>
<!-- /wp:generateblocks/text -->
```

The scale lives in `src/scss/tools/_heading-scale.scss`; the styles are registered in `src/editor.js`.

---

## 8. Getting Layout from Figma

Use the **Figma Dev Mode MCP** to pull exact values before writing patterns.

### Workflow

1. Select the frame or section in Figma.
2. Call `get_screenshot` for a visual reference.
3. Call `get_metadata` on the frame to get the layer tree and node IDs.
4. Call `get_design_context` on each key section node ID.
5. Read the generated React/Tailwind output and **convert** to WP block markup:
   - Tailwind `bg-[#131e29]` → `backgroundColor: "#131e29"` in GB `styles`
   - Tailwind `gap-[54px]` → `columnGap: "54px"`
   - Tailwind `rounded-[8px]` → `border-radius:8px` on core image/group
   - Tailwind `text-[60px]` → `fontSize: "60px"` in WP heading style
   - Tailwind `font-['Space_Grotesk']` → set font via theme.json or inline (font-family not needed if theme handles it via `--wp--preset--font-family--*`)

### Key things to extract from Figma

| Figma value | Where it goes in the pattern |
|---|---|
| Frame padding (`py-[120px]`) | `o-section` rhythm, or `paddingTop/Bottom` on the section for one-offs. Ignore horizontal frame padding — the grid gutters/tracks replace it |
| Gap between stacked items (`gap-[88px]`) | `gap` on a flex/grid child of the section (sections themselves stack flush) |
| Column gap (`gap-[54px]`) | `columnGap` on grid element |
| Fixed column width (`w-[344px]`) | `gridTemplateColumns: "344px 1fr"` |
| Background colour (`bg-[#131e29]`) | `backgroundColor` on outer wrapper |
| Border radius (`rounded-[8px]`) | `borderRadius` on card/image element |
| Text colour (`text-[#ffffff]`) | `color.text` in WP block style |
| Font size (`text-[60px]`) | `typography.fontSize` in WP block style |
| Line height (`leading-[1.3]`) | `typography.lineHeight` in WP block style |

---

## 9. Design Token Reference (TLD Robotics)

Source: the Figma **Website Style Guide** (six pages, 19 Nov 2026). Colours,
gradients, fonts and font sizes are registered in `theme.json`; use the preset
(`var(--wp--preset--color--{slug})`, `var(--wp--preset--gradient--{slug})`)
rather than a raw value wherever a block supports it. The WordPress default
palette, gradients and custom pickers are switched off.

### Colour

| Token (slug) | Value | Usage |
|---|---|---|
| TLD Blue (`primary`) | `#014f9a` | Primary buttons, section rules and borders, eyebrows on light |
| Robotics Teal (`secondary`) | `#00939d` | Links, accent lines, carousel controls |
| Navy (`navy`) | `#003057` | Headings on light, reversed-button label, button hover |
| TLD Black (`tld-black`) | `#131e29` | Dark section backgrounds, body text on light |
| White (`white`) | `#ffffff` | Text on dark, reversed buttons, fields |
| Mist (`mist`) | `#dde5ed` | Light section wash |
| Gray (`gray`) | `#d9d9d9` | Neutral fills and disabled borders |
| Teal 2 (`teal-2`) | `#9cdbd9` | Eyebrows and markers on dark, soft-accent button |
| Teal 3 (`teal-3`) | `#d3f2f1` | Card titles on dark, reversed-button hover |
| Teal 4 (`teal-4`) | `#f1fafa` | Lightest teal wash |

Contrast pairs measured in the guide: TLD Black on White 16.9:1, White on TLD
Blue 8.1:1, TLD Black on Teal 2 10.9:1. Do not put small white labels on a
Robotics Teal fill.

Gradients (`theme.json`): `blue-teal-horizontal`, `navy-blue-sm-teal`, `dark`,
`teal-mist`, `mist-white`, `white-teal-2`.

### Type

Space Grotesk for headings, Google Sans for everything else. Sizes are the
2400px-artboard values and scale down with the viewport; the scale lives in
`src/scss/tools/_heading-scale.scss` and `settings.typography.fontSizes`.

| Figma style | Tag / class | Font size preset | Spec |
|---|---|---|---|
| Heading1_M_66 | `h1`, `is-style-h1-style` | `heading-1` | Space Grotesk Medium 66/70 |
| Heading2_M_54 | `h2`, `is-style-h2-style` | `heading-2` | Space Grotesk Medium 54/66, -1% |
| Heading3_B_40 | `h3`, `is-style-h3-style` | `heading-3` | Space Grotesk Medium 40/50, -1% |
| Heading4_M_28 | `h4`, `is-style-h4-style` | `heading-4` | Space Grotesk Medium 28/40, -1% |
| Heading5_M_22 | `h5`, `is-style-h5-style` | `heading-5` | Space Grotesk Regular 22/34 |
| Subhead_20_B | `h6`, `is-style-h6-style` | `subhead` | Google Sans Bold 20/32 |
| Subhead_20_M | `is-style-subhead` | `subhead` | Google Sans Regular 20/32 |
| Body_18_R | body copy on brand pages | `body-lg` | Google Sans Regular 18/28 |
| Body_R_16 | default body | `body` | Google Sans Regular 16/26 |
| Eyebrow_16_B | `is-eyebrow`, `is-style-eyebrow` | — | Google Sans Bold 16/28, +12%, uppercase |
| Button_M_16 | `c-btn` | — | Google Sans Medium 16/20 |
| SecondaryCTA_B_16 | `c-link-cta` | — | Google Sans Bold 16/20 |
| Label_AllCaps_M_14 | — | `label` | Google Sans Medium 14/15, +10%, uppercase |

Observed exceptions, not part of the scale: Home hero 80/83, metrics 70/60,
hero eyebrow 24/38, some Bold 22px feature labels. Tags are chosen for the
outline, sizes with the style classes (section 7).

### Layout

- **Canvas:** the 2400px artboard and its 140px margins describe the Figma
  setup. The theme keeps its own full-width wrapper and responsive behaviour
  (`objects/_wrapper.scss`, `.c-home` / `.c-brand`); take gaps and spacing from
  the guide, not container widths.
- **Measured spacing:** 12px form label to input · 16px between carousel
  controls · 20px between form fields · 24px pill button side padding · 32px
  form column gutter · 100px between footer navigation columns.
- **Shape:** panels, cards and image crops are square-edged. The 30px pill is
  for buttons only; carousel controls use an 8px radius; inputs are square with
  a soft shadow (`0 1px 4px` at 8%). 2px accent outlines and teal or blue
  gradient fills are used on cards.
- **Imagery:** real equipment and operational photography, one line-icon
  style, and clear text contrast over photos and gradients.
- **Interaction:** 150–200ms transitions for colour, border and opacity; no
  size change between states; 44px minimum tap target; visible focus on every
  control; reduced motion respected (`_buttons.scss`, `_accessibility.scss`).
- **Responsive:** the guide defines desktop only. Stacking and collapse are set
  per section in the GenerateBlocks styles at the theme breakpoints (500, 768,
  992, 1320px).

---

## 10. Full Minimal Pattern Template

Copy this as the starting point for any new section pattern:

```php
<?php
/**
 * Title: Section — Name Here
 * Slug: mytheme/section-name-here
 * Categories: featured, text
 * Description: Brief description of this section.
 */
?>
<!-- wp:generateblocks/element {"uniqueId":"XXXXXXXX","tagName":"div","align":"full","className":"alignfull o-section pat-name-here"} -->
<div class="alignfull o-section pat-name-here">

  <!-- content goes here — direct children, no inner container -->

</div>
<!-- /wp:generateblocks/element -->
```

**Checklist before saving:**
- [ ] File header has `Title:`, `Slug:`, `Categories:`, `Description:`
- [ ] Slug follows `{theme-slug}/{pattern-name}` and is unique across all patterns
- [ ] Every `generateblocks/element` has a unique 8-char hex `uniqueId`
- [ ] Every `generateblocks/element` has a `className` with a `pat-` prefixed class
- [ ] `styles` and `css` attributes are in sync
- [ ] CSS properties in `css` string are alphabetically ordered
- [ ] `gb-element-{uniqueId}` class appears in the HTML element (only when `css` attribute is present)
- [ ] The section is ONE element: `align:"full"` + `alignfull o-section` — no inner max-width container
- [ ] No horizontal padding on the section (the grid gutters handle it)
- [ ] All images have meaningful `alt` text placeholders
- [ ] Button links have `href="#"` as placeholder
- [ ] Run `php -l patterns/your-file.php` — no syntax errors

---

## 11. Measurements: US / Metric Values

Measurements follow the header's US | Metric toggle (full reference: `blocks.md` §12). In a pattern, write the pair as a `{{US|Metric}}` token in the copy and print the string with `launchpad_unit_text()` instead of `esc_html()`:

```php
$lead = array( '{{30,865 lbs|14 t}}', 'Autonomous towing capacity' );
// …
<p class="pat-tech-spec__title"><?php echo launchpad_unit_text( $lead[0] ); ?></p>
```

It escapes the text and turns each token into `<span class="unit-value" data-us="…" data-metric="…">…</span>`. See `patterns/dolly-faq.php`.

The EZTow and EZDolly specifications are a table, not cards: `launchpad_pattern_spec_table( $groups, $prefix )` (`inc/gdt-gutenberg.php`) prints a heading and a core Table block per group, three columns (specification, value, details), and expands the same `{{US|Metric}}` tokens. Styles: `.pat-spec-table` in `_product.scss`. On a page, the client edits cells and adds rows with the Table block's own controls.

Remember that pages already built from a pattern keep their own copy in the database: changing a value in a pattern does not change those pages. Edit the page (toolbar **US / Metric value**) or extend `migrations/migrate-unit-values.php`.
