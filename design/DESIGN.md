# Sergio Jardim — Portfolio & Journal
## Design rationale

This document records why the site looks and behaves the way it does: the decisions, the rules that follow from them, and the bugs that shaped those rules. It sits next to `index.html`, `journal-article.html`, `project-lumen-studio.html` and `app.css`, and should be read before changing any of them.

---

## 1. Concept

The brief was a portfolio and blog for a designer and developer, with a frontend inspired by Mondrian and built on Tailwind CSS grid and subgrid.

The direction is **De Stijl gallery**: the white walls of a modern-art museum crossed by heavy black bars, with the three primaries used sparingly and asymmetrically. The site is not a reproduction of any specific painting; it borrows the *system* — a single structure of lines in which every rectangle belongs — rather than any one composition.

That idea maps unusually well onto CSS grid. A Mondrian canvas is one set of lines shared by every cell; subgrid is the CSS feature that lets nested elements share their parent's lines instead of inventing their own. The visual style and the technical constraint are the same idea, which is why the layout is built on grid rather than decorated to look like it.

---

## 2. Palette

| Token | Hex | Role |
|---|---|---|
| `canvas` (white) | `#FFFFFF` | The ground of almost every cell |
| `ink` | `#0E0E0E` | The bars, and all primary text |
| `red` | `#D9261C` | Primary accent; hero field, section markers |
| `blue` | `#1D4AA0` | Secondary accent; links, notes |
| `yellow` | `#F4C20D` | Small highlights; availability, read-time cells |
| `panel` | `#EDEDED` | Quiet neutral cells |
| `muted` | `#4A4A4A` | Secondary text |
| `sky`, `moss` | `#DCE3EA`, `#2E3A33` | Photo-placeholder scenery only |

**Why pure white and not cream.** A warm off-white was considered and rejected: a tinted ground mutes the primaries. Gallery white keeps red, blue and yellow at full strength.

**Restraint.** Colour is used the way Mondrian used it — a few blocks, never the majority of the surface. Most cells are white. When two cells of the same colour ended up adjacent (e.g. the red "All projects" arrow sitting directly on the red Journal cell on mobile), one was changed, because touching same-colour blocks read as one shape and flatten the composition.

---

## 3. Typography

- **Archivo**, weights 400–900. Black (900) for display text; regular for body.
- **IBM Plex Mono**, 400–500, uppercase with open tracking, for small labels: dates, figure numbers, section indices, tags.

The display type is set very large (up to 196px for the hero) because heavy Swiss-style type sitting directly on white is the other half of the De Stijl look; the type itself acts as a composition element.

Leading and tracking are handled by two formulas — see §9.

---

## 4. The grid system

### 4.1 The one rule

> The page is **one grid** on a `bg-ink` body. Every black bar is `gap-2` (8px) showing through. There are no borders used as dividers.

Structure:

```html
<body class="bg-ink p-2">
  <div class="grid grid-cols-4 gap-2 lg:grid-cols-12"> … </div>
</body>
```

Every section is a direct child that spans the full width and re-uses the parent's columns:

```html
<section class="col-span-full grid grid-cols-subgrid gap-2"> … </section>
```

Because the bars are gaps, they are always exactly 8px, always aligned, and never need to be drawn or maintained.

### 4.2 Columns

- **Mobile:** 4 columns.
- **`lg` (1024px) and up:** 12 columns.

The 12-column composition originally started at `md` (768px). At that width a column is about 55px, too narrow for the nav, the facts strip and several labels, which caused horizontal scrolling. Between 768 and 1023px the page now keeps the 4-column composition, which scales fluidly and has room to breathe.

Every cell is sized in column spans (`col-span-3`, `lg:col-span-7`, …). There are no fixed pixel widths in the layout, so the composition scales with the viewport while keeping its proportions.

### 4.3 Where subgrid is used, and why

| Pattern | Subgrid axis | What it guarantees |
|---|---|---|
| Sections | columns | Every section shares the page's 12 columns |
| Project cards (image + caption) | rows (`row-span-2 grid-rows-subgrid`) | Captions in a row start on the same line, however long the image or title |
| Journal index rows | columns (`grid-cols-subgrid`) | Date, title, tag and read time stay in lanes |
| Project facts strip | rows | All labels share one line; all values share the next |
| Gallery figures | rows | Captions align across each gallery row |
| Hero composition | columns | The blue/intro cells inside the hero line up with the page grid |

