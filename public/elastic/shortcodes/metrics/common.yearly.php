<?php

# Yearly Insights
ob_start();
?>
<div id="widget-common-yearly" class="d-none">
    <div class="card-body">
        <div class="card mb-4 py-3 px-2 chart-widget">
            <div class="card-body">
                <h2 class="text-center title"><?php echo esc_html(__('Yearly Insights', 'african-research')); ?></h2>
                <h5 class="text-center subtitle mb-4 fw-normal"><?php echo esc_html(__('Amount of publications per year', 'african-research')); ?></h5>
                <p class="card-chart">
                    <div id="widget_year_chart"></div>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function metrics_common_yearly(api_response) {    
        jQuery(document).ready(function($) {
            if (api_response && api_response.status && parseInt(api_response.status, 10) === 200 && api_response.result.aggregations && api_response.result.aggregations.study_year && Object.keys(api_response.result.aggregations.study_year).length > 0) {
                                    
                // extract data
                var studyYearData = api_response.result.aggregations.study_year;
                    
                // reverse
                studyYearData.reverse();

                // Extract labels and counts for the chart
                var labels = studyYearData.map(function(item) { return item.label; });
                var counts = studyYearData.map(function(item) { return item.total; });
                    
                // percents from subset
                var totalSum = counts.reduce(function(acc, count) { return acc + count; }, 0);
                var percents = counts.map(function(count) { return parseFloat(((count / totalSum) * 100).toFixed(1)); });
                
                // Build the chart
                var options = {
                    chart: { type: "bar", height: 350, toolbar: { show: false } },
                    colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                    plotOptions: {
                        bar: {
                            horizontal: false,
                        }
                    },
                    dataLabels: {
                        enabled: false,
                        formatter: function (val) {
                            return val.toLocaleString("en").replace(/,/g, " ");
                        },
                        offsetY: -20,
                        style: {
                            fontSize: "12px",
                            colors: JSON.parse(<?php echo json_encode($chart_colors); ?>),
                        }
                    },
                    series: [{
                        name: "<?php echo esc_js(__('Publications', 'african-research')); ?>",
                        data: counts
                    }],
                    xaxis: {
                        categories: labels,
                    },
                    yaxis: {
                        title: {
                            text: "<?php echo esc_js(__('Count', 'african-research')); ?>"
                        }
                    },
                    responsive: [{
                        breakpoint: 768,
                        options: {
                            chart: { type: "bar", height: 500 },
                            plotOptions: { 
                                bar: { 
                                    horizontal: true 
                                } 
                            }
                        }
                    }]
                };
                    
                $("#widget-common-yearly").fadeIn("fast");
                var chart = new ApexCharts(document.getElementById("widget_year_chart"), options);
                chart.render();
                $("#widget-common-yearly").removeClass("d-none");

            } else {
                $("#widget-common-yearly").remove();
            }
        });
    }    
</script>
<?php

$widgets_html .= ob_get_clean();
