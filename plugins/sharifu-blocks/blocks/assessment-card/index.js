/* Assessment card: editor. No build step: plain wp.* globals. */
( function ( wp ) {
	var el = wp.element.createElement;
	var be = wp.blockEditor;
	var __ = wp.i18n.__;

	function field( props, key, tag, className, label ) {
		return el( be.RichText, {
			tagName: tag,
			className: className,
			value: props.attributes[ key ],
			allowedFormats: [],
			placeholder: label,
			'aria-label': label,
			onChange: function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); }
		} );
	}

	wp.blocks.registerBlockType( 'sharifu/assessment-card', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'sh-assess' } );
			var inner = be.useInnerBlocksProps( { className: 'sh-assess__items' }, {
				allowedBlocks: [ 'sharifu/assessment-item' ],
				template: [ [ 'sharifu/assessment-item', { name: __( 'Check name', 'sharifu-blocks' ) } ] ]
			} );
			return el( 'figure', blockProps,
				el( 'div', { className: 'sh-assess__bar' },
					field( props, 'title', 'b', '', __( 'Card title', 'sharifu-blocks' ) ),
					el( 'div', { className: 'sh-assess__switch' },
						field( props, 'labelA', 'span', 'sh-assess__tab is-on', __( 'First audience', 'sharifu-blocks' ) ),
						field( props, 'labelB', 'span', 'sh-assess__tab', __( 'Second audience (leave empty for none)', 'sharifu-blocks' ) )
					)
				),
				el( 'div', inner ),
				el( 'div', { className: 'sh-assess__score' },
					el( 'div', { className: 'sh-assess__was' }, field( props, 'beforeLabel', 'small', '', __( 'Before label', 'sharifu-blocks' ) ), field( props, 'before', 'b', '', __( 'Before', 'sharifu-blocks' ) ) ),
					el( 'svg', { viewBox: '0 0 120 24', 'aria-hidden': true }, el( 'path', { d: 'M4 12h108M103 5l9 7-9 7' } ) ),
					el( 'div', { className: 'sh-assess__now' }, field( props, 'afterLabel', 'small', '', __( 'After label', 'sharifu-blocks' ) ), field( props, 'after', 'b', '', __( 'After', 'sharifu-blocks' ) ) )
				),
				el( be.RichText, {
					tagName: 'figcaption',
					value: props.attributes.caption,
					placeholder: __( 'Caption (optional)', 'sharifu-blocks' ),
					onChange: function ( v ) { props.setAttributes( { caption: v } ); }
				} )
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		}
	} );
} )( window.wp );
