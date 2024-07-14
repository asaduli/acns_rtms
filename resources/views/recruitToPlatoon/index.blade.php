@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_TO_PLATOON')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeTrainingYearInfo->name}} </strong></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'),  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.TERM') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('term_id', $termList, Request::get('term_id'),  ['class' => 'form-control js-source-states', 'id' => 'termId']) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('platoon_id', $platoonList, Request::get('platoon_id'),  ['class' => 'form-control js-source-states', 'id' => 'platoonId']) !!}
                        </div>
                    </div>
                    <!--get module data-->
                    <div id="showRecruit"></div>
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
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            $('#showRecruit').html('');
            $('.js-source-states').select2();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('recruitToPlatoon/getTerm')}}",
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
                    $('#termId').html(res.html);
                    $('.js-source-states').select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on("change", "#termId", function () {
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            $('#showRecruit').html('');
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && termId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToPlatoon/getPlatoon')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#platoonId').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }//if
        });


<?php if (!empty($request->platoon_id)) { ?>
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            var platoonId = $("#platoonId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && termId != '0' && platoonId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToPlatoon/getRecruit')}}",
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
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }//if
<?php } ?>

        $(document).on("change", " #platoonId", function () {
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            var platoonId = $("#platoonId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && termId != '0' && platoonId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToPlatoon/getRecruit')}}",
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
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }//if
        });



//form submit
        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();

            var oTable = $('#dataTable').dataTable();
            var x = oTable.$('input,select,textarea').serializeArray();
            $.each(x, function (i, field) {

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
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('recruitToPlatoon/saveRecruitToPlatoon')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {

                            toastr.success(res, '@lang("label.RECRUIT_HAS_BEEN_ASSIGNED_TO_PLATOON")', options);

                            var batchId = $("#batchId").val();
                            var termId = $("#termId").val();
                            var platoonId = $("#platoonId").val();
                            location = "recruitToPlatoon?batch_id=" + batchId + "&term_id=" + termId + "&platoon_id=" + platoonId;
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value[0] + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else {
                                toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            }
                            App.unblockUI();
                        }

                    });
                }
            });
        });

        $(document).on('click', '#assingedRecruit', function (e) {
            e.preventDefault();
            var batchId = $("#batchId").val();
            var termId = $("#termId").val();
            var platoonId = $("#platoonId").val();
            $.ajax({
                url: "{!! URL::to('recruitToPlatoon/assignedRecruit') !!}",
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
                success: function (res) {
                    $('#showAssigendRecruit').html(res.html);
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                }
            });
        });
    });
</script>
@stop