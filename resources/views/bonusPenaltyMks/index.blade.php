@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BONUS_PENALTY_MKS')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}

                <div class="row">
                    <div class=" col-md-4">
                        <label class=" col-md-6 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-6 ">
                            <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-4">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger">
                                *</span></label>
                        <div class="col-md-4">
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
                    <div class="form-group" id="showTerm">
                        <div class="form-group col-md-4">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                @if (!empty($msg))
                                    <!-- check msg -->
                                    <div class="col-md-12">
                                        <p class="text-danger empty-message"><strong> {!! $msg !!}</strong></p>
                                    </div>
                                @else
                                    @if (!empty($termInfo))
                                        <!-- check batchInfo -->
                                        <div class="control-label pull-left"> <strong> {{ $termInfo->name }} </strong></div>
                                        {!! Form::hidden('term_id', $termInfo->id, ['id' => 'termId']) !!}
                                    @endif
                                    <!-- check batchInfo -->
                                @endif
                                <!-- check msg -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5 col-md-offset-1">
                        <div id="showCompany">
                            @if(!empty($companyList))
                            <div class="form-group">
                                <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('company_id', $companyList, null, ['class' => 'form-control js-source-states', 'id' => 'companyId']) !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div id="showPlatoon">
                            @if(!empty($platoonList))
                            <div class="form-group">
                                <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :</label>
                                <div class="col-md-8">
                                    {!! Form::select('platoon_id', $platoonList, null, ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}
                                </div>
                            </div>
                            @endif
                        </div>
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
            var companyId = $('#companyId').val();
            var platoonId = $('#platoonId').val();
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
                    url: "{{ URL::to('bonusPenaltyMks/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        company_id: companyId,
                        platoon_id: platoonId,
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

           

            $(document).on("change", "#platoonId, #companyId", function() {
                $('#showRecruit').html('');
                var batchId = $("#batchId").val();
                var companyId = $('#companyId').val();
                var platoonId = $('#platoonId').val();
                var termId = $('#termId').val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('bonusPenaltyMks/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        company_id: companyId,
                        platoon_id: platoonId,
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

            $(document).on("keyup", ".bonus", function() {

                var recruitId = $(this).data('rect-id');
                var bonusWeight = parseFloat($(this).val());
                var penaltyWeight = parseFloat($('#penaltyWt-' + recruitId).val())
                var achievedWeight = parseFloat($('#comdtAchievedWt-' + recruitId).val());


                var addlweight = 0.000000;

                if (!isNaN(bonusWeight) && !isNaN(penaltyWeight)) {
                    addlweight = bonusWeight - penaltyWeight;
                } else if (isNaN(bonusWeight) && !isNaN(penaltyWeight)) {
                    addlweight = 0.000000 - penaltyWeight;
                } else if (isNaN(penaltyWeight) && !isNaN(bonusWeight)) {
                    addlweight = bonusWeight - 0.000000;
                }

                var termTotal = achievedWeight + addlweight;

                $('#bonusWtSixDigit-' + recruitId).val(bonusWeight.toFixed(6));
                $('#addlWt-' + recruitId).val(addlweight.toFixed(2));
                $('#addlWtSixDigit-' + recruitId).val(addlweight.toFixed(6));
                $('#termTotalWt-' + recruitId).val(termTotal.toFixed(2));
                $('#termTotalWtSixDigit-' + recruitId).val(termTotal.toFixed(6));

            });
            $(document).on("keyup", ".penalty", function() {

                var recruitId = $(this).data('rect-id');
                var penaltyWeight = parseFloat($(this).val());
                var bonusWeight = parseFloat($('#bonusWt-' + recruitId).val())
                var achievedWeight = parseFloat($('#comdtAchievedWt-' + recruitId).val());


                var addlweight = 0.000000;

                if (!isNaN(penaltyWeight) && !isNaN(bonusWeight)) {
                    addlweight = bonusWeight - penaltyWeight;
                } else if (isNaN(bonusWeight) && !isNaN(penaltyWeight)) {
                    addlweight = 0.000000 - penaltyWeight;

                } else if (isNaN(penaltyWeight) && !isNaN(bonusWeight)) {
                    addlweight = bonusWeight - 0.000000;

                }

                var termTotal = achievedWeight + addlweight;


                $('#penaltyWtSixDigit-' + recruitId).val(penaltyWeight.toFixed(6));
                $('#addlWt-' + recruitId).val(addlweight.toFixed(2));
                $('#addlWtSixDigit-' + recruitId).val(addlweight.toFixed(6));
                $('#termTotalWt-' + recruitId).val(termTotal.toFixed(2));
                $('#termTotalWtSixDigit-' + recruitId).val(termTotal.toFixed(6));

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
                    resultFormData.append('submit_to_oic', submitId);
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
                            url: "{{ URL::to('bonusPenaltyMks/save') }}",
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

                                var batchId = $("#batchId").val();
                                var platoonId = $('#platoonId').val();
                                var termId = $('#termId').val();
                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('bonusPenaltyMks/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        platoon_id: platoonId,
                                        term_id: termId,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        $('#showRecruit').html(res.html);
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
                                App.unblockUI();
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

            $(document).on('click', '#forwrdedStatus', function(e) {
                e.preventDefault();
                var termId = $(this).data('id');
                var batchId = $("#batchId").val();
                var platoonId = $("#platoonId").val();
                $.ajax({
                    url: "{!! URL::to('bonusPenaltyMks/forwrdedStatus') !!}",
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
                            url: "{{ URL::to('bonusPenaltyMks/unlockRequest') }}",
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
                                // recall recruit after assign mark

                                var batchId = $("#batchId").val();
                                var platoonId = $('#platoonId').val();
                                var termId = $('#termId').val();

                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('bonusPenaltyMks/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        platoon_id: platoonId,
                                        term_id: termId,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        $('#showRecruit').html(res.html);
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
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')',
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
                var platoonId = $("#platoonId").val();
                e.preventDefault();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{!! URL::to('bonusPenaltyMks/bonusPenaltyDetails') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                        platoon_id: platoonId
                    },
                    success: function(res) {
                        $("#dataModal").modal();
                        $("#bonusPenaltyDetails").html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    }
                });
            });
        });
    </script>
@stop
