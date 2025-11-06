<?php

# Research Locations
ob_start();
?>
<div id="widget-research-locations" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Research Locations', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Comparative Analysis of Research Locations', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_study_countries"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_research_locations(api_response) {    
        jQuery(document).ready(function($) {        
            if (parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.study_countries && Object.keys(api_response.result.aggregations.study_countries).length > 0) {
                
                // extract data
                var study_countriesData = api_response.result.aggregations.study_countries;
                
                // Extract labels, counts and urls
                var labels = study_countriesData.map(function(item) { return truncateString(item.label, 60); });                
                var counts = study_countriesData.map(function(item) { return item.total; });
                
                // percents from subset
                var totalSum = counts.reduce(function(acc, count) { return acc + count; }, 0);
                var percents = counts.map(function(count) { return ((count / totalSum) * 100).toFixed(1); });
                        
                // Build the chart
                
                // Prepare data for treemap
                var data = [];
                for (var i = 0; i < labels.length; i++) {
                    data.push({ x: labels[i], y: percents[i] });
                }

                var options = {
                    chart: {
                        type: "treemap",
                        height: 420,
                        toolbar: {
                            show: false
                        },
                    },
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                    series: [{
                        name: "<?php echo esc_js(__('Publications', 'african-research')); ?>",
                        data: data
                    }],
                    tooltip: {
                        y: {
                            formatter: function(val, opts) {
                                return counts[opts.dataPointIndex].toLocaleString("en").replace(/,/g," ") + " (" + val + "%)";
                            }
                        }
                    },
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
                    
                var chart = new ApexCharts(document.getElementById("widget_study_countries"), options);
                chart.render();
                $("#widget-research-locations").removeClass("d-none");

            } else {
                $("#widget-research-locations").remove();
            }
        });
    }    
</script>

<?php

$widgets_html .= ob_get_clean();
