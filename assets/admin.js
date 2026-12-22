/* Tools → AI Form Builder. Plain ES5, no build step. */
( function ( window, document ) {
	'use strict';

	var __ = window.wp.i18n.__;
	var prompt = document.getElementById( 'fmus-prompt' );
	var status = document.getElementById( 'fmus-status' );
	var shortcode = document.getElementById( 'fmus-shortcode' );

	function received( form ) {
		var url = form.url.replace( /"/g, '' );
		shortcode.value = '[fmus_form url="' + url + '" height="800"]';
		status.textContent = form.title ?
			__( 'Form received:', 'uygusan-ai-form-builder-for-google-forms' ) + ' ' + form.title :
			__( 'Form received.', 'uygusan-ai-form-builder-for-google-forms' );
		shortcode.focus();
		shortcode.select();
	}

	function start( mode ) {
		var ok = window.fmusConnect.open( { mode: mode, prompt: prompt.value, onForm: received } );
		status.textContent = ok ?
			__( 'Finish in the FormMaker.us window, then press "Add to WordPress".', 'uygusan-ai-form-builder-for-google-forms' ) :
			__( 'Your browser blocked the window. Allow pop-ups for this site and try again.', 'uygusan-ai-form-builder-for-google-forms' );
	}

	document.getElementById( 'fmus-create' ).addEventListener( 'click', function () {
		start( 'create' );
	} );
	document.getElementById( 'fmus-pick' ).addEventListener( 'click', function () {
		start( 'pick' );
	} );
	document.getElementById( 'fmus-copy' ).addEventListener( 'click', function () {
		shortcode.select();
		if ( window.navigator.clipboard ) {
			window.navigator.clipboard.writeText( shortcode.value );
		}
		status.textContent = __( 'Shortcode copied.', 'uygusan-ai-form-builder-for-google-forms' );
	} );
} )( window, document );
