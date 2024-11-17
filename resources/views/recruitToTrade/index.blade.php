@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_TO_TRADE')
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
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id') ?? $activeBatchInfo->id  ,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="tradeId">@lang('label.TRADE') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('trade_id', $tradeList, Request::get('trade_id'),  ['class' => 'form-control js-source-states', 'id' => 'tradeId']) !!}
                        </div>
                    </div>

                    <!--get module data-->
                    <div id="showRecruit"></div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        $(document).on("change", " #batchId", function () {
            $('#showRecruit').html('');
        });

<?php if (!empty($request->batch_id) && !empty($request->trade_id)) { ?>
            var batchId = $("#batchId").val();
            var tradeId = $("#tradeId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && tradeId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToTrade/getRecruit')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        trade_id: tradeId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        App.unblockUI();
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();

                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }
            ;//IF
<?php } ?>

        $(document).on("change", "#batchId,#tradeId", function () {
            var batchId = $("#batchId").val();
            var tradeId = $("#tradeId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && tradeId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToTrade/getRecruit')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        trade_id: tradeId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        App.unblockUI();
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();

                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }
            ;//IF
        });


        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();

            var oTable = $('#dataTable').dataTable();
            var x = oTable.$('input,select,textarea').serializeArray();

            $.each(x, function (i, field) {
                $("#submitForm").append(
                        $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', field.name)
                        .val(field.value));
            });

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
                        url: "{{URL::to('recruitToTrade/saveRecruitToTrade')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.RECRUIT_HAS_BEEN_ASSIGNED_TO_TRADE")', options);

                            var batchId = $("#batchId").val();
                            var tradeId = $("#tradeId").val();
                            location = "recruitToTrade?batch_id=" + batchId + "&trade_id=" + tradeId;

                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value[0] + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else {
                                toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            }
                            App.unblockUI();
                        }

                    });
                }
            });
        });

        $(document).on('click', '#assingedRecruit', function (e) {
            e.preventDefault();
            var batchId = $("#batchId").val();
            var tradeId = $("#tradeId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{!! URL::to('recruitToTrade/assignedRecruit') !!}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    trade_id: tradeId,
                },
                success: function (res) {
                    $('#showAssigendRecruit').html(res.html);
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
    });
</script>
@stop