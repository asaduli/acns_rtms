@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.UPDATE_IMPRISONMENT')
                </div>
            </div>
            <div class="portlet-body form">

                {{-- {!! Form::model($target, ['route' => array('participationInCompetition', $target->id), 'method' => 'POST', 'files'=> true, 'class' => 'form-horizontal', 'id' => 'updateSubmitForm'] ) !!} --}}

                {!! Form::open([
                    'group' => 'form',
                    'url' => 'updateImprisonment',
                    'files' => true,
                    'class' => 'form-horizontal',
                    'id' => 'updateSubmitForm',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}


                <div class="form-body">
                    <div class="row">
                        <div class="col-md-8">

                            {!! Form::hidden('id', $target->id, ['id' => 'imprisonmentId']) !!}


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
                                <label class="control-label col-md-4" for="recruitId">@lang('label.RECRUIT') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">

                                    {!! Form::select('rect_id', $recruitList, $target->rect_id, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'recruitId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('rect_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="occurrenceId">@lang('label.OCCURRENCE') :<span
                                        class="text-danger"></span></label>
                                <div class="col-md-8">
                                    {!! Form::textarea('occurrence', $target->occurrence, [
                                        'id' => 'occurrenceId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('occurrence') }}</span>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-4" for="numberOfDaysId">@lang('label.NUMBER_OF_DAYS') :<span
                                        class="text-danger">*</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('number_of_days', $target->number_of_days, [
                                        'id' => 'numberOfDaysId',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('number_of_days') }}</span>
                                </div>
                            </div>
                            {!! Form::hidden('per_day_weight', $bonusPenaltyWt, ['id' => 'imprisonmentPenaltyId']) !!}


                            <div class="form-group">
                                <label class="control-label col-md-4" for="fromDateId">@lang('label.FROM_DATE')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text('from_date', !empty($target->from_date) ? Helper::formatDate($target->from_date):'0000.00.0' , [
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
                                        {!! Form::text('to_date', !empty($target->to_date) ? Helper::formatDate($target->to_date):'0000.00.0' , [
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
                                        class="text-danger"></span></label>
                                <div class="col-md-8">
                                    {!! Form::textarea('remarks', $target->remarks, [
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
                                            class="text-danger"></span></label>
                                    <div class="col-md-8">
                                        {!! Form::select('order', $orderList, $target->order, [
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
                                        <button class="btn btn-circle green" id="updateBtn" type="submit">
                                            <i class="fa fa-check"></i> @lang('label.UPDATE')
                                        </button>
                                        <a href="{{ URL::to('/imprisonment' . Helper::queryPageStr($qpArr)) }}"
                                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-4">
                            {{-- <div id="showRecruitProfile"> --}}
                            <div class="bonus-penalty-recruit-profile-image">
                                @if (!empty($recruitProfile->photo))
                                    <img src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitProfile->photo }}"
                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                        alt="{{ $recruitProfile->full_name . ' ' . $recruitProfile->nick_name }}"
                                        style="width: 250px;height: auto;" />
                                @else
                                    <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                        alt="{{ $recruitProfile->full_name . ' ' . $recruitProfile->nick_name }}"
                                        style="width: 250px;height: auto;" />
                                @endif

                            </div>
                            <!-- SIDEBAR USER TITLE -->
                            <div class="profile-usertitle">
                                <div class="text-center bonus-penalty-profile-name">
                                    {{ $recruitProfile->full_name . ' (' . $recruitProfile->nick_name . ')' }}</div>
                            </div>

                            <div class="recruit-weight-section">
                                <div class="event-weight-section">
                                    <span>@lang('label.NUMBER_OF_DAYS') :</span>
                                    <span>
                                        {{ !empty($target->number_of_days) ? $target->number_of_days : 0 }}
                                    </span>
                                </div>

                                <div class="first-position-weight-section">
                                    <span>@lang('label.PER_DAY_WEIGHT') :</span>
                                    <span>
                                        {{ !empty($target->per_day_weight) ? Helper::numberformat($target->per_day_weight) : '' }}
                                    </span>
                                </div>

                                <div class="total-weight-section">
                                    <span>@lang('label.TOTAL_WEIGHT') :</span>
                                    <span>
                                        {{ !empty($target->total_weight) ?  Helper::numberformat($target->total_weight) : '' }}
                                    </span>
                                </div>
                            </div>

                            {{-- </div> --}}
                        </div>
                    </div>
                </div>

                {!! Form::close() !!}
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(function() {


            $(document).on('click', '#updateBtn', function(e) {

                e.preventDefault();
                var submitId = $('#updateBtn').val();
                var trainingYearId = $('#trainingYearId').val();
                var termId = $('#termId').val();
                var recruitId = $('#recruitId').val();
                var occurrenceId = $('#occurrenceId').val();
                var numberOfDaysId = $('#numberOfDaysId').val();
                var fromDateId = $('#fromDateId').val();
                var toDateId = $('#toDateId').val();
                var remarksId = $('#remarksId').val();
                var id = $('#imprisonmentId').val();
                var order = $('#order').val();

                // var batteryId = $(this).val();


                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                var resultFormData = new FormData($('#updateSubmitForm')[0]);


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
                            url: "{{ URL::to('imprisonment/recruitUpdate') }}",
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

                                location.reload()

                                // console.log('fddf');


                                // .reload();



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

                                $.each(error.message, function(item, value) {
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
