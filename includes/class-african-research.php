<?php
/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://research-nexus.net/
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    AR
 * @subpackage AR/includes
 */
class AR {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      AR_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'AFRICAN_RESEARCH_VERSION' ) ) {
			$this->version = AFRICAN_RESEARCH_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'african-research';

		$this->load_dependencies();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_enqueue_script();
		$this->define_ajax();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - AR_Loader. Orchestrates the hooks of the plugin.
	 * - AR_i18n. Defines internationalization functionality.
	 * - AR_Admin. Defines all hooks for the admin area.
	 * - AR_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once AFRICAN_RESEARCH_DIR . 'includes/class-african-research-loader.php';

		/**
		 * The common functions for African Research
		 */
		require_once AFRICAN_RESEARCH_DIR . 'includes/african-research-functions.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once AFRICAN_RESEARCH_DIR . 'admin/class-african-research-admin.php';

		/**
		 * The class responsible for admin African Research options
		 */
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-api-settings.php';
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-visual-settings.php';
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-shortcodes-settings.php';
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-css-settings.php'; 
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-js-settings.php'; 
		require_once AFRICAN_RESEARCH_DIR . 'admin/settings/african-research-code-embed-settings.php'; 

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once AFRICAN_RESEARCH_DIR . 'public/class-african-research-public.php';

		/**
		 * The class responsible for enqueue scripts of plugin
		 */
		require_once AFRICAN_RESEARCH_DIR . 'public/class-enqueue-script.php';

		/**
		 * The class responsible for shortcodes
		 */
		require_once AFRICAN_RESEARCH_DIR . 'public/class-shortcodes.php';

		/**
		 * The class responsible for ajax callbacks
		 */
		require_once AFRICAN_RESEARCH_DIR . 'public/class-ajax.php';

		$this->loader = new AR_Loader();

	}
	
	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		# Admin Class
		$plugin_admin = new AR_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		$this->loader->add_action( 'admin_menu', $plugin_admin, 'register_api_settings_submenu_page' );

		# Admin Register Settings
		$research_settings 			  = new AR_API_Settings();
		$research_visual_settings 	  = new AR_Visual_Settings();
		$shortcodes 			  	  = new AR_Shortcodes();
		$research_css_settings 		  = new AR_CSS_Settings();
		$research_js_settings 		  = new AR_JS_Settings();
		$research_code_embed_settings = new AR_Code_Embed_Settings();

		$this->loader->add_action( 'admin_init', $research_settings, 'register_api_settings' );
		$this->loader->add_action( 'admin_init', $research_visual_settings, 'register_visual_settings' );
		$this->loader->add_action( 'admin_init', $shortcodes, 'register_shortcodes_settings' );
		$this->loader->add_action( 'admin_init', $research_css_settings, 'register_css_settings' );
		$this->loader->add_action( 'admin_init', $research_js_settings, 'register_js_settings' );
		$this->loader->add_action( 'admin_init', $research_code_embed_settings, 'register_code_embed_settings' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		# Pulic Class
		$plugin_public = new AR_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_footer', $plugin_public, 'add_custom_css_js_code_embed_footer', 999 );
		$this->loader->add_action( 'init', $plugin_public, 'ar_custom_rewrite_rule', 10, 0 );
		
		$this->loader->add_filter( 'query_vars', $plugin_public, 'ar_add_query_vars', 10, 1 );

		# Public Shortcodes
		$plugin_shortcodes = new AR_Public_Shortcodes( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'template_redirect', $plugin_shortcodes, 'elastic_shortcodes' );
	}

	/**
	 * Define enqueue scripts hooks related to public-facing scripts
	 */
	private function define_enqueue_script() {

		# Enqueue plugin scripts
		$plugin_enqueue = new AR_Enqueue( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_enqueue, 'xtra_remove_parent_assets', 999 );
		$this->loader->add_action( 'elementor/frontend/after_register_styles', $plugin_enqueue, 'elementor_after_register_style', 20 );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_enqueue, 'xtra_child_enqueues', 9999 );
	}

	/**
	 * Define ajax hooks
	 */
	private function define_ajax() {
		
		# Ajax response callbacks
		$plugin_ajax = new AR_Ajax( $this->get_plugin_name(), $this->get_version() );

		$ajax_actions = [ 
			'get_entity', 					# author, institution, sponsor, paper
			'get_autocomplete_entity',		# same, but for autocomplete
			'get_paper_by_id',				# paper info for single paper pages
			'find_papers_and_metrics', 		# for searches, metrics and aggregations
			'get_ai_task_by_id',			# request AI task by ID
			'create_ai_task_by_entity_id', 	# create AI task by entity
			'get_author_network',			# get author network by id for linkages and clusters
		];

		foreach ($ajax_actions as $key => $action) {
			$this->loader->add_action( sprintf( 'wp_ajax_%s', $action ), $plugin_ajax, $action );
			$this->loader->add_action( sprintf( 'wp_ajax_nopriv_%s', $action ), $plugin_ajax, $action );
		}
				
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    AR_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}
}