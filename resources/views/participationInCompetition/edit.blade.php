@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.UPDATE_PARTICIPATION')
                </div>
            </div>
            <div class="portlet-body form">



                {{-- {!! Form::model($target, ['route' => array('participationInCompetition', $target->id), 'method' => 'POST', 'files'=> true, 'class' => 'form-horizontal', 'id' => 'updateSubmitForm'] ) !!} --}}

                {!! Form::open([
                    'group' => 'form',
                    'url' => 'participationInCompetition',
                    'files' => true,
                    'class' => 'form-horizontal',
                    'id' => 'updateSubmitForm',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                {{ csrf_field() }}


                <div class="form-body">
                    <div class="row">
                        <div class="col-md-8">

                            {!! Form::hidden('id', $target->id, ['id' => 'participationId']) !!}


                            <div class="form-group">
                                <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $activeTrainingYear->name }} </strong>
                                        {!! Form::hidden('training_year_id', $activeTrainingYear->id, ['id' => 'trainingYearId']) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :</label>
                                <div class="col-md-8">
                                    <div class="control-label pull-left"> <strong> {{ $activeBatch->name }} </strong>
                                        {!! Form::hidden('batch_id', $activeBatch->id, ['id' => 'batchId']) !!}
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
                                <label class="control-label col-md-4" for="eventName">@lang('label.EVENT_NAME') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::text('event_name', $target->event_name, [
                                        'id' => 'eventName',
                                        'class' => 'form-control',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('event_name') }}</span>
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label col-md-4" for="eventDateId">@lang('label.EVENT_DATE')
                                    :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text(
                                            'event_date',
                                            !empty($target->event_date) ? Helper::formatDate($target->event_date) : '0000.00.0',
                                            [
                                                'id' => 'eventDateId',
                                                'class' => 'form-control',
                                                'placeholder' => 'DD/MM/YYYY',
                                                'readonly' => '',
                                            ],
                                        ) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date" type="button" remove="eventDateId">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('event_date') }}</span>
                                </div>
                            </div>


                            @if (!empty($target->is_first_place == 1))
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="firstPlace">@lang('label.FIRST_PLACE') :<span
                                            class="text-danger"></span></label>
                                    <div class="col-md-1">
                                        <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                            <input type="hidden" name="first_place" value="0">
                                            {!! Form::checkbox('first_place', 1, true, ['id' => 'firstPlace', 'class' => 'md-check']) !!}

                                            <label for="firstPlace">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                            </label>
                                        </div>
                                    </div>

                                    <label class="control-label col-md-4" for="firstPlaceInstruction">@lang('label.TICK_TO_YES')
                                        :<span class="text-danger"> </span></label>

                                </div>
                            @else
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="firstPlace">@lang('label.FIRST_PLACE') :<span
                                            class="text-danger"></span></label>
                                    <div class="col-md-1">
                                        <div class="checkbox-center md-checkbox has-success" style="margin: 0 15px">
                                            <input type="hidden" name="first_place" value="0">
                                            {!! Form::checkbox('first_place', 1, false, ['id' => 'firstPlace', 'class' => 'md-check']) !!}

                                            <label for="firstPlace">
                                                <span class="inc"></span>
                                                <span class="check mark-check"></span>
                                                <span class="box mark-check"></span>
                                            </label>
                                        </div>
                                    </div>

                                    <label class="control-label col-md-4" for="firstPlaceInstruction">@lang('label.TICK_TO_YES')
                                        :<span class="text-danger"> </span></label>

                                </div>
                            @endif

                            {!! Form::hidden('first_position_wt', $bonusPenaltyWt->first_place_bonus, ['id' => 'firstPlaceBonusId']) !!}
                            {!! Form::hidden('event_weight', $bonusPenaltyWt->participation_bonus, ['id' => 'participationBonusId']) !!}

                            <div class="form-group">
                                <label class="control-label col-md-4" for="remarks">@lang('label.REMARKS') :<span
                                        class="text-danger">  </span></label>
                                <div class="col-md-8">
                                    {!! Form::textarea('remarks', $target->remarks, [
                                        'id' => 'remarks',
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
                                        <a href="{{ URL::to('/participationInCompetition' . Helper::queryPageStr($qpArr)) }}"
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
                                    <span>@lang('label.EVENT_WEIGHT') :</span>
                                    <span>
                                        {{ !empty($target->event_weight) ? Helper::numberformat($target->event_weight): '0.00' }}
                                    </span>
                                </div>

                                <div class="first-position-weight-section">
                                    <span>@lang('label.FIST_POSITION_WEIGHT') :</span>
                                    <span>
                                        {{ !empty($target->first_position_wt) ? Helper::numberformat($target->first_position_wt) : '0.00' }}
                                    </span>
                                </div>

                                <div class="total-weight-section">
                                    <span>@lang('label.TOTAL_WEIGHT') :</span>
                                    <span>
                                        {{ !empty($target->total_weight) ?  Helper::numberformat($target->total_weight) : '0.00' }}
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
                var eventDateId = $('#eventDateId').val();
                var firstPlace = $('#firstPlace').val();
                var remarks = $('#remarks').val();
                var id = $('#participationId').val();
                var order = $('#order').val();

                // var companyId = $(this).val();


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
                            url: "{{ URL::to('participationInCompetition/recruitUpdate') }}",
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
