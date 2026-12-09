<?php
/**
 * Creates the inner pages once, after the theme is deployed. No manual step needed.
 *
 * Each page's content is one pattern block, so the design lives in the theme files.
 * What it changes, and only this:
 * - Creates each page below that does not exist yet, with its Rank Math title and description.
 * - Replaces the content of a listed page only if its path is in $replace below (Privacy: the
 *   old text is folded into the new pattern), or if the page holds a stale saved copy of our own
 *   pattern instead of the pattern block. Any other existing page is left alone.
 * - Turns off (does not delete) Rank Math redirects that sent these paths to homepage sections,
 *   because those redirects would hide the new pages.
 * - Points WordPress's privacy page setting at /privacy/.
 * It runs once per SHARIFU_PAGES_VERSION, so later edits to the pages in the editor are kept.
 *
 * @package sharifu
 */

defined( 'ABSPATH' ) || exit;

const SHARIFU_PAGES_VERSION = '3';
const SHARIFU_SEO_VERSION = '1';

/**
 * Page list: path, title, pattern slug, SEO title, meta description.
 */
function sharifu_page_list() {
	// path, title, pattern, SEO title, meta description, focus keyword plus related keywords.
	return array(
		array( 'approach', 'Approach', 'page-approach', 'Free WordPress Website Audit: The 5 Checks, Sharifu', 'Get a free WordPress website audit. We check 5 things, then send written findings and your top 5 fixes within 5 working days. No passwords needed.', 'free website audit,wordpress website audit,website audit for small business,woocommerce audit' ),
		array( 'services', 'Services', 'page-services', 'WordPress and WooCommerce Services: Fix, Care, Rebuild', 'WordPress and WooCommerce help for US businesses: repair, speed, monthly maintenance and store builds. Fixed prices, written before we start.', 'wordpress services,woocommerce services,wordpress help for small business,wordpress support' ),
		array( 'services/fix', 'Fix', 'page-fix', 'WordPress Not Working? Fix Forms, Checkout and Hacks', 'WordPress site broken, checkout failing or form emails missing? We find the cause and fix it. Fix sprint $450, price written before we start.', 'wordpress site not working,fix woocommerce checkout,wordpress repair,hacked wordpress site' ),
		array( 'services/care', 'Speed and care', 'page-care', 'WordPress Maintenance Plans: Monthly or Quarterly', 'WordPress maintenance and speed care for business sites. Backups, safe updates and security checks. $120 a month or $250 every 3 months.', 'wordpress maintenance plan,wordpress maintenance services,wordpress speed optimization,website maintenance' ),
		array( 'services/rebuild', 'Rebuild or move', 'page-rebuild', 'New Website or Fix? WooCommerce to Shopify Moves', 'Do you need a new website or just a fix? 4 signs each way, plus store builds and WooCommerce to Shopify moves from $1,500.', 'do i need a new website,woocommerce to shopify migration,website redesign or fix,shopify store build' ),
		array( 'about', 'About', 'page-about', 'About Sharifu: WordPress and WooCommerce Developers', 'Meet Sharif and Monisha, the 2 WordPress and WooCommerce specialists behind Sharifu. Based in Doha, working with US businesses.', 'wordpress developer,woocommerce developer,wordpress specialist' ),
		array( 'contact', 'Contact', 'page-contact', 'Contact a WordPress Developer: Free Website Audit', 'Need WordPress help? Send your website link and one line about what bothers you. No passwords. We reply within 1 business day.', 'hire a wordpress developer,wordpress help,contact wordpress developer' ),
		array( 'privacy', 'Privacy policy', 'page-privacy', 'Privacy Policy, Sharifu', 'What sharifu.com collects when you use the site or the audit form, why, and how to have it removed.', '' ),
	);
}

/**
 * @param string[] $replace Paths whose existing content is replaced with the pattern.
 * @return string[] Log lines.
 */
