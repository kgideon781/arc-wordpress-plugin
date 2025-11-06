<?php

	# add country filter
    $cc = isset($_GET['cc']) ? sanitize_text_field($_GET['cc']) : '';
    if (!empty($cc) && strlen($cc) >= 2) {
        $countries = sanitize_text_field($cc);
        if (strlen($countries) === 2) {
			$params['countries'] = $countries;
		}
    }

	# build ajax params
	$ajax_params = '';
	$ajax_params_arr = array();
	if(isset($params) && is_array($params)) { foreach($params as $k=>$v) { $ajax_params_arr[] = $k.': "'.$v.'"'; } }
	if(count($ajax_params_arr) > 0) { $ajax_params = implode(', ', $ajax_params_arr); }
	
	
	# capture html
	ob_start();
?>


	<div class="row gx-0 autocomplete-search-box ar-search-box my-4">
		<div class="col-lg-12">
			<form id="autocomplete-search" method="post" class="" action="#">
				<div class="row gx-0">
				<div class="col-12 col-12 justify-content-center align-items-center">
					<div class="input-group">
						<input type="text" id="search-box" name="search" class="shadow-none form-control form-control-lg ar-search-input" placeholder="<?php echo $search_request_placeholder; ?>" minlength="3" value="" required="true">
						<a id="autocomplete-restart-btn" href="#" class="border-end-0 btn btn-light btn_restart" role="button" title="<?php _e('Reset', 'african-research'); ?>"><i class="fas fa-undo"></i></a>
						<button id="autocomplete-search-btn" type="submit" class="border-start-0 btn search-bar-search-btn btn-light btn_search" title="<?php _e('Search', 'african-research'); ?>"><i class="fas fa-search"></i></button>
					</div>
				</div>
				</div>
			</form>
		</div>
	</div>
	<div id="autocomplete-results"></div>
	
	<script>
		(function() {
		  var debounceTimer;
		  jQuery(document).ready(function() {
			  
			 // Change the click event on autocomplete-restart-btn to clear the search box instead of reloading the page
			jQuery("#autocomplete-restart-btn").on("click", function(e) {
				e.preventDefault();
				jQuery("#search-box").val('');
				jQuery("#autocomplete-results").html('');
			});

			  
			// Prevent form submission on Enter key press
			jQuery("#autocomplete-search").on("keypress", function(e) {
			  if (e.which == 13) {
				e.preventDefault();
			  }
			});

			// Prevent form submission on search button click
			jQuery("#autocomplete-search-btn").on("click", function(e) {
			  e.preventDefault();
			});
			
			jQuery("#search-box").on("input", function() {
			  var self = this;  // Store the context to use inside setTimeout
			  clearTimeout(debounceTimer);
			  debounceTimer = setTimeout(function() {
				var searchQuery = jQuery(self).val();  // Use the stored context

				// Clear the autocomplete results if length is less than 2
				if (searchQuery.length < 2) {
				  jQuery("#autocomplete-results").html('<div class="autocomplete-error"><?php _e('Minimum of 3 characters required!', 'african-research'); ?></div>');
				  return;
				} else {
				  jQuery("#autocomplete-results").html(''); // Clear message when enough characters are typed
				}
				
				// Make the API request
				jQuery.ajax({
				  url: arAjax.ajaxurl,
				  type: "GET",
				  dataType: "json",
				  data: {
					action: "<?php echo $search_request_action; ?>",
					search: searchQuery,
					<?php echo $ajax_params; ?>
				  },
				  success: function(response) {
					  
					// default
					var htmlContent = "";
					
					// success
					if (response.status && parseInt(response.status, 10) === 200 && response.result) {
					  
					  
					  // authors
					  if (response.result.authors) {
						  
						  // Start building the table
						  htmlContent += '<table class="table table-striped table-borderless autocomplete_table">';
						  htmlContent += '<thead class="thead-dark"><tr>';
						  htmlContent += '<th scope="col" class="col-1 autocomplete-title text-center"><?php _e('Photo', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-9 autocomplete-title"><?php _e('Name', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-1 text-center autocomplete-title"><?php _e('Papers', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-1 text-center autocomplete-title"><?php _e('Citations', 'african-research'); ?></th>';
						  htmlContent += '</tr></thead><tbody class="table-group-divider">';
						  
						  // loop
						  jQuery.each(response.result.authors, function(index, el) {
							  
							// image or flag fallback
							let image = '';
							if (el.image && el.image.length > 0) {
								image = '<img class="img-fluid rounded-circle m-0 p-0" width="32" height="32" src="' + el.image + '&size=96" loading="lazy" alt="…">';
							} else {
								if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
								image = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis"></span>'; 
							}
							
							// rows
							htmlContent += '<tr>';
							htmlContent += '<td class="autocomplete-photo text-center">' + image + '</td>'; 
							htmlContent += '<td class="autocomplete-name"><a class="text-dark" href="' + arAuthorBase + el.id + '/">' + el.name + '</a></td>';
							htmlContent += '<td class="text-center autocomplete-papers">' + el.papers + '</td>';
							htmlContent += '<td class="text-center autocomplete-citations">' + el.citations + '</td>';
							htmlContent += '</tr>';
						  });
						  
						  // Close the table
						  htmlContent += '</tbody></table>';
					  
					  }
					  
					  
					  // institutions by name
					  if (response.result.institutions) {
						  
						  // Start building the table
						  htmlContent += '<table class="table table-striped table-borderless autocomplete_table">';
						  htmlContent += '<thead class="thead-dark"><tr>';
						  htmlContent += '<th scope="col" class="col-1 autocomplete-title text-center"><?php _e('Image', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-10 autocomplete-title"><?php _e('Name', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-1 text-center autocomplete-title"><?php _e('Papers', 'african-research'); ?></th>';
						  htmlContent += '</tr></thead><tbody class="table-group-divider">';
						  
						  // loop
						  jQuery.each(response.result.institutions, function(index, el) {
							var fullName = el.name;
							if (el.city) { fullName += ', ' + el.city; }
							if (el.state) { fullName += ', ' + el.state; }
							if (el.country) { fullName += ', ' + el.country; }
							
							// image or flag fallback
							let image = '';
							if (el.image && el.image.length > 0) {
								image = '<img class="img-fluid rounded-circle m-0 p-0" width="32" height="32" src="' + el.image + '&size=96" loading="lazy" alt="…">';
							} else {
								if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
								image = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis"></span>'; 
							}
							
							// rows
							htmlContent += '<tr>';
							htmlContent += '<td class="autocomplete-photo text-center">' + image + '</td>';
							htmlContent += '<td class="autocomplete-name"><a class="text-dark" href="' + arInstitutionBase + el.id + '/">' + fullName + '</a></td>';
							htmlContent += '<td class="text-center autocomplete-papers">' + el.papers + '</td>';
							htmlContent += '</tr>';
							
						  });
						  
						  // Close the table
						  htmlContent += '</tbody></table>';
					  
					  }

					  				  
					  // sponsors by name
					  if (response.result.sponsors) {
						  
						  // Start building the table
						  htmlContent += '<table class="table table-striped table-borderless autocomplete_table">';
						  htmlContent += '<thead class="thead-dark"><tr>';
						  htmlContent += '<th scope="col" class="col-1 autocomplete-title text-center"><?php _e('Image', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-10 autocomplete-title"><?php _e('Name', 'african-research'); ?></th>';
						  htmlContent += '<th scope="col" class="col-1 text-center autocomplete-title"><?php _e('Papers', 'african-research'); ?></th>';
						  htmlContent += '</tr></thead><tbody class="table-group-divider">';
						  
						  // loop
						  jQuery.each(response.result.sponsors, function(index, el) {
							  
							// image or flag fallback
							let image = '';
							if (el.image && el.image.length > 0) {
								image = '<img class="img-fluid rounded-circle m-0 p-0" width="32" height="32" src="' + el.image + '&size=96" loading="lazy" alt="…">';
							} else {
								if (!el.cc || (el.cc && el.cc.length !== 2)) { el.cc = 'xx'; } // cc default to xx
								image = '<span class="img-fluid rounded-circle m-0 p-0 fi fi-' + el.cc +' fis"></span>'; 
							}
							
							// rows
							htmlContent += '<tr>';
							htmlContent += '<td class="autocomplete-photo text-center">' + image + '</td>';
							htmlContent += '<td class="autocomplete-name"><a class="text-dark" href="' + arSponsorBase + el.id + '/">' + el.name + '</a></td>';
							htmlContent += '<td class="text-center autocomplete-papers">' + el.papers + '</td>';
							htmlContent += '</tr>';
							
						  });
						  
						  // Close the table
						  htmlContent += '</tbody></table>';
					  
					  }
					  
					} else {
					  htmlContent = '<div class="autocomplete-error">';
					  htmlContent += response.message
					  htmlContent += '</div>';
					}
					
					// update
					jQuery("#autocomplete-results").html(htmlContent);
					
				  },
				  error: function(xhr, status, error) {
					var errorMessage = '<div class="autocomplete-error">AJAX Error: ' + xhr.status + ' ' + xhr.statusText + '</div>';
					jQuery("#autocomplete-results").html(errorMessage);
				  }
				});

			  }, 300);  // 300 milliseconds debounce time
			}).on("blur", function() {
			  if (jQuery(this).val().length < 2) {
				jQuery("#autocomplete-results").html(""); // Clear the message when the input loses focus and is too short
			  }
			});

		  });
		})();
	</script>

<?php

# get html to variable
$form_html = ob_get_clean();
