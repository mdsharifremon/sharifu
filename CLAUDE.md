# Sharifu website

Build sharifu.com as a WordPress block theme. Full plan: `design/sharifu-build-plan.md`.
Design source of truth: `design/sharifu-home-v5.html`. Where the plan and that file differ on looks, the file wins. Do not redesign.

## Rules

- Work on the local Docker site only (http://localhost:8888). Never touch the live site or ask for its password.
- Run one phase at a time. At the end, write `reports/phase-N.md` with screenshots, then **stop and wait** for Sharif's review.
- Order of choice: core block + theme.json → block style or pattern → small CSS → custom block in `sharifu-blocks`. Say why whenever you go down a step.
- No page builder, no third-party block library, no ACF, no jQuery, no build step for the theme.
- Custom blocks live in the `sharifu-blocks` plugin so they can be reused on other sites. Keep them generic, not tied to Sharifu copy.
- Never invent copy, numbers, reviews or client names. Mark missing text `[COPY NEEDED]`.
- Keep templates and patterns in files. Site Editor changes are saved in the database and override files, so export them back before editing.
- Make text, images, links and spacing editable in the editor. Use fluid sizes (clamp, rem, %) for phone, tablet, laptop and desktop.
- Premium look and mobile + desktop PageSpeed 90+. Load each script and style only where used.
- Colour slug for body text is `ink` (a `text` slug clashes with core's `has-text-color` class).
- Forms: Gravity Forms (Sharif owns it), entries later sent to n8n by webhook. Keep field names stable.
- Use the frontend-design and modern-web-guidance skills if available.
- Check current WordPress developer docs before using any 7.x feature. Do not guess theme.json keys (schema version 3 in WP 7.1).
- Commit to git at the end of each phase.
- Stop and ask before going past scope. Ask before any install, deploy or change to Hostinger, DNS or live sites.

## Local setup

- `docker compose up -d` starts WordPress 7.1 (PHP 8.3) + MariaDB 11.4 on port 8888.
- wp-cli: `docker compose run --rm cli wp <command>`
- `themes/sharifu` and `plugins/sharifu-blocks` are mounted into the container, so edits show immediately.
- Local admin login is in `local-credentials.txt` (git-ignored).
