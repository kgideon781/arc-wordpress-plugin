<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    AR
 * @subpackage AR/admin
 */
class AR_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		
		$this->version = $version;
		$this->plugin_name = $plugin_name;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles($hook) {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in AR_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The AR_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if($hook == 'african-research_page_ar-shortcodes') {
			wp_enqueue_style( $this->plugin_name . '-bootstrap' , 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css', array(), $this->version, 'all' );
			wp_enqueue_style( $this->plugin_name . '-jquery-ui' , 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.3/themes/base/jquery-ui.min.css', array(), $this->version, 'all' );
		}
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/african-research-admin.css', array(), $this->version, 'all' );
		if($hook == 'african-research_page_ar-css-settings' || $hook == 'african-research_page_ar-js-settings' || $hook == 'african-research_page_ar-code-embed-settings') {
			wp_enqueue_code_editor( array( 'type' => 'text/html' ) );
		}
		if($hook == 'african-research_page_ar-visual-settings') {
			wp_enqueue_style('wp-color-picker');
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts($hook) {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in AR_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The AR_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if($hook == 'african-research_page_ar-visual-settings') {
			wp_enqueue_script('wp-color-picker');
		}
		if($hook == 'african-research_page_ar-shortcodes') {
			wp_enqueue_script( $this->plugin_name . '-bootstrap', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js', array( 'jquery' ), $this->version, false );
			wp_enqueue_script( $this->plugin_name . '-jquery-ui', 'https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.3/jquery-ui.min.js', array( 'jquery' ), $this->version, false );
		}
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/african-research-admin.js', array( 'jquery' ), $this->version, false );

	}

	public function register_api_settings_submenu_page() {
		$research_settings 			= new AR_API_Settings();
		$research_visual_settings 	= new AR_Visual_Settings();
		$shortcodes_settings 		= new AR_Shortcodes();
		$research_css_settings 		= new AR_CSS_Settings();
		$research_js_settings 		= new AR_JS_Settings();
		$research_code_embed_settings = new AR_Code_Embed_Settings();
		
		add_menu_page(
			__( 'African Research', 'african-research' ),
			__( 'African Research', 'african-research' ),
			'manage_options',
			'african-research',
			null,
			'dashicons-admin-settings',
			26
		);
		
		add_submenu_page('african-research', __( 'API Settings', 'african-research' ), __( 'API Settings', 'african-research' ), 'manage_options', 'african-research', array( $research_settings, 'api_settings_callback' ) );			
		add_submenu_page('african-research', __( 'Visual Settings', 'african-research' ), __( 'Visual Settings', 'african-research' ), 'manage_options', 'ar-visual-settings', array( $research_visual_settings, 'api_visual_settings_callback' ) );
		add_submenu_page('african-research', __( 'Shortcodes', 'african-research' ), __( 'Shortcodes', 'african-research' ), 'manage_options', 'ar-shortcodes', array( $shortcodes_settings, 'shortcodes_callback' ) );
		add_submenu_page('african-research', __( 'Custom CSS', 'african-research' ), __( 'Custom CSS', 'african-research' ), 'manage_options', 'ar-css-settings', array( $research_css_settings, 'css_settings_callback' ) );
		add_submenu_page('african-research', __( 'Custom JS', 'african-research' ), __( 'Custom JS', 'african-research' ), 'manage_options', 'ar-js-settings', array( $research_js_settings, 'js_settings_callback' ) );
		add_submenu_page('african-research', __( 'Code Embed', 'african-research' ), __( 'Code Embed', 'african-research' ), 'manage_options', 'ar-code-embed-settings', array( $research_code_embed_settings, 'code_embed_settings_callback' ) );
	}
}