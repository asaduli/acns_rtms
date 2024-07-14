@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.EXECUTOR_TO_CELL')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeTrainingYearInfo->name}} </strong></div>
                        </div>
                    </div>
                    <div class="form-group">
                        {!! Form::hidden('batch_id', $activeBatchInfo->id) !!}
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.BATCH') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeBatchInfo->name}} </strong></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="cellId">@lang('label.CELL') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('cell_id', $cellList, null, ['class' => 'form-control js-source-states', 'id' => 'cellId']) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="cellOicId">@lang('label.CELL_OIC') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('cell_oic_id', $cellOicList, null, ['class' => 'form-control js-source-states', 'id' => 'cellOicId']) !!}
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-4" for="cellClkId">@lang('label.CELL_CLK') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4 cell-clk-list">
                            {!! Form::select('cell_clk_id', $cellClkList, null, ['class' => 'form-control js-source-states', 'id' => 'cellClkId']) !!}
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-offset-5 col-md-5">
                                <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit" >
                                    <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                </button>
                                <a href="{{ URL::to('executorToCell') }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                            </div>
                        </div>
                    </div>
                    <!--get particular data-->
                    <div id="showCellOic"></div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {


        var selections = [];
        $('select.cell-clk-list option:selected').each(function () {
            if ($(this).val() != '0') {
                var optionId = $(this).attr('data-option-id');
                selections.push(optionId);
            }
        });

        $('select.cell-clk-list option').each(function () {
            $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this).is(":selected"));
        });

        $(document).on('change', 'select.cell-clk-list', function () {
            var selections = [];
            $('select.cell-clk-list option:selected').each(function () {
                if ($(this).val() != '0') {
                    var optionId = $(this).attr('data-option-id');
                    selections.push(optionId);
                }
            });

            $('select.cell-clk-list option').each(function () {
                $(this).attr('disabled', $.inArray($(this).val(), selections) > -1 && !$(this).is(":selected"));
            });
            $("select.js-source-states").select2();
        });
        $(document).on("change", "#cellId", function () {
            // $('#cellOicId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
            // $('#showParticular').html('');
            var cellId = $("#cellId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('executorToCell/getCellOic')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    cell_id: cellId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#cellOicId').html(res.html);
                    $('.js-source-states').select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });


        $(document).on("change", "#cellOicId", function () {

            // $('#cellClkId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
            // $('#showParticular').html('');


            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('/executorToCell/getCellClk')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {

                    $('#cellClkId').html(res.html);
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });




        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();
            var form_data = new FormData($('#submitForm')[0]);
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {

                    $.ajax({
                        url: "{{URL::to('executorToCell/saveExecutor')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            var options = {
                                closeButton: true,
                                debug: false,
                                positionClass: "toast-bottom-right",
                                onclick: null
                            };
                            toastr.success('@lang("label.EXECUTOR_RELATED_WITH_CELL")', res, options);

                            var options = {
                                closeButton: true,
                                debug: false,
                                positionClass: "toast-bottom-right",
                                onclick: null
                            };

                            // $.ajax({
                            //     url: "{{ URL::to('termToParticular/getParticular')}}",
                            //     type: "POST",
                            //     dataType: "json",
                            //     headers: {
                            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            //     },
                            //     data: {
                            //         batch_id: batchId,
                            //         term_id: termId,
                            //         event_id: eventId,
                            //     },
                            //     beforeSend: function () {
                            //         App.blockUI({boxed: true});
                            //     },
                            //     success: function (res) {
                            //         $('#showParticular').html(res.html);
                            //         App.unblockUI();
                            //     },
                            //     error: function (jqXhr, ajaxOptions, thrownError) {
                            //         toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            //         App.unblockUI();
                            //     }
                            // });//ajax
                        },
                        error: function (jqXhr, ajaxOptions, thrownError){

                            if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }


                    });
                }

            });

        });
    });

</script>
@stop
