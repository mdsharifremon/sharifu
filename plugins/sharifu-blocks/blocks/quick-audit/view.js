/* Quick audit: hand the values to a Contact dock on the page instead of reloading.
   Without a dock (or without JS) the form submits as GET, and Gravity Forms can
   prefill its fields from ?website=&email= (dynamic population). */
( function () {
	document.querySelectorAll( 'form.sh-quick' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			if ( ! document.querySelector( '.sh-dock.is-ready' ) ) {
				return;
			}
			e.preventDefault();
			var values = {};
			new FormData( form ).forEach( function ( v, k ) { values[ k ] = v; } );
			document.dispatchEvent( new CustomEvent( 'sh-dock:open', {
				detail: { values: values, opener: form.querySelector( 'button' ), focus: 'name' }
			} ) );
		} );
	} );
} )();
