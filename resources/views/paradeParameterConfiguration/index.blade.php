@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.PARADE_PARAMETER_CONFIGURATION')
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
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div id="showConfiguration"></div>
                </div>
            </div>

            {!! Form::close() !!}
        </div>
    </div>

</div>
<script type="text/javascript">
    $(function () {
        $(document).on("change", "#trainingYearId", function () {
            var trainingYearId = $("#trainingYearId").val();
            $('#batchId').val('0');
            $('#moduleId').val('0');
            $('#showSubject').html('');
            $('#totalWt').html('');
            $(".js-source-states").select2();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('subjectWtDistr/getBatch')}}",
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
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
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
        });

        $(document).on("change", "#batchId", function () {
            // var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            $('#showConfiguration').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: `{{ URL::to('paradeParameterConfiguration/getConfiguration?batch_id=${batchId}')}}`,
                type: "GET",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                // data: {
                //     batch_id: batchId,
                //     training_year_id: trainingYearId
                // },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showConfiguration').html(res.html);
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
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });

        // $(document).on('click', '.button-submit', function (e) {
        //     e.preventDefault();
        //     var form_data = new FormData($('#submitForm')[0]);

        //     var options = {
        //         closeButton: true,
        //         debug: false,
        //         positionClass: "toast-bottom-right",
        //         onclick: null
        //     };
        //     swal({
        //         title: 'Are you sure?',
        //         type: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#DD6B55',
        //         confirmButtonText: 'Yes, Save',
        //         cancelButtonText: 'No, Cancel',
        //         closeOnConfirm: true,
        //         closeOnCancel: true
        //     }, function (isConfirm) {
        //         if (isConfirm) {
        //             var options = {
        //                 closeButton: true,
        //                 debug: false,
        //                 positionClass: "toast-bottom-right",
        //                 onclick: null
        //             };
        //             $.ajax({
        //                 url: "{{URL::to('subjectWtDistr/saveSubject')}}",
        //                 type: "POST",
        //                 datatype: 'json',
        //                 cache: false,
        //                 contentType: false,
        //                 processData: false,
        //                 data: form_data,
        //                 success: function (res) {
        //                     toastr.success(res, '@lang("label.SUBJECT_WT_DISTR_SUCCESSFULLY")', options);
        //                     var trainingYearId = $("#trainingYearId").val();
        //                     var batchId = $("#batchId").val();
        //                     var moduleId = $("#moduleId").val();
        //                     if (moduleId == '0') {
        //                         $('#showSubject').html('');
        //                         $('#totalWt').html('');
        //                         return false;
        //                     }

        //                     $.ajax({
        //                         url: "{{ URL::to('subjectWtDistr/getSubject')}}",
        //                         type: "POST",
        //                         dataType: "json",
        //                         headers: {
        //                             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //                         },
        //                         data: {
        //                             batch_id: batchId,
        //                             training_year_id: trainingYearId,
        //                             module_id: moduleId
        //                         },
        //                         beforeSend: function () {
        //                             App.blockUI({boxed: true});
        //                         },
        //                         success: function (res) {
        //                             $('#showSubject').html(res.html);
        //                             $('#totalWt').html(res.moduleWt);
        //                             $('.tooltips').tooltip();
        //                             $(".js-source-states").select2();
        //                             App.unblockUI();
        //                         },
        //                         error: function (jqXhr, ajaxOptions, thrownError) {
        //                             if (jqXhr.status == 400) {
        //                                 var errorsHtml = '';
        //                                 var errors = jqXhr.responseJSON.message;
        //                                 $.each(errors, function (key, value) {
        //                                     errorsHtml += '<li>' + value[0] + '</li>';
        //                                 });
        //                                 toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
        //                             } else if (jqXhr.status == 401) {
        //                                 toastr.error(jqXhr.responseJSON.message, '', options);
        //                             } else {
        //                                 toastr.error('Error', 'Something went wrong', options);
        //                             }
        //                             App.unblockUI();
        //                         }
        //                     });//ajax
        //                 },
        //                 error: function (jqXhr, ajaxOptions, thrownError) {
        //                     if (jqXhr.status == 400) {
        //                         var errorsHtml = '';
        //                         var errors = jqXhr.responseJSON.message;
        //                         $.each(errors, function (key, value) {
        //                             errorsHtml += '<li>' + value + '</li>';
        //                         });
        //                         toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
        //                     } else if (jqXhr.status == 401) {
        //                         toastr.error(jqXhr.responseJSON.message, '', options);
        //                     } else {
        //                         toastr.error('Error', 'Something went wrong', options);
        //                     }
        //                     App.unblockUI();
        //                 }
        //             });
        //         }

        //     });

        // });

        $(document).on('click', '.button-submit', function(e) {
            e.preventDefault();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            // var oTable = $('#dataTable').dataTable();
            // var x = oTable.$('input,select,textarea').serializeArray();
            // $.each(x, function(i, field) {
            //     $("#submitForm").append(
            //             $('<input>')
            //             .attr('type', 'hidden')
            //             .attr('name', field.name)
            //             .val(field.value));

            // });

            var form_data = new FormData($('#submitForm')[0]);

            swal({
                title: 'Are you sure?',

                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('paradeParameterConfiguration/saveConfiguration') }}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function(res) {
                            toastr.success(res, "@lang('label.CONFIGURATION_SUCCESS')", options);
                            $("#batchId").trigger("change");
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
                            } else if (jqXhr.status == 422) {
                                var errors = jqXhr.responseJSON.message;
                                var errorsHtml = '';

                                if (typeof(jqXhr.responseJSON) === 'object') {
                                    $.each(jqXhr.responseJSON.errors, function(key, value) {
                                        errorsHtml += '<li>' + value +
                                            '</li>';
                                    });
                                    toastr.error(errorsHtml, '', options);
                                } else {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                }
                            } else if (jqXhr.status == 401) {
                                var errors = jqXhr.responseJSON.message;
                                var errorsHtml = '';

                                if (typeof(errors) === 'object') {
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value +
                                            '</li>';
                                    });
                                    toastr.error(errorsHtml, '', options);
                                } else {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                }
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


        // $(document).on('click', '#removeBtn', function (e) {
        //     e.preventDefault();
        //     var form_data = new FormData($('#submitForm')[0]);

        //     var options = {
        //         closeButton: true,
        //         debug: false,
        //         positionClass: "toast-bottom-right",
        //         onclick: null
        //     };
        //     swal({
        //         title: 'Are you sure?',
        //         text: 'You want to remove?',
        //         type: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#DD6B55',
        //         confirmButtonText: 'Yes, Remove',
        //         cancelButtonText: 'No, Cancel',
        //         closeOnConfirm: true,
        //         closeOnCancel: true
        //     }, function (isConfirm) {
        //         if (isConfirm) {
        //             var options = {
        //                 closeButton: true,
        //                 debug: false,
        //                 positionClass: "toast-bottom-right",
        //                 onclick: null
        //             };
        //             $.ajax({
        //                 url: "{{URL::to('subjectWtDistr/removeWt')}}",
        //                 type: "POST",
        //                 datatype: 'json',
        //                 cache: false,
        //                 contentType: false,
        //                 processData: false,
        //                 data: form_data,
        //                 success: function (res) {
        //                     toastr.success(res, '@lang("label.SUBJECT_WT_HAS_BEEN_REMOVED")', options);
        //                     var trainingYearId = $("#trainingYearId").val();
        //                     var batchId = $("#batchId").val();
        //                     var moduleId = $("#moduleId").val();
        //                     if (moduleId == '0') {
        //                         $('#showSubject').html('');
        //                         $('#totalWt').html('');
        //                         return false;
        //                     }

        //                     $.ajax({
        //                         url: "{{ URL::to('subjectWtDistr/getSubject')}}",
        //                         type: "POST",
        //                         dataType: "json",
        //                         headers: {
        //                             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //                         },
        //                         data: {
        //                             batch_id: batchId,
        //                             training_year_id: trainingYearId,
        //                             module_id: moduleId
        //                         },
        //                         beforeSend: function () {
        //                             App.blockUI({boxed: true});
        //                         },
        //                         success: function (res) {
        //                             $('#showSubject').html(res.html);
        //                             $('#totalWt').html(res.moduleWt);
        //                             $('.tooltips').tooltip();
        //                             $(".js-source-states").select2();
        //                             App.unblockUI();
        //                         },
        //                         error: function (jqXhr, ajaxOptions, thrownError) {
        //                             if (jqXhr.status == 400) {
        //                                 var errorsHtml = '';
        //                                 var errors = jqXhr.responseJSON.message;
        //                                 $.each(errors, function (key, value) {
        //                                     errorsHtml += '<li>' + value[0] + '</li>';
        //                                 });
        //                                 toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
        //                             } else if (jqXhr.status == 401) {
        //                                 toastr.error(jqXhr.responseJSON.message, '', options);
        //                             } else {
        //                                 toastr.error('Error', 'Something went wrong', options);
        //                             }
        //                             App.unblockUI();
        //                         }
        //                     });//ajax
        //                 },
        //                 error: function (jqXhr, ajaxOptions, thrownError) {
        //                     if (jqXhr.status == 400) {
        //                         var errorsHtml = '';
        //                         var errors = jqXhr.responseJSON.message;
        //                         $.each(errors, function (key, value) {
        //                             errorsHtml += '<li>' + value + '</li>';
        //                         });
        //                         toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
        //                     } else if (jqXhr.status == 401) {
        //                         toastr.error(jqXhr.responseJSON.message, '', options);
        //                     } else {
        //                         toastr.error('Error', 'Something went wrong', options);
        //                     }
        //                     App.unblockUI();
        //                 }
        //             });
        //         }

        //     });

        // });
    });
</script>
@stop
