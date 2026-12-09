<?php
/**
 * Sharifu child theme.
 *
 * Styles come from theme.json first. This file only adds what theme.json cannot.
 *
 * @package sharifu
 */

defined( 'ABSPATH' ) || exit;

define( 'SHARIFU_THEME_VERSION', '0.1.0' );

// ─── Fix 1: WebMCP tools ─────────────────────────────────────────────────────
// Enqueue JS that registers a "contact" tool so in-browser agents can discover
// and invoke the site's contact form via navigator.modelContext.registerTool().
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_script(
			'sharifu-webmcp',
			get_stylesheet_directory_uri() . '/assets/js/webmcp.js',
			[],
			SHARIFU_THEME_VERSION,
			true
		);
	}
);

// ─── Fix 2 & 6: MCP Server Card + Markdown serving ───────────────────────────
// Both are early exits in template_redirect so WordPress still boots fully
// (allowing home_url(), get_bloginfo(), etc.) before we output and exit.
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
			$md     .= "Sharifu builds e-commerce websites for US businesses — WooCommerce stores, Shopify setups, WordPress development, and ongoing support.\n\n";
			$md     .= "## Services\n\n";
			$md     .= "- WooCommerce store design and development\n";
			$md     .= "- Shopify theme customisation\n";
			$md     .= "- WordPress block-theme development\n";
			$md     .= "- Speed optimisation and PageSpeed 90+\n";
			$md     .= "- Ongoing maintenance and support\n\n";
			$md     .= "## Links\n\n";
			$md     .= "- About: {$about}\n";
			$md     .= "- Contact: {$contact}\n";
			echo $md;
			exit;
		}
	}
);

// ─── Fix 3: Content-Signal in robots.txt ─────────────────────────────────────
// WordPress generates robots.txt dynamically; the filter appends our directive.
add_filter(
	'robots_txt',
	static function ( string $output ): string {
		return $output . "\nContent-Signal: search=yes, ai-train=no\n";
	}
);

// ─── Fix 4: Organization / LocalBusiness JSON-LD on homepage ─────────────────
// telephone and address are placeholders — Sharif needs to supply real values.
add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}
		$schema = [
			'@context'    => 'https://schema.org',
			'@type'       => [ 'Organization', 'ProfessionalService' ],
			'name'        => 'Sharifu',
			'url'         => 'https://sharifu.com',
			// [COPY NEEDED] Replace the two placeholders below with real values.
			'telephone'   => '[COPY NEEDED: business phone, e.g. +1-555-000-0000]',
			'address'     => [
				'@type'           => 'PostalAddress',
				'addressLocality' => '[COPY NEEDED: city]',
				'addressRegion'   => '[COPY NEEDED: state abbreviation]',
				'addressCountry'  => 'US',
			],
			'description' => 'E-commerce web services for US businesses — WooCommerce, Shopify, and WordPress development.',
			'areaServed'  => 'US',
			'priceRange'  => '$$',
		];
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		);
	}
);

// ─── Fix 5: About and Contact stub pages ─────────────────────────────────────
// Creates the pages once if they don't exist. After this runs, add both pages
// to the site's navigation menu in Appearance → Editor → Navigation.
add_action(
	'init',
	static function () {
		if ( get_option( 'sharifu_stub_pages_created' ) ) {
			return;
		}
		foreach ( [ 'about' => 'About', 'contact' => 'Contact' ] as $slug => $title ) {
			if ( ! get_page_by_path( $slug ) ) {
				wp_insert_post(
					[
						'post_title'   => $title,
						'post_name'    => $slug,
						'post_status'  => 'publish',
						'post_type'    => 'page',
						'post_content' => '<!-- wp:paragraph --><p>[COPY NEEDED]</p><!-- /wp:paragraph -->',
					]
				);
			}
		}
		update_option( 'sharifu_stub_pages_created', true );
	}
);
