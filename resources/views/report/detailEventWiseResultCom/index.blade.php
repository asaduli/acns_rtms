@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.PLATOON_WISE_RESULT') (@lang('label.COMBINATION'))
                </div>
                @if (!empty($targetArr))
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank"
                            href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i>
                            </span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i
                                    class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open([
                    'group' => 'form',
                    'url' => 'detailEventWiseResultCom/filter',
                    'class' => 'form-horizontal',
                ]) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="trainingYearId">@lang('label.TRAINING_YEAR'):<span class="text-danger">
                                    *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span
                                    class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="subjectId">@lang('label.SUBJECT'):<span class="text-danger"> *</span>
                            </label>
                            <div class="col-md-8">
                                {!! Form::select('subject_id', $subjectList, Request::get('subject_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'subjectId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'):
                                <span class="text-danger">
                                    *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('event_id', $eventList, Request::get('event_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'eventId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('event_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div id="showParticular">
                            <div class="form-group">
                                <label class="control-label col-md-4"
                                    for="particularId">@lang('label.PARTICULAR'):
                                    <span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select(
                                            'particular_id[]',
                                            $particularList,
                                            !empty($particularIdArr) ? $particularIdArr : null,
                                            [
                                                'class' => 'mt-multiselect btn btn-default',
                                                'id' => 'particularId',
                                                'multiple',
                                                'data-width' => '100%',
                                            ],
                                        ) !!}
                                    </span>
                                    <span
                                        class="text-danger">{{ $errors->first('particular_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') :
                            </label>
                            <div class="col-md-8">
                                {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'companyId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('company_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="text-center col-md-6-offset-3">
                        <button type="submit" class="btn btn-md green filter-submit ">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>

                <div class="row">
                    @if (request()->generate == 'true')
                        <div class="text-right col-md-4 col-md-offset-8">
                            <label class="control-label" for="sortBy">@lang('label.SORT_BY')
                                :</label>&nbsp;
                            <label class="control-label" for="sortBy">
                                {!! Form::select('sort', $sortByList, Request::get('sort'), [
                                    'class' => 'form-control',
                                    'id' => 'sortBy',
                                ]) !!}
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
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'):
                                {{ $trainingYearList[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                            <span>@lang('label.SUBJECT'): {{ $subjectInfo->name ?? '' }}</span> |
                            <span>@lang('label.EVENT'): {{ $eventList[request()->event_id] }}</span> |
                            <span>@lang('label.COMPANY'):
                                {{ !empty($request->company_id) ? $companyList[request()->company_id] : __('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color"
                                id="fixTable">
                                <thead>
                                    <?php
                                    $colspan = 4;
                                    if (!empty($particularData)) {
                                        $colspan = count($particularData) * 2 + 2;
                                    } else {
                                        $colspan = 2;
                                    }
                                    ?>
                                    <tr>
                                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">
                                            @lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="3">
                                            @lang('label.CHEST_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">
                                            @lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                                        <th class="text-center vcenter" rowspan="3">
                                            @lang('label.COMPANY')</th>
                                        <th class="text-center vcenter" rowspan="3">
                                            @lang('label.TRADE')</th>
                                        <!-- show event name-->
                                        <th class="vcenter text-center"
                                            colspan="{!! $colspan !!}">{!! $eventInfo->name ?? null !!}
                                        </th>
                                        <!-- end event name -->
                                        <th class="vcenter text-center" rowspan="3">
                                            @lang('label.POSITION')</th>
                                    </tr>
                                    <tr>
                                        <!-- show particular name-->
                                        @if (!empty($particularData))
                                            <!-- check particularData -->
                                            @foreach ($particularData as $particularId => $val)
                                                <!-- foreach particularData -->
                                                <th class="vcenter text-center" colspan="2">
                                                    {!! $particularList[$particularId] ?? null !!}</th>
                                            @endforeach
                                            <th class="vcenter text-center" colspan="2">
                                                @lang('label.TOTAL')</th>
                                        @elseif(!empty($eventData))
                                            <th class="vcenter text-center" rowspan="2">
                                                @lang('label.MKS')
                                                <span>
                                                    ({!! $eventData[$eventInfo->id]['mark'] ?? 0 !!})
                                                </span>
                                            </th>
                                            <th class="vcenter text-center" rowspan="2">
                                                @lang('label.WT')
                                                <span>
                                                    ({!! $eventData[$eventInfo->id]['weight'] ?? 0 !!})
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
                                                        ({!! $mks_wt['mark'] ?? 0 !!})
                                                    </span>
                                                </th>
                                                <th class="vcenter text-center">@lang('label.WT')
                                                    <span>
                                                        ({!! $mks_wt['weight'] ?? 0 !!})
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
                                            <!-- end check particularData -->
                                        @endif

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
                                                <td class="vcenter text-center">
                                                    {!! $target['chest_no'] !!}</td>
                                                <td class="vcenter text-center">
                                                    {!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">
                                                    {!! $companyList[$target['company_id']] !!}</td>
                                                <td class="vcenter text-center">
                                                    {!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>

                                                <!-- show mark and weight -->
                                                @if (!empty($target['mark']))
                                                    @if (is_array($target['mark']))
                                                        @foreach ($target['mark'] as $particularId => $val)
                                                            <td class="vcenter text-center">
                                                                {!! $val !!}</td>
                                                            <td class="vcenter text-center">
                                                                {!! $target['weight'][$particularId] !!}</td>
                                                        @endforeach
                                                    @else
                                                        <td class="vcenter text-center">
                                                            {!! $target['mark'] !!}</td>
                                                        <td class="vcenter text-center">
                                                            {!! $target['weight'] !!}</td>
                                                    @endif
                                                @endif
                                                <td class="vcenter text-center">
                                                    {!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                                                <td class="vcenter text-center">
                                                    {!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                <!-- show mark and weight -->

                                                <td class="vcenter text-center">
                                                    {!! isset($target['position']) ? $target['position'] : 0 !!}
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

            //particular multipulle select
            var allSelected = false;
            $('#particularId').multiselect({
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


            $("#fixTable").tableHeadFixer({
                "left": 5
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();

            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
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
                    url: "{{ URL::to('detailEventWiseResultCom/getBatch') }}",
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
                        $('#showParticular').html(res.particularHtml);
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
                    url: "{{ URL::to('detailEventWiseResultCom/getEvent') }}",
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
                        $('#showParticular').html(res.particularHtml);
                        if (res.subject != '') {
                            $('#subjectId').html(res.subject);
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

            $(document).on("change", "#subjectId", function() {
                $('#particularId').val([]);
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
                    url: "{{ URL::to('detailEventWiseResultCom/getEvent') }}",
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
                        $('#showParticular').html(res.particularHtml);
                        if (res.html != '') {
                            $('#eventId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang('label.TERM_TO_EVENT_NOT_ASSIGNED')', 'Error',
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


            $(document).on("change", "#eventId", function() {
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
                    url: "{{ URL::to('detailEventWiseResultCom/getCompanyParticular') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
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
                            toastr.error('@lang('label.TERM_TO_EVENT_NOT_ASSIGNED')', 'Error',
                                options);
                        }
                        if (res.companyId != '') {
                            $('#companyId').html(res.companyId);

                        } else {
                            toastr.error('@lang('label.TERM_TO_EVENT_NOT_ASSIGNED')', 'Error',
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

            $(document).on("change", "#companyId", function() {
                $('#reportBody').html('');

            });
        });
    </script>
@stop
