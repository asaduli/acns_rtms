@extends('layouts.default.master')












@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.STUDENT_LIST')
            </div>
        </div>
        <div class="portlet-body">

            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'studentList/filter','class' => 'form-horizontal'))
                !!}
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="trainingYearId">@lang('label.TRAINING_YEAR'):<span class="text-danger">
                                    *</span></label>
                            @if(Auth::user()->group_id == '8')
                            <!--check auth -->
                            <div class="col-md-8">
                                <div class="control-label"></div> <strong> {{$trainingYearInfo->name}}
                                </strong>
                                {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId'])
                                !!}
                            </div>
                            @else
                            <div class="col-md-4">
                                {!! Form::select('training_year_id', $trainingYearList,
                                Request::get('training_year_id'), ['class' =>
                                'form-control
                                js-source-states', 'id' => 'trainingYearId']) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                            @endif
                            <!--check auth -->
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>
                                'form-control
                                js-source-states', 'id' => 'batchId']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>

                        @if(in_array(Auth::user()->group_id, ['1','2','3']))
                        <div class="form-group">
                            <label class="control-label col-md-4" for="centerId">@lang('label.CENTER'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>
                                'form-control
                                js-source-states', 'id' => 'centerId']) !!}
                                <span class="text-danger">{{ $errors->first('center_id') }}</span>
                            </div>
                        </div>
                        @endif
                        <div class="form-group">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), ['class' =>
                                'form-control
                                js-source-states', 'id' => 'termId']) !!}
                                <span class="text-danger">{{ $errors->first('term_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('platoon_id', $platoonList, Request::get('platoon_id'), ['class' =>
                                'form-control
                                js-source-states', 'id' => 'platoonId']) !!}
                                <span class="text-danger">{{ $errors->first('platoon_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-offset-4 col-md-4">
                        <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
            <!-- End Filter -->

            @if($request->generate == 'true')
            <div id="reportBody">
                <div class="row">
                    <div class="col-md-offset-8 col-md-4" id="manageEvDiv">
                        <?php $oparator = (count($_GET))?'&' : '?'; ?>
                        <a class="btn btn-md btn-success vcenter" target="_blank"
                            href="{!! URL::full().$oparator.'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                                    class="fa fa-file-pdf-o"></i></span>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.ARMS_SVC')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
                                <th class=" vcenter" rowspan="2">@lang('label.NAME')</th>
                                <!-- show event name-->
                                @if(!empty($eventMksWtArr))
                                <!-- check eventMksWtArr -->
                                @foreach($eventMksWtArr as $eventId => $val)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center" colspan="2">{!! $eventList[$eventId] or null !!}</th>
                                @endforeach
                                <!-- end foreach eventMksWtArr -->
                                <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                @endif
                                <!-- end check eventMksWtArr -->
                                <th class="vcenter text-center" rowspan="2">@lang('label.POSITION')</th>
                            </tr>
                            <tr>
                                <!--show event wise distributed mark and weight-->
                                @if(!empty($eventMksWtArr))
                                <!-- check eventMksWtArr -->
                                @foreach($eventMksWtArr as $eventId => $mks_wt)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center">@lang('label.MKS') <span>({!! $mks_wt['mark'] or
                                        0!!})</span>
                                </th>
                                <th class="vcenter text-center">@lang('label.WT') <span>({!! $mks_wt['weight'] or
                                        0!!})</span>
                                </th>
                                @endforeach
                                <!-- end foreach eventMksWtArr -->
                                <!-- event wise total mark and weight header-->
                                <th class="vcenter text-center">@lang('label.MKS') <span>({!!
                                        isset($headerMksWtTotalArr['total_mark']) ?
                                        Helper::numberFormat($headerMksWtTotalArr['total_mark']): 0 !!})</span></th>
                                <th class="vcenter text-center">@lang('label.WT') <span>({!!
                                        isset($headerMksWtTotalArr['total_weight']) ?
                                        Helper::numberFormat($headerMksWtTotalArr['total_weight']): 0 !!})</span></th>
                                @endif
                                <!-- end check eventMksWtArr -->
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($targetArr))
                            <?php $sl = 0; ?>
                            @foreach($targetArr as $target)
                            <tr>
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                <td class="vcenter text-center">{!! $target['arms_service'] !!}</td>
                                <td class="vcenter text-center">
                                    @if(!empty($target['photo']))
                                    <img width="50" height="60"
                                        src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                        alt="{!! $target['name']!!}" />
                                    @else
                                    <img width="50" height="60" src="{!! URL::to('/') !!}/public/img/unknown.png"
                                        alt="{!! $target['name'] !!}" />
                                    @endif
                                </td>
                                <td class="vcenter">{!! $target['name'] !!}</td>

                                <!-- show mark and weight -->
                                @if(is_array($target['mark']))
                                @foreach ($target['mark'] as $eventId => $val)
                                <td class="vcenter text-center">{!! !empty($val) ? Helper::numberFormat($val) : null !!}
                                </td>
                                <td class="vcenter text-center">{!! $target['weight'][$eventId] !!}</td>
                                @endforeach
                                @endif
                                <td class="vcenter text-center">{!! isset($target['total_mark']) ?
                                    Helper::numberFormat($target['total_mark']) : null!!}</td>
                                <td class="vcenter text-center">{!! $target['total_weight'] !!}</td>
                                <!-- show mark and weight -->
                                <td class="vcenter text-center">{!!
                                    $positionArr[Helper::numberFormat($target['total_weight'])] or null !!}</td>
                            </tr>
                            @endforeach
                            <!-- end foreach recruitArr -->
                            @else
                            <tr>
                                <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                            </tr>
                            @endif
                            <!-- end check recruitArr -->
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        $(document).on("change", "#trainingYearId", function () {
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#reportBody').html('');
            var trainingYearId = $("#trainingYearId").val();
            if (trainingYearId == '0') {
                $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
                return false;
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('studentList/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                },
                beforeSend: function () {
                    App.blockUI({ boxed: true });
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#batchId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
                        $('#reportBody').html('');
                        toastr.error('@lang("label.THERE_IS_NO_ACTIVE_BATCH")', 'Error', options);
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });
        @if(in_array(Auth::user()->group_id, ['1', '2', '3']))
        $(document).on("change", "#batchId", function () {
            $('#reportBody').html('');
            var batchId = $("#batchId").val();
            if (batchId == '0') {
                $('#reportBody').html('');
                return false;
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('studentList/getCenter')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                },
                beforeSend: function () {
                    App.blockUI({ boxed: true });
                },
                success: function (res) {
                
                    if (res.center != '') {
                        $('#centerId').html(res.center);
                        $('.js-source-states').select2();
                    } else {
                        $('#reportBody').html('');
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });
        @endif
        $(document).on("change", "#batchId,#centerId", function () {
            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            $('#showRecruit').html('');
            $('.js-source-states').select2();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('studentList/getTerm')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#termId').html(res.html);
                    $('.js-source-states').select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on("change", "#termId", function () {
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            var centerId = $("#centerId").val();
            $('#showRecruit').html('');
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && termId != '0') {
                $.ajax({
                    url: "{{ URL::to('studentList/getPlatoon')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        center_id: centerId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#platoonId').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }//if
        });
    });
</script>




















@stop