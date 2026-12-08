/* Quick audit form: editor. Every text is editable in place. */
( function ( wp ) {
	var el = wp.element.createElement;
	var be = wp.blockEditor;
	var __ = wp.i18n.__;

	function field( props, key, tag, label, cls ) {
		return el( be.RichText, {
			tagName: tag,
			className: cls,
			value: props.attributes[ key ],
			allowedFormats: [],
			placeholder: label,
			'aria-label': label,
			onChange: function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); }
		} );
	}

	wp.blocks.registerBlockType( 'sharifu/quick-audit', {
		edit: function ( props ) {
			var a = props.attributes;
			return el( 'div', be.useBlockProps( { className: 'sh-quick' } ),
				field( props, 'heading', 'h3', __( 'Heading', 'sharifu-blocks' ) ),
				field( props, 'urlLabel', 'label', __( 'First field label', 'sharifu-blocks' ) ),
				el( 'input', { disabled: true, placeholder: a.urlPlaceholder } ),
				field( props, 'emailLabel', 'label', __( 'Email label', 'sharifu-blocks' ) ),
				el( 'input', { disabled: true } ),
				field( props, 'buttonText', 'div', __( 'Button text', 'sharifu-blocks' ), 'wp-element-button sh-quick__btn' ),
				field( props, 'note', 'p', __( 'Note under the button', 'sharifu-blocks' ) )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
