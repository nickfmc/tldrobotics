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
- Editors can apply the same thing from the sidebar: **Styles → Section** (`is-style-section`) on a GB Element or Group.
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

#### Core Group alternative

A core **Group** set to *Full width* with the **constrained** layout (WP's
default for Group) also needs no inner wrapper — WP contains its children
natively. Add `o-section` for the vertical rhythm. The grid is deliberately
skipped on constrained groups, so `bleed-*` only works on a GB Element or a
Group whose layout is *Flow* (`"layout":{"type":"default"}`).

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

### Filled button (primary)

```html
<!-- wp:button {"style":{"color":{"background":"#014f9a","text":"#ffffff"},"border":{"radius":"5px"},"spacing":{"padding":{"top":"14px","bottom":"14px","left":"20px","right":"20px"}},"typography":{"fontSize":"16px"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" style="background-color:#014f9a;border-radius:5px;color:#ffffff;font-size:16px;padding-bottom:14px;padding-left:20px;padding-right:20px;padding-top:14px">Button Label</a></div>
<!-- /wp:button -->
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

Colours and fonts are registered in `theme.json`; use the preset slug
(`var(--wp--preset--color--{slug})`) rather than a raw hex wherever a block
supports it. Type sizes are the 2400px-artboard values, which `fluid()` in
`src/scss/components/_home.scss` scales down with the viewport.

| Token | Value | Usage |
|---|---|---|
| TLD Blue (`primary`) | `#014f9a` | Primary buttons, section rules and borders, eyebrows on light |
| Robotics Teal (`secondary`) | `#00939d` | Links, focus rings, accent lines, logo band |
| TLD Black (`tld-black`) | `#131e29` | Dark section backgrounds, body text on light |
| Navy (`navy`) | `#003057` | Headings on light backgrounds |
| Teal 2 (`teal-2`) | `#9cdbd9` | Eyebrows and markers on dark backgrounds |
| Teal 3 (`teal-3`) | `#d3f2f1` | Card and item titles on dark backgrounds |
| Mist (`mist`) | `#dde5ed` | Light section wash |
| White (`white`) | `#ffffff` | Text on dark backgrounds, light buttons |
| H1 | Space Grotesk Medium, 80px, lh 1.04 | Homepage hero headline |
| Display (`is-style-display`) | Space Grotesk Medium, 66px, lh 1.06 | Page hero and large intro headings |
| H2 large (`is-style-h2-lg`) | Space Grotesk Medium, 54px, lh 1.22 | Major section headings |
| H2 | Space Grotesk Medium, 40px, lh 1.25 | Section headings |
| H3 | Space Grotesk Medium, 32px, lh 1.375 | Card and item headings |
| Subhead (`is-style-subhead`) | Google Sans Regular, 20px, lh 1.6 | Intro copy, quotes |
| Body | Google Sans Regular, 18px, lh 1.556 | Section body copy |
| Eyebrow (`is-eyebrow`) | Google Sans Bold, 16px, uppercase, ls 0.12em | Label above a heading |
| Button | Google Sans Medium, 16px, 30px radius pill | `c-btn--*` button classes |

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
