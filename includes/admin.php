<?php
/**
 * Tools → AI Form Builder: build a form with AI (or pick one) and get its shortcode,
 * for the classic editor, widgets and page builders.
 *
 * @package AIFormBuilderForGoogleForms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'fmus_admin_menu' );
add_action( 'admin_enqueue_scripts', 'fmus_admin_assets' );
add_filter( 'plugin_action_links_' . FMUS_BASENAME, 'fmus_action_links' );

/**
 * Adds Tools → AI Form Builder.
 */
function fmus_admin_menu() {
	add_management_page(
		__( 'Uygusan AI Form Builder for Google Forms', 'uygusan-ai-form-builder-for-google-forms' ),
		__( 'AI Form Builder', 'uygusan-ai-form-builder-for-google-forms' ),
		'edit_posts',
		'fmus-builder',
		'fmus_tools_page'
	);
}

/**
 * Loads the page script on our screen only.
 *
 * @param string $hook Current admin page.
 */
function fmus_admin_assets( $hook ) {
	if ( 'tools_page_fmus-builder' !== $hook ) {
		return;
	}
	wp_enqueue_script( 'fmus-admin', FMUS_URL . 'assets/admin.js', array( 'fmus-connect', 'wp-i18n' ), FMUS_VERSION, true );
	wp_set_script_translations( 'fmus-admin', 'uygusan-ai-form-builder-for-google-forms' );
}

/**
 * Adds an "Open builder" link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function fmus_action_links( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'tools.php?page=fmus-builder' ) ) . '">' . esc_html__( 'Open builder', 'uygusan-ai-form-builder-for-google-forms' ) . '</a>';
	return $links;
}

/**
 * Renders Tools → AI Form Builder.
 */
function fmus_tools_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Uygusan AI Form Builder for Google Forms', 'uygusan-ai-form-builder-for-google-forms' ); ?></h1>
		<p><?php esc_html_e( 'Describe the form you need. FormMaker.us builds it with AI as a Google Form in your own Google account; you review it, press "Add to WordPress", and the form comes back here ready to embed.', 'uygusan-ai-form-builder-for-google-forms' ); ?></p>

		<div class="card" style="max-width:720px">
			<h2 class="title"><?php esc_html_e( '1. Describe your form', 'uygusan-ai-form-builder-for-google-forms' ); ?></h2>
			<p>
				<label for="fmus-prompt" class="screen-reader-text"><?php esc_html_e( 'Form description', 'uygusan-ai-form-builder-for-google-forms' ); ?></label>
				<textarea id="fmus-prompt" class="large-text" rows="3" maxlength="1000" placeholder="<?php esc_attr_e( 'Example: Event RSVP with name, number of guests and meal choice', 'uygusan-ai-form-builder-for-google-forms' ); ?>"></textarea>
			</p>
			<p>
				<button type="button" class="button button-primary" id="fmus-create"><?php esc_html_e( 'Build with AI', 'uygusan-ai-form-builder-for-google-forms' ); ?></button>
				<button type="button" class="button" id="fmus-pick"><?php esc_html_e( 'Use one of my forms', 'uygusan-ai-form-builder-for-google-forms' ); ?></button>
			</p>
			<p class="description"><?php esc_html_e( 'Opens formmaker.us in a new window. You sign in with Google there; WordPress never sees your Google account.', 'uygusan-ai-form-builder-for-google-forms' ); ?></p>
			<p id="fmus-status" class="description" role="status" aria-live="polite"></p>
		</div>

		<div class="card" style="max-width:720px">
			<h2 class="title"><?php esc_html_e( '2. Put it on a page', 'uygusan-ai-form-builder-for-google-forms' ); ?></h2>
			<p><?php esc_html_e( 'In the block editor, add the "Google Form (AI)" block: it has the same buttons. Anywhere else, use this shortcode:', 'uygusan-ai-form-builder-for-google-forms' ); ?></p>
			<p>
				<label for="fmus-shortcode" class="screen-reader-text"><?php esc_html_e( 'Shortcode', 'uygusan-ai-form-builder-for-google-forms' ); ?></label>
				<input id="fmus-shortcode" type="text" class="large-text code" readonly value="[fmus_form url=&quot;https://forms.gle/your-form&quot; height=&quot;800&quot;]" />
			</p>
			<p><button type="button" class="button" id="fmus-copy"><?php esc_html_e( 'Copy shortcode', 'uygusan-ai-form-builder-for-google-forms' ); ?></button></p>
			<p class="description"><?php esc_html_e( 'Any Google Forms link works, including forms you made without FormMaker.', 'uygusan-ai-form-builder-for-google-forms' ); ?></p>
		</div>

		<p>
			<a href="https://formmaker.us/integrations/wordpress" target="_blank" rel="noopener"><?php esc_html_e( 'Help and examples', 'uygusan-ai-form-builder-for-google-forms' ); ?></a>
			&middot;
			<a href="https://formmaker.us/pricing.html" target="_blank" rel="noopener"><?php esc_html_e( 'FormMaker.us plans', 'uygusan-ai-form-builder-for-google-forms' ); ?></a>
		</p>
	</div>
	<?php
}
