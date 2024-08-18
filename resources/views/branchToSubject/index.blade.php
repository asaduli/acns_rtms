@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BRANCH_TO_SUBJECT')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{ csrf_field() }}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                            <div class="col-md-8">
                                <div class="control-label pull-left"> <strong> {{$activeTrainingYearInfo->name}} </strong></div>
                                {!! Form::hidden('training_year_id',$activeTrainingYearInfo->id) !!}
                            </div>
                        </div>
    
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                <div id="showBatch" >
                                    {!! Form::select('batch_id', $batchList, null,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                                    <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                                </div>
                            </div>
                        </div>
    
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="showBranchToSubject">
                           
                        
                        
                        </div>

                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>

    </div>
    <script type="text/javascript">
        $(function() {
           
             //get Branch & Branch Oic
             $(document).on("change", "#batchId", function() {
                var trainingYearId = $("#trainingYearId").val();
                var batchId = $("#batchId").val();
                if (batchId === '0') {
                    $('#showBranchToSubject').html('');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('branchToSubject/getSubject') }}",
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
                        $('#showBranchToSubject').html(res.html);
                        $('.tooltips').tooltip();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error(jqXhr.responseJSON.message, '',options);
                        $('#showBranchToSubject').html('');
                        App.unblockUI();
                
                    }
                }); //ajax
            });
            $(document).on('click', '.button-submit', function(e) {
                e.preventDefault();
                var formData = new FormData($('#submitForm')[0]);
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
                            url: "{{ URL::to('branchToSubject/saveSubject') }}",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: formData,

                            success: function(res) {
                                toastr.success(res, '@lang('label.SUBJECT_HAS_BEEN_ASSIGNED_TO_CELL')', options);
                                // var batchId = $("#batchId").val();
                                // var termId = $("#termId").val();
                                // if (termId == '0') {
                                //     $('#showSquad').html('');
                                //     return false;
                                // }
                                var options = {
                                    closeButton: true,
                                    debug: false,
                                    positionClass: "toast-bottom-right",
                                    onclick: null
                                };

                                // reload the page
                                setTimeout(function() {
                                    location.reload();
                                }, 500);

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