The motivating bug is the classic portfolio one: three cards side by side, one title wraps, and the captions no longer share a baseline. Fixed heights clip translated text (Portuguese and German run 20–30% longer than English), line clamps hide words, and JavaScript equalisers flash on load. Subgrid removes the problem at the source.

### 4.4 Sizing model: no fixed heights

No layout element has a fixed or minimum height, and no row track is declared in px or rem. Every height comes from one of four grid-native sources:

| Kind of cell | Height comes from | How |
|---|---|---|
| Text (captions, labels, prose, nav, footer) | Its content | `auto` tracks, plus padding |
| Pictures (photos and their placeholders) | `aspect-ratio` | Like a real `<img>` with width and height |
| Colour blocks | Leftover space | `1fr` tracks, or `stretch` |
| Compositions (hero, page headers) | `aspect-ratio` on the lead cell | A proportion of the column width, not a height |

**One lead image per row.** In a row of cards, only the lead image carries an aspect ratio (Lynx `aspect-video`, Lex Rural `aspect-[16/10]`, gallery Fig. 01 `aspect-video`, Fig. 04 `aspect-[3/2]`, Fig. 06 `aspect-[20/9]`). The other images in that row have `lg:aspect-auto` and stretch to the same track. Because the cards are row subgrids, their captions then share the next track. On mobile, where cards stack, every image keeps its own ratio.

**Aspect ratio as a minimum proportion, not a cap.** An element with `aspect-ratio` keeps CSS's automatic minimum height, so if its content needs more room than the ratio gives (long titles at narrow widths), the block grows instead of overflowing. This is why the hero name cell (`lg:aspect-[3/2]`), the article title (`lg:aspect-[2/1]`) and the case-study title (`lg:aspect-[16/9]`) never clip.

**Every track always holds something with height.** A track whose height can reach zero doubles its bar (§4.5, rule 1). So a colour block sized by `1fr` must share its container with a cell that has content or an aspect ratio, and the split must be one that cannot collapse. Example: the hero's small blue column splits the intro's height `2fr 1fr` below `lg`. With an aspect-ratio block instead, the block took the whole height at 1023px and left the blue cell at 0px.

**Drawings inside placeholders may use fixed sizes.** The browser chrome, QR squares or camera body inside a placeholder are the picture's content, the same as pixels in a photo. They are not layout, and they disappear when the placeholder is replaced by an `<img>`.

### 4.5 Grid rules learned the hard way

These rules exist because each one fixed a real bug during the build.

1. **Every track must hold a visible cell.** An empty or 0px-tall track still draws its gaps, so the bar on that side doubles to 16px. Seen in the article aside (§6) and avoided in the "All projects" card, which is only `row-span-2` from `lg` up because its composition cell is hidden on mobile.
2. **Set `gap-2` on every subgrid explicitly.** A subgrid inherits the parent's gap only along the subgridded axis. Without `gap-2`, the mobile journal rows (a column subgrid whose cells stack vertically) lost the bars between date, title and tag.
3. **Row-subgrid cards get `grid-cols-1`.** Without it, a card's implicit column is `auto` and grows to fit its content; one long unbreakable line widened the whole page on mobile.
4. **Truncated text inside flex needs `min-w-0`.** Otherwise it refuses to shrink.
5. **Never leave a column empty to "indent" a cell.** `col-start-4` on its own exposes the black background as a void. Fill the gap with a real cell (e.g. the figure caption beside the full-width figure).
6. **Store full class names in data.** `'col-span-7'`, `'bg-blue'` — never `7` or `blue` interpolated into a class string — so Tailwind's scanner can find them.
7. **Never fix a height.** Fixed heights (and, later, minimum heights) on sections caused the 768px bug: wrapped content made the grid's rows grow past the box, the next section overlapped the overflow, and the bars disappeared. Heights now come only from content, `aspect-ratio` and `fr` tracks (§4.4).
8. **Check the narrowest column, not the design width.** At 1024px a column is about 76px. Cells that are one or two columns wide (Year, Lang, the availability label, the nav) get smaller type or padding until `xl` (1280px), and text that must not wrap uses `whitespace-nowrap` only where the cell is guaranteed to fit.
9. **Text column measure.** Article text is capped at 40rem (about 65 characters) so it stays readable when the 4-column layout is wide, e.g. at 768–1023px.

