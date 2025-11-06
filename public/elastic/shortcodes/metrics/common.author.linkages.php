<?php

# Linkages and clusters based on co-authorships and co-citations
if(isset($author_id) && $author_id > 0) {
	
	# api link
	$endpoint = site_url().'/wp-admin/admin-ajax.php?action=get_author_network&id='.$author_id;
	$url = 'https://app.vosviewer.com/?simple_ui=true&json='.urlencode($endpoint);
	
	# capture html
	ob_start();
?>

<div id="widget-linkages-and-clusters" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Co-authorship Linkages and Clusters', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('An interactive map of linkages and clusters of fellows based on co-authorships', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_linkages_and_clusters"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_linkages_and_clusters(api_response) {
        jQuery(document).ready(function($) {
            
            // append 
            $("#widget_linkages_and_clusters").html('<iframe allowfullscreen="true" src="<?php echo esc_url($url); ?>" width="100%" height="75%" style="max-width: 1200px; min-height: 500px;" class="linkages-and-clusters-map" loading="lazy"></iframe>');
            
            // reveal
            $("#widget-linkages-and-clusters").removeClass("d-none");
        
        });
    }
</script>

<?php
	
	# get html to variable
	$widgets_html .= ob_get_clean();
}

