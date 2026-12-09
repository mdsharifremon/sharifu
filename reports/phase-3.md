# Phase 3: motion, custom blocks and the audit form

Status: done, waiting for Sharif's review.
Branch: `phase-3` (built on `phase-2`).

## Gravity Forms

- Installed and activated Gravity Forms 2.10.5 from `Business/gravityforms.zip` with WP-CLI (this skips the PHP upload limit you hit).
- Raised the local PHP limits for later uploads: `docker/uploads.ini` (64 MB upload, 512 MB memory).
- Form **"Free audit"** (id 1) is created by `forms/create-audit-form.php`, so it can be rebuilt the same way on Hostinger.
  - Fields and their stable keys for n8n: `website`, `need`, `name`, `email`, `details`. Labels can change, but keep these keys.
  - Confirmation: "Received. You will get a reply within 1 business day."
  - Notification goes to the site admin email. Change it to hello@sharifu.com once that inbox exists.
  - Gravity Forms' own CSS is off. The theme styles the form, so the page stays lighter.
- Tested: a real entry was saved and the confirmation shown. The test entries are deleted.
- Gravity Forms rejects throwaway emails like `@example.com` (its spam filter). Real addresses pass.

## n8n webhook

- Setting: **Settings > General > Form webhook URL** (empty = off, as you asked). There's also an optional secret, sent as the `X-Webhook-Secret` header.
- Every entry is posted as JSON: `form_id`, `form_title`, `entry_id`, `created_at`, `source_url`, `site`, `fields { website, need, name, email, details }`.
- The result is logged as a note on the entry ("Sent to webhook" or "Webhook failed: ..."). Tested both.
- Code: `plugins/sharifu-blocks/includes/form-webhook.php`. It works with any Gravity Forms form.

## Custom blocks (plugin `sharifu-blocks` 0.2)

| Block | New in Phase 3 |
|---|---|
| Assessment card | Store/service switch works (small script, no GSAP needed). |
| Quick audit | Hands the address and email to the contact form and focuses the name field. Without JavaScript, it reloads with `?website=&email=` and Gravity Forms fills them in. |
| **Contact dock** (new) | Holds the form. The hero "Get a free audit" button becomes a pill, then a corner chat icon on scroll. It opens the form as a panel (GSAP Flip). Links to `#start` (the menu's "Contact us", price cards, agency button) also open it. Escape, the X or the dimmed background close it, and focus goes back to the button that opened it. The rest of the page is blocked while it's open. Without JavaScript the form just shows in the last section. |

To change which button docks, add the class `sh-dock-trigger` to any Button block.

## Motion (GSAP 3.15.1, self-hosted)

- `themes/sharifu/assets/vendor/gsap/` contains gsap, ScrollTrigger and Flip. These are the same files v5 used from jsDelivr: SHA-384 hashes checked, all match.
- `assets/js/motion.js` is a port of v5's animation code. It runs on the homepage only, deferred, and is off when "reduce motion" is on.
  - Hero entrance (desktop): icon pop, eyebrow letter wave, headline lines slide up, card and items in, arrow draws, score counts 33 to 99. Headline letters light up on hover.
  - **Phones and tablets: the headline and lead are never hidden**, so the page's main content (LCP) paints at once. This is a plan rule. Only the score counts up there.
  - Number strip counts up from the number on the page, so editing the number still works.
  - Fundamentals: the accent line draws along the ConvyLab path as you scroll, and each step lights up when the line reaches it.
  - How: pinned on desktop with the moving marker and the 4 v5 illustrations. A normal list on phones.
  - Prices: cards rise together.
  - Work: cards stack, shrink and darken on desktop. A normal list on phones.
  - Footer wordmark rises.
  - FAQ answers ease in (CSS only).

## Checks

- Editor: 0 invalid blocks after adding the dock and form.
- No horizontal scroll at 390 and 1366px with motion on.
- Keyboard: dock opens with Enter or Space, focus goes to the first field (or name after the quick audit), and Escape closes it.

## Things to know

1. **Wordfence** is now active on the local site, and Rank Math too. I didn't install either, so I assume you did. I left them as they are.
2. **Performance (Phase 4):** Gravity Forms loads jQuery and its scripts on the homepage. I'll measure this in Phase 4 and trim what I can, but GF's AJAX submit needs jQuery.
3. **Form id on Hostinger:** if the form gets a different id there, update the form block inside the Contact dock (or the `start.php` pattern).

## Screenshots (`reports/phase-3/`)

1. `01-hero-after-entrance.jpg`
2. `02-fundamentals-line-drawing.jpg`
3. `03-cases-stacking.jpg`
4. `04-how-pinned.jpg`
5. `05-form-panel-open.jpg`
6. `06-phone-docked-icon.jpg`

## Follow-up: ConvyLab details (after Sharif's review)

- **Our approach line:** one segment per gap now, each drawn as you scroll from one number to the next (scrubbed, like ConvyLab). A step lights up only when its segment reaches it. `path-steps.js` builds the segments, `motion.js` drives them.
- **FAQ:** ConvyLab layout. Sticky heading on the left ("Common questions" / "Before you write"), questions on the right, plus that turns into a minus, accent colour on hover and when open, smooth open and close height. One answer open at a time (core accordion "autoclose"). Still the core Accordion block, so it stays editable.
- **The standard (new section, after the 5 fundamentals):** dark section with 4 rows. Each row's line draws and the row brightens as you scroll. Copy rewritten for Sharifu from facts already on the page: check all 5 first, fixed price in writing, plain English, safe while we work. Pattern `sharifu/standard`. New icon `assets/icons/shield.svg`.
- **Stat cards:** white cards with shadow as in the screenshot, accent "+" after 50. Numbers stay Sharifu's own (50+, 99, 92, 0). The counter now changes only the digits, so the "+" keeps its colour.
- **Phones:** headings, intros, eyebrows, buttons, cards, prices, stats and steps are centred. Kept left on purpose: the 5 fundamentals (the line runs down the left), check lists inside cards, FAQ questions and answers, the comparison table. Gaps checked at 390px, no sideways scroll.
- Editor: 0 invalid blocks. Patterns re-exported from the page.
