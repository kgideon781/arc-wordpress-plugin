<?php

# Top Publications
ob_start();
?>
<div id="widget-top-publications" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Most Cited Papers', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Top Publications Authored or Co-Authored', 'african-research')); ?></h5>
                <p id="widget_top_publications" class="card-chart"></p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_top_publications(api_response) {
        jQuery(document).ready(function($) {
            if (parseInt(api_response.status, 10) === 200 && api_response.result && api_response.result.publications && Object.keys(api_response.result.publications).length > 0) {
                
                // extract data
                var papersData = api_response.result.publications;

                // create ul element
                var str_paper = '<ul class="publication_list">';
                // iterate through each paper and create li elements
                $.each(papersData, function(index, paper) {
                    let publication = paper.study_publication_meta && paper.study_publication_meta.length > 0 ? paper.study_publication_meta : "<?php echo esc_js(__('No Journal information available.', 'african-research')); ?>";
                    str_paper += '<li><div class="publication_row"><a href="' + arPaperBase + paper.identifiers.id + '/">' + paper.title + '</a></div><div class="publication_meta">' + publication + '</div></li>';
                });
                str_paper += '</ul>';

                // append the ul to a container in your HTML
                $("#widget_top_publications").append(str_paper);
                $("#widget-top-publications").removeClass("d-none");

            } else {
                $("#widget-top-publications").remove();
            }
        });
    }    
</script>
<?php
$widgets_html .= ob_get_clean();
?>
