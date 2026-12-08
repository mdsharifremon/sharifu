# Sharifu website: build plan for Claude Code

Design source of truth: `design/sharifu-home-v5.html`. Where this plan and that file differ on looks, the file wins. Do not redesign.

## 1. Rules (copy into CLAUDE.md in Phase 0)

- Work on the local WordPress Studio site only. Never touch the live site or ask for its password.
- Run one phase at a time. At the end, write `reports/phase-N.md` with screenshots, then **stop and wait**.
- Order of choice: core block + theme.json → block style or pattern → small CSS → custom block. Say why whenever you go down a step.
- No page builder, no third-party block library, no ACF, no jQuery, no build step for the theme.
- Never invent copy, numbers, reviews or client names. Mark missing text `[COPY NEEDED]`.
- Keep templates and patterns in files. Site Editor changes are saved in the database and override files, so export them back before editing.
- Use the frontend-design and modern-web-guidance skills if available.
- Check current WordPress developer docs before using any 7.x feature. Do not guess theme.json keys.
- Commit to git at the end of each phase.
- Stop and ask before going past scope.

## 2. Stack

| Part | Decision |
|---|---|
| WordPress | Latest stable, 7.1 minimum; PHP 8.3 |
| Theme | `sharifu`, child of Twenty Twenty-Five |
| Custom blocks | Own plugin `sharifu-blocks` (block.json, server rendered) |
| Motion | CSS first; GSAP 3.15.1 core, ScrollTrigger, Flip, self-hosted |
| Fonts | Inter Tight 600/700/800, Inter 400/500/600, Outfit 700; self-hosted woff2 via theme.json |
| Forms | Fluent Forms (free) + FluentSMTP |
| SEO | Rank Math (free) |
| Cache | LiteSpeed Cache (live only; no second cache plugin) |
| Analytics | Cloudflare Web Analytics + Google Search Console |
| Backup | Hostinger backups + UpdraftPlus to Google Drive |

## 3. Design tokens (theme.json)

| Token | Value |
|---|---|
| primary | #0B1B45 |
| accent | #2450E6 |
| deep | #081232 |
| tint | #EEF2FE |
| white | #FFFFFF |
| paper | #F6F5F1 |
| text | #0E1630 |
| soft | #4B5576 |
| line | #E2E0D8 |
| on-deep | #C3CDF2 |
| warn | #FFC53D |
| ok | #0B8F6C |

- Case card tones, in order: #1D155C, #7E1E1E, #2F5D5F, #1B1B1F.
- Content width 76rem with 1.25rem side gutters. Header height 5rem.
- Section padding `clamp(5.5rem, 10vw, 9.5rem)`.
- v5 declares `:root` twice. The second one wins.
- Take every font size, line height, radius and shadow from the v5 CSS. Use fluid presets with `clamp()`.
- Breakpoints: use theme.json viewport settings and the editor's per-device styles first. v5 switches at 48, 52, 56.25 and 60rem; reduce to 48 and 60 where the result is identical.

## 4. Homepage block map

| # | Section | Build with | CSS / JS |
|---|---|---|---|
| 0 | Header | Template part, core Navigation with submenus and mobile overlay | Dropdown descriptions, sticky |
| 1 | Hero text + buttons | Columns, Heading, Paragraph, Buttons | Line reveal |
| 2 | Assessment card | **Custom block** `assessment-card` with `pillar` children: store text, service text, status; before/after score | Toggle, entrance, score count |
| 3 | Number strip | Group + Paragraphs, block style `counter` | JS reads the visible number |
| 4 | Case studies (4) | Pattern: Group, Columns, Image | Sticky stack on desktop |
| 5 | 5 fundamentals | Group per step, block style `path-step` | JS draws the SVG line from the steps |
| 6 | Prices | Columns + Group cards, List, Buttons | Cards rise |
| 7 | 4 steps | Group pattern | Pinned on desktop only |
| 8 | Comparison | Core Table | Mobile scroll, highlight Sharifu column |
| 9 | Visitor questions | List + **custom block** `quick-audit` | Passes values to the form |
| 10 | Agencies | Group, Columns, List | Minimal |
| 11 | Who is behind this | Columns; 2 Cover or Image blocks as portraits with name, role, skills; heading, text, Quote | Grayscale to colour on hover; colour on touch screens |
| 12 | FAQ | Core Accordion | Open/close transition in CSS |
| 13 | Final call + form | **Custom block** `audit-dock` wrapping the Fluent Forms shortcode | Button to corner icon to form (Flip) |
| 14 | Footer | Template part, Columns, Navigation | Wordmark rise |

