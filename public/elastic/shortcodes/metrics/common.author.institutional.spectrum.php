<?php

# institutional spectrum

# capture html
ob_start();
?>

<div id="widget-common-author-institutional-spectrum" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Institutional Spectrum', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Most Recent Affiliations', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_common_author_institutional_spectrum"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_author_institutional_spectrum(api_response) {
        jQuery(document).ready(function($) {
            if (parseInt(api_response.status, 10) === 200 && api_response.result && api_response.result.metadata && api_response.result.metadata.history && api_response.result.metadata.history.length > 0) {
            
                // extract api_response
                var history = api_response.result.metadata.history;
                
                // Extract labels, counts and urls
                var labels = history.map(function(item) { return truncateString(item.name, 60); });                        
                var counts = history.map(function(item) { return item.yearsTotal; });
                var urls = history.map(function(item) { return arInstitutionBase + item.affiliation_id + "/"; });
                
                // percents from subset
                var totalSum = counts.reduce(function(acc, count) { return acc + count; }, 0);
                var percents = counts.map(function(count) { return parseFloat(((count / totalSum) * 100).toFixed(1)); });
                
                // chart
                var options = {
                    chart: {
                        type: "pie", // Change chart type to "pie"
                        height: 380,
                        toolbar: {
                            show: false
                        },
                        events: {
                            legendClick: function(chartContext, seriesIndex, config) {
                                window.open(urls[seriesIndex], "_blank");
                            }
                        }
                    },
                    series: percents,
                    labels: labels,
                    legend: {
                        show: true, 
                        position: "right", 
                        horizontalAlign: "left"
                    },
                    dataLabels: {
                        enabled: false, // Set to false to remove percentages
                    },
                    tooltip: {
                        y: {
                            formatter: function (val, opts) {
                                return counts[opts.dataPointIndex].toLocaleString("en").replace(/,/g, " ");
                            }
                        }
                    },
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                    responsive: [{
                        breakpoint: 768, 
                        options: {
                            chart: {
                                height: 900 
                            },
                            legend: {
                                position: "bottom", 
                                horizontalAlign: "center", 
                                offsetY: 10
                            }
                        }
                    }]
                };
                
                // add chart
                var chart = new ApexCharts(document.getElementById("widget_common_author_institutional_spectrum"), options);
                chart.render();
                
                // start table
                var html_table = '<div class="table-wrapper"><div class="row gx-0"><div class="table-responsive"><table class="table table-striped author_institution_table"><thead class="thead-dark"><tr><th scope="col" class="col-6 institution-name-title"><?php echo esc_html(__('Institution', 'african-research')); ?></th><th scope="col" class="col-3 institution-country-title"><?php echo esc_html(__('Country', 'african-research')); ?></th><th scope="col" class="col-1 text-center institution-years-title"><?php echo esc_html(__('Start Year', 'african-research')); ?></th><th scope="col" class="col-1 text-center institution-years-title"><?php echo esc_html(__('End Year', 'african-research')); ?></th><th scope="col" class="col-1 text-center institution-years-title"><?php echo esc_html(__('Affiliated Years', 'african-research')); ?></th></tr></thead><tbody class="table-group-divider">';
                
                // rows
                $.each(history, function (index, arr) {
                    let aff_start_year = arr.startYear || '';
                    let aff_end_year = arr.endYear || '';
                    let aff_years = arr.yearsTotal || '';
                    let aff_id = arr.affiliation_id || '';
                    let aff_name = arr.name || '';
                    let aff_country = arr.country || '';
                    let url = arInstitutionBase + aff_id + '/';
                    let link = '<a rel="noopener noreferrer" href="' + url + '">' + aff_name + '</a>';
                    
                    if (aff_id > 0 && aff_name && aff_years > 0) {
                        html_table += '<tr><td class="institution-name">' + link + '</td><td scope="row" class="institution-country">' + (aff_country ? aff_country : '<?php echo esc_js(__('N/A', 'african-research')); ?>') + '</td><td scope="row" class="text-center institution-startyear">' + aff_start_year + '</td><td scope="row" class="text-center institution-endyear">' + aff_end_year + '</td><td scope="row" class="text-center institution-year">' + aff_years + '</td></tr>';
                    }
                });
                
                // end table
                html_table += '</tbody></table></div></div></div>';
        
                // append 
                $("#widget_common_author_institutional_spectrum").append(html_table);
            
                // reveal
                $("#widget-common-author-institutional-spectrum").removeClass("d-none");
            
            } else {
                $("#widget-common-author-institutional-spectrum").remove();
            }
        
        });
    }
</script>

<?php

# get html to variable
$widgets_html .= ob_get_clean();
