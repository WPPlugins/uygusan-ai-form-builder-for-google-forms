<?php
/**
 * Turning a form link into a safe, responsive embed.
 *
 * @package AIFormBuilderForGoogleForms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the embeddable URL for a Google Forms link, or '' when the link is not a
 * form we can embed.
 *
 * Accepted: https://docs.google.com/forms/d/e/<id>/viewform (any suffix, /u/N/ too)
 * and https://forms.gle/<code>. PHP never fetches anything: the visitor's browser
 * loads the form in the iframe.
 *
 * @param string $url Link pasted by the editor or returned by the AI builder.
 * @return string
 */
function fmus_embed_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) || empty( $parts['scheme'] ) || 'https' !== strtolower( $parts['scheme'] ) ) {
		return '';
	}
	$host = strtolower( $parts['host'] );
	$path = isset( $parts['path'] ) ? $parts['path'] : '';

	if ( 'forms.gle' === $host && preg_match( '#^/[A-Za-z0-9_-]+$#', $path ) ) {
		return 'https://forms.gle' . $path;
	}

	if ( 'docs.google.com' === $host && preg_match( '#^/forms/(?:u/\d+/)?d/(e/)?([A-Za-z0-9_-]+)#', $path, $m ) ) {
		return 'https://docs.google.com/forms/d/' . $m[1] . $m[2] . '/viewform?embedded=true';
	}

	return '';
}

/**
 * Builds the iframe markup.
 *
 * @param string $url    Form link.
 * @param int    $height Frame height in pixels.
 * @return string
 */
function fmus_embed_html( $url, $height = 800 ) {
	$src = fmus_embed_url( $url );
	if ( '' === $src ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p class="fmus-error">' . esc_html__( 'AI Form Builder: add a Google Forms link (docs.google.com/forms/… or forms.gle/…).', 'uygusan-ai-form-builder-for-google-forms' ) . '</p>';
		}
		return '';
	}
	$height = max( 200, min( 5000, (int) $height ) );
	return sprintf(
		'<iframe class="fmus-frame" src="%1$s" style="width:100%%;max-width:100%%;border:0;" height="%2$d" loading="lazy" title="%3$s">%4$s</iframe>',
		esc_url( $src ),
		$height,
		esc_attr__( 'Form', 'uygusan-ai-form-builder-for-google-forms' ),
		esc_html__( 'Loading…', 'uygusan-ai-form-builder-for-google-forms' )
	);
}