---

## 5. Pages

### 5.1 Home

Nav → hero → selected work → journal index → contact → footer.

- **Hero.** The name fills an 8-column cell; to its right, a red field and a nested subgrid (blue cell + intro text). On mobile the red field is hidden and a small red block beside the intro carries the colour.
- **Work.** All five cards live in **one** grid with explicit `lg` row tracks (`grid-rows-[440px_auto_360px_auto]`) rather than two separate rows. This lets the cards reflow on mobile (full width, then a two-up pair, then full width) without leaving empty cells, which separate row elements would have.
- **Journal index.** Each `<li>` is a column subgrid: date (2) · title (7) · tag (2) · read time (1). Read-time cells alternate yellow / blue / white so the column reads as a composition rather than a repeated pattern.

### 5.2 Journal article

Header (title in 9 columns, meta + table of contents in 3) → section rows → full-width figure → closing row (author, next article).

The section-row structure is explained in §6.

### 5.3 Project case study

Header → facts strip → brief and results → gallery → related work and related writing → pager → footer.

- **Facts strip.** Client, partners, role, stack, year, languages. Each fact is a `row-span-2` row subgrid, so every label and every value lines up even when one list is longer. The gap between label and value sits *inside* a white cell, so it reads as space rather than as a bar.
- **Gallery.** One parent grid with three row pairs; each figure spans an image track and a caption track. Caption content: figure number, title, a description of how the image is used on the site, and (where useful) location and camera details.
- **Related.** On desktop, two 6-column halves under one header row. On mobile, `order-*` utilities reorder the content to work header → cards → writing header → posts, so each heading sits above its own content.

### 5.4 Responsive strategy

The layout has been checked with a script for horizontal scroll, text overflow and grid rows spilling past their container at 390, 600, 768, 900, 1023, 1024, 1100, 1180, 1280, 1440 and 1920px.


The mobile layout is not a stacked version of the desktop one; it is a second composition on 4 columns. Cells change span (`col-span-2 lg:col-span-4`), some decorative cells are hidden, and a few colour blocks change colour on mobile to keep the balance. The 8px bar is identical at every size.

---

## 6. Long articles and the stacked-bar fix

### 6.1 The problem

The first article layout put the table of contents, the text and the side column in a single grid row. Grid rows stretch to their tallest cell, so a long article stretched the side cells with it: the contents column became a tall empty white strip and the "next article" cell became a huge slab. The composition collapsed into three vertical stripes.

### 6.2 The fix: one grid row per section

The article is split at every `##` heading. Each section is its own `col-span-full grid-cols-subgrid` row with three cells:

1. **Heading cell (3 cols).** Stretches to the row height; its *contents* are `lg:sticky lg:top-6`, so the section number and title follow the reader while the bar stays put. Together they act as a running table of contents, so the global contents list moved into the header.
2. **Text (6 cols).**
3. **Aside (3 cols).** Optional note → accent block → white filler.

Full-width figures (caption 3 + figure 9) sit between sections and break the long vertical column.

A long article becomes a stack of bounded rows, each only as tall as its own section — closer to how a Mondrian canvas reads than one endless strip.

### 6.3 The aside rule

```html
<!-- with a note -->
<aside class="col-span-4 grid gap-2 lg:col-span-3 lg:grid-rows-[auto_1fr]">
  <div class="hidden aspect-square bg-blue lg:block"></div>   <!-- accent: square of the column -->
  <div class="bg-white p-7">…note…</div>                       <!-- fills the rest -->
</aside>

<!-- without a note -->
<aside class="hidden gap-2 lg:col-span-3 lg:grid lg:grid-rows-[auto_1fr]">
  <div class="aspect-square bg-red"></div>
  <div class="flex items-end bg-white p-7"><a href="#top">↑ Contents</a></div>
</aside>
```

- The **accent block is `aspect-square`**: its size comes from the column width, so colour never stretches into a slab, and no height is declared.
- The cell below it **fills the rest of the row** (`1fr`) and absorbs any extra height in long sections, like Mondrian's large white planes.
- That cell **always has content**: the note, or a "↑ Contents" link when the section has no note. A filler cell with no content could reach 0px in a short section; its gap would then render on top of the row gap and double the bar to 16px. This happened in the first version of the layout.
- Earlier versions used a fixed 20rem accent and a `minmax(4rem,1fr)` filler. Both are replaced by the rule above.

