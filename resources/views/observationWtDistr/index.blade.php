@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.OBSERVATION_WT_DISTR')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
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
                            {!! Form::select('batch_id', $batchList, null,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                        </div>
                    </div>
                </div>
            </div>
			<div id="showModule"></div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
		
        //get module
        $(document).on("change", "#batchId", function () {
            var batchId = $("#batchId").val();
            $('#showModule').html('');
			$('#showObsnWt').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
			if(batchId != '0'){
				$.ajax({
					url: "{{ URL::to('observationWtDistr/getData')}}",
					type: "POST",
					dataType: "json",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						batch_id: batchId
					},
					beforeSend: function () {
						App.blockUI({boxed: true});
					},
					success: function (res) {
						$('#showModule').html(res.html);
						App.unblockUI();
					},
					error: function (jqXhr, ajaxOptions, thrownError) {
						toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
						App.unblockUI();
					}
				});//ajax
			}//if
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
                        url: "{{URL::to('observationWtDistr/save')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.OBSERVATION_MKS_AND_WT_DISTR_SUCCESSFULLY")', options);
							//recall get data
                            $('#batchId').trigger('change');
                         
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
           var batchId = $("#batchId").val();
           var moduleId =$('#moduleId').val();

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
                        url: "{{ URL::to('observationWtDistr/remove')}}",
						type: "POST",
						dataType: "json",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						data: {
							batch_id: batchId,
                            module_id: moduleId,
						},
						beforeSend: function () {
							App.blockUI({boxed: true});
						},
						success: function (res) {
							toastr.success('@lang("label.OBSERVATION_MKS_AND_WT_HAS_BEEN_REMOVED")', options);
							//recall gat data

                            $('#batchId').trigger('change');
						},
						error: function (jqXhr, ajaxOptions, thrownError) {
							if(jqXhr.status == 404){
								toastr.error(jqXhr.responseJSON.message, options);
							}else if(jqXhr.status == 401){
								toastr.error(jqXhr.responseJSON.message, options);
							}else{
							toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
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