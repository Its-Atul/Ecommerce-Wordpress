if ( 'undefined' !== typeof jQuery ) {

	jQuery( function( $ ) {

		$( '.js-enable-apm-field' ).change( function() {

			if ( $( this ).prop( 'checked' ) ) {
				$( '.apm-field' ).closest( 'tr' ).show();
			} else {
				$( '.apm-field' ).closest( 'tr' ).hide();
			}
		} ).trigger( 'change' );
	} );
}
