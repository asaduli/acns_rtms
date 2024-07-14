@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.CREATE_NEW_IMPRISONMENT_PENALTY')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::open([
                    'group' => 'form',
                    'url' => 'imprisonment',
                    'files' => true,
                    'class' => 'form-horizontal',
                    'id' => 'submitForm',
                ]) !!}


                {!! Form::hidden('page', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-8">

                            <div class="form-group">
                                <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $activeTrainingYear->name }} </strong>
                                        {!! Form::hidden('training_year_id', $activeTrainingYear->id, ['id' => 'trainingYearId']) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="termId">@lang('label.TERM') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $activeTerm->name }} </strong>
                                        {!! Form::hidden('term_id', $activeTerm->id, ['id' => 'termId']) !!}
                                    </div>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-4" for="termId">@lang('label.BATCH') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $activeBatch->name }} </strong>
                                        {!! Form::hidden('batch_id', $activeBatch->id, ['id' => 'batchId']) !!}
                                    </div>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-4" for="recruitId">@lang('label.RECRUIT') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">

                                    {!! Form::select('rect_id', $recruitList, null, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'recruitId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('rect_id') }}</span>
                                </div>
                            </div>

                            {!! Form::hidden('per_day_weight', $bonusPenaltyWt, ['id' => 'imprisonmentPenaltyId']) !!}


                            <div class="form-group">
                                <label class="control-label col-md-4" for="occurenceId">@lang('label.OCCURRENCE') :<span
                                        class="text-danger"> </span></label>
                                <div class="col-md-8">
                                    {!! Form::textarea('occurrence', null, [
                                        'id' => 'occurenceId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('occurrence') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="nubmerOfDays">@lang('label.NUMBER_OF_DAYS') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('number_of_days', null, ['id' => 'nubmerOfDays', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('number_of_days') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="fromDateId">@lang('label.FROM_DATE')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text('from_date', null, [
                                            'id' => 'fromDateId',
                                            'class' => 'form-control',
                                            'placeholder' => 'DD/MM/YYYY',
                                            'readonly' => '',
                                        ]) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date" type="button" remove="fromDateId">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('from_date') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="toDateId">@lang('label.TO_DATE')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text('to_date', null, [
                                            'id' => 'toDateId',
                                            'class' => 'form-control',
                                            'placeholder' => 'DD/MM/YYYY',
                                            'readonly' => '',
                                        ]) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date" type="button" remove="toDateId">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('to_date') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="remarksId">@lang('label.REMARKS') :<span
                                        class="text-danger">  </span></label>
                                <div class="col-md-8">
                                    {!! Form::textarea('remarks', null, [
                                        'id' => 'remarksId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('remarks') }}</span>
                                </div>
                            </div>

                            <div id="order">
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="order">@lang('label.ORDER') :<span
                                            class="text-danger"> </span></label>
                                    <div class="col-md-8">
                                        {!! Form::select('order', $orderList, $lastOrderNumber, [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'order',
                                        ]) !!}
                                        <span class="text-danger">{{ $errors->first('order') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="row">
                                    <div class="col-md-offset-6 col-md-12">
                                        <button class="btn btn-circle green" id="submitBtn" type="submit">
                                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                                        </button>
                                        <a href="{{ URL::to('/imprisonment' . Helper::queryPageStr($qpArr)) }}"
                                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {!! Form::close() !!}
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(function() {


            $(document).on('click', '#submitBtn', function(e) {

                e.preventDefault();
                var submitId = $('#submitBtn').val();
                var trainingYearId = $('#trainingYearId').val();
                var termId = $('#termId').val();
                var batchId = $('#batchId').val();
                var recruitId = $('#recruitId').val();
                var eventDateId = $('#eventDateId').val();
                var firstPlace = $('#firstPlace').val();
                var remarksId = $('#remarksId').val();
                var order = $('#order').val();
                var status = $('#status').val();


                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };


                var resultFormData = new FormData($('#submitForm')[0]);
                if (this.id == 'submitBtn') {
                    resultFormData.append('submit_for_save', submitId);
                }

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
                            url: "{{ URL::to('imprisonment/recruitSave') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: resultFormData,
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {

                                toastr.success(res.message,
                                    options);

                                location.replace(`{{ URL::to('imprisonment/${res.id}/edit') }}`);


                                // if (res.html != '') {
                                //     $('#showRecruitProfile').html(res.html);
                                //     $('.js-source-states').select2();
                                // } else {
                                //     $('#showRecruitProfile').html('');
                                // }


                                App.unblockUI();
                            },
                            error: function(response) {

                                error = response.responseJSON
                                errorHtml = '';

                                $.each(error.message,function(item, value){
                                    errorHtml += `<li>${value[0]}</li>`
                                })
                                toastr.error(errorHtml, options);
                                App.unblockUI();


                                // toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                                // App.unblockUI();

                                // if (jqXhr.status == 400) {

                                //     toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                //         options);
                                // } else {
                                //     if (jqXhr.status == 401) {
                                //         toastr.error(jqXhr.responseJSON.message,
                                //             options);
                                //     }
                                // }
                            }


                        });
                    };
                });
            });

            $('.datepicker2').datepicker({
                format: 'dd MM yyyy',
                autoclose: true,
                todayHighlight: true,
            });

        });
    </script>


@stop
