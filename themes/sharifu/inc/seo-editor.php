<?php
/**
 * Rank Math content analysis for pages built from theme patterns.
 *
 * Our pages store a single pattern block, so the block editor holds no text for Rank Math to
 * analyse and the SEO score reads 0 or N/A. This hands Rank Math the rendered page content
 * through its own `rank_math_content` filter, only in the page editor. Nothing changes on the
 * front end.
 *
 * @package Sharifu
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'enqueue_block_editor_assets',
	function () {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'page' !== $screen->post_type || ! class_exists( 'RankMath' ) ) {
			return;
		}
		$post = get_post();
		if ( ! $post || false === strpos( $post->post_content, 'wp:pattern' ) ) {
			return;
		}

		$html = do_blocks( $post->post_content );
		$html = preg_replace( '#<(script|style|noscript)\b[^>]*>.*?</\1>#is', '', $html );

		wp_enqueue_script(
			'sharifu-rank-math-content',
			get_theme_file_uri( 'assets/js/rank-math-content.js' ),
			array( 'wp-hooks' ),
			wp_get_theme()->get( 'Version' ),
			true
		);
		wp_add_inline_script(
			'sharifu-rank-math-content',
			'window.sharifuSeoContent = ' . wp_json_encode( $html ) . ';',
			'before'
		);
	}
);
