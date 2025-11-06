<?php

# institutions Directory
if(in_array('ar_get_institutions_directory_page', $active_shortcodes)) {
	
	try {
			
		# defaults
		$ubase = get_page_link();
		
		# countries
		$countries = [
			"DZ" => __("Algeria", "african-research"), "AO" => __("Angola", "african-research"), "BJ" => __("Benin", "african-research"), "BW" => __("Botswana", "african-research"), "BF" => __("Burkina Faso", "african-research"), "BI" => __("Burundi", "african-research"),
			"CM" => __("Cameroon", "african-research"), "CV" => __("Cape Verde", "african-research"), "CF" => __("Central African Republic", "african-research"), "TD" => __("Chad", "african-research"), "KM" => __("Comoros", "african-research"),
			"CG" => __("Congo", "african-research"), "CI" => __("Cote d'Ivoire", "african-research"), "CD" => __("Democratic Republic Congo", "african-research"), "DJ" => __("Djibouti", "african-research"), "EG" => __("Egypt", "african-research"),
			"GQ" => __("Equatorial Guinea", "african-research"), "ER" => __("Eritrea", "african-research"), "SZ" => __("Eswatini", "african-research"), "ET" => __("Ethiopia", "african-research"), "GA" => __("Gabon", "african-research"), "GM" => __("Gambia", "african-research"),
			"GH" => __("Ghana", "african-research"), "GN" => __("Guinea", "african-research"), "GW" => __("Guinea-Bissau", "african-research"), "CI" => __("Ivory Coast", "african-research"), "KE" => __("Kenya", "african-research"), "LS" => __("Lesotho", "african-research"),
			"LR" => __("Liberia", "african-research"), "LY" => __("Libya", "african-research"), "MG" => __("Madagascar", "african-research"), "MW" => __("Malawi", "african-research"), "ML" => __("Mali", "african-research"), "MR" => __("Mauritania", "african-research"),
			"MU" => __("Mauritius", "african-research"), "MA" => __("Morocco", "african-research"), "MZ" => __("Mozambique", "african-research"), "NA" => __("Namibia", "african-research"), "NE" => __("Niger", "african-research"), "NG" => __("Nigeria", "african-research"), "RW" => __("Rwanda", "african-research"), "ST" => __("Sao Tome and Principe", "african-research"), "SN" => __("Senegal", "african-research"),
			"SC" => __("Seychelles", "african-research"), "SL" => __("Sierra Leone", "african-research"), "SO" => __("Somalia", "african-research"), "ZA" => __("South Africa", "african-research"), "SS" => __("South Sudan", "african-research"),
			"SD" => __("Sudan", "african-research"), "SZ" => __("Swaziland", "african-research"), "TZ" => __("Tanzania", "african-research"), "TG" => __("Togo", "african-research"), "TN" => __("Tunisia", "african-research"), "UG" => __("Uganda", "african-research"), "ZM" => __("Zambia", "african-research"), "ZW" => __("Zimbabwe", "african-research")
		];
		
		# countries
		$cc = isset($_GET['cc']) ? sanitize_text_field($_GET['cc']) : '';
		
		# per page
		$per_page = 25;
		$offset = 0;

		# page numbers
		$page = isset($_GET['pag']) ? intval($_GET['pag']) : 1;
		if($page < 1 || $page > 1000) { $page = 1; }
		
		# Calculate the offset
		$offset = ($page - 1) * $per_page;
		
		
		# start building the content
		$content_html = '<div class="institutions-directory" id="institutions-directory">';
		
		# if no country selected
		if(empty($cc)) {
			$content_html .= '<ul class="directory-country-list">';
			foreach ($countries as $k=>$v) {
				$url = $ubase . '?cc=' . rawurlencode($k);
				if ($page > 1) { $url .= '&page=' . $page; }
				$content_html .= '<li><a class="text-dark" href="' . esc_url($url) . '">' . esc_html($v) . '</a></li>';
			}
			$content_html .= '</ul>';
		} else {
			
			# display institutions, counts and pagination			
			
			# widget
			$content_html.= '
				<div class="text-center ar-page-title directory">
					<h1 class="text-center title">'.esc_html(__('Institutions Directory', 'african-research')).'</h1>
					<h2 class="text-center subtitle"><div id="loading-spinner-filters" class="ar-loading-spinner"><img src="'.esc_url($loader_url).'" alt="'.esc_attr(__('Loading...', 'african-research')).'"></div></h2>
				</div>
				'.$share_html.'
				'.$form_html.'		
				<div id="institutions-directory-list"></div>
			';
			
			ob_start();
			?>
			<script>
			jQuery(document).ready(function($) {
				
				// update pagination
				function updateQueryStringParameter(uri, key, value) {
					var re = new RegExp('([?&])' + key + '=.*?(&|$)', 'i');
					var separator = uri.indexOf('?') !== -1 ? '&' : '?';
					if (uri.match(re)) {
						return uri.replace(re, '$1' + key + '=' + value + '$2');
					}
					else {
						return uri + separator + key + '=' + value;
					}
				}

				// ajax request
				jQuery.ajax({
					url: arAjax.ajaxurl,
					type: 'GET',
					dataType: 'json',
					data: {
						action: 'get_autocomplete_entity',
						types: 'institutions',
						countries: '<?php echo esc_js($cc); ?>',
						limit: <?php echo esc_js($per_page); ?>,
						offset: <?php echo esc_js($offset); ?>
						
					},
					success: function(response) {
						if (response.status && parseInt(response.status, 10) === 200 && response.institutions && response.institutions.by_country && response.institutions.by_country.length > 0 && response.institutions.total) {
							
							let data = response.institutions.by_country;
							
							let totals = '<?php echo esc_js(__('Found', 'african-research')); ?> ' + response.institutions.total + ' <?php echo esc_js(__('institutions in', 'african-research')); ?> <?php echo esc_js($countries[$cc]); ?>';
							
							// subtitle
							$('.subtitle').html(totals);
							
							// open
							let code = '';
							
							// append rows
							code += '<ul class="directory-institutions-list">';
							data.forEach(function(item, index) {
								let url = arInstitutionBase + item.id + '/';
								let name = item.name;
								let position = (index + 1) + (<?php echo esc_js($page); ?> - 1) * <?php echo esc_js($per_page); ?>;
								code += '<li><span class="institution-position">#' + position + '</span> <a class="institution-link" href="' + url + '">' + name + '</a></li>';
							});
							
							// close
							code += '</ul>';
							
							
							// calculate stuff for pagination
							let totalResults = parseInt(response.institutions.total, 10);
							let perPage = <?php echo esc_js($per_page); ?>;
							let currentPage = <?php echo esc_js($page); ?>;
							
							// limit to 1000 results
							let totalPages = Math.min(Math.ceil(totalResults / perPage), 1000 / perPage); 

							let startPage, endPage;
							if (totalPages <= 5) {
								// Less than 5 total pages so show all
								startPage = 1;
								endPage = totalPages;
							} else {
								// More than 5 total pages so calculate start and end pages
								if (currentPage <= 3) {
									startPage = 1;
									endPage = 5;
								} else if (currentPage + 2 >= totalPages) {
									startPage = totalPages - 4;
									endPage = totalPages;
								} else {
									startPage = currentPage - 2;
									endPage = currentPage + 2;
								}
							}
							
							
							// Starting the pagination HTML
							let paginationHtml = '<div class="directory-institutions-pagination">';

							// Previous button
							if (currentPage > 1) {
								let prevPageUrl = updateQueryStringParameter(window.location.href, 'pag', currentPage - 1);
								paginationHtml += '<a href="' + prevPageUrl + '" class="pagination-link"><?php echo esc_js(__('Previous', 'african-research')); ?></a>';
							}

							// Numeric page links
							for (let i = startPage; i <= endPage; i++) {
								if (i === currentPage) {
									paginationHtml += '<span class="pagination-link active">' + i + '</span>';
								} else {
									let pageUrl = updateQueryStringParameter(window.location.href, 'pag', i);
									paginationHtml += '<a href="' + pageUrl + '" class="pagination-link">' + i + '</a>';
								}
							}

							// Next button
							if (currentPage < totalPages) {
								let nextPageUrl = updateQueryStringParameter(window.location.href, 'pag', currentPage + 1);
								paginationHtml += '<a href="' + nextPageUrl + '" class="pagination-link"><?php echo esc_js(__('Next', 'african-research')); ?></a>';
							}

							paginationHtml += '</div>';

							// merge
							code += paginationHtml;
										
							// append
							jQuery('#institutions-directory-list').html(code);
							
						
						
						} else {
							jQuery('#institutions-directory-list').html(response.message);
						}
						
					},
					error: function() {
						jQuery('#institutions-directory-list').html(response.message);
					}
					
				});
					
			});
			</script>
			<?php
			$content_html .= ob_get_clean();
		}
		
		
		$content_html .= '</div>';
		# end building the content
						
	} catch (Exception $e) {
		$error_message[] = 'Error: '. $e->getMessage();
	}

}
