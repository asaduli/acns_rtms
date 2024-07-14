<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($existingData->id) ? __('label.ADD_GENERAL_INFORMATION') : __('label.UPDATE_GENERAL_INFORMATION') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'generalInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-4 control-label" for="instName">@lang('label.INSTITUTE_NAME'):</label>
        <div class="col-md-6">
            {!! Form::text('institute_name',isset($existingData->institute_name)? $existingData->institute_name : null,['class'=>'form-control','id'=>'instName']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="achievementYear">@lang('label.YEAR_ACHIVEMENT'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::select('achievement_year', $yearArr, isset($existingData->achievement_year)? $existingData->achievement_year : null, ['class' => 'form-control js-source-states', 'id' => 'achievementYear']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="studyYear">@lang('label.STUDY_YEAR'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::select('study_year', $yearArr,isset($existingData->study_year)? $existingData->study_year :  null, ['class' => 'form-control js-source-states', 'id' => 'studyYear']) !!}
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="studyDuration">@lang('label.STUDY_DURATION'):</label>
        <div class="col-md-6">
            {!! Form::text('study_duration',isset($existingData->study_duration)? $existingData->study_duration : null,['class'=>'form-control','id'=>'studyDuration']) !!}
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="currentClass">@lang('label.CURRENT_CLASS'):</label>
        <div class="col-md-6">
            {!! Form::text('current_class',isset($existingData->current_class)? $existingData->current_class : null,['class'=>'form-control','id'=>'currentClass']) !!}
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="description">@lang('label.ACTIVITIES_DESCRIPTION'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::textarea('activities_description',isset($existingData->activities_description)? $existingData->activities_description : null,['class'=>'form-control','id'=>'description', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="academic_activity_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="academicActivityId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="academicButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}