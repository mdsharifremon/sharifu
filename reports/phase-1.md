# Phase 1 report: theme.json, fonts, header, footer

Status: done. Waiting for Sharif's review before Phase 2.

## What was built
- **Fonts**: Inter (400–600), Inter Tight (600–800) and Outfit (700), self-hosted as latin woff2 (about 105 KB total), loaded by theme.json with `font-display: swap`. No Google Fonts request.
- **theme.json** (schema 3, WordPress 7.1):
  - 18 colours: the plan's tokens, plus `sky` and `sky-light` (v5's highlight blues on dark) and the 4 case-card tones. The plan's `text` colour is named **`ink`** because a `text` slug clashes with WordPress's own `has-text-color` class and broke text colours.
  - 13 font sizes taken from v5, using `clamp()` where v5 does.
  - Spacing scale (section padding `clamp(5.5rem, 10vw, 9.5rem)`), shadows, border radius presets (including the pill).
  - Content width 76rem, side gutters 1.25rem, breakpoints in `settings.viewport`: mobile 48rem, tablet 60rem.
  - Headings, links, buttons (filled, Outline, and a new Light style).
- **Block styles**: Logo, Eyebrow and Wordmark for paragraphs; Light for buttons. Bold text inside H1/H2 becomes the blue highlight, as in v5.
- **Header** (`parts/header.html`): logo, core Navigation with dropdowns and descriptions, Contact us button, sticky with blur. Below 60rem: logo | Contact us | Menu, and the menu opens as a panel under the bar. "Close" sits exactly over "Menu", so it looks like one toggle button.
- **Footer** (`parts/footer.html`): brand text plus 4 link lists (core Navigation blocks, so they're editable), the large wordmark and the copyright line. Below 60rem: brand on its own row and the links in 2 columns, as in v5.
- **CSS**: 3 small files (`base`, `header`, `footer`, about 9 KB), inlined by WordPress, so there are no extra requests. They're loaded in the editor too.

## Decisions to check
- **Guides** is hidden from the header and footer until the first guide exists.
- **Menu links** point to homepage sections (`/#services`, `/#case-…`) until Phase 5, as the plan says. Contact us goes to `/#start`; Phase 3 turns it into the form panel.
- **Submenu arrow**: v5 draws its own chevron. Core Navigation uses its own small arrow button, which keeps the keyboard and screen reader support. It looks very close.
- **Mobile menu**: v5 uses the popover API; here it's core's overlay, restyled to look the same.

## Checks
- Header and footer compared side by side with v5 at 1366px: logo, menu items, button size and position, and footer columns match within a few pixels (measured in the browser). The only differences are the removed Guides link and core's arrow button.
- No horizontal scroll at 360, 390, 768, 1024, 1366 and 1920px.
- The dropdown opens on hover and keyboard focus, and the mobile menu opens and closes. Focus returns to the Menu button.
- In the Site Editor, the header (18 blocks) and footer (33 blocks) have **0 invalid blocks**, and the editor looks like the front end.
- No PHP errors in debug.log.

## Screenshots (`phase-1/`)
| Ours | v5 |
|---|---|
| 1366-ours-header.jpg | 1366-v5-header.jpg |
| 1366-ours-footer.jpg | 1366-v5-footer.jpg |
| 390-ours-menu-open.jpg | 390-v5-menu-open.jpg |

Also: 360-ours.jpg, 768-ours-footer.jpg, 1024-ours-dropdown.png, 1920-ours.jpg, editor-footer.jpg.
