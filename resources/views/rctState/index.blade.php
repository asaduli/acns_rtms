@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RCT_STATE')
            </div>
        </div>
        <div class="portlet-body">
            {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-5" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                            <div class="col-md-7">
                                <div class="control-label pull-left"> <strong> {{ $activeTrainingYear->name }} </strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- if pl Cmdr assigned one Recruit Batch , Recruit batch fixed. other wise Recruit batch show dropdown-->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :</label>
                            <div class="col-md-8">
                                <!-- if no active recruit batch , show an error message -->
                                {{-- @if (!empty($msg)) <!-- check msg -->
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
                                @endif --}}
                                <!-- check msg -->
                                <div class="control-label pull-left"> <strong> {{ $activeBatch->name }} </strong></div>
                                {!! Form::hidden('batch_id', $activeBatch->id, ['id' => 'batchId']) !!}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.TERM') :</label>
                            <div class="col-md-8">
                                <!-- if no active recruit batch , show an error message -->
                                {{-- @if (!empty($msg)) <!-- check msg -->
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
                                @endif --}}
                                <!-- check msg -->
                                <div class="control-label pull-left"> <strong> {{ $activeTerm->name }} </strong></div>
                                {!! Form::hidden('term_id', $activeTerm->id, ['id' => 'termId']) !!}
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-5" for="stateDate">@lang('label.DATE_OF_STATE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-7">
                                <div class="input-group date datepicker" data-date-start-date=""
                                    data-date-end-date="{!! date('Y-m-d') !!}" style="z-index: 9978 !important;">
                                    {!! Form::text('state_date', date('Y-m-d'), [
                                        'id' => 'stateDate',
                                        'class' => 'form-control',
                                        'placeholder' => 'yyyy-mm-dd',
                                        'readonly' => '',
                                    ]) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="stateDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('state_date') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('platoon_id', $platoonListArr, null, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'platoonId',
                                ]) !!}
                            </div>
                        </div>
                    </div>

                    <div id="showRecruit" class="rct-state">
                    </div>

                </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function() {

        $(document).on("change", "#stateDate", function() {
            $('#showRecruit').html('');
            $('#platoonId').val('0').trigger('change');
        });

        $(document).on("change", "#platoonId", function() {
            if($("#platoonId").val() == '0'){
                $('#showRecruit').html('');
                return false;
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            var batchId = $("#batchId").val();
            var stateDate = $("#stateDate").val();
            var platoonId = $("#platoonId").val();
            // if (batchId == '0') {
            //     toastr.error('@lang('label.NO_RECRUIT_BATCH_FOUND')', 'Error', options);
            //     return false;
            // } else {
            // } //else
            $.ajax({
                url: "{{ URL::to('rctState/getRecruitState') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    state_date: stateDate,
                    platoon_id: platoonId,
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#showRecruit').html(res.html);
                    // if (res.errorMsg != '') {
                    //     toastr.error(res.errorMsg, 'Error', options);
                    // } else {
                    //     if (res.html != '') {

                    //     } else {
                    //         $('#showRecruit').html('');
                    //         toastr.error('@lang('label.NO_RECRUIT_FOUND')', 'Error', options);
                    //     }
                    // }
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

            var oTable = $('#dataTable').dataTable();
            var x = oTable.$('input,select,textarea').serializeArray();

            var formData = new FormData();
            formData.append('batch_id', $('input[name="batch_id"]').val())
            formData.append('term_id', $('input[name="term_id"]').val())
            formData.append('state_date', $('input[name="state_date"]').val())
            formData.append('platoon_id', $('select[name="platoon_id"]').val())

            $.each(x, function(i, field) {
                formData.append(field.name, field.value);
            });


            if (this.id == 'saveAsDraft') {
                formData.append('save_as_draft', saveAsDraftId);
            } else if (this.id == 'submitBtn') {
                formData.append('lock', submitId);
            }

            swal({
                title: 'Are you sure?',
                text: 'Parade state of all recruits of this platoon will be submitted!',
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
                        url: "{{ URL::to('rctState/stateSave') }}",
                        type: "POST",
                        datatype: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: formData,
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.save_as_draft == 1) {
                                toastr.success(res, res.message, options);
                            } else if(res.save_as_draft == 0) {
                                toastr.success(res, res.message, options);
                            }else{
                                toastr.success(res, res.message, options);
                            }

                            // recall recruit
                            var batchId = $("#batchId").val();
                            var stateDate = $("#stateDate").val();
                            var platoonId = $("#platoonId").val();
                            $.ajax({
                                url: "{{ URL::to('rctState/getRecruitState') }}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    batch_id: batchId,
                                    state_date: stateDate,
                                    platoon_id: platoonId,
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
                                error: function(jqXhr, ajaxOptions, thrownError) {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                    App.unblockUI();
                                }
                            }); //ajax
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    });
                };
            });
        });

        $(document).on('click', '#unlockReqBtn', function() {

            var batchId = $("#batchId").val();
            var platoonId = $("#platoonId").val();
            var stateDate = $("#stateDate").val();
            var unlockMessage = $('#unlockMessage').val();

            // close modal
            $('#unlockReqModal').modal('toggle');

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

                        url: "{{ URL::to('rctState/unlockRequest') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            platoon_id: platoonId,
                            state_date: stateDate,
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
                            var stateDate = $("#stateDate").val();
                            var platoonId = $("#platoonId").val();

                            $.ajax({
                                url: "{{ URL::to('rctState/getRecruitState') }}",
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
                                    state_date: stateDate,
                                },
                                beforeSend: function() {
                                    App.blockUI({
                                        boxed: true
                                    });
                                },
                                success: function(res) {
                                    if (res.html != '') {
                                        $('#showRecruit').html(res
                                        .html);
                                    } else {
                                        $('#showRecruit').html('');
                                    }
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
