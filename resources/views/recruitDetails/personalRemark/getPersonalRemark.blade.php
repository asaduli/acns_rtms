<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($request->per_rem_id)? __('label.ADD_PERSONAL_REMARKS') : __('label.UPDATE_PERSONAL_REMARKS') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'personalRemarkInfo')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-4 control-label" for="personalAchievement">@lang('label.PERSONAL_ACHIEVEMENT'):<span class='text-danger'>*</span></label>
        <div class="col-md-6">
            {!! Form::text('personal_achievement',isset($existingData->personal_achievement)? $existingData->personal_achievement : null,['class'=>'form-control','id'=>'personalAchievement']) !!}
        </div>
    </div>
     <div class="form-group">
        <label class="col-md-4 control-label" for="goodSide">@lang('label.GOOD_SIDE'):<span class='text-danger'>*</span></label>
        <div class="col-md-6">
            {!! Form::text('good_side',isset($existingData->good_side)? $existingData->good_side : null,['class'=>'form-control','id'=>'goodSide']) !!}
        </div>
    </div>
     <div class="form-group">
        <label class="col-md-4 control-label" for="badSide">@lang('label.BAD_SIDE'):<span class='text-danger'>*</span></label>
        <div class="col-md-6">
            {!! Form::text('bad_side',isset($existingData->bad_side)? $existingData->bad_side : null,['class'=>'form-control','id'=>'badSide']) !!}
        </div>
    </div>
    {{-- <div class="form-group">
        <label class="col-md-4 control-label" for="others">@lang('label.OTHERS'):</label>
        <div class="col-md-6">
            {!! Form::textarea('others',isset($existingData->others)? $existingData->others : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div> --}}

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="per_rem_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="perRemId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="personalRemarkButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($request->per_rem_id)? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}
