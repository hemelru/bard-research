/* Appearance > Bangladesh Academy for Research and Development settings: lists of offices and links, pictures and colours. */
jQuery( function ( $ ) {
	$( '.rc-colour' ).wpColorPicker();

	// Repeated rows: add, move up or down, remove.
	$( '.rc-rep' ).each( function () {
		const box = $( this ), rows = box.find( '.rc-rows' ), tools = box.data( 'tools' );
		const fit = function () { rows.children().each( function () { if ( ! $( this ).find( '.rc-tools' ).length ) { $( this ).append( tools ); } } ); };
		fit();
		box.on( 'click', '.rc-add', function () {
			const html = box.find( 'template' ).html().replace( /__i__/g, 'n' + Date.now() );
			rows.append( html );
			fit();
			rows.children().last().find( 'input, select, textarea' ).first().trigger( 'focus' );
		} );
		box.on( 'click', '.rc-up', function () { const r = $( this ).closest( '.rc-row-box' ); r.prev().before( r ); $( this ).trigger( 'focus' ); } );
		box.on( 'click', '.rc-down', function () { const r = $( this ).closest( '.rc-row-box' ); r.next().after( r ); $( this ).trigger( 'focus' ); } );
		box.on( 'click', '.rc-del', function () { if ( window.confirm( RCS.remove ) ) { $( this ).closest( '.rc-row-box' ).remove(); } } );
	} );

	// Picture from the media library.
	$( document ).on( 'click', '.rc-pick .rc-choose, .rc-pick .rc-drop', function () {
		const box = $( this ).closest( '.rc-pick' ), input = box.find( 'input' ), img = box.find( 'img' );
		const show = function ( u ) { img.attr( 'src', u || '' ).prop( 'hidden', ! u ); };
		if ( $( this ).is( '.rc-drop' ) ) { input.val( '' ); return show( '' ); }
		const frame = wp.media( { title: RCS.choose, library: { type: 'image' }, multiple: false } );
		frame.on( 'select', function () {
			const a = frame.state().get( 'selection' ).first().toJSON();
			input.val( a.id );
			show( ( a.sizes && a.sizes.medium || a ).url );
		} ).open();
	} );
} );
