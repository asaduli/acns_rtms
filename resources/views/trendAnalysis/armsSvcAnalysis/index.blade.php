@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.ARMS_SVC')
                </div>
            </div>
            <div class="portlet-body">

                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'armsSvcAnalysis/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger"> *</span></label>
                            @if (Auth::user()->group_id == '8')
                                <!--check auth -->
                                <div class="col-md-8">
                                    <div class="control-label"></div> <strong> {{ $trainingYearInfo->name }}
                                    </strong>
                                    {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId']) !!}
                                </div>
                            @else
                                <div class="col-md-8">
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                        'class' => 'form-control
                                                                js-source-states',
                                        'id' => 'trainingYearId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                                </div>
                            @endif
                            <!--check auth -->
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                    'class' => 'form-control
                                                            js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">

                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('event_id', $eventList, Request::get('event_id'), [
                                    'class' => 'form-control
                                                            js-source-states',
                                    'id' => 'eventId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('event_id') }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="text-center col-md-4 col-md-offset-4">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    @if ($request->generate == 'true')
                        <div class="row">
                            <!--1st chart-->
                            <div class="col-md-12 margin-bottom-20">
                                <div id="armSvcBarchart" style="width: 100%; height: 500px; margin: 0 auto;"></div>
                            </div>
                            <div class="col-md-12 margin-top-20">
                                <div id="chart" style="width: 100%; height: 400px; margin: 0 auto;"></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/js/apexcharts.min.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        $(function() {

            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('armsSvcAnalysis/getBatch') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        training_year_id: trainingYearId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#batchId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#batchId", function() {
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('armsSvcAnalysis/getCenterEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        }
                        if (res.event != '') {
                            $('#eventId').html(res.event);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#centerId,#eventId", function() {
                $('#reportBody').html('');
            });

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
                        columnWidth: '70%',
                        endingShape: 'rounded',
                        dataLabels: {
                            position: 'top', // top, center, bottom
                        },
                    },
                },
                colors: ['#369EAD', '#C24642', '#7F6084'],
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
                    colors: ['transparent']
                },
                series: [{
                    name: "@lang('label.MAXIMUM')",
                    data: [
                        <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $maxVal = !empty($finalArmSvcArr[$svcId]['max']) ? Helper::numberformat($finalArmSvcArr[$svcId]['max']) : Helper::numberformat(0);
        ?> "{{ $maxVal }}",
                        <?php
    }
}
?>
                    ]
                }, {
                    name: "@lang('label.AVERAGE')",
                    data: [

                        <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $avgVal = !empty($finalArmSvcArr[$svcId]['average']) ? Helper::numberformat($finalArmSvcArr[$svcId]['average']) : Helper::numberformat(0);
        ?> "{{ $avgVal }}",
                        <?php
    }
}
?>
                    ]
                }, {
                    name: "@lang('label.MINIMUM')",
                    data: [
                        <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $minVal = !empty($finalArmSvcArr[$svcId]['min']) ? Helper::numberformat($finalArmSvcArr[$svcId]['min']) : Helper::numberformat(0);
        ?> "{{ $minVal }}",
                        <?php
    }
}
?>
                    ]
                }],
                xaxis: {
                    labels: {
                        rotate: -45
                    },
                    categories: [
                        <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        ?> "{{ $armsSvcName }}",
                        <?php
    }
}
?>
                    ],
                },
                yaxis: {
                    title: {
                        text: ''
                    }
                },
                fill: {
                    //            opacity: 1
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: "horizontal",
                        shadeIntensity: 0.25,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0.95,
                        opacityTo: 0.95,
                        stops: [50, 0, 100]
                    },
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val
                        }
                    }
                }
            }

            var chart = new ApexCharts(
                document.querySelector("#armSvcBarchart"),
                options
            );
            chart.render();
            //BAR CHART END


            //LINE CHART START
            var options = {
                chart: {
                    height: 400,
                    type: 'line',
                    shadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 1
                    },
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#369EAD', '#C24642', '#7F6084'],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                series: [{
                        name: "@lang('label.MAXIMUM')",
                        data: [
                            <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $maxVal = !empty($finalArmSvcArr[$svcId]['max']) ? Helper::numberformat($finalArmSvcArr[$svcId]['max']) : Helper::numberformat(0);
        ?> "{{ $maxVal }}",
                            <?php
    }
}
?>
                        ]
                    },
                    {
                        name: "@lang('label.AVERAGE')",
                        data: [
                            <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $avgVal = !empty($finalArmSvcArr[$svcId]['average']) ? Helper::numberformat($finalArmSvcArr[$svcId]['average']) : Helper::numberformat(0);
        ?> "{{ $avgVal }}",
                            <?php
    }
}
?>
                        ]
                    },
                    {
                        name: "@lang('label.MINIMUM')",
                        data: [
                            <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        $minVal = !empty($finalArmSvcArr[$svcId]['min']) ? Helper::numberformat($finalArmSvcArr[$svcId]['min']) : Helper::numberformat(0);
        ?> "{{ $minVal }}",
                            <?php
    }
}
?>
                        ]
                    }
                ],
                title: {
                    text: '.',
                    align: 'left'
                },
                grid: {
                    borderColor: '#e7e7e7',
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                markers: {

                    size: 6
                },
                xaxis: {
                    categories: [
                        <?php
if (!empty($armsSvcList)) {
    foreach ($armsSvcList as $svcId => $armsSvcName) {
        ?> "{{ $armsSvcName }}",
                        <?php
    }
}
?>
                    ],
                    title: {
                        text: "@lang('label.ARMS_SVC')"
                    }
                },
                yaxis: {},
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            }

            var chart = new ApexCharts(
                document.querySelector("#chart"),
                options
            );
            chart.render();
            //ENDOF LINE CHART
        });
    </script>
@stop
