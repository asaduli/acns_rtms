@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.PARTICULAR_TO_EVENT')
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
                            <div id="noOfParticular" class="text-danger"></div>
                        </div>
                    </div>
                    <!--get module data-->
                    <div id="showParticular"></div>
                    <div id="showTradeParticular"></div>
                </div>
            </div>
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
            $('#noOfParticular').html('');
            $(".js-source-states").select2();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('particularToEvent/getEvent')}}",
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
            });//ajax
        });

        $(document).on("change", "#eventId", function () {
            $('#showParticular').html('');
            $('#showTradeParticular').html('');
            $('#noOfParticular').html('');
            var batchId = $("#batchId").val();
            var moduleId = $("#moduleId").val();
            var subjectId = $("#subjectId").val();
            var eventId = $("#eventId").val();
            var tradeId = $("#tradeId").val();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('particularToEvent/getParticular')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    module_id: moduleId,
                    subject_id: subjectId,
                    event_id: eventId,
                    trade_id: tradeId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showParticular').html(res.html);
                    $('#noOfParticular').html(res.noofparticular);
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
            });//ajax
        });

        $(document).on("change", "#tradeId", function () {
            var batchId = $("#batchId").val();
            var moduleId = $("#moduleId").val();
            var subjectId = $("#subjectId").val();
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
                url: "{{ URL::to('particularToEvent/getTradeParticular')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    module_id: moduleId,
                    subject_id: subjectId,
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
                        url: "{{URL::to('particularToEvent/saveParticular')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '<?php echo __('label.PARTICULAR_HAS_BEEN_RELATED_WITH_THIS_EVENT') ?>', options);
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
//        $(document).on("change", "#moduleId", function () {
//            var batchId = $("#batchId").val();
//            var moduleId = $("#moduleId").val();
//            $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
//            $('#showParticular').html('');
//            $('#showTradeParticular').html('');
//            $('#noOfParticular').html('');
//            $(".js-source-states").select2();
//            var options = {
//                closeButton: true,
//                debug: false,
//                positionClass: "toast-bottom-right",
//                onclick: null
//            };
//            $.ajax({
//                url: "{{ URL::to('particularToEvent/getSubject')}}",
//                type: "POST",
//                dataType: "json",
//                headers: {
//                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                },
//                data: {
//                    batch_id: batchId,
//                    module_id: moduleId,
//                },
//                beforeSend: function () {
//                    App.blockUI({boxed: true});
//                },
//                success: function (res) {
//                    $('#subjectId').html(res.html);
//                    $('.tooltips').tooltip();
//                    $(".js-source-states").select2();
//                    App.unblockUI();
//                },
//                error: function (jqXhr, ajaxOptions, thrownError) {
//                    if (jqXhr.status == 400) {
//                        var errorsHtml = '';
//                        var errors = jqXhr.responseJSON.message;
//                        $.each(errors, function (key, value) {
//                            errorsHtml += '<li>' + value[0] + '</li>';
//                        });
//                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
//                    } else if (jqXhr.status == 401) {
//                        toastr.error(jqXhr.responseJSON.message, '', options);
//                    } else {
//                        toastr.error('Error', 'Something went wrong', options);
//                    }
//                    App.unblockUI();
//                }
//            });//ajax
//        });
//
//        $(document).on("change", "#subjectId", function () {
//            var batchId = $("#batchId").val();
//            var moduleId = $("#moduleId").val();
//            var subjectId = $("#subjectId").val();
//            $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
//            $('#showParticular').html('');
//            $('#showTradeParticular').html('');
//            $('#noOfParticular').html('');
//            $(".js-source-states").select2();
//            var options = {
//                closeButton: true,
//                debug: false,
//                positionClass: "toast-bottom-right",
//                onclick: null
//            };
//            $.ajax({
//                url: "{{ URL::to('particularToEvent/getEvent')}}",
//                type: "POST",
//                dataType: "json",
//                headers: {
//                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                },
//                data: {
//                    batch_id: batchId,
//                    module_id: moduleId,
//                    subject_id: subjectId,
//                },
//                beforeSend: function () {
//                    App.blockUI({boxed: true});
//                },
//                success: function (res) {
//                    $('#eventId').html(res.html);
//                    $('.tooltips').tooltip();
//                    $(".js-source-states").select2();
//                    App.unblockUI();
//                },
//                error: function (jqXhr, ajaxOptions, thrownError) {
//                    if (jqXhr.status == 400) {
//                        var errorsHtml = '';
//                        var errors = jqXhr.responseJSON.message;
//                        $.each(errors, function (key, value) {
//                            errorsHtml += '<li>' + value[0] + '</li>';
//                        });
//                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
//                    } else if (jqXhr.status == 401) {
//                        toastr.error(jqXhr.responseJSON.message, '', options);
//                    } else {
//                        toastr.error('Error', 'Something went wrong', options);
//                    }
//                    App.unblockUI();
//                }
//            });//ajax
//        });


    });
</script>
@stop