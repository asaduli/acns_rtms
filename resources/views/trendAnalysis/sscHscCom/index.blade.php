@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.SSC_HSC_COMPETITIVE_ANALYSIS')
            </div>
        </div>
        <div class="portlet-body">

            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'sscHscCom/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-2" for="fromId">@lang('label.FROM'):<span class="text-danger">*</span></label>
                        <div class="col-md-8">
                            {!! Form::select('from_id', $trainingYearList, Request::get('from_id'), ['class' =>'form-control js-source-states', 'id' => 'fromId']) !!}
                            <span class="text-danger">{{ $errors->first('from_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-2" for="trainingYearId">@lang('label.BORDER_TO'):<span class="text-danger">*</span></label>
                        <div class="col-md-8">
                            {!! Form::select('to_id', $trainingYearList, Request::get('to_id'), ['class' =>'form-control js-source-states', 'id' => 'toId']) !!}
                            <span class="text-danger">{{ $errors->first('to_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.GENERATE')
                    </button>
                </div>
            </div>
            {!! Form::close() !!}
            <!-- End Filter -->

            @if(request()->generate == 'true')
                <div id="reportBody">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="SscBarchart"style="max-width: 100%;height: 400px;"></div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<!--<script src="{{asset('public/js/chart.min.js')}}" type="text/javascript"></script>-->
<script src="{{asset('public/js/apexcharts.min.js')}}" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {
        // $(document).on("change", "#fromId,#toId", function () {
        //     $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
        //     $('#reportBody').html('');
        //     var fromTrYear = $("#fromId").val();
        //     var toTrYear = $("#toId").val();
        //     var options = {
        //     closeButton: true,
        //             debug: false,
        //             positionClass: "toast-bottom-right",
        //             onclick: null
        //             };
        //     $.ajax({
        //         url: "{{ URL::to('sscHscCom/getCenter')}}",
        //         type: "POST",
        //         dataType: "json",
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         },
        //         data: {
        //             fromTrYear_id: fromTrYear,
        //             toTrYear_id: toTrYear,
        //         },
        //         beforeSend: function () {
        //             App.blockUI({boxed: true});
        //         },
        //         success: function (res) {
        //             if (res.center != '') {
        //             $('#centerId').html(res.center);
        //             $('.js-source-states').select2();
        //             }
        //             App.unblockUI();
        //         },
        //         error: function (jqXhr, ajaxOptions, thrownError) {
        //             toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
        //             App.unblockUI();
        //         }
        //     }); //ajax
        // });
            <?php if (request()->generate == 'true') { ?>
                //    bar chart basch wise wt %
                //BAR CHART START

                var options = {

                chart: {
                    height: 450,
                            type: 'bar',
                            toolbar: {
                            show: false
                            },
                },
                plotOptions: {
                    bar: {
                    horizontal: false,
                            columnWidth: '50%',
                            //                        endingShape: 'rounded',
                            dataLabels: {
                            position: 'top', // top, center, bottom
                            },
                    },
                },
                colors: ['#369EAD', '#C24642', '#7F6084'],
                dataLabels: {
                    enabled: true,
                            formatter: function (val) {
                                return val + "%";
                            },
                            offsetY: - 20,
                            style: {
                            fontSize: '12px',
                                    colors: ["#000"]
                            }
                    },
                    stroke: {
                    show: true,
                            width: 2,
                            colors: ['transparent']
                    },
                    series: [{
                        name: "@lang('label.SSC')",
                        data: [
                                <?php
                                    if (!empty($batchList)) {
                                        foreach ($batchList as $batchId => $batchName) {
                                            $SscTotalPercent = !empty($finalTargetArr[$batchId][1]->mark) ? $finalTargetArr[$batchId][1]->mark : 0;
                                            ?>
                                                            "{{$SscTotalPercent}}",
                                            <?php
                                        }
                                    }
                                ?>
                            ]
                    }, {
                    name:  "@lang('label.HSC')",
                            data: [

                                <?php
                                    if (!empty($batchList)) {
                                        foreach ($batchList as $batchId => $batchName) {
                                            $HscTotalPercent = !empty($finalTargetArr[$batchId][2]->mark) ? $finalTargetArr[$batchId][2]->mark : 0;
                                            ?>
                                                            "{{$HscTotalPercent}}",
                                            <?php
                                        }
                                    }
                                ?>

                            ]
                    }],
                xaxis: {
                labels: {
                rotate: - 45
                },
                        categories: [
                                    <?php
                                        if (!empty($batchList)) {
                                            foreach ($batchList as $batchId => $batchName) {
                                                ?>
                                                                "Batch: {{$batchName}}",
                                                <?php
                                            }
                                        }
                                    ?>
                        ],
                },
                yaxis: {
                title: {
                text: "@lang('label.SSC_HSC_COMPETITIVE_ANALYSIS')"
                }
                },
                fill: {
                //            opacity: 1
                type: 'gradient',
                        gradient: {
                        shade: 'light',
                                type: "horizontal",
                                shadeIntensity: 0.50,
                                gradientToColors: undefined,
                                inverseColors: true,
                                opacityFrom: 1.95,
                                opacityTo: 2.95,
                                stops: [80, 50, 80]
                        },
                },
                tooltip: {
                y: {
                formatter: function (val) {
                return  val +"%";
                }
                }
                }
                }

                var chart = new ApexCharts(
                        document.querySelector("#SscBarchart"),
                        options
                        );
                chart.render();
                //BAR CHART END



        <?php } ?>
    });
</script>
@stop
