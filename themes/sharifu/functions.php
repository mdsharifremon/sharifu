<?php
/**
 * Sharifu child theme.
 *
 * Styles come from theme.json first. This file only adds what theme.json cannot:
 * block styles and a few small stylesheets (inlined by WordPress, no extra requests).
 *
 * @package sharifu
 */

defined( 'ABSPATH' ) || exit;

define( 'SHARIFU_THEME_VERSION', '0.2.0' );

/**
 * Small stylesheets, in load order. Each is inlined into the page by
 * wp_maybe_inline_styles() because it has 'path' data and is small.
 */
function sharifu_asset( $rel ) {
	// Production loads the .min file when it exists. SCRIPT_DEBUG, or a missing .min file, loads the source.
	if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		$min = preg_replace( '/[.](css|js)$/', '.min.$1', $rel );
		if ( $min !== $rel && is_readable( get_stylesheet_directory() . '/' . $min ) ) {
			return $min;
		}
	}
	return $rel;
}

function sharifu_stylesheets() {
	return array( 'base', 'header', 'footer' );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( sharifu_stylesheets() as $name ) {
			$handle = 'sharifu-' . $name;
			$rel    = sharifu_asset( 'assets/css/' . $name . '.css' );
			wp_enqueue_style( $handle, get_stylesheet_directory_uri() . '/' . $rel, array(), SHARIFU_THEME_VERSION . '.' . filemtime( get_stylesheet_directory() . '/' . $rel ) );
			wp_style_add_data( $handle, 'path', get_stylesheet_directory() . '/' . $rel );
		}

		// Agent-readiness fix 1: register a "contact" tool for in-browser agents.
		wp_enqueue_script(
			'sharifu-webmcp',
			get_stylesheet_directory_uri() . '/assets/js/webmcp.js',
			[],
			SHARIFU_THEME_VERSION,
			true
		);
	}
);

add_action(
	'after_setup_theme',
	static function () {
		$files = array();
		foreach ( sharifu_stylesheets() as $name ) {
			$files[] = 'assets/css/' . $name . '.css';
		}
		add_editor_style( $files );
	}
);

/**
 * Block styles. Their CSS lives in assets/css/base.css.
 */
