<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */
class AR_JS_Settings {

    public function js_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>

			<div class="wrap">
				<h2><?php esc_html_e('Custom JS','african-research'); ?></h2>
                
				<form method="post" action="options.php">
					<?php settings_fields('african_research_js_group'); ?>
					<?php do_settings_sections('african-research-js'); ?>
					<?php submit_button(); ?>
				</form>
			</div>
		<?php
	}

	public function register_js_settings() {
		register_setting('african_research_js_group', 'african_research_custom_js', array( $this, 'sanitize_js_settings' ) );

		add_settings_section( 'african_research_js_section', '', array(), 'african-research-js' );

		add_settings_field(
			'custom_js',
			__( 'Add JS', 'african-research' ),
			array( $this, 'textarea_field' ),
			'african-research-js',
			'african_research_js_section',
			[ 'label_for'     => 'custom_js' ]
		);
	}

	public function textarea_field($args) {
		$african_research_custom_js = african_research_custom_js();

		$value = isset($african_research_custom_js[ $args['label_for']]) ? htmlspecialchars_decode($african_research_custom_js[ $args['label_for']]) : '';
		?>
			<textarea id="ar_<?php esc_attr_e( $args['label_for'] ); ?>" mode="text/javascript" name="african_research_custom_js[<?php esc_attr_e( $args['label_for'] ); ?>]" rows="7" class="ar-js-textarea ar-js"><?php esc_html_e($value,'african-research'); ?></textarea>
		<?php
	}

    public function sanitize_js_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_js_group-options' ) ) {
			if( isset( $input['custom_js'] )) {
				$new_input['custom_js'] = htmlspecialchars($input['custom_js']);
			}
		}

		return $new_input;
    }

}