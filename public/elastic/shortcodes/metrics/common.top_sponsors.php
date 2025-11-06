<?php

# Sponsorship Trends
ob_start();
?>
<div id="widget-top-sponsors" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Sponsorship Trends', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Amount of sponsored publications', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_top_sponsors"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_top_sponsors(api_response) {    
        jQuery(document).ready(function($) {
            if (parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.sponsors && Object.keys(api_response.result.aggregations.sponsors).length > 0) {
                    
                // extract api_response
                var sponsorsData = api_response.result.aggregations.sponsors;
                
                // Extract labels, counts and urls
                var labels = sponsorsData.map(function(item) { return truncateString(item.name, 60); });                        
                var counts = sponsorsData.map(function(item) { return item.total; });
                var urls = sponsorsData.map(function(item) { return arSponsorBase + item.id + "/"; });
                
                // percents from subset
                var totalSum = counts.reduce(function(acc, count) { return acc + count; }, 0);
                var percents = counts.map(function(count) { return parseFloat(((count / totalSum) * 100).toFixed(1)); });
                
                // Build the chart
                var options = {
                    chart: {
                        type: "pie",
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
                        horizontalAlign: "left",
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val, opts) {
                            return val.toFixed(1) + " %";
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val, opts) {
                                return counts[opts.dataPointIndex].toLocaleString("en").replace(/,/g," ") + " (" + val.toFixed(1) + "%)";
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
                                offsetY: 10 // Add some offset to separate the legend from the chart
                            }
                        }
                    }]
                };

                var chart = new ApexCharts(document.getElementById("widget_top_sponsors"), options);
                chart.render();
                $("#widget-top-sponsors").removeClass("d-none");

            } else {
                $("#widget-top-sponsors").remove();
            }
        });
    }
</script>
<?php

	$widgets_html .= ob_get_clean();
