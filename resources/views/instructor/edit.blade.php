@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.EDIT_INSTRUCTOR')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('instructor.update', $target->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-8"> 
                        
                        
                        
                        <div class="form-group">
                            <label class="control-label col-md-4" for="rankId">@lang('label.RANK') :<span class="text-danger hide-mandatory-sign"> *</span></label>
                            <div class="col-md-8">
                                <div id="rankHolder">
                                    {!! Form::select('rank_id', $rankList, null, ['class' => 'form-control js-source-states', 'id' => 'rankId', 'autocomplete' => 'off']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('rank_id') }}</span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="control-label col-md-4" for="firstName">@lang('label.FIRST_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('first_name', null, ['id'=> 'firstName', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                               
                                <span class="text-danger">{{ $errors->first('first_name') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="lastName">@lang('label.LAST_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('last_name', null, ['id'=> 'lastName', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('last_name') }}</span>
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="control-label col-md-4" for="dateOfBirth">@lang('label.DATE_OF_BIRTH') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker">
                                    {!! Form::text('date_of_birth', null, ['id'=> 'dateOfBirth', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly','tabindex'=>'8']) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="birthDate">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="personalNo">@lang('label.PERSONEL_NO') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('personal_no', null, ['id'=> 'personalNo', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('personal_no') }}</span>
                            </div>
                        </div>



                        <div class="form-group">
                            <label class="control-label col-md-4" for="userEmail">@lang('label.EMAIL') :</label>
                            <div class="col-md-8">
                                {!! Form::email('email', null, ['id'=> 'userEmail', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="phone">@lang('label.PHONE') :</label>
                            <div class="col-md-8">
                                {!! Form::text('phone', null, ['id'=> 'phone', 'class' => 'form-control interger-decimal-only', 'autocomplete' => 'off']) !!}
                                <span class="text-danger">{{ $errors->first('user_phone') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="districtId">@lang('label.DISTRICT') :<span class="text-danger hide-mandatory-sign"> *</span></label>
                            <div class="col-md-8">
                                <div id="rankHolder">
                                    {!! Form::select('district_id', $districtList, null, ['class' => 'form-control js-source-states', 'id' => 'districtId', 'autocomplete' => 'off']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('district_id') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="detailsAddress">@lang('label.ADDRESS_DETAILS') :</label>
                            <div class="col-md-8">
                                {{ Form::textarea('detail_address', null, ['id'=> 'detailsAddress', 'class' => 'form-control','size' => '30x5']) }}
                                <span class="text-danger">{{ $errors->first('detail_address') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '2' => __('label.INACTIVE')], '1', ['class' => 'form-control js-source-states-2', 'id' => 'status']) !!}
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="fileinput fileinput-new" data-provides="fileinput" tabindex="19">
                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                @if ($target->photo)
                                <img src="{{URL::to('/')}}/public/uploads/instructor/{{$target->photo}}" alt="photo" style="max-width: 200px; max-height: auto;">
                                @else
                                <img src="{{URL::to('/')}}/public/img/unknown.png" alt="photo" style="max-width: 200px; max-height: auto;">
                                @endif
                            </div>
                            <div>
                                <span class="btn red btn-outline btn-file">
                                    <span class="fileinput-new"> Select image </span>
                                    <span class="fileinput-exists"> Change </span>
                                    {!! Form::file('photo', null, ['id'=> 'photo']) !!}
                                </span>
                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                            </div>
                        </div>
                        <div class="clearfix margin-top-10">
                            <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.USER_IMAGE_FOR_IMAGE_DESCRIPTION')
                        </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/user'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<script type="text/javascript">
<?php if (Input::old('group_id') <= 3) { ?>
        $('#centerHide').hide();
    <?php
}
if (empty(Input::old('group_id'))) {
    if ($target->group_id >= 4) {
        ?>
            $('#centerHide').show();
    <?php }
} ?>

    $(document).on('change', '#groupId', function () {
        var groupId = $('#groupId').val();
        if (groupId >= '4') {
            $('#centerHide').show();
        } else {
            $('#centerHide').hide();
        }
    }
    );

    $(document).on('change', '#groupId', function () {
        var groupId = $('#groupId').val();
        if (groupId <= '3') {
            $('#showCenterId').html('');
            return false;
        } else if (groupId >= '4') {
            $.ajax({
                url: "{{URL::to('user/getCenter')}}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    group_id: groupId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showCenterId').html(res.html);
                    App.unblockUI();
                    $(".js-source-states").select2();
                },
            });
        }
    });
</script>
@stop
