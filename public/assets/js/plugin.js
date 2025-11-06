// plugin functions
	
// start progress bar
function startProgressBar(duration = 15) {
    let interval = parseInt(duration, 10);
	if (isNaN(interval) || interval < 5) { interval = 15; }
	jQuery("#ar-progress-bar").animate({ width: "85%" }, interval * 1000, "linear"); // Animate to 85% over the specified duration
}

// complete it and remove
function completeProgressBar() {
    jQuery("#ar-progress-bar").stop(true, true).animate({ width: "100%" }, 50, function() {
        jQuery("#ar-progress-container").fadeOut(850, function() {
            jQuery(this).remove();
        });
    });
}

// refresh the current page every X seconds until this function stops being called
function refreshPageSeconds(intervalInSeconds) {
    let interval = parseInt(intervalInSeconds, 10);
    if (isNaN(interval) || interval < 5) { interval = 15; }
    setInterval(function() {
		completeProgressBar();
        location.reload();
    }, interval * 1000); // Convert seconds to milliseconds
}


// truncate strings to a max length
// usage: truncateString(str, 20);
function truncateString(str, maxLength) {
    if (str.length > maxLength) {
        return str.substring(0, maxLength) + '...';
    } else {
        return str;
    }
}
	
	
// automatically fill checkboxes and inputs in search forms
// usage (parent element id, input id): // setupCheckboxToInputLinkage('#filter_study_sustainable_goals', '#stg');
function setupCheckboxToInputLinkage(containerSelector, inputSelector) {
	const updateHiddenInput = () => {
		const selectedValues = jQuery(`${containerSelector} .form-check-input:checked`).map((_, el) => el.value).get().join(',');
		jQuery(inputSelector).val(selectedValues);
	};

	const initialSelectedValues = jQuery(inputSelector).val().split(',');
	if (initialSelectedValues[0]) {
		jQuery(`${containerSelector} .form-check-input`).each(function() {
			if (initialSelectedValues.includes(this.value)) {
				jQuery(this).prop('checked', true);
			}
		});
	}

	jQuery(containerSelector).on('click', '.form-check-input', updateHiddenInput);
	updateHiddenInput();
}

	
// sort the checkboxes alphabetically
// usage: sortCheckboxes('#filter_study_sustainable_goals');
function sortCheckboxes(containerSelector) {
	const container = jQuery(containerSelector);
	const items = container.children('div').sort((a, b) => {
		const textA = jQuery(a).find('.form-check-label').text().trim().toUpperCase();
		const textB = jQuery(b).find('.form-check-label').text().trim().toUpperCase();
		return textA.localeCompare(textB);
	});
	container.empty().append(items);
}

	
// show or hide the clear filter link when checkboxes are selected
// usage: initializeClearFilterVisibility('#filter_study_broad_discipline', 'button[parent="filter_study_broad_discipline"]');
function initializeClearFilterVisibility(containerSelector, buttonSelector) {
	function setCheckboxVisibility() {
		var count = jQuery(containerSelector + ' input[type="checkbox"]:checked').length;
		if (count > 0) {
			jQuery(buttonSelector).removeClass("d-none");
		} else {
			jQuery(buttonSelector).addClass("d-none");
		}
	}

	// Initial check to set the correct visibility of the checkbox.
	setCheckboxVisibility();

	// Attach event handler using .on for dynamically added checkboxes.
	jQuery(document).on('change', containerSelector + ' input[type="checkbox"]', function() {
		setCheckboxVisibility();
	});
}

	
// generate checkbox filters
// usage: createFilterCheckboxes(response.result.aggregations.study_sustainable_goals, '#research-filters', '#stg', 'filter_study_sustainable_goals', 'Sustainable Goals');
// name doesn't matter, it just needs to be unique
function createFilterCheckboxes(apiData, containerId, inputId, filterContainerId, filterTitle) {
    if (apiData && Object.keys(apiData).length > 0) {
        
        let allCheckboxesHTML = '';
        let additionalCheckboxesHTML = '';
        let count = 0;
        
        // Generate HTML for each checkbox, limit to 10
        jQuery.each(apiData, function(index, item) {
            let label = item.label || item.name;  // Use item.label if available, otherwise use item.name
            let checkboxHTML = `<div class="row gx-0"><div class="col-12 form-check"><input class="form-check-input" id="stg_${item.id}" type="checkbox" 
// name doesn't matter, it just needs to be unique="stg[]" value="${item.id}"><label class="form-check-label" for="stg_${item.id}">${label} <span class="facet-count">(${item.total})</span></label></div></div>`;
            if (count < 10) {
                allCheckboxesHTML += checkboxHTML;
            } else {
                additionalCheckboxesHTML += checkboxHTML;
            }
            count++;
        });

        // Append the initial widget HTML to the appropriate container
        jQuery(containerId).append(`<div class="col-12 facet-filter"><h5 class="facet-filter-title">${filterTitle}</h5><div id="${filterContainerId}" class="row gx-0 search-facet"></div><div class="row gx-0"><div class="col-12"><button type="button" class="btn btn-link clear-facet-checkbox d-none" parent="${filterContainerId}" target="${inputId}">Clear Filter</button></div></div></div>`);

        // Append all checkboxes HTML in one DOM operation
        jQuery(`#${filterContainerId}`).append(allCheckboxesHTML);

        // Append additional checkboxes with "View More" and "View Less" link
        if (additionalCheckboxesHTML) {
            jQuery(`#${filterContainerId}`).append(`<div class="more-checkboxes d-none">${additionalCheckboxesHTML}</div><div class="view-toggle-link"><a href="#" class="view-more">View More</a><a href="#" class="view-less d-none">View Less</a></div>`);
        }

        // Setup linkage and sorting
        setupCheckboxToInputLinkage(`#${filterContainerId}`, inputId);

        // Event listener for "View More" link
        jQuery(`#${filterContainerId}`).on('click', '.view-more', function(e) {
            e.preventDefault();
            jQuery(this).closest('.view-toggle-link').prev('.more-checkboxes').removeClass('d-none');
            jQuery(this).addClass('d-none');
            jQuery(this).siblings('.view-less').removeClass('d-none');
        });

        // Event listener for "View Less" link
        jQuery(`#${filterContainerId}`).on('click', '.view-less', function(e) {
            e.preventDefault();
            jQuery(this).closest('.view-toggle-link').prev('.more-checkboxes').addClass('d-none');
            jQuery(this).addClass('d-none');
            jQuery(this).siblings('.view-more').removeClass('d-none');
        });
    }
}

		
	