add_action(
	'init',
	static function () {
		register_block_style( 'core/paragraph', array( 'name' => 'logo', 'label' => __( 'Logo', 'sharifu' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow', 'sharifu' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'wordmark', 'label' => __( 'Wordmark', 'sharifu' ) ) );
		register_block_style( 'core/button', array( 'name' => 'light', 'label' => __( 'Light', 'sharifu' ) ) );
	}
);

/**
 * Tiny script: tapping the dim area closes the mobile menu. Printed inline (no request).
 */
add_action(
	'wp_footer',
	static function () {
		$file = get_stylesheet_directory() . '/assets/js/nav.js';
		if ( is_readable( $file ) ) {
			wp_print_inline_script_tag( file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
	}
);

/**
 * Section styles, GSAP and the script that draws the line between the 5 fundamentals.
 * Loaded where the sections are used: the front page, pages built from the page patterns, and the 404 page.
 */
function sharifu_uses_sections() {
	return is_front_page() || is_page() || is_404();
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! sharifu_uses_sections() ) {
			return;
		}
		$rel = sharifu_asset( 'assets/css/sections.css' );
		wp_enqueue_style( 'sharifu-sections', get_stylesheet_directory_uri() . '/' . $rel, array( 'sharifu-base' ), SHARIFU_THEME_VERSION . '.' . filemtime( get_stylesheet_directory() . '/' . $rel ) );
		wp_style_add_data( 'sharifu-sections', 'path', get_stylesheet_directory() . '/' . $rel );
		wp_enqueue_script( 'sharifu-path-steps', get_stylesheet_directory_uri() . '/' . sharifu_asset( 'assets/js/path-steps.js' ), array(), SHARIFU_THEME_VERSION . '.' . filemtime( get_stylesheet_directory() . '/' . sharifu_asset( 'assets/js/path-steps.js' ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		// GSAP 3.15.1, self-hosted (see assets/vendor/gsap/README.txt). Front page only, deferred.
		$gsap = get_stylesheet_directory_uri() . '/assets/vendor/gsap/';
		$defer = array( 'strategy' => 'defer', 'in_footer' => true );
		wp_enqueue_script( 'gsap', $gsap . 'gsap.min.js', array(), '3.15.1', $defer );
		wp_enqueue_script( 'gsap-scrolltrigger', $gsap . 'ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', $defer );
		wp_enqueue_script( 'gsap-flip', $gsap . 'Flip.min.js', array( 'gsap' ), '3.15.1', $defer );
		$motion = sharifu_asset( 'assets/js/motion.js' );
		wp_enqueue_script( 'sharifu-motion', get_stylesheet_directory_uri() . '/' . $motion, array( 'gsap', 'gsap-scrolltrigger', 'sharifu-path-steps' ), SHARIFU_THEME_VERSION . '.' . filemtime( get_stylesheet_directory() . '/' . $motion ), $defer );
		$icon = static fn( $n ) => get_theme_file_uri( 'assets/icons/' . $n . '.svg' );
		wp_add_inline_script(
			'sharifu-motion',
			'window.sharifuMotion=' . wp_json_encode(
				array(
					'icons' => array(
						'marker' => array_map( $icon, array( 'send', 'search', 'code', 'check' ) ),
						'stage'  => array_map( $icon, array( 'how-1', 'how-2', 'how-3', 'how-4' ) ),
					),
				)
			) . ';',
			'before'
		);
	}
);

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( 'assets/css/sections.css' );
	},
	11
);

/**
 * Block styles used by the homepage sections. CSS in assets/css/sections.css.
 */
add_action(
	'init',
	static function () {
		register_block_style( 'core/group', array( 'name' => 'path-step', 'label' => __( 'Path step', 'sharifu' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'counter', 'label' => __( 'Counter', 'sharifu' ) ) );
		register_block_style( 'core/group', array( 'name' => 'card', 'label' => __( 'Card', 'sharifu' ) ) );
		register_block_style( 'core/list', array( 'name' => 'checks', 'label' => __( 'Checks', 'sharifu' ) ) );
		register_block_style( 'core/list', array( 'name' => 'lines', 'label' => __( 'Lines', 'sharifu' ) ) );
		register_block_style( 'core/paragraph', array( 'name' => 'text-link', 'label' => __( 'Underlined link', 'sharifu' ) ) );
		register_block_style( 'core/table', array( 'name' => 'compare', 'label' => __( 'Compare', 'sharifu' ) ) );
		register_block_style( 'core/cover', array( 'name' => 'portrait', 'label' => __( 'Portrait', 'sharifu' ) ) );
	}
);

/**
 * Pattern category for the theme's section patterns (patterns/*.php).
 */
add_action(
	'init',
	static function () {
		register_block_pattern_category( 'sharifu', array( 'label' => __( 'Sharifu sections', 'sharifu' ) ) );
		register_block_pattern_category( 'sharifu-pages', array( 'label' => __( 'Sharifu pages', 'sharifu' ) ) );
	}
);

// ─── Agent-readiness fix 2 & 6: MCP Server Card + Markdown serving ───────────
add_action(
	'template_redirect',
	static function () {
		$uri = strtok( $_SERVER['REQUEST_URI'] ?? '', '?' );

		// Fix 2 — MCP Server Card (SEP-1649) at /.well-known/mcp/server-card.json
		if ( '/.well-known/mcp/server-card.json' === $uri ) {
			status_header( 200 );
			header( 'Content-Type: application/json; charset=utf-8' );
			header( 'Cache-Control: public, max-age=3600' );
			$card = [
				'name'         => 'Sharifu',
				'version'      => '1.0.0',
				'endpoint'     => home_url( '/wp-json/sharifu/v1/mcp' ),
				'capabilities' => [
					'tools' => [
						[
							'name'        => 'contact',
							'description' => 'Send a contact inquiry to Sharifu.',
							'inputSchema' => [
								'type'       => 'object',
								'properties' => [
									'name'    => [ 'type' => 'string' ],
									'email'   => [ 'type' => 'string' ],
									'message' => [ 'type' => 'string' ],
								],
								'required'   => [ 'name', 'email', 'message' ],
							],
						],
					],
				],
			];
			echo wp_json_encode( $card, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
			exit;
		}

		// Fix 6 — Markdown representation for agents that send Accept: text/markdown
		if ( is_front_page() && str_contains( $_SERVER['HTTP_ACCEPT'] ?? '', 'text/markdown' ) ) {
			status_header( 200 );
			header( 'Content-Type: text/markdown; charset=utf-8' );
			$name    = get_bloginfo( 'name' );
			$tagline = get_bloginfo( 'description' );
			$url     = home_url( '/' );
			$contact = home_url( '/contact' );
			$about   = home_url( '/about' );
			$md      = "# {$name}\n\n";
			$md     .= "{$tagline}\n\n";
			$md     .= "**Website:** {$url}\n\n";
			$md     .= "## What We Do\n\n";
			$md     .= "Sharifu fixes, maintains and builds WordPress and WooCommerce websites for US businesses.\n\n";
			$md     .= "## Services\n\n";
			$md     .= "- WordPress and WooCommerce repair ($450 fix sprint)\n";
			$md     .= "- Monthly care and maintenance ($120/month)\n";
			$md     .= "- Store builds and WooCommerce-to-Shopify moves (from $1,500)\n\n";
			$md     .= "## Links\n\n";
			$md     .= "- About: {$about}\n";
			$md     .= "- Contact: {$contact}\n";
			echo $md;
			exit;
		}
	}
);

// ─── Agent-readiness fix 3: Content-Signal in robots.txt ─────────────────────
add_filter(
	'robots_txt',
	static function ( string $output ): string {
		return $output . "\nContent-Signal: search=yes, ai-train=no\n";
	}
);

// ─── Agent-readiness fix 4: Organization JSON-LD on homepage ─────────────────
// Rank Math handles page-level schema; this adds the site-wide Organization node
// on the homepage with url, telephone and address so agents can answer business
// questions without guessing.
add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}
		$home   = home_url( '/' );
		$schema = [
			'@context' => 'https://schema.org',
			'@graph'   => [
				[
					'@type'       => [ 'Organization', 'ProfessionalService' ],
					'@id'         => $home . '#organization',
					'name'        => 'Sharifu',
					'url'         => 'https://sharifu.com',
					'telephone'   => '+97460033591',
					'address'     => [
						'@type'           => 'PostalAddress',
						'streetAddress'   => 'Old Airport',
						'addressLocality' => 'Doha',
						'addressCountry'  => 'QA',
					],
					'description' => 'WordPress and WooCommerce services for US businesses — repair, care and store builds.',
					'areaServed'  => [ '@type' => 'Country', 'name' => 'United States' ],
					'priceRange'  => '$$',
				],
			],
		];
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		);
	},
	20
);

require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/setup-pages.php';
require_once __DIR__ . '/inc/seo-editor.php';
