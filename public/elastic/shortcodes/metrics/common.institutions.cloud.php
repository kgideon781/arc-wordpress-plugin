<?php

# Top Institutions (word cloud)
ob_start();
?>
<div id="widget-common-institutions-cloud" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Top Institutions', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Click to view the institutions dashboard', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_common_institutions_cloud"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_institutions_cloud(api_response) {    
        jQuery(document).ready(function($) {        
            if (parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.affiliations && Object.keys(api_response.result.aggregations.affiliations).length > 0) {
            
                // Extract data
                var affiliationsData = api_response.result.aggregations.affiliations;
                                    
                // Calculate weights based on the total field
                var wordCloudArray = affiliationsData.map(function(item) {
                    return {
                        text: truncateString(item.name, 60),
                        weight: item.total,
                        link: arInstitutionBase + item.id + "/"
                    };
                });
                                    
                // must come before adding chart, else blank
                $("#widget-common-institutions-cloud").removeClass("d-none");
                
                // Build the chart
                // # http://mistic100.github.io/jQCloud/index.html#usage
                $("#widget_common_institutions_cloud").jQCloud(wordCloudArray, { 
                    height: 380, 
                    autoResize: true,
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                    fontSize: { from: 0.045, to: 0.015},
                    delay: 20                        
                });

            } else {
                $("#widget-common-institutions-cloud").remove();
            }
        });
    }    
</script>
<?php

	$widgets_html .= ob_get_clean();
