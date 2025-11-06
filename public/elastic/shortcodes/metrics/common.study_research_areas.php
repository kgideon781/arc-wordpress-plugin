<?php

# Research Areas Dispersion
ob_start();
?>
<div id="widget-research-areas" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Research Areas Dispersion', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Percentage distribution of research areas', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_study_research_areas"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_study_research_areas(api_response) {    
        jQuery(document).ready(function($) {        
            if (parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.study_research_areas && Object.keys(api_response.result.aggregations.study_research_areas).length > 0) {
                
                // extract data
                var study_research_areasData = api_response.result.aggregations.study_research_areas;
                
                // Extract labels, counts
                var labels = study_research_areasData.map(function(item) { return truncateString(item.label, 60); });                
                var counts = study_research_areasData.map(function(item) { return item.total; });
                
                // percents from subset
                var totalSum = counts.reduce(function(acc, count) { return acc + count; }, 0);
                var percents = counts.map(function(count) { return parseFloat(((count / totalSum) * 100).toFixed(1)); });
                
                // Build the chart
                var options = {
                    chart: {
                        type: "bar",
                        height: 350,
                        toolbar: {
                            show: false
                        }
                    },
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                    plotOptions: {
                        bar: { horizontal: false }
                    },
                    series: [{
                        name: "<?php echo esc_js(__('Publications', 'african-research')); ?>",
                        data: percents
                    }],
                    xaxis: {
                        categories: labels,
                    },
                    yaxis: {
                        title: { text: "<?php echo esc_js(__('Percentage', 'african-research')); ?>" },
                        labels: {
                            formatter: function (val) {
                                return val + " %";
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false,
                        formatter: function (val, opts) {
                            return val + " %";
                        },
                        offsetY: -20,
                        style: {
                            fontSize: "12px",
                            colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val, opts) {
                                return counts[opts.dataPointIndex].toLocaleString("en").replace(/,/g," ") + " (" + val + "%)";
                            }
                        }
                    },
                    responsive: [{
                        breakpoint: 768, // Set the breakpoint where you want to change the chart type and height
                        options: {
                            chart: {
                                type: "bar", // Change to a horizontal bar chart for responsiveness
                                height: 500 
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: true,
                                }
                            }
                        }
                    }]
                };

                var chart = new ApexCharts(document.getElementById("widget_study_research_areas"), options);
                chart.render();
                $("#widget-research-areas").removeClass("d-none");

            } else {
                $("#widget-research-areas").remove();
            }
        });
    }    
</script>
<?php

	$widgets_html .= ob_get_clean();
	