@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-calendar"></i>@lang('label.EDIT_RECRUIT_BATCH')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('batch.update', $target->id), 'method' => 'PATCH', 'class'
            => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-offset-1 col-md-7">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYear">@lang('label.TRAINING_YEAR') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, null, ['class' => 'form-control
                                js-source-states', 'id' => 'trainingYear']) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="name">@lang('label.BATCH_ID') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('name', null, ['id'=> 'name', 'class' =>
                                'form-control','autocomplete'=>'off']) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="totalWt">@lang('label.TOTAL_WT') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('total_wt', null, ['id'=> 'totalWt', 'class' => 'form-control
                                integer-only', 'maxlength'=> '4','autocomplete'=>'off']) !!}
                                <span class="text-danger">{{ $errors->first('total_wt') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="plannedRect">@lang('label.PLANNED_RECT') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('planned_rect', null, ['id'=> 'plannedRect', 'class' => 'form-control integer-only', 'maxlength'=> '4','autocomplete'=>'off']) !!}
                                <span class="text-danger">{{ $errors->first('planned_rect') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="dailyPeriod">@lang('label.DAILY_PERIOD') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('daily_period', null, ['id'=> 'dailyPeriod', 'class' => 'form-control
                                integer-only', 'autocomplete'=>'off']) !!}
                                <span class="text-danger">{{ $errors->first('daily_period') }}</span>
                                <div class="clearfix margin-top-10">
                                    <span class="label label-info"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
                                    @lang('label.DAILY_PERIOD_IS_REQUIRED_FOR_PARADE_STATE')
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="initialDate">@lang('label.INITIAL_DATE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker">
                                    {!! Form::text('initial_date', null, ['id'=> 'initialDate', 'class' => 'form-control
                                    batch-date', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="initialDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('initial_date') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="terminationDate">@lang('label.TERMINATION_DATE')
                                :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker">
                                    {!! Form::text('termination_date', null, ['id'=> 'terminationDate', 'class' =>
                                    'form-control batch-date', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="terminationDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('termination_date') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="noOfWeeks">@lang('label.NO_OF_WEEKS') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('no_of_weeks', null, ['id'=> 'noOfWeeks', 'class' => 'form-control
                                number_of_week integer-only', 'readonly']) !!}
                                <div>
                                    <span class="text-danger">{{ $errors->first('number_of_week') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="shortInfo">@lang('label.SHORT_INFO') :</label>
                            <div class="col-md-8">
                                {!! Form::text('short_info', null, ['id'=> 'shortInfo', 'class' =>
                                'form-control','autocomplete'=>'off']) !!}
                                <div>
                                    <span class="text-danger">{{ $errors->first('short_info') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '0' => __('label.INACTIVE')],
                                null, ['class' => 'form-control', 'id' => 'status']) !!}
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/batch'.Helper::queryPageStr($qpArr)) }}"
                            class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        //function for no of weeks
        $(document).on('change', '.batch-date', function () {
            var initialDate = new Date($('#initialDate').val());
            var terminationDate = new Date($('#terminationDate').val());
            if (terminationDate < initialDate) {
                swal('Termination Date must be greater than InitialDate ');
                $('#terminationDate').val('');
                $('noOfWeeks').val('');
                return false;
            }

            var weeks = Math.ceil((terminationDate - initialDate) / (24 * 3600 * 1000 * 7));

            if (isNaN(weeks)) {
                var weeks = '';
            }
            $("#noOfWeeks").val(weeks);
        });



    });
</script>













@stop
