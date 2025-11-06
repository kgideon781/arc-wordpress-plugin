<?php

	# Retrieve and sanitize GET parameters
	$params = array(
		'kwd' => isset($_GET['kwd']) ? wp_unslash(sanitize_text_field(trim(wp_specialchars_decode($_GET['kwd'], 'ENT_QUOTES')))) : '',
		'stp' => isset($_GET['stp']) ? sanitize_text_field(trim($_GET['stp'])) : API_SEARCH_TYPE,
		'yrl' => isset($_GET['yrl']) ? intval(trim($_GET['yrl'])) : '',
		'yrh' => isset($_GET['yrh']) ? intval(trim($_GET['yrh'])) : '',
		'age' => isset($_GET['age']) ? sanitize_text_field(trim($_GET['age'])) : '',
		'gnd' => isset($_GET['gnd']) ? sanitize_text_field(trim($_GET['gnd'])) : '',
		'scc' => isset($_GET['scc']) ? sanitize_text_field(trim($_GET['scc'])) : '',
		'std' => isset($_GET['std']) ? sanitize_text_field(trim($_GET['std'])) : '',
		'sta' => isset($_GET['sta']) ? sanitize_text_field(trim($_GET['sta'])) : '',
		'for' => isset($_GET['for']) ? sanitize_text_field(trim($_GET['for'])) : '',
		'upl' => isset($_GET['upl']) ? sanitize_text_field(trim($_GET['upl'])) : '',
		'sra' => isset($_GET['sra']) ? sanitize_text_field(trim($_GET['sra'])) : '',
		'stg' => isset($_GET['stg']) ? sanitize_text_field(trim($_GET['stg'])) : '',
		'brd' => isset($_GET['brd']) ? sanitize_text_field(trim($_GET['brd'])) : '',
		'aut' => isset($_GET['aut']) ? sanitize_text_field(trim($_GET['aut'])) : '',
		'ins' => isset($_GET['ins']) ? sanitize_text_field(trim($_GET['ins'])) : '',
		'spn' => isset($_GET['spn']) ? sanitize_text_field(trim($_GET['spn'])) : '',
		'iaf' => isset($_GET['iaf']) ? intval($_GET['iaf']) : '',
		'mat' => isset($_GET['mat']) ? intval($_GET['mat']) : '',
		'offset' => isset($_GET['offset']) ? intval($_GET['offset']) : 0,
		'limit' => isset($_GET['limit']) ? intval($_GET['limit']) : 25,
		'sort' => isset($_GET['sort']) ? sanitize_text_field(trim($_GET['sort'])) : 'score_desc',
	);
	
	# capture html
	ob_start();
	
?>

