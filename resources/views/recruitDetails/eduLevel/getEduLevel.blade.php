<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($request->edu_level_id)? __('label.ADD_EDUCATIONAL_LEVEL') : __('label.UPDATE_EDUCATIONAL_LEVEL') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'educationalLevel')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-4 control-label" for="academicLevelId">@lang('label.ACADEMIC_LEVEL'):<span class='text-danger'>*</span></label>
        <div class="col-md-6">
            {!! Form::select('academic_level_id', $academicLevelArr, isset($existingData->academic_level_id)? $existingData->academic_level_id : null, ['class' => 'form-control js-source-states', 'id' => 'academicLevelId']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="instName">@lang('label.INSTITUTE_NAME'):</label>
        <div class="col-md-6">
            {!! Form::text('institute_name',isset($existingData->institute_name)? $existingData->institute_name : null,['class'=>'form-control','id'=>'instName']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="divisionId">@lang('label.DIVISION'):</label>
        <div class="col-md-6">
            {!! Form::select('division', $divisionArr, isset($existingData->division)? $existingData->division : null, ['class' => 'form-control js-source-states', 'id' => 'divisionId']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="achievementYear">@lang('label.YEAR_ACHIVEMENT'):</label>
        <div class="col-md-6">
            {!! Form::select('year_achivement', $yearArr, isset($existingData->year_achivement)? $existingData->year_achivement : null, ['class' => 'form-control js-source-states', 'id' => 'achievementYear']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="registrationNo">@lang('label.REGISTRATION_NO'):</label>
        <div class="col-md-6">
            {!! Form::text('registration_no',isset($existingData->registration_no)? $existingData->registration_no : null,['class'=>'form-control','id'=>'registrationNo']) !!}
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="boardId">@lang('label.BOARD'):<span class='text-danger'>*</span></label>
        <div class="col-md-6">
            {!! Form::select('board_id', $boardArr, isset($existingData->board_id)? $existingData->board_id : null, ['class' => 'form-control js-source-states', 'id' => 'boardId']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="result">@lang('label.RESULT'):</label>
        <div class="col-md-6">
            {!! Form::text('result',isset($existingData->result)? $existingData->result : null,['class'=>'form-control integer-decimal-only','id'=>'result']) !!}
        </div>
    </div>
    
    <div class="form-group">
        <label class="col-md-4 control-label" for="gradeId">@lang('label.GRADE'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
             {!! Form::select('grade_id', $gradeArr, isset($existingData->grade_id)? $existingData->grade_id : null, ['class' => 'form-control js-source-states', 'id' => 'gradeId']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="remarks">@lang('label.REMARKS'):</label>
        <div class="col-md-6">
            {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="edu_level_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="eduLevelId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="eduButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($request->edu_level_id)? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}