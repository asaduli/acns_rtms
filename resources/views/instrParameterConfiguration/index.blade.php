@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.INSTR_PARAMETER_CONFIGURATION')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                            <div class="col-md-8">
                                <div class="control-label pull-left"> <strong> {{ $activeTrainingYear->name }} </strong>
                                    {!! Form::hidden('training_year_id', $activeTrainingYear->id, ['id' => 'trainingYearId']) !!}
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                <div id="showBatch">
                                    {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                                    <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="parameterTypeId">@lang('label.PARAMETER_TYPE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                <div id="showType">
                                    {!! Form::select('type_id', $typeList, null, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'parameterTypeId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('type_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <!--get Platoon data-->
                        <div id="showParameter"></div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {
            //get module
            $(document).on("change", "#batchId", function() {
                var trainingYearId = $("#trainingYearId").val();
                var batchId = $("#batchId").val();

                if (batchId === '0') {
                    $('#showParameter').html('');
                    return false;
                }
                $.ajax({
                    url: "{{ URL::to('instructor-parameter-configuration/getParameterType') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        training_year_id: trainingYearId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#showType').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        //                    App.unblockUI();
                    }
                }); //ajax
                App.unblockUI();
            });
            $(document).on("change", "#parameterTypeId", function() {
                var batchId = $("#batchId").val();
                var typeId = $(this).val();

                if (batchId === '0') {
                    $('#showParameter').html('');
                    return false;
                }
                $.ajax({
                    url: "{{ URL::to('instructor-parameter-configuration/getParameters') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        type_id: typeId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#showParameter').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        //                    App.unblockUI();
                    }
                }); //ajax
                App.unblockUI();
            });

            $(document).on('click', '.button-submit', function(e) {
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
                    text:'After Saving This, data from Instr Wt Distribution will be deleted !!!',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('instructor-parameter-configuration/saveParameters') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(res) {
                                toastr.success(res,'Instructor Parameter Configuration has been saved', options);
                                var typeId = $("#parameterTypeId").val();
                                var batchId = $("#batchId").val();
                                $.ajax({
                                    url: "{{ URL::to('instructor-parameter-configuration/getParameters') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $(
                                            'meta[name="csrf-token"]').attr(
                                            'content')
                                    },
                                    data: {
                                        batch_id: batchId,
                                        type_id: typeId,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        $('#showParameter').html(res.html);
                                        $('.tooltips').tooltip();
                                        $(".js-source-states").select2();
                                        App.unblockUI();
                                    },
                                    error: function(jqXhr, ajaxOptions,
                                        thrownError) {
                                        //                    App.unblockUI();
                                    }
                                }); //ajax


                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                } else {
                                    toastr.error('Error', 'Something went wrong',
                                        options);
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
