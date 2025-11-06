<?php
/**
 * Class to generate all ajax response for the plugin.
 *
 * @since      1.0.0
 *
 * @package    AR
 * @subpackage AR/public
 */
class AR_Ajax {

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
	
	
	// function to append a lang param to the ajax calls
	public function add_language_request_to_params($params) {
		
		// add wpml cookie language support
		// https://wpml.org/documentation/support/browser-cookies-stored-wpml/
		
		# default (english)
		$params['lang'] = 'en_US';				

		// add wpml cookie language support
		// https://wpml.org/documentation/support/browser-cookies-stored-wpml/
		if(function_exists('icl_get_languages') && isset($_COOKIE['wp-wpml_current_language']) && !empty($_COOKIE['wp-wpml_current_language'])) {
			foreach(apply_filters( 'wpml_active_languages', null ) as $lv) {
			  if ($lv['active']) { $params['lang'] = $lv['default_locale']; break; }
			}
		}
						
		return $params;
	}
	
	
	
	
	# get entity info
	public function get_entity() {
		
		// Retrieve and sanitize GET parameters
		$params = array(
			'src' => isset($_GET['src']) ? sanitize_text_field($_GET['src']) : '',
			'types' => isset($_GET['types']) ? sanitize_text_field($_GET['types']) : '',
			'search' => isset($_GET['search']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['search'], 'ENT_QUOTES')))) : '',
			'countries' => isset($_GET['countries']) ? sanitize_text_field($_GET['countries']) : '',
			'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 0,
			'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0
		);		
		
		// overwrite based on src
		if (!empty($params['src']) && !empty($params['search'])) {
			if($params['src'] === 'name') { 
				$params['name'] = $params['search']; 
			} else { 
				$params['kwd'] = $params['search']; 
			}
			unset($params['src']);
			unset($params['search']);
		}
			
		// set limits
		if ($params['limit'] > 1000) { $params['limit'] = 1000; }
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }
		
		// add language param if needed
		$params = $this->add_language_request_to_params($params);

		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		
		# verify keyword early
		if (isset($params['kwd']) && mb_strlen($params['kwd'], 'UTF-8') < 3) {
			$response = array( 'status' => 400, 'message' => 'Minimum of 3 characters required!');
			wp_send_json($response);
			exit();
		}
		
		# verify name early
		if (isset($params['name']) && mb_strlen($params['name'], 'UTF-8') < 3) {
			$response = array( 'status' => 400, 'message' => 'Minimum of 3 characters required!');
			wp_send_json($response);
			exit();
		}
				
		# api call
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT)) {
			
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/find/entity/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	
	# get entity info
	public function get_autocomplete_entity() {
		
		// Retrieve and sanitize GET parameters
		$params = array(
			'src' => isset($_GET['src']) ? sanitize_text_field($_GET['src']) : '',
			'types' => isset($_GET['types']) ? sanitize_text_field($_GET['types']) : '',
			'search' => isset($_GET['search']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['search'], 'ENT_QUOTES')))) : '',
			'countries' => isset($_GET['countries']) ? sanitize_text_field($_GET['countries']) : '',
			'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 0,
			'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0		
		);		
		
		// overwrite based on src
		if (!empty($params['src']) && !empty($params['search'])) {
			if($params['src'] === 'name') { 
				$params['name'] = $params['search']; 
			} else { 
				$params['kwd'] = $params['search']; 
			}
			unset($params['src']);
			unset($params['search']);
		}
			
		// set limits
		if ($params['limit'] > 1000) { $params['limit'] = 1000; }
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }
		
		// add language param if needed
		$params = $this->add_language_request_to_params($params);

		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		
		# verify keyword early
		if (isset($params['kwd']) && mb_strlen($params['kwd'], 'UTF-8') < 3) {
			$response = array( 'status' => 400, 'message' => 'Minimum of 3 characters required!');
			wp_send_json($response);
			exit();
		}
		
		# verify name early
		if (isset($params['name']) && mb_strlen($params['name'], 'UTF-8') < 3) {
			$response = array( 'status' => 400, 'message' => 'Minimum of 3 characters required!');
			wp_send_json($response);
			exit();
		}
				
		# api call
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT)) {
			
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/autocomplete/entity/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
		
	
	# get paper by id
    public function get_paper_by_id() {
		
		// Retrieve and sanitize GET parameters
		$params = array(
			'fields' => isset($_GET['fields']) ? sanitize_text_field($_GET['fields']) : '',
			'id' => isset($_GET['id']) ? sanitize_text_field($_GET['id']) : 0
		);
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }
		
		// add language param if needed
		$params = $this->add_language_request_to_params($params);

		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		# api call
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT) && isset($params['id']) && strlen($params['id']) === 64) {
						
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/get/paper/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	

	# get metrics and data from papers and aggregations
    public function find_papers_and_metrics() {

		// Retrieve and sanitize GET parameters
		$params = array(
			'fields' => isset($_GET['fields']) ? sanitize_text_field(trim($_GET['fields'])) : '',
			'aggs' => isset($_GET['aggs']) ? sanitize_text_field(trim($_GET['aggs'])) : '',
			'kwd' => isset($_GET['kwd']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['kwd'], 'ENT_QUOTES')))) : '',
			'stp' => isset($_GET['stp']) ? sanitize_text_field(trim($_GET['stp'])) : '',
			'yrl' => isset($_GET['yrl']) ? intval(trim($_GET['yrl'])) : '',
			'yrh' => isset($_GET['yrh']) ? intval(trim($_GET['yrh'])) : '',
			'age' => isset($_GET['age']) ? sanitize_text_field(trim($_GET['age'])) : '',
			'gnd' => isset($_GET['gnd']) ? sanitize_text_field(trim($_GET['gnd'])) : '',
			'scc' => isset($_GET['scc']) ? sanitize_text_field(trim($_GET['scc'])) : '',
			'std' => isset($_GET['std']) ? sanitize_text_field(trim($_GET['std'])) : '',
			'sta' => isset($_GET['sta']) ? sanitize_text_field(trim($_GET['sta'])) : '',
			'upl' => isset($_GET['upl']) ? sanitize_text_field(trim($_GET['upl'])) : '',
			'sra' => isset($_GET['sra']) ? sanitize_text_field(trim($_GET['sra'])) : '',
			'stg' => isset($_GET['stg']) ? sanitize_text_field(trim($_GET['stg'])) : '',
			'brd' => isset($_GET['brd']) ? sanitize_text_field(trim($_GET['brd'])) : '',
			'aut' => isset($_GET['aut']) ? sanitize_text_field(trim($_GET['aut'])) : '',
			'ins' => isset($_GET['ins']) ? sanitize_text_field(trim($_GET['ins'])) : '',
			'spn' => isset($_GET['spn']) ? sanitize_text_field(trim($_GET['spn'])) : '',
			'iaf' => isset($_GET['iaf']) ? intval($_GET['iaf']) : '',
			'mat' => isset($_GET['mat']) ? intval($_GET['mat']) : '',
			'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 0,
			'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0,
			'sort' => isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : '',
			'metrics' => isset($_GET['metrics']) ? boolval($_GET['metrics']) : false
		);
		
		// set limits
		if ($params['limit'] > 1000) { $params['limit'] = 1000; }
		if ($params['offset'] > 1000) { $params['offset'] = 1000; }
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }
		
		// add language param if needed
		$params = $this->add_language_request_to_params($params);

		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
						
		# process metrics
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT)) {
						
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/find/papers/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
			
			
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	
	
	# get ai task
    public function get_ai_task_by_id() {
		
		// Retrieve and sanitize GET parameters
		$params = array(
			'id' => isset($_GET['id']) ? sanitize_text_field($_GET['id']) : 0
		);
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }		
		
		// add language param if needed
		$params = $this->add_language_request_to_params($params);
		
		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		# api call
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT) && isset($params['id']) && strlen($params['id']) === 64) {
						
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/get/ai/task/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	
	
	# create an ai task request for entities that have missing fields on demand
	public function create_ai_task_by_entity_id() {
		
		// Retrieve and sanitize GET parameters
		$entity_type = isset($_GET['entity_type']) ? sanitize_text_field($_GET['entity_type']) : '';
		$entity_id = isset($_GET['entity_id']) ? sanitize_text_field($_GET['entity_id']) : '';
		$entity_field = isset($_GET['entity_field']) ? sanitize_text_field($_GET['entity_field']) : '';
		
		# api call
        if (defined('API_ENDPOINT') && defined('API_AI_MODEL') && !empty(API_ENDPOINT) && !empty(API_AI_MODEL) && !empty($entity_type) && !empty($entity_id) && !empty($entity_field)) {
			
			// build data to send
			$ai_provider = 'openai';
			$ai_model = 'gpt-4o';
			$parts = explode('|', API_AI_MODEL);
			if(is_array($parts) && count($parts) === 2) {
				if(!empty($parts[0])) { $ai_provider = $parts[0]; }
				if(!empty($parts[1])) { $ai_model = $parts[1]; }
			}
		
			// Create an associative array with the required data
			$data = array(
				"entity_type" => $entity_type,
				"entity_id" => $entity_id,
				"entity_field" => $entity_field,
				"ai_model" => $ai_model,
				"ai_provider" => $ai_provider,
				"temperature" => 0.2
			);
			
			# overwrite with wp-admin settings
			$app_settings = african_research_api_settings();
			if(is_array($app_settings)) {
				
				if(isset($app_settings['api_ai_provider'])) {
					$arr = explode('|', $app_settings['api_ai_provider']);
					if(count($arr) === 2) {
						$data['ai_provider'] = $arr[0];
						$data['ai_model'] = $arr[1];
					}
				}
				
				if(isset($app_settings['api_ai_temperature'])) {
					$temp = round(floatval($app_settings['api_ai_temperature']), 1);
					if (intval($temp) == $temp) { return intval($temp); }
					$data['temperature'] = $temp;
				}				
				
			}
			

			// Convert the associative array to a JSON string
			$json_data = json_encode($data);			
			
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/create/ai/task/';			
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'POST',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ],
				'body' => $json_data
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					$output = $response_json;
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	
	
	# get author network by author id
    public function get_author_network() {
		
		// Retrieve and sanitize GET parameters
		$params = array(
			'id' => isset($_GET['id']) ? intval($_GET['id']) : 0
		);
		
		// send ai model
		if(defined(API_AI_MODEL) && !empty(API_AI_MODEL)) { $params['aimodel'] = API_AI_MODEL; }
				
		// add language param if needed
		$params = $this->add_language_request_to_params($params);

		// Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		# api call
        if (defined('API_ENDPOINT') && !empty(API_ENDPOINT) && isset($params['id']) && strlen($params['id']) === 10) {
						
			# api endpoint					
			$endpoint = API_ENDPOINT.'v2/get/author_network/';
			if(count($params) > 0) { $endpoint.='?'.http_build_query($params); }
			
			# send request
            $response = wp_remote_request($endpoint, [
                'method'  => 'GET',
                'sslverify' => false,
                'timeout'   => 10,
				'headers' => [ 'Content-Type' => 'application/json', 'X-Api-Key' => API_KEY, 'X-OpenAi-Api-Key' => OPENAI_API_KEY ]
            ]);
            
            # error check
            if (is_wp_error($response)) {
				$output = array( 'status' => 'error', 'message' => $response->get_error_message());
            } else {
				
				# process response
				$response_body = wp_remote_retrieve_body($response);
				$response_json = json_decode($response_body, true);
				if (json_last_error() === JSON_ERROR_NONE) {
					
					if(isset($response_json['result'])) {
						$output = $response_json['result'];
					} else {
						
						// Construct an empty VOSviewer JSON
						$output = [
							"network" => [
								"items" => [],
								"links" => []
							]
						];
     
					}
				
				} else {
					$output = array( 'status' => 500, 'message' => 'API response format is invalid!');
				}
			}
          
        } else {
            $output = array( 'status' => 400, 'message' => 'Bad Request');
        }
        
        # return response
        wp_send_json($output);
        exit();
        
    }
	
	
	
	
	# generate pdf from given HTML
	# https://github.com/tecnickcom/tcpdf
	/*
    public function get_pdf_from_html() {
		
		# submitted code
		$html = isset($_POST['html']) ? wp_kses_post($_POST['html']) : null;
				
		# proceed
		if(!empty($html)) {
			
			# https://github.com/tecnickcom/tcpdf
			require_once AFRICAN_RESEARCH_DIR . 'libs/TCPDF/tcpdf.php';
			
			// Create new PDF document
			$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'A4', true, 'UTF-8', false);

			// Set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor('Your Name');
			$pdf->SetTitle('TCPDF Example');
			$pdf->SetSubject('TCPDF Tutorial');
			$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

			// Set default header data
			$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING);

			// Set header and footer fonts
			$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

			// Set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// Set margins (1 cm = 10 mm)
			$pdf->SetMargins(10, 10, 10);
			$pdf->SetHeaderMargin(10);
			$pdf->SetFooterMargin(10);

			// Set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, 10);

			// Set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
						
			// Add a page
			$pdf->AddPage();

			// Print $html using writeHTMLCell()
			$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

			// Close and output PDF document
			$filename = 'export_' . date('Ymd_His') . '.pdf';
			//$pdf->Output($filename, 'I'); // direct to browser, will not work with ajax
			
			 // Define the pdf directory path and URL
			$pdf_dir = WP_CONTENT_DIR . '/cache/pdf';
			$pdf_url = content_url('cache/pdf');

			// Create the pdf directory if it doesn't exist using WordPress native function
			if (!wp_mkdir_p($pdf_dir)) {
				$output = array('status' => 500, 'message' => 'Internal Server Error');
			} else {
				// store to cache and return
				$filepath = $pdf_dir . '/' . $filename;
				$pdf->Output($filepath, 'F');
				$fileurl = $pdf_url . '/' . $filename;
				$output = array('status' => 200, 'message' => 'OK', 'url' => $fileurl);			
			}
									
		} else {
			$output = array( 'status' => 400, 'message' => 'Bad Request');
		}
		
		# return response
        wp_send_json($output);
        exit();
	
	}
	*/
	
}



