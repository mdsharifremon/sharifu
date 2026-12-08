/* Sharifu: line that joins the step numbers in a .sh-path group.
   Layout from ConvyLab "Our approach": one curve per gap, from the bottom of each
   number to the top of the next. Each gap gets its own dotted base and its own
   draw path (.sh-path__draw), so motion.js can draw them one after another. */
( function () {
	var NS = 'http://www.w3.org/2000/svg';

	function build( wrap ) {
		var svg = document.createElementNS( NS, 'svg' );
		svg.setAttribute( 'class', 'sh-path__svg' );
		svg.setAttribute( 'aria-hidden', 'true' );
		wrap.append( svg );

		function layout() {
			var box = wrap.getBoundingClientRect();
			var nodes = wrap.querySelectorAll( '.sh-step__node' );
			// Keep how much of each segment is drawn across a redraw.
			var old = Array.prototype.map.call( svg.querySelectorAll( '.sh-path__draw' ), function ( p ) { return p.style.strokeDashoffset; } );
			svg.textContent = '';
			for ( var i = 0; i < nodes.length - 1; i++ ) {
				var a = nodes[ i ].getBoundingClientRect();
				var b = nodes[ i + 1 ].getBoundingClientRect();
				var ax = a.left + a.width / 2 - box.left;
				var ay = a.bottom - box.top;
				var bx = b.left + b.width / 2 - box.left;
				var by = b.top - box.top;
				var mid = ( ay + by ) / 2;
				var d = 'M' + ax + ' ' + ay + 'C' + ax + ' ' + mid + ' ' + bx + ' ' + mid + ' ' + bx + ' ' + by;
				var base = document.createElementNS( NS, 'path' );
				base.setAttribute( 'class', 'sh-path__base' );
				base.setAttribute( 'd', d );
				var draw = document.createElementNS( NS, 'path' );
				draw.setAttribute( 'class', 'sh-path__draw' );
				draw.setAttribute( 'd', d );
				draw.setAttribute( 'pathLength', '1' );
				draw.style.strokeDasharray = '1';
				draw.style.strokeDashoffset = old[ i ] || '1';
				svg.append( base, draw );
			}
			svg.setAttribute( 'viewBox', '0 0 ' + box.width + ' ' + box.height );
			wrap.dispatchEvent( new CustomEvent( 'sh-path:layout' ) );
		}

		layout();
		var timer;
		new ResizeObserver( function () {
			clearTimeout( timer );
			timer = setTimeout( layout, 150 );
		} ).observe( wrap );
	}

	document.querySelectorAll( '.sh-path' ).forEach( build );
} )();
