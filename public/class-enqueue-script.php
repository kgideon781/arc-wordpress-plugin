<?php
/**
 * The enqueue scripts functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/public
 */
class AR_Enqueue {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}
	
	// WPML multilanguage support for default content pages
	public function get_wpml_page_base() {
		
		# default (english)
		$list = array(
			'arPaperBase' => 'paper', 
			'arAuthorBase' => 'author', 
			'arInstitutionBase' => 'institution', 
			'arSponsorBase' => 'sponsor', 
			'arSummaryBase' => 'summary',
			'arCountryBase' => 'country',
			'arJournalBase' => 'journal'
		);				

		// add wpml cookie language support
		// https://wpml.org/documentation/support/browser-cookies-stored-wpml/
		if(function_exists('icl_get_languages') && isset($_COOKIE['wp-wpml_current_language']) && !empty($_COOKIE['wp-wpml_current_language'])) {
			$lang_code = sanitize_text_field($_COOKIE['wp-wpml_current_language']);			
			foreach ($list as $var=>&$slug) {
				$translated_page_id = apply_filters('wpml_object_id', get_page_by_path($slug)->ID, 'page', false, $lang_code);
				if ($translated_page_id) {
					$translated_base = get_permalink($translated_page_id);
					if(!empty($translated_base)) {
						$list[$var] = $translated_base;
					}
				} else {
					# default language fallback
					$list[$var] = get_permalink(get_page_by_path($slug));
				}
			}
		} else {
			# convert defaults to permalink
			foreach ($list as &$path) { $path = get_permalink(get_page_by_path($path)); }
			unset($path);
		}
				
		# return $this->get_wpml_page_base();
		return $list;
	}
	
	
	// WPML multilanguage support to get current page language code
	public function get_wpml_get_current_language_code() {
		
		# default (english)
		$lang_code = 'en';				

		// add wpml cookie language support
		// https://wpml.org/documentation/support/browser-cookies-stored-wpml/
		if(function_exists('icl_get_languages') && isset($_COOKIE['wp-wpml_current_language']) && !empty($_COOKIE['wp-wpml_current_language'])) {
			$lang_code = sanitize_text_field($_COOKIE['wp-wpml_current_language']);
		}
		
		# return $this->get_wpml_get_current_language_code();
		return $lang_code;
	}
	
	// WPML multilanguage support to get current page language locale
	public function get_wpml_get_current_language_locale() {
		
		# default (english)
		$lang_loc = 'en_US';				

		// add wpml cookie language support
		// https://wpml.org/documentation/support/browser-cookies-stored-wpml/
		if(function_exists('icl_get_languages') && isset($_COOKIE['wp-wpml_current_language']) && !empty($_COOKIE['wp-wpml_current_language'])) {
			foreach(apply_filters( 'wpml_active_languages', null ) as $lv) {
			  if ($lv['active']) { $lang_loc = $lv['default_locale']; break; }
			}
		}
				
		# return $this->get_wpml_get_current_language_locale();
		return $lang_loc;
	}
		

    /**
     * Dequeue and Deregister elementor scirpts
     */
    public function xtra_remove_parent_assets() {
    
        if (apply_filters('hello_elementor_enqueue_style', true)) {
            wp_dequeue_style('hello-elementor' );
            wp_deregister_style('hello-elementor' );
        }
    
        if (apply_filters('hello_elementor_enqueue_theme_style', true)) {
            wp_dequeue_style('hello-elementor-theme-style');
            wp_deregister_style('hello-elementor-theme-style');
        }
    
        wp_dequeue_script('hello-elementor');
        wp_deregister_script('hello-elementor');
    }

    /**
     * Dequeue and Deregister elementor icons script
     */
    public function elementor_after_register_style() {
        foreach( [ 'solid', 'regular', 'brands' ] as $style ) {
          wp_deregister_style( 'elementor-icons-fa-'.$style );
        }
    }

    /**
     * Enqueue all assets
     */
    public function xtra_child_enqueues() {
        if (!is_admin()) {
			
			# visual settings
            $ar_visual_settings = african_research_visual_settings();
			
			# main colors
			$main_color_prefix = 'main_color_';
			$main_colors = array_filter($ar_visual_settings, function($key) use ($main_color_prefix) {
				return strncmp($key, $main_color_prefix, strlen($main_color_prefix)) === 0;
			}, ARRAY_FILTER_USE_KEY);
            			
			# charts colors
			$chart_color_prefix = 'color_chart_';
			$chart_colors = array_filter($ar_visual_settings, function($key) use ($chart_color_prefix) {
				return strncmp($key, $chart_color_prefix, strlen($chart_color_prefix)) === 0;
			}, ARRAY_FILTER_USE_KEY);
			
			# widget colors
			$widget_color_prefix = 'widget_color_';
			$widget_colors = array_filter($ar_visual_settings, function($key) use ($widget_color_prefix) {
				return strncmp($key, $widget_color_prefix, strlen($widget_color_prefix)) === 0;
			}, ARRAY_FILTER_USE_KEY);
			
			# widget sizes
			$widget_size_prefix = 'widget_size_';
			$widget_sizes = array_filter($ar_visual_settings, function($key) use ($widget_size_prefix) {
				return strncmp($key, $widget_size_prefix, strlen($widget_size_prefix)) === 0;
			}, ARRAY_FILTER_USE_KEY);
			
			# ensure widget sizes are integers
			$widget_sizes = array_map('intval', $widget_sizes);
						
						
			# start inline style
            $visual_settings_css = ':root {';
			
			# append main colors
			foreach($main_colors as $k=>$v) {
				$key = str_replace($main_color_prefix, '--ar-main-color-', $k);
				$value = isset($v) && !empty($v) ? $v : "#393732";
				$visual_settings_css.= $key.':'.esc_attr($value).';';
			}
			
			# append chart colors
			foreach($chart_colors as $k=>$v) {
				$key = str_replace($chart_color_prefix, '--ar-chart-color-', $k);
				$value = isset($v) && !empty($v) ? $v : "#393732";
				$visual_settings_css.= $key.':'.esc_attr($value).';';
			}
			
			# append widget colors
			foreach($widget_colors as $k=>$v) {
				$key = str_replace($widget_color_prefix, '--ar-widget-color-', $k);
				$value = isset($v) && !empty($v) ? $v : "#393732";
				$visual_settings_css.= $key.':'.esc_attr($value).';';
			}
			
			# append widget sizes
			foreach($widget_sizes as $k=>$v) {
				$key = str_replace($widget_size_prefix, '--ar-widget-size-', $k);
				$value = isset($v) && !empty($v) ? $v : 16;
				$visual_settings_css.= $key.':'.intval($value).'px;';
				if($value > 12) {
					$lineHeight = $value > 20 ? $value + 10 : $value + 7;
					$visual_settings_css.= $key.'-lh:'.$lineHeight.'px;';
				} else {
					$visual_settings_css.= $key.'-lh: 24px;';
				}
			}
			
			# end inline style
            $visual_settings_css.= '}';

            # Add the inline CSS after the theme's main stylesheet
			wp_register_style( $this->plugin_name . '-visual-settings', false );
			wp_enqueue_style( $this->plugin_name . '-visual-settings' );
            wp_add_inline_style( $this->plugin_name . '-visual-settings', $visual_settings_css);
			
            # base
            $stb = plugin_dir_url( __FILE__ );
            $cfb = 'https://cdnjs.cloudflare.com/ajax/libs/';
            $jdb = 'https://cdn.jsdelivr.net/npm/';
            $v = filemtime(__FILE__);
			
			
			# disable specific modules conditionally
			$dis_mod_prefix = 'module_disable_';
			$dis_mod = array_filter($ar_visual_settings, function($key) use ($dis_mod_prefix) {
				return strncmp($key, $dis_mod_prefix, strlen($dis_mod_prefix)) === 0;
			}, ARRAY_FILTER_USE_KEY);						
			
            # disable bootstrap
			$ckey = $dis_mod_prefix.'bootstrap';
			if(!is_array($dis_mod) || (is_array($dis_mod) && !isset($dis_mod[$ckey]) || $dis_mod[$ckey] != 'on')) {
				
				wp_enqueue_script( $this->plugin_name .'-bootstrap', esc_url( $cfb.'bootstrap/5.3.3/js/bootstrap.bundle.min.js' ), array( 'jquery' ), $this->version);
								
				wp_enqueue_style( $this->plugin_name . '-bootstrap-reboot', esc_url( $cfb.'bootstrap/5.3.3/css/bootstrap-reboot.min.css' ), array(), $this->version, 'all');
				wp_enqueue_style( $this->plugin_name . '-bootstrap', esc_url( $cfb.'bootstrap/5.3.3/css/bootstrap.min.css' ), array(), $this->version, 'all');
				
				wp_enqueue_script( $this->plugin_name . '-bootstrap-slider', esc_url( $cfb.'bootstrap-slider/11.0.2/bootstrap-slider.min.js' ), array( 'jquery' ), $this->version );
				wp_enqueue_style( $this->plugin_name . '-bootstrap-slider', esc_url( $cfb.'bootstrap-slider/11.0.2/css/bootstrap-slider.css' ), array(), $this->version, 'all' );
				
			}
			
			
            # disable fontawesome	
			$ckey = $dis_mod_prefix.'fontawesome';
			if(!is_array($dis_mod) || (is_array($dis_mod) && !isset($dis_mod[$ckey]) || $dis_mod[$ckey] != 'on')) {
				wp_enqueue_style( $this->plugin_name . '-fa', esc_url( $cfb.'font-awesome/6.5.2/css/all.min.css' ), array(), $this->version, 'all');
            }
						
			# disable charts libraries
			$ckey = $dis_mod_prefix.'charts_libs';
			if(!is_array($dis_mod) || (is_array($dis_mod) && !isset($dis_mod[$ckey]) || $dis_mod[$ckey] != 'on')) {
                
				wp_enqueue_script( $this->plugin_name . '-apexcharts', esc_url( $cfb.'apexcharts/3.49.2/apexcharts.min.js' ), array('jquery'), $this->version);   
				wp_enqueue_script( $this->plugin_name . '-jqcloud', esc_url($jdb.'jqcloud2@2.0.3/dist/jqcloud.min.js' ), array('jquery'), $this->version);
				wp_enqueue_style( $this->plugin_name . '-apexcharts', esc_url( $cfb.'apexcharts/3.49.2/apexcharts.min.css'), array(), $this->version, 'all');
				wp_enqueue_style( $this->plugin_name . '-jqcloud', esc_url( $jdb.'jqcloud2@2.0.3/dist/jqcloud.min.css' ), array(), $this->version, 'all');
			
            }
			
			
			# SheetJS (required for exporting to csv, excel)
			# https://sheetjs.com/
			wp_enqueue_script( $this->plugin_name . '-sheetjs', 'https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js', array('jquery'), $this->version);
			
			# Print.js (required for printing to pdf)
			# https://printjs.crabbly.com/
			# https://ekoopmans.github.io/html2pdf.js/
			wp_enqueue_script( $this->plugin_name . '-printjs', 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js', array('jquery'), null);
			
			
			# plugin css
			$ver = intval(filemtime(plugin_dir_path(__FILE__) . 'assets/css/plugin.css'));
			if($ver === 0) { $ver = $this->version; }
			wp_enqueue_style( $this->plugin_name . '-plugin', esc_url( $stb.'assets/css/plugin.css' ), array(), $ver, 'all');
				
			# plugin scripts
			$ver = intval(filemtime(plugin_dir_path(__FILE__) . 'assets/js/plugin.js'));
			if($ver === 0) { $ver = $this->version; }
			wp_enqueue_script( $this->plugin_name . '-plugin', $stb.'assets/js/plugin.js', array('jquery'), $ver);
				
			# inline script: call as arAjax.ajaxurl in ajax scripts
			wp_localize_script($this->plugin_name . '-plugin', 'arAjax', array('ajaxurl' => admin_url('admin-ajax.php')));
			wp_localize_script($this->plugin_name . '-plugin', 'arLangCode',  $this->get_wpml_get_current_language_code());
			wp_localize_script($this->plugin_name . '-plugin', 'arLangLocale',  $this->get_wpml_get_current_language_locale());
			
			# define base urls
			$list = $this->get_wpml_page_base();
			if(is_array($list) && count($list) > 0) {
				foreach($list as $k=>$v) {
					wp_localize_script($this->plugin_name . '-plugin', $k, $v);
				}
			}
			
			# filter labels with translation support
			$filter_names = [
				'study_broad_discipline' => __('Broad Discipline', 'african-research'),
				'study_sustainable_goals' => __('Sustainable Goals', 'african-research'),
				'study_research_areas' => __('Research Areas', 'african-research'),
				'study_age_group' => __('Participants Age', 'african-research'),
				'study_gender' => __('Participants Gender', 'african-research'),
				'study_countries' => __('Research Locations', 'african-research'),
				'study_design' => __('Study Design', 'african-research'),
				'study_approach' => __('Study Approach', 'african-research'),
				'uploads_format' => __('Material Format', 'african-research'),
				'affiliations' => __('Institutions', 'african-research')
			];
			
			# add them
			wp_localize_script($this->plugin_name . '-plugin','arFilterNames', array('filterNames' => $filter_names));
						
			# flag-icons
			# https://github.com/lipis/flag-icons
			wp_enqueue_style( $this->plugin_name . '-flag-icons', esc_url( $cfb.'flag-icon-css/7.2.3/css/flag-icons.min.css'), array(), $this->version, 'all');			
        
        }
    }
}