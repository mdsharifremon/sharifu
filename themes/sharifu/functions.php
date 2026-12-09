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

require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/setup-pages.php';
require_once __DIR__ . '/inc/seo-editor.php';
