@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.UNLOCK_REQUEST')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :</label>
                        <div class="col-md-4">
                            {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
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
    $(function () {
        $(document).on("change", "#batchId", function () {
            $('#showUnlockRequest').html('');
            var batchId = $(this).val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('unlockObsnMark/getBnComdUnlockReq')}}",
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
                    if (res.html != '') {
                        $('#showUnlockRequest').html(res.html);
                    } else {
                        $('#showUnlockRequest').html('');
                        toastr.error('@lang("label.UNLOCK_REQUEST_NOT_AVAILABLE_HERE")', 'Error', options);
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on("click", "#unlock", function () {
			var id = $('#id').val();
			var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
			swal({
                title: 'Are you sure?',
				text: "*** If you unlock this request Bonus Penalty marks ,Comdt Observation marks and Dy Comdt observation marks will be removed permanently!!!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff0011',
                confirmButtonText: 'Yes, unlock it',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
				if (isConfirm) {
					$.ajax({
						url: "{{ URL::to('unlockObsnMark/bnComdUnlock')}}",
						type: "POST",
						dataType: "json",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						data: {
							id: id
						},
						beforeSend: function () {
						   App.blockUI({boxed: true});
						},
						success: function (res) {
							toastr.success('@lang("label.REQUEST_HAS_BEEN_UNLOCKED")', options);
							setTimeout(function () {
								location.reload();
							}, 1000)
							App.unblockUI();
						},
						error: function (jqXhr, ajaxOptions, thrownError) {
							if (jqXhr.status == 404) {
								toastr.error(jqXhr.responseJSON.message, options);
								setTimeout(function () {
								location.reload();
							}, 1000)
							}else if(jqXhr.status == 400){
								toastr.error(jqXhr.responseJSON.message, options);
							}else{
								toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
							}
						   App.unblockUI();
						}
					});//ajax
				};//if
			});//is confirm
		});

		$(document).on("click", "#deny", function () {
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
            }, function (isConfirm) {
				if (isConfirm) {
					$.ajax({
						url: "{{ URL::to('unlockObsnMark/bnComdDeny')}}",
						type: "POST",
						dataType: "json",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						data: {
							id: id
						},
						beforeSend: function () {
						   App.blockUI({boxed: true});
						},
						success: function (res) {
							toastr.success('@lang("label.REQUEST_HAS_BEEN_DENIED")', options);
							setTimeout(function () {
								location.reload();
							}, 1000)
							App.unblockUI();
						},
						error: function (jqXhr, ajaxOptions, thrownError) {
							if (jqXhr.status == 404) {
								toastr.error(jqXhr.responseJSON.message, options);
								setTimeout(function () {
									location.reload();
								}, 1000)
							}else{
								toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
							}
						   App.unblockUI();
						}
					});//ajax
				};//if
			});//is confirm
		});
    });
</script>
@stop
