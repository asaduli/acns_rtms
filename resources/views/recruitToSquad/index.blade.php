@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_TO_SQUAD')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                            <div class="col-md-8">
                                <div class="control-label pull-left"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                            </div>

                            <div class="col-md-4">
                                <div class="col-md-offset-1 col-md-3 clone-recruit-btn" style="display: none">
                                    <button class='label label-primary tooltips' href="#modalCloneRecruit" id="cloneRecruit"
                                        data-toggle="modal" title="@lang('label.CLONE_THIS_TERM')">@lang('label.CLONE') </button>
                                </div>
                            </div>

                        </div>



                        <div class="form-group">
                            <label class="control-label col-md-4" for="squadId">@lang('label.SQUAD') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('squad_id', $squadList, Request::get('squad_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'squadId',
                                ]) !!}
                            </div>
                        </div>


                        <!-- Modal start: Clone Recruit to term -->
                        <div class="modal fade" id="modalCloneRecruit" tabindex="-1" role="basic" aria-hidden="true">
                            <div id="showClonedRecruit"></div>
                        </div>
                        <!-- Modal end : Clone Recruit to term-->


                        <!--get module data-->
                        <div id="showRecruit"></div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {

            $(document).on("change", "#batchId", function() {
                var batchId = $("#batchId").val();
                $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#showRecruit').html('');
                $('.js-source-states').select2();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitToSquad/getTerm') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                        $('#termId').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#termId", function() {
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();

                $('.clone-recruit-btn').show();

                if (termId == 0) {
                    $('.clone-recruit-btn').hide();
                }

                $('#showRecruit').html('');
                $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                if (batchId != '0' && termId != '0') {
                    $.ajax({
                        url: "{{ URL::to('recruitToSquad/getSquad') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            term_id: termId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            $('#squadId').html(res.html);
                            $('.js-source-states').select2();
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax
                } //if
            });


            <?php if (!empty($request->squad_id)) { ?>
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            var squadId = $("#squadId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && termId != '0' && squadId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToSquad/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        squad_id: squadId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            } //if
            <?php } ?>

            $(document).on("change", " #squadId", function() {
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var squadId = $("#squadId").val();

                if (squadId == 0) {
                    $('.clone-recruit-btn').show();
                } else {
                    $('.clone-recruit-btn').hide();
                }
                $('#showRecruit').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                if (batchId != '0' && termId != '0' && squadId != '0') {
                    $.ajax({
                        url: "{{ URL::to('recruitToSquad/getRecruit') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            term_id: termId,
                            squad_id: squadId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            $('#showRecruit').html(res.html);
                            $('.tooltips').tooltip();
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax
                } //if
            });



            //form submit
            $(document).on('click', '.button-submit', function(e) {
                e.preventDefault();

                var oTable = $('#dataTable').dataTable();
                var x = oTable.$('input,select,textarea').serializeArray();
                $.each(x, function(i, field) {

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
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('recruitToSquad/saveRecruitToSquad') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(res) {

                                toastr.success(res, '@lang('label.RECRUIT_HAS_BEEN_ASSIGNED_TO_SQUAD')', options);

                                var batchId = $("#batchId").val();
                                var termId = $("#termId").val();
                                var squadId = $("#squadId").val();
                                location = "recruitToSquad?batch_id=" + batchId +
                                    "&term_id=" + termId + "&squad_id=" + squadId;
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] +
                                            '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                }
                                App.unblockUI();
                            }

                        });
                    }
                });
            });



            $(document).on('click', '.clone-button-submit', function(e) {

                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var squadId = $("#squadId").val();

                var termIdFrom = $("#termIdFrom").val();
                var termIdTo = $("#termIdTo").val();

                e.preventDefault();

                var oTable = $('#dataTable').dataTable();
                var x = oTable.$('input,select,textarea').serializeArray();
                $.each(x, function(i, field) {

                    $("#submitForm").append(
                        $('<input>')
                        .attr('type', 'hidden')
                        .attr('name', field.name)
                        .val(field.value));
                });

                var form_data = new FormData($('#submitForm')[0]);
                form_data.append("from_term_id", termIdFrom);
                form_data.append("to_term_id", termIdTo);


                // console.log(form_data);
                // return false;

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
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('recruitToSquad/cloneRecruitToTerm') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(res) {

                                toastr.success(res, '@lang('label.RECRUIT_HAS_BEEN_ASSIGNED_TO_SQUAD')', options);

                                var batchId = $("#batchId").val();
                                var termId = $("#termId").val();
                                var squadId = $("#squadId").val();
                                location = "recruitToSquad?batch_id=" + batchId +
                                    "&term_id=" + termId + "&squad_id=" + squadId;
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] +
                                            '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                }
                                App.unblockUI();
                            }

                        });
                    }
                });
            });



            $(document).on('click', '#assingedRecruit', function(e) {
                e.preventDefault();
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var squadId = $("#squadId").val();
                $.ajax({
                    url: "{!! URL::to('recruitToSquad/assignedRecruit') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        squad_id: squadId,
                    },
                    success: function(res) {
                        $('#showAssigendRecruit').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    }
                });
            });


            $(document).on('click', '#cloneRecruit', function(e) {
                e.preventDefault();
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var squadId = $("#squadId").val();
                $.ajax({
                    url: "{!! URL::to('recruitToSquad/cloneRecruit') !!}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        squad_id: squadId,
                    },
                    success: function(res) {
                        $('#showClonedRecruit').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                    }
                });
            });

        });
    </script>
@stop
