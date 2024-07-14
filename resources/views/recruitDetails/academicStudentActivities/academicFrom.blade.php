<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($request->academic_activity_id) ? __('label.ADD_IMPORTANT_ACADEMIC_ACTIVITIES') : __('label.UPDATE_IMPORTANT_ACADEMIC_ACTIVITIES') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'academicInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-3 control-label" for="instName">@lang('label.INSTITUTE_NAME'):<span class="text-danger">*</span></label>
        <div class="col-md-8">
            {!! Form::text('institute_name',isset($existingData->institute_name)? $existingData->institute_name : null,['class'=>'form-control','id'=>'instName']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label" for="achievementYear">@lang('label.YEAR_ACHIVEMENT'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::select('achievement_year', $yearArr, isset($existingData->achievement_year)? $existingData->achievement_year : null, ['class' => 'form-control js-source-states', 'id' => 'achievementYear']) !!}
        </div>
         <label class="col-md-1 control-label" for="class">@lang('label.CLASS'):</label>
        <div class="col-md-3">
            {!! Form::text('class',isset($existingData->class)? $existingData->class : null,['class'=>'form-control','id'=>'class']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label" for="studyFrom">@lang('label.STUDY_DURATION'):</label>
        <div class="col-md-4">
            {!! Form::select('study_from_year', $yearArr, isset($existingData->study_from_year)? $existingData->study_from_year : null, ['class' => 'form-control js-source-states', 'id' => 'studyFrom']) !!}
        </div>
         <label class="col-md-1 control-label">@lang('label.TO')</label>
        <div class="col-md-3">
            {!! Form::select('study_to_year', $yearArr, isset($existingData->study_to_year)? $existingData->study_to_year : null, ['class' => 'form-control js-source-states', 'id' => 'studyTo']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label" for="achievement">@lang('label.ACHIEVEMENT'):</label>
        <div class="col-md-8">
            {!! Form::textarea('achievement',isset($existingData->achievement)? $existingData->achievement : null,['class'=>'form-control','id'=>'achievement', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>
</div>
<input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
<input type="hidden" name="academic_activity_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="academicActivityId"/>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-5">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="academicButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($request->academic_activity_id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}