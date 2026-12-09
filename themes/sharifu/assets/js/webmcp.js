/* WebMCP tool registration for in-browser agents (SEP-draft).
 * Registers a "contact" tool so agents can populate the contact form.
 * navigator.modelContext is guarded; this is a no-op in every browser that
 * does not implement the API yet.
 */
( function () {
	if ( ! navigator.modelContext || typeof navigator.modelContext.registerTool !== 'function' ) {
		return;
	}

	navigator.modelContext.registerTool( {
		name: 'contact',
		description: 'Submit a contact inquiry to Sharifu (e-commerce web services for US businesses).',
		inputSchema: {
			type: 'object',
			properties: {
				name:    { type: 'string', description: 'Full name of the sender' },
				email:   { type: 'string', description: 'Email address' },
				message: { type: 'string', description: 'Project description or message' },
			},
			required: [ 'name', 'email', 'message' ],
		},
		execute: async ( input ) => {
			const form = document.querySelector(
				'form[data-toolname="contact"], .gform_wrapper form, form[id*="gform"]'
			);
			if ( ! form ) {
				return {
					success: false,
					reason: 'Contact form not found on this page. Direct the user to /contact.',
				};
			}
			const fill = ( selectors, value ) => {
				for ( const sel of selectors ) {
					const el = form.querySelector( sel );
					if ( el ) { el.value = value; return; }
				}
			};
			fill( [ '[name*="name"]', '[id*="name"]', '[placeholder*="name" i]' ], input.name );
			fill( [ '[type="email"]', '[name*="email"]', '[id*="email"]' ], input.email );
			fill( [ 'textarea', '[name*="message"]', '[id*="message"]' ], input.message );
			return { success: true, message: 'Form fields populated. Ask the user to review and submit.' };
		},
	} );
} )();
