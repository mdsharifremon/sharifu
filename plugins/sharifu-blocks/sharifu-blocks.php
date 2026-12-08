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