<div class="row gx-0 facets-search-box ar-search-box my-4">
	<div class="col-lg-12">
		<form id="ar-search" method="get" action="<?php echo esc_url(strtok($_SERVER['REQUEST_URI'], '?')); ?>">
			
			<!-- search box -->
			<div class="row gx-0">
				<div class="col-sm-12 col-lg-12 justify-content-center align-items-center">
					<div class="input-group">
					
						<input type="text" id="kwd" name="kwd" class="shadow-none form-control form-control-lg ar-search-input" placeholder="<?php _e('Search...', 'african-research'); ?>" minlength="3" value="<?php echo esc_attr($params['kwd']); ?>">
						
						<a id="btn_restart" href="<?php echo esc_url(strtok($_SERVER['REQUEST_URI'], '?')); ?>" class="border-end-0 search-bar-reset-btn btn btn-light btn_restart" role="button" title="<?php _e('Reset', 'african-research'); ?>"><i class="fas fa-undo"></i></a>
						
						<a id="btn_filter" href="#facets-sidebar" class="border-start-0 border-end-0 btn search-bar-filter-btn btn-light" role="button" data-bs-toggle="offcanvas" data-bs-target="#facets-sidebar" title="<?php _e('Filter', 'african-research'); ?>"><i class="fas fa-filter"></i></a>
						
						<button id="btn_search" type="submit" class="border-start-0 btn search-bar-search-btn btn-light btn_search" title="<?php _e('Search', 'african-research'); ?>"><i class="fas fa-search"></i></button>
						
					</div>
				</div>
			</div>
			
			<!-- filters -->
			<input type="hidden" id="stp" name="stp" value="<?php echo esc_attr($params['stp']); ?>">
			<input type="hidden" id="yrl" name="yrl" value="<?php echo esc_attr($params['yrl']); ?>">
			<input type="hidden" id="yrh" name="yrh" value="<?php echo esc_attr($params['yrh']); ?>">
			<input type="hidden" id="age" name="age" value="<?php echo esc_attr($params['age']); ?>">
			<input type="hidden" id="gnd" name="gnd" value="<?php echo esc_attr($params['gnd']); ?>">
			<input type="hidden" id="scc" name="scc" value="<?php echo esc_attr($params['scc']); ?>">
			<input type="hidden" id="std" name="std" value="<?php echo esc_attr($params['std']); ?>">
			<input type="hidden" id="sta" name="sta" value="<?php echo esc_attr($params['sta']); ?>">
			<input type="hidden" id="upl" name="upl" value="<?php echo esc_attr($params['upl']); ?>">
			<input type="hidden" id="sra" name="sra" value="<?php echo esc_attr($params['sra']); ?>">
			<input type="hidden" id="stg" name="stg" value="<?php echo esc_attr($params['stg']); ?>">
			<input type="hidden" id="brd" name="brd" value="<?php echo esc_attr($params['brd']); ?>">
			<input type="hidden" id="aut" name="aut" value="<?php echo esc_attr($params['aut']); ?>">
			<input type="hidden" id="ins" name="ins" value="<?php echo esc_attr($params['ins']); ?>">
			<input type="hidden" id="spn" name="spn" value="<?php echo esc_attr($params['spn']); ?>">
			<input type="hidden" id="iaf" name="iaf" value="<?php echo esc_attr($params['iaf']); ?>">
			<input type="hidden" id="mat" name="mat" value="<?php echo esc_attr($params['mat']); ?>">
			<input type="hidden" id="limit" name="limit" value="<?php echo esc_attr($params['limit']); ?>">
			<input type="hidden" id="sort" name="sort" value="<?php echo esc_attr($params['sort']); ?>">	
			
		</form>
			
			<!-- filters are outside of the main form -->
			<div id="facets-sidebar" class="offcanvas offcanvas-start" tabindex="-1" aria-labelledby="OffcanvasLabel">
				<div class="offcanvas-header">
					<h4 class="offcanvas-title text-white" id="OffcanvasLabel"><?php _e('Search Filter', 'african-research'); ?></h4>
					<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
				</div>
				<div class="offcanvas-body">
					<div class="row gx-0">
						<div id="loading-spinner-filters" class="ar-loading-spinner"><img src="<?php echo esc_url($loader_url); ?>" alt="<?php _e('Loading...', 'african-research'); ?>"></div>
						<div id="research-filters" class="d-none">
							
							<!-- search type -->
							<div class="col-12 facet-filter">
								<h5 class="facet-filter-title"><?php _e('Search Type', 'african-research'); ?></h5>
								<div class="search-facet facet-radio">
									<div class="form-check">
										<input class="form-check-input" type="radio" id="stp-nlp" name="stp" value="nlp">
										<label class="form-check-label" for="stp-nlp"><?php _e('Natural Language', 'african-research'); ?><sup>[BETA]</sup></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="stp-broad" name="stp" value="broad">
										<label class="form-check-label" for="stp-broad"><?php _e('Broad match', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="stp-and" name="stp" value="and">
										<label class="form-check-label" for="stp-and"><?php _e('All keywords', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="stp-phrase" name="stp" value="phrase">
										<label class="form-check-label" for="stp-phrase"><?php _e('Phrase match', 'african-research'); ?></label>
									</div>
								</div>
							</div>
							
							<!-- sort by -->
							<div class="col-12 facet-filter">
							  <h5 class="facet-filter-title"><?php _e('Sort By', 'african-research'); ?></h5>
							  <div class="search-facet facet-radio">
								<div class="form-check">
								  <input class="form-check-input" type="radio" id="sort-score_desc" name="sort" value="score_desc">
								  <label class="form-check-label" for="sort-score_desc"><?php _e('Relevancy', 'african-research'); ?></label>
								</div>
								<div class="form-check">
								  <input class="form-check-input" type="radio" id="sort-total_citations_desc" name="sort" value="total_citations_desc">
								  <label class="form-check-label" for="sort-total_citations_desc"><?php _e('Total Citations', 'african-research'); ?></label>
								</div>
								<div class="form-check">
								  <input class="form-check-input" type="radio" id="sort-total_authors_desc" name="sort" value="total_authors_desc">
								  <label class="form-check-label" for="sort-total_authors_desc"><?php _e('Total Researchers', 'african-research'); ?></label>
								</div>
								<div class="form-check">
								  <input class="form-check-input" type="radio" id="sort-impact_factor_desc" name="sort" value="impact_factor_desc">
								  <label class="form-check-label" for="sort-impact_factor_desc"><?php _e('Impact Factor', 'african-research'); ?></label>
								</div>
								<div class="form-check">
								  <input class="form-check-input" type="radio" id="sort-year_desc" name="sort" value="year_desc">
								  <label class="form-check-label" for="sort-year_desc"><?php _e('Most Recent', 'african-research'); ?></label>
								</div>
							  </div>
							</div>
														
							<!-- is_african -->
							<div class="col-12 facet-filter">
								<h5 class="facet-filter-title"><?php _e('Geographic Focus', 'african-research'); ?></h5>
								<div class="search-facet facet-radio">
									<div class="form-check">
										<input class="form-check-input" type="radio" id="iaf-all" name="iaf" value="">
										<label class="form-check-label" for="iaf-all"><?php _e('No Preference', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="iaf-true" name="iaf" value="1">
										<label class="form-check-label" for="iaf-true"><?php _e('African Related Papers', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="iaf-false" name="iaf" value="0">
										<label class="form-check-label" for="iaf-false"><?php _e('Non African Papers', 'african-research'); ?></label>
									</div>
								</div>
							</div>
							
							<!-- has_materials -->
							<div class="col-12 facet-filter">
								<h5 class="facet-filter-title"><?php _e('Materials Availability', 'african-research'); ?></h5>
								<div class="search-facet facet-radio">
									<div class="form-check">
										<input class="form-check-input" type="radio" id="mat-all" name="mat" value="">
										<label class="form-check-label" for="mat-all"><?php _e('No Preference', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="mat-true" name="mat" value="1">
										<label class="form-check-label" for="mat-true"><?php _e('With Materials', 'african-research'); ?></label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="radio" id="mat-false" name="mat" value="0">
										<label class="form-check-label" for="mat-false"><?php _e('Without Materials', 'african-research'); ?></label>
									</div>
								</div>
							</div>
							
							<!-- publication year -->
							<div class="col-12 facet-filter">
								<h5 class="facet-filter-title"><?php _e('Year of Publication', 'african-research'); ?></h5>
								<div class="search-facet facet-range">
									<div class="row gx-0">
										<div class="facet-range-wp text-center">
											<input id="date-slider" type="text" style="display: none;">
										</div>
									</div>
									<div class="row gx-0">
										<div class="slider-text-left"><strong><?php _e('Year:', 'african-research'); ?></strong> <span id="slider-min-label">1925</span></div>
										<div class="slider-text-right"><strong><?php _e('To Year:', 'african-research'); ?></strong> <span id="slider-max-label">2025</span></div>
									</div>
								</div>
							</div>
							
							
							<!-- Dynamic checkboxes will be loaded here -->
														
						</div>
						
						<div class="d-grid gap-2 col-6 mx-auto my-5 search-sidebar-submit d-none">
							<button id="ar-search-now" type="button" class="btn btn-dark"><?php _e('Search Now', 'african-research'); ?></button>
						</div>
						
					</div>
				</div>
			</div>
		
	</div>
</div>
	
	
<?php

# get html to variable
$form_html = ob_get_clean();

