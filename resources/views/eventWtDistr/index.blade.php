@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.EVENT_WT_DISTR')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4" id="preTerm">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' => 'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, null,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-4" for="moduleId">@lang('label.MODULE') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('module_id', $moduleList, null,  ['class' => 'form-control js-source-states', 'id' => 'moduleId']) !!}
                            <span class="text-danger">{{ $errors->first('module_id') }}</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('subject_id', $subjectList, null,  ['class' => 'form-control js-source-states', 'id' => 'subjectId']) !!}
                            <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                            <div id="totalWt" class="text-danger"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="showEvent"></div>
            <!--            <div id="data">
                        </div>-->
            {!! Form::close() !!}
        </div>
    </div>

</div>
<script type="text/javascript">
    $(function () {

        //training year
        //get batch
        $(document).on("change", "#trainingYearId", function () {
            var trainingYearId = $("#trainingYearId").val();
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#moduleId').html('<option value="0">@lang("label.SELECT_MODULE_OPT")</option>');
            $('#subjectId').html('<option value="0">@lang("label.SELECT_SUBJECT_OPT")</option>');
            $('#showEvent').html('');
            $('#totalWt').html('');
            $(".js-source-states").select2();
            $.ajax({
                url: "{{ URL::to('eventWtDistr/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#batchId').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                }
            });//ajax
        });

        //get module
        $(document).on("change", "#batchId", function () {
            var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            $('#moduleId').html('<option value="0">@lang("label.SELECT_MODULE_OPT")</option>');
            $('#subjectId').html('<option value="0">@lang("label.SELECT_SUBJECT_OPT")</option>');
            $('#showEvent').html('');
            $('#totalWt').html('');
            $(".js-source-states").select2();
            $.ajax({
                url: "{{ URL::to('eventWtDistr/getModule')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    training_year_id: trainingYearId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#moduleId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                }
            });//ajax
        });

        //get subject
        $(document).on("change", "#moduleId", function () {
            var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            var moduleId = $("#moduleId").val();
            $('#subjectId').html('<option value="0">@lang("label.SELECT_SUBJECT_OPT")</option>');
            $('#showEvent').html('');
            $('#totalWt').html('');
            $(".js-source-states").select2();
            $.ajax({
                url: "{{ URL::to('eventWtDistr/getSubject')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    training_year_id: trainingYearId,
                    module_id: moduleId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#subjectId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                }
            });//ajax
        });

		//get event
        $(document).on("change", "#subjectId", function () {
            var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            var moduleId = $("#moduleId").val();
            var subjectId = $("#subjectId").val();

            if (subjectId == '0') {
                $('#showEvent').html('');
                return false;
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('eventWtDistr/getEvent')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    training_year_id: trainingYearId,
                    module_id: moduleId,
                    subject_id: subjectId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showEvent').html(res.html);
                    $('#totalWt').html(res.subjectWt);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    }else if(jqXhr.status == 402){
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } 
                    else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();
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
                        url: "{{URL::to('eventWtDistr/saveEvent')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.EVENT_MKS_AND_WT_DISTR_SUCCESSFULLY")', options);
                            var trainingYearId = $("#trainingYearId").val();
                            var batchId = $("#batchId").val();
                            var moduleId = $("#moduleId").val();
                            var subjectId = $("#subjectId").val();
                            if (batchId === '0') {
                                $('#showCenter').html('');
                                return false;
                            }
                            $.ajax({
                                url: "{{ URL::to('eventWtDistr/getEvent')}}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    batch_id: batchId,
                                    training_year_id: trainingYearId,
                                    module_id: moduleId,
                                    subject_id: subjectId,
                                },
                                beforeSend: function () {
                                    App.blockUI({boxed: true});
                                },
                                success: function (res) {
                                    $('#showEvent').html(res.html);
                                    $('.tooltips').tooltip();
                                    $(".js-source-states").select2();
                                    App.unblockUI();
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {
                                    if (jqXhr.status == 400) {
                                        var errorsHtml = '';
                                        var errors = jqXhr.responseJSON.message;
                                        $.each(errors, function (key, value) {
                                            errorsHtml += '<li>' + value + '</li>';
                                        });
                                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                                    } else if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message, '', options);
                                    } else {
                                        toastr.error('Error', 'Something went wrong', options);
                                    }
                                    App.unblockUI();
                                }
                            });//ajax
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });

        $(document).on('click', '#removeBtn', function (e) {
            e.preventDefault();
            var form_data = new FormData($('#submitForm')[0]);

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                text: 'You want to remove?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('eventWtDistr/removeWt')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.EVENT_WT_HAS_BEEN_REMOVED")', options);
                            var trainingYearId = $("#trainingYearId").val();
                            var batchId = $("#batchId").val();
                            var moduleId = $("#moduleId").val();
                            var subjectId = $("#subjectId").val();
                            if (batchId === '0') {
                                $('#showCenter').html('');
                                return false;
                            }
                            $.ajax({
                                url: "{{ URL::to('eventWtDistr/getEvent')}}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    batch_id: batchId,
                                    training_year_id: trainingYearId,
                                    module_id: moduleId,
                                    subject_id: subjectId,
                                },
                                beforeSend: function () {
                                    App.blockUI({boxed: true});
                                },
                                success: function (res) {
                                    $('#showEvent').html(res.html);
                                    $('.tooltips').tooltip();
                                    $(".js-source-states").select2();
                                    App.unblockUI();
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {
                                    if (jqXhr.status == 400) {
                                        var errorsHtml = '';
                                        var errors = jqXhr.responseJSON.message;
                                        $.each(errors, function (key, value) {
                                            errorsHtml += '<li>' + value + '</li>';
                                        });
                                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                                    } else if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message, '', options);
                                    } 
                                     else if (jqXhr.status == 402) {
                                        toastr.error(jqXhr.responseJSON.message, '', options);
                                        setTimeout(() => {
                                            location.reload()
                                            
                                        }, 1500);
                                    } 
                                    else {
                                        toastr.error('Error', 'Something went wrong', options);
                                    }
                                    App.unblockUI();
                                }
                            });//ajax
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function (key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });
    });
</script>
@stop