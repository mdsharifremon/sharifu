<?php
/**
 * Structured data for the inner pages.
 *
 * The site wide Organization schema comes from elsewhere (Rank Math and the site's mu-plugin),
 * so this file only adds what is page specific and points back to it by @id:
 * - BreadcrumbList on every inner page (skipped when Rank Math breadcrumbs are on, because Rank Math adds its own)
 * - Service on the service pages
 * - FAQPage from the visible accordion (same text as on the page)
 * - Person (Sharif and Monisha) and ProfessionalService on About
 *
 * Turn it off with: add_filter( 'sharifu_page_schema', '__return_false' );
 *
 * @package sharifu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page path => what the page is. Paths are the page URIs (parent/child).
 */
function sharifu_schema_pages() {
	return array(
		'services/fix'  => array(
			'type'  => 'Service',
			'name'  => 'WordPress and WooCommerce repair',
			'desc'  => 'We find the real cause of broken forms, failing checkouts, update damage and hacked sites, fix it, and show you what it was.',
			'offer' => array( 'price' => '450', 'desc' => 'Fix and speed sprint: 1 website, up to 8 developer hours, before and after report.' ),
		),
		'services/care' => array(
			'type'  => 'Service',
			'name'  => 'WordPress maintenance and speed care',
			'desc'  => 'Safe updates, backups, steady speed and problems caught early, for WordPress and WooCommerce sites.',
			'offer' => array( 'price' => '120', 'desc' => 'Monthly care: 1 website, updates and backups every month, up to 2 hours of work each month.', 'unit' => 'MON' ),
			'more'  => array( array( 'price' => '250', 'desc' => 'Quarterly care: 1 website, updates and backups every 3 months, up to 2 hours of work each quarter.', 'unit' => 'QAN' ) ),
		),
		'services/rebuild' => array(
			'type'  => 'Service',
			'name'  => 'Store build or Shopify move',
			'desc'  => 'A new WooCommerce or Shopify store, or a move to Shopify, when the 5 checks show a fix would cost more in the long run.',
			'offer' => array( 'price' => '1500', 'desc' => 'Store build or Shopify move: 1 store, up to 3 page templates, up to 50 products.' ),
		),
	);
}

add_action(
	'wp_head',
	static function () {
		if ( ! is_page() || is_front_page() || ! apply_filters( 'sharifu_page_schema', true ) ) {
			return;
		}
		$post  = get_queried_object();
		$uri   = get_page_uri( $post );
		$home  = home_url( '/' );
		$org   = array( '@id' => $home . '#organization' );
		$url   = get_permalink( $post );
		$graph = array();

		// Breadcrumbs: Home > (parent) > page.
		$rank_math_crumbs = class_exists( '\RankMath\Helper' ) && \RankMath\Helper::get_settings( 'general.breadcrumbs' );
		if ( ! $rank_math_crumbs ) {
			$items = array( array( 'name' => 'Home', 'url' => $home ) );
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
				$items[] = array( 'name' => get_the_title( $ancestor ), 'url' => get_permalink( $ancestor ) );
			}
			$items[] = array( 'name' => get_the_title( $post ), 'url' => $url );
			$list    = array();
			foreach ( $items as $i => $item ) {
				$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => wp_strip_all_tags( $item['name'] ), 'item' => $item['url'] );
			}
			$graph[] = array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $list );
		}

		$pages = sharifu_schema_pages();
		if ( isset( $pages[ $uri ] ) ) {
			$s      = $pages[ $uri ];
			$offers = array();
			foreach ( array_merge( array( $s['offer'] ), $s['more'] ?? array() ) as $o ) {
				$offer = array(
					'@type'         => 'Offer',
					'price'         => $o['price'],
					'priceCurrency' => 'USD',
					'description'   => $o['desc'],
				);
				if ( ! empty( $o['unit'] ) ) {
					$offer['priceSpecification'] = array(
						'@type'         => 'UnitPriceSpecification',
						'price'         => $o['price'],
						'priceCurrency' => 'USD',
						'unitCode'      => $o['unit'],
					);
				}
				$offers[] = $offer;
			}
			$offer = 1 === count( $offers ) ? $offers[0] : $offers;
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $url . '#service',
				'name'        => $s['name'],
				'description' => $s['desc'],
				'url'         => $url,
				'serviceType' => $s['name'],
				'provider'    => $org,
				'areaServed'  => array( '@type' => 'Country', 'name' => 'United States' ),
				'offers'      => $offer,
			);
		}

		if ( 'about' === $uri ) {
			$graph[] = array(
				'@type'    => 'Person',
				'@id'      => $home . '#sharif',
				'name'     => 'Sharif',
				'jobTitle' => 'Founder',
				'knowsAbout' => array( 'WordPress', 'WooCommerce', 'Technical SEO', 'AI automation' ),
				'worksFor' => $org,
				'url'      => $url,
			);
			$graph[] = array(
				'@type'    => 'Person',
				'@id'      => $home . '#monisha',
				'name'     => 'Monisha',
				'jobTitle' => 'Co-founder',
				'knowsAbout' => array( 'Sales', 'Marketing', 'Content' ),
				'worksFor' => $org,
				'url'      => $url,
			);
			$graph[] = array(
				'@type'       => 'ProfessionalService',
				'@id'         => $home . '#organization',
				'name'        => 'Sharifu',
				'url'         => $home,
				'description' => 'Diagnosis, fixes, care and builds for WordPress and WooCommerce websites of US online stores and service businesses.',
				'email'       => 'hello@sharifu.com',
				'areaServed'  => array( '@type' => 'Country', 'name' => 'United States' ),
				'founder'     => array( '@id' => $home . '#sharif' ),
				'employee'    => array( array( '@id' => $home . '#sharif' ), array( '@id' => $home . '#monisha' ) ),
			);
		}

		// FAQPage from the visible accordion on the page (questions and answers are the same text people read).
		$html = do_blocks( $post->post_content );
		if ( preg_match_all( '#wp-block-accordion-heading__toggle-title">(.*?)</span>.*?<div[^>]*class="wp-block-accordion-panel[^"]*"[^>]*>(.*?)</div>#s', $html, $m, PREG_SET_ORDER ) ) {
			$faq = array();
			foreach ( $m as $qa ) {
				$faq[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $qa[1] ),
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( wp_strip_all_tags( $qa[2] ) ) ),
				);
			}
			if ( $faq ) {
				$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $faq, 'isPartOf' => array( '@id' => $url . '#webpage' ) );
			}
		}

		if ( ! $graph ) {
			return;
		}
		printf(
			"<script type=\"application/ld+json\">%s</script>\n",
			wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		);
	},
	30
);

/**
 * Rank Math marks pages as Article by default. Our pages are not articles:
 * drop that node on pages so WebPage (plus the Service and Person nodes above) describe them.
 */
add_filter(
	'rank_math/json_ld',
	static function ( $data ) {
		if ( is_page() && is_array( $data ) ) {
			foreach ( $data as $key => $node ) {
				if ( is_array( $node ) && isset( $node['@type'] ) && in_array( $node['@type'], array( 'Article', 'BlogPosting', 'NewsArticle' ), true ) ) {
					unset( $data[ $key ] );
				}
			}
		}
		return $data;
	},
	99
);
