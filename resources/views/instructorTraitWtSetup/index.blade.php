@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.INSTR_TRAIT_ASSMT_WT_SETUP')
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
			<div id="showTraitWt"></div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        //get batch
        $(document).on("change", "#trainingYearId", function () {
            var trainingYearId = $("#trainingYearId").val();
            $('#showTraitWt').html('');
            $(".js-source-states").select2();
			var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('instructorTraitWtSetup/getBatch')}}",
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
					if (res.html != '') {
						$('#batchId').html(res.html);
						$(".js-source-states").select2();
					} else {
						 $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
					}
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
					if (jqXhr.status == 404) {
						toastr.error(jqXhr.responseJSON.message, options);
					}else{
						toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
					}
                 App.unblockUI();
                }
            });//ajax
        });

        //get module
        $(document).on("change", "#batchId", function () {
            var batchId = $("#batchId").val();
            $('#showTraitWt').html('');
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
			if(batchId != '0'){
				$.ajax({
					url: "{{ URL::to('instructorTraitWtSetup/getData')}}",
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
						$('#showTraitWt').html(res.html);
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
            
            var fromWt = $("#fromWt").val();
            var toWt = $("#toWt").val();
            var batchId = $("#batchId").val();

           if(!fromWt){
              
            swal({
                title: '',
                text: 'From Wt Value is Required',
                confirmButtonColor: '#DD6B56',
            });
       
            return false;
           }
           if(!toWt){

            swal({
                title: '',
                text: 'To Wt Value is Required',
                confirmButtonColor: '#DD6B56',
            });
            return false;
            }

           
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
                confirmButtonColor: 'green',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('instructorTraitWtSetup/save')}}",
                        type: "POST",
                        datatype: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            from_wt:fromWt,
                            to_wt:toWt,
                            batch_id:batchId,
                        },
                        success: function (res) {
                            toastr.success(res, res.message, options);
							//recall get data
                           
                            // $.ajax({
							// 	url: "{{ URL::to('mutualAssmtWtDistr/getData')}}",
							// 	type: "POST",
							// 	dataType: "json",
							// 	headers: {
							// 		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							// 	},
							// 	data: {
							// 		batch_id: batchId
							// 	},
							// 	beforeSend: function () {
							// 		App.blockUI({boxed: true});
							// 	},
							// 	success: function (res) {
							// 		$('#showMutualAssmt').html(res.html);
							// 		App.unblockUI();
							// 	},
							// 	error: function (jqXhr, ajaxOptions, thrownError) {
							// 		toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
							// 		App.unblockUI();
							// 	}
							// });//ajax
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                           if (jqXhr.status == 401) {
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
