<?php
/**
 * Runs the theme's page setup by hand and prints what it did.
 * The theme also runs it once on its own after deploy (see themes/sharifu/inc/setup-pages.php).
 *
 * Run: wp eval-file tools/create-pages.php
 * Replace more pages' content: SHARIFU_REPLACE=privacy,about wp eval-file tools/create-pages.php
 *
 * @package sharifu
 */

$replace = array_filter( array_map( 'trim', explode( ',', (string) ( getenv( 'SHARIFU_REPLACE' ) ?: 'privacy' ) ) ) );
foreach ( sharifu_setup_pages( $replace ) as $line ) {
	WP_CLI::log( $line );
}
