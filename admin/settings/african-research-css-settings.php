<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

class AR_CSS_Settings {

    public function css_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>

			<div class="wrap">
				<h2><?php esc_html_e('Custom CSS','african-research'); ?></h2>

				<form method="post" action="options.php">
					<?php settings_fields('african_research_css_group'); ?>
					<?php do_settings_sections('african-research-css'); ?>
					<?php submit_button(); ?>
				</form>
			</div>
		<?php
	}

	public function register_css_settings() {
		register_setting('african_research_css_group', 'african_research_custom_css', array( $this, 'sanitize_css_settings' ));

		add_settings_section( 'african_research_css_section', '', array(), 'african-research-css' );

		add_settings_field(
			'custom_css',
			__( 'Add CSS', 'african-research' ),
			array( $this, 'textarea_field' ),
			'african-research-css',
			'african_research_css_section',
			[ 'label_for'     => 'custom_css' ]
		);
	}

	public function textarea_field($args) {
		$african_research_custom_css = african_research_custom_css();
		
		$value = isset($african_research_custom_css[ $args['label_for']]) ? htmlspecialchars_decode($african_research_custom_css[ $args['label_for']]) : '';
		?>
			<textarea id="ar_<?php esc_attr_e( $args['label_for'] ); ?>" mode="text/css" name="african_research_custom_css[<?php esc_attr_e( $args['label_for'] ); ?>]" rows="7" class="ar-css-textarea ar-css"><?php esc_html_e($value,'african-research'); ?></textarea>
		<?php
	}

    public function sanitize_css_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_css_group-options' ) ) {

			if( isset( $input['custom_css'] )) {
				$new_input['custom_css'] = htmlspecialchars($input['custom_css']);
			}
		}

		return $new_input;
    }

}