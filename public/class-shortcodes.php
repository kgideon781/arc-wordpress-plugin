<?php
/**
 * The shortcodes functionality of the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/public
 */
class AR_Public_Shortcodes {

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

    /**
     * Generate all shortcodes
     */
    public function elastic_shortcodes() {
        
		# defaults
		global $post;
		$error_html = ''; 	
		$form_html = ''; 	
		$content_html = ''; 	
		$widget_html = '';		
        $active_shortcodes = array();
		
		# loader-progress icon
		$loader_url = AFRICAN_RESEARCH_DIR_URL .'public/assets/images/3-dots-bounce.svg';

		# chart colors
		$chart_colors = json_encode(ar_get_charts_colors_array());

        # content shortcodes
        $content_sts = [
            'ar_get_bibliometrics',
            'ar_get_publications_search',
			'ar_get_entity_search',
			
			'ar_get_single_author_page',
            'ar_get_single_institution_page',
            'ar_get_single_sponsor_page',
            'ar_get_single_paper_page',
            'ar_get_single_ai_summary_page',
			
			'ar_get_institutions_directory_page'       
        ];
		
		# add shortcodes to active shortcodes
        if (!is_admin() && is_page() && is_object($post) && isset($post->post_content)) {
            foreach ($content_sts as $shortcode) {
                $shortcode_tag = '['.$shortcode.']';
                if(strpos($post->post_content, $shortcode_tag) !== false) {
                    $active_shortcodes[] = $shortcode;
                }
            }
        }
		
		
		
		
		# bibliometrics page
        if(in_array('ar_get_bibliometrics', $active_shortcodes)) {
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.bibliometrics.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/bibliometrics.php';
        }
		
		
		# publications search
        if(in_array('ar_get_publications_search', $active_shortcodes)) {
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/search.publications.php';
        }
		
		
		# entity search
        if(in_array('ar_get_entity_search', $active_shortcodes)) {
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.entity.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/search.entity.php';
        }
		
		
		# single author page
        if(in_array('ar_get_single_author_page', $active_shortcodes)) {
						
			# Extract the ID from the URL
            global $wp;
            $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
            $matches = array();
            preg_match('/\/(\d{10})\/$/', $current_url, $matches);
            if (isset($matches[1])) {
                $author_id = intval($matches[1]);
                if($author_id > 0) { 
				
					# search form
					$search_request_action = 'get_entity';
					$search_request_placeholder = __( 'Search Authors by name', 'african-research' );
					$params = array( 'types' => 'authors', 'src' => 'name', 'limit'=> 10 );
					
					# include
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.autocomplete.entity.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/bibliometrics.authors.php';
                }
            }
			
        }
		
		
		# single institution page
        if(in_array('ar_get_single_institution_page', $active_shortcodes)) {
			
			# Extract the ID from the URL
            global $wp;
            $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
            $matches = array();
            preg_match('/\/(\d{10})\/$/', $current_url, $matches);
            if (isset($matches[1])) {
                $institution_id = intval($matches[1]);
                if($institution_id > 0) { 
				
					# search form
					$search_request_action = 'get_entity';
					$search_request_placeholder = __( 'Search Institutions by name', 'african-research' );
					$params = array( 'types' => 'institutions', 'src' => 'name', 'limit'=> 10 );
					
					# include
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.autocomplete.entity.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/bibliometrics.institutions.php';
				}
            }
        }
		
		
        # single sponsor page
        if(in_array('ar_get_single_sponsor_page', $active_shortcodes)) {
			
			# Extract the ID from the URL
            global $wp;
            $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
            $matches = array();
            preg_match('/\/(\d{10})\/$/', $current_url, $matches);
            if (isset($matches[1])) {
                $sponsor_id = intval($matches[1]);
                if($sponsor_id > 0) { 
					
					# search form
					$search_request_action = 'get_entity';
					$search_request_placeholder = __( 'Search Sponsors by name', 'african-research' );
					$params = array( 'types' => 'sponsors', 'src' => 'name', 'limit'=> 10 );
					
					# include
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.autocomplete.entity.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/bibliometrics.sponsors.php';
				}
            }
        }
		
		
        # paper page
		if(in_array('ar_get_single_paper_page', $active_shortcodes)) {
			
			# Extract the ID from the URL
            global $wp;
            $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
            $matches = array();
            preg_match('/\/([a-f0-9]{64})\/$/', $current_url, $matches);
            if (isset($matches[1])) {
                $paper_id = sanitize_text_field($matches[1]);
                if (!empty($paper_id)) {
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/paper.php';
                }
            }
        }
        
	    		
		# summary page
        if(in_array('ar_get_single_ai_summary_page', $active_shortcodes)) {
			
			# Extract the ID from the URL
            global $wp;
            $current_url = trailingslashit(home_url(add_query_arg(array(), $wp->request)));
            $matches = array();
            preg_match('/\/([a-f0-9]{64})\/$/', $current_url, $matches);
            if (isset($matches[1])) {
                $summary_id = sanitize_text_field($matches[1]);
                if (!empty($summary_id)) {
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
					require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/summary.php';
                }
            }
        }
		
        
        # institutions directory
        if(in_array('ar_get_institutions_directory_page', $active_shortcodes)) {
			
            # search form
			$search_request_action = 'get_entity';
			$search_request_placeholder = __( 'Search Institutions by name', 'african-research' );
			$params = array( 'types' => 'institutions', 'src' => 'name', 'limit'=> 10 );		
			
			# include
			require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/share.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/ui/search.autocomplete.entity.php';
            require_once AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/search.directory.php';
        }
		
		
        /** Add shortcodes to WordPress */
        foreach ($active_shortcodes as $k => $shortcode) {
            add_shortcode($shortcode, function() use ($content_html) {
                return $content_html;
            });
        }

    }
}