<?php

# search with ai digest
if(in_array('ar_get_entity_search', $active_shortcodes)) {
	
	try {
		
		# defaults
		$content_html = '';
				
		$params = array(
			'src' => isset($_GET['src']) ? sanitize_text_field(trim($_GET['src'])) : 'kwd',
			'types' => isset($_GET['types']) ? sanitize_text_field(trim($_GET['types'])) : '',
			'search' => isset($_GET['search']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['search'], ENT_QUOTES)))) : '',
			'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0,
			'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 25,
			'sort' => isset($_GET['sort']) ? sanitize_text_field(trim($_GET['sort'])) : '',
		);

		
		# Filter out empty parameters, but allow zero values
		$params = array_filter($params, function($value) {
			return $value !== '';
		});
	
		# capture html
		ob_start();
?>
	
	<div class="ar-page-title text-center">
		<h1 class="text-center title"><?php _e('Directory Search', 'african-research'); ?></h1>
		<h5 class="text-center fw-normal subtitle"><?php _e('Find authors, institutions or sponsors', 'african-research'); ?></h5>
	</div>
	
	<?php echo $share_html.$form_html; ?>
	
	<div id="search-outer-container" class="py-3 d-none">
		
		
		<div class="d-flex justify-content-between align-items-center py-3 ar-results-top-row">
		  
		  <div class="d-flex align-items-center">
			<div class="btn-group" role="group">
			
				<button type="button" class="export-entities-action btn export-excel export-left" tabindex="0" title="<?php echo esc_js(__('Export to Excel', 'african-research')); ?>"><i class="fas fa-file-excel fa-fw"></i></button>

				<button type="button" class="export-entities-action btn export-csv" tabindex="0" title="<?php echo esc_js(__('Export to CSV', 'african-research')); ?>"><i class="fas fa-file-csv fa-fw"></i></button> 
			
				<button id="btn_per_page" type="button" class="export-entities-action btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
				  <?php echo esc_js(__('Per page:', 'african-research')); ?> <?php echo $params['limit']; ?>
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
		  <div class="ar-results-count text-end"><?php echo esc_js(__('Found', 'african-research')); ?> <span id="search-results-count">0</span> <?php echo esc_js(__('results', 'african-research')); ?></div>
		</div>
				
		<div id="search-container"></div>
	</div>
		
	<script>
		jQuery(function($) {
				
			// progress bar
			$("body").prepend('<div id="ar-progress-container"><div class="progress"><div id="ar-progress-bar" class="progress-bar" role="progressbar" style="width: 0;"></div></div></div>');
				
			// params
			const params = <?php echo json_encode($params); ?>;
			
			// Check if search keyword or name is provided
			if (params.search) {
			
				// ajax
				$.ajax({
					url: arAjax.ajaxurl,
					type: "GET",
					data: {
						action: "get_entity",
						...params
					},
					beforeSend: function() {
						startProgressBar();
					},
					success: function(response) {
						if (response.status && parseInt(response.status, 10) === 200 && response.result && response.result.hits) {
																			
							// Update total results count
							const formattedTotalResults = response.result.hits.found.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
							$('#search-results-count').text(formattedTotalResults);
							
							// Function to display search results
							function displaySearchResults(response) {
								jQuery(document).ready(function($) {
								  if (response.result.hits.found > 0) {
									
									// initialize rows
									let newRows = '';
																	
									// authors
									$.each(response.result.authors, function(index, el) {
										
										// url
										let url = arAuthorBase + el.id + '/';
										
										// image or flag fallback
										let img = '';
										if (el.image && el.image.length > 0) {
											img = '<img src="' + el.image + '" class="img-fluid rounded-circle m-0" alt="<?php echo esc_js(__('author', 'african-research')); ?>">';
										} else {
											if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
											img = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis" title="<?php echo esc_js(__('Country:', 'african-research')); ?> ' + el.cc.toUpperCase() +'"></span>';
										}
																				
										// generate meta info (countries have priority, else stats)
										let meta_arr = [];
										if(response.result.hits.type && response.result.hits.type == 'by_name') {	
											if(el.score) { meta_arr.push("<?php echo esc_js(__('Score', 'african-research')); ?> " + el.score); }
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Papers', 'african-research')); ?> " + el.papers); }
											if(el.authors) { meta_arr.push("<?php echo esc_js(__('Authors', 'african-research')); ?> " + el.authors); }
											if(el.affiliations) { meta_arr.push("<?php echo esc_js(__('Affiliations', 'african-research')); ?> " + el.affiliations); }
											if(el.citations) { meta_arr.push("<?php echo esc_js(__('Citations', 'african-research')); ?> " + el.citations); }
										} else {
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Produced', 'african-research')); ?> " + el.papers + "+ <?php echo esc_js(__('african publications on this topic.', 'african-research')); ?>"); }
										}
										let meta = meta_arr.length > 0 ? '<p class="ar-meta">' + meta_arr.join(' • ') + '</p>' : '';
																
										// add row
										newRows += '<div class="ar-entity-result alert alert-light"><div class="row"><div class="col-md-1"><a href="' + url + '">' + img + '</a></div><div class="col-md-11"><h3><a href="' + url + '">' + el.name + '</a></h3>' + meta + '</div></div></div>';
										
									});
									
									
									
									// institutions
									$.each(response.result.institutions, function(index, el) {
										
										// build
										let url = arInstitutionBase + el.id + '/';
										
										// image or flag fallback
										let img = '';
										if (el.image && el.image.length > 0) {
											img = '<img src="' + el.image + '" class="img-fluid rounded-circle m-0" alt="<?php echo esc_js(__('institution', 'african-research')); ?>">';
										} else {
											if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
											img = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis" title="<?php echo esc_js(__('Country:', 'african-research')); ?> ' + el.cc.toUpperCase() +'"></span>';
										}
										
										// generate meta info (countries have priority, else stats)
										let meta_arr = [];
										if(response.result.hits.type && response.result.hits.type == 'by_name') {	
											if(el.score) { meta_arr.push("<?php echo esc_js(__('Score', 'african-research')); ?> " + el.score); }
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Papers', 'african-research')); ?> " + el.papers); }
											if(el.authors) { meta_arr.push("<?php echo esc_js(__('Authors', 'african-research')); ?> " + el.authors); }
											if(el.affiliations) { meta_arr.push("<?php echo esc_js(__('Affiliations', 'african-research')); ?> " + el.affiliations); }
											if(el.citations) { meta_arr.push("<?php echo esc_js(__('Citations', 'african-research')); ?> " + el.citations); }
										} else {
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Found', 'african-research')); ?> " + el.papers + "+ <?php echo esc_js(__('african publications on this topic.', 'african-research')); ?>"); }
										}
										let meta = meta_arr.length > 0 ? '<p class="ar-meta">' + meta_arr.join(' • ') + '</p>' : '';
										
										// add row
										newRows += '<div class="ar-entity-result alert alert-light"><div class="row"><div class="col-md-1"><a href="' + url + '">' + img + '</a></div><div class="col-md-11"><h3><a href="' + url + '">' + el.name + '</a></h3>' + meta + '</div></div></div>';
										
									});

									
									// sponsors
									$.each(response.result.sponsors, function(index, el) {
										
										// build
										let url = arSponsorBase + el.id + '/';
										
										// image or flag fallback
										let img = '';
										if (el.image && el.image.length > 0) {
											img = '<img src="' + el.image + '" class="img-fluid rounded-circle m-0" alt="<?php echo esc_js(__('sponsor', 'african-research')); ?>">';
										} else {
											if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
											img = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis" title="<?php echo esc_js(__('Country:', 'african-research')); ?> ' + el.cc.toUpperCase() +'"></span>'; 
										}
										
										// generate meta info (countries have priority, else stats)
										let meta_arr = [];
										if(response.result.hits.type && response.result.hits.type == 'by_name') {
											if(el.score) { meta_arr.push("<?php echo esc_js(__('Score', 'african-research')); ?> " + el.score); }
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Papers', 'african-research')); ?> " + el.papers); }
											if(el.authors) { meta_arr.push("<?php echo esc_js(__('Authors', 'african-research')); ?> " + el.authors); }
											if(el.affiliations) { meta_arr.push("<?php echo esc_js(__('Affiliations', 'african-research')); ?> " + el.affiliations); }
											if(el.citations) { meta_arr.push("<?php echo esc_js(__('Citations', 'african-research')); ?> " + el.citations); }
										} else {
											if(el.papers) { meta_arr.push("<?php echo esc_js(__('Sponsored', 'african-research')); ?> " + el.papers + "+ <?php echo esc_js(__('african publications on this topic.', 'african-research')); ?>"); }
										}
										let meta = meta_arr.length > 0 ? '<p class="ar-meta">' + meta_arr.join(' • ') + '</p>' : '';
										
										// add row
										newRows += '<div class="ar-entity-result alert alert-light"><div class="row"><div class="col-md-1"><a href="' + url + '">' + img + '</a></div><div class="col-md-11"><h3><a href="' + url + '">' + el.name + '</a></h3>' + meta + '</div></div></div>';
										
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
									  $('#search-container').html('<p><?php echo esc_js(__('Nothing found.', 'african-research')); ?></p>');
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
										action: "get_entity",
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
												$('#load-more-btn').text('<?php echo esc_js(__('Limit reached!', 'african-research')); ?>');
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
							$('#search-container').html('<div class="no-results"><?php echo esc_js(__('Nothing found.', 'african-research')); ?></div>');
							$('#search-outer-container').removeClass("d-none");
						}
					},
					error: function() {
						console.error("<?php echo esc_js(__('An error occurred with the ajax request.', 'african-research')); ?>");
					},
					complete: function() {
						completeProgressBar();
					}
				});
			
			}
		});
	</script>
	
<?php

	# get html to variable
	$content_html = ob_get_clean();			
				
	} catch (Exception $e) {
		$error_message[] = 'Error: ' . $e->getMessage();
	}
}
