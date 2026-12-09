# Minified assets

Readable source stays in the repo (`*.css`, `*.js`). A `.min` copy sits next to each file and is what
visitors load. Production loads `*.min.*` when it exists; `SCRIPT_DEBUG` or a missing `.min` file loads the source.

Regenerate after editing a source file (one-off commands, nothing is installed in the project):

```
# CSS (theme: base, header, footer, sections; plugin: each block's style.css)
npx -y lightningcss-cli --minify path/to/file.css -o path/to/file.min.css

# JS (theme: motion, path-steps; plugin: each block's view.js)
npx -y esbuild --minify path/to/file.js --outfile=path/to/file.min.js --log-level=warning
```

Files covered: `themes/sharifu/assets/css/{base,header,footer,sections}.css`,
`themes/sharifu/assets/js/{motion,path-steps}.js`,
`plugins/sharifu-blocks/blocks/{quick-audit,assessment-card,audit-dock}/{style.css,view.js}`.
`nav.js` is printed inline, so it has no URL to minify. GSAP files are already `.min.js`.

Rollback: revert the `sharifu_asset()` calls in `themes/sharifu/functions.php` and the `block_type_metadata`
filter in `plugins/sharifu-blocks/sharifu-blocks.php`. The source files are untouched.
