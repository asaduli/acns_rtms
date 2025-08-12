@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.OBSERVATION_MARKS')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}

                <div class="row margin-bottom-10">
                    <div class=" col-md-3">
                        <label class=" col-md-7 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-5">
                            <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                            </div>
                        </div>
                    </div>
                    @if (!empty($termInfo))
                        <!-- check batchInfo -->
                        {!! Form::hidden('term_id', $termInfo->id, ['id' => 'termId']) !!}
                    @endif
                    <div class="col-md-3">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :</label>
                        <div class="col-md-8">
                            @if (!empty($msg))
                                <!-- check msg -->
                                <div class="col-md-12">
                                    <p class="text-danger empty-message"><strong> {!! $msg !!}</strong></p>
                                </div>
                            @else
                                @if (!empty($batchInfo))
                                    <!-- check batchInfo -->
                                    <div class="control-label pull-left"> <strong> {{ $batchInfo->name }} </strong></div>
                                    {!! Form::hidden('batch_id', $batchInfo->id, ['id' => 'batchId']) !!}
                                @else
                                    {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                                @endif
                                <!-- check batchInfo -->
                            @endif
                            <!-- check msg -->
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div id="showBattery">
                            @if (!empty($batteryList))
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('battery_id', $batteryList, null, [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'batteryId',
                                        ]) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div id="showSquad">
                            @if (!empty($squadList))
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="squadId">@lang('label.SQUAD') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('squad_id', $squadList, Request::get('squad_id') ?? null, [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'squadId',
                                        ]) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- <div class="row">
                <div class="col-md-offset-4 col-md-2">
                    <label class="control-label col-md-4" for="">&nbsp;</label>
                    <div class="form-group">
                        <button type="button"
                            class="btn btn-md green btn-outline filter-submit margin-bottom-20 generate">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
            </div> --}}
                <div id="showRecruit"></div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {
            // Execute the default AJAX call on page load
            defaultAjaxCall();

            function defaultAjaxCall() {
                var batchId = $("#batchId").val();
                var batteryId = $('#batteryId').val();
                var squadId = $('#squadId').val();
                var termId = $('#termId').val();
                if (batchId != '0') {
                    $('#showRecruit').html('');
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                    $.ajax({
                        url: "{{ URL::to('observationMksRectOic/getRecruit') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                }
            }
            $(document).on("change", "#squadId, #batteryId", function() {
                $('#showRecruit').html('');
                var batchId = $("#batchId").val();
                var batteryId = $('#batteryId').val();
                var squadId = $('#squadId').val();
                var termId = $('#termId').val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('observationMksRectOic/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                            $('#showSquad').html(res.squad_view);
                            $(".js-source-states").select2();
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
                    resultFormData.append('lock_and_forward', submitId);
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
                            url: "{{ URL::to('observationMksRectOic/save') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                                    toastr.success(res, '@lang('label.OBSERVATION_MARK_HAS_BEEN_SAVED_AS_DRAFT')', 'Success',
                                        options);
                                } else {
                                    toastr.success(res, res.message, 'Success',
                                        options);
                                }
                                // Trigger the default AJAX call
                                defaultAjaxCall();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    var i = 0;
                                    var firstId = 0
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] +
                                            '</li>';

                                        var keyArr = key.split('.');
                                        var columnType = keyArr[0];
                                        var recruitId = keyArr[1];

                                        firstId = (i == 0) ? recruitId :
                                            firstId;

                                        if (columnType == 'oic_mark') {
                                            $('#oicMark-' + recruitId).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }
                                        i++;
                                    });
                                    $('#oicMark-' + firstId).focus();

                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else {
                                    if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message,
                                            options);
                                    }
                                }
                                App.unblockUI();
                            }
                        });
                    };
                });
            });

            $(document).on('click', '#forwardedStatus', function(e) {
                e.preventDefault();
                // var termId = $(this).data('id');
                var batchId = $("#batchId").val();
                var batteryId = $("#batteryId").val();
                var squadId = $("#squadId").val();
                $.ajax({
                    url: "{!! URL::to('observationMksRectOic/forwardedStatus') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        battery_id: batteryId,
                        squad_id: squadId
                    },
                    success: function(res) {
                        $('#showStatus').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    }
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
                            url: "{{ URL::to('observationMksRectOic/unlockRequest') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                                toastr.success(res.message, options);

                                // Trigger the default AJAX call
                                defaultAjaxCall();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')',
                                        'Error', options);
                                }

                                App.unblockUI();
                            }
                        }); //ajax
                    };
                });
            });

            $(document).on('submit','#submitForm',function(event){event.preventDefault();});

        });
    </script>
@stop
