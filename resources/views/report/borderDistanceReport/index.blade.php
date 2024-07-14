@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.BORDER_DISTANCE_REPORT')
            </div>
            <div class="actions">
                <?php
                $dataCount = count($borderDistanceArr);
                if (!empty($request->batch_id) && !empty($centerId) && !empty($request->permanent_division_id) && !empty($request->permanent_district_id) && !empty($request->permanent_thana_id)) {
                    $dataCount = count($borderDistanceInfo);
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
            {!! Form::open(array('group' => 'form', 'url' => 'borderDistanceReport/filter','class' => 'form-horizontal')) !!}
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
                        <label class="control-label col-md-4" for="presentDivisionId">@lang('label.DIVISION'):</label>
                        <div class="col-md-8">
                            {!! Form::select('permanent_division_id', $divisionList, Request::get('permanent_division_id'), ['class' =>'form-control js-source-states', 'id' => 'presentDivisionId']) !!}
                            <span class="text-danger">{{ $errors->first('permanent_division_id') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="permanentDistrictId">@lang('label.DISTRICT'):</label>
                        <div class="col-md-8">
                            {!! Form::select('permanent_district_id', $districtList,Request::get('permanent_district_id'), ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId']) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="permanentThanaId">@lang('label.THANA'):</label>
                        <div class="col-md-8">
                            {!! Form::select('permanent_thana_id', $thanaList,  Request::get('permanent_thana_id'), ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId']) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="borderFromAddress">@lang('label.BORDER_DISTANCE_FROM'):</label>
                        <div class="col-md-6">
                            {!! Form::text('border_from_address', Request::get('border_from_address'),['class'=>'form-control integer-decimal-only','id'=>'borderFromAddress']) !!}
                        </div>
                        @lang('label.KM')
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="borderFromToAddress">@lang('label.BORDER_TO'):</label>
                        <div class="col-md-6">
                            {!! Form::text('border_to_address', Request::get('border_to_address'),['class'=>'form-control integer-decimal-only','id'=>'borderFromToAddress']) !!}
                        </div>
                        @lang('label.KM')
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
                        @if(!empty($request->batch_id) && !empty($centerId) && !empty($request->permanent_division_id) && !empty($request->permanent_district_id) && !empty($request->permanent_thana_id))
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH'): {{$batchList[$request->batch_id]}}</span> |

                            <span>@lang('label.DIVISION'): {{$divisionList[$request->permanent_division_id]}}</span> |
                            <span>@lang('label.DISTRICT'): {{$districtList[$request->permanent_district_id]}}</span> |
                            <span>@lang('label.THANA'): {{$thanaList[$request->permanent_thana_id]}}</span>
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
                                        <th class="text-center vcenter">@lang('label.VILL_ROAD_HOUSE')</th>
                                        <th class="text-center vcenter">@lang('label.POST_OFFICE')</th>
                                        <th class="text-center vcenter">@lang('label.POST_CODE')</th>
                                        <th class="text-center vcenter">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!$borderDistanceInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($borderDistanceInfo as $target)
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
                                        <td class="text-left vcenter">{{!empty($target->permanent_vil_road_house)?$target->permanent_vil_road_house:''}}</td>
                                        <td class="text-left vcenter">{{!empty($target->permanent_post_office)?$target->permanent_post_office:''}}</td>
                                        <td class="text-right vcenter">{{!empty($target->permanent_post_code)?$target->permanent_post_code:''}}</td>
                                        <td class="text-right vcenter">{{!empty($target->distance)?$target->distance:''}}</td>

                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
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

                              <span>@lang('label.DIVISION'): {{!empty($request->permanent_division_id)?$divisionList[$request->permanent_division_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.DISTRICT'): {{!empty($request->permanent_district_id)?$districtList[$request->permanent_district_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.THANA'): {{!empty($request->permanent_thana_id)?$thanaList[$request->permanent_thana_id]:__('label.ALL')}}</span>
                            @if(!empty($request->border_from_address) && !empty($request->border_to_address))
                            | <span>@lang('label.BORDER_DISTANCE_FROM'): {{$request->border_from_address}} @lang('label.KM') @lang('label.BORDER_TO') {{$request->border_to_address}} @lang('label.KM')</span>
                            @else
                            @if(!empty($request->border_from_address))
                            | <span>@lang('label.BORDER_DISTANCE'): {{$request->border_from_address}} @lang('label.KM')</span>
                            @endif
                            @endif
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.DIVISION')</th>
                                        <th class="text-center vcenter">@lang('label.DISTRICT')</th>
                                        <th class="text-center vcenter">@lang('label.THANA')</th>
                                        <th class="text-center vcenter">@lang('label.NO_OF_RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($borderDistanceArr))
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach($borderDistanceArr as $divisionId=>$division)

                                <td rowspan="{{$rowspanArr['rowspan'][$divisionId]}}" class="text-center vcenter">{{++$sl}}</td>
                                <td rowspan="{{$rowspanArr['rowspan'][$divisionId]}}" class="text-center vcenter">{{$divisionArr[$divisionId]}}</td>

                                <?php $i = 0; ?>
                                @foreach($division as $districtId=>$district)
                                <?php
                                if ($i > 0) {
                                    echo '<tr>';
                                }
                                ?>
                                <td rowspan="{{count($division[$districtId])}}" class="text-center vcenter">{{$districtArr[$districtId]}}</td>
                                <?php
                                $j = 0;
                                ?>
                                @foreach($district as $thanaId=>$thana)
                                <?php
                                if ($j > 0) {
                                    echo '<tr>';
                                }
                                ?>
                                <td class="text-center vcenter">{{$thana['thana']}}</td>
                                <td class="text-center vcenter">
                                     <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-permanent-division-id="{{!empty($divisionId)?$divisionId:0}}" data-permanent-district-id="{{!empty($districtId)?$districtId:0}}" data-permanent-thana-id="{{!empty($thanaId)?$thanaId:0}}" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
                                        {{$thana['no_of_rect']}}
                                     </a>
                                </td>

                                </tr>
                                <?php $j++; ?>
                                @endforeach <!--end thana foreach-->
                                </tr>
                                <?php $i++; ?>
                                @endforeach <!--end district foreach-->
                                <tr>
                                    <td class="bg-default" colspan="4">@lang('label.TOTAL')</td>
                                    <td class="bg-default text-center bold">
                                         <a href="#modalShow" class="view-recruit tooltips" title="@lang('label.VIEW_RECRUIT')" data-toggle="modal" data-permanent-division-id="{{!empty($divisionId)?$divisionId:0}}" data-permanent-district-id="{{0}}" data-permanent-thana-id="{{0}}" data-year-id="{{!empty($request->training_year_id)?$request->training_year_id:0}}" data-batch-id="{{!empty($request->batch_id)?$request->batch_id:0}}" data-center-id="{{!empty($centerId)?$centerId:''}}">
                                        {{$totalRectArr['total'][$divisionId]}}
                                         </a>
                                    </td>
                                </tr>
                                @endforeach <!--end division foreach-->
                                </tr>
                                @else
                                <tr>
                                    <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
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
                url: "{{ URL::to('borderDistanceReport/getBatch')}}",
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

            // $(document).on("change", "#batchId", function () {
            //     $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            //     var batchId = $("#batchId").val();
            //     if (batchId == '0') {
            //         $('#reportBody').html('');
            //         return false;
            //     }
            //     var options = {
            //         closeButton: true,
            //         debug: false,
            //         positionClass: "toast-bottom-right",
            //         onclick: null
            //     };
            //     $.ajax({
            //         url: "{{ URL::to('borderDistanceReport/getCenter')}}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,
            //         },
            //         beforeSend: function () {
            //             App.blockUI({boxed: true});
            //         },
            //         success: function (res) {

            //             if (res.center != '') {
            //                 $('#centerId').html(res.center);
            //                 $('.js-source-states').select2();
            //             }
            //             App.unblockUI();
            //         },
            //         error: function (jqXhr, ajaxOptions, thrownError) {
            //             toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
            //             App.unblockUI();
            //         }
            //     }); //ajax
            // });

            $(document).on("change", "#batchId", function () {
                $('#reportBody').html('');
                $('.actions').html('');
            });

        // Present Division Wise District Load
        $(document).on('change', '#presentDivisionId', function (e) {
            var divisionId = $(this).val();
            $('#permanentThanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');
            $('#reportBody').html('');
            $('.actions').html('');
            $.ajax({
                url: "{{ URL::to('borderDistanceReport/getDivisionWiseDistrict') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId,
                    type: 2 // type 2 for present address
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#permanentDistrictId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#permanentDistrictId').html('<option value="0">@lang("label.SELECT_DISTRICT_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
        // EOF --Present Division Wise District Load
        // Present District Wise Thana
        $(document).on('change', '#permanentDistrictId', function (e) {
            var districtId = $(this).val();
            $('#reportBody').html('');
            $('.actions').html('');
            $.ajax({
                url: "{{ URL::to('borderDistanceReport/getDistrictWiseThana') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    district_id: districtId,
                    type: 2 // type 2 for present address
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#permanentThanaId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        $('#permanentThanaId').html('<option value="0">@lang("label.SELECT_THANA_OPT")</option>');

                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
        $(document).on("change", "#permanentThanaId", function () {
            $('#reportBody').html('');
            $('.actions').html('');
        });
        // EOF --Present District Wise Thana

         $(document).on("click", ".view-recruit", function (e) {
            e.preventDefault();
            var batchId = $(this).attr("data-batch-id");
            var centerId = $(this).attr("data-center-id");
            var trainingYearId = $(this).attr("data-year-id");
            var permanentDivisionId = $(this).attr("data-permanent-division-id");
            var permanentDistrictId = $(this).attr("data-permanent-district-id");
            var permanentThanaId = $(this).attr("data-permanent-thana-id");

            $.ajax({
                url: "{{ URL::to('/borderDistanceReport/getRect')}}",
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
                    permanent_division_id: permanentDivisionId,
                    permanent_district_id: permanentDistrictId,
                    permanent_thana_id: permanentThanaId,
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
