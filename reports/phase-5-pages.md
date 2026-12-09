# Inner pages

Built in the homepage design system: same tokens, sections and GSAP motion.

| Page | Path | Pattern |
|---|---|---|
| Approach | /approach/ | sharifu/page-approach |
| Services | /services/ | sharifu/page-services |
| Fix | /services/fix/ | sharifu/page-fix |
| Speed and monthly care | /services/care/ | sharifu/page-care |
| About | /about/ | sharifu/page-about |
| Contact | /contact/ | sharifu/page-contact |
| Privacy policy | /privacy/ | sharifu/page-privacy |
| Not found | 404 template | sharifu/page-404 |

## How it is built
- Each page's content is one pattern block, so the design lives in theme files. Updating the theme updates the pages, and the live database is never overwritten.
- `tools/create-pages.php` creates the pages and their Rank Math titles and descriptions. It skips any page that already exists unless listed in `SHARIFU_REPLACE`.
- `templates/page.html`: full width, no automatic title (each pattern has its own H1). `templates/404.html` added.
- Sections CSS and GSAP now load on pages and the 404 too (`sharifu_uses_sections()`).
- New motion: inner page hero lines rise from a mask, two column sections and the dark band slide in, price card rises.
- Contact dock 0.3.0: links to /contact/ open the form panel on any page that has the dock. The contact page shows the form in place ("Stay in place" option). Header button now links to /contact/.
- `inc/schema.php`: BreadcrumbList on inner pages (skipped when Rank Math breadcrumbs are on), Service with Offer on Fix and Care, Person (Sharif, Monisha) and ProfessionalService on About. All point to the site's `#organization` @id, no second Organization.

## Copy
Written in "we", to match the live site. Facts come from the live homepage only. Blueprint titles adapted from "I" to "we".

## Update after review
- Sharif: decide the open facts from the site and blueprint, add quarterly care ($250), deploy.
- Added Rebuild or move page, care plans (monthly $120, quarterly $250), nav and footer to real pages, links between pages, breadcrumb eyebrows on service pages.
- inc/setup-pages.php creates the pages once after deploy, replaces the old Privacy text (its facts are kept), and turns off the Rank Math redirects from /about/, /contact/, /approach/, /services/ to homepage anchors.
- Rank Math Article schema removed on pages by filter.

## Was: needs Sharif
- Privacy policy: check it matches what the site really uses (Google Analytics, reCAPTCHA, Wordfence, Hostinger).
- About: confirm "Who we are not right for" list.
- Care: the full monthly task list (blueprint asks for it); page shows only what the price card already says.
- Rank Math marks pages as Article: set Titles & Meta > Pages > Schema to "None" or "WebPage".
- Rebuild, Inquiry follow-up, Work and Guides pages are not built yet (no prices or facts for them).
