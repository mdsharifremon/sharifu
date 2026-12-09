<?php
/**
 * Plugin Name:       Sharifu Blocks
 * Description:       Custom blocks for designs that core blocks cannot build. Reusable on other sites.
 * Version:           0.2.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Sharifu
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sharifu-blocks
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

define( 'SHARIFU_BLOCKS_VERSION', '0.2.0' );
define( 'SHARIFU_BLOCKS_DIR', plugin_dir_path( __FILE__ ) );

require_once SHARIFU_BLOCKS_DIR . 'includes/form-webhook.php';

/**
 * Production loads minified block files (view.min.js, style.min.css) when they sit next to the
 * source. SCRIPT_DEBUG, or a missing .min file, loads the readable source named in block.json.
 */
add_filter(
	'block_type_metadata',
	static function ( $metadata ) {
		if ( ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || empty( $metadata['file'] ) ) {
			return $metadata;
		}
		$dir = dirname( $metadata['file'] );
		foreach ( array( 'viewScript', 'style' ) as $field ) {
			if ( empty( $metadata[ $field ] ) ) {
				continue;
			}
			$list = (array) $metadata[ $field ];
			foreach ( $list as $i => $ref ) {
				if ( ! is_string( $ref ) || 0 !== strpos( $ref, 'file:' ) || ! preg_match( '/[.](js|css)$/', $ref ) || preg_match( '/[.]min[.](js|css)$/', $ref ) ) {
					continue;
				}
				$min = preg_replace( '/[.](js|css)$/', '.min.$1', $ref );
				if ( is_readable( $dir . '/' . substr( $min, 5 ) ) ) {
					$list[ $i ] = $min;
				}
			}
			$metadata[ $field ] = is_array( $metadata[ $field ] ) ? $list : $list[0];
		}
		return $metadata;
	}
);

/**
 * Register every block in blocks/<name>/block.json.
 * No build step: each block ships plain JS and server-side render.php.
 */
add_action(
	'init',
	static function () {
		foreach ( glob( SHARIFU_BLOCKS_DIR . 'blocks/*/block.json' ) ?: array() as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
);
