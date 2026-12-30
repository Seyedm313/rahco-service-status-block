/**
 * Editor registration for the rahco/service-status block.
 *
 * Written against the wp.* globals so the sample runs without a build
 * step; in a production plugin this file would be the compiled output
 * of an @wordpress/scripts entry point with the same structure.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;

	var STATUS_LABELS = {
		operational: __( 'Operational', 'rahco-service-status-block' ),
		degraded: __( 'Degraded performance', 'rahco-service-status-block' ),
		down: __( 'Down', 'rahco-service-status-block' ),
	};

	registerBlockType( 'rahco/service-status', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( {
				className:
					'rahco-service-status rahco-service-status--' +
					attributes.status,
			} );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __(
								'Service status settings',
								'rahco-service-status-block'
							),
							initialOpen: true,
						},
						el( TextControl, {
							label: __(
								'Service name',
								'rahco-service-status-block'
							),
							value: attributes.serviceName,
							onChange: function ( value ) {
								setAttributes( { serviceName: value } );
							},
						} ),
						el( SelectControl, {
							label: __(
								'Status',
								'rahco-service-status-block'
							),
							value: attributes.status,
							options: Object.keys( STATUS_LABELS ).map(
								function ( value ) {
									return {
										value: value,
										label: STATUS_LABELS[ value ],
									};
								}
							),
							onChange: function ( value ) {
								setAttributes( { status: value } );
							},
						} ),
						el( TextControl, {
							label: __(
								'Message (optional)',
								'rahco-service-status-block'
							),
							value: attributes.message,
							onChange: function ( value ) {
								setAttributes( { message: value } );
							},
						} ),
						el( ToggleControl, {
							label: __(
								'Show last updated time',
								'rahco-service-status-block'
							),
							checked: attributes.showUpdated,
							onChange: function ( value ) {
								setAttributes( { showUpdated: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'span',
						{
							className: 'rahco-service-status__dot',
							'aria-hidden': 'true',
						}
					),
					el(
						'span',
						{ className: 'rahco-service-status__name' },
						attributes.serviceName
					),
					el(
						'span',
						{ className: 'rahco-service-status__label' },
						STATUS_LABELS[ attributes.status ]
					),
					attributes.message
						? el(
								'p',
								{
									className:
										'rahco-service-status__message',
								},
								attributes.message
							)
						: null
				)
			);
		},
		// Dynamic block: markup comes from render.php, nothing is saved.
		save: function () {
			return null;
		},
	} );
} )( window.wp );
