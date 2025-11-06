<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

class AR_Settings {

	public function api_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>
		
		<div class="wrap">
			<h2><?php esc_html_e('Settings','african-research'); ?></h2>

			<form method="post" action="options.php">
				
				<?php settings_fields('african_research_general_group'); ?>
				<?php 
				do_settings_sections('african-research-general'); 
				
				do_settings_sections('african-research-visual');
				?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public function register_api_settings() {
		register_setting('african_research_general_group', 'african_research_settings', array( $this, 'sanitize_default_settings' ));

		add_settings_section( 'african_research_api_section', __('Connection Details', 'african-research'), array(), 'african-research-general' );

		add_settings_field(
			'site_origin',
			__( 'Site Origin', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-general',
			'african_research_api_section',
			[ 'label_for'     => 'site_origin' ]
		);

		add_settings_field(
			'api_key',
			__( 'API Key', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-general',
			'african_research_api_section',
			[ 'label_for'     => 'api_key' ]
		);
		
		add_settings_field(
			'openai_api_key',
			__( 'API Key', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-general',
			'african_research_openai_api_section',
			[ 'label_for'     => 'openai_api_key' ]
		);
		
		add_settings_field(
			'api_search_type',
			__( 'Default Search Type', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-general',
			'african_research_api_section',
			[ 'label_for'     => 'api_search_type' ]
		);

		add_settings_field(
			'api_version',
			__( 'API Version', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-general',
			'african_research_api_section',
			[ 'label_for'     => 'api_version' ]
		);

		add_settings_section( 'african_research_visual_section', __('Visual Settings', 'african-research'), array(), 'african-research-visual' );

	}

	public function api_section_html() {
		printf( '<p>%s</p>', __( 'Configure your API connection settings below:','african-research' ) );
	}

	public function text_field( $args ) {
		$african_research_settings = african_research_settings();

		$value = isset($african_research_settings[$args['label_for']]) ? $african_research_settings[$args['label_for']] : ''; ?>
			<input class="regular-text" type="text" name="african_research_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="<?php _e($value); ?>">
		<?php
	}

	public function checkbox_field( $args ) {
		$african_research_settings = african_research_settings();

		$value = isset($african_research_settings[$args['label_for']]) ? $african_research_settings[$args['label_for']] : '';
		?>
		<label class="ar-switch">
			<input type="checkbox" class="ar-checkbox" name="african_research_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="on" <?php if($value == "on"){ _e('checked'); } ?>>
			<span class="ar-slider ar-round"></span>
		</label>
		<?php
	}

    public function sanitize_default_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_general_group-options' ) ) {
			if (isset($input['site_origin']) && !empty($input['site_origin'])) {
				$new_input['site_origin'] = sanitize_text_field($input['site_origin']);
			}

			if (isset($input['api_key']) && !empty($input['api_key'])) {
				$new_input['api_key'] = sanitize_text_field($input['api_key']);
			}
			
			if (isset($input['openai_api_key']) && !empty($input['openai_api_key'])) {
				$new_input['openai_api_key'] = sanitize_text_field($input['openai_api_key']);
			}

			if (isset($input['api_version']) && !empty($input['api_version'])) {
				$new_input['api_version'] = sanitize_text_field($input['api_version']);
			}

		}

		return $new_input;
    }

}