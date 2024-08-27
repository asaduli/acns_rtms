@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.UNLOCK_REQUEST_OBSN_MKS')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="observerId">@lang('label.OBSERVER') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-4">
                                {!! Form::select('observer_id', $observerList, null, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'observerId',
                                ]) !!}
                            </div>
                        </div>
                        <!--get Request data-->
                        <div id="showUnlockRequest"></div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $(document).on("change", "#observerId", function() {
                $('#showUnlockRequest').html('');
                var batchId = $("#batchId").val();
                var observerId = $(this).val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                if (batchId == 0) {
                    toastr.error('@lang('label.PLEASE_SELECT_BATCH')', 'Error', options);
                }
                if (observerId == 0) {
                    toastr.error('@lang('label.PLEASE_SELECT_OBSERVER')', 'Error', options);
                }
                $.ajax({
                    url: "{{ URL::to('unlockObsnMark/getUnlockReqObsn') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        observer_id: observerId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#showUnlockRequest').html(res.html);
                        } else {
                            $('#showUnlockRequest').html('');
                            toastr.error('@lang('label.UNLOCK_REQUEST_NOT_AVAILABLE_HERE')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("click", "#unlock", function() {
                var id = $('#id').val();
                var batchId = $('#batch_id').val();
                var observerId = $('#observer_id').val();

                var msg = '*** If you unlock this request Obsn marks will be editable!';
                var nextObserver = '';
                if ((observerId == 1) || (observerId == 2)) {
                    if (observerId == 1) {
                        var nextObserver = 'SI';
                    } else if (observerId == 2) {
                        var nextObserver = 'CI';
                    }
                    var msg = '*** If you unlock this request, ' + nextObserver +
                        ' observation marks will be delete permanently!';
                }
                // console.log(batchId + '/' + observerId);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                    title: 'Are you sure?',
                    text: msg,
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ff0011',
                    confirmButtonText: 'Yes, unlock it',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('unlockObsnMark/unlockObsn') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: id,
                                batch_id: batchId,
                                observer_id: observerId,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success('@lang('label.REQUEST_HAS_BEEN_UNLOCKED')', options);
                                // Trigger the get unlock request AJAX call after successful response
                                $('#observerId').trigger('change');
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 404) {
                                    toastr.error(jqXhr.responseJSON.message, options);
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000)
                                } else if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, options);
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                }
                                App.unblockUI();
                            }
                        }); //ajax
                    }; //if
                }); //is confirm
            });

            $(document).on("click", "#deny", function() {
                var id = $('#id').val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                    title: 'Are you sure?',
                    text: "You will not be able to recover this data!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, deny it',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('unlockObsnMark/denyObsn') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: id
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success('@lang('label.REQUEST_HAS_BEEN_DENIED')', options);
                                // Trigger the get unlock request AJAX call after successful response
                                $('#observerId').trigger('change');
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 404) {
                                    toastr.error(jqXhr.responseJSON.message, options);
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000)
                                } else {
                                    toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                        options);
                                }
                                App.unblockUI();
                            }
                        }); //ajax
                    }; //if
                }); //is confirm
            });
        });
    </script>
@stop
