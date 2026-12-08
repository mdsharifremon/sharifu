/* Sharifu: dotted line that joins the step numbers in a .sh-path group.
   Layout from ConvyLab "Our approach": one curve from the bottom of each number
   to the top of the next. Phase 3 adds the scroll-drawn line on .sh-path__draw. */
( function () {
	var NS = 'http://www.w3.org/2000/svg';

	function build( wrap ) {
		var svg = document.createElementNS( NS, 'svg' );
		svg.setAttribute( 'class', 'sh-path__svg' );
		svg.setAttribute( 'aria-hidden', 'true' );
		var base = document.createElementNS( NS, 'path' );
		base.setAttribute( 'class', 'sh-path__base' );
		var draw = document.createElementNS( NS, 'path' );
		draw.setAttribute( 'class', 'sh-path__draw' );
		draw.setAttribute( 'pathLength', '1' );
		draw.style.strokeDasharray = '1';
		draw.style.strokeDashoffset = '1';
		svg.append( base, draw );
		wrap.append( svg );

		function layout() {
			var box = wrap.getBoundingClientRect();
			var nodes = wrap.querySelectorAll( '.sh-step__node' );
			var d = '';
			for ( var i = 0; i < nodes.length - 1; i++ ) {
				var a = nodes[ i ].getBoundingClientRect();
				var b = nodes[ i + 1 ].getBoundingClientRect();
				var ax = a.left + a.width / 2 - box.left;
				var ay = a.bottom - box.top;
				var bx = b.left + b.width / 2 - box.left;
				var by = b.top - box.top;
				var mid = ( ay + by ) / 2;
				d += 'M' + ax + ' ' + ay + 'C' + ax + ' ' + mid + ' ' + bx + ' ' + mid + ' ' + bx + ' ' + by;
			}
			svg.setAttribute( 'viewBox', '0 0 ' + box.width + ' ' + box.height );
			base.setAttribute( 'd', d );
			draw.setAttribute( 'd', d );
			wrap.dispatchEvent( new CustomEvent( 'sh-path:layout' ) );
		}

		layout();
		new ResizeObserver( layout ).observe( wrap );
	}

	document.querySelectorAll( '.sh-path' ).forEach( build );
} )();
