@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.SET_UNIQUE_POSITION')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open([
                    'group' => 'form',
                    'url' => '#',
                    'class' => 'form-horizontal',
                    'id' => 'submitForm',
                ]) !!}

                <div class="row">
                    <div class=" col-md-6">
                        <label class=" col-md-6 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR')
                            :</label>
                        <div class="col-md-6 ">
                            <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }}
                                </strong>
                            </div>
                        </div>
                    </div>
                        <div class="form-group col-md-6">
                            <label class="control-label col-md-6" for="batchId">@lang('label.BATCH') :<span
                                    class="text-danger">
                                    *</span></label>
                            <div class="col-md-5">
                                @if (!empty($msg))
                                    <!-- check msg -->
                                    <div class="col-md-12">
                                        <p class="text-danger empty-message"><strong>
                                                {!! $msg !!}</strong></p>
                                    </div>
                                @else
                                    @if (!empty($batchInfo))
                                        <!-- check batchInfo -->
                                        <div class="control-label pull-left"> <strong>
                                                {{ $batchInfo->name }} </strong></div>
                                        {!! Form::hidden('batch_id', $batchInfo->id, ['id' => 'batchId']) !!}
                                    @endif
                                    <!-- check batchInfo -->
                                @endif
                                <!-- check msg -->
                            </div>
                        </div>
                   
                    <div class="col-md-4">
                        <div id="showBattery"></div>
                    </div>
                    <div class="col-md-3">
                        <div id="showSquad"></div>
                    </div>
                </div>

                <div id="showRecruit"></div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {


        var batchId = $("#batchId").val();

          if(batchId){
            
            var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('modify-rct-position/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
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
                        if (res.errorMsg != '') {
                            toastr.error(res.errorMsg, 'Error', options);
                        } else {
                            $('#showRecruit').html(res.html);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); 

          }


    
            $(document).on("change", "#squadId, #batteryId", function() {
                $('#showRecruit').html('');
                var batchId = $("#batchId").val();
                var batteryId = $('#batteryId').val();
                var squadId = $('#squadId').val();

                console.log('batch' + batchId);
                console.log('batteryId' + batteryId);
                console.log('squadId' + squadId);
          
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('modify-rct-position/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        batch_id: batchId,
                        battery_id: batteryId,
                        squad_id: squadId,
                        term_id: termId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.errorMsg != '') {
                            toastr.error(res.errorMsg, 'Error', options);
                        } else {
                            $('#showRecruit').html(res.html);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });


            $(document).on('click', '#saveAsDraft, #submitBtn', function() {
                var saveAsDraftId = $('#saveAsDraft').val();
                var submitId = $('#submitBtn').val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                var resultFormData = new FormData($('#submitForm')[0]);
                if (this.id == 'saveAsDraft') {
                    resultFormData.append('save_as_draft', saveAsDraftId);
                } else if (this.id == 'submitBtn') {
                    resultFormData.append('submit_to_ci', submitId);
                }

                swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        var options = {
                            closeButton: true,
                            debug: false,
                            positionClass: "toast-bottom-right",
                            onclick: null
                        };
                        $.ajax({
                            url: "{{ URL::to('modify-rct-position/save') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $(
                                    'meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: resultFormData,
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                if (res.save_as_draft == 1) {
                                    toastr.success(res,
                                        '@lang('label.OBSERVATION_MARK_HAS_BEEN_SAVED_AS_DRAFT')',
                                        'Success',
                                        options);
                                } else {
                                    toastr.success(res, res.message,
                                        'Success',
                                        options);
                                }

                                var batchId = $("#batchId").val();
                                var squadId = $('#squadId')
                                    .val();
                                var termId = $('#termId').val();
                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('modify-rct-position/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]'
                                        ).attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        squad_id: squadId,
                                        term_id: termId,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        $('#showRecruit')
                                            .html(res
                                                .html);
                                        App.unblockUI();
                                    },
                                    error: function(jqXhr,
                                        ajaxOptions,
                                        thrownError) {
                                        toastr.error(
                                            '@lang('label.SOMETHING_WENT_WRONG')',
                                            'Error',
                                            options);
                                        App.unblockUI();
                                    }
                                }); //ajax
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    var i = 0;
                                    var firstId = 0
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml +=
                                            '<li>' + value[
                                                0] +
                                            '</li>';

                                        var keyArr = key
                                            .split('.');
                                        var columnType =
                                            keyArr[0];
                                        var recruitId =
                                            keyArr[1];

                                        firstId = (i == 0) ?
                                            recruitId :
                                            firstId;

                                        if (columnType ==
                                            'oic_mark') {
                                            $('#oicMark-' +
                                                recruitId
                                            ).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }
                                        i++;
                                    });
                                    $('#oicMark-' + firstId)
                                        .focus();

                                    toastr.error(errorsHtml, jqXhr
                                        .responseJSON.heading,
                                        options);
                                } else {
                                    if (jqXhr.status == 401) {
                                        toastr.error(jqXhr
                                            .responseJSON
                                            .message,
                                            options);
                                    }
                                }
                                App.unblockUI();
                            }
                        });
                    };
                });
            });

            $(document).on('click', '#unlockReqBtn', function() {
                var lockId = $('#lockId').val();
                var unlockMessage = $('#unlockMessage').val();

                // close modal
                $('#unlockForMark-' + lockId).modal('toggle');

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
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('modify-rct-position/unlockRequest') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $(
                                    'meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            data: {
                                lock_id: lockId,
                                unlock_message: unlockMessage,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success(res.message,
                                    options);
                                // recall recruit after assign mark

                                var batchId = $("#batchId").val();
                                var squadId = $('#squadId')
                                    .val();
                                var termId = $('#termId').val();

                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('modify-rct-position/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]'
                                        ).attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        squad_id: squadId,
                                        term_id: termId,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        $('#showRecruit')
                                            .html(res
                                                .html);
                                        App.unblockUI();
                                    },
                                    error: function(jqXhr,
                                        ajaxOptions,
                                        thrownError) {
                                        toastr.error(
                                            '@lang('label.SOMETHING_WENT_WRONG')',
                                            'Error',
                                            options);
                                        App.unblockUI();
                                    }
                                }); //ajax

                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON
                                        .message, jqXhr
                                        .responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .message, jqXhr
                                        .responseJSON.heading,
                                        options);
                                } else {
                                    toastr.error(
                                        '@lang('label.SOMETHING_WENT_WRONG')',
                                        'Error', options);
                                }

                                App.unblockUI();
                            }
                        }); //ajax
                    };
                });
            });

            // modal for Additional Weight Details
            $(document).on('click', '#showAddlWtmodal', function(e) {
                var dataId = $(this).data('id');
                var termId = $('#termId').val();
                var batchId = $("#batchId").val();
                var squadId = $("#squadId").val();
                e.preventDefault();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{!! URL::to('modify-rct-position/bonusPenaltyDetails') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    data: {
                        rect_id: dataId,
                        batch_id: batchId,
                        term_id: termId,
                        squad_id: squadId
                    },
                    success: function(res) {
                        $("#dataModal").modal();
                        $("#bonusPenaltyDetails").html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                            options);
                    }
                });
            });
        });
    </script>
@stop
