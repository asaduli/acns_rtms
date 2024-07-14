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
        <label class="col-md-4 control-label" for="residenceId">@lang('label.RESIDENCE'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::select('residence', $residenceArr, isset($existingData->residence)? $existingData->residence : 0, ['class' => 'form-control js-source-states', 'id' => 'residenceId']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="participationId">@lang('label.PARTICIPATION'):</label>
        <div class="col-md-6">
            {!! Form::text('participation',isset($existingData->participation)? $existingData->participation : null,['class'=>'form-control','id'=>'participation','autocomplete' => 'off']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="other">@lang('label.OTHER'):</label>
        <div class="col-md-6">
            {!! Form::text('other',isset($existingData->other)? $existingData->other : null,['class'=>'form-control','id'=>'other','autocomplete' => 'off']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="civilCaseCatId">@lang('label.CIVIL_CASE_CATEGORY'):</label>
        <div class="col-md-6">
            {!! Form::select('civil_case_cat_id', $civilCaseCatArr, isset($existingData->civil_case_cat_id)? $existingData->civil_case_cat_id : 0, ['class' => 'form-control js-source-states', 'id' => 'civilCaseCatId']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="section">@lang('label.SECTION'):</label>
        <div class="col-md-6">
            {!! Form::text('section',isset($existingData->section)? $existingData->section : null,['class'=>'form-control','id'=>'section','autocomplete' => 'off']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="description">@lang('label.DESCRIPTION'):</label>
        <div class="col-md-6">
            {!! Form::textarea('description',isset($existingData->description)? $existingData->description : null,['class'=>'form-control','id'=>'description', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="maritalStatus">@lang('label.MARITAL_STATUS'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::select('marital_status', $maritalStatusArr, isset($existingData->marital_status)? $existingData->marital_status : 0, ['class' => 'form-control js-source-states', 'id' => 'maritalStatus']) !!}
        </div>
    </div>

</div>
<input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
<input type="hidden" name="info_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id=infoId"/>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="generalButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}