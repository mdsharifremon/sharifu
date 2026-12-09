/* Contact dock: editor. The form goes inside as inner blocks. */
( function ( wp ) {
	var el = wp.element.createElement;
	var be = wp.blockEditor;
	var c = wp.components;
	var __ = wp.i18n.__;

	wp.blocks.registerBlockType( 'sharifu/audit-dock', {
		edit: function ( props ) {
			var a = props.attributes;
			function text( key, label, help ) {
				return el( c.TextControl, {
					label: label, help: help, value: a[ key ], __nextHasNoMarginBottom: true,
					onChange: function ( v ) { var o = {}; o[ key ] = v; props.setAttributes( o ); }
				} );
			}
			var hasGf = !! wp.blocks.getBlockType( 'gravityforms/form' );
			return el( wp.element.Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Behaviour', 'sharifu-blocks' ) },
						text( 'trigger', __( 'Button that becomes the floating pill', 'sharifu-blocks' ), __( 'CSS selector, e.g. .sh-dock-trigger (add that class to a Button block).', 'sharifu-blocks' ) ),
						text( 'openHash', __( 'Links that open the form', 'sharifu-blocks' ), __( 'Links ending in this hash open the panel, e.g. #start.', 'sharifu-blocks' ) ),
						text( 'openPath', __( 'Page links that open the form', 'sharifu-blocks' ), __( 'Links to this path open the panel instead of the page, e.g. /contact/. Leave empty to turn off.', 'sharifu-blocks' ) ),
						el( c.ToggleControl, {
							label: __( 'Stay in place', 'sharifu-blocks' ),
							help: __( 'Show the form where it is, with no floating button. Use this on the contact page.', 'sharifu-blocks' ),
							checked: !! a.stayInline, __nextHasNoMarginBottom: true,
							onChange: function ( v ) { props.setAttributes( { stayInline: v } ); }
						} ),
						text( 'buttonText', __( 'Button text shown here when the form is docked', 'sharifu-blocks' ) ),
						text( 'closeLabel', __( 'Close button label', 'sharifu-blocks' ) )
					)
				),
				el( 'div', be.useBlockProps( { className: 'sh-dock is-editor' } ),
					el( 'div', { className: 'sh-dock__panel' },
						el( 'div', { className: 'sh-dock__head' },
							el( be.RichText, {
								tagName: 'h3', value: a.panelTitle, allowedFormats: [], placeholder: __( 'Panel title', 'sharifu-blocks' ),
								onChange: function ( v ) { props.setAttributes( { panelTitle: v } ); }
							} )
						),
						el( 'div', { className: 'sh-dock__body' },
							el( be.InnerBlocks, {
								template: hasGf ? [ [ 'gravityforms/form', { title: false, description: false, ajax: true } ] ] : [ [ 'core/paragraph', { placeholder: __( 'Add a form block here.', 'sharifu-blocks' ) } ] ]
							} )
						)
					)
				)
			);
		},
		save: function () { return el( be.InnerBlocks.Content ); }
	} );
} )( window.wp );
