<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($existingData->id) ? __('label.ADD_CLOSE_RELATIVE') : __('label.UPDATE_CLOSE_RELATIVE') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'relativeInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="relationCloseId">@lang('label.RELATION'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::select('relation_close_relative_id', $closeRelationArr, isset($existingData->relation_close_relative_id)? $existingData->relation_close_relative_id : null, ['class' => 'form-control js-source-states', 'id' => 'relationCloseId']) !!}
        </div>
        <label class="col-md-2 control-label" for="professionId">@lang('label.PROFESSION'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::select('profession_id', $professionArr, isset($existingData->profession_id)? $existingData->profession_id : null, ['class' => 'form-control js-source-states', 'id' => 'professionId']) !!}
        </div>

       
    </div>

    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="name">@lang('label.NAME'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::text('name',isset($existingData->name)? $existingData->name : null,['class'=>'form-control','id'=>'name','autocomplete' => 'off']) !!}
        </div>
        <label class="col-md-2 control-label" for="age">@lang('label.AGE'):</label>
        <div class="col-md-4">
            {!! Form::text('age',isset($existingData->age)? $existingData->age : null,['class'=>'form-control','id'=>'age']) !!}
        </div>

       
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="mobile">@lang('label.MOBILE'):</label>
        <div class="col-md-4">
            {!! Form::number('mobile',isset($existingData->mobile)? $existingData->mobile : null,['class'=>'form-control','id'=>'mobile']) !!}
        </div>
    </div>
    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="relative_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="infoId"/>

    {{-- <div class="form-group">
        <label class="col-md-4 control-label" for="permanentAddress">@lang('label.PERMANENT_ADDRESS'):</label>
    </div>
    <div class="form-group">
        <div class="col-md-offset-2 col-md-9">
            <div class="col-md-6">
                {!! Form::select('permanent_country_id', $countryArr, 18, ['class' => 'form-control js-source-states', 'id' => 'permanentCountryId']) !!}
            </div>
            <div class="col-md-6" id="showDivisionPermanent">
                {!! Form::select('permanent_division_id', $divisionArr, isset($existingData->permanent_division_id)? $existingData->permanent_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId']) !!}
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-2 col-md-9">
            <div class="col-md-6"  id="showDistrictPermanent">
                @if(!empty($existingData->permanent_district_id))
                {!! Form::select('permanent_district_id', $districtList, isset($existingData->permanent_district_id)? $existingData->permanent_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId']) !!}
                @else
                {!! Form::select('permanent_district_id', $districtArr,null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId']) !!}
                @endif
            </div>
            <div class="col-md-6" id="showThanaPermanent">
                @if(!empty($existingData->permanent_thana_id))
                {!! Form::select('permanent_thana_id', $thanaList, isset($existingData->permanent_thana_id)? $existingData->permanent_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId']) !!}
                @else
                {!! Form::select('permanent_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId']) !!}
                @endif
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-2 col-md-9">
            <div class="col-md-6">
                {!! Form::text('permanent_post_office',isset($existingData->permanent_post_office)? $existingData->permanent_post_office : null,['class'=>'form-control','id'=>'permanentPostOffice','placeholder' => 'Post Office']) !!}
            </div>
            <div class="col-md-6">
                {!! Form::text('permanent_post_code',isset($existingData->permanent_post_code)? $existingData->permanent_post_code : null,['class'=>'form-control integer-only','id'=>'permanentPostCode','placeholder' => 'Post Code']) !!}
            </div>
        </div>
    </div>
    <div class="form-group">
        <div class="col-md-offset-2 col-md-9">
            <div class="col-md-12">
                {!! Form::text('permanent_vil_road_house',isset($existingData->permanent_vil_road_house)? $existingData->permanent_vil_road_house : null,['class'=>'form-control','id'=>'permanentVillReoadHouse','placeholder' => 'Village / Road & Hosue']) !!}
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="presentAddress">@lang('label.PRESENT_ADDRESS'):</label>
        <div class="col-md-6">
            <div class="md-checkbox-inline">
                <div class="md-checkbox">
                    {!! Form::checkbox('same_as_permanent', 1, !empty($existingData->same_as_permanent) ? true : false, ['class' => 'md-check','id' => 'sameAsPermanent']) !!}
                    <label for="sameAsPermanent">
                        <span></span>
                        <span class="check"></span>
                        <span class="box"></span>@lang('label.SAME_AS_PERMANENT_ADDRESS')
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div id="presentAddressInfo">
        <div class="form-group">
            <div class="col-md-offset-2 col-md-9">
                <div class="col-md-6">
                    {!! Form::select('present_country_id', $countryArr, 18 , ['class' => 'form-control js-source-states', 'id' => 'presentCountryId']) !!}
                </div>
                <div class="col-md-6" id="showDivisionPresent">
                    {!! Form::select('present_division_id', $divisionArr, isset($existingData->present_division_id)? $existingData->present_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDivisionId']) !!}
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-offset-2 col-md-9">
                <div class="col-md-6" id="showDistrictPresent">
                    @if(!empty($existingData->present_district_id))
                    {!! Form::select('present_district_id', $districtList, isset($existingData->present_district_id)? $existingData->present_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId']) !!}
                    @else
                    {!! Form::select('present_district_id', $districtArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId']) !!}
                    @endif
                </div>
                <div class="col-md-6" id="showThanaPresent">
                    @if(!empty($existingData->present_thana_id))
                    {!! Form::select('present_thana_id', $thanaList, isset($existingData->present_thana_id)? $existingData->present_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId']) !!}
                    @else
                    {!! Form::select('present_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId']) !!}
                    @endif
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-offset-2 col-md-9">
                <div class="col-md-6">
                    {!! Form::text('present_post_office',isset($existingData->present_post_office)? $existingData->present_post_office : null,['class'=>'form-control','id'=>'presentPostOffice','placeholder' => 'Post Office']) !!}
                </div>
                <div class="col-md-6">
                    {!! Form::text('present_post_code',isset($existingData->present_post_code)? $existingData->present_post_code : null,['class'=>'form-control integer-only','id'=>'presentPostCode','placeholder' => 'Post Code']) !!}
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-offset-2 col-md-9">
                <div class="col-md-12">
                    {!! Form::text('present_vil_road_house',isset($existingData->present_vil_road_house)? $existingData->present_vil_road_house : null,['class'=>'form-control','id'=>'presentVilReoadHouse','placeholder' => 'Village / Road & Hosue']) !!}
                </div>
            </div>
        </div>
    </div>    --}}
    <div id="permanentAddressInfo">
      
        <div class="form-group">
            <div class=" col-md-12">
                {{-- <div class="col-md-6">
                    {!! Form::select('permanent_country_id', $countryArr, 18, ['class' => 'form-control js-source-states', 'id' => 'permanentCountryId','tabindex'=>'1']) !!}
                </div> --}}
                
                <label class="col-md-2 control-label" for="permanentDivisionId">@lang('label.DIVISION'):</label>
                <div class="col-md-4" id="showDivisionPermanent">
                   
                    {!! Form::select('permanent_division_id', $divisionArr, isset($prevRecruitData->permanent_division_id)? $prevRecruitData->permanent_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId','tabindex'=>'2']) !!}
                </div>
                <label class="col-md-2 control-label" for="permanentDistrictId">@lang('label.DISTRICT'):</label>
                <div class="col-md-4"  id='showDistrictPermanent'>
                    @if(!empty($prevRecruitData->permanent_district_id))
                    {!! Form::select('permanent_district_id', $districtList, isset($prevRecruitData->permanent_district_id)? $prevRecruitData->permanent_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId','tabindex'=>'3']) !!}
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
                    @if(!empty($prevRecruitData->permanent_thana_id))
                    {!! Form::select('permanent_thana_id', $thanaList, isset($prevRecruitData->permanent_thana_id)? $prevRecruitData->permanent_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                    @else
                    {!! Form::select('permanent_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                    @endif
                </div>
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_OFFICE'):</label>
                <div class="col-md-4">
                    {!! Form::text('permanent_post_office',isset($prevRecruitData->permanent_post_office)? $prevRecruitData->permanent_post_office : null,['class'=>'form-control','id'=>'permanentPostOffice','placeholder' => 'Post Office','tabindex'=>'5']) !!}
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-md-12">
            
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_CODE'):</label>
                <div class="col-md-4">
                    {!! Form::text('permanent_post_code',isset($prevRecruitData->permanent_post_code)? $prevRecruitData->permanent_post_code : null,['class'=>'form-control integer-only','id'=>'permanentPostCode','placeholder' => 'Post Code','tabindex'=>'6']) !!}
                </div>
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.VILLAGE'):</label>
                <div class="col-md-4">
                    {!! Form::text('permanent_vil_road_house',isset($prevRecruitData->permanent_vil_road_house)? $prevRecruitData->permanent_vil_road_house : null,['class'=>'form-control','id'=>'permanentVillReoadHouse','placeholder' => 'Village / Road & Hosue','tabindex'=>'7']) !!}
                </div>
            </div>
        </div>
  
        <div class="form-group">
            <label class="col-md-3 control-label " for="presentAddress">@lang('label.PRESENT_ADDRESS'):</label>
            <div class="col-md-6">
                <div class="md-checkbox-inline">
                    <div class="md-checkbox">
                        {!! Form::checkbox('same_as_permanent', 1, !empty($prevRecruitData->same_as_permanent) ? true : false, ['class' => 'md-check','id' => 'sameAsPermanent']) !!}
                        <label for="sameAsPermanent">
                            <span></span>
                            <span class="check"></span>
                            <span class="box" tabindex="8"></span>@lang('label.SAME_AS_PERMANENT_ADDRESS')
                        </label>
                    </div>
                </div>
            </div>
    </div>
    <div id="presentAddressInfo">
        <div class="form-group">
            <div class="col-md-12">
                {{-- <div class="col-md-6">
                    {!! Form::select('present_country_id', $countryArr, 18 , ['class' => 'form-control js-source-states', 'id' => 'presentCountryId','tabindex'=>'9']) !!}
                </div> --}}
                <label class="col-md-2 control-label" for="permanentDivisionId">@lang('label.DIVISION'):</label>
                <div class="col-md-4" id="showDivisionPresent">
                    {!! Form::select('present_division_id', $divisionArr, isset($prevRecruitData->present_division_id)? $prevRecruitData->present_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDivisionId','tabindex'=>'10']) !!}
                </div>
                <label class="col-md-2 control-label" for="permanentDistrictId">@lang('label.DISTRICT'):</label>
                <div class="col-md-4" id="showDistrictPresent">
                    @if(!empty($prevRecruitData->present_district_id))
                    {!! Form::select('present_district_id', $districtList, isset($prevRecruitData->present_district_id)? $prevRecruitData->present_district_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId','tabindex'=>'11']) !!}
                    @else
                    {!! Form::select('present_district_id', $districtArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId','tabindex'=>'11']) !!}
                    @endif
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class=" col-md-12">
           
                <label class="col-md-2 control-label" for="permanentThanaId">@lang('label.THANA'):</label>
                <div class="col-md-4" id="showThanaPresent">
                    @if(!empty($prevRecruitData->present_thana_id))
                    {!! Form::select('present_thana_id', $thanaList, isset($prevRecruitData->present_thana_id)? $prevRecruitData->present_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId','tabindex'=>'12']) !!}
                    @else
                    {!! Form::select('present_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId','tabindex'=>'12']) !!}
                    @endif
                </div>
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_OFFICE'):</label>
                <div class="col-md-4">
                    {!! Form::text('present_post_office',isset($prevRecruitData->present_post_office)? $prevRecruitData->present_post_office : null,['class'=>'form-control','id'=>'presentPostOffice','placeholder' => 'Post Office','tabindex'=>'13']) !!}
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class=" col-md-12">
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_CODE'):</label>
                <div class="col-md-4">
                    {!! Form::text('present_post_code',isset($prevRecruitData->present_post_code)? $prevRecruitData->present_post_code : null,['class'=>'form-control integer-only','id'=>'presentPostCode','placeholder' => 'Post Code','tabindex'=>'14']) !!}
                </div>
                <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.VILLAGE'):</label>
                <div class="col-md-4">
                    {!! Form::text('present_vil_road_house',isset($prevRecruitData->present_vil_road_house)? $prevRecruitData->present_vil_road_house : null,['class'=>'form-control','id'=>'presentVilReoadHouse','placeholder' => 'Village / Road & Hosue','tabindex'=>'15']) !!}
                </div>
            </div>
        </div>
      
    </div>  



</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="relativeButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}
<script type="text/javascript">
$(function () {
    <?php
    if (!empty($existingData->same_as_permanent)) {
    ?>
    $('#presentAddressInfo').hide();
    return false;
    <?php } ?>

});
</script>