/* "Google Form (AI)" block (editor). Plain ES5 on WordPress globals: no build step. */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n, connect ) {
	var el = element.createElement;
	var useState = element.useState;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var TEXT_DOMAIN = 'uygusan-ai-form-builder-for-google-forms';

	blocks.registerBlockType( 'fmus/google-form', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blockProps = useBlockProps();
			var promptState = useState( '' );
			var noticeState = useState( '' );
			var prompt = promptState[ 0 ];
			var notice = noticeState[ 0 ];

			function start( mode ) {
				var ok = connect.open( {
					mode: mode,
					prompt: prompt,
					onForm: function ( form ) {
						noticeState[ 1 ]( '' );
						set( { url: form.url, title: form.title } );
					},
				} );
				noticeState[ 1 ]( ok ?
					__( 'Finish in the FormMaker.us window, then press "Add to WordPress".', TEXT_DOMAIN ) :
					__( 'Your browser blocked the window. Allow pop-ups for this site and try again.', TEXT_DOMAIN ) );
			}

			var controls = el(
				InspectorControls,
				null,
				el(
					components.PanelBody,
					{ title: __( 'Form', TEXT_DOMAIN ) },
					el( components.TextControl, {
						label: __( 'Google Forms link', TEXT_DOMAIN ),
						value: a.url,
						onChange: function ( v ) { set( { url: v } ); },
					} ),
					el( components.RangeControl, {
						label: __( 'Height (px)', TEXT_DOMAIN ),
						value: a.height,
						min: 200,
						max: 3000,
						step: 50,
						onChange: function ( v ) { set( { height: v || 800 } ); },
					} ),
					el(
						components.Button,
						{ variant: 'secondary', onClick: function () { start( 'pick' ); } },
						__( 'Replace with another form', TEXT_DOMAIN )
					)
				)
			);

			if ( ! a.url ) {
				return el(
					'div',
					blockProps,
					controls,
					el(
						components.Placeholder,
						{
							icon: 'feedback',
							label: __( 'Google Form (AI)', TEXT_DOMAIN ),
							instructions: __( 'Describe the form and AI builds it as a Google Form in your own Google account. Or paste a Google Forms link you already have.', TEXT_DOMAIN ),
						},
						el(
							'div',
							{ style: { width: '100%' } },
							el( components.TextareaControl, {
								label: __( 'What should the form ask?', TEXT_DOMAIN ),
								placeholder: __( 'Example: Event RSVP with name, number of guests and meal choice', TEXT_DOMAIN ),
								value: prompt,
								rows: 2,
								onChange: promptState[ 1 ],
								__nextHasNoMarginBottom: true,
							} ),
							el(
								'div',
								{ style: { display: 'flex', gap: '8px', flexWrap: 'wrap', margin: '12px 0' } },
								el( components.Button, { variant: 'primary', onClick: function () { start( 'create' ); } }, __( 'Build with AI', TEXT_DOMAIN ) ),
								el( components.Button, { variant: 'secondary', onClick: function () { start( 'pick' ); } }, __( 'Use one of my forms', TEXT_DOMAIN ) )
							),
							notice ? el( 'p', { role: 'status' }, notice ) : null,
							el( components.TextControl, {
								label: __( 'Or paste a Google Forms link', TEXT_DOMAIN ),
								placeholder: 'https://forms.gle/…',
								value: a.url,
								onChange: function ( v ) { set( { url: v } ); },
								__nextHasNoMarginBottom: true,
							} )
						)
					)
				);
			}

			return el(
				'div',
				blockProps,
				controls,
				el( serverSideRender, { block: 'fmus/google-form', attributes: { url: a.url, height: a.height } } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n,
	window.fmusConnect
);
