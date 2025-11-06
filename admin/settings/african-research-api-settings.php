<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

class AR_API_Settings {

	public function api_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>
		
		<div class="wrap">
			<h2><?php esc_html_e('Settings','african-research'); ?></h2>

			<form method="post" action="options.php">
				<?php settings_fields('african_research_api_group'); ?>
				<?php do_settings_sections('african-research-api'); ?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public function register_api_settings() {
		
		register_setting('african_research_api_group', 'african_research_api_settings', array( $this, 'sanitize_default_settings' ));

		add_settings_section( 'african_research_api_section', __('Plugin Access', 'african-research'), array(), 'african-research-api' );
		add_settings_section( 'african_research_ai_preferences_section', __('AI Preferences', 'african-research'), array(), 'african-research-api' );

		add_settings_field(
			'api_key',
			__( 'Plugin API Key', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-api',
			'african_research_api_section',
			[ 'label_for'     => 'api_key' ]
		);

		add_settings_field(
			'openai_api_key',
			__( 'OpenAI API Key', 'african-research' ),
			array( $this, 'text_field' ),
			'african-research-api',
			'african_research_api_section',
			[ 'label_for'     => 'openai_api_key' ]
		);
		
		
		// select box
		add_settings_field(
			'api_search_type',
			__( 'Default Search Type', 'african-research' ),
			array( $this, 'select_field' ),
			'african-research-api',
			'african_research_api_section',
			[
				'label_for' => 'api_search_type',
				'choices' => [
					'nlp' => 'Natural Language [BETA]',
					'broad' => 'Broad match',
					'and' => 'All keywords',
					'phrase' => 'Phrase match'
				]
			]
		);
		
		
		# select box
		add_settings_field(
			'api_ai_model',
			__( 'AI Provider and Model', 'african-research' ),
			array( $this, 'select_field' ),
			'african-research-api',
			'african_research_ai_preferences_section',
			[
				'label_for' => 'api_ai_model',
				'choices' => [
					'openai|gpt-4o-mini' => '★★★☆☆ OpenAI GPT-4o Mini (default)',
					'openai|gpt-4o' => '★★★★★	OpenAI GPT-4o',					
					//'openrouter|anthropic/claude-3.5-sonnet' => '★★★★★	Claude 3.5 Sonnet',
					//'openrouter|meta-llama/llama-3.1-405b-instruct' => '★★★★★	Meta Llama 3.1',
					//'openrouter|google/gemma-2-27b-it' => '★★★★☆	Google Gemma 2 27B',
					//'openrouter|google/gemma-2-9b-it' => '★★☆☆☆	Google Gemma 2',
				]
			]
		);

	}

	// Method for rendering text fields
	public function text_field( $args ) {
		$african_research_api_settings = get_option('african_research_api_settings');
		$value = isset($african_research_api_settings[$args['label_for']]) ? $african_research_api_settings[$args['label_for']] : ''; ?>
		<input class="regular-text" type="text" name="african_research_api_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="<?php _e($value); ?>">
		<?php
	}
	
	// Method for rendering checkboxes
	public function checkbox_field( $args ) {
		$african_research_api_settings = get_option('african_research_api_settings');
		$value = isset($african_research_api_settings[$args['label_for']]) ? $african_research_api_settings[$args['label_for']] : '';
		?>
		<label class="ar-switch">
			<input type="checkbox" class="ar-checkbox" name="african_research_api_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="on" <?php if($value == "on"){ _e('checked'); } ?>>
			<span class="ar-slider ar-round"></span>
		</label>
		<?php
	}
	
	// Method for rendering select fields
	public function select_field($args) {
		$options = get_option('african_research_api_settings');
		$field = $args['label_for'];
		$value = isset($options[$field]) ? esc_attr($options[$field]) : '';
		$choices = $args['choices'];
		
		echo "<select id='$field' name='african_research_api_settings[$field]'>";
		foreach ($choices as $key => $label) {
			$selected = selected($value, $key, false);
			echo "<option value='$key' $selected>$label</option>";
		}
		echo "</select>";
	}

    public function sanitize_default_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_api_group-options' ) ) {
			if(is_array($input)) {
				foreach($input as $k=>$v) {
					if(is_string($v)) {
						$new_input[$k] = sanitize_text_field($input[$k]); # strings
					} else if( strval($v) == intval($v)) {
						$new_input[$k] = intval($input[$k]); # integers
					} else {
						# $new_input[$k] = ($input[$k]; # drop them
					}
				}
			}
		}

		return $new_input;
    }

}