<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($existingData->id) ? __('label.ADD_OVERSEAS_RELATIVE_INFO') : __('label.UPDATE_OVERSEAS_RELATIVE_INFO') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'overseasInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div id="hideId">
        <div class="form-group">
            <label class="col-md-4 control-label" for="relation">@lang('label.RELATION'):<span class="text-danger">*</span></label>
            <div class="col-md-6">
                {!! Form::text('relation',isset($existingData->relation)? $existingData->relation : null,['class'=>'form-control','id'=>'relation']) !!}
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="name">@lang('label.NAME'):<span class="text-danger">*</span></label>
            <div class="col-md-6">
                {!! Form::text('name',isset($existingData->name)? $existingData->name : null,['class'=>'form-control','id'=>'name','autocomplete' => 'off']) !!}
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="age">@lang('label.AGE'):</label>
            <div class="col-md-6">
                {!! Form::text('age',isset($existingData->age)? $existingData->age : null,['class'=>'form-control','id'=>'age']) !!}
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="permanentAddress">@lang('label.ADDRESS_OF_RESIDENCE'):</label>
            <div class="col-md-6">
                {!! Form::textarea('residence_address',isset($existingData->residence_address)? $existingData->residence_address : null,['class'=>'form-control','id'=>'residenceAddress', 'rows' => 5, 'cols' =>40]) !!}
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="professionId">@lang('label.PROFESSION'):</label>
            <div class="col-md-6">
                {!! Form::select('profession_id', $professionArr, isset($existingData->profession_id)? $existingData->profession_id : null, ['class' => 'form-control js-source-states', 'id' => 'professionId']) !!}
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="remarks">@lang('label.REMARKS'):</label>
            <div class="col-md-6">
                {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
            </div>
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="overseas_relative_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id=infoId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="overseasButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}