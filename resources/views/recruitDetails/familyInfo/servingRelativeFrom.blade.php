<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($existingData->id) ? __('label.ADD_SERVING_RELATIVE_INFO') : __('label.UPDATE_SERVING_RELATIVE_INFO') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'servingInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="relation">@lang('label.RELATION'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::text('relation',isset($existingData->relation)? $existingData->relation : null,['class'=>'form-control','id'=>'relation']) !!}
        </div>
        <label class="col-md-2 control-label" for="name">@lang('label.NAME'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::text('name',isset($existingData->name)? $existingData->name : null,['class'=>'form-control','id'=>'name','autocomplete' => 'off']) !!}
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="designation">@lang('label.DESIGNATION'):</label>
        <div class="col-md-4">
            {!! Form::text('designation',isset($existingData->designation)? $existingData->designation : null,['class'=>'form-control','id'=>'designation']) !!}
        </div>
        <label class="col-md-2 control-label" for="appointment">@lang('label.APPOINTMENT'):</label>
        <div class="col-md-4">
            {!! Form::text('appointment',isset($existingData->appointment)? $existingData->appointment : null,['class'=>'form-control','id'=>'appointment']) !!}
        </div>
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="organization">@lang('label.ORGANIZATION'):</label>
        <div class="col-md-4">
            {!! Form::text('organization',isset($existingData->organization)? $existingData->organization : null,['class'=>'form-control','id'=>'organization']) !!}
        </div>

        <label class="col-md-2 control-label" for="jobStatus">@lang('label.JOB_STATUS'):</label>
        <div class="col-md-4">
            {!! Form::select('job_status', $jobstatusArr, isset($existingData->job_status)? $existingData->job_status : null, ['class' => 'form-control js-source-states', 'id' => 'jobStatus']) !!}
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-2 control-label" for="mobile">@lang('label.MOBILE'):</label>
        <div class="col-md-4">
            {!! Form::number('mobile',isset($existingData->mobile)? $existingData->mobile : null,['class'=>'form-control','id'=>'mobile']) !!}
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-2 control-label" for="address">@lang('label.ADDRESS'):</label>
    </div>
  
    <div class="form-group">
        <div class=" col-md-12">
            {{-- <div class="col-md-6">
                {!! Form::select('permanent_country_id', $countryArr, 18, ['class' => 'form-control js-source-states', 'id' => 'permanentCountryId','tabindex'=>'1']) !!}
            </div> --}}
            
            <label class="col-md-2 control-label" for="permanentDivisionId">@lang('label.DIVISION'):</label>
            <div class="col-md-4" id="showDivisionPermanent">
               
                {!! Form::select('permanent_division_id', $divisionArr, isset($existingData->division_id)? $existingData->division_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId','tabindex'=>'2']) !!}
            </div>
            <label class="col-md-2 control-label" for="permanentDistrictId">@lang('label.DISTRICT'):</label>
            <div class="col-md-4"  id='showDistrictPermanent'>
                @if(!empty($existingData->district_id))
                {!! Form::select('permanent_district_id', $districtList, isset($existingData->district_id)? $existingData->district_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId','tabindex'=>'3']) !!}
                @else
                {!! Form::select('permanent_district_id', $districtArr,null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId','tabindex'=>'3']) !!}
                @endif
            </div>

        </div>
    </div>
    <div class="form-group">
        <div class="col-md-12">

          <label class="col-md-2 control-label" for="permanentThanaId">@lang('label.THANA'):</label>
            <div class="col-md-4" id="showThanaPermanent">
                @if(!empty($existingData->thana_id))
                {!! Form::select('permanent_thana_id', $thanaList, isset($existingData->thana_id)? $existingData->thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                @else
                {!! Form::select('permanent_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                @endif
            </div>
            <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_OFFICE'):</label>
            <div class="col-md-4">
                {!! Form::text('permanent_post_office',isset($existingData->post_office)? $existingData->post_office : null,['class'=>'form-control','id'=>'permanentPostOffice','placeholder' => 'Post Office','tabindex'=>'5']) !!}
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-12">
        
            <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_CODE'):</label>
            <div class="col-md-4">
                {!! Form::text('permanent_post_code',isset($existingData->post_code)? $existingData->post_code : null,['class'=>'form-control integer-only','id'=>'permanentPostCode','placeholder' => 'Post Code','tabindex'=>'6']) !!}
            </div>
            <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.VILLAGE'):</label>
            <div class="col-md-4">
                {!! Form::text('permanent_vil_road_house',isset($existingData->vil_road_house)? $existingData->vil_road_house : null,['class'=>'form-control','id'=>'permanentVillReoadHouse','placeholder' => 'Village / Road & Hosue','tabindex'=>'7']) !!}
            </div>
        </div>
    </div>

 
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="remarks">@lang('label.REMARKS'):</label>
        <div class="col-md-6">
            {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>
    
 

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="serving_relative_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id=infoId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="servingButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}