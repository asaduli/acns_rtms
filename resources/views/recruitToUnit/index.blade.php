@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.ASSIGN_POSTED_UNIT')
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
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id') ??$activeBatchInfo->id,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="unitId">@lang('label.UNIT') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('unit_id', $unitList, Request::get('unit_id'),  ['class' => 'form-control js-source-states', 'id' => 'unitId']) !!}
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

        $(document).on("change", ".student-check", function () {
           // if($(this).is(':checked')){
                $('.button-submit').prop('disabled',false);
           // }

        });

        $(document).on("change", " #batchId", function () {
            $('#showRecruit').html('');
        });

<?php if (!empty($request->batch_id) && !empty($request->unit_id)) { ?>
            var batchId = $("#batchId").val();
            var unitId = $("#unitId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && unitId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToUnit/getRecruit')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        unit_id: unitId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        App.unblockUI();
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();

                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                        App.unblockUI();
                    }
                });//ajax
            }
            ;//IF
<?php } ?>

        $(document).on("change", "#batchId,#unitId", function () {
            var batchId = $("#batchId").val();
            var unitId = $("#unitId").val();
            $('#showRecruit').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if (batchId != '0' && unitId != '0') {
                $.ajax({
                    url: "{{ URL::to('recruitToUnit/getRecruit')}}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        unit_id: unitId,
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        App.unblockUI();
                        $('#showRecruit').html(res.html);
                        $('.tooltips').tooltip();

                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {

                            if (jqXhr.status == 401) {
                                var errors = jqXhr.responseJSON.message;
                                toastr.error(errors, jqXhr.responseJSON.heading, options);
                            } else {
                                toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                            }
                            App.unblockUI();
                        }
                });//ajax
            }
            ;//IF
        });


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
                        url: "{{URL::to('recruitToUnit/saveRecruitToUnit')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.RECRUIT_HAS_BEEN_ASSIGNED_TO_UNIT")', options);

                            var batchId = $("#batchId").val();
                            var unitId = $("#unitId").val();
                            location = "recruitToUnit?batch_id=" + batchId + "&unit_id=" + unitId;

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
            var unitId = $("#unitId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{!! URL::to('recruitToUnit/assignedRecruit') !!}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    unit_id: unitId,
                },
                success: function (res) {
                    $('#showAssigendRecruit').html(res.html);
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });
        });
    });
</script>
@stop
