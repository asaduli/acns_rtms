@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.ACADEMIC_REPORT')
            </div>
            <div class="actions">
                <?php
                $dataCount = count($academicSummaryArr);
                if (!empty($request->batch_id) && !empty($centerId) && !empty($request->academic_level_id) && !empty($request->board_id) && !empty($request->division)) {
                    $dataCount = count($academicLevelInfo);
                }
                ?>
                @if(!empty($dataCount))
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
                @endif
            </div>
        </div>
        <div class="portlet-body">

            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'academicReport/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):</label>
                        <div class="col-md-8">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' =>'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                        <div class="col-md-8">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'form-control js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="academicId">@lang('label.ACADEMIC_LEVEL'):</label>
                        <div class="col-md-8">
                            {!! Form::select('academic_level_id', $academicLevelList, Request::get('academic_level_id'), ['class' =>'form-control js-source-states', 'id' => 'academicId']) !!}
                            <span class="text-danger">{{ $errors->first('academic_level_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="boardId">@lang('label.BOARD'):</label>
                        <div class="col-md-8">
                            {!! Form::select('board_id', $boardList, Request::get('board_id'), ['class' =>'form-control js-source-states', 'id' => 'boardId']) !!}
                            <span class="text-danger">{{ $errors->first('board_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="division">@lang('label.DIVISION'):</label>
                        <div class="col-md-8">
                            {!! Form::select('division', $divisionList, Request::get('division'), ['class' =>'form-control js-source-states', 'id' => 'division']) !!}
                            <span class="text-danger">{{ $errors->first('division') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="grade_id">@lang('label.GRADE_RANGE'):</label>
                        <div class="col-md-8">
                            {!! Form::select('from_grade_id', $gradeList, Request::get('from_grade_id'), ['class' =>'form-control js-source-states', 'id' => 'grade_id']) !!}
                            <span class="text-danger">{{ $errors->first('from_grade_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="grade_id">@lang('label.TO'):</label>
                        <div class="col-md-8">
                            {!! Form::select('to_grade_id', $gradeList, Request::get('to_grade_id'), ['class' =>'form-control js-source-states', 'id' => 'grade_id']) !!}
                            <span class="text-danger">{{ $errors->first('to_grade_id') }}</span>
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
            <div id="reportBody">

                <div class="row">
                    <div class="col-md-12">
                        @if(!empty($request->batch_id) && !empty($centerId) && !empty($request->academic_level_id) && !empty($request->board_id) && !empty($request->division))
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH'): {{$batchList[$request->batch_id]}}</span> |

                            <span>@lang('label.ACADEMIC_LEVEL'): {{$academicLevelList[$request->academic_level_id]}}</span> |
                            <span>@lang('label.BOARD'): {{$boardList[$request->board_id]}}</span> |
                            <span>@lang('label.DIVISION'): {{$divisionList[$request->division]}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">@lang('label.GRADE')</th>
                                        <th class="text-center vcenter">@lang('label.RESULT')</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$academicLevelInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($academicLevelInfo as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            <?php if (!empty($target->photo)) { ?>
                                                <img width="50" height="auto"
                                                     src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}"
                                                     alt="{{ $target->full_name}}" />
                                                 <?php } else { ?>
                                                <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                                     alt="{{ $target->full_name}}" />
                                                 <?php } ?>
                                        </td>
                                        <td class="text-center vcenter">{{$target->recruit_no}}</td>
                                        <td class="text-left vcenter">{{$target->full_name}}</td>
                                        <td class="text-center vcenter">{{$target->code}}</td>
                                        <td class="text-center vcenter">{{$target->grade}}</td>
                                        <td class="text-center vcenter">{{$target->result}}</td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @else
                        <!--details-->
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |

                            <span>@lang('label.ACADEMIC_LEVEL'): {{!empty($request->academic_level_id)?$academicLevelList[$request->academic_level_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.BOARD'): {{!empty($request->board_id)?$boardList[$request->board_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.DIVISION'): {{!empty($request->division)?$divisionList[$request->division]:__('label.ALL')}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th rowspan="2" class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th rowspan="2" class="text-center vcenter">@lang('label.ACADEMIC_LEVEL')</th>
                                        <th colspan="{{count($gradeArr)}}" class="text-center vcenter">@lang('label.GRADE')</th>
                                    </tr>
                                    <tr class="text-center">
                                        @if(!empty($gradeArr))
                                        @foreach($gradeArr as $item)
                                        <th class="text-center vcenter">{{$item}}</th>
                                        @endforeach
                                        @endif
                                    </tr>

                                </thead>
                                <tbody>
                                    @if(!empty($academicSummaryArr))
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($academicSummaryArr as $target)
                                    @if(!empty($target['academic_level']))
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            @if(!empty($academicLevelList[$target['academic_level']]))
                                            {{$academicLevelList[$target['academic_level']]}}
                                            @endif
                                        </td>
                                        @if(!empty($gradeArr))
                                        @foreach($gradeArr as $gradeId=>$item)

                                        <td class="text-center vcenter bold">
                                            <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-grade-id="{{$gradeId}}" data-academic-level="{{$target['academic_level']}}" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-division="{{!empty($request->division)?$request->division:0}}" data-board-id="{{!empty($request->board_id)?$request->board_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
                                                {{!empty($target[$gradeId])?$target[$gradeId]:0}}
                                            </a>
                                        </td>

                                        @endforeach
                                        @endif
                                    </tr>
                                    @endif
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="{{count($gradeArr)+2}}">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div id="modalShow" class="modal fade" tabindex="-1" role="basic" aria-hidden="true" >
    <div class="modal-dialog modal-lg">
        <div id="showRect">
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        $("#fixTable").tableHeadFixer({
            "left": 7
        });
        // start scrollbar //
        $('.sample').floatingScrollbar();

        $(document).on("change", "#trainingYearId", function () {
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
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
                url: "{{ URL::to('academicReport/getBatch')}}",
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
                        $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });
<?php
if (in_array(Auth::user()->group_id, ['1', '2'])) {
    ?>
            $(document).on("change", "#batchId", function () {
                $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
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
                    url: "{{ URL::to('academicReport/getCenter')}}",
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
                        }
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#centerId", function () {
                $('#reportBody').html('');
                $('.actions').html('');
            });
<?php } else { ?>

            $(document).on("change", "#batchId", function () {
                $('#reportBody').html('');
                $('.actions').html('');
            });
<?php } ?>
        $(document).on("change", "#academicId", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });
        $(document).on("change", "#boardId", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });
        $(document).on("change", "#division", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });
        $(document).on("change", "#grade_id", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });

     $(document).on("click", ".view-recruit", function (e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var trainingYearId = $(this).attr("data-year-id");
            var academicLevel = $(this).attr("data-academic-level");
            var division = $(this).attr("data-division");
            var boardId = $(this).attr("data-board-id");
            var gradeId = $(this).attr("data-grade-id");
            $.ajax({
                url: "{{ URL::to('/academicReport/getRect')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                    $("#showRect").html('');
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                    training_year_id: trainingYearId,
                    academic_level_id: academicLevel,
                    division: division,
                    board_id: boardId,
                    grade_id: gradeId,
                },
                success: function (res) {
                    $("#showRect").html(res.html);
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                }
            }); //ajax
        });
    });
</script>
@stop
