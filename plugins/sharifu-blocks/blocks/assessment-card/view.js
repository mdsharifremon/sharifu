/* Assessment card: switch the item texts between the two audiences. No dependencies. */
( function () {
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	document.querySelectorAll( '.sh-assess' ).forEach( function ( card ) {
		var buttons = card.querySelectorAll( '.sh-assess__switch button' );
		buttons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				if ( button.getAttribute( 'aria-pressed' ) === 'true' ) {
					return;
				}
				buttons.forEach( function ( b ) { b.setAttribute( 'aria-pressed', String( b === button ) ); } );
				card.querySelectorAll( '.sh-assess__item span[data-a]' ).forEach( function ( span, i ) {
					span.textContent = span.getAttribute( 'data-' + button.dataset.kind );
					if ( ! reduce && span.animate ) {
						span.animate(
							[ { opacity: 0, transform: 'translateX(-10px)' }, { opacity: 1, transform: 'none' } ],
							{ duration: 450, delay: i * 50, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' }
						);
					}
				} );
			} );
		} );
	} );
} )();