// complete it and remove
function initializeFilters(response = null) {
	
	// verify
	if (response && response.status && parseInt(response.status, 10) === 200 && response.result && response.result.aggregations) {
		
		// Start Sort, Search Type, Geographic Focus, Material Availability 
		const filterCheckboxes = [
			{ id: '#stp', name: 'stp', default: 'broad' },
			{ id: '#sort', name: 'sort', default: 'score_desc' },
			{ id: '#iaf', name: 'iaf', default: '' },
			{ id: '#mat', name: 'mat', default: '' }
		];
			filterCheckboxes.forEach(filter => {
			var filterVal = jQuery(filter.id).val();
			if (filterVal) {
				jQuery(`input[name="${filter.name}"][value="${filterVal}"]`).prop('checked', true);
			} else {
				jQuery(`input[name="${filter.name}"][value="${filter.default}"]`).prop('checked', true);
			}
			jQuery(`input[name="${filter.name}"]`).change(function(){ 
				jQuery(filter.id).val(jQuery(this).val()); // update
			});
		});
		
		
		// Start Year of Publication
		const currentYear = new Date().getFullYear();
		const minYear = response.result.aggregations.study_year_range?.min || currentYear - 25;
		const [yrl, yrh] = [ parseInt(jQuery('#yrl').val()) || minYear, parseInt(jQuery('#yrh').val()) || currentYear ];
		jQuery('#date-slider').attr('data-slider-value', `[${yrl},${yrh}]`).slider({
			min: minYear, max: currentYear, range: true, value: [yrl, yrh], tooltip: 'hide'
		});

		const setLabels = ([min, max]) => {
			jQuery('#slider-min-label').text(min); 
			jQuery('#slider-max-label').text(max); 
			jQuery('#yrl').val(min); 
			jQuery('#yrh').val(max);
		};

		jQuery('#date-slider').on('slide', ev => setLabels(ev.value));
		setLabels(jQuery('#date-slider').attr("data-slider-value").slice(1, -1).split(","));
		// End Year of Publication


		// other filters
		// some are hidden when metrics was requested
		const filterTypes = [
			{ key: 'study_broad_discipline', id: '#brd', name: arFilterNames.filterNames['study_broad_discipline'], show_on_metrics: true },
			{ key: 'study_sustainable_goals', id: '#stg', name: arFilterNames.filterNames['study_sustainable_goals'], show_on_metrics: true },
			{ key: 'study_research_areas', id: '#sra', name: arFilterNames.filterNames['study_research_areas'], show_on_metrics: true },
			{ key: 'study_age_group', id: '#age', name: arFilterNames.filterNames['study_age_group'], show_on_metrics: true },
			{ key: 'study_gender', id: '#gnd', name: arFilterNames.filterNames['study_gender'], show_on_metrics: true },
			{ key: 'study_countries', id: '#scc', name: arFilterNames.filterNames['study_countries'], show_on_metrics: true },
			{ key: 'study_design', id: '#std', name: arFilterNames.filterNames['study_design'], show_on_metrics: true },
			{ key: 'study_approach', id: '#sta', name: arFilterNames.filterNames['study_approach'], show_on_metrics: true },
			{ key: 'uploads_format', id: '#upl', name: arFilterNames.filterNames['uploads_format'], show_on_metrics: false },
			{ key: 'affiliations', id: '#ins', name: arFilterNames.filterNames['affiliations'], show_on_metrics: false }
		];
		
		if(response.result.hits && response.result.hits.type) {
			filterTypes.forEach(filter => {
				if (response.result.aggregations[filter.key] && Object.keys(response.result.aggregations[filter.key]).length > 0) {
					
					console.log(filter.key);
					
					// is metrics request?
					if(response.result.hits.type === 'metrics') {
						
						if(filter.show_on_metrics === true) {
							// create checkboxes + clear filter button
							// usage: createFilterCheckboxes(response.result.aggregations.study_sustainable_goals, '#research-filters', '#stg', 
							createFilterCheckboxes(response.result.aggregations[filter.key], '#research-filters', filter.id, `filter_${filter.key}`, filter.name);
							initializeClearFilterVisibility(`#filter_${filter.key}`, `button[parent="filter_${filter.key}"]`);
						}
						
					} else {
						
						// create checkboxes + clear filter button
						// usage: createFilterCheckboxes(response.result.aggregations.study_sustainable_goals, '#research-filters', '#stg', 
						createFilterCheckboxes(response.result.aggregations[filter.key], '#research-filters', filter.id, `filter_${filter.key}`, filter.name);
						initializeClearFilterVisibility(`#filter_${filter.key}`, `button[parent="filter_${filter.key}"]`);
						
					}
										
				}
			});
		}
							
		// reveal filters
		jQuery("#loading-spinner-filters").remove();
		jQuery("#research-filters, .search-sidebar-submit").removeClass("d-none");

	} else {
		
		jQuery.ajax({
			url: arAjax.ajaxurl,
			type: "GET",
			data: {
				action: "find_papers_and_metrics",
				aggs: "study_year,study_gender,study_age_group,study_countries,study_approach,study_design,study_research_areas,study_sustainable_goals,study_broad_discipline,affiliations",
				limit: 0
			},
			success: function(response) {
				if (parseInt(response.status, 10) === 200 && response.result && response.result.aggregations) {
					initializeFilters(response);
				}
			},
			error: function() {
				console.error("An error occurred with the filters ajax request.");
				jQuery("#research-filters").text("An error occurred.");
			},
			complete: function() {
				completeProgressBar();
				jQuery("#research-filters").removeClass("d-none");
			}
		});
				
	}

}


