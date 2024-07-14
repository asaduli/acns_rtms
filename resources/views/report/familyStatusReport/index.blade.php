@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.FAMILY_STATUS_REPORT')
            </div>
            <div class="actions">
                <?php
                $dataCount = count($FmRelationSummary);
                if (!empty($request->batch_id) && !empty($centerId) && !empty($request->profession_id) && !empty($request->relation_family_id)) {
                    $dataCount = count($familyStatusInfo);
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
            {!! Form::open(array('group' => 'form', 'url' => 'familyStatusReport/filter','class' => 'form-horizontal')) !!}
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
                        <label class="control-label col-md-4" for="profession_id">@lang('label.PROFESSION'):</label>
                        <div class="col-md-8">
                            {!! Form::select('profession_id', $professionList, Request::get('profession_id'), ['class' =>'form-control js-source-states', 'id' => 'profession_id']) !!}
                            <span class="text-danger">{{ $errors->first('profession_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="relation_family_id">@lang('label.RELATION'):</label>
                        <div class="col-md-8">
                            {!! Form::select('relation_family_id', $relationList, Request::get('relation_family_id'), ['class' =>'form-control js-source-states', 'id' => 'relation_family_id']) !!}
                            <span class="text-danger">{{ $errors->first('relation_family_id') }}</span>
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
                        @if(!empty($request->batch_id) && !empty($centerId) && !empty($request->profession_id) && !empty($request->relation_family_id))
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR') :{{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH') :{{$batchList[$request->batch_id]}}</span> |


                            <span>@lang('label.PROFESSION') :{{$professionList[$request->profession_id]}}</span> |
                            <span>@lang('label.RELATION') :{{$relationList[$request->relation_family_id]}}</span>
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
                                        <th class="text-center vcenter">{{$relationList[$request->relation_family_id]}} @lang('label.NAME')</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$familyStatusInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($familyStatusInfo as $target)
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
                                        <td class="text-left vcenter">{{$target->name}}</td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @else
                        <!--details-->
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR') :{{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.BATCH') :{{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |
                           
                            <span>@lang('label.PROFESSION') :{{!empty($request->profession_id)?$professionList[$request->profession_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.RELATION') :{{!empty($request->relation_family_id)?$relationList[$request->relation_family_id]:__('label.ALL')}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PROFESSION')</th>
                                        <th class="text-center vcenter">@lang('label.TOTAL')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$FmRelationSummary->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($FmRelationSummary as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            {{$target->profession}}
                                        </td>
                                        <td class="text-center vcenter bold">
                                            <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-profession-id="{{!empty($target->profession_id)?$target->profession_id:0}}" data-relation-family-id="{{!empty($target->relation_family_id)?$target->relation_family_id:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
                                                {{$target->total_rect}}
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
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
                url: "{{ URL::to('familyStatusReport/getBatch')}}",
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
                $('#reportBody').html('');
                $('.actions').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('familyStatusReport/getCenter')}}",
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
        $(document).on("change", "#profession_id", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });
        $(document).on("change", "#relation_family_id", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });

        $(document).on("click", ".view-recruit", function (e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var professionId = $(this).attr("data-profession-id");
            var ralationFamilyId = $(this).attr("data-relation-family-id");
            var trainingYearId = $(this).attr("data-year-id");

            $.ajax({
                url: "{{ URL::to('/familyStatusReport/getRect')}}",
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
                    relation_family_id: ralationFamilyId,
                    profession_id: professionId,
                    training_year_id: trainingYearId,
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
