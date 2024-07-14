@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.BONUS_PENALTY_WT_DISTR')
                </div>
            </div>

            <div class="portlet-body">
                {!! Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']) !!}
                {{ csrf_field() }}
                {!! Form::hidden('batch_id', $activeBatchInfo->id,['id' => 'batchId']) !!}
                <div class="row margin-bottom-10">
                    <div class=" col-md-6">
                        <label class=" col-md-8 text-right" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                        <div class="col-md-2 ">
                            <div class=" text-right"> <strong> {{ $activeTrainingYearInfo->name }} </strong>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-6">
                        <label class="col-md-2 text-left" for="batchId">@lang('label.BATCH') :</label>
                        <div class="col-md-8">
                            <div class="text-left" > <strong> {{ $activeBatchInfo->name }}
                                </strong></div>
                        </div>
                    </div>

                </div>
                @if (empty($msg))
                <div class="col-md-10">
                    <div class="pull-right">
                        <button class="btn green-jungle " id="removeBtn" type="button">
                            <i class="fa fa-trash"></i> @lang('label.REMOVE_MARK')
                        </button>
                    </div>
                </div>
            @endif
                {{-- <label for="" class=""><h5><i class="fa fa-arrows-alt " ></i><strong>@lang('label.BONUS_WT') : </strong></h5></label> --}}
                <div class="row no-margin">
                    <div class="col-md-8 col-md-offset-2 ">

                        <table class="table table-bordered table-hover" id="dataTable">
                            <thead>
                                <tr>
                                    <th class=" vcenter bg-default text-center" colspan="4">@lang('label.BONUS_WT_SETUP')</th>
                                </tr>
                                <tr>
                                    <th class="vcenter col-md-8 text-center ">@lang('label.BONUS_CATEGORY')</th>

                                    <th class="vcenter  col-md-2 text-center ">@lang('label.WT')</th>

                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td class="vcenter text-center ">@lang('label.FIRST_PLACE_IN_COMPETITION') </td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('first_place_wt',!empty($prevDataArr->first_place_bonus) ? Helper::numberFormat($prevDataArr->first_place_bonus) :null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only module-wt text-center']) !!}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="vcenter text-center ">@lang('label.PARTICIPATION_IN_COMPETITION') </td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('participation_wt',!empty($prevDataArr->participation_bonus) ? Helper::numberFormat($prevDataArr->participation_bonus) : null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only text-center ']) !!}
                                        </div>
                                    </td>
                                </tr>


                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <label for="" class=""><h5><i class="fa fa-arrows-alt " ></i><strong>@lang('label.PENALTY_WT') : </strong></h5></label> --}}
                <div class="row no-margin">
                    <div class="col-md-8 col-md-offset-2 ">

                        <table class="table table-bordered table-hover" id="dataTable">
                            <thead>
                                <tr>
                                    <th class=" vcenter bg-default text-center" colspan="4">@lang('label.PENALTY_WT_SETUP')</th>
                                </tr>
                                <tr>
                                    <th class="vcenter col-md-8 text-center ">@lang('label.PENALTY_CATEGORY')</th>

                                    <th class="vcenter  col-md-2 text-center ">@lang('label.WT')</th>

                                </tr>
                            </thead>
                            <tbody>
                                {{-- @if (!$targetArr->isEmpty())
                                @foreach($targetArr as $target) --}}
                                <tr>
                                    <td class="vcenter text-center "> @lang('label.ABSENT_IN_CLASS') (@lang('label.PER_DAY')) </td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('absent_wt',!empty($prevDataArr->absent_penalty) ? Helper::numberFormat($prevDataArr->absent_penalty) : null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only module-wt text-center']) !!}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="vcenter text-center ">@lang('label.IMPRISONMENT') (@lang('label.PER_DAY'))</td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('imprisonment_wt',!empty($prevDataArr->imprisonment_penalty) ? Helper::numberFormat($prevDataArr->imprisonment_penalty) : null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only text-center ']) !!}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="vcenter text-center ">@lang('label.CHARACTER_WARNING') (@lang('label.PER_INCIDENT'))</td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('character_warning_wt',!empty($prevDataArr->character_warning_penalty) ? Helper::numberFormat($prevDataArr->character_warning_penalty) : null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only text-center ']) !!}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="vcenter text-center ">@lang('label.EXTRA_DRILL') (@lang('label.PER_DAY'))</td>

                                    <td class="vcenter ">
                                        <div class="">
                                            {!! Form::text('extra_drill_wt',!empty($prevDataArr->extra_drill_penalty) ? Helper::numberFormat($prevDataArr->extra_drill_penalty) : null, ['id'=> 'wt-','class' => 'form-control integer-decimal-only text-center ']) !!}
                                        </div>
                                    </td>
                                </tr>


                            </tbody>
                        </table>
                        @if (empty($msg))
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-5 col-md-5">
                                    <button class="btn btn-circle green button-submit" type="button" id="buttonSubmit">
                                        <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                    </button>
                                    <a href="{{ URL::to('bonusPenaltyWtDistr') }}"
                                        class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script type="text/javascript">
     $(function() {

        $(document).on('click', '#buttonSubmit', function (e) {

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
                confirmButtonColor: '#278fbf',
                cancelButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('bonusPenaltyWtDistr/save')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.BONUS_PENALTY_WT_SETUP_SUCCESSFULLY")', options);

                           setTimeout(() => {
                            location.reload();
                           }, 1000);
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
                confirmButtonColor: '#278fbf',
                cancelButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('bonusPenaltyWtDistr/remove')}}",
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
							toastr.success('@lang("label.BOUNS_PENALTY_WT_HAS_BEEN_REMOVED")', options);
                            setTimeout(() => {
                            location.reload();
                           }, 500);

							App.unblockUI();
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
