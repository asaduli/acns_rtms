<!--Recruit Summary modal-->
<div class="modal fade" id="recruitSummaryModal" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div id="showRecruitSummary">
        </div>
    </div>
</div>

<div id="activeYrBarChart" style="min-width: 300px; height: 350px; margin: 0 auto;"></div>
<script type="text/javascript">
    $(function() {
        //BAR CHART START
        var colors = ['#008FFB', '#26a69a', '#775DD0', '#00E396', '#FF4560', '#FEB019',
            '#546E7A', '#D10CE8'
        ];
        var options = {
            chart: {
                height: 300,
                type: 'bar',
                toolbar: {
                    show: false
                },

                events: {
                    dataPointSelection: function(event, chartContext, config) {
                        var categoryIndex = config.dataPointIndex;
                        var categoryName = options.xaxis.categories[categoryIndex];

                        if (categoryName === "@lang('label.ON_PARADE')" ||
                            categoryName === "@lang('label.PPGF')" ||
                            categoryName === "@lang('label.ABSENT')") {

                            // Make AJAX call
                            $.ajax({
                                url: 'dashboard/getRecruitSummary',
                                method: 'POST',
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]')
                                        .attr('content')
                                },
                                data: {
                                    category: categoryName
                                },
                                success: function(response) {
                                    $("#recruitSummaryModal").modal("show");
                                    $("#showRecruitSummary").html(response
                                        .html);
                                    $('.tooltips').tooltip();
                                    //table header fix
                                    $(".table-head-fixer-color")
                                        .tableHeadFixer();
                                },
                                error: function(error) {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                            });
                        }
                    }
                }
            },
            colors: colors,
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '50%',
                    distributed: true,
                    //                                    endingShape: 'rounded',
                    dataLabels: {
                        position: 'top', // top, center, bottom
                    },
                },
            },
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val;
                },
                offsetY: -20,
                style: {
                    fontSize: '12px',
                    colors: ["#000"]
                }
            },
            stroke: {
                show: true,
                width: 2,
                //                                colors: ['transparent']
            },
            series: [{
                name: "@lang('label.RECRUIT')",
                data: [
                    "{{ $recruitPlanned }}",
                    // "{{ $rectJoint }}",
                    "{{ $rectCurrent }}",
                    "{{ $rectOnParadeCount }}",
                    "{{ $ppgfCount }}",
                    "{{ $absentcount }}",
                ]
            }, ],
            xaxis: {
                labels: {
                    rotate: -25,
                    style: {
                        colors: colors,
                        fontSize: '12px'
                    }
                },
                categories: [
                    "@lang('label.PLANNED_STRENGTH')",
                    // "@lang('label.JOINED_STR')",
                    "@lang('label.TOTAL_STRENGTH')",
                    "@lang('label.ON_PARADE')",
                    "@lang('label.PPGF')",
                    "@lang('label.ABSENT')",
                ],
            },
            yaxis: {
                title: {
                    text: 'Recruit Statistics (All Batches)'
                }
            },
            fill: {
                //                                opacity: 1
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: "horizontal",
                    shadeIntensity: 0.50,
                    gradientToColors: undefined,
                    inverseColors: true,
                    opacityFrom: 0.95,
                    opacityTo: 0.95,
                    stops: [80, 50, 80]
                },
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val;
                    }
                }
            }
        }

        var chart = new ApexCharts(
            document.querySelector("#activeYrBarChart"),
            options
        );
        chart.render();

        // endof bar chart

    });
</script>
