<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

# bibliometrics pages
if(in_array('ar_get_bibliometrics',$active_shortcodes)) {
		
	# defaults
	$content_html = '';
	$widgets_html = '';
	$display = false;
	$agg_names = array();
		
	# possible metrics
	$files_contain = array(
		'common_bibliometrics_stats' => 'common.bibliometrics.stats.php',
		'common_institutions_cloud' => 'common.institutions.cloud.php',
		'common_authors_cloud' => 'common.authors.cloud.php',
		'common_research_locations' => 'common.research_locations.php',
		'common_top_sponsors' => 'common.top_sponsors.php',
		'common_top_publications' => 'common.top_publications.php',
		'common_yearly' => 'common.yearly.php',
		'common_study_sustainable_goals' => 'common.study_sustainable_goals.php',
		'common_study_research_areas' => 'common.study_research_areas.php',
		'common_top_journals' => 'common.top_journals.php'
	);
	
	# get enabled modules
	$modules = african_research_shortcodes_settings('ar_get_bibliometrics');
	
	# load metrics
	$loaded = array();
	$metrics_dir = AFRICAN_RESEARCH_DIR . 'public/elastic/shortcodes/metrics/';
	if(isset($modules) && !empty($modules)) {
		foreach($modules as $k) {
			if(isset($files_contain[$k]) && file_exists($metrics_dir . $files_contain[$k])) {
				$display = true;
				require_once $metrics_dir . $files_contain[$k];
				$loaded[$k] = 'metrics_'.$k; # track
			}
		}
	}
	
	# notification to enable the modules
	if(!$display) {
		
		# capture html
		ob_start();
?>
		<script>
			jQuery(document).ready(function($) {
				$("#metrics_container").text('<span class"nomodules">'.__('Please enable the desired modules in the plugin settings.', 'african-research').'</span>');
			});
		</script>
<?php	
		
		# get html to variable
		$content_html = ob_get_clean();	
			
	}
	
	# fetch api if there are metrics to display
	if($display && count($loaded) > 0) {
							
		# Retrieve and sanitize GET parameters, while setting some as default
		$params = array(
			'fields' => 'full',
			'kwd' => isset($_GET['kwd']) ? sanitize_text_field(trim($_GET['kwd'])) : '',
			'stp' => isset($_GET['stp']) ? sanitize_text_field(trim($_GET['stp'])) : '',
			'yrl' => isset($_GET['yrl']) ? intval(trim($_GET['yrl'])) : '',
			'yrh' => isset($_GET['yrh']) ? intval(trim($_GET['yrh'])) : '',
			'age' => isset($_GET['age']) ? sanitize_text_field(trim($_GET['age'])) : '',
			'gnd' => isset($_GET['gnd']) ? sanitize_text_field(trim($_GET['gnd'])) : '',
			'scc' => isset($_GET['scc']) ? sanitize_text_field(trim($_GET['scc'])) : '',
			'std' => isset($_GET['std']) ? sanitize_text_field(trim($_GET['std'])) : '',
			'sta' => isset($_GET['sta']) ? sanitize_text_field(trim($_GET['sta'])) : '',
			'for' => isset($_GET['for']) ? sanitize_text_field(trim($_GET['for'])) : '',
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
			'metrics' => isset($_GET['metrics']) ? sanitize_text_field($_GET['metrics']) : 'true',
		);
		
		# possible agg_names (should match with possible metrics)
		$agg_names = array(
			'common_bibliometrics_stats' => 'study_year',
			'common_institutions_cloud' => 'affiliations',
			'common_authors_cloud' => 'authors',
			'common_research_locations' => 'study_countries',
			'common_top_sponsors' => 'sponsors',
			'common_top_publications' => 5,
			'common_yearly' => 'study_year',
			'common_study_sustainable_goals' => 'study_sustainable_goals',
			'common_study_research_areas' => 'study_research_areas',
			'common_top_journals' => 'journals'
		);
				
		
		# overwrite params
		$aggs = [];
		foreach($loaded as $k=>$v) {
			if(isset($agg_names[$k]) && $k === 'common_top_publications' && is_int($agg_names[$k])) {
				$params['limit'] = $agg_names[$k]; # publications
			} else {
				$aggs[] = $agg_names[$k]; # others
			}
		}
		
		# metrics is not a real aggregation, we use another param for that
		foreach ($aggs as $k => $v){ if ($v == 'metrics') { unset($array[$k]); } }
		
		# mandatory for page filters
		$aggs[] = 'study_year_range';
		$aggs[] = 'study_broad_discipline';
		$aggs[] = 'study_sustainable_goals';
		$aggs[] = 'study_research_areas';
		$aggs[] = 'study_countries';
		
		# additional filters
		$aggs[] = 'study_gender';
		$aggs[] = 'study_age_group';
		$aggs[] = 'study_approach';
		$aggs[] = 'study_design';		
		
		# overwrite aggs
		$aggs = array_unique(array_filter($aggs));
		if(count($aggs) > 0) {
			$params['aggs'] = implode(',', $aggs);
		}
		
		
		# Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
		
		# functions to load
		$load_functions = json_encode(array_values($loaded));		
		
		# capture html
		ob_start();
		
		# add scripts for ajax call
?>
		
		<div id="metrics_container"><?php echo $widgets_html; ?></div>
		<script>
			jQuery(function($) {
				
				// progress bar
				$("body").prepend('<div id="ar-progress-container"><div class="progress"><div id="ar-progress-bar" class="progress-bar" role="progressbar" style="width: 0;"></div></div></div>');
				
				// params
				const params = <?php echo json_encode($params); ?>;
				
				// ajax
				$.ajax({
					url: arAjax.ajaxurl,
					type: "GET",
					data: {
						action: "find_papers_and_metrics",
						...params
					},
					beforeSend: function() {
						startProgressBar();
					},
					success: function(response) {
						if (parseInt(response.status, 10) === 200) {
							
							let api_response = response;
							initializeFilters(api_response);
							
							let load_functions = <?php echo json_encode($load_functions); ?>;
							try {
								load_functions = JSON.parse(load_functions); // Parse the JSON string into an array
								if (Array.isArray(load_functions)) {
									load_functions.forEach(function(funcName) {
										if (typeof window[funcName] === "function") {
											window[funcName](api_response);
										} else {
											console.log("Fonction manquante : ", funcName);
										}
									});
								} else {
									console.error("load_functions is not an array.");
								}
							} catch (e) {
								console.error("Failed to parse load_functions: ", e);
							}

						} else {
							console.error("<?php echo esc_js(__('Invalid status code returned from the API call.', 'african-research')); ?>");
							initializeFilters(); // reset filters
						}
					},
					error: function() {
						console.error("<?php echo esc_js(__('An error occurred with the ajax request.', 'african-research')); ?>");
						initializeFilters(); // reset filters
					},
					complete: function() {
						completeProgressBar();
					}
				});                
			});
		</script>

<?php
		
		# get html to variable
		$content_html = ob_get_clean();	
		
	}	
	
	# prepend search box
	if(isset($form_html) && !empty($form_html)) {
		$content_html = $form_html. $content_html;
	}
	
	# prepend share buttons
	if(isset($share_html) && !empty($share_html)) {
		$content_html = $share_html. $content_html;
	}
		
}