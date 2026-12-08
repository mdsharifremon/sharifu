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
function sharifu_stylesheets() {
	return array( 'base', 'header', 'footer' );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( sharifu_stylesheets() as $name ) {
			$handle = 'sharifu-' . $name;
			$rel    = 'assets/css/' . $name . '.css';
			wp_enqueue_style( $handle, get_stylesheet_directory_uri() . '/' . $rel, array(), SHARIFU_THEME_VERSION );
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
