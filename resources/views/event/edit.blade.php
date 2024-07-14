@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-tasks"></i>@lang('label.EDIT_EVENT')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('event.update', $target->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-offset-1 col-md-7">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="name">@lang('label.NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('name', null, ['id'=> 'name', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="code">@lang('label.CODE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('code', null, ['id'=> 'code', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('code') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="courseParameter">@lang('label.COURSE_PARAMETER') : <span class="btn btn-circle default tooltips" title="@lang('label.COURSE_PARAMETER_TITLE')"><i class="fa fa-info"></i></span></label>
                            <div class="col-md-8 tooltips" title="{{$coursePraTitle}}">
                                {!! Form::select('course_parameter_id', $courseParameterArr,null, ['id'=> 'courseParameter', 'class' => 'form-control js-source-states',$coursePraDisabled]) !!}
                                @if(!empty($coursePraDisabled) && !empty($target->course_parameter_id))
                                {!! Form::hidden('course_parameter_id',$target->course_parameter_id) !!}
                                @endif
                                <span class="text-danger">{{ $errors->first('course_parameter_id') }}</span>
                            </div>
                        </div>
                        {{-- <div class="form-group">
                            <label class="control-label col-md-4 mt-checkbox" for="trade">@lang('label.TRADE_EVENT') :</label>
                            <div class="col-md-8 checkbox-center md-checkbox has-success" >
                                {!! Form::checkbox('trade', 1,null, ['id' => 'trade', 'class'=> 'md-check',$disabled]) !!}
                                @if(!empty($disabled) && !empty($target->trade))
                                {!! Form::hidden('trade',$target->trade) !!}
                                @endif
                                <label for="trade">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck tooltips" title="{{$title}}"></span>
                                    <span class="box mark-caheck tooltips" title="{{$title}}"></span>
                                </label>
                                <span class="text-danger">{{ $errors->first('trade') }}</span>
                                <span class="text-danger">@lang('label.PUT_TICK_TO_MARK_AS_TRADE_EVENT')</span>
                            </div>
                        </div> --}}

                        <div id="order">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="order">@lang('label.ORDER') :<span class="text-danger"> *</span></label>
                                <div class="col-md-8">
                                    {!! Form::select('order', $orderList, null, ['class' => 'form-control js-source-states', 'id' => 'categoryId']) !!}
                                    <span class="text-danger">{{ $errors->first('order') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '2' => __('label.INACTIVE')], null, ['class' => 'form-control', 'id' => 'status']) !!}
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/event'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script>
    $(document).on('click', '#trade', function () {
//        if (this.checked) {
//            document.getElementById("particular").checked = true;
//        } else {
//            document.getElementById("particular").checked = false;
//        }
    })

</script>
@stop