### 6.4 Laravel sketch

```php
// Split stored Markdown into sections at top-level ## headings.
collect(preg_split('/^(?=## )/m', trim($markdown)))->filter()->values()
    ->map(fn ($chunk, $i) => [
        'number' => str_pad($i, 2, '0', STR_PAD_LEFT),
        'title'  => preg_match('/^## (.+)$/m', $chunk, $m) ? $m[1] : null,
        'html'   => Str::markdown(preg_replace('/^## .+\R/', '', $chunk, 1)),
    ]);
```

For production, walk the CommonMark AST (`league/commonmark`) instead of using a regex, so `##` lines inside code blocks are not treated as headings. Side notes can come from a custom block (e.g. `:::note`) extracted during the split. Accent colours rotate per section from a list of full class names: `['bg-red', 'bg-blue', 'bg-yellow']`.

---

## 7. Dark mode

### 7.1 Direction

Dark mode is "the gallery at night": the bars stay pure black and the cells become near-black (`#1A1A1A`), so the structure is still there but quiet, and the primaries carry the composition. Inverting the bars to light lines was considered and rejected; it reads as a blueprint or a negative, not as Mondrian.

### 7.2 Semantic tokens

The markup never names a literal colour for a cell or for text. It names a role, and the role changes value:

| Token | Role | Light | Dark |
|---|---|---|---|
| `line` | The bars (page background) | `#0E0E0E` | `#000000` |
| `canvas` | Cells | `#FFFFFF` | `#1A1A1A` |
| `panel` | Quiet cells | `#EDEDED` | `#262626` |
| `fg` | Text | `#0E0E0E` | `#EDEDED` |
| `muted` | Secondary text | `#4A4A4A` | `#A3A3A3` |
| `red-fg`, `blue-fg` | Accent text on cells | `#D9261C`, `#1D4AA0` | `#FF6B5E`, `#8FB1FF` |
| `red`, `blue`, `yellow` | Colour fills | brand | red unchanged; blue `#2557B8`, yellow `#E9B80C` |
| `ink` | Text on yellow; drawings | `#0E0E0E` | `#0E0E0E` (constant) |

**Why separate fill and text accents.** Brand red and blue are fine as fills in both modes, but as small text on a dark cell they fail contrast. Small accent text therefore uses `red-fg` and `blue-fg`, which lighten in dark mode. Large display glyphs, such as the red full stop after a headline, keep brand red: they only need 3:1, and brand red passes that on the dark cell.

**Text on yellow is always `ink`.** Yellow stays light in both modes, so its text never follows `fg`.

### 7.3 Pictures stay light

A photo or a screenshot does not invert in dark mode, so image placeholders and the logo mark carry a `keep-light` scope. It resets the semantic tokens to their light values inside that element. In dark mode, pictures are dimmed slightly (`brightness(0.88)`) so a white screenshot does not glare against the dark page.

### 7.4 Switching

- The page follows the operating system (`prefers-color-scheme`) until the visitor chooses.
- A toggle in the nav (and in the mobile menu) sets `data-theme` on `<html>` and stores the choice in `localStorage`. The button label names the mode it switches to.
- A one-line script in `<head>` applies a stored choice before the first paint, so there is no flash of the wrong theme.
- `color-scheme` is set to match, so scrollbars and native controls follow.

### 7.5 Verification

A script checks every visible text element against the cell behind it, in both modes, against WCAG AA (4.5:1, or 3:1 for large text). All 249 text elements pass in light and dark. The toggle was tested for switching, persistence across reloads, and starting from a dark system setting on mobile.

## 8. Content and accessibility

- Copy is plain and specific. Captions say how an image is used on the site, not just what it shows.
- Placeholder images are flat geometric compositions with `role="img"` and an `aria-label`; each `.photo` element is replaced by `<img class="size-full object-cover">`. Placeholders use `overflow-hidden` so they crop like real images.
- Whole cards are clickable through a stretched link (`after:absolute after:inset-0` on the title link), so there is one link per card for screen readers.
- Visible keyboard focus: a 3px yellow outline.
- Text contrast meets WCAG AA in both light and dark mode (§7.5).
- The mobile menu button reports its state with `aria-expanded`.
- The active nav item carries `aria-current="page"` and a red square.

