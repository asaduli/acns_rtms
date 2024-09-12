@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.DETAIL_EVENT_RESULT')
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
                {!! Form::open(['group' => 'form', 'url' => 'detailEventResult/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger"> *</span></label>
                            {{-- @if (Auth::user()->group_id == '8')
                        <!--check auth -->
                        <div class="col-md-8">
                            <div class="control-label"></div> <strong> {{$trainingYearInfo->name}}
                            </strong>
                            {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId']) !!}
                        </div>
                        @else --}}
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control
                                                            js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                            {{-- @endif --}}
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
                                    'class' => 'form-control js-source-states',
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
                                <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('subject_id', $subjectList, Request::get('subject_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'subjectId',
                                        'data-width' => '100%',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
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
                    <div class="col-md-4">
                        <div class="form-group" id="showParticular">
                            @if (empty($eventData))
                                <label class="control-label col-md-4" for="particularId">@lang('label.PARTICULAR'):</label>
                                <div class="col-md-8">
                                    {!! Form::select('particular_id', $particularList, Request::get('particular_id'), [
                                        'class' => 'form-control
                                                                js-source-states',
                                        'id' => 'particularId',
                                    ]) !!}
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
                <div class="row">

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

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="squad">@lang('label.SQUAD'):</label>
                            <div class="col-md-8">
                                {!! Form::select('squad_id', $squadList, Request::get('squad_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'squad',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div class="text-center col-md-4">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>

                </div>
                <div class="row">

                    @if ($request->generate == 'true')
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
                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    @if ($request->generate == 'true')
                        @if(!empty($remarksCount))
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
                            <span>@lang('label.TERM'): {{ $termList[$request->term_id] }}</span> |
                            <span>@lang('label.BATTERY'):
                                {{ !empty($request->battery_id) ? $batteryList[$request->battery_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.SQUAD'):
                                {{ !empty($request->squad_id) ? $squadList[$request->squad_id] :  __('label.ALL') }}</span>
                            |
                            <span>@lang('label.MODULE'): {!! $moduleInfo->name ?? '' !!} </span> |
                            <span>@lang('label.SUBJECT'): {!! $subjectInfo->name ?? '' !!}</span> |
                            <span>@lang('label.EVENT'): {{ $eventList[$request->event_id] }}</span> |
                            <span>@lang('label.PARTICULAR'):
                                {{ !empty($request->particular_id) ? $particularList[$request->particular_id] : __('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <?php
                                    $colspan = 4;
                                    if (!empty($particularData)) {
                                        $colspan = count($particularData) * 2 + 2;
                                    } else {
                                        $colspan = 2;
                                    }
                                    ?>
                                    <tr class="header-color">
                                        <th class=" vcenter" rowspan="3">@lang('label.SL_NO')</th>
                                        <th class="vcenter text-center" rowspan="3">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.ARMY_NO')</th>
                                        <th class="vcenter text-center" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                        <th class="vcenter" rowspan="3">@lang('label.NAME')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.BATTERY')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.SQUAD')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                                        <th class="vcenter text-center" colspan="{!! $colspan !!}">
                                            {!! $eventInfo->name ?? null !!}</th>
                                        <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                                    </tr>
                                    <tr>
                                        <!-- show particular name-->
                                        @if (!empty($particularData))
                                            <!-- check particularData -->
                                            @foreach ($particularData as $particularId => $val)
                                                <!-- foreach particularData -->
                                                <th class="vcenter text-center" colspan="2">{!! $particularList[$particularId] ?? null !!}
                                                </th>
                                            @endforeach
                                            <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                        @elseif(!empty($eventData))
                                            <th class="vcenter text-center" rowspan="2">@lang('label.MKS')
                                                <span>
                                                    ({!! isset($eventData[$eventInfo->id]['mark']) ? Helper::numberFormat($eventData[$eventInfo->id]['mark']) : 0 !!})
                                                </span>
                                            </th>
                                            <th class="vcenter text-center" rowspan="2">@lang('label.WT')
                                                <span>
                                                    ({!! isset($eventData[$eventInfo->id]['weight']) ? Helper::numberFormat($eventData[$eventInfo->id]['weight']) : 0 !!})
                                                </span>
                                            </th>
                                        @endif
                                        <!-- end check particularData -->

                                    </tr>
                                    <tr>
                                        <!--show particular wise distributed mark and weight-->
                                        @if (!empty($particularData))
                                            <!-- check particularData -->
                                            @foreach ($particularData as $particularId => $mks_wt)
                                                <!-- foreach particularData -->
                                                <th class="vcenter text-center">@lang('label.MKS')
                                                    <span>
                                                        ({!! isset($mks_wt['mark']) ? Helper::numberFormat($mks_wt['mark']) : 0 !!})
                                                    </span>
                                                </th>
                                                <th class="vcenter text-center">@lang('label.WT')
                                                    <span>
                                                        ({!! isset($mks_wt['weight']) ? Helper::numberFormat($mks_wt['weight']) : 0 !!})
                                                    </span>
                                                </th>
                                            @endforeach
                                            <!-- end foreach particularData -->
                                            <!-- event wise total mark and weight header-->
                                            <th class="vcenter text-center">@lang('label.MKS')
                                                <span>
                                                    ({!! isset($headerPartMksWtTotalArr['total_mark'])
                                                        ? Helper::numberFormat($headerPartMksWtTotalArr['total_mark'])
                                                        : 0 !!})
                                                </span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>
                                                    ({!! isset($headerPartMksWtTotalArr['total_weight'])
                                                        ? Helper::numberFormat($headerPartMksWtTotalArr['total_weight'])
                                                        : 0 !!})</span>
                                            </th>
                                        @endif <!-- end check particularData -->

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
                                                {{-- <td class="vcenter text-center">{!! Helper::getBanNum($target['army_no'])!!}</td> --}}
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                {{-- <td class="vcenter text-center">{!! Helper::getBanNum($target['recruit_no'])!!}</td> --}}
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center" rowspan="">{!! $batteryList[$target['battery_id']] !!}
                                                </td>
                                                <td class="vcenter text-center" rowspan="">{!! $squadList[$target['squad_id']] !!}
                                                </td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <!-- show mark and weight -->
                                                @if (!empty($target['mark']))
                                                    @if (is_array($target['mark']))
                                                        @foreach ($target['mark'] as $particularId => $val)
                                                            <td class="vcenter text-center">{!! $val !!}</td>
                                                            <td class="vcenter text-center">{!! $target['weight'][$particularId] !!}</td>
                                                        @endforeach
                                                    @else
                                                        <td class="vcenter text-center">{!! $target['mark'] !!}</td>
                                                        <td class="vcenter text-center">{!! $target['weight'] !!}</td>
                                                    @endif
                                                @endif
                                                @if (empty($eventData))
                                                    <td class="vcenter text-center">{!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                                                    <td class="vcenter text-center">{!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                    <!-- show mark and weight -->
                                                @endif
                                                <td class="vcenter text-center">
                                                    {!! !empty($target['position']) ? $target['position'] : '0' !!}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach recruitArr -->
                                    @else
                                        <tr>
                                            <td colspan="{!! $colspan + 11 !!}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                        </tr>
                                    @endif
                                    <!-- end check recruitArr -->
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();


            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#subjectId').html('<option value="0">@lang('label.SELECT_SUBJECT_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('detailEventResult/getBatch') }}",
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

            $(document).on("change", "#batchId,#centerId", function() {

                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#subjectId').html('<option value="0">@lang('label.SELECT_SUBJECT_OPT')</option>');
                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                //alert(centerId);return false;
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('detailEventResult/getTerm') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.subject != '') {
                            $('#termId').html(res.term);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.SUBJECT_WT_NOT_SET')', 'Error', options);
                        }
                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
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

            $(document).on("change", "#termId,#subjectId", function() {

                $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');

                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                var termId = $("#termId").val();
                var subjectId = $("#subjectId").val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('detailEventResult/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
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
                            $('#eventId').html('<option value="0">@lang('label.SELECT_EVENT_OPT')</option>');
                            $('#particularId').html(
                                '<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                            $('#squad').html(
                                '<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                            toastr.error('@lang('label.EVENT_TO_SUBJECT_NOT_ASSIGNED')', 'Error', options);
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
                // $('#particularId').html('<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                // $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var eventId = $("#eventId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('detailEventResult/getBatteryParticular') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        event_id: eventId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.particular != '') {
                            $('#showParticular').html(res.particular);
                            $('.js-source-states').select2();
                        } else {
                            $('#particularId').html(
                                '<option value="0">@lang('label.SELECT_PARTICULAR_OPT')</option>');
                            // toastr.error('@lang('label.PARTICULAR_MARK_&_WT_NOT_ASSIGNED_THIS_EVENT')', 'Error', options);
                        }

                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
                            $('.js-source-states').select2();
                        } else {
                            $('#batteryId').html(
                                '<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                            // toastr.error('@lang('label.SQUAD_NOT_ASSIGNED')', 'Error', options);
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
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var batteryId = $(this).val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };


                $.ajax({
                    url: "{{ URL::to('detailEventResult/getSquad') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        battery_id: batteryId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        if (res.squad != '') {
                            $('#squad').html(res.squad);
                            $('.js-source-states').select2();
                        } else {
                            $('#squad').html(
                                '<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                            toastr.error('@lang('label.SQUAD_NOT_ASSIGNED')', 'Error', options);
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax



            });

            $(document).on("change", "#particularId", function() {
                $('#reportBody').html('');

            });
            $(document).on("change", "#squad", function() {
                $('#reportBody').html('');


            });
        });
    </script>
@stop
