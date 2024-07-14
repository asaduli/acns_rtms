@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.MARITAL_STATUS_WISE_REPORT')
            </div>
            <div class="actions">
                <?php
                $dataCount = count($maritalRectSummary);
                if (!empty($request->batch_id) && !empty($centerId) && !empty($request->marital_status)) {
                    $dataCount = count($maritalRectInfo);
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
            {!! Form::open(array('group' => 'form', 'url' => 'maritalStatusReport/filter','class' => 'form-horizontal')) !!}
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
                        <label class="control-label col-md-4" for="maritalId">@lang('label.MARITAL_STATUS'):</label>
                        <div class="col-md-8">
                            {!! Form::select('marital_status', $maritalStatusArr, Request::get('marital_status'), ['class' =>'form-control js-source-states', 'id' => 'maritalId']) !!}
                            <span class="text-danger">{{ $errors->first('marital_status') }}</span>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row">

                <div class="text-center col-md-4 col-md-offset-4">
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
                        @if(!empty($request->batch_id) && !empty($centerId) && !empty($request->marital_status))
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH'): {{$batchList[$request->batch_id]}}</span> |
                            <span>@lang('label.MARITAL_STATUS'): {{$maritalStatusArr[$request->marital_status]}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color"  id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">@lang('label.HEIGHT')</th>
                                        <th class="text-center vcenter">@lang('label.DATE_OF_BIRTH')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$maritalRectInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($maritalRectInfo as $target)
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
                                        <?php
                                        $height = $target['ht_ft'] . '\' ' . $target['ht_inch'] . '"';
                                        if ($target['ht_ft'] == 0 && $target['ht_inch'] == 0) {
                                            $height = '';
                                        }
                                        ?>
                                        <td class="text-center vcenter">{{$height}}</td>
                                        <td class="text-center vcenter">{{Helper::formatDate2($target->date_of_birth)}}</td>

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

                            <span>@lang('label.MARITAL_STATUS'): {{!empty($request->marital_status)?$maritalStatusArr[$request->marital_status]:__('label.ALL')}}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.MARITAL_STATUS')</th>
                                        <th class="text-center vcenter">@lang('label.RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$maritalRectSummary->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($maritalRectSummary as $target)
                                    <tr>
                                        <td class="text-center vcenter">{{++$sl}}</td>
                                        <td class="text-center vcenter">
                                            @if(!empty($maritalStatusArr[$target->marital_status]))
                                            {{$maritalStatusArr[$target->marital_status]}}
                                            @endif
                                        </td>
                                        <td class="text-center vcenter bold">
                                            <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-marital-id="{{!empty($target->marital_status)?$target->marital_status:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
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
                url: "{{ URL::to('maritalStatusReport/getBatch')}}",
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
                    url: "{{ URL::to('maritalStatusReport/getCenter')}}",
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
        $(document).on("change", "#maritalId", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });

        $(document).on("click", ".view-recruit", function (e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var maritalStatus = $(this).attr("data-marital-id");
            var trainingYearId = $(this).attr("data-year-id");

            $.ajax({
                url: "{{ URL::to('/maritalStatusReport/getRect')}}",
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
                    marital_status: maritalStatus,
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
