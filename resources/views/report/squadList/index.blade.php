@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BATCH_WISE_SQUAD')
                </div>
                @if (!empty($squadArr))
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?';
                        ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-info vcenter" href="{!! URL::full() . '&view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'squadList/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger">*</span></label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control js-source-states',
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
                                    'class' => 'form-control  js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batteryId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 md-offset-4 text-center">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>

                {!! Form::close() !!}
                <!-- End Filter -->

                @if ($request->generate == 'true')
                    <div id="reportBody">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
                            @if (!empty($request->battery_id))
                                |
                                <span>@lang('label.BATTERY'):
                                    {{ !empty($batteryList[$request->battery_id]) ? $batteryList[$request->battery_id] : '' }}</span>
                            @endif
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover  table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="vcenter">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter">@lang('label.SQUAD')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($squadArr))
                                        <?php
                                        $sl = 0;
                                        $termId = null;
                                        ?>
                                        @foreach ($squadArr as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">{{ $target->squad_name }}</td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach targetArr -->
                                    @else
                                        <tr>
                                            <td colspan="3" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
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
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();

            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                if (trainingYearId == '0') {
                    $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('squadList/getBatch') }}",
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
                            $('#reportBody').html('');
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

            // $(document).on("change", "#batchId", function() {
            //     $('#reportBody').html('');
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
            //         url: "{{ URL::to('squadList/getCenter') }}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,
            //         },
            //         beforeSend: function() {
            //             App.blockUI({
            //                 boxed: true
            //             });
            //         },
            //         success: function(res) {

            //             if (res.center != '') {
            //                 $('#centerId').html(res.center);
            //                 $('.js-source-states').select2();
            //             } else {
            //                 $('#reportBody').html('');
            //             }
            //             App.unblockUI();
            //         },
            //         error: function(jqXhr, ajaxOptions, thrownError) {
            //             toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
            //             App.unblockUI();
            //         }
            //     }); //ajax
            // });

            // $(document).on("change", "#batchId,#centerId", function() {
            //     var batchId = $("#batchId").val();
            //     var centerId = $("#centerId").val();
            //     $('#showRecruit').html('');
            //     $('.js-source-states').select2();
            //     var options = {
            //         closeButton: true,
            //         debug: false,
            //         positionClass: "toast-bottom-right",
            //         onclick: null
            //     };
            //     $.ajax({
            //         url: "{{ URL::to('squadList/getTerm') }}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,
            //             center_id: centerId,
            //         },
            //         beforeSend: function() {
            //             App.blockUI({
            //                 boxed: true
            //             });
            //         },
            //         success: function(res) {
            //             $('#termId').html(res.html);
            //             $('.js-source-states').select2();
            //             App.unblockUI();
            //         },
            //         error: function(jqXhr, ajaxOptions, thrownError) {
            //             toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
            //             App.unblockUI();
            //         }
            //     }); //ajax
            // });

            //get battery
            $(document).on("change", "#batchId", function() {
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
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
                    url: "{{ URL::to('squadList/getBattery') }}",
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

                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

        });
    </script>
@stop
