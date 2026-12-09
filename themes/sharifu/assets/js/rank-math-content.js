/* Feeds the rendered pattern content to Rank Math's analysis (see inc/seo-editor.php). */
( function () {
	if ( ! window.wp || ! wp.hooks || ! window.sharifuSeoContent ) {
		return;
	}
	wp.hooks.addFilter( 'rank_math_content', 'sharifu/seo-content', function ( content ) {
		return window.sharifuSeoContent || content;
	} );
}() );
