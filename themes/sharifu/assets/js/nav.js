/* Mobile menu helpers.
   1. The menu opens right under the bar: --sh-bar-bottom is the bar's real bottom edge
      (the admin bar scrolls away on phones, so a fixed offset leaves a gap).
   2. The menu icon is one toggle: tapping it while the menu is open closes it.
   3. Tapping the dim area or a link closes it (homepage section links stay on the page). */
( function () {
	var root = document.documentElement;
	function measure() {
		var bar = document.querySelector( ".site-header" );
		if ( bar ) root.style.setProperty( "--sh-bar-bottom", Math.round( bar.getBoundingClientRect().bottom ) + "px" );
	}
	function closeMenu( open ) {
		var close = open && open.querySelector( ".wp-block-navigation__responsive-container-close" );
		if ( close ) close.click();
	}
	measure();
	window.addEventListener( "resize", measure, { passive: true } );
	window.addEventListener( "scroll", measure, { passive: true } );

	document.addEventListener( "click", function ( e ) {
		var t = e.target;
		if ( ! t.closest ) return;
		var toggle = t.closest( ".wp-block-navigation__responsive-container-open" );
		if ( toggle ) {
			var nav = toggle.closest( ".wp-block-navigation" );
			var openMenu = nav && nav.querySelector( ".wp-block-navigation__responsive-container.is-menu-open" );
			if ( openMenu ) {
				e.preventDefault();
				e.stopPropagation();
				closeMenu( openMenu );
			} else {
				measure();
			}
			return;
		}
		var open = t.closest( ".wp-block-navigation__responsive-container.is-menu-open" );
		if ( ! open ) return;
		var isDim = t === open || t.classList.contains( "wp-block-navigation__responsive-close" ) || t.classList.contains( "wp-block-navigation__responsive-dialog" );
		if ( isDim || t.closest( "a[href]" ) ) closeMenu( open );
	}, true );
} )();
