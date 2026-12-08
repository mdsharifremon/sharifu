# Phase 2: homepage sections

Status: done, waiting for Sharif's review.
Branch: `phase-2` (built on `phase-1`).
Local site: http://localhost:8888/ (v5 for side by side: http://localhost:8888/v5.html)

## What was built

All 12 v5 sections, in v5 order, as a normal "Home" page set as the static front page. Every text, image, link and button is editable in the page editor.

| # | Section | Built with |
|---|---|---|
| 1 | Hero | Core columns, image (theme icon), heading, buttons + **Assessment card** custom block |
| 2 | Proof numbers | Core group grid + paragraph style "Counter" |
| 3 | Selected work (4 cases) | Core group/columns/image, one palette colour per case (case-1..4), anchors `case-*` for the menu |
| 4 | The 5 fundamentals | Core groups with block style "Path step" + small script for the dotted line. **ConvyLab layout** (see below) |
| 5 | Services and prices | Core groups, block styles "Card" and list "Checks" |
| 6 | How (4 steps) | Core groups. Static list for now |
| 7 | Comparison | Core table, block style "Compare" (Sharifu column highlighted, first column sticks when scrolling sideways on phones) |
| 8 | Visitor questions | Core list style "Lines" + **Quick audit** custom block |
| 9 | Agencies | Core group card, columns, list |
| 10 | Team | Core cover blocks, style "Portrait" (grey photo, colour on hover), quote |
| 11 | FAQ | Core accordion (keyboard and screen reader support built in) |
| 12 | Final call | Core group, deep radial background, heading, email. Form placeholder until Phase 3 |

### Why custom blocks (plugin `sharifu-blocks`)

Following the rule "core block first, custom block last":

- **Assessment card** (`sharifu/assessment-card` + `sharifu/assessment-item`): the two-audience switch, status icons and before/after score have no core equivalent. Generic: title, labels, numbers and items are all attributes, so it can be reused on other sites.
- **Quick audit** (`sharifu/quick-audit`): a 2-field form that passes the address and email to the main form. Core has no form block. It will hand over to the Gravity Forms form in Phase 3.

### Fundamentals: ConvyLab layout

As asked, this section now follows ConvyLab's "Our approach" instead of v5:

- Steps alternate left and right (number on the outside edge, text next to it), 9.375rem apart.
- 5rem white number circles with a light border; text max 28.75rem.
- The dotted line runs from the bottom of one number to the top of the next as a curve, so it never crosses the text (the v5 problem).
- At 900px and below, all numbers sit on the left (3.5rem) with a straight line down, like ConvyLab's mobile.
- Phase 3 adds the accent line that draws as you scroll (the empty `sh-path__draw` path is already in place).

Width: ConvyLab's container is 80.625rem; ours stays at 76rem so every section lines up. Easy to change if you want it wider.

## Code and files

- `themes/sharifu/templates/front-page.html`: header, page content, footer.
- `themes/sharifu/patterns/*.php`: one pattern per section plus `page-home.php` (all sections). Category "Sharifu sections" in the inserter. These are exported from the saved page, so the design also lives in code.
- `themes/sharifu/assets/css/sections.css`: section styles, loaded on the front page only.
- `themes/sharifu/assets/js/path-steps.js`: draws the dotted line (1 KB, deferred, front page only).
- `themes/sharifu/assets/icons/`: diagnose, chat, send, search, code, check (SVG).
- New block styles: group Path step / Card, paragraph Counter / Underlined link, list Checks / Lines, table Compare, cover Portrait.
- Media library: 4 case screenshots and 2 portraits, converted to WebP.

## Checks

- Editor: 341 blocks on the page, **0 invalid**. All 12 section patterns parse with 0 invalid blocks.
- No horizontal scroll at 360, 390, 768, 1024, 1366 and 1920px.
- Section heights at 1366px match v5 within about 20px, except fundamentals (taller on purpose, ConvyLab spacing), How (v5 pins it with scroll motion, Phase 3) and the final call (form comes in Phase 3).

## Fixes made along the way

- Stylesheets now get a file-time version, so changes show without a hard refresh.
- Removed the paper strip between the final section and the footer.
- Header on phones when logged in: WordPress lets the admin bar scroll away below 600px, so the header now sticks to the very top there. Visitors never see the admin bar, so this only affected your own view.
- Local Docker: turned on theme development mode so pattern edits show at once.

## Things to know

1. **Sharif's portrait:** I used the photo from v5 (438x750), not `Sharif-Uddin.webp`. That file is only 300x375 and 4:5, so it would look soft and crop badly in the tall frame. Send a larger photo any time and I will swap it.
2. **Forms wait for Phase 3:** the final section shows a placeholder. The quick audit form currently just jumps to `#start`; in Phase 3 it will copy the address and email into the main form and open it. The real form will be Gravity Forms once you add the plugin.
3. **Motion is Phase 3:** case cards stacking, the How section pinning, the fundamentals line drawing, counters. Phase 2 is the static layout only.
4. **Email:** hello@sharifu.com is on the page. It needs to exist before launch.

## Screenshots (`reports/phase-2/`)

1. `01-hero-1366.jpg`
2. `02-work-1366.jpg`
3. `03-fundamentals-1366.jpg`
4. `04-fundamentals-390.jpg`
5. `05-services-1366.jpg`
6. `06-comparison-1366.jpg`
7. `07-questions-1366.jpg`
8. `08-team-1366.jpg`
9. `09-faq-1366.jpg`
10. `10-start-1366.jpg`
11. `11-hero-360.jpg`
12. `12-case-360.jpg`
13. `13-hero-768.jpg`
