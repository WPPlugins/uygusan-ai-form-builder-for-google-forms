/**
 * Opens the form builder (formmaker.us) in a popup and waits for it to send back the
 * public link of the form the user picked or created. Shared by the block and the
 * Tools screen. Plain ES5, no build step.
 *
 * The popup is opened with this site's origin and a random nonce; the builder posts
 * { type: 'formmaker:form', nonce, url, title } to exactly that origin when the user
 * presses "Add to WordPress". Messages from any other origin, or with another nonce,
 * are ignored, and the URL is still validated again in PHP before it is embedded.
 */
( function ( window ) {
	'use strict';

	var config = window.fmusConnectConfig || {};
	var appUrl = config.appUrl || 'https://formmaker.us/app/';
	var appOrigin = config.appOrigin || 'https://formmaker.us';
	var FORM_LINK = /^https:\/\/(docs\.google\.com\/forms\/|forms\.gle\/)/;
	var pending = null;

	function nonce() {
		var bytes = new Uint8Array( 18 );
		window.crypto.getRandomValues( bytes );
		var out = '';
		for ( var i = 0; i < bytes.length; i++ ) {
			out += ( '0' + bytes[ i ].toString( 16 ) ).slice( -2 );
		}
		return out;
	}

	window.addEventListener( 'message', function ( event ) {
		if ( ! pending || event.origin !== appOrigin ) {
			return;
		}
		var data = event.data;
		if ( ! data || data.type !== 'formmaker:form' || data.nonce !== pending.nonce ) {
			return;
		}
		if ( typeof data.url !== 'string' || ! FORM_LINK.test( data.url ) ) {
			return;
		}
		var done = pending.onForm;
		pending = null;
		done( { url: data.url, title: typeof data.title === 'string' ? data.title : '' } );
	} );

	/**
	 * @param {Object}   options
	 * @param {string}   options.mode   'create' (AI builder) or 'pick' (the user's forms).
	 * @param {string}   [options.prompt] Starting description for the AI builder.
	 * @param {Function} options.onForm Called with { url, title }.
	 * @return {boolean} false when the browser blocked the popup.
	 */
	function open( options ) {
		var n = nonce();
		var path = options.mode === 'create' ? 'create/ai' : '';
		var query = '?wp_origin=' + encodeURIComponent( window.location.origin ) + '&wp_nonce=' + n;
		if ( options.prompt ) {
			query += '&prompt=' + encodeURIComponent( String( options.prompt ).slice( 0, 1000 ) );
		}
		var w = Math.min( 1100, window.screen.availWidth - 40 );
		var h = Math.min( 860, window.screen.availHeight - 40 );
		var features = 'popup=yes,width=' + w + ',height=' + h + ',left=' + Math.max( 0, ( window.screen.availWidth - w ) / 2 ) + ',top=' + Math.max( 0, ( window.screen.availHeight - h ) / 2 );
		var popup = window.open( appUrl + path + query, 'fmus-builder', features );
		if ( ! popup ) {
			return false;
		}
		pending = { nonce: n, onForm: options.onForm };
		popup.focus();
		return true;
	}

	window.fmusConnect = { open: open };
} )( window );
