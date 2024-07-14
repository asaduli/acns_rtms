@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.TERM_SCHEDULING')
            </div>
        </div>
        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            {{csrf_field()}}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-8">
                            <div class="control-label pull-left"> <strong> {{$activeTrainingYear->name}} </strong>
                                {!! Form::hidden('training_year_id', $activeTrainingYear->id,['id'=>'trainingYearId']) !!}
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div>
                    <div id="batchSchedule">

                    </div>
                </div>
            </div>

            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-bottom-right",
            onclick: null,
        };

        //function for no of weeks
        $(document).on('change', '.term-date', function () {
            var termId = $(this).data("term-id");
            var initialDate = new Date($('#initialDate-' + termId).val());
            var terminationDate = new Date($('#terminationDate-' + termId).val());
            if (terminationDate < initialDate) {
                alert('Termination Date must be greater than InitialDate ');
                $('#terminationDate-' + termId).val('');
                $('noOfWeeks-' + termId).val('');
                return false;
            }

            var weeks = Math.ceil((terminationDate - initialDate) / (24 * 3600 * 1000 * 7));

            if (isNaN(weeks)) {
                var weeks = '';
            }
            $("#noOfWeeks-" + termId).val(weeks);
        });


        //'check all' change
        $(document).on('change', '#checkAll', function () {
            if (this.checked) {
                $(".initial-date").prop('disabled', false);
                $(".termination-date").prop('disabled', false);
                $(".number_of_week").prop('disabled', false);
                $('.term').prop('checked', $(this).prop('checked')); //change all 'checkbox' checked status
            } else {
                $(".initial-date").prop('disabled', true);
                $(".termination-date").prop('disabled', true);
                $(".number_of_week").prop('disabled', true);
                $(".term").removeAttr('checked');
                $(".term-date").prop('disabled', true).val('');
                $(".number_of_week ").prop('disabled', true).val('');

            }
        });

        $(document).on('change', '.term', function () {
            var termId = $(this).data('term-id');
            if (this.checked == false) { //if this item is unchecked
                $("#initialDate-" + termId).prop('disabled', true).val('');
                $("#terminationDate-" + termId).prop('disabled', true).val('');
                $("#noOfWeeks-" + termId).prop('disabled', true).val(' ');
                $('#checkAll')[0].checked = false; //change 'check all' checked status to false
            } else {
                $("#initialDate-" + termId).prop('disabled', false);
                $("#terminationDate-" + termId).prop('disabled', false);
                $("#noOfWeeks-" + termId).prop('disabled', false);
                $('#checkAll')[0].checked = true;
            }
            //check 'check all' if all checkbox items are checked

            if ($('.term:checked').length == $('.term').length) {
                $('#checkAll')[0].checked = true;
                ; //change 'check all' checked status to true
            }
        });

        $(document).on('click', '#buttonSubmit', function (e) {
            e.preventDefault();
            var form_data = new FormData($('#submitForm')[0]);
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('termToBatch/saveBatch')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, 'Term has been scheduled with Batch', options);
                            //App.blockUI({ boxed: false });
                            //setTimeout(location.reload.bind(location), 1000);

                            var trainingYearId = $("#trainingYearId").val();
                            var batchId = $("#batchId").val();
                            if (batchId == '0' || trainingYearId == '0') {
                                $('#batchSchedule').html('');
                                return false;
                            }
                            $.ajax({
                                url: "{{URL::to('termToBatch/batchSchedule')}}",
                                type: "POST",
                                datatype: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    training_year_id: trainingYearId,
                                    batch_id: batchId,

                                },
                                beforeSend: function () {
                                    App.blockUI({boxed: true});
                                },
                                success: function (res) {
                                    $("#batchSchedule").html(res.html);
                                    $(".previnfo").html('');
                                    $('.tooltips').tooltip();
                                    App.unblockUI();
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {
                                    // error
                                }
                            });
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
                                //toastr.error(jqXhr.responseJSON.message, '', options);
                                var errors = jqXhr.responseJSON.message;
                                var errorsHtml = '';
                                if (typeof (errors) === 'object') {
                                    $.each(errors, function (key, value) {
                                        errorsHtml += '<li>' + value + '</li>';
                                    });
                                    toastr.error(errorsHtml, '', options);
                                } else {
                                    toastr.error(jqXhr.responseJSON.message, '', options);
                                }
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }
            });
        });

        $(document).on('change', '#batchId', function () {
            var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            if (batchId == '0' || trainingYearId == '0') {
                $('#batchSchedule').html('');
                return false;
            }
            $.ajax({
                url: "{{URL::to('termToBatch/batchSchedule')}}",
                type: "POST",
                datatype: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                    batch_id: batchId,

                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $("#batchSchedule").html(res.html);
                    $(".previnfo").html('');
                    $('.tooltips').tooltip();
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
    });
</script>
@stop