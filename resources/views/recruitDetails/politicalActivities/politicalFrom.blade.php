<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($request->political_activity_id) ? __('label.ADD_POLITICAL_ACTIVITIES') : __('label.UPDATE_POLITICAL_ACTIVITIES') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'politicalInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-4 control-label" for="partyName">@lang('label.POLITICAL_PARTY_NAME'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::text('political_party_name',isset($existingData->political_party_name)? $existingData->political_party_name : null,['class'=>'form-control','id'=>'partyName']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="year">@lang('label.YEAR'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::select('year', $yearArr,isset($existingData->year)? $existingData->year :  null, ['class' => 'form-control js-source-states', 'id' => 'year']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-4 control-label" for="designation">@lang('label.APPOINTMENT')/@lang('label.DESIGNATION'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            {!! Form::text('designation',isset($existingData->designation)? $existingData->designation : null,['class'=>'form-control','id'=>'designation']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="fromDate">@lang('label.FROM_DATE'):</label>
        <div class="col-md-6">
            <div class="input-group date datepicker">
                {{ Form::text('from_date',isset($existingData->from_date)? $existingData->from_date : null, ['id'=> 'fromDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                <span class="input-group-btn">
                    <button class="btn default reset-date" type="button" remove="fromDate">
                        <i class="fa fa-times"></i>
                    </button>
                    <button class="btn default date-set" type="button">
                        <i class="fa fa-calendar"></i>
                    </button>
                </span>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-md-4" for="toDate">@lang('label.TO_DATE'):</label>
        <div class="col-md-6">
            <div class="input-group date datepicker">
                {{ Form::text('to_date',isset($existingData->to_date)? $existingData->to_date : null, ['id'=> 'toDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                <span class="input-group-btn">
                    <button class="btn default reset-date" type="button" remove="toDate">
                        <i class="fa fa-times"></i>
                    </button>
                    <button class="btn default date-set" type="button">
                        <i class="fa fa-calendar"></i>
                    </button>
                </span>
            </div>
            <div>

            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="remarks">@lang('label.REMARKS'):</label>
        <div class="col-md-6">
            {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="political_activity_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="politicalActivityd"/>
</div>
<div class="text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="politicalButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($request->political_activity_id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}