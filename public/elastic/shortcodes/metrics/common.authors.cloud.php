<?php

# Top Authors (word cloud)
ob_start();
?>
<div id="widget-common-authors-cloud" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Top authors', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Click to view the authors dashboard', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_common_authors_cloud"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_authors_cloud(api_response) {    
        jQuery(document).ready(function($) {        
            if (parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.authors && Object.keys(api_response.result.aggregations.authors).length > 0) {
                                
                // extract data
                var authorsData = api_response.result.aggregations.authors;
                
                // Number of authors
                var numAuthors = authorsData.length;

                // Calculate weights based on position with decreasing rate
                var weights = authorsData.map(function(item, index) {
                    // Highest weight for the first item, decreasing by less for each subsequent item
                    return numAuthors - index - (index * 0.3);
                });
                
                // Build the wordCloud array
                var wordCloudArray = authorsData.map(function(item, index) {
                    return {
                        text: truncateString(item.name, 60),
                        weight: weights[index],
                        link: arAuthorBase + item.id + "/"
                    };
                });
                
                // must come before adding chart, else blank
                $("#widget-common-authors-cloud").removeClass("d-none");
                
                // Build the chart
                // # http://mistic100.github.io/jQCloud/index.html#usage
                $("#widget_common_authors_cloud").jQCloud(wordCloudArray, { 
                    height: 380, 
                    autoResize: true,
                    fontSize: { from: 0.045, to: 0.015},
                    delay: 20,
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                });

            } else {
                $("#widget-common-authors-cloud").remove();
            }
        });
    }    
</script>
<?php
	
	$widgets_html .= ob_get_clean();
