@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.ASSIGN_COY_LEVEL_ASSESSMENT_WT')
                </div>
            </div>
            <div class="portlet-body">
                {!! Form::open([
                    'group' => 'form',
                    'url' => '#',
                    'class' => 'form-horizontal',
                    'id' => 'submitForm',
                ]) !!}
                {!! Form::hidden('module_id', $moduleId, ['id' => 'moduleId']) !!}
                {{-- {!! Form::hidden('batch_id', $activeBatchInfo->id, ['id' => 'batchId']) !!} --}}

                <div class="row">
                    <div class=" col-md-4">
                        <label class=" col-md-6 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR')
                            :</label>
                        <div class="col-md-6 ">
                            <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }}
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-4">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span
                                class="text-danger">
                                *</span></label>
                        <div class="col-md-4">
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
                                @else
                                    {!! Form::select('batch_id', $batchList, null, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batchId',
                                    ]) !!}
                                @endif
                                <!-- check batchInfo -->
                            @endif
                            <!-- check msg -->
                        </div>
                    </div>
                    <div class="form-group" id="showTerm">
                        <div class="form-group col-md-4">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM')
                                :<span class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                @if (!empty($msg))
                                    <!-- check msg -->
                                    <div class="col-md-12">
                                        <p class="text-danger empty-message"><strong>
                                                {!! $msg !!}</strong></p>
                                    </div>
                                @else
                                    @if (!empty($termInfo))
                                        <!-- check batchInfo -->
                                        <div class="control-label pull-left"> <strong>
                                                {{ $termInfo->name }} </strong></div>
                                        {!! Form::hidden('term_id', $termInfo->id, ['id' => 'termId']) !!}
                                        {{-- @else
                                {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states',
                                'id' => 'batchId']) !!} --}}
                                    @endif
                                    <!-- check batchInfo -->
                                @endif
                                <!-- check msg -->
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="showCoyRole"> </div>
                        <div id="showCompany"></div>
                        {{-- <div id="showTrade"></div>
                        <div id="showPlatoon"></div> --}}
                        <div id="showRecruit"></div>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>


    <script type="text/javascript">
        $(function() {


            var batchId = $("#batchId").val();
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
                    url: "{{ URL::to('coyInstAssessment/getCoyRole') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        // subject_id: subjectId,
                        term_id: termId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.coyRoleView != '') {
                            $('#showCoyRole').html(res.coyRoleView);
                            $('.js-source-states').select2();
                        } else {
                            $('#showCoyRole').html('');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            }

            $(document).on("change", "#coyRoleId", function() {
                // $('#showSubject').html('');
                // $('#showCoyRole').html('');
                $('#showCompany').html('');
                // $('#showPlatoon').html('');
                $('#showRecruit').html('');
                // var subjecId = $("#subjectId").val();
                var moduleId = $("#moduleId").val();
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var coyRoleId = $(this).val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('coyInstAssessment/getCompany') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        module_id: moduleId,
                        // subject_id: subjecId,
                        batch_id: batchId,
                        term_id: termId,
                        coy_role_id: coyRoleId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },


                    success: function(res) {
                        if (res.companyView != '') {
                            $('#showCompany').html(res.companyView);
                            $('.js-source-states').select2();
                        } else {
                            $('#showCompany').html('');
                        }

                        // if (res.viewRecruit != '') {
                        //     $('#showRecruit').html(res.viewRecruit);
                        // } else {
                        //     $('#showRecruit').html('');
                        // }
                        // if (res.viewPlatoon != '') {
                        //     $('#showPlatoon').html(res.viewPlatoon);
                        // } else {
                        //     $('#showPlatoon').html('');
                        // }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });



            $(document).on("change", "#companyId", function() {
                // $('#showSubject').html('');
                // $('#showCoyRole').html('');
                // $('#showCompany').html('');
                // $('#showPlatoon').html('');
                $('#showRecruit').html('');
                // var subjecId = $("#subjectId").val();
                var moduleId = $("#moduleId").val();
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var coyRoleId = $("#coyRoleId").val();
                var companyId = $(this).val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('coyInstAssessment/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        module_id: moduleId,
                        // subject_id: subjecId,
                        batch_id: batchId,
                        term_id: termId,
                        coy_role_id: coyRoleId,
                        company_id: companyId,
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

                        // if (res.viewRecruit != '') {
                        //     $('#showRecruit').html(res.viewRecruit);
                        // } else {
                        //     $('#showRecruit').html('');
                        // }
                        // if (res.viewPlatoon != '') {
                        //     $('#showPlatoon').html(res.viewPlatoon);
                        // } else {
                        //     $('#showPlatoon').html('');
                        // }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            // $(document).on("change", ".coy-tier-id", function() {

            //     var batchId = $("#batchId").val();
            //     var termId = $('#termId').val();
            //     var recruitId = $(this).data('rect-id');
            //     var tierId = $('#tierId-' + recruitId).val();
            //     var coyRoleId = $("#coyRoleId").val();
            //     var totalAchievedWeight = $('#achievedWt-' + recruitId).val();


            //     //Convert Weight through AJAX/PHP

            //     $.ajax({
            //         url: "{{ URL::to('coyInstAssessment/calculateWeight') }}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,
            //             term_id: termId,
            //             tier_id: tierId,
            //             coy_role_id: coyRoleId,
            //             total_achieved_weight: totalAchievedWeight,

            //         },
            //         beforeSend: function() {
            //             App.blockUI({
            //                 boxed: true
            //             });
            //         },
            //         success: function(res) {

            //             $('#insrtWeight-' + recruitId).val(parseFloat(res.getInstructorWeight).toFixed(2));
            //             $('#insrtWeight6Digit-' + recruitId).val(res.getInstructorWeight);
            //             $('#totalWeight-' + recruitId).val(parseFloat(res.getTotalWeight).toFixed(2));
            //             $('#totalWeight6Digit-' + recruitId).val(res.getTotalWeight);

            //         },
            //         error: function(jqXhr, ajaxOptions, thrownError) {
            //             if (jqXhr.status == 400) {
            //                 toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
            //                     options);
            //             } else if (jqXhr.status == 401) {
            //                 toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
            //                     options);
            //             } else {
            //                 toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
            //             }

            //             App.unblockUI();
            //         }
            //     }); //ajax
            //     App.unblockUI();
            // });

            $(document).on("keyup", ".instr-wt", function() {

                var recruitId = $(this).data('rect-id');
                var weight = $(this).val();

                var instructorObsnWt = parseFloat(($('#instrObsnWt').text()).slice(1, -
                    1));

                if (weight != '') {
                    $('#tierId-' + recruitId).val('');
                }
                //check for mark not greater than OIC Observation mark
                if (weight > instructorObsnWt) {
                    swal('@lang('label.PUT_A_VALUE_UP_TO')' + ' ' + instructorObsnWt);
                    $('#insrtWeight-' + recruitId).val('');
                    return false;
                }

                //show total weight
                var achievedWt = $('#achievedWt-' + recruitId).val();
                var totalWt = parseFloat(achievedWt) + parseFloat(weight);
                $('#insrtWeight6Digit-' + recruitId).val(parseFloat(weight).toFixed(6));
                $('#totalWeight-' + recruitId).val(totalWt.toFixed(2));
                $('#totalWeight6Digit-' + recruitId).val(totalWt.toFixed(6));
            });

            $(document).on('click', '#saveAsDraft, #submitBtn', function() {
                var saveAsDraftId = $('#saveAsDraft').val();
                var submitId = $('#submitBtn').val();
                var recruitId = $(this).data('id');
                var coyTierId = $('#weight-' + recruitId).val();

                // recall recruit after assign mark
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var subjectId = $('#subjectId').val();
                var moduleId = $('#moduleId').val();
                var coyRoleId = $("#coyRoleId").val();
                var companyId = $("#companyId").val();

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
                    resultFormData.append('submit_to_bnCom', submitId);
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

                        $.ajax({
                            url: "{{ URL::to('coyInstAssessment/markSave') }}",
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
                                var platoonId = $('#platoonId')
                                .val();
                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('coyInstAssessment/getRecruit') }}",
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
                                        // platoon_id: platoonId,
                                        module_id: moduleId,
                                        // subject_id: subjecId,
                                        term_id: termId,
                                        coy_tier_id: coyTierId,
                                        coy_role_id: coyRoleId,
                                        company_id: companyId,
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
                                            '<li>' + value +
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
                                            'mark') {
                                            $('#mark-' +
                                                recruitId
                                                ).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }
                                        if (columnType ==
                                            'remarks_id') {
                                            $('#remarksId-' +
                                                recruitId
                                                ).css({
                                                "border-color": "#DA3F3F"
                                            });
                                        }

                                        i++;
                                    });
                                    $('#mark-' + firstId).focus();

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
                            url: "{{ URL::to('coyInstAssessment/removeAllMarks') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $(
                                    'meta[name="csrf-token"]').attr(
                                    'content')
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
                                toastr.success(res,
                                    '@lang('label.MARK_HAS_BEEN_REMOVED')',
                                    options);
                                App.unblockUI();

                                if (particularId != '0') {
                                    $.ajax({
                                        url: "{{ URL::to('assessment/getRecruit') }}",
                                        type: "POST",
                                        dataType: "json",
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]'
                                                    )
                                                .attr(
                                                    'content'
                                                    )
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
                                        success: function(
                                            res) {
                                            if (res
                                                .viewRecruit !=
                                                '') {
                                                $('#showRecruit')
                                                    .html(
                                                        res
                                                        .viewRecruit
                                                        );
                                            } else {
                                                $('#showRecruit')
                                                    .html(
                                                        ''
                                                        );
                                            }
                                            App
                                        .unblockUI();
                                        },
                                        error: function(
                                            jqXhr,
                                            ajaxOptions,
                                            thrownError
                                            ) {
                                            toastr
                                                .error(
                                                    '@lang('label.SOMETHING_WENT_WRONG')',
                                                    'Error',
                                                    options
                                                    );
                                            App
                                        .unblockUI();
                                        }
                                    }); //ajax
                                }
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
                                        'Error',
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
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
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
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                        options);
                    }
                });
            });


            $(document).on('click', '#unlockReqBtn', function() {


                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var coyRoleId = $("#coyRoleId").val();
                var companyId = $("#companyId").val();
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
                            url: "{{ URL::to('coyInstAssessment/unlockRequest') }}",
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

                                toastr.success(res, res.message,
                                    options);

                                // recall recruit after assign mark

                                var subjectId = $('#subjectId')
                                .val();
                                var moduleId = $('#moduleId').val();

                                $.ajax({
                                    url: "{{ URL::to('coyInstAssessment/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                                'meta[name="csrf-token"]'
                                                )
                                            .attr('content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        term_id: termId,
                                        coy_role_id: coyRoleId,
                                        company_id: companyId,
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
                                        'Error',
                                        options);
                                }

                                App.unblockUI();
                            }
                        }); //ajax
                    };
                });
            });

            function createRange(start, end) {
                let rangeArray = [];
                for (let i = start; i <= end; i++) {
                    rangeArray.push(i);
                }
                return rangeArray;
            }

            $(document).on("keyup", ".rct-position", function() {
                var recruitId = $(this).data('rect-id');
                var positionValue = $(this).val();
                var intValue = parseInt(positionValue);

                // Find the select box that has the same data-rect-id
                var selectBox = $('#tierId-' + recruitId);

                if (intValue <= 0 || intValue > 240 || isNaN(intValue)) {
                    swal('@lang('label.GIVEN_POSITION_IS_OUT_OF_RANGE')');
                    $(this).val('');
                    $('#insrtWeight-' + recruitId).val('');
                    $('#totalWeight-' + recruitId).val('');
                    selectBox.find('option').eq(0).prop('selected', true);
                    return false;
                }

                let tier_one = createRange(1, 40);
                let tier_two = createRange(41, 80);
                let tier_three = createRange(81, 120);
                let tier_four = createRange(121, 160);
                let tier_five = createRange(161, 200);
                let tier_six = createRange(201, 240);

                if (tier_one.includes(intValue)) {
                    selectBox.find('option').eq(1).prop('selected', true);
                    tierId = 1;
                } else if (tier_two.includes(intValue)) {
                    selectBox.find('option').eq(2).prop('selected', true);
                    tierId = 2;
                } else if (tier_three.includes(intValue)) {
                    selectBox.find('option').eq(3).prop('selected', true);
                    tierId = 3;
                } else if (tier_four.includes(intValue)) {
                    selectBox.find('option').eq(4).prop('selected', true);
                    tierId = 4;
                } else if (tier_five.includes(intValue)) {
                    selectBox.find('option').eq(5).prop('selected', true);
                    tierId = 5;
                } else if (tier_six.includes(intValue)) {
                    selectBox.find('option').eq(6).prop('selected', true);
                    tierId = 6;
                }
                updateWeights(recruitId, tierId);
            });

            function updateWeights(recruitId, tierId) {
                var batchId = $("#batchId").val();
                var termId = $('#termId').val();
                var coyRoleId = $("#coyRoleId").val();
                var totalAchievedWeight = $('#achievedWt-' + recruitId).val();

                // Convert Weight through AJAX/PHP
                $.ajax({
                    url: "{{ URL::to('coyInstAssessment/calculateWeight') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        tier_id: tierId,
                        coy_role_id: coyRoleId,
                        total_achieved_weight: totalAchievedWeight
                    },
                    // beforeSend: function() {
                    //     App.blockUI({
                    //         boxed: true
                    //     });
                    // },
                    success: function(res) {
                        $('#insrtWeight-' + recruitId).val(parseFloat(res
                            .getInstructorWeight).toFixed(2));
                        $('#insrtWeight6Digit-' + recruitId).val(res
                            .getInstructorWeight);
                        $('#totalWeight-' + recruitId).val(parseFloat(res
                            .getTotalWeight).toFixed(2));
                        $('#totalWeight6Digit-' + recruitId).val(res
                            .getTotalWeight);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading, options);
                        } else {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        }

                        // App.unblockUI();
                    },
                    // complete: function() {
                    //     App.unblockUI();
                    // }
                });
            }

        });
    </script>

@stop