---

## 9. Leading and tracking

### 9.1 Source

Two reference curves were supplied: tracking and line height as a function of font size, grouped into small, body, headings and display.

| Size | Line height | Tracking |
|---|---|---|
| 12px | 1.33 (16px) | +0.02em |
| 14px | 1.43 (20px) | 0 |
| 16px | 1.50 (24px) | 0 |
| 18px | 1.56 (28px) | 0 |
| 24px | 1.33 (32px) | −0.01em |
| 32px | 1.13 (36px) | −0.02em |
| 40px | 1.10 (44px) | −0.025em |
| 48px | 1.00 | −0.03em |
| 64px | 1.00 | −0.035em |
| beyond | 1.00 | continues tightening |

### 9.2 Why formulas, not a value per size

Most headings use `clamp()`, so their size changes with the viewport. A fixed line-height or tracking value is only correct at one width. Instead, both curves are expressed as CSS formulas that resolve against each element's *current* font size:

```css
--leading-fluid:  min(calc(2em - 0.5rem), max(1em, calc(1em + (3rem - 1em) / 3)));
--tracking-fluid: min(calc(0.06rem - 0.05em), max(0rem, calc((0.875rem - 1em) * 0.12)));
```

**Line height** is the smaller of two curves:
- body, `2em − 8px` → exactly 12/16, 14/20, 16/24, 18/28;
- heading, `1em + (48px − 1em) / 3` → 24/32, then 1.0 from 48px up.

It matches the reference everywhere except 32–40px, where it is within 1.3px (those two reference points do not lie on a smooth curve).

**Tracking** is the smaller of two curves:
- display, `0.96px − 0.05em` → −0.01 / −0.02 / −0.025 / −0.03 / −0.035em at 24 / 32 / 40 / 48 / 64px, continuing to −0.04em at 96px and −0.045em at 196px;
- small-text bump, `(14px − 1em) × 0.12` → +0.02em at 12px, 0 from 14px up.

It matches the reference exactly.

### 9.3 How it is applied

- The formulas are set on `*, ::before, ::after`, **not** inherited from `html`. An inherited computed length would carry the parent's size into every child.
- Every `text-*` token (`xs` to `6xl`, plus `h3`, `h2`, `article`, `title`, `hero`, `lead`) points its `--line-height` and `--letter-spacing` at the same formulas, so Tailwind utilities agree with the base rule.
- Arbitrary sizes such as `text-[clamp(…)]` set only `font-size`, so they also follow the curve automatically.

Rendered results: the hero is 196px at 1.00 / −0.045em on desktop and 76px at 1.00 / −0.037em on mobile; card titles are 32px at 1.17 / −0.020em and 22px at 1.39 / −0.006em.

### 9.4 Exception

Uppercase mono labels keep **0.12em** tracking. The reference curves describe mixed-case text; all-caps needs open spacing to stay readable. Their line height still follows the curve (13px → 18px).

### 9.5 Rule

**Choose a font size; do not set line height or tracking per element.** A `leading-*` class still works as a local override if a specific case ever needs one, but none are used today. Display text at 1.0 was checked against the tightest pair on the site (the "g" in "Sergio" over "Jardim"); there is clear space between them.

---

## 10. Files and integration

| File | Purpose |
|---|---|
| `index.html` | Home (desktop + mobile, mobile menu) |
| `journal-article.html` | Article template with section rows |
| `project-lumen-studio.html` | Case-study template |
| `app.css` | The theme for Laravel: `resources/css/app.css` |
| `DESIGN.md` | This document |

The HTML prototypes load Tailwind's in-browser compiler for convenience. In Laravel, remove that `<script>` and the inline `<style type="text/tailwindcss">` block, and build through Vite with `app.css`. Load Archivo and IBM Plex Mono in the layout head, or self-host them with `@fontsource/archivo` and `@fontsource/ibm-plex-mono`.

The nav, footer and theme are currently duplicated in each HTML file; in Blade they become one layout plus components.

---

## 11. Open items

- Replace placeholder content: client and partner names, results figures, the contact email, and `href="#"` links.
- Replace `.photo` placeholders with real images.
- Mobile version of the article and project pages in the Paper file (the HTML already covers mobile).
- Paper file cleanup: delete the hidden old article body layer and apply the `min-height: 64px` filler fix there, if the Paper file is kept as the design source.
