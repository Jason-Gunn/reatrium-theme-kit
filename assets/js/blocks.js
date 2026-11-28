( function ( blocks, element, blockEditor, components, serverSideRender ) {
	var el               = element.createElement;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody        = components.PanelBody;
	var TextControl      = components.TextControl;
	var RangeControl     = components.RangeControl;
	var ToggleControl    = components.ToggleControl;
	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'reatrium/announcements-feed', {
		title: 'ReAtrium Announcements Feed',
		icon: 'megaphone',
		category: 'reatrium',
		attributes: {
			department: { type: 'string', default: '' },
			limit:      { type: 'number', default: 5 },
			pinnedOnly: { type: 'boolean', default: false }
		},
		edit: function ( props ) {
			return [
				el( InspectorControls, { key: 'controls' },
					el( PanelBody, { title: 'Feed Settings', initialOpen: true },
						el( TextControl, {
							label: 'Department Filter (optional)',
							value: props.attributes.department,
							onChange: function ( v ) { props.setAttributes( { department: v } ); }
						} ),
						el( RangeControl, {
							label: 'Maximum Announcements',
							value: props.attributes.limit,
							min: 1, max: 20,
							onChange: function ( v ) { props.setAttributes( { limit: v } ); }
						} ),
						el( ToggleControl, {
							label: 'Pinned Only',
							checked: props.attributes.pinnedOnly,
							onChange: function ( v ) { props.setAttributes( { pinnedOnly: v } ); }
						} )
					)
				),
				el( ServerSideRender, { key: 'preview', block: 'reatrium/announcements-feed', attributes: props.attributes } )
			];
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'reatrium/handbook-list', {
		title: 'ReAtrium Handbook & SOPs',
		icon: 'book-alt',
		category: 'reatrium',
		attributes: {
			department: { type: 'string', default: '' },
			limit:      { type: 'number', default: 8 }
		},
		edit: function ( props ) {
			return [
				el( InspectorControls, { key: 'controls' },
					el( PanelBody, { title: 'Handbook Settings', initialOpen: true },
						el( TextControl, {
							label: 'Department Filter (optional)',
							value: props.attributes.department,
							onChange: function ( v ) { props.setAttributes( { department: v } ); }
						} ),
						el( RangeControl, {
							label: 'Maximum Articles',
							value: props.attributes.limit,
							min: 1, max: 30,
							onChange: function ( v ) { props.setAttributes( { limit: v } ); }
						} )
					)
				),
				el( ServerSideRender, { key: 'preview', block: 'reatrium/handbook-list', attributes: props.attributes } )
			];
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'reatrium/people-grid', {
		title: 'ReAtrium People Directory Grid',
		icon: 'groups',
		category: 'reatrium',
		attributes: {
			department: { type: 'string', default: '' },
			limit:      { type: 'number', default: 12 }
		},
		edit: function ( props ) {
			return [
				el( InspectorControls, { key: 'controls' },
					el( PanelBody, { title: 'Directory Settings', initialOpen: true },
						el( TextControl, {
							label: 'Department Filter (optional)',
							value: props.attributes.department,
							onChange: function ( v ) { props.setAttributes( { department: v } ); }
						} ),
						el( RangeControl, {
							label: 'Maximum People',
							value: props.attributes.limit,
							min: 1, max: 50,
							onChange: function ( v ) { props.setAttributes( { limit: v } ); }
						} )
					)
				),
				el( ServerSideRender, { key: 'preview', block: 'reatrium/people-grid', attributes: props.attributes } )
			];
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'reatrium/ask-box', {
		title: 'Ask ReAtrium AI Box',
		icon: 'superhero',
		category: 'reatrium',
		attributes: {
			heading:     { type: 'string', default: 'Ask ReAtrium' },
			placeholder: { type: 'string', default: 'Ask about policies, updates, or teammates…' }
		},
		edit: function ( props ) {
			return [
				el( InspectorControls, { key: 'controls' },
					el( PanelBody, { title: 'Assistant Box Settings', initialOpen: true },
						el( TextControl, {
							label: 'Heading',
							value: props.attributes.heading,
							onChange: function ( v ) { props.setAttributes( { heading: v } ); }
						} ),
						el( TextControl, {
							label: 'Placeholder Text',
							value: props.attributes.placeholder,
							onChange: function ( v ) { props.setAttributes( { placeholder: v } ); }
						} )
					)
				),
				el( ServerSideRender, { key: 'preview', block: 'reatrium/ask-box', attributes: props.attributes } )
			];
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'reatrium/quick-request', {
		title: 'ReAtrium Quick Request Card',
		icon: 'tickets-alt',
		category: 'reatrium',
		attributes: {
			heading:           { type: 'string', default: 'Need Help? Submit a Request' },
			defaultDepartment: { type: 'string', default: 'IT' }
		},
		edit: function ( props ) {
			return [
				el( InspectorControls, { key: 'controls' },
					el( PanelBody, { title: 'Quick Request Settings', initialOpen: true },
						el( TextControl, {
							label: 'Heading',
							value: props.attributes.heading,
							onChange: function ( v ) { props.setAttributes( { heading: v } ); }
						} ),
						el( TextControl, {
							label: 'Department Label',
							value: props.attributes.defaultDepartment,
							onChange: function ( v ) { props.setAttributes( { defaultDepartment: v } ); }
						} )
					)
				),
				el( ServerSideRender, { key: 'preview', block: 'reatrium/quick-request', attributes: props.attributes } )
			];
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
