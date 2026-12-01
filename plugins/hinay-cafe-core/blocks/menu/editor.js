( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var ServerSideRender = wp.serverSideRender.default || wp.serverSideRender.ServerSideRender || wp.serverSideRender;

	function Edit( props ) {
		var terms = wp.data.useSelect( function ( select ) {
			return select( 'core' ).getEntityRecords( 'taxonomy', 'hinay_category', { per_page: 100 } );
		}, [] );
		var options = [ { label: __( 'All categories', 'hinay-cafe-core' ), value: '' } ].concat(
			( terms || [] ).map( function ( term ) {
				return { label: term.name, value: term.slug };
			} )
		);

		return el(
			'div',
			wp.blockEditor.useBlockProps(),
			el(
				wp.blockEditor.InspectorControls,
				null,
				el(
					wp.components.PanelBody,
					{ title: __( 'Menu', 'hinay-cafe-core' ) },
					el( wp.components.SelectControl, {
						label: __( 'Category', 'hinay-cafe-core' ),
						value: props.attributes.category,
						options: options,
						onChange: function ( category ) {
							props.setAttributes( { category: category } );
						},
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true
					} )
				)
			),
			el( wp.components.Disabled, null, el( ServerSideRender, { block: 'hinay/menu', attributes: props.attributes } ) )
		);
	}

	wp.blocks.registerBlockType( 'hinay/menu', {
		edit: Edit,
		save: function () {
			return null; // Rendered on the server, so prices are always current.
		}
	} );
} )( window.wp );
