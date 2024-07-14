@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.DISTRICT_SUMMARY')
                </div>
                <div class="actions">
                    @if (!empty($zonalStateArr))
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-md btn-success vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    @endif
                </div>
            </div>
            <div class="portlet-body">

                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'districtSummary/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):</label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center col-md-4">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>

                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    <button class="pull-right btn btn-primary mt-ladda-btn ladda-button btn-outline" id="modeController"
                        data-mode="1">
                        <i class="fa fa-line-chart"></i><span> @lang('label.SHOW_GRAPHICAL_ANALYSIS')</span>
                    </button>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'):
                                    {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.BATCH'):
                                    {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>

                            </h5>
                            <div class="sample webkit-scrollbar" style="max-height: 550px;">
                                <!--<div id="tableHolder">-->
                                <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                            <th class="text-center vcenter">@lang('label.DISTRICT')</th>
                                            <th class="text-center vcenter">@lang('label.NO_OF_RECT')</th>
                                            <th class="text-center vcenter">@lang('label.PERCENT_OF_RECT')</th>
                                            <th class="text-center vcenter">@lang('label.VIEW_LIST')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($zonalStateArr))
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($zonalStateArr as $districtId => $district)
                                                <tr>
                                                    <td class="text-center vcenter">{{ ++$sl }}</td>
                                                    <td class="text-center vcenter">{{ $district['district'] }}</td>
                                                    <td class="text-center vcenter">{{ $district['no_of_rect'] }}</td>
                                                    <td class="text-center vcenter">{{ $district['parcent'] }}</td>
                                                    <td class="text-center vcenter">
                                                        <button class="btn btn-icon-only btn-warning tooltips vcenter"
                                                            href="#modelViewRect" id="viewRect"
                                                            data-year-id="{{ !empty($request->training_year_id) ? $request->training_year_id : 0 }}"
                                                            data-dist-id="{{ !empty($district['dist_id']) ? $district['dist_id'] : 0 }}"
                                                            data-batch-id="{{ !empty($request->batch_id) ? $request->batch_id : 0 }}"
                                                            data-center-id="{{ !empty($centerId) ? $centerId : '' }}"
                                                            data-toggle="modal" title="@lang('label.VIEW_LIST')">
                                                            <i class="fa fa-list"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr>
                                                <td class="text-center vcenter" colspan="2">@lang('label.TOTAL')</td>
                                                <td class="text-center vcenter">{{ $totalRectArr['total'] }}</td>
                                                <td class="text-center vcenter">100%</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>
                    <div class="row" id="showGraph">
                        <div class="col-md-12">
                            <!-- END CHART PORTLET-->
                            <canvas id="bar-chart-horizontal" width="800" height="1000"></canvas>
                        </div>
                        <div class="col-md-12">
                            <!-- END CHART PORTLET-->
                            <canvas id="pie-chart" width="500" height="150"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal start -->
    <div class="modal fade" id="modelViewRect" tabindex="-1" role="basic" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div id="showRect">
            </div>
        </div>
    </div>
    <!-- Modal end-->
    <script src="{{ asset('public/js/chart.min.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        new Chart(document.getElementById("bar-chart-horizontal"), {
            type: 'horizontalBar',
            data: {
                labels: [
                    <?php
if (!empty($zonalStateArr)) {
    foreach ($zonalStateArr as $key => $district) {
        ?> "{{ $district['district'] . ' (' . $district['parcent'] . '%)' }}",
                    <?php
    }
}
?>
                ],
                datasets: [{
                    label: "@lang('label.NO_OF_RECT')",
                    backgroundColor: [
                        <?php
if (!empty($zonalStateArr)) {
    foreach ($zonalStateArr as $key => $district) {
        $colorCode = !empty(Helper::colorCodeList($key)) ? Helper::colorCodeList($key) : "#3e95cd";
        ?> "{{ $colorCode }}",
                        <?php
    }
}
?>
                    ],
                    data: [
                        <?php
if (!empty($zonalStateArr)) {
    foreach ($zonalStateArr as $key => $district) {
        ?>
                        {{ $district['no_of_rect'] }},
                        <?php
    }
}
?>
                    ]
                }]
            },
            options: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: '@lang('label.DISTRICT_SUMMARY')'
                }
            }
        });
        new Chart(document.getElementById("pie-chart"), {
            type: 'pie',
            data: {
                labels: [
                    <?php
if (!empty($divisionArr)) {
    foreach ($divisionArr as $divisionId => $divisionName) {
        ?> "{{ $divisionName }}",
                    <?php
    }
}
?>
                ],
                datasets: [{
                    label: "Population (millions)",
                    backgroundColor: ["#3e95cd", "#8e5ea2", "#3cba9f", "#e8c3b9", "#c45850", "#f67731",
                        "#800080"
                    ],
                    data: [
                        <?php
if (!empty($divisionArr)) {
    foreach ($divisionArr as $divisionId => $divisionName) {
        ?>
                        {{ !empty($totalDivRectArr[$divisionId]) ? $totalDivRectArr[$divisionId] : 0 }},
                        <?php
    }
}
?>
                    ]
                }]
            },
            options: {
                title: {
                    display: true,
                    text: '@lang('label.DIVISION_SUMMARY')'
                }
            }
        });
        $(function() {

            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                var trainingYearId = $("#trainingYearId").val();
                $('#reportBody').html('');
                $('.actions').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('districtSummary/getBatch') }}",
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
                            $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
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
                $('#reportBody').html('');
                $('.actions').html('');
            });

            //initially div is hidden
            $("#showGraph").hide();
            //button press to show graph
            $('#modeController').click(function() {
                var mode = $(this).attr('data-mode');
                if (mode == '1') {
                    $(this).attr('data-mode', '2');
                    $(this).find('span').text(' Show Tabular Data');
                    $(this).find("i.fa").toggleClass("fa-line-chart").toggleClass("fa-table");
                    $('#showGraph').show('slow');
                    $('.actions').hide('slow');
                    $('#fixTable').hide('slow');
                } else {
                    $(this).attr('data-mode', '1');
                    $(this).find('span').text(' Show Graphical Analysis');
                    $(this).find("i.fa").toggleClass("fa-table").toggleClass("fa-line-chart");
                    $('#showGraph').hide('slow');
                    $('.actions').show('slow');
                    $('#fixTable').show('slow');
                }
            });
        });
        $(document).on("click", "#viewRect", function(e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var distId = $(this).attr("data-dist-id");
            var trainingYearId = $(this).attr("data-year-id");
            $.ajax({
                url: "{{ URL::to('/districtSummary/getRect') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                    dist_id: distId,
                    training_year_id: trainingYearId,
                },
                success: function(res) {
                    $("#showRect").html(res.html);
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {}
            }); //ajax
        });
    </script>
@stop
