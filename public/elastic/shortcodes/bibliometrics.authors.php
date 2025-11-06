<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

# institutions pages
if(in_array('ar_get_single_author_page', $active_shortcodes)) {
	
	if(isset($author_id) && $author_id > 0) { 
	
		# defaults
		$content_html = '';
		$widgets_html = '';
		$display = false;
		$agg_names = array();
			
		# possible metrics
		$files_contain = array(
			'common_bibliometrics_stats' => 'common.bibliometrics.stats.php',
			'common_top_publications' => 'common.top_publications.php',
			'common_yearly' => 'common.yearly.php',
			'common_study_sustainable_goals' => 'common.study_sustainable_goals.php',
			'common_study_research_areas' => 'common.study_research_areas.php',
			'common_research_locations' => 'common.research_locations.php',
			'common_top_journals' => 'common.top_journals.php',
			'common_top_sponsors' => 'common.top_sponsors.php',
			'common_profile' => 'common.profile.php',
			'common_institutions_cloud' => 'common.institutions.cloud.php',
			'common_author_institutional_spectrum' => 'common.author.institutional.spectrum.php',
			'linkages_and_clusters' => 'common.author.linkages.php'
		);
		

		# get enabled modules
		$modules = african_research_shortcodes_settings('ar_get_author_general_metrics');
		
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
					$("#metrics_container").text(\'<span class"nomodules">'.__('Please enable the desired modules in the plugin settings.', 'african-research').'</span>\');
				});
			</script>
<?php	
		
		# get html to variable
		$content_html = ob_get_clean();	
				
		}
		
		
		# fetch api if there are metrics to display
		if($display && count($loaded) > 0) {
						
			# mandatory params for this page
			$params = array(
				'aut' => $author_id,
				'metrics' => true,
			);			
					
			# possible agg_names (should match with possible metrics)
			$agg_names = array(
				'common_bibliometrics_stats' => 'metrics',
				'common_top_publications' => 5,
				'common_yearly' => 'study_year',
				'common_study_sustainable_goals' => 'study_sustainable_goals',
				'common_study_research_areas' => 'study_research_areas',
				'common_research_locations' => 'study_countries',
				'common_top_journals' => 'journals',
				'common_top_sponsors' => 'sponsors',
				'common_profile' => 'metrics',
				'common_institutions_cloud' => 'affiliations',
				'common_author_institutional_spectrum' => 'author_institutions',
				// 'linkages_and_clusters' => '' // not required here
			);
						
			# overwrite params
			$aggs = [];
			foreach($loaded as $k=>$v) {
				if(isset($agg_names[$k]) && $k === 'common_top_publications' && is_int($agg_names[$k])) {
					$params['limit'] = $agg_names[$k]; # publications
					$params['fields'] = 'short';
				} else {
					$aggs[] = $agg_names[$k]; # others
				}
			}		
			
			# metrics is not a real aggregation, we use another param for that
			foreach ($aggs as $k => $v){ if ($v == 'metrics') { unset($array[$k]); } }
						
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
					
			<div class="text-center ar-page-title metrics">
				<h1 class="text-center title"><?php echo esc_html(__('Loading...', 'african-research')); ?></h1>
				<h2 class="text-center subtitle">
					<div id="loading-spinner-filters" class="ar-loading-spinner">
						<img src="<?php echo esc_url($loader_url); ?>" alt="<?php echo esc_attr(__('Loading...', 'african-research')); ?>">
					</div>
				</h2>
			</div>
			<?php echo $share_html; ?>
			<?php echo $form_html; ?>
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
								
								// title and subtitle
								
								// title
								if (api_response.result.metadata && api_response.result && api_response.result.metadata && api_response.result.metadata.name) { 
									$("title").text("<?php echo esc_js(__('Author:', 'african-research')); ?> " + api_response.result.metadata.name); 
									$(".ar-page-title .title").text(api_response.result.metadata.name);
								}
								
								// subtitle
								if (api_response.result.metadata && api_response.result && api_response.result.metadata && api_response.result.metadata.id) { 
									$(".ar-page-title .subtitle").text("<?php echo esc_js(__('Author Profile and Metrics', 'african-research')); ?>");
								}                                
								
								let load_functions = <?php echo json_encode($load_functions); ?>;
								try {
									load_functions = JSON.parse(load_functions); // Parse the JSON string into an array
									if (Array.isArray(load_functions)) {
										load_functions.forEach(function(funcName) {
											if (typeof window[funcName] === "function") {
												window[funcName](api_response);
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
								$("title").text("404 Not Found"); 
								$(".ar-page-title .title").text("404 Not Found");
								$(".ar-page-title .subtitle").remove();
							}
						},
						error: function() {
							console.error("<?php echo esc_js(__('An error occurred with the ajax request.', 'african-research')); ?>");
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
		
	}
	
	# filter title
	if(isset($institution_id) && $institution_id > 0) {
		add_filter('pre_get_document_title', function ($t) use ($institution_id) {
			if(!empty($institution_id)) {
				return __('Author:', 'african-research').' '.strip_tags($institution_id);
			} else {
				header("HTTP/1.0 404 Not Found");
				return __('404 Not Found!', 'african-research');
			}
		});
	}
		
	# end page filtering ############
}