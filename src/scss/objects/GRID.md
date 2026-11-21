# Page Grid & Full-Width Sections

The site is **full width**: every page section is a single element whose
background runs edge to edge, while its copy, cards and images stay in a
centred column. There are **no inner max-width wrappers**. A CSS Grid with named
lines on the section itself does the containing, which also allows asymmetric
layouts such as text in the content column with an image bleeding to the
viewport edge.

---

## How a page is put together

```
templates/page.html
  <main>                           layout: default (flow) — no padding
    wp:post-content                layout: constrained → .has-global-padding
      <p>stray copy</p>            → 1180px content column (WP constrained layout)
      <section.alignfull.o-section> → viewport edge to edge (WP root-padding-aware alignment)
        children                   → content / wide / bleed tracks (this grid)
```

- **Root padding** (`theme.json → styles.spacing.padding`, `clamp(1rem, 5vw, 3rem)`) is the one gutter value. `--grid-gutter` reads it.
- `.alignfull` direct children of post-content get WP's own negative margins to reach the viewport. There is no `100vw` breakout, so no horizontal scrollbar.
- Top-level sections stack flush (`margin-block: 0`). If the page starts or ends with plain copy instead of a section, that copy gets `--section-space` so it doesn't touch the header or footer.

---

## Column tracks

```
|<──────────────────────── viewport ────────────────────────>|
| [full-start]                                   [full-end]  |
|   gutter  [wide-start]             [wide-end]   gutter     |
|           extra  [content-start content-end]  extra        |
|                  |← max 1180px →|                          |
```

| Named line | Value | Purpose |
|---|---|---|
| `full-start / full-end` | viewport edges | Edge-to-edge (full-bleed) |
| `wide-start / wide-end` | max 1400px centred | Wide-alignment zone |
| `content-start / content-end` | max 1180px centred | Default content column |

Widths come from `theme.json` (`settings.layout`) through WP's generated CSS variables, so they aren't duplicated.

---

## `.o-section`: the section primitive

Put it on **one** GenerateBlocks Element set to **Full width** (core Groups are not used for layout in this theme, see `patterns.md` §2):

```html
<!-- wp:generateblocks/element {"uniqueId":"…","tagName":"section","align":"full","className":"alignfull o-section pat-stats"} -->
<section class="alignfull o-section pat-stats gb-element-…">
    <h2>Heading — content column</h2>
    <p>Copy — content column</p>
    <div class="alignwide">Card row — wide column</div>
</section>
<!-- /wp:generateblocks/element -->
```

| Class | Effect |
|---|---|
| `.o-section` / `.is-style-section` | Named-line grid + `padding-block: var(--section-space)` |
| `.o-section--tight` | `padding-block: var(--section-space-tight)` |
| `.o-section--flush` | No vertical padding (e.g. a full-bleed image band) |
| `.o-page-grid` | Same grid, with no vertical rhythm |

`is-style-section` is the **Section** block style, available in the sidebar (Styles) for Group and GB Element, so editors don't need to type classes.

**Constrained Groups:** the grid is skipped on `.is-layout-constrained`. WP gives those children `margin-inline: auto !important`, which would shrink grid items to their content width. A Full-width Group with the constrained layout is contained natively by WP, so it still needs no inner wrapper. It just can't use `bleed-*`. For bleed layouts use a GB Element, or a Group with the *Flow* layout.

---

## Child placement classes

Apply these to **direct children** of a section (or of an `.o-subgrid`):

| Class | Column span | Use for |
|---|---|---|
| *(default)* | `content` | Normal body content |
| `.grid-content` | `content` | Explicitly pin to content track |
| `.grid-narrow` | `content`, max 760px, centred | Centred intro / reading-width copy |
| `.grid-wide` / `.alignwide` | `wide` | Card rows, wide media |
| `.grid-full` / `.alignfull` | `full` | Full-bleed image or band inside a section |
| `.bleed-right` | `content-start → full-end` | Content on left, bleeds to right edge |
| `.bleed-left` | `full-start → content-end` | Bleeds from left edge, content on right |

Below 768px, `bleed-right` and `bleed-left` collapse to the content track so stacked copy keeps both gutters.

---

## Subgrid (opt-in)

Add `.o-subgrid` to a child that spans more than the content track when **its** children must still line up with the page columns. Its children default to the content track.

```html
<div class="grid-full o-subgrid has-dark-grey-background-color">
    <h2>Aligned to the 1180px content column</h2>
    <div class="grid-wide">Aligned to the 1400px wide column</div>
</div>
```

Subgrid isn't applied automatically to `alignfull` or `bleed-*`. Doing that would push a full-width image's `<img>` into the content track.

---

## Example: text + image bleeding right

See `patterns/section-split-bleed.php`:

```html
<!-- wp:group {"align":"full","className":"o-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull o-section">
    <!-- wp:columns {"className":"bleed-right c-split-bleed"} -->
    <div class="wp-block-columns bleed-right c-split-bleed">
        <div class="wp-block-column">…heading, copy, button…</div>
        <div class="wp-block-column">…image…</div>
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
```

---

## Classic wrappers

For PHP partials or other non-section contexts, the classic wrappers remain. **Don't use them inside page content sections.**

| Class | Max width |
|---|---|
| `.o-wrapper` | 1180px |
| `.o-wrapper-wide` | 1400px |
| `.o-wrapper-narrow` | 760px |