function sharifu_setup_pages( $replace = array( 'privacy' ) ) {
	$log = array();
	foreach ( sharifu_page_list() as $p ) {
		list( $path, $title, $pattern, $seo, $desc ) = $p;
		$content  = '<!-- wp:pattern {"slug":"sharifu/' . $pattern . '"} /-->';
		$existing = get_page_by_path( $path, OBJECT, 'page' );
		if ( $existing ) {
			$has_pattern = false !== strpos( $existing->post_content, 'sharifu/' . $pattern );
			// A copy of our own pattern saved straight into the page (not the pattern block) goes stale
			// when the theme changes. Put the pattern block back. Pages with other content are kept.
			$stale_copy = ! $has_pattern && false !== strpos( $existing->post_content, 'sh-page-hero' );
			if ( $has_pattern || ( ! $stale_copy && ! in_array( $path, $replace, true ) ) ) {
				$log[] = "kept /$path/";
				continue;
			}
		}
		$parent = 0;
		if ( false !== strpos( $path, '/' ) ) {
			$parent_page = get_page_by_path( dirname( $path ), OBJECT, 'page' );
			$parent      = $parent_page ? $parent_page->ID : 0;
		}
		$args = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => basename( $path ),
			'post_parent'  => $parent,
			'post_content' => $content,
		);
		if ( $existing ) {
			$args['ID'] = $existing->ID;
			$id         = wp_update_post( wp_slash( $args ), true );
		} else {
			$id = wp_insert_post( wp_slash( $args ), true );
		}
		if ( is_wp_error( $id ) ) {
			$log[] = "error /$path/: " . $id->get_error_message();
			continue;
		}
		update_post_meta( $id, 'rank_math_title', $seo );
		update_post_meta( $id, 'rank_math_description', $desc );
		$log[] = ( $existing ? 'replaced' : 'created' ) . " /$path/ ($id)";
	}

	// SEO title, description and keywords: set once per SHARIFU_SEO_VERSION on all listed pages,
	// so later edits in Rank Math are kept until the version is raised.
	if ( get_option( 'sharifu_seo_version' ) !== SHARIFU_SEO_VERSION ) {
		foreach ( sharifu_page_list() as $p ) {
			$page = get_page_by_path( $p[0], OBJECT, 'page' );
			if ( ! $page ) {
				continue;
			}
			update_post_meta( $page->ID, 'rank_math_title', $p[3] );
			update_post_meta( $page->ID, 'rank_math_description', $p[4] );
			if ( ! empty( $p[5] ) ) {
				update_post_meta( $page->ID, 'rank_math_focus_keyword', $p[5] );
			}
			$log[] = 'seo set /' . $p[0] . '/';
		}
		update_option( 'sharifu_seo_version', SHARIFU_SEO_VERSION, false );
	}

	$privacy = get_page_by_path( 'privacy', OBJECT, 'page' );
	if ( $privacy ) {
		update_option( 'wp_page_for_privacy_policy', $privacy->ID );
	}

	// Rank Math redirects from these paths to homepage sections: set to inactive.
	global $wpdb;
	$table = $wpdb->prefix . 'rank_math_redirections';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$paths = array();
		foreach ( sharifu_page_list() as $p ) {
			$paths[] = $p[0];
		}
		$rows = $wpdb->get_results( "SELECT id, sources FROM {$table} WHERE status = 'active'" ); // phpcs:ignore WordPress.DB
		foreach ( $rows as $row ) {
			$sources = maybe_unserialize( $row->sources );
			foreach ( (array) $sources as $source ) {
				$pattern = trim( (string) ( $source['pattern'] ?? '' ), '/' );
				if ( in_array( $pattern, $paths, true ) ) {
					$wpdb->update( $table, array( 'status' => 'inactive' ), array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB
					$wpdb->delete( $wpdb->prefix . 'rank_math_redirections_cache', array( 'redirection_id' => $row->id ) ); // phpcs:ignore WordPress.DB
					$log[] = "redirect off: /$pattern/";
					break;
				}
			}
		}
	}

	flush_rewrite_rules( false );
	return $log;
}

add_action(
	'init',
	static function () {
		if ( get_option( 'sharifu_pages_version' ) === SHARIFU_PAGES_VERSION ) {
			return;
		}
		update_option( 'sharifu_pages_version', SHARIFU_PAGES_VERSION, true );
		update_option( 'sharifu_pages_log', sharifu_setup_pages(), false );
	},
	20
);
