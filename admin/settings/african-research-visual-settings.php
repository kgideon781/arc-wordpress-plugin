<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

class AR_Visual_Settings {

	public function api_visual_settings_callback() {
		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'ar_success_msg', 'ar_message', __( 'Settings Saved', 'african-research' ), 'updated' );
		}
		settings_errors( 'ar_success_msg' ); ?>
		
		<div class="wrap">
			<h2><?php esc_html_e('Settings','african-research'); ?></h2>

			<form method="post" action="options.php">				
				<?php settings_fields('african_research_visual_group'); ?>
				<?php do_settings_sections('african-research-visual'); ?>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	public function register_visual_settings() {
		
		register_setting('african_research_visual_group', 'african_research_visual_settings', array( $this, 'sanitize_default_settings' ));
		
		# settings title
		add_settings_section( 'ar_visual_settings', __('Visual Settings', 'african-research'), array(), 'african-research-visual' );
		
		# Modules to Disable
		
		# Bootstrap 5.3.3
		add_settings_field(
			'module_disable_bootstrap',
			__( 'Disable Bootstrap 5.3.3', 'african-research' ),
			array( $this, 'checkbox_field' ),
			'african-research-visual',
			'ar_visual_settings',
			[ 
				'label_for' => 'module_disable_bootstrap',
				'description' => 'Bootstrap 5.3.3 is included for styling widgets on charts!'
			]
		);
		
		
		# Fontawesome 6.5.2
		add_settings_field(
			'module_disable_fontawesome',
			__( 'Disable Fontawesome 6.5.2', 'african-research' ),
			array( $this, 'checkbox_field' ),
			'african-research-visual',
			'ar_visual_settings',
			[ 
				'label_for' => 'module_disable_fontawesome',
				'description' => 'Fontawesome 6.5.2 is included for styling icons on stats widgets!'
			]
		);
		
		
		# charts library
		add_settings_field(
			'module_disable_charts_libs',
			__( 'Disable Apexcharts.js and jQCloud', 'african-research' ),
			array( $this, 'checkbox_field' ),
			'african-research-visual',
			'ar_visual_settings',
			[ 
				'label_for' => 'module_disable_charts_libs',
				'description' => 'Apexcharts.js and jQCloud scripts and styles are included for styling the charts!'
			]
		);
		
		
		
		# main colors title
		add_settings_section( 'ar_visual_main_colors', __('Main Colors', 'african-research'), array(), 'african-research-visual' );
		
		# main colors
		add_settings_field( 'main_color_accent', __( 'Accent Color', 'african-research' ), array( $this, 'color_field' ), 'african-research-visual', 'ar_visual_main_colors', [ 'label_for' => 'main_color_accent', 'description' => 'Accent color, for progress bar and some elements that should be of the same color.' ] );
		
		add_settings_field( 'main_color_link', __( 'Hyperlink Color', 'african-research' ), array( $this, 'color_field' ), 'african-research-visual', 'ar_visual_main_colors', [ 'label_for' => 'main_color_link', 'description' => 'Hyperlink default color.' ] );
		
		add_settings_field( 'main_color_linkhover', __( 'Hyperlink Color', 'african-research' ), array( $this, 'color_field' ), 'african-research-visual', 'ar_visual_main_colors', [ 'label_for' => 'main_color_linkhover', 'description' => 'Hyperlink mouse over default color.' ] );

		
		# charts colors title
		add_settings_section( 'ar_visual_charts_color', __('Charts Colors', 'african-research'), array(), 'african-research-visual' );
		
		# charts colors
		$i = 1;
		while($i<=10) {
			$ivar = str_pad($i, 2, '0', STR_PAD_LEFT);
			$ivarlabel = 'Chart Color '.$ivar;
			add_settings_field(
				'color_chart_0'.$ivar,
				__( $ivarlabel, 'african-research' ),
				array( $this, 'color_field' ),
				'african-research-visual',
				'ar_visual_charts_color',
				[ 
					'label_for' => 'color_chart_'.$ivar
				]
			);
			$i++;
		}
		
		# settings title
		add_settings_section( 'ar_visual_widget_styles', __('Widgets Settings', 'african-research'), array(), 'african-research-visual' );

		add_settings_field(
			'widget_size_title',
			__( 'Title Font Size', 'african-research' ),
			array( $this, 'font_size_field' ),
			'african-research-visual',
			'ar_visual_widget_styles',
			[ 
				'label_for' => 'widget_size_title',
				'description' => 'Change the font size for the widgets title.'
			]
		);

		add_settings_field(
			'widget_color_title',
			__( 'Widget Title Color', 'african-research' ),
			array( $this, 'color_field' ),
			'african-research-visual',
			'ar_visual_widget_styles',
			[ 
				'label_for' => 'widget_color_title'
			]
		);

		add_settings_field(
			'widget_size_subtitle',
			__( 'Sub Title Font Size', 'african-research' ),
			array( $this, 'font_size_field' ),
			'african-research-visual',
			'ar_visual_widget_styles',
			[ 
				'label_for' => 'widget_size_subtitle',
				'description' => 'Change the font size for the widgets subtitle.'
			]
		);

		add_settings_field(
			'widget_color_subtitle',
			__( 'Widget Sub Title Color', 'african-research' ),
			array( $this, 'color_field' ),
			'african-research-visual',
			'ar_visual_widget_styles',
			[ 
				'label_for' => 'widget_color_subtitle'
			]
		);
	}

	public function api_section_html() {
		printf( '<p>%s</p>', __( 'Configure your Elasticsearch connection settings below:','african-research' ) );
	}

	public function color_field( $args ) {
		$african_research_visual_settings = african_research_visual_settings();
		$value = isset($african_research_visual_settings[$args['label_for']]) ? $african_research_visual_settings[$args['label_for']] : ''; 
		$label = isset($args['description']) ? $args['description'] : ''; 
		?>
			<input class="regular-text ar-colorpicker" type="text" name="african_research_visual_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="<?php _e($value); ?>">
		<?php 
			if(!empty($label)) { 
				echo '<p class="description">'.$label.'</p>';
			}
	}

	public function font_size_field( $args ) {
		$african_research_visual_settings = african_research_visual_settings();
		
		$value = isset($african_research_visual_settings[$args['label_for']]) ? $african_research_visual_settings[$args['label_for']] : 0;
		$label = isset($args['description']) ? $args['description'] : ''; 
		?>
			<p><input class="inline-font-size-input" type="range" min="0" max="100" value="<?php esc_attr_e($value); ?>" name="african_research_visual_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" oninput="<?php esc_attr_e($args['label_for']); ?>.innerText = this.value"><span class="inline-font-size"><span id="<?php esc_attr_e($args['label_for']); ?>"><?php esc_attr_e($value); ?></span>px</span></p>
		<?php
			if(!empty($label)) { 
				echo '<p class="description">'.$label.'</p>';
			}
	}

	public function checkbox_field( $args ) {
		$african_research_visual_settings = african_research_visual_settings();

		$value = isset($african_research_visual_settings[$args['label_for']]) ? $african_research_visual_settings[$args['label_for']] : '';
		?>
		<label class="ar-switch">
			<input type="checkbox" class="ar-checkbox" name="african_research_visual_settings[<?php esc_attr_e( $args['label_for'] ); ?>]" id="<?php esc_attr_e( $args['label_for'] ); ?>" value="on" <?php if($value == "on"){ _e('checked'); } ?>>
			<span class="ar-slider ar-round"></span>
		</label>
		<?php
	}

    public function sanitize_default_settings($input) {
		$new_input = array();

		if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( $_REQUEST['_wpnonce'], 'african_research_visual_group-options' ) ) {
			if(is_array($input)) {
				foreach($input as $k=>$v) {
					if(is_string($v)) {
						$new_input[$k] = sanitize_text_field($input[$k]); # strings
					} else if(is_numeric($v)) {
						$new_input[$k] = intval($input[$k]); # number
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