// generate an ai task to generate profiles or other fields for authors, institutions, sponsors or papers
function create_ai_task_by_entity_id(entity_type, entity_id, entity_field) {
	jQuery(document).ready(function($) {				
		$.ajax({
			url: arAjax.ajaxurl,
			type: "GET",
			data: {
				action: "create_ai_task_by_entity_id",
				entity_type: entity_type,
				entity_id: entity_id,
				entity_field: entity_field
			},
			success: function(response) {
				if (response && response.status) {
					const status = parseInt(response.status, 10);
					if (status === 102 || status === 202 || status === 304) {
						console.log(
							status === 202
							  ? 'AI task Accepted'
							  : status === 102
							  ? 'Processing'
							  : 'Not Modified'
						);

						if (entity_type === 'summary' && response.task_id && response.task_id.length > 0) {
							window.location.href = arSummaryBase + response.task_id + "/";
						} else if (entity_type === 'summary' && entity_field === 'summary') {
							console.log("Missing task_id so we couldn't redirect.");
						}
						
					} else {
						console.log('Unexpected response format or status.');
					}
				}
			},
			error: function() {
				console.log('AI task request failed.');
			}
		});
	});
}

	
// logic
jQuery(document).ready(function($) {
	
	// start form submission for metrics pages
	function submitSearchForm() {
        $('#ar-search').find('input').filter(function() { return !this.value; }).prop('disabled', true); // remove empty 
        $('#ar-search')[0].submit();
    }

    // Handle form submission via the search button
    $('#ar-search').on('submit', function(e) {
        e.preventDefault();
        submitSearchForm();
    });

    // Bind the enter key press event to trigger the form submission
    $('#kwd').on('keypress', function(e) {
        if (e.which === 13) { // Enter key pressed
            e.preventDefault();
            submitSearchForm();
        }
    });
	
	// submit from sidebar
	$(document).on('click', '#ar-search-now', function() {
        console.log("Search button clicked!");
		submitSearchForm();
    });
	
	// clear button: unchecks all checkboxes in the parent filter and submits the form
	$(document).on('click', '.clear-facet-checkbox', function() {
        $($(this).attr('parent')).find('.form-check-input').prop('checked', false);
        $($(this).attr('target')).val('');
        submitSearchForm();
    });	
	
	// end form submission for metrics pages
	
	
	// Event listener for "View More" link
	$(document).on('click', '.view-more', function(e) {
		e.preventDefault();
		$(this).closest('.view-toggle-link').prev('.more-checkboxes').removeClass('d-none');
		$(this).addClass('d-none');
		$(this).siblings('.view-less').removeClass('d-none');
	});

	// Event listener for "View Less" link
	$(document).on('click', '.view-less', function(e) {
		e.preventDefault();
		$(this).closest('.view-toggle-link').prev('.more-checkboxes').addClass('d-none');
		$(this).addClass('d-none');
		$(this).siblings('.view-more').removeClass('d-none');
	});
	
	
	// Event listener for "Add to Analysis" click
    $('#search-container').on('click', '.add-to-analysis', function(e) {
        e.preventDefault();
		
		// limit to 5 selections
		if ($('.ar-search-result.highlighted').length >= 5 && !$(this).closest('.ar-search-result').hasClass('highlighted')) {
		  
		  // Show Bootstrap toast
		  $('#search-container').append('<div class="toast-container"><div class="toast" id="search-add-analysis-toast" role="alert" aria-live="assertive" aria-atomic="true"><div class="toast-header"><span class="toast-icon add-analysis-limit-icon"><i class="fas fa-exclamation-circle fa-fw"></i></span><strong class="me-auto">Limit Reached!</strong><button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div><div class="toast-body">You can only select up to 5 publications for analysis.</div></div></div>');
		  
		  let searchtoast = document.getElementById("search-add-analysis-toast");
		  let toast = new bootstrap.Toast(searchtoast, { autohide: true });
		  toast.show();
		  return;
		}
		
		// proceed with the logic
        const parentDiv = $(this).closest('.ar-search-result');
        if (parentDiv.hasClass('highlighted')) {
			parentDiv.removeClass('highlighted alert alert-light');
            $(this).text('Add to Analysis');
        } else {
            parentDiv.addClass('highlighted alert alert-light');
            $(this).text('Remove');
        }
				
    });
	
	
	// Event listener for the limit links
	$('.results-per-page-link').on('click', function(e) {
		e.preventDefault();
		const selectedValue = $(this).data('limit');
		const url = new URL(window.location.href);
		const searchParams = new URLSearchParams(url.search);

		// Update the 'limit' parameter
		if (searchParams.get('limit') !== selectedValue.toString()) {
			searchParams.set('limit', selectedValue);
			url.search = searchParams.toString();
			window.location.href = url.toString();
		}
	});
	
	
	/* start publications search exports */
	
	// fetch 1000 records for export
	function fetchDataForPublicationsExport(callback) {
		
		// Extract from URL
		const urlParams = new URLSearchParams(window.location.search);
		
		// List of parameter names to check
		const paramNames = [
			'sort', 'kwd', 'yrl', 'yrh', 'age', 'gnd', 'scc', 'std', 'sta', 
			'upl', 'sra', 'stg', 'brd', 'ins', 'mat'
		];

		// Params
		const params = {
			action: "find_papers_and_metrics",
			fields: 'id,title,publication,excerpt,total_authors,total_affiliations,total_citations,study_countries',
			limit: 1000,
			offset: 0
		};

		// Conditionally add parameters if they are available
		paramNames.forEach(name => {
			const value = urlParams.get(name);
			if (value !== null) {
				params[name] = value;
			}
		});
		
		// call api
        jQuery.ajax({
            url: arAjax.ajaxurl,
            type: "GET",
            data: params,
            success: function(response) {
                if (response && response.status && parseInt(response.status, 10) === 200) {
                    const publications = response.result.publications;
                    const rows = [["ID", "URL", "Title", "Publication", "Excerpt", "Countries", "Citations", "Authors", "Affiliations"]];
					publications.forEach(pub => {
                        const id = pub.id;
						const url = window.location.origin + '/paper/' + pub.id  + '/';
						const title = pub.title ? pub.title.replace(/[\r\n]+/g, ' ').replace(/\s{2,}/g, ' ') : '';
                        const publication = pub.publication || '';
						const excerpt = pub.excerpt ? pub.excerpt.replace(/[\r\n]+/g, ' ').replace(/\s{2,}/g, ' ') : 'No abstract available...';
                        const countries = pub.study_countries ? pub.study_countries.map(country => country.label).join(', ') : '';
                        const citations = parseInt(pub.total_citations, 10) || 0;
                        const authors = parseInt(pub.total_authors, 10) || 0;
                        const affiliations = parseInt(pub.total_affiliations, 10) || 0;
                        rows.push([id, url, title, publication, excerpt, countries, citations, authors, affiliations]);
                    });
                        callback(rows);
                } else {
                    console.log("Invalid status code returned from the API call.");
                }
            },
            error: function() {
                console.error("An error occurred with the ajax request.");
            }
        });
    }
		
	// export publications search data to CSV
    function exportPublicationsToCSV() {
        fetchDataForPublicationsExport(rows => {
            const worksheet = XLSX.utils.aoa_to_sheet(rows);
            const csv = XLSX.utils.sheet_to_csv(worksheet, { FS: ',', RS: '\n', forceQuotes: true });
			const bom = '\uFEFF';
			const utf8Csv = bom + csv;
            const blob = new Blob([utf8Csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
			const formattedDate = new Date().toISOString().replace(/[-:.TZ]/g, '').slice(0, 14);
			const filename = `publications_${formattedDate}_export.csv`;
            link.setAttribute("href", url);
            link.setAttribute("download", filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    // export publications search data to Excel
    function exportPublicationsToExcel() {
        fetchDataForPublicationsExport(rows => {
            const worksheet = XLSX.utils.aoa_to_sheet(rows);
            const workbook = XLSX.utils.book_new();
			const formattedDate = new Date().toISOString().replace(/[-:.TZ]/g, '').slice(0, 14);
			const filename = `publications_${formattedDate}_export.xlsx`;
            XLSX.utils.book_append_sheet(workbook, worksheet, "Results");
            XLSX.writeFile(workbook, filename);
        });
    }
	
	// request selected publications search summarization
    function exportPublicationsToSummary() {
		  
		// Collect paper IDs from highlighted elements
		const paperIds = $('.ar-search-result.highlighted .add-to-analysis').map(function() { 
			return $(this).data('paper-id'); 
		}).get();

		// Proceed if there are selected papers
		if (paperIds.length > 0) {
			
			// loading
			$('button.create-summary i.fas').removeClass('fa-robot').addClass('fa-sync fa-spin');
			
			// Send the comma-separated paper IDs via AJAX
			let entity_type = 'summary';
			let entity_id = paperIds.join(',');
			let entity_field = 'summary';
			
			// entity_type, entity_id, identity_field
			create_ai_task_by_entity_id(entity_type, entity_id, entity_field);
		 
  		} else {
			console.log("No papers selected for analysis.");
		}
		  
	}
		
	// event listeners for publications search data exports
    $('button.export-pub-action.export-csv').on('click', function() { exportPublicationsToCSV(); });
    $('button.export-pub-action.export-excel').on('click', function() { exportPublicationsToExcel(); });
    $('button.export-pub-action.create-summary').on('click', function() { exportPublicationsToSummary(); });
	
	/*
	// Function to export data to PDF
	// https://github.com/tecnickcom/tcpdf
    function exportToPDF() {
		let htmlElement = $('#search-container').html();
		if (htmlElement.length > 0) {
			
			$.ajax({
				url: arAjax.ajaxurl,
				type: 'POST',
				data: {
					action: 'get_pdf_from_html',
					html: htmlElement
				},
				success: function(response) {
					if (response.status && response.url && response.status === 200) {
						window.location.href = response.url;
					} else {
						console.log(response.message);
					}
				},
				error: function(response) {
					console.log('Error:', response);
				}
			});
			
		} else {
			console.log('HTML not captured!');
		}

	}

	$('button.export-pdf').on('click', function() {
        exportToPDF();
    });
	*/
	
	/* end publications search exports */
	
	
	/* start entities search exports */
	
	// fetch 1000 records for export
	function fetchDataForEntitiesExport(callback) {
		
		// extract from url
		const urlParams = new URLSearchParams(window.location.search);
		
		// List of parameter names to check
		const paramNames = ['sort', 'src', 'types', 'search'];
		
		// params
        const params = {
            action: "get_entity",
            limit: 1000,
            offset: 0
        };

		// Conditionally add parameters if they are available
		paramNames.forEach(name => {
			const value = urlParams.get(name);
			if (value !== null) {
				params[name] = value;
			}
		});
		
		// call api
        jQuery.ajax({
            url: arAjax.ajaxurl,
            type: "GET",
            data: params,
            success: function(response) {
                if (response && response.status && response.result && parseInt(response.status, 10) === 200) {
                    
					// types and possible fields
					const dataTypes = ['authors', 'sponsors', 'institutions'];
					const rows = [["ID", "URL", "Name", "Country", "Image", "Citations", "Papers"]];
					
					// process
					dataTypes.forEach(type => {
						if (response.result[type]) {
							response.result[type].forEach(item => {
								const id = item.id;
								const page_prefix = type.endsWith("s") ? type.slice(0, -1) : type; // authors > author
								const name = item.name ? item.name.replace(/[\r\n]+/g, ' ').replace(/\s{2,}/g, ' ') : '';
								const cc = item.cc || '';
								const image = item.image || '';
								const citations = parseInt(item.citations, 10) || 0;
								const papers = parseInt(item.papers, 10) || 0;
								
								// url
								if(page_prefix == 'author') {
									const url = arAuthorBase + item.id  + '/';
								}
								if(page_prefix == 'institution') {
									const url = arInstitutionBase + item.id  + '/';
								}
								if(page_prefix == 'sponsor') {
									const url = arSponsorBase + item.id  + '/';
								}
								
								// push								
								rows.push([id, url, name, cc, image, citations, papers]);
							});
						}
					});
                    
					// run
					callback(rows);
					
                } else {
                    console.log("Invalid status code returned from the API call.");
                }
            },
            error: function() {
                console.error("An error occurred with the ajax request.");
            }
        });
    }
		
	// export publications search data to CSV
    function exportEntitiesToCSV() {
        fetchDataForEntitiesExport(rows => {
            const worksheet = XLSX.utils.aoa_to_sheet(rows);
            const csv = XLSX.utils.sheet_to_csv(worksheet, { FS: ',', RS: '\n', forceQuotes: true });
			const bom = '\uFEFF';
			const utf8Csv = bom + csv;
            const blob = new Blob([utf8Csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
			const formattedDate = new Date().toISOString().replace(/[-:.TZ]/g, '').slice(0, 14);
			const filename = `entities_${formattedDate}_export.csv`;
            link.setAttribute("href", url);
            link.setAttribute("download", filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    // export publications search data to Excel
    function exportEntitiesToExcel() {
        fetchDataForEntitiesExport(rows => {
            const worksheet = XLSX.utils.aoa_to_sheet(rows);
            const workbook = XLSX.utils.book_new();
			const formattedDate = new Date().toISOString().replace(/[-:.TZ]/g, '').slice(0, 14);
			const filename = `entities_${formattedDate}_export.xlsx`;
            XLSX.utils.book_append_sheet(workbook, worksheet, "Results");
            XLSX.writeFile(workbook, filename);
        });
    }
		
	// event listeners for publications search data exports
    $('button.export-entities-action.export-csv').on('click', function() { exportEntitiesToCSV(); });
    $('button.export-entities-action.export-excel').on('click', function() { exportEntitiesToExcel(); });
		
	/* end entities search exports */
	
		
});