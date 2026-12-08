( function ( blocks, element, blockEditor, components, serverSideRender ) {
	var el = element.createElement;
	blocks.registerBlockType( 'tecnologia-geek-author-box/box', {
		edit: function ( props ) {
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: 'Tecnologia Geek Author Box', initialOpen: true },
						el( components.SelectControl, {
							label: 'Layout',
							value: props.attributes.layout,
							options: [
								{ label: 'Site default', value: '' },
								{ label: 'Card', value: 'tarjeta' },
								{ label: 'Centered', value: 'centrada' },
								{ label: 'Compact', value: 'compacta' }
							],
							onChange: function ( value ) { props.setAttributes( { layout: value } ); }
						} )
					)
				),
				el( serverSideRender, { block: 'tecnologia-geek-author-box/box', attributes: props.attributes } )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
