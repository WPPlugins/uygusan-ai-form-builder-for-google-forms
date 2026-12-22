<?php
/**
 * Plugin Name:       Uygusan AI Form Builder for Google Forms
 * Plugin URI:        https://formmaker.us/integrations/wordpress
 * Description:       Describe a form in plain words, let AI build it as a Google Form in your own Google account, and drop it into any post or page with a block or shortcode. By FormMaker.us.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Uygusan Teknoloji A.Ş.
 * Author URI:        https://formmaker.us
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       uygusan-ai-form-builder-for-google-forms
 *
 * @package AIFormBuilderForGoogleForms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FMUS_VERSION', '1.0.0' );
define( 'FMUS_DIR', plugin_dir_path( __FILE__ ) );
define( 'FMUS_URL', plugin_dir_url( __FILE__ ) );
define( 'FMUS_BASENAME', plugin_basename( __FILE__ ) );
/** Where forms are made. The popup posts the finished form's public link back to this site. */
define( 'FMUS_APP_URL', 'https://formmaker.us/app/' );
define( 'FMUS_APP_ORIGIN', 'https://formmaker.us' );

require_once FMUS_DIR . 'includes/embed.php';
require_once FMUS_DIR . 'includes/admin.php';

add_action( 'init', 'fmus_init' );

/**
 * Registers the shared "connect" script, the block and the shortcode.
 */
function fmus_init() {
	wp_register_script( 'fmus-connect', FMUS_URL . 'assets/connect.js', array(), FMUS_VERSION, true );
	wp_localize_script(
		'fmus-connect',
		'fmusConnectConfig',
		array(
			'appUrl'    => FMUS_APP_URL,
			'appOrigin' => FMUS_APP_ORIGIN,
		)
	);

	register_block_type(
		FMUS_DIR . 'blocks/google-form',
		array( 'render_callback' => 'fmus_render_block' )
	);
	add_shortcode( 'fmus_form', 'fmus_shortcode' );
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function fmus_render_block( $attributes ) {
	$url    = isset( $attributes['url'] ) ? (string) $attributes['url'] : '';
	$height = isset( $attributes['height'] ) ? (int) $attributes['height'] : 800;
	$html   = fmus_embed_html( $url, $height );
	if ( '' === $html ) {
		return '';
	}
	return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}

/**
 * [fmus_form url="https://forms.gle/…" height="800"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function fmus_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'url'    => '',
			'height' => 800,
		),
		$atts,
		'fmus_form'
	);
	return fmus_embed_html( $atts['url'], (int) $atts['height'] );
}
