<?php

# stats
ob_start();
?>
<div id="widget-common-stats" class="d-none">
    <div id="widget_common_stats" class="row">
    </div>
</div>

<script>
    function metrics_common_bibliometrics_stats(api_response) {    
        jQuery(document).ready(function($) {        
            if (parseInt(api_response.status, 10) === 200 && api_response.result.metrics && Object.keys(api_response.result.metrics).length > 0) {
                                
                // extract data
                var metricsData = api_response.result.metrics;
                
                // stats
                var statsConfig = {
                    'total_citations': {'label': '<?php echo esc_js(__('Citations', 'african-research')); ?>', 'ico': 'fas fa-comment-dots'},
                    'total_papers': {'label': '<?php echo esc_js(__('Publications', 'african-research')); ?>', 'ico': 'fas fa-file-alt'},        
                    'total_years': {'label': '<?php echo esc_js(__('Years of Publications', 'african-research')); ?>', 'ico': 'fas fa-calendar-alt'},
                    
                    'total_affiliations': {'label': '<?php echo esc_js(__('Institutions', 'african-research')); ?>', 'ico': 'fas fa-university'},
                    'total_sponsors': {'label': '<?php echo esc_js(__('Sponsors', 'african-research')); ?>', 'ico': 'fas fa-handshake'},
                    'total_authors': {'label': '<?php echo esc_js(__('Researchers', 'african-research')); ?>', 'ico': 'fas fa-user-friends'},
                    
                    'authored_group': {'label': '<?php echo esc_js(__('Co-Authored', 'african-research')); ?>', 'ico': 'fas fa-users-cog'},
                    'authored_single': {'label': '<?php echo esc_js(__('Single Authored', 'african-research')); ?>', 'ico': 'fas fa-user'},
                    'average_impact_factor': {'label': '<?php echo esc_js(__('Avg Impact Factor', 'african-research')); ?>', 'ico': 'fas fa-star'},
                    
                    'citations_per_author': {'label': '<?php echo esc_js(__('Citations per Author', 'african-research')); ?>', 'ico': 'fas fa-user-edit'},                        
                    'citations_per_paper': {'label': '<?php echo esc_js(__('Citations per Paper', 'african-research')); ?>', 'ico': 'fas fa-file-alt'},
                    'citations_per_sponsor': {'label': '<?php echo esc_js(__('Citations per Sponsor', 'african-research')); ?>', 'ico': 'fas fa-hand-holding-usd'},
                    
                    'hindex': {'label': '<?php echo esc_js(__('H-Index', 'african-research')); ?>', 'ico': 'fas fa-sort-numeric-up'},
                    
                    'activity_level': {'label': '<?php echo esc_js(__('Activity Level', 'african-research')); ?>', 'ico': 'fas fa-chart-line'},
                    'academic_influence': {'label': '<?php echo esc_js(__('Academic Influence', 'african-research')); ?>', 'ico': 'fas fa-globe'},
                    'academic_impact': {'label': '<?php echo esc_js(__('Academic Impact', 'african-research')); ?>', 'ico': 'fas fa-lightbulb'},
                    
                    'gfgp_level': {'label': '<?php echo esc_js(__('GFGP Level', 'african-research')); ?>', 'ico': 'fas fa-level-up-alt'},
                    'kpmg_score': {'label': '<?php echo esc_js(__('KPMG Score', 'african-research')); ?>', 'ico': 'fas fa-chart-bar'},
                };

                // Iterate over statsConfig to maintain the order
                for (var key in statsConfig) {
                    if (statsConfig.hasOwnProperty(key) && metricsData.hasOwnProperty(key)) {
                        
                        // collect
                        var value = metricsData[key];
                        var stat = statsConfig[key];
                        
                        // Check if value is an integer and format it
                        if (Number.isInteger(value)) {
                            value = value.toLocaleString("en-US", { maximumFractionDigits: 0 }).replace(/,/g, " ");
                        }
                        
                        // Check if value is float and format it
                        if (!Number.isInteger(value)) {
                            // Format non-integer values (considered as floating point numbers) with up to 2 decimal places
                            value = value.toLocaleString("en-US").replace(/,/g, " ");
                        }
                        
                        // create
                        var widgetHtml = '<div class="col-lg-4"><div class="card p-2 mb-4 chart-widget stats-widget"><div class="card-body"><div class="row"><div class="col-3 text-center display-4"><i class="' + stat.ico + '"></i></div><div class="col-9 ps-4"><h4 class="mini-title">' + value + '</h4><p class="h6 fw-normal card-text">' + stat.label + '</p></div></div></div></div></div>';
                        
                        // append
                        $("#widget_common_stats").append(widgetHtml);
                    }
                }

                $("#widget-common-stats").removeClass("d-none");

            } else {
                $("#widget-common-stats").remove();
            }
        });
    }
</script>
<?php

# append html to variable
$widgets_html .= ob_get_clean();

