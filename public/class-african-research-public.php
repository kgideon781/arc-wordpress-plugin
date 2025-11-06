<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    AR
 * @subpackage AR/public
 */
class AR_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since      1.0.0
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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		// Hook into WPML filters
		if (function_exists('icl_get_languages')) {
			add_filter('icl_ls_languages', array($this, 'preserve_wpml_language_switcher_urls'), 10, 1);
		}
		
		// Hook into Polylang filters
        if (function_exists('pll_the_languages')) {
            add_filter('pll_languages_list', array($this, 'preserve_polylang_language_switcher_urls'), 10, 1);
        }

	}

	/**
	 * Internal style / scripts in footer
	 */
	public function add_custom_css_js_code_embed_footer() {
		$custom_css_options  = african_research_custom_css();
		$custom_js_options   = african_research_custom_js();
		$custom_html_options = african_research_code_embed();

		if(isset($custom_css_options['custom_css']) && !empty($custom_css_options['custom_css'])) {
			printf( '<style type="text/css">%s</>', htmlspecialchars_decode( $custom_css_options['custom_css'] ) );
		}

		if(isset($custom_js_options['custom_js']) && !empty($custom_js_options['custom_js'])) {
			printf( '<script type="text/javascript">%s</script>', htmlspecialchars_decode( $custom_js_options['custom_js'] ) );
		}		

		if(isset($custom_html_options['custom_code_embed']) && !empty($custom_html_options['custom_code_embed'])) {
			printf( '%s', htmlspecialchars_decode( $custom_html_options['custom_code_embed'] ) );
		}
	}
	
	
	public function ar_custom_rewrite_rule() {
		
		// english pages
		$pages = array(
			'paper' => '([a-fA-F0-9]{64})',
			'author' => '([0-9]+)',
			'institution' => '([0-9]+)',
			'sponsor' => '([0-9]+)',
			'summary' => '([a-fA-F0-9]{64})'
		);

		// Check if WPML is active
		if (function_exists('icl_get_languages')) {
			$languages = icl_get_languages('skip_missing=0');

			if (!empty($languages)) {
				foreach ($languages as $lang) {
					$lang_code = $lang['language_code'];
					foreach ($pages as $page => $pattern) {
						$translated_page_id = apply_filters('wpml_object_id', get_page_by_path($page)->ID, 'page', false, $lang_code);
						if ($translated_page_id) {
							$translated_page_slug = get_post_field('post_name', $translated_page_id);
							$pages[$translated_page_slug] = $pattern;
						}
					}
				}
			}
		}
				
		// Rewrite rules for all slugs
		foreach ($pages as $page => $pattern) {
			add_rewrite_rule("^{$page}/{$pattern}/?", "index.php?pagename={$page}&{$page}_id=\$matches[1]", 'top');
		}
	}



	public function ar_add_query_vars( $vars ) {
		$vars[] = 'paper_id';
		$vars[] = 'author_id';
		$vars[] = 'institution_id';
		$vars[] = 'sponsor_id';
		$vars[] = 'summary_id';
		return $vars;
	}
	
	
	# Preserve the dynamic segment in the language switcher URLs
	public function get_wpml_page_slugs() {
		
		# english pages
		$slugs = array('paper', 'author', 'institution', 'sponsor', 'summary');	

		// Check if WPML is active
		if (function_exists('icl_get_languages')) {
						
			# get active languages
			global $wpdb;

			// Prepare the query
			$query = "
				SELECT language_code
				FROM {$wpdb->prefix}icl_translations
				WHERE trid = (
					SELECT trid
					FROM {$wpdb->prefix}icl_translations
					WHERE element_type = 'post_page'
					AND element_id = (
						SELECT option_value
						FROM {$wpdb->prefix}options
						WHERE option_name = 'page_on_front'
						LIMIT 1
					)
				)
			";

			// Execute the query, language codes into an array
			$results = $wpdb->get_results($query, ARRAY_A);
			$languages = array_column($results, 'language_code');
			//$languages = array('fr', 'en');

			if (!empty($languages)) {
				foreach ($languages as $lang) {
					$lang_code = $lang;
					foreach ($slugs as $slug) {
						$translated_page_id = apply_filters('wpml_object_id', get_page_by_path($slug)->ID, 'page', false, $lang_code);
						if ($translated_page_id) {
							$translated_page_slug = get_post_field('post_name', $translated_page_id);
							$slugs[$translated_page_slug] = $translated_page_slug;
						}
					}
				}
			}
		}
				
		# return $this->get_wpml_page_slugs();
		return array_values(array_unique($slugs));
	}
	
	# Preserve the dynamic segment in the language switcher URLs
	public function preserve_wpml_language_switcher_urls($languages) {
		
		# english pages
		$excluded_pages = $this->get_wpml_page_slugs();
		
		# Extract the ID from the URL
        global $wp;
        $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
		
		# match special pages?
		foreach ($excluded_pages as $excluded_page) {
			if (strpos($current_url, '/'.$excluded_page.'/') !== false) {
				# match 10 digits, or 64 chars
				preg_match('/([a-f0-9]{64}|\b\d{10}\b)/', $current_url, $matches);
				if (!empty($matches)) {
					$doc_id = $matches[0];
					// Modify the URLs in the language switcher
					foreach ($languages as &$language) {
						$language['url'] = $language['url'] . $doc_id.'/';
					}
					
				}
				
				break;
			}
		}
		
		return $languages;
	}
	
}
