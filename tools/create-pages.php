<?php
/**
 * Creates the inner pages and their SEO titles. Safe to run more than once.
 *
 * Each page's content is one pattern block, so the design lives in the theme files
 * and updating the theme updates the pages. Nothing else in the database is touched.
 *
 * Run: wp eval-file tools/create-pages.php
 * An existing page with the same path is left alone and reported, unless its path is
 * listed in SHARIFU_REPLACE, e.g.  SHARIFU_REPLACE=about,contact wp eval-file tools/create-pages.php
 *
 * @package sharifu
 */

$replace = array_filter( array_map( 'trim', explode( ',', (string) getenv( 'SHARIFU_REPLACE' ) ) ) );

$pages = array(
	array( 'path' => 'approach', 'title' => 'Approach', 'pattern' => 'page-approach',
		'seo' => 'The 5 Checks: How We Diagnose a WordPress Site, Sharifu',
		'desc' => '5 checks before we recommend anything. See what we look at, what you get, and what we need from you. No passwords for a first look.' ),
	array( 'path' => 'services', 'title' => 'Services', 'pattern' => 'page-services',
		'seo' => 'WordPress Fix, Speed, Care and Rebuild Services, Sharifu',
		'desc' => 'Start from what you are seeing: something broken, a slow site, lost inquiries, or a rebuild question. Every job starts with a diagnosis.' ),
	array( 'path' => 'services/fix', 'title' => 'Fix', 'pattern' => 'page-fix',
		'seo' => 'WordPress and WooCommerce Repair: Forms, Checkout, Hacks',
		'desc' => 'Broken forms, failing checkout, update damage or a hacked site. We find the real cause, fix it, and show you what it was.' ),
	array( 'path' => 'services/care', 'title' => 'Speed and monthly care', 'pattern' => 'page-care',
		'seo' => 'WordPress Speed and Monthly Maintenance for Business Sites',
		'desc' => 'Safe updates, backups, steady speed, problems caught early. One team looking after your WordPress or WooCommerce site.' ),
	array( 'path' => 'about', 'title' => 'About', 'pattern' => 'page-about',
		'seo' => 'About Sharifu: WordPress and WooCommerce Specialists',
		'desc' => '2 people from first look to final fix. Based in Doha, working with business owners across the US.' ),
	array( 'path' => 'contact', 'title' => 'Contact', 'pattern' => 'page-contact',
		'seo' => 'Contact Sharifu: Get a Free Website Audit',
		'desc' => 'Send your website link and one line about what bothers you. No passwords. We reply within 1 business day.' ),
	array( 'path' => 'privacy', 'title' => 'Privacy policy', 'pattern' => 'page-privacy',
		'seo' => 'Privacy Policy, Sharifu',
		'desc' => 'What sharifu.com collects when you use the site or the audit form, why, and how to ask us to delete it.' ),
);

foreach ( $pages as $p ) {
	$content  = '<!-- wp:pattern {"slug":"sharifu/' . $p['pattern'] . '"} /-->';
	$existing = get_page_by_path( $p['path'], OBJECT, 'page' );
	$parent   = 0;
	if ( false !== strpos( $p['path'], '/' ) ) {
		$parent_page = get_page_by_path( dirname( $p['path'] ), OBJECT, 'page' );
		$parent      = $parent_page ? $parent_page->ID : 0;
	}
	if ( $existing && ! in_array( $p['path'], $replace, true ) ) {
		WP_CLI::warning( "/{$p['path']}/ exists (ID {$existing->ID}), left alone. Add it to SHARIFU_REPLACE to replace its content." );
		continue;
	}
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $p['title'],
		'post_name'    => basename( $p['path'] ),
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
		WP_CLI::error( $id->get_error_message(), false );
		continue;
	}
	update_post_meta( $id, 'rank_math_title', $p['seo'] );
	update_post_meta( $id, 'rank_math_description', $p['desc'] );
	WP_CLI::success( ( $existing ? 'Updated' : 'Created' ) . " /{$p['path']}/ (ID $id)" );
}

// WordPress's own privacy page setting points at the new page.
$privacy = get_page_by_path( 'privacy', OBJECT, 'page' );
if ( $privacy ) {
	update_option( 'wp_page_for_privacy_policy', $privacy->ID );
}
