<?php
/**
 * Plugin Name: 	  African Research
 * Plugin URI: 		  https://www.upwork.com/freelancers/raulpeixoto
 * Description: 	  African Research offers integration with Africahied API for displaying academic content and metrics pages on WordPress sites.
 * Version: 		  2.6.1
 * Author: 			  Raul P.
 * Contributors:      Raul P., Rajanikant
 * Text Domain: 	  african-research
 * Domain Path: 	  /languages/
 * Requires at least: 6.0
 * Requires PHP: 	  8.0
 * License: 		  GPL3 or later for non-profit
 * 					  License required for commercial use
*/

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if ( ! defined( 'AFRICAN_RESEARCH_DIR' ) ) {
	define( 'AFRICAN_RESEARCH_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'AFRICAN_RESEARCH_DIR_URL' ) ) {
	define( 'AFRICAN_RESEARCH_DIR_URL', plugins_url('/',  __FILE__ ) );
}


/**
 * Currently plugin version.
 */
define( 'AFRICAN_RESEARCH_VERSION', '2.6.1' );


# load translation strings
function african_research_load_textdomain() {
    load_plugin_textdomain( 'african-research', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}
add_action( 'plugins_loaded', 'african_research_load_textdomain' );


# Define connection settings
$african_research_api_settings = get_option( 'african_research_api_settings', array( 'api_key' => '', 'openai_api_key' => '', 'api_search_type' => 'broad', 'api_ai_model' => 'openai|gpt-4o-mini') );

define( 'API_KEY', sanitize_text_field($african_research_api_settings['api_key']));
define( 'OPENAI_API_KEY', sanitize_text_field($african_research_api_settings['openai_api_key']) );
define( 'API_SEARCH_TYPE', sanitize_text_field($african_research_api_settings['api_search_type']));
define( 'API_ENDPOINT', 'https://api-v2.africahied.com/' );
define( 'API_AI_MODEL', sanitize_text_field($african_research_api_settings['api_ai_model']));

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-african-research-activator.php
 */
function activate_african_research() {
	require_once AFRICAN_RESEARCH_DIR . 'includes/class-african-research-activator.php';
	AR_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-african-research-deactivator.php
 */
function deactivate_african_research() {
	require_once AFRICAN_RESEARCH_DIR . 'includes/class-african-research-deactivator.php';
	AR_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_african_research' );
register_deactivation_hook( __FILE__, 'deactivate_african_research' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require AFRICAN_RESEARCH_DIR . 'includes/class-african-research.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    2.6.1
 */
function run_african_research() {

	$plugin = new AR();
	$plugin->run();

}
run_african_research();