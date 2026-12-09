/* Contact dock: pill -> corner icon -> form panel.
   Uses GSAP Flip when the page loads it, otherwise switches instantly.
   Runs on DOMContentLoaded, so deferred GSAP files have already run. */
( function () {
	function init() {
		var dock = document.querySelector( '.sh-dock:not(.is-editor):not([data-inline])' );
		if ( ! dock ) {
			return; // no dock, or "stay in place": the form just shows where it is.
		}
		var gsap = window.gsap;
		var Flip = window.Flip;
		var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var useFlip = !! ( gsap && Flip ) && ! reduce;
		if ( gsap && Flip ) {
			gsap.registerPlugin( Flip );
		}

		var panel = dock.querySelector( '.sh-dock__panel' );
		var closeBtn = dock.querySelector( '.sh-dock__close' );
		var inline = dock.querySelector( '.sh-dock__inline' );
		var openHash = dock.dataset.openHash || '';
		var openPath = ( dock.dataset.openPath || '' ).replace( /\/$/, '' );
		var triggerWrap = dock.dataset.trigger ? document.querySelector( dock.dataset.trigger ) : null;

		/* Build the floating element around the chosen button (or a new one). */
		var cta = document.createElement( 'div' );
		cta.className = 'sh-dock-cta';
		var slot = null;
		var openEl;
		if ( triggerWrap ) {
			slot = document.createElement( 'div' );
			slot.className = 'sh-dock-slot';
			var r = triggerWrap.getBoundingClientRect();
			slot.style.width = r.width + 'px';
			slot.style.height = r.height + 'px';
			triggerWrap.parentNode.insertBefore( slot, triggerWrap );
			slot.appendChild( cta );
			cta.appendChild( triggerWrap );
			openEl = triggerWrap.querySelector( 'a, button' ) || triggerWrap;
		} else {
			document.body.appendChild( cta );
			cta.classList.add( 'is-docked' );
			openEl = document.createElement( 'button' );
			openEl.type = 'button';
			openEl.className = 'wp-element-button sh-dock-cta__fallback';
			openEl.textContent = inline.textContent;
			cta.appendChild( openEl );
		}
		if ( openEl.tagName === 'A' ) {
			openEl.setAttribute( 'role', 'button' );
		}
		openEl.setAttribute( 'aria-haspopup', 'dialog' );
		openEl.setAttribute( 'aria-expanded', 'false' );
		openEl.setAttribute( 'aria-controls', panel.id );

		panel.setAttribute( 'role', 'dialog' );
		panel.setAttribute( 'aria-modal', 'true' );
		cta.appendChild( panel );
		closeBtn.hidden = false;
		inline.hidden = false;

		var scrim = document.createElement( 'div' );
		scrim.className = 'sh-dock-scrim';
		document.body.appendChild( scrim );
		dock.classList.add( 'is-ready' );

		var docked = ! slot;
		var open = false;
		var opener = openEl;
		var inerted = [];

		function apply( duration ) {
			var state = null;
			if ( useFlip ) {
				Flip.killFlipsOf( cta );
				gsap.set( cta, { clearProps: 'transform,opacity' } );
				state = Flip.getState( cta );
			}
			cta.classList.toggle( 'is-docked', docked && ! open );
			cta.classList.toggle( 'is-open', open );
			if ( state ) {
				Flip.from( state, { duration: duration, ease: 'expo.out', scale: false } );
			}
		}

		function setInert( on ) {
			if ( ! on ) {
				inerted.forEach( function ( el ) { el.inert = false; } );
				inerted = [];
				return;
			}
			var node = cta;
			while ( node && node !== document.body ) {
				Array.prototype.forEach.call( node.parentNode.children, function ( sib ) {
					if ( sib !== node && sib !== scrim && ! sib.inert && sib.tagName !== 'SCRIPT' ) {
						sib.inert = true;
						inerted.push( sib );
					}
				} );
				node = node.parentNode;
			}
		}

		function fill( values ) {
			Object.keys( values || {} ).forEach( function ( key ) {
				var field = panel.querySelector( '.prefill-' + key + ' :is(input, select, textarea)' );
				if ( field && values[ key ] ) {
					field.value = values[ key ];
				}
			} );
		}

		function openPanel( from, detail ) {
			detail = detail || {};
			fill( detail.values );
			if ( open ) {
				return;
			}
			opener = from || openEl;
			open = true;
			openEl.setAttribute( 'aria-expanded', 'true' );
			apply( 0.9 );
			setInert( true );
			scrim.classList.add( 'is-visible' );
			if ( useFlip ) {
				gsap.from( panel.querySelectorAll( '.gfield, .gform_footer' ), { y: 24, opacity: 0, stagger: 0.06, duration: 0.6, delay: 0.2, ease: 'back.out(1.7)', clearProps: 'all' } );
			}
			var target = detail.focus && panel.querySelector( '.prefill-' + detail.focus + ' :is(input, select, textarea)' );
			target = target || panel.querySelector( '.sh-dock__body :is(input:not([type=hidden]), select, textarea)' ) || closeBtn;
			if ( target ) {
				target.focus( { preventScroll: true } );
			}
		}

		function closePanel() {
			if ( ! open ) {
				return;
			}
			open = false;
			openEl.setAttribute( 'aria-expanded', 'false' );
			apply( 0.7 );
			setInert( false );
			scrim.classList.remove( 'is-visible' );
			if ( opener && opener.focus ) {
				opener.focus( { preventScroll: true } );
			}
		}

		/* Dock to the corner once the button scrolls out of view. */
		if ( slot && 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				var e = entries[ 0 ];
				var gone = ! e.isIntersecting && e.boundingClientRect.bottom < 0;
				if ( gone === docked ) {
					return;
				}
				docked = gone;
				if ( open ) {
					return;
				}
				cta.classList.toggle( 'is-docked', docked );
				if ( docked && ! reduce && cta.animate ) {
					cta.animate( [ { transform: 'scale(0)', opacity: 0 }, { transform: 'scale(1)', opacity: 1 } ], { duration: 500, easing: 'cubic-bezier(.34,1.8,.64,1)' } );
				}
			} ).observe( slot );
		}

		openEl.addEventListener( 'click', function ( e ) { e.preventDefault(); openPanel( openEl ); } );
		openEl.addEventListener( 'keydown', function ( e ) {
			if ( e.key === ' ' && openEl.tagName === 'A' ) { e.preventDefault(); openPanel( openEl ); }
		} );
		inline.addEventListener( 'click', function () { openPanel( inline ); } );
		closeBtn.addEventListener( 'click', closePanel );
		scrim.addEventListener( 'click', closePanel );
		document.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' ) { closePanel(); } } );
		document.addEventListener( 'sh-dock:open', function ( e ) { openPanel( e.detail && e.detail.opener, e.detail ); } );

		/* Links to the form section (#start on this page) or to the contact page open the panel instead.
		   The contact page stays a real page: it is what opens when scripts fail or the link is shared. */
		document.addEventListener( 'click', function ( e ) {
			var a = e.target.closest && e.target.closest( 'a[href]' );
			if ( ! a || a === openEl || panel.contains( a ) || a.host !== location.host || e.ctrlKey || e.metaKey || e.shiftKey ) {
				return;
			}
			var path = a.pathname.replace( /\/$/, '' );
			var here = path === location.pathname.replace( /\/$/, '' );
			if ( ( openHash && here && a.hash === openHash ) || ( openPath && path === openPath && ! a.hash ) ) {
				e.preventDefault();
				openPanel( a );
			}
		} );

		window.addEventListener( 'resize', function () {
			if ( slot && ! docked && ! open ) {
				slot.style.width = slot.style.height = '';
				var r2 = cta.getBoundingClientRect();
				slot.style.width = r2.width + 'px';
				slot.style.height = r2.height + 'px';
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
