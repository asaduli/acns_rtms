@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.CHARACTER_ASSESSMENT')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{-- {!! Form::hidden('module_id', $moduleId, ['id' => 'moduleId']) !!} --}}
                {!! Form::hidden('batch_id', $activeBatchInfo->id, ['id' => 'batchId']) !!}
                {{-- {{ Form::hidden('term_id', $activeTermInfo->id, ['id' => 'termId']) }} --}}


                <div class="row margin-bottom-10 ">
                    <div class=" col-md-4">
                        <label class=" col-md-4 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-6">
                            <div class=" text-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-3">
                        <label class="col-md-4 text-right" for="batchId">@lang('label.BATCH') :</label>
                        <div class="col-md-6">
                            <div class="text-left"> <strong> {{ $activeBatchInfo->name }}
                                </strong></div>
                        </div>
                    </div>
                    <div class="form-group col-md-5">
                        @if (Auth::user()->group_id == '6')
                            <label class="control-label col-md-4" for="roleId">@lang('label.ROLE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-6">
                                {!! Form::select('role_id', $characterAssessmentList, null, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'roleId',
                                ]) !!}
                            </div>
                        @elseif(Auth::user()->group_id == '7')
                            @if (!empty($characterRoleId))
                                {!! Form::hidden('role_id', $characterRoleId->id, ['id' => 'roleId']) !!}
                                <label class="control-label col-md-4" for="">@lang('label.ROLE') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $characterRoleId->name }}
                                        </strong>
                                    </div>
                                </div>
                            @else
                                <div class='label  label-danger col-md-offset-4 '>@lang('label.CHARACTER_ASSESSMENT_ROLE_IS_NOT_ASSIGNED') </div>
                            @endif
                        @endif
                    </div>



                </div>
                <div class="row">
                    <div class="col-md-4 " id="showBattery"></div>
                    <div class="col-md-4" id="showSquad"></div>
                </div>
                <div id="showRecruit"></div>
                <div class="row">
                        <div id="setMksModal" class="modal fade bs-modal-lg" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-md">
                                <div class="modal-content">
                                    <div class="modal-header clone-modal-header">
                                        {{-- <button type="button" class="btn btn-sm   pull-right tooltips"
                                        data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')"><i class="fa fa-close color-blue"></i></button> --}}
                                    <h3 class="modal-title text-center">
                                        @lang('label.EVENT_ASSESSMENT')
                                    </h3>
                                </div>
                                <div class="modal-body">

                                    <div class="row">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 text-right"
                                                for="markModal">@lang('label.SET_A_MARK') :<span class="text-danger">
                                                    *</span></label>
                                            <div class="col-md-4">
                                                {!! Form::text('mark_modal', null, ['class' => 'form-control integer-decimal-only ', 'id' => 'markModal']) !!}
                                                <span class="text-danger" id="mrkErrorMsg"></span><br />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row margin-top-10">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 text-right"
                                                for="chestNo">@lang('label.CHEST_NO'): <span class="text-danger">
                                                    *</span></label>
                                            <div class="col-md-8">
                                                <!--<div class="input-icon right">-->
                                                {{-- <i class="fa fa-warning tooltips" data-original-title="@lang('label.FORMAT_SUPPORT')"></i> --}}
                                                {!! Form::text('chest_no', Request::get('recruit_no'), [
                                                    'class' => 'form-control',
                                                    'placeholder' => 'Enter Chest No',
                                                    'autocomplete' => 'off',
                                                    'id' => 'chestNo',
                                                ]) !!}

                                                <!--FOR VALIDATION-->
                                                {{-- @if (Request::get('recruit_no'))
                                                {!! Form::hidden('recruit_No',1, ['id'=>'recruitNoCheck']) !!}
                                                @else
                                                {!! Form::hidden('recruit_No',null, ['id'=>'recruitNoCheck']) !!}
                                                @endif --}}
                                                <span class="text-danger" id="chestErrorMsg"></span><br />
                                                <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span>
                                                <!--END OF VALIDATION-->
                                                <!--</div>-->
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" col-md-offset-2 text-center col-md-8 margin-top-20">
                                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20"
                                            id="setMarkBtn">
                                            @lang('label.SET_MKS')
                                        </button>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal"
                                        class="btn bg-red-thunderbird bg-font-red-thunderbird tooltips"
                                        title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>

    <script type="text/javascript">
        let innerHtml = null;

        $(function() {

            var roleId = $("#roleId").val();

            //when branch oic has no role
            if (!roleId) {
                return false;
            }

            if (roleId != 0) {

                var batchId = $("#batchId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('characterAssessmentMarking/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        role_id: roleId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#showRecruit').html(res.html);

                        }
                        if (res.battery_view != '') {
                            $('#showBattery').html(res.battery_view);
                        }
                        if (res.squad_view != '') {
                            $('#showSquad').html(res.squad_view);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax

            }
            $(document).on('change', '#roleId', function() {

                var batchId = $("#batchId").val();
                var characterRoleId = $(this).val();
                if (characterRoleId != '0') {
                    $('#showRecruit').html('');
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                    $.ajax({
                        url: "{{ URL::to('characterAssessmentMarking/getRecruit') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            role_id: characterRoleId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.html != '') {
                                $('#showRecruit').html(res.html);

                            }
                            if (res.battery_view != '') {
                                $('#showBattery').html(res.battery_view);
                            }
                            if (res.squad_view != '') {
                                $('#showSquad').html(res.squad_view);
                            }
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {

                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax
                }


            });

            $(document).on("change", "#squadId , #batteryId", function() {

                $('#showRecruit').html('');
                var batchId = $("#batchId").val();
                var roleId = $('#roleId').val();
                var batteryId = $('#batteryId').val();
                var squadId = $('#squadId').val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('characterAssessmentMarking/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        battery_id: batteryId,
                        squad_id: squadId,
                        role_id: roleId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#showRecruit').html(res.html);
                        }
                        if (squadId == '0') {
                            if (res.squad_view != '') {
                                $('#showSquad').html(res.squad_view);
                            }
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("blur", ".mark", function() {

                var recruitId = $(this).data('rect-id');
                var achivedMark = parseFloat($('#achievedMark-' + recruitId).val()) ?? 0;



                var achivedWeightSixDigit = parseFloat($('#achievedWt-' + recruitId).val()) ?? 0;
                var mark = parseFloat($('#characterMark-' + recruitId).val());
                var markLimit = parseFloat($('#characterMarkLimit').val());
                var weightLimit = parseFloat($('#characterWeightLimit').val());

                var weight6Val = $('#weight_6-' + recruitId).val();



                if (mark > markLimit) {
                    // swal('@lang('label.PUT_A_VALUE_UP_TO')' + ' ' + markLimit, function(){ $('#characterMark-' + recruitId).focus();});
                    swal({
                        title: '@lang('label.PUT_A_VALUE_UP_TO')' + ' ' + markLimit,
                        type: 'warning',
                        // timer: 2500,
                        showConfirmButton: false,
                    });

                    $('#characterMark-' + recruitId).val('');
                    $('#weight6-' + recruitId).val('');
                    $('#weight_2-' + recruitId).val('');
                    return false;
                } else if (mark == "" && weight6Val == "") {
                    return false;
                }
                //  else if (mark == "" && !weight6Val) {
                //     alert(weight6Val);
                //     $('#weight_2-' + recruitId).val('');
                //     $('#weight_6-' + recruitId).val('');
                //     return false;
                // }


                var totalMark = 0;
                var totalWeight = 0;

                var calculateWeight = (weightLimit * mark) / markLimit;


                if (!isNaN(calculateWeight)) {

                    totalMark = mark + achivedMark;
                    totalWeight = achivedWeightSixDigit + calculateWeight;

                    $('#Weight-' + recruitId).val(calculateWeight.toFixed(2));
                    $('#weight-six-digit-' + recruitId).val(calculateWeight.toFixed(6));
                    $('#totalMark-' + recruitId).val(totalMark.toFixed(2));
                    $('#totalWeight-' + recruitId).val(totalWeight.toFixed(2));
                    $('#totalWeightSixDigit-' + recruitId).val(totalWeight.toFixed(6));
                }
            });

            $(document).on('click', '#saveAsDraft, #submitBtn', function() {
                var saveAsDraftId = $('#saveAsDraft').val();
                var submitId = $('#submitBtn').val();

                // recall recruit after assign mark
                var batchId = $("#batchId").val();
                var squadId = $('#squadId').val();
                var batchId = $("#batchId").val();
                var characterRoleId = $('#roleId').val();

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
                    resultFormData.append('submit_to_si', submitId);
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
                            url: "{{ URL::to('characterAssessmentMarking/markSave') }}",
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
                                if (res.save_as_draft == '1') {
                                    toastr.success(res, '@lang('label.MARK_HAS_BEEN_SAVED_AS_DRAFT')',
                                        options);
                                } else {
                                    toastr.success(res, res.message, options);
                                }

                                App.unblockUI();

                                //  get recruit data after save data
                                // $.ajax({
                                //     url: "{{ URL::to('characterAssessmentMarking/getRecruit') }}",
                                //     type: "POST",
                                //     dataType: "json",
                                //     headers: {
                                //         'X-CSRF-TOKEN': $(
                                //                 'meta[name="csrf-token"]')
                                //             .attr('content')
                                //     },
                                //     data: {
                                //         batch_id: batchId,
                                //         role_id: characterRoleId,

                                //     },
                                //     beforeSend: function() {
                                //         App.blockUI({
                                //             boxed: true
                                //         });
                                //     },
                                //     success: function(res) {
                                //         if (res.html != '') {
                                //             $('#showRecruit').html(res .html);
                                //         } else {
                                //             $('#showRecruit').html('');
                                //         }
                                //         App.unblockUI();
                                //     },
                                //     error: function(jqXhr, ajaxOptions,
                                //         thrownError) {
                                //         toastr.error(
                                //             '@lang('label.SOMETHING_WENT_WRONG')',
                                //             'Error', options);
                                //         App.unblockUI();
                                //     }
                                // }); //ajax

                                $('#roleId').trigger('change');

                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    var i = 0;
                                    var firstId = 0
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value + '</li>';
                                        console.log(key + ' = ' + value);

                                        var keyArr = key.split('.');
                                        // var columnType = keyArr[0];
                                        var recruitId = keyArr[1];

                                        firstId = (i == 0) ? recruitId :
                                            firstId;


                                        $('#characterMark-' + recruitId).css({
                                            "border-color": "#DA3F3F"
                                        });


                                        i++;
                                    });
                                    $('#characterMark-' + firstId).focus();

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
                var termId = $(this).data('id');
                var batchId = $("#batchId").val();
                $.ajax({
                    url: "{!! URL::to('characterAssessmentMarking/forwardedStatus') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                    },
                    success: function(res) {
                        $('#showCharAssessmentStatus').html(res.html);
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
                            url: "{{ URL::to('characterAssessmentMarking/unlockRequest') }}",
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
                                var roleId = $('#roleId').val();
                                var batteryId = $('#batteryId').val();
                                var squadId = $('#squadId').val();


                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };
                                $.ajax({
                                    url: "{{ URL::to('characterAssessmentMarking/getRecruit') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        role_id: roleId,
                                        battery_id: batteryId,
                                        squad_id: squadId,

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
                                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')',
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

            $(document).on('click', '#punishmentModal', function(e) {
                e.preventDefault();
                var Id = $(this).data('id');
                // alert(Id);
                $.ajax({
                    url: "{!! URL::to('characterAssessmentMarking/getPunishmentInfo') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        rct_id: Id,
                    },
                    success: function(res) {
                        $('#showPunishment').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    }
                });
            });

            // $(document).on('keydown', function(event) {

            //     var code = event.keyCode || event.which;
            //     if (code == '9') {
            //         console.log('Tab pressed');
            //         // event.preventDefault();

            //         var currentElement=$(document.activeElement);
            //         var nextElement = currentElement.next();

            //           if(nextElement){
            //             nextElement.focus();
            //           }



            //     }

            // });
            $(document).on('submit','#submitForm',function(event){event.preventDefault();});
        })
    </script>

@stop
