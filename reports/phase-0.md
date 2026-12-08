# Phase 0 report: local site, git, skeletons

Status: done. Waiting for Sharif's review before Phase 1.

## What was set up
- Local WordPress **7.1.5** on **PHP 8.3.37** with MariaDB 11.4, in Docker (`docker-compose.yml`). URL: http://localhost:8888 (port 8080 was already in use on this PC).
- wp-cli via `docker compose run --rm cli wp ...`.
- Admin login in `local-credentials.txt` (git-ignored, local only).
- Search engines discouraged (noindex), as the plan requires for local.
- Permalinks: `/guides/%postname%/` for posts; pages keep their own URLs.
- `CLAUDE.md` with the plan's rules, updated for Docker (instead of Studio) and Gravity Forms + n8n (instead of Fluent Forms).
- Child theme `sharifu` (parent Twenty Twenty-Five), schema version 3 theme.json. Active.
- Plugin `sharifu-blocks`: auto-registers any `blocks/*/block.json`, no build step. Active.
- Design and plan copied into `design/`.

## Checks
- Theme and plugin activated with no PHP errors (debug.log empty).
- Front end returns 200. Screenshot: `phase-0/front-end.jpg` (still parent styles; design starts in Phase 1).

## Open questions (asked in the thread)
Gravity Forms licence, n8n hosting, form email/SMTP, portraits, Guides link, GitHub repo, analytics.
