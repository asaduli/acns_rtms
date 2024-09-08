@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.EVENT_WISE_RESULT_REPORT')
                </div>
                @if (!empty($targetArr))
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'eventWiseResult/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger">
                                    *</span></label>

                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control
                                                            js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>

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
                        <div id="subjectShow">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'):<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::select('subject_id', $subjectList, Request::get('subject_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'subjectId',
                                        'data-width' => '100%',
                                    ]) !!}

                                    <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="row">


                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'): <span
                                    class="text-danger">
                                    *</span></label>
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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY') : </label>
                            <div class="col-md-8">
                                {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batteryId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="text-center col-md-4">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>

                </div>
                <div class="row">

                    @if (request()->generate == 'true')
                        <div class="text-right col-md-4 col-md-offset-8">
                            <label class="control-label" for="sortBy">@lang('label.SORT_BY') :</label>&nbsp;
                            <label class="control-label" for="sortBy">
                                {!! Form::select('sort', $sortByList, Request::get('sort'), ['class' => 'form-control', 'id' => 'sortBy']) !!}
                            </label>
                            <button class="btn green-jungle" id="sortByHref" type="submit">
                                <i class="fa fa-arrow-right"></i> @lang('label.GO')
                            </button>
                        </div>
                    @endif
                </div>
                <div class="row">
                    <div class="form-group">
                        <div class="col-md-offset-4 col-md-4">
                            @include('layouts.flash')
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->

                @if (request()->generate == 'true')
                    <div id="reportBody">

                        @if (!empty($remarksCount))
                            <h5 class="bold bg-green-haze font-purple" style="padding: 10px;">

                                <span>@lang('label.TOTAL_RECRUIT') : {{ sizeof($targetArr) }}</span> |
                                @foreach ($remarksCount as $remarksId => $countValue)
                                    <span>{{ $remarksList[$remarksId] }} : {{ $countValue }}</span>
                                    @if (!$loop->last)
                                        |
                                    @endif
                                @endforeach
                            </h5>
                        @endif
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                            <span>@lang('label.BATTERY'):
                                {{ !empty($request->battery_id) ? $batteryList[$request->battery_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.MODULE'): {!! $moduleInfo->name ?? '' !!} </span> |
                            <span>@lang('label.SUBJECT'): {!! $subjectInfo->name ?? '' !!}</span> |
                            <span>@lang('label.EVENT'): {{ $eventList[$request->event_id] }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 500px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.ARMY_NO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.NAME')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.BATTERY')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.TRADE')</th>
                                        <!-- show event name-->
                                        @if (!empty($eventMksWtArr))
                                            <!-- check eventMksWtArr -->
                                            @foreach ($eventMksWtArr as $eventId => $val)
                                                <!-- foreach eventMksWtArr -->
                                                <th class="vcenter text-center" colspan="2">{!! $eventList[$eventId] ?? null !!}
                                                </th>
                                            @endforeach
                                            <!-- end foreach eventMksWtArr -->
                                            <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                        @endif
                                        <!-- end check eventMksWtArr -->
                                        <th class="vcenter text-center" rowspan="2">@lang('label.POSITION')</th>
                                    </tr>
                                    <tr>
                                        <!--show event wise distributed mark and weight-->
                                        @if (!empty($eventMksWtArr))
                                            <!-- check eventMksWtArr -->
                                            @foreach ($eventMksWtArr as $eventId => $mks_wt)
                                                <!-- foreach eventMksWtArr -->
                                                <th class="vcenter text-center">@lang('label.MKS')
                                                    <span>({!! isset($mks_wt['mark']) ? Helper::numberformat($mks_wt['mark']) : 0 !!})</span>
                                                </th>
                                                <th class="vcenter text-center">@lang('label.WT')
                                                    <span>({!! isset($mks_wt['weight']) ? Helper::numberFormat($mks_wt['weight']) : 0 !!})</span>
                                                </th>
                                            @endforeach
                                            <!-- end foreach eventMksWtArr -->
                                            <!-- event wise total mark and weight header-->
                                            <th class="vcenter text-center">@lang('label.MKS')
                                                <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span></th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span></th>
                                        @endif
                                        <!-- end check eventMksWtArr -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($targetArr))
                                        <?php $sl = 0; ?>
                                        @foreach ($targetArr as $target)
                                            <tr>
                                                <td class="vcenter">{!! ++$sl !!}</td>
                                                <td class="vcenter text-center">
                                                    @if (!empty($target['photo']))
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                                            alt="{!! $target['name'] !!}" />
                                                    @else
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                            alt="{!! $target['name'] !!}" />
                                                    @endif
                                                </td>
                                                <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">{!! $batteryList[$target['battery_id']] !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <!-- show mark and weight -->
                                                @if (is_array($target['mark']))
                                                    @foreach ($target['mark'] as $eventId => $val)
                                                        <td class="vcenter text-center">{!! isset($val) ? Helper::numberFormat($val) : '--' !!}
                                                        </td>
                                                        <td class="vcenter text-center">{!! isset($target['weight'][$eventId]) ? Helper::numberFormat($target['weight'][$eventId]) : '--' !!}</td>
                                                    @endforeach
                                                @endif
                                                <td class="vcenter text-center">{!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                                                <td class="vcenter text-center">{!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                <!-- show mark and weight -->
                                                <td class="vcenter text-center">
                                                    {!! isset($target['position']) ? $target['position'] : '--' !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach targetArr -->
                                    @else
                                        <tr>
                                            <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                        </tr>
                                    @endif
                                    <!-- end check targetArr -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $("#fixTable").tableHeadFixer();
            // start scrollbar //
            $('.sample').floatingScrollbar();
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#subjectId').html('<option value="0">@lang('label.SELECT_SUBJECT_OPT')</option>');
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
                    url: "{{ URL::to('eventWiseResult/getBatch') }}",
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
                    url: "{{ URL::to('eventWiseResult/getEvent') }}",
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
                        if (res.html != '') {
                            $('#eventId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.TERM_TO_EVENT_NOT_ASSIGNED')', 'Error', options);
                        }
                        if (res.subject != '') {
                            $('#subjectId').html(res.subject);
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


            $(document).on("change", "#subjectId", function() {
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#reportBody').html('');

                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                var subjectId = $("#subjectId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('eventWiseResult/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                        subject_id: subjectId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#eventId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.TERM_TO_EVENT_NOT_ASSIGNED')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#eventId", function() {
                $('#reportBody').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('eventWiseResult/getBattery') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {

                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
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
            $(document).on("change", "#batteryId", function() {
                $('#reportBody').html('');

            });
        });
    </script>
@stop
