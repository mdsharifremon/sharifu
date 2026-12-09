/* Sharifu homepage motion (GSAP + ScrollTrigger). Ported from design/sharifu-home-v5.html.
   Everything works and reads fine without this file or with reduced motion on.
   Hooks are class names and block styles, so duplicated sections keep working. */
( function () {
	var gsap = window.gsap;
	var ST = window.ScrollTrigger;
	if ( ! gsap || ! ST || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}
	gsap.registerPlugin( ST );
	document.documentElement.classList.add( 'has-motion' );

	var $ = function ( s, c ) { return ( c || document ).querySelector( s ); };
	var $$ = function ( s, c ) { return Array.prototype.slice.call( ( c || document ).querySelectorAll( s ) ); };
	var mm = gsap.matchMedia();
	var DESKTOP = '(min-width: 60.01rem)';
	var PIN = '(min-width: 56.25rem) and (min-height: 36rem)';

	/* Split text nodes into one span per character, keeping inline tags like <strong>. */
	function splitChars( root, cls, inline ) {
		var out = [];
		$$( '*', root ).concat( [ root ] ).forEach( function ( el ) {
			Array.prototype.slice.call( el.childNodes ).forEach( function ( node ) {
				if ( node.nodeType !== 3 || ! node.textContent.trim() && ! inline ) {
					return;
				}
				var frag = document.createDocumentFragment();
				node.textContent.split( '' ).forEach( function ( ch ) {
					var s = document.createElement( 'span' );
					s.className = cls;
					s.textContent = ch;
					s.setAttribute( 'aria-hidden', 'true' );
					if ( inline ) { s.style.display = 'inline-block'; s.style.whiteSpace = 'pre'; }
					frag.appendChild( s );
					out.push( s );
				} );
				el.replaceChild( frag, node );
			} );
		} );
		return out;
	}

	/* ---------- hero ---------- */
	var hero = $( '.sh-hero' );
	var title = $( '.sh-hero__title' );
	if ( hero && title ) {
		title.setAttribute( 'aria-label', title.textContent );
		// Wrap each line (split at <br>) so it can slide up from behind a mask.
		var parts = title.innerHTML.split( /<br\s*\/?>/i );
		title.innerHTML = parts.map( function ( p ) { return '<span class="sh-line" aria-hidden="true"><span>' + p + '</span></span>'; } ).join( '' );
	}

	mm.add( DESKTOP, function () {
		if ( ! hero ) {
			return;
		}
		var eyebrow = $( '.sh-hero__tag .is-style-eyebrow', hero );
		var letters = [];
		if ( eyebrow ) {
			eyebrow.setAttribute( 'aria-label', eyebrow.textContent );
			letters = splitChars( eyebrow, 'sh-wave', true );
		}
		var tl = gsap.timeline( { defaults: { ease: 'power4.out' } } )
			.from( '.sh-hero__icon', { scale: 0.4, rotation: -25, opacity: 0, duration: 0.9, ease: 'back.out(2.5)', clearProps: 'all' }, 0.1 )
			.from( letters, { x: 60, y: 6, opacity: 0, duration: 1, ease: 'back.out(2.2)', stagger: 0.025, clearProps: 'transform,opacity' }, 0.15 )
			.from( '.sh-hero__title .sh-line > span', { yPercent: 112, duration: 1.1, stagger: 0.12, clearProps: 'transform' }, 0.25 )
			.from( '.sh-hero .sh-lead, .sh-assure', { y: 30, opacity: 0, duration: 1, clearProps: 'all' }, 0.6 )
			.from( '.sh-actions', { opacity: 0, duration: 0.7, clearProps: 'opacity' }, 0.75 ) // opacity only: a transform would break the fixed contact button
			.from( '.sh-hero .sh-assess', { y: 40, opacity: 0, duration: 1, clearProps: 'all' }, 0.45 )
			.from( '.sh-hero .sh-assess__item', { x: -24, opacity: 0, duration: 0.6, stagger: 0.28, clearProps: 'all' }, 0.9 )
			.from( '.sh-hero .sh-assess__item svg', { scale: 0, rotation: -60, duration: 0.5, stagger: 0.28, ease: 'back.out(2.5)', transformOrigin: '50% 50%', clearProps: 'all' }, 1.0 );
		score( tl, 2.4 );

		// Headline letters light up as the cursor passes.
		if ( window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
			var chars = [];
			$$( '.sh-line > span', title ).forEach( function ( line ) { chars = chars.concat( splitChars( line, 'sh-hc', false ) ); } );
			title.addEventListener( 'mouseover', function ( e ) {
				if ( ! e.target.classList.contains( 'sh-hc' ) ) {
					return;
				}
				gsap.fromTo( e.target, { color: '#2450E6' }, { color: getComputedStyle( e.target.parentNode ).color, duration: 1.2, ease: 'power2.out', overwrite: true, clearProps: 'color' } );
			} );
		}
	} );
	// Phones and tablets: text is never hidden (keeps LCP fast); only the score counts up.
	mm.add( '(max-width: 60rem)', function () {
		var card = $( '.sh-hero .sh-assess' );
		if ( card ) {
			score( gsap.timeline( { scrollTrigger: { trigger: card, start: 'top 85%', once: true } } ), 0 );
		}
	} );

	function score( tl, at ) {
		var now = $( '.sh-hero .sh-assess__now b' );
		var arrow = $( '.sh-hero .sh-assess__arrow' );
		if ( arrow ) {
			tl.fromTo( arrow, { strokeDasharray: 1, strokeDashoffset: 1 }, { strokeDashoffset: 0, duration: 0.7, ease: 'power2.inOut' }, at );
		}
		if ( now && ! isNaN( parseFloat( now.dataset.from ) ) ) {
			tl.fromTo( now, { textContent: parseFloat( now.dataset.from ) }, { textContent: parseFloat( now.textContent ), snap: { textContent: 1 }, duration: 1.2, ease: 'power2.out' }, at + 0.1 );
		}
	}

	/* ---------- counters: read the number that is on the page ---------- */
	// Only the first text node (the digits) changes, so a bold "+" after it keeps its style.
	$$( '.is-style-counter' ).forEach( function ( el ) {
		var node = el.firstChild;
		var m = node && node.nodeType === 3 ? node.textContent.match( /^(\s*)(\d[\d,]*)(.*)$/ ) : null;
		var end = m ? parseInt( m[ 2 ].replace( /,/g, '' ), 10 ) : 0;
		if ( ! end ) {
			return;
		}
		var obj = { v: 0 };
		gsap.to( obj, {
			v: end, duration: 1.6, ease: 'power2.out',
			scrollTrigger: { trigger: el, start: 'top 90%', once: true },
			onUpdate: function () { node.textContent = m[ 1 ] + Math.round( obj.v ).toLocaleString( 'en-US' ) + m[ 3 ]; }
		} );
	} );

	/* ---------- the standard: each row lights up and its line draws as you read down ---------- */
	$$( '.sh-std__row' ).forEach( function ( row ) {
		var range = { trigger: row, start: 'top 88%', end: 'top 52%', scrub: true };
		gsap.fromTo( row.children, { opacity: 0.22 }, { opacity: 1, ease: 'none', scrollTrigger: range } );
		gsap.fromTo( row, { '--draw': 0 }, { '--draw': 1, ease: 'none', scrollTrigger: range } );
	} );

	/* ---------- FAQ: answers open and close with a smooth height (core accordion) ----------
	   Core toggles the panel's hidden attribute; we animate the height around that. */
	$$( '.sh-faq .wp-block-accordion-panel' ).forEach( function ( panel ) {
		var last = 0;
		new MutationObserver( function () {
			if ( panel.hasAttribute( 'hidden' ) ) {
				// Keep it painted while it closes, then let core's hidden take over.
				gsap.fromTo( panel, { height: last || panel.scrollHeight, contentVisibility: 'visible' }, { height: 0, duration: 0.7, ease: 'expo.out', overwrite: true, clearProps: 'height,contentVisibility' } );
			} else {
				gsap.fromTo( panel, { height: 0 }, { height: 'auto', duration: 0.8, ease: 'expo.out', overwrite: true, onComplete: function () { last = panel.offsetHeight; }, clearProps: 'height' } );
				last = panel.scrollHeight;
			}
		} ).observe( panel, { attributes: true, attributeFilter: [ 'hidden' ] } );
	} );

	/* ---------- 5 fundamentals: ConvyLab "Our approach" ----------
	   One segment per gap draws as you scroll from one number to the next (scrub).
	   When a segment reaches its number, that step lights up. One movement at a time. */
	$$( '.sh-path' ).forEach( function ( wrap ) {
		var steps = $$( '.is-style-path-step', wrap );
		if ( steps.length < 2 ) {
			return;
		}
		wrap.classList.add( 'is-animated' );
		var lit = [];
		var triggers = [];
		function light( i, on ) {
			if ( lit[ i ] !== on ) {
				lit[ i ] = on;
				steps[ i ].classList.toggle( 'is-lit', on );
			}
		}
		function bind() {
			triggers.forEach( function ( t ) { t.kill(); } );
			triggers = [];
			$$( '.sh-path__draw', wrap ).forEach( function ( line, i ) {
				if ( ! steps[ i + 1 ] ) {
					return;
				}
				triggers.push( ST.create( {
					trigger: $( '.sh-step__node', steps[ i ] ), start: 'center 62%',
					endTrigger: $( '.sh-step__node', steps[ i + 1 ] ), end: 'center 62%',
					scrub: 0.6,
					animation: gsap.fromTo( line, { strokeDashoffset: 1 }, { strokeDashoffset: 0, ease: 'none' } ),
					onUpdate: function ( self ) { light( i + 1, self.progress > 0.97 ); }
				} ) );
			} );
			triggers.push( ST.create( {
				trigger: steps[ 0 ], start: 'top 75%',
				onEnter: function () { light( 0, true ); },
				onLeaveBack: function () { light( 0, false ); }
			} ) );
		}
		bind();
		wrap.addEventListener( 'sh-path:layout', function () { bind(); ST.refresh(); } );
	} );

	/* ---------- how: pinned steps on desktop ---------- */
	var how = $( '.sh-how' );
	var icons = ( window.sharifuMotion && window.sharifuMotion.icons ) || {};
	mm.add( PIN, function () {
		var list = how && $( '.sh-how__list', how );
		var rows = list ? $$( '.sh-how__step', list ) : [];
		if ( rows.length !== 4 ) {
			return;
		}
		var kids = Array.prototype.slice.call( how.children );
		var track = document.createElement( 'div' );
		track.className = 'sh-how__track';
		var sticky = document.createElement( 'div' );
		sticky.className = 'sh-how__sticky';
		var grid = document.createElement( 'div' );
		grid.className = 'sh-how__grid';
		kids.forEach( function ( k ) { if ( k !== list ) { sticky.appendChild( k ); } } );
		list.parentNode.insertBefore( track, list );
		grid.appendChild( list );
		var stage = document.createElement( 'div' );
		stage.className = 'sh-how__stage';
		stage.setAttribute( 'aria-hidden', 'true' );
		stage.innerHTML = '<div class="sh-how__strip">' + ( icons.stage || [] ).map( function ( src ) { return '<img src="' + src + '" alt="" width="320" height="300" loading="lazy">'; } ).join( '' ) + '</div>';
		grid.appendChild( stage );
		sticky.appendChild( grid );
		track.appendChild( sticky );
		how.appendChild( track );

		var marker = document.createElement( 'div' );
		marker.className = 'sh-how__marker';
		marker.setAttribute( 'aria-hidden', 'true' );
		marker.innerHTML = ( icons.marker || [] ).map( function ( src ) { return '<i style="--icon:url(' + src + ')"></i>'; } ).join( '' );
		list.appendChild( marker );
		var marks = $$( 'i', marker );
		var strip = $( '.sh-how__strip', stage );
		how.classList.add( 'is-pinned' );

		var current = -1;
		function markerY( i ) {
			var h3 = $( 'h3', rows[ i ] );
			return h3.getBoundingClientRect().top - list.getBoundingClientRect().top + ( h3.offsetHeight - marker.offsetHeight ) / 2;
		}
		function go( i, instant ) {
			if ( i === current ) {
				return;
			}
			current = i;
			var d = instant ? 0 : 1.1;
			rows.forEach( function ( row, k ) {
				row.classList.toggle( 'is-active', k === i );
				gsap.to( row, { x: k === i ? 24 : 0, duration: d, ease: 'expo.out', overwrite: true } );
			} );
			gsap.to( marker, { y: markerY( i ), duration: d, ease: 'expo.out', overwrite: true } );
			gsap.to( strip, { yPercent: -25 * i, duration: d, ease: 'power3.inOut', overwrite: true } );
			marks.forEach( function ( m, k ) { gsap.to( m, { opacity: k === i ? 1 : 0, duration: instant ? 0 : 0.5, overwrite: true } ); } );
		}
		go( 0, true );
		var st = ST.create( { trigger: track, start: 'top top', end: 'bottom bottom', onUpdate: function ( self ) { go( Math.min( 3, Math.floor( self.progress * 4 ) ) ); } } );
		function onRefresh() { gsap.set( marker, { y: markerY( Math.max( current, 0 ) ) } ); }
		ST.addEventListener( 'refresh', onRefresh );
		return function () {
			st.kill();
			ST.removeEventListener( 'refresh', onRefresh );
			rows.forEach( function ( r ) { r.classList.remove( 'is-active' ); gsap.set( r, { clearProps: 'all' } ); } );
			marker.remove();
			Array.prototype.slice.call( sticky.children ).forEach( function ( k ) { if ( k !== grid ) { how.insertBefore( k, track ); } } );
			how.insertBefore( list, track );
			track.remove();
			how.classList.remove( 'is-pinned' );
		};
	} );

	/* ---------- services: cards rise together ---------- */
	var cards = $$( '.sh-offer, .sh-cards > .is-style-card, .sh-page-offer' );
	if ( cards.length ) {
		gsap.set( cards, { y: 60, opacity: 0 } );
		ST.batch( cards, { start: 'top 88%', once: true, onEnter: function ( batch ) {
			gsap.to( batch, { y: 0, opacity: 1, duration: 1.2, ease: 'expo.out', stagger: 0.15, clearProps: 'opacity,transform' } );
		} } );
	}

	/* ---------- work: cards stack, shrink and darken ---------- */
	mm.add( PIN, function () {
		var stack = $( '.sh-cases' );
		var items = stack ? $$( ':scope > .sh-case', stack ) : [];
		if ( items.length < 2 ) {
			return;
		}
		stack.classList.add( 'is-stacked' );
		stack.style.setProperty( '--n', items.length );
		items.forEach( function ( item, i ) { item.style.setProperty( '--i', i ); } );
		var tweens = [];
		items.forEach( function ( item, i ) {
			function range() {
				return { trigger: item, start: 'top bottom', end: function () { return 'top ' + parseFloat( getComputedStyle( item ).top ) + 'px'; }, scrub: true, invalidateOnRefresh: true };
			}
			var photo = $( '.sh-browser__view img', item );
			if ( photo ) {
				tweens.push( gsap.fromTo( photo, { scale: 1.25 }, { scale: 1, transformOrigin: '50% 0%', ease: 'none', scrollTrigger: range() } ) );
			}
			for ( var k = 0; k < i; k++ ) {
				var depth = i - k;
				tweens.push( gsap.fromTo( items[ k ], { scale: 1 - 0.03 * ( depth - 1 ), '--veil': 0.12 * ( depth - 1 ) }, { scale: 1 - 0.03 * depth, '--veil': 0.12 * depth, ease: 'none', immediateRender: false, scrollTrigger: range() } ) );
			}
		} );
		return function () {
			stack.classList.remove( 'is-stacked' );
			items.forEach( function ( item ) { gsap.set( item, { clearProps: 'all' } ); item.style.removeProperty( '--i' ); } );
		};
	} );

	/* ---------- inner pages: hero lines rise from a mask, then the rest follows ---------- */
	var pageHero = $( '.sh-page-hero' );
	var pageTitle = pageHero && $( '.sh-page-hero__title', pageHero );
	if ( pageTitle ) {
		pageTitle.setAttribute( 'aria-label', pageTitle.textContent );
		// One masked line for the plain part, one for the <strong> part.
		var strong = $( 'strong', pageTitle );
		var lead = strong ? pageTitle.innerHTML.slice( 0, pageTitle.innerHTML.indexOf( '<strong' ) ).trim() : pageTitle.innerHTML;
		var lines = pageTitle.classList.contains( 'sh-page-hero__title--one' ) ? [ pageTitle.innerHTML ] : strong ? [ lead, strong.outerHTML ] : [ lead ];
		pageTitle.innerHTML = lines.filter( Boolean ).map( function ( l ) { return '<span class="sh-line" aria-hidden="true"><span>' + l + '</span></span>'; } ).join( ' ' );
		var heroBox = $( '.sh-page-hero__inner', pageHero ) || $( '.sh-prose', pageHero ) || pageHero;
		var after = $$( ':scope > :not(.sh-page-hero__title)', heroBox ).slice( 0, 6 ).concat( $$( '.sh-tell__card', pageHero ) );
		var tl = gsap.timeline( { defaults: { ease: 'expo.out' } } )
			.from( $$( '.sh-line > span', pageTitle ), { yPercent: 110, duration: 1.2, stagger: 0.12, clearProps: 'all' }, 0.1 );
		if ( after.length ) {
			tl.from( after, { y: 30, opacity: 0, duration: 1, stagger: 0.08, clearProps: 'all' }, 0.45 );
		}
	}

	/* ---------- inner pages: two column sections slide in ---------- */
	$$( '.sh-split' ).forEach( function ( split ) {
		var parts = $$( ':scope > *', split );
		gsap.from( parts, { y: 50, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.15, clearProps: 'all', scrollTrigger: { trigger: split, start: 'top 82%', once: true } } );
		var rows = $$( '.sh-split__body li, .sh-before-after tbody tr', split );
		if ( rows.length ) {
			gsap.from( rows, { x: -20, opacity: 0, duration: 0.7, ease: 'power3.out', stagger: 0.07, clearProps: 'all', scrollTrigger: { trigger: split, start: 'top 70%', once: true } } );
		}
	} );
	$$( '.sh-band' ).forEach( function ( band ) {
		gsap.from( $$( ':scope > *', band ), { y: 40, opacity: 0, duration: 1.1, ease: 'expo.out', stagger: 0.12, clearProps: 'all', scrollTrigger: { trigger: band, start: 'top 80%', once: true } } );
	} );

	/* ---------- footer wordmark rises ---------- */
	var word = $( '.site-footer .is-style-wordmark' );
	if ( word ) {
		gsap.from( word, { yPercent: 45, ease: 'none', scrollTrigger: { trigger: '.site-footer', start: 'top bottom', end: 'bottom bottom', scrub: true } } );
	}

	document.fonts.ready.then( function () { ST.sort(); ST.refresh(); } );
} )();
