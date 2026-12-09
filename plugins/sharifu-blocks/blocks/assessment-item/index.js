/* Assessment item: editor. */
( function ( wp ) {
	var el = wp.element.createElement;
	var be = wp.blockEditor;
	var c = wp.components;
	var __ = wp.i18n.__;

	function field( props, key, tag, label ) {
		return el( be.RichText, {
			tagName: tag,
			value: props.attributes[ key ],
			allowedFormats: [],
			placeholder: label,
			'aria-label': label,
			onChange: function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); }
		} );
	}

	wp.blocks.registerBlockType( 'sharifu/assessment-item', {
		edit: function ( props ) {
			var ok = props.attributes.status !== 'warn';
			var blockProps = be.useBlockProps( { className: 'sh-assess__item ' + ( ok ? 'is-ok' : 'is-warn' ) } );
			return el( wp.element.Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Status', 'sharifu-blocks' ) },
						el( c.SelectControl, {
							label: __( 'Status', 'sharifu-blocks' ),
							value: props.attributes.status,
							options: [
								{ label: __( 'Healthy (green tick)', 'sharifu-blocks' ), value: 'ok' },
								{ label: __( 'Needs attention (yellow)', 'sharifu-blocks' ), value: 'warn' }
							],
							onChange: function ( v ) { props.setAttributes( { status: v } ); }
						} )
					)
				),
				el( 'div', blockProps,
					el( 'svg', { viewBox: '0 0 32 32', 'aria-hidden': true },
						el( 'circle', { cx: 16, cy: 16, r: 16 } ),
						el( 'path', { d: ok ? 'M9.5 16.5l4.5 4.5 8.5-9.5' : 'M16 9v8.5M16 22.8v.2' } )
					),
					field( props, 'name', 'strong', __( 'Check name', 'sharifu-blocks' ) ),
					field( props, 'statusLabel', 'em', __( 'Status label', 'sharifu-blocks' ) ),
					el( 'span', { className: 'sh-assess__texts' },
						field( props, 'textA', 'span', __( 'Text for first audience', 'sharifu-blocks' ) ),
						el( 'span', { className: 'sh-assess__alt' }, field( props, 'textB', 'span', __( 'Text for second audience', 'sharifu-blocks' ) ) )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
