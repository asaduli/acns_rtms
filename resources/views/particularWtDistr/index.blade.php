@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.PARTICULAR_WT_DISTR')
            </div>
        </div>
        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeTrainingYear->name}} </strong>
                                {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            <div id="showBatch" >
                                {!! Form::select('batch_id', $batchList, null,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="eventId">@lang('label.EVENT') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('event_id', $eventList, null,  ['class' => 'form-control js-source-states', 'id' => 'eventId']) !!}
                            <span class="text-danger">{{ $errors->first('event_id') }}</span>
                            <div id="eventTotalWT" class="text-danger"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="showParticular"></div>
            <div id="showTradeParticular"></div>
            {!! Form::close() !!}
        </div>
    </div>

</div>
<script type="text/javascript">
    $(function () {
        $(document).on("change", "#batchId", function () {
            var batchId = $("#batchId").val();
            $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
            $('#showParticular').html('');
            $('#showTradeParticular').html('');
            $('#eventTotalWT').html('');
            $(".js-source-states").select2();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('particularWtDistr/getEvent')}}",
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
                    $('#eventId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            }); //ajax
        });
        $(document).on("change", "#eventId", function () {
            var batchId = $("#batchId").val();
            var eventId = $("#eventId").val();
            var tradeId = $("#tradeId").val();
            $('#showParticular').html('');
            $('#showTradeParticular').html('');
            $('#eventTotalWT').html('');
            $(".js-source-states").select2();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('particularWtDistr/getParticular')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    event_id: eventId,
                    trade_id: tradeId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showParticular').html(res.html);
                    $('#eventTotalWT').html(res.eventWt);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    $('#showParticular').html('');
                    $('#showTradeParticular').html('');
                    $('#eventTotalWT').html('');
                    App.unblockUI();
                }
            }); //ajax
        });
        $(document).on("change", "#tradeId", function () {
            var batchId = $("#batchId").val();
            var eventId = $("#eventId").val();
            var tradeId = $("#tradeId").val();
            $('#showTradeParticular').html('');
            $(".js-source-states").select2();
            if (tradeId == '0') {
                $('#showTradeParticular').html('');
                $(".js-source-states").select2();
                return false;
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('particularWtDistr/getTradeParticular')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    event_id: eventId,
                    trade_id: tradeId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showTradeParticular').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            }); //ajax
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
                        url: "{{URL::to('particularWtDistr/saveParticular')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '<?php echo __('label.MKS_AND_WT_DISTR_SUCCESSFULLY') ?>', options);
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, 'Error', options);
                            } else {
                                toastr.error('Something went wrong', 'Error', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });
        });
        //remove
        $(document).on('click', '#removeBtn', function (e) {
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
                text: 'You want to remove?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('particularWtDistr/removeMksAndWt')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '<?php echo __('label.PARTICULAR_MKS_WT_HAS_BEEN_REMOVED') ?>', options);
                            var batchId = $("#batchId").val();
                            var eventId = $("#eventId").val();
                            var tradeId = $("#tradeId").val();
                            if (tradeId == undefined) {
                                $.ajax({
                                    url: "{{ URL::to('particularWtDistr/getParticular')}}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        event_id: eventId
                                    },
                                    beforeSend: function () {
                                        App.blockUI({boxed: true});
                                    },
                                    success: function (res) {
                                        $('#showParticular').html(res.html);
                                        $('#eventTotalWT').html(res.eventWt);
                                        $('.tooltips').tooltip();
                                        $(".js-source-states").select2();
                                        App.unblockUI();
                                    },
                                    error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                                    }
                                }); //ajax
                            } else {
                                $.ajax({
                                    url: "{{ URL::to('particularWtDistr/getTradeParticular')}}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        event_id: eventId,
                                        trade_id: tradeId,
                                    },
                                    beforeSend: function () {
                                        App.blockUI({boxed: true});
                                    },
                                    success: function (res) {
                                        $('#showTradeParticular').html(res.html);
                                        $('.tooltips').tooltip();
                                        $(".js-source-states").select2();
                                        App.unblockUI();
                                    },
                                    error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                                    }
                                }); //ajax
                            } //end else
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            $('#showParticular').html('');
                            $('#showTradeParticular').html('');
                            $('#eventTotalWT').html('');
                            App.unblockUI();
                        }
                    });
                }

            });
        });
    });
</script>
@stop