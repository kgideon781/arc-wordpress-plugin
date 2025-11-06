<?php

# search with ai digest
if(in_array('ar_get_publications_search',$active_shortcodes)) {
	
	try {
		
		# defaults
		$content_html = '';
		
		# Retrieve and sanitize GET parameters, while setting some as default
		$params = array(
			'fields' => 'standard',
			'aggs' => 'study_year_range,study_gender,study_age_group,study_countries,study_approach,study_design,study_research_areas,study_sustainable_goals,study_broad_discipline,affiliations,uploads_format,is_african,has_materials,excerpt',
			'kwd' => isset($_GET['kwd']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['kwd'], ENT_QUOTES)))) : '',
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
			'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 25,
			'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0,
			'sort' => isset($_GET['sort']) ? sanitize_text_field($_GET['sort']) : '',
		);

		
		# Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
	
		# capture html
		ob_start();
?>
	
	<div class="ar-page-title text-center">
		<h1 class="text-center title"><?php _e('Publications Search', 'african-research'); ?></h1>
		<h5 class="text-center fw-normal subtitle"><?php _e('Find publications and generate easy to digest summaries', 'african-research'); ?></h5>
	</div>
	
	<?php echo $share_html.$form_html; ?>
	
	<div id="search-outer-container" class="py-3 d-none">
		
		
		<div class="d-flex justify-content-between align-items-center py-3 ar-results-top-row">
		  
		  <div class="d-flex align-items-center">
			<div class="btn-group" role="group">
			
			  <button type="button" class="export-pub-action btn create-summary" tabindex="0" title="<?php _e('Generate Analysis', 'african-research'); ?>"><i class="fas fa-robot"></i></button>
			  			  
			  <button type="button" class="export-pub-action btn export-excel" tabindex="0" title="<?php _e('Export to Excel', 'african-research'); ?>"><i class="fas fa-file-excel fa-fw"></i></button>

			  <button type="button" class="export-pub-action btn export-csv" tabindex="0" title="<?php _e('Export to CSV', 'african-research'); ?>"><i class="fas fa-file-csv fa-fw"></i></button> 
			  
			  <!-- <button type="button" class="btn export-pdf" tabindex="0" title="<?php _e('Export to PDF', 'african-research'); ?>"><i class="fas fa-file-pdf fa-fw"></i></button> -->			  

			  <div class="btn-group" role="group">
				<button id="btn_per_page" type="button" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
				  <?php _e('Per page:', 'african-research'); ?> <?php echo $params['limit']; ?>
				</button>
				<ul class="per-page-dropdown-menu dropdown-menu" aria-labelledby="btn_per_page">
				  <?php
				  $limits = [25, 50, 100, 250, 500, 1000];
				  foreach ($limits as $limit) {
					$activeClass = ($params['limit'] == $limit) ? 'active' : '';
					echo "<li><a class='dropdown-item results-per-page-link $activeClass' href='#' data-limit='$limit'>$limit</a></li>";
				  }
				  ?>
				</ul>
			  </div>
			  
			</div>
		  </div>
		  <div class="ar-results-count text-end"><?php _e('Found', 'african-research'); ?> <span id="search-results-count">0</span> <?php _e('results', 'african-research'); ?></div>
		</div>
				
		<div id="search-container"></div>
	</div>
	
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
					if (response.status && parseInt(response.status, 10) === 200) {
						
						// filters
						initializeFilters(response);
						
						// Update total results count
						if (response.result.hits && response.result.hits.found && response.result.hits.found > 0) {
							const formattedTotalResults = response.result.hits.found.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
							$('#search-results-count').text(formattedTotalResults);
						}
						
						// prepend AI answers
						if (response.result.ai && response.result.ai.question && response.result.ai.answer) {
							$('#search-container').append('<div class="ar-ai-result"><h3 class="ar-ai-question">' + response.result.ai.question + '</h3><div class="ar-ai-answer">' + response.result.ai.answer + '</div></div>');
						}
						
						// Function to display search results
						function displaySearchResults(response) {
							jQuery(document).ready(function($) {
								
								// results
								if (response.result.hits && response.result.hits.found && response.result.hits.found > 0) {
									
									// start rows
									let newRows = '';
									
									// results rows
									$.each(response.result.publications, function(index, pub) {
										
										// generate meta info (countries have priority, else stats)
										let meta_arr = [];
										if (pub.study_countries) { 
											if (pub.study_countries.length > 5) {
												meta_arr.push("<span><?php echo esc_js(__('Study in:', 'african-research')); ?></span> <?php echo esc_js(__('Multi-countries', 'african-research')); ?>");
											} else {
												meta_arr.push("<span><?php echo esc_js(__('Study in:', 'african-research')); ?></span> " + pub.study_countries.map(country => country.label).join(', ')); 
											}
										}

										if(pub.total_authors) { meta_arr.push("<?php echo esc_js(__('Authors', 'african-research')); ?> " + pub.total_authors); }
										if(pub.total_affiliations) { meta_arr.push("<?php echo esc_js(__('Affiliations', 'african-research')); ?> " + pub.total_affiliations); }
										if(pub.total_citations) { meta_arr.push("<?php echo esc_js(__('Citations', 'african-research')); ?> " + pub.total_citations); }
										
										// add to analysis link
										meta_arr.push('<a href="#" class="add-to-analysis" data-paper-id="' + encodeURIComponent(pub.identifiers.id) + '"><?php echo esc_js(__('Add to Analysis', 'african-research')); ?></a>');
										
										// merge
										let meta = meta_arr.length > 0 ? '<p class="ar-meta">' + meta_arr.join(' • ') + '</p>' : '';
										
										// publication
										let publication = pub.publication && pub.publication.length > 0 ? '<p class="ar-publication">' + pub.publication + '</p>' : '';
												
										// excerpt
										let excerpt = pub.excerpt && pub.excerpt.length > 0 ? '<p class="ar-excerpt">' + pub.excerpt + '</p>' : '<p class="ar-excerpt"><?php echo esc_js(__('No abstract available...', 'african-research')); ?></p>';
										
										
										// append
										newRows += '<div class="ar-search-result">' + publication + '<h3 class="ar-title"><a href="' + arPaperBase + pub.identifiers.id + '/">' + pub.title +'</a></h3>' + excerpt + meta + '</div>';
									  
									});
									
									// Remove existing Load More button
									$('#load-more-btn').parent().remove();

									// Append new rows
									$('#search-container').append(newRows);

									// Update Load More button offset
									const currentOffset = $('#load-more-btn').data('offset') || 0;
									const newOffset = currentOffset + response.result.hits.per_page * response.result.hits.page;

									$('#search-container').append('<div class="text-center mt-5 load-more-wrapper" data-html2canvas-ignore="true"><button id="load-more-btn" class="btn btn-dark" data-offset="' + newOffset + '"><?php echo esc_js(__('More Results', 'african-research')); ?> <i class="fa-solid fa-chevron-down"></i></button></div>');
									
									// disable
									if (newOffset >= Math.min(1000, response.result.hits.found)) { 
										$('#load-more-btn').prop('disabled', true);
										$('#load-more-btn').text('<?php echo esc_js(__('Limit reached!', 'african-research')); ?>');
									}
									
								} else {
									if ($('#search-container').is(':empty')) {
										$('#search-container').html('<p><?php echo esc_js(__('No publications found.', 'african-research')); ?></p>');
									}
								}
							  
							});
						}
						
						
						// display search results here
						displaySearchResults(response);                        
						$('#search-outer-container').removeClass("d-none");
						
						// Event listener for the "More Results" button
						$('#search-container').on('click', '#load-more-btn', function() {
							
							// show loader
							$('div.load-more-wrapper').before('<div id="loading-spinner" class="ar-loading-spinner"><img src="<?php echo esc_url($loader_url); ?>" alt="<?php echo esc_js(__('Loading...', 'african-research')); ?>"></div>');

							// update params, unset aggs request
							params.offset = $(this).data('offset');
							delete params.aggs;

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
										
										// display results
										displaySearchResults(response);
										$('#loading-spinner').remove();
										$('#load-more-btn').data('offset', params.offset + response.result.hits.per_page);
										
										// handle limit and offset
										const newOffset = params.offset + response.result.hits.per_page;
										if (newOffset >= Math.min(1000, response.result.hits.found)) { 
											$('#load-more-btn').prop('disabled', true); 
											$('#load-more-btn').text('<?php echo esc_js(__('Allowed limit reached!', 'african-research')); ?>');
										}
												  
									} else {
										console.error("<?php echo esc_js(__('Invalid status code returned from the API call.', 'african-research')); ?>");
									}
								},
								error: function() {
									console.error("<?php echo esc_js(__('An error occurred with the ajax request.', 'african-research')); ?>");
								}
							});
						});
												
					} else {
						console.log("<?php echo esc_js(__('No results found.', 'african-research')); ?>");
						$('#search-container').html('<div class="no-results"><?php echo esc_js(__('No publications found.', 'african-research')); ?></div>');
						$('#search-outer-container').removeClass("d-none");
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
				
	} catch (Exception $e) {
		$error_message[] = 'Error: ' . $e->getMessage();
	}

}