- All text, images, links and spacing must be editable in the editor.
- Animation hooks are block style or class names, so duplicated sections keep working.
- Decorative icons come from theme SVG files, not uploaded SVGs.
- Extract the 4 base64 screenshots from v5 into WebP files with width and height set.
- Portraits go in the Media Library. Extract both from the base64 images in v5.
- Header, footer and the contact dock appear on every page.
- Remove v5's "preview only" link script and the mailto fallback form.

## 5. Motion and quality rules

- CSS for hover, focus, accordion and simple transitions. GSAP for scrubbing, pinning, counters and Flip.
- Content is visible without JavaScript and with reduced motion on.
- Do not hide the H1 or lead before they paint on mobile (it delays LCP).
- Load each script and stylesheet only on pages that use it.
- Keyboard works for menu, accordion, toggle and form; focus stays inside the open form and returns on close.

**Pass marks**
- Matches v5 at 360, 390, 768, 1024, 1366 and 1920px: side-by-side screenshots, no horizontal scroll.
- Mobile PageSpeed 90+, LCP under 2.5s, CLS under 0.1 (confirm on sharifu.com before indexing).
- Editor shows what the front end shows, with no block validation errors.

## 6. Pages

| URL | Sections, in order |
|---|---|
| `/` | Section 4 above |
| `/approach/` | Intro, 5 fundamentals, 4 steps, comparison, FAQ |
| `/services/` | Intro, 4 service cards, prices |
| `/services/fix/`, `/care/`, `/rebuild/`, `/inquiry-follow-up/` | Problem, what we do, what is included and not, price or how it is priced, one case, FAQ |
| `/work/` | Intro, 4 case cards |
| `/work/gas-pump-heaven/`, `/finney-ranch-beef/`, `/wyuka-lot-manager/`, `/redbox-omaha/` | Summary numbers, problem, what we found, what we did, result, screenshots |
| `/about/` | Founder note, 2 people, how we work, agencies |
| `/privacy/` | Plain text |
| 404 | Message, links to home and work |
| `/guides/` | Posts page; hidden from menus until the first guide exists |

Use normal pages with parent and child. No custom post types. Build one service pattern and one case study pattern, then reuse them.

## 7. Phases

Time caps are Sharif's own hours (running, reviewing, fixing).

| Phase | Work | Done when | Cap |
|---|---|---|---|
| 0 | Studio site, git, CLAUDE.md, child theme and plugin skeletons | Theme and plugin activate cleanly | 1h |
| 1 | theme.json, fonts, header, footer | Header and footer match v5 at all widths | 2h |
| 2 | Homepage sections, static, no motion | Screenshots match v5 | 4h |
| 3 | 3 custom blocks, GSAP, form | Motion matches; form saves an entry | 4h |
| 4 | Privacy, 404, Rank Math, performance, accessibility | Local checks pass | 2h |
| **Launch 1** | Move to sharifu.com | Homepage, privacy and form working | 2h |
| 5 | Inner pages | All URLs in section 6 live | 5h |

Until Phase 5, menu links point to homepage sections.

## 8. SEO

- One H1 per page; unique title and description per page.
- Permalinks `/guides/%postname%/` for posts; pages keep the URLs above.
- Rank Math: sitemap, organization details, social image, breadcrumbs on inner pages.
- Local, and the live site before launch, stay noindex. Turn indexing on at launch and check it.
- Before replacing the live site, list its current URLs and redirect any that change.

## 9. Launch (done with Sharif, each step needs his yes)

sharifu.com holds only a demo, so there is no staging step.

1. Take one backup of what is on sharifu.com now.
2. Move the local build there with All-in-One WP Migration. Keep it noindex.
3. Install and check Fluent Forms, FluentSMTP, Rank Math, LiteSpeed Cache, UpdraftPlus.
4. Send a test form. Confirm it arrives in the inbox, not spam. Check SPF, DKIM and DMARC.
5. Run PageSpeed, phone test, link check.
6. Turn indexing on and submit the sitemap.

After this first move, update only theme and plugin files. Never overwrite the live database, or form entries and edits are lost.

## 10. Blocks publishing, not building

- Written permission to name Wyuka and redbox+ (Shannon), Gas Pump Heaven and Finney (owners). Without it, anonymise.
- Prices on the page match the current price list.
- Privacy page text approved.
- Copy for inner pages (written in the Sharifu chat before Phase 5).
