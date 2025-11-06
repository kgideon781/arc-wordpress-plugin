<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */
class AR_Code_Embed_Settings {

    public function code_embed_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>

			<div class="wrap">
				<h2><?php esc_html_e('Code Embed','african-research'); ?></h2>

				<form method="post" action="options.php">
					<?php settings_fields('african_research_code_embed_group'); ?>
					<?php do_settings_sections('african-research-code-embed'); ?>
					<?php submit_button(); ?>
				</form>
			</div>
		<?php
	}
	
	public function register_code_embed_settings() {
		register_setting('african_research_code_embed_group', 'african_research_code_embed', array( $this, 'sanitize_code_embed_settings' ) );

		add_settings_section( 'african_research_code_embed_section', '', array(), 'african-research-code-embed' );

		add_settings_field(
			'custom_code_embed',
			__( 'Add HTML', 'african-research' ),
			array( $this, 'textarea_field' ),
			'african-research-code-embed',
			'african_research_code_embed_section',
			[ 'label_for'     => 'custom_code_embed' ]
		);
	}

	public function textarea_field($args) {
		$african_research_code_embed = african_research_code_embed();

		$value = isset($african_research_code_embed[ $args['label_for']]) ? htmlspecialchars_decode($african_research_code_embed[ $args['label_for']]) : '';
		?>
			<textarea id="ar_<?php esc_attr_e( $args['label_for'] ); ?>" mode="html" name="african_research_code_embed[<?php esc_attr_e( $args['label_for'] ); ?>]" rows="7" class="ar-html-textarea ar-html"><?php esc_html_e($value,'african-research'); ?></textarea>
		<?php
	}

    public function sanitize_code_embed_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_code_embed_group-options' ) ) {
			if( isset( $input['custom_code_embed'] )) {
				$new_input['custom_code_embed'] = htmlspecialchars($input['custom_code_embed']);
			}
		}

		return $new_input;
    }

}