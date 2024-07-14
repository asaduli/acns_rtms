@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.ABSENT_RECORD_PENALTY')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{-- <div class="form-group"> --}}
                    <label class="control-label col-md-2" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                    <div class="col-md-2">
                        <div class="control-label pull-left"> <strong> {{ $activeTrainingYear->name }} </strong>
                            {!! Form::hidden('training_year_id', $activeTrainingYear->id, ['id' => 'trainingYearId']) !!}
                        </div>
                    </div>
                {{-- </div> --}}

                {{-- <div class="form-group"> --}}
                    <label class="control-label col-md-2" for="batchId">@lang('label.BATCH') :</label>
                    <div class="col-md-2">
                        <div class="control-label pull-left"> <strong> {{ $activeBatchInfo->name }} </strong>
                            {!! Form::hidden('batch_id', $activeBatchInfo->id, ['id' => 'batchId']) !!}
                        </div>
                    </div>
                {{-- </div> --}}

                {{-- <div class="form-group"> --}}
                    <label class="control-label col-md-2" for="termId">@lang('label.TERM') :</label>
                    <div class="col-md-2">
                        <div class="control-label pull-left"> <strong> {{ $activeTermInfo->name }} </strong>
                            {!! Form::hidden('term_id', $activeTermInfo->id, ['id' => 'termId']) !!}
                        </div>
                    </div>
                {{-- </div> --}}



                <div class="row">
                    <div class="col-md-12">
                        <br>
                        <div class="form-group">
                            <label class="control-label col-md-2" for="platoonId">@lang('label.PLATOON') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-3">
                                {!! Form::select('platoon_id', $platoonListArr, isset($request->platoon_id) ? $request->platoon_id :null, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'platoonId',
                                ]) !!}
                            </div>
                        </div>
                        <div id="showRecruit"></div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>



    <script type="text/javascript">
        $(function() {

            $(document).on("change", "#platoonId", function() {

                $('#showRecruit').html('');
                // var subjecId = $("#subjectId").val();
                var batchId = $("#batchId").val();
                var trainingYearId = $("#trainingYearId").val();
                var termId = $("#termId").val();
                var platoonId = $(this).val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('absentRecord/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        platoon_id: platoonId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },


                    success: function(res) {
                        if (res.html != '') {
                            $('#showRecruit').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            $('#showRecruit').html('');
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("keyup", ".absent-days", function() {

                 var recruitId =$(this).data('rect-id');

                 var totalAbsentDays =$(this).val();

                 var perPenaltyWt =$('#perPenaltyWt').val();

                var totalWeight = (totalAbsentDays * perPenaltyWt);


                $("#totalWeight-" + recruitId).val(totalWeight.toFixed(2));
                $("#totalWeightHidden-" + recruitId).val(totalWeight.toFixed(6));

             });

            $(document).on('click', '#submitBtn', function(e) {

                e.preventDefault();
                // var recruitId = $(this).data('id');
                // var recruitId = $('#recruitId-' + $target->recruit_no).val();
                var submitId = $('#submitBtn').val();
                var trainingYearId = $('#trainingYearId').val();
                var batchId = $('#batchId').val();
                var termId = $('#termId').val();
                var platoonId = $('#platoonId').val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                var resultFormData = new FormData($('#submitForm')[0]);
                // if (this.id == 'submitBtn') {
                //     resultFormData.append('submit_for_save', submitId);
                // }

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

                        $.ajax({
                            url: "{{ URL::to('absentRecord/savePenalty') }}",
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

                                toastr.success(res.message,
                                    options);
                                App.unblockUI();

                            $.ajax({
                                url: "{{ URL::to('absentRecord/getRecruit') }}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    batch_id: batchId,
                                    term_id: termId,
                                    platoon_id: platoonId,
                                },
                                beforeSend: function() {
                                    App.blockUI({
                                        boxed: true
                                    });
                                },


                                success: function(res) {
                                    if (res.html != '') {
                                        $('#showRecruit').html(res.html);
                                        $('.js-source-states').select2();
                                    } else {
                                        $('#showRecruit').html('');
                                    }

                                    App.unblockUI();
                                },
                                error: function(jqXhr, ajaxOptions, thrownError) {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                    App.unblockUI();
                                }
                            }); //ajax

                            },
                            error: function(response) {

                                error = response.responseJSON
                                errorHtml = '';

                                $.each(error.message, function(item, value) {
                                    errorHtml += `<li>${value[0]}</li>`
                                })
                                toastr.error(errorHtml, options);
                                App.unblockUI();

                            }


                        });
                    };
                });
            });


            $(document).on('click', '#removeAllMark', function() {
                // recall recruit after assign mark
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var subjectId = $('#subjectId').val();
                var moduleId = $('#moduleId').val();
                var eventId = $("#eventId").val();
                var particularId = $('#particularId').val();
                var platoonId = $('#platoonId').val();
                var tradeId = $('#tradeId').val();


                if (typeof particularId === "undefined") {
                    var particularId = '';
                }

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
                    confirmButtonText: 'Yes, Remove All Marks',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('assessment/removeAllMarks') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            //                        cache: false,
                            //                        contentType: false,
                            //                        processData: false,
                            data: {
                                batch_id: batchId,
                                term_id: termId,
                                module_id: moduleId,
                                subject_id: subjectId,
                                event_id: eventId,
                                particular_id: particularId,
                                platoon_id: platoonId,
                                trade_id: tradeId,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success(res, '@lang('label.MARK_HAS_BEEN_REMOVED')', options);
                                App.unblockUI();

                                if (particularId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                            batch_id: batchId,
                                            term_id: termId,
                                            module_id: moduleId,
                                            subject_id: subjectId,
                                            event_id: eventId,
                                            particular_id: particularId,
                                            platoon_id: platoonId,
                                            trade_id: tradeId,
                                        },
                                        beforeSend: function() {
                                            App.blockUI({
                                                boxed: true
                                            });
                                        },
                                        success: function(res) {
                                            if (res.viewRecruit != '') {
                                                $('#showRecruit').html(res
                                                    .viewRecruit);
                                            } else {
                                                $('#showRecruit').html('');
                                            }
                                            App.unblockUI();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                            thrownError) {
                                            toastr.error(
                                                '@lang('label.SOMETHING_WENT_WRONG')',
                                                'Error', options);
                                            App.unblockUI();
                                        }
                                    }); //ajax
                                }
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                }
                                App.unblockUI();
                            }

                        });
                    };
                });
            });

            $(document).on('click', '#forwrdedStatus', function(e) {
                e.preventDefault();
                var termId = $(this).data('id');
                var batchId = $("#batchId").val();
                var platoonId = $("#platoonId").val();
                $.ajax({
                    url: "{!! URL::to('allInstAssessment/forwrdedStatus') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        platoon_id: platoonId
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

                var eventPartId = $('#eventPartId').val();
                var particularId = $('#particularId').val();
                var status = $('#status').val();
                var unlockMessage = $('#unlockMessage').val();

                // close modal
                $('#unlockForMark-' + eventPartId).modal('toggle');

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                    title: 'Are you sure, you want to unlock request?',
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
                            url: "{{ URL::to('assessment/unlockRequest') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                event_particular_lock_id: eventPartId,
                                particular_id: particularId,
                                status: status,
                                unlock_message: unlockMessage,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {

                                toastr.success(res, res.message, options);

                                // recall recruit after assign mark
                                var batchId = $("#batchId").val();
                                var termId = $("#termId").val();

                                var subjectId = $('#subjectId').val();
                                var moduleId = $('#moduleId').val();
                                var eventId = $("#eventId").val();
                                var particularId = $('#particularId').val();
                                var platoonId = $('#platoonId').val();

                                if (particularId != '0' && platoonId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        data: {
                                            batch_id: batchId,
                                            term_id: termId,
                                            module_id: moduleId,
                                            subject_id: subjectId,
                                            event_id: eventId,
                                            particular_id: particularId,
                                            platoon_id: platoonId,
                                        },
                                        beforeSend: function() {
                                            App.blockUI({
                                                boxed: true
                                            });
                                        },
                                        success: function(res) {
                                            if (res.viewRecruit != '') {
                                                $('#showRecruit').html(res
                                                    .viewRecruit);
                                            } else {
                                                $('#showRecruit').html('');
                                            }

                                            App.unblockUI();
                                        },
                                        error: function(jqXhr, ajaxOptions,
                                            thrownError) {
                                            toastr.error(
                                                '@lang('label.SOMETHING_WENT_WRONG')',
                                                'Error', options);
                                            App.unblockUI();
                                        }
                                    }); //ajax
                                }
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                }

                                App.unblockUI();
                            }
                        }); //ajax
                    };
                });
            });


        });
    </script>

@stop
