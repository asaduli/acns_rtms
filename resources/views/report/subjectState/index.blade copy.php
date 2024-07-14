@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.SUBJECT_STATE')
            </div>
            @if(!empty($targetArr))
            <div class="actions">
                <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
                <a class="btn btn-md green-seagreen vcenter" target="_blank"
                   href="{!! URL::full().$oparator.'view=print' !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                </a>
                <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                            class="fa fa-file-pdf-o"></i></span>
                </a>
                <a class="btn btn-primary vcenter" href="{!! URL::full().$oparator.'view=excel' !!}">
                    <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                </a>
            </div>
            @endif
        </div>
        <div class="portlet-body">
            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'subjectState/filter','class' => 'form-horizontal'))
            !!}
            <div class="row">
                <div class="col-md-4">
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
                        <div class="col-md-8">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' =>'form-control js-source-states', 'id' => 'trainingYearId']) !!}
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
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'form-control js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>
                <?php
                $endRow = 0;
                $generateBy = 6;
                ?>
                @if(in_array(Auth::user()->group_id, ['1','2']))
                <?php
                $endRow = 1;
                $generateBy = 3;
                ?>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="centerId">@lang('label.CENTER'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>'form-control js-source-states', 'id' => 'centerId']) !!}
                            <span class="text-danger">{{ $errors->first('center_id') }}</span>
                        </div>
                    </div>
                </div>
                @endif
                @if($endRow=='1')
            </div>
            <div class="row">
                @endif
                <div class="col-md-4">
                    <div id="subjectShow">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'): <span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('subject_id[]', $subjectList,!empty($subjectIdArr)?$subjectIdArr:null, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'subjectId', 'multiple' , 'data-width' => '100%']) !!}
                                </span><br/>
                                <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @if($endRow=='0')
            </div>
            <div class="row">
                @endif
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="statusId">@lang('label.STATUS'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('status_id', $statusList, Request::get('status_id'), ['class' =>'form-control js-source-states', 'id' => 'statusId']) !!}
                            <span class="text-danger">{{ $errors->first('status_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="text-center col-md-{{$generateBy}}">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.GENERATE')
                    </button>
                </div>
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

            @if($request->generate == 'true')
            <div id="reportBody">
                <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                    <span>@lang('label.TRAINING_YEAR'): {{$trainingYearList[$request->training_year_id]}}</span> |
                    <span>@lang('label.BATCH'): {{$batchList[$request->batch_id]}}</span>
                    @if(in_array(Auth::user()->group_id, [1, 2]))
                    |
                    <span>@lang('label.CENTER'): {{$centerList[$request->center_id]}}</span>
                    @endif
                    | <span>@lang('label.STATUS'): {{$statusList[$request->status_id]}}</span>
                </h5>
                <div>
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                                <th class=" vcenter" rowspan="2">@lang('label.NAME')</th>
                                <th class="text-center vcenter" rowspan="2">@lang('label.ARMS_SVC')</th>
                                <th class="text-center vcenter" colspan="{{count($subjectNameList)}}">@lang('label.WT') (@lang('label.PARCENTAGE'))</th>
                            </tr>
                            @if(!empty($percentArr))
                            <tr>
                                @foreach($percentArr as $subjectId =>$eventId)
                                <th>
                                    {{$subjectNameList[$subjectId]}}
                                    @if(empty($eventId))
                                    @isset($subPercentArr[$subjectId])
                                    ({{$subPercentArr[$subjectId]}}@lang('label.PARCENTAGE'))
                                    @endisset
                                    @else
                                    <br />@lang('label.EVENT'): {{$eventList[$eventId]}} ({{$eventPercentArr[$eventId]}}@lang('label.PARCENTAGE'))
                                    @endif
                                </th>
                                @endforeach
                            </tr>
                            @endif
                        </thead>
                        <tbody>
                            @if(!empty($targetArr))
                            <?php $sl = 0;
                             $error = true;
                            ?>
                            @foreach($targetArr as $recruitId => $target)
                            <?php
                            $totalSubject = 0;
                            if (!empty($target['subject_id'])) {
                                $totalSubject = count($target['subject_id']);
                            }

                            ?>
                            @if(count($subjectIdArr) == $totalSubject)
                            <?php
                             $error = false;
                            ?>
                            <tr>
                                <td class="vcenter">{!! ++$sl !!}</td>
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
                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                <td class="vcenter">{!! $target['name'] !!}</td>
                                <td class="vcenter text-center">{!! $target['arms_service'] !!}</td>
                                @foreach($subjectNameList as $subjectId =>$subject)
                                <td class="vcenter text-center">{{isset($targetArr[$recruitId]['subject_id'][$subjectId]) ? $targetArr[$recruitId]['subject_id'][$subjectId] : ''}}</td>
                                @endforeach
                            </tr>
                            @endif
                            @endforeach
                            <!-- end foreach targetArr -->
                            @if($error)
                             <tr>
                                <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                            </tr>
                            @endif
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
    $(function () {
        //  subject multiple select
        var allSelected = false;
        $('#subjectId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '200px',
            enableCaseInsensitiveFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
                allSelected = true;
            },
            onChange: function () {
                allSelected = false;
            }
        });


        $(document).on("change", "#trainingYearId", function () {
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
            $('#reportBody').html('');
            var trainingYearId = $("#trainingYearId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('subjectState/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#batchId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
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

<?php if (in_array(Auth::user()->group_id, ['1', '2'])) { ?>
            $(document).on("change", "#batchId", function () {
                $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
                $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('subjectState/getCenter')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        } else {
                            $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
                        }
                        if (res.subject != '') {
                            $('#subjectShow').html(res.subject);
                            $('.js-source-states').select2();
                        }

                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            });
<?php } else { ?>
            $(document).on("change", "#batchId", function () {
                $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('subjectState/getEvent')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        if (res.html != '') {
                            $('#eventShow').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            toastr.error('@lang("label.TERM_TO_EVENT_NOT_ASSIGNED")', 'Error', options);
                        }
                        if (res.subject != '') {
                            $('#subjectShow').html(res.subject);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            });
<?php } ?>

    });
</script>
@stop
