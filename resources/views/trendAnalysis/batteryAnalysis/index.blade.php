@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BATTERY')
                </div>
            </div>
            <div class="portlet-body">

                <!-- Begin Filter-->
                {!! Form::open([
                    'group' => 'form',
                    'url' => 'batteryAnalysis/filter',
                    'class' => 'form-horizontal',
                ]) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="trainingYearId">@lang('label.TRAINING_YEAR'):<span class="text-danger">
                                    *</span></label>
                            @if (Auth::user()->group_id == '8')
                                <!--check auth -->
                                <div class="col-md-8">
                                    <div class="control-label"></div> <strong>
                                        {{ $trainingYearInfo->name }}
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
                                    <span
                                        class="text-danger">{{ $errors->first('training_year_id') }}</span>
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
                        <div class="form-group">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control
                                                                                            js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('term_id') }}</span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">

                    <div class="col-md-4">
                        <div id="subjectShow">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'):
                                    <span class="text-danger">*</span></label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select(
                                            'subject_id[]',
                                            $subjectList,
                                            !empty($subjectIdArr) ? $subjectIdArr : null,
                                            [
                                                'class' => 'mt-multiselect
                                                                                                                    btn btn-default',
                                                'id' => 'subjectId',
                                                'multiple',
                                                'data-width' => '100%',
                                            ],
                                        ) !!}
                                    </span><br />
                                    <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div id="eventShow">
                            <div class="form-group">
                                <label class="control-label col-md-4"
                                    for="eventId">@lang('label.EVENT'):</label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select('event_id[]', $eventList, !empty($eventIdArr) ? $eventIdArr : null, [
                                            'class' => 'mt-multiselect btn btn-default',
                                            'id' => 'eventId',
                                            'multiple',
                                            'data-width' => '100%',
                                        ]) !!}
                                    </span><br />
                                    <span class="text-danger">{{ $errors->first('event_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div id="batteryShow">
                            <div class="form-group">
                                <label class="control-label col-md-4"
                                    for="batteryId">@lang('label.BATTERY'):</label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select(
                                            'battery_id[]',
                                            $batteryList,
                                            !empty($batteryIdArr) ? $batteryIdArr : null,
                                            [
                                                'class' => 'mt-multiselect btn btn-default',
                                                'id' => 'batteryId',
                                                'multiple',
                                                'data-width' => '100%',
                                            ],
                                        ) !!}
                                    </span><br />
                                    <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batteryId">@lang('label.battery'):</label>
                        <div class="col-md-8">
                            {!! Form::select('battery_id', $batteryList, !empty(Request::get('battery_id')), ['class'
                            =>'form-control js-source-states', 'id' => 'batteryId']) !!}
                            <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                        </div>
                    </div>
                </div> --}}


                </div>

                <div class="row">

                    <div class="text-center col-md-offset-4 col-md-4">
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
                                <div id="batteryBarchart"
                                    style="width: 100%; height: 500px; margin: 0 auto;"></div>
                            </div>
                            <div class="col-md-12 margin-top-20">
                                <div id="chart" style="width: 100%; height: 500px; margin: 0 auto;">
                                </div>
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

            //multiple subject select
            var allSelected = false;
            $('#subjectId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            //multiple event select
            var allSelected = false;
            $('#eventId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            //multiple battery select
            var allSelected = false;
            $('#batteryId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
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
                    url: "{{ URL::to('batteryAnalysis/getBatch') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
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
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error',
                                options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                        options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#batchId", function() {

                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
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
                    url: "{{ URL::to('batteryAnalysis/getTermSubject') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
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
                        if (res.showTerm != '') {
                            $('#termId').html(res.showTerm);
                            $('.js-source-states').select2();
                        }
                        if (res.subject != '') {
                            $('#subjectShow').html(res.subject);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                        options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            //get event under subject
            $(document).on("change", "#subjectId", function() {
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var subjectId = $("#subjectId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('batteryAnalysis/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        batch_id: batchId,
                        subject_id: subjectId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        if (res.event != '') {
                            $('#eventShow').html(res.event);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                        options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#termId", function() {
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('batteryAnalysis/getBattery') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,

                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        if (res.event != '') {
                            $('#batteryShow').html(res.battery);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                        options);
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#eventId", function() {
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $maxVal = !empty($finalBatteryArr[$batteryId]['max']) ? Helper::numberformat($finalBatteryArr[$batteryId]['max']) : Helper::numberformat(0);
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $avgVal = !empty($finalBatteryArr[$batteryId]['average']) ? Helper::numberformat($finalBatteryArr[$batteryId]['average']) : Helper::numberformat(0);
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $minVal = !empty($finalBatteryArr[$batteryId]['min']) ? Helper::numberformat($finalBatteryArr[$batteryId]['min']) : Helper::numberformat(0);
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            ?> "{{ $batteryName }}",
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
                document.querySelector("#batteryBarchart"),
                options
            );
            chart.render();
            //BAR CHART END

            //LINE CHART START
            var options = {
                chart: {
                    height: 450,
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $maxVal = !empty($finalBatteryArr[$batteryId]['max']) ? Helper::numberformat($finalBatteryArr[$batteryId]['max']) : Helper::numberformat(0);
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $avgVal = !empty($finalBatteryArr[$batteryId]['average']) ? Helper::numberformat($finalBatteryArr[$batteryId]['average']) : Helper::numberformat(0);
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
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            $minVal = !empty($finalBatteryArr[$batteryId]['min']) ? Helper::numberformat($finalBatteryArr[$batteryId]['min']) : Helper::numberformat(0);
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
                        colors: ['#f3f3f3',
                        'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                markers: {

                    size: 6
                },
                xaxis: {
                    labels: {
                        rotate: -45
                    },
                    categories: [
                        <?php
    if (!empty($batteryArr)) {
        foreach ($batteryArr as $batteryId => $batteryName) {
            ?> "{{ $batteryName }}",
                        <?php
        }
    }
    ?>
                    ],
                    title: {
                        text: "@lang('label.BATTERY')"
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
