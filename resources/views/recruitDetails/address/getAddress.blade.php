<div class="modal-header clone-modal-header ">
    <button type="button" data-dismiss="modal" tabindex="-1" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {{ empty($request->address_id)? __('label.CREATE_RECRUIT_ADDRESS') : __('label.UPDATE_RECRUIT_ADDRESS')}}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'recruitInformation')) }}
{{csrf_field()}}
<div class="modal-body">

    <!-------------------------->
    <div class="form-group">
        <label class="col-md-4  " for="permanentAddress">@lang('label.PERMANENT_ADDRESS'):<span class="text-danger">*</span></label>
    </div>
    <div class="form-group">
        <div class=" col-md-12">
            {{-- <div class="col-md-6">
                {!! Form::select('permanent_country_id', $countryArr, 18, ['class' => 'form-control js-source-states', 'id' => 'permanentCountryId','tabindex'=>'1']) !!}
            </div> --}}
            
            <label class="col-md-2 control-label" for="permanentDivisionId">@lang('label.DIVISION'):<span class="text-danger">*</span></label>
            <div class="col-md-4" id="showDivisionPermanent">
               
                {!! Form::select('permanent_division_id', $divisionArr, isset($prevRecruitData->permanent_division_id)? $prevRecruitData->permanent_division_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId','tabindex'=>'2']) !!}
            </div>
            <label class="col-md-2 control-label" for="permanentDistrictId">@lang('label.DISTRICT'):<span class="text-danger">*</span></label>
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


          <label class="col-md-2 control-label" for="permanentThanaId">@lang('label.THANA'):<span class="text-danger">*</span></label>
            <div class="col-md-4" id="showThanaPermanent">
                @if(!empty($prevRecruitData->permanent_thana_id))
                {!! Form::select('permanent_thana_id', $thanaList, isset($prevRecruitData->permanent_thana_id)? $prevRecruitData->permanent_thana_id : null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                @else
                {!! Form::select('permanent_thana_id', $thanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId','tabindex'=>'4']) !!}
                @endif
            </div>
            <label class="col-md-2 control-label" for="permanentPostOffice">@lang('label.POST_OFFICE'):<span class="text-danger">*</span></label>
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
        <label class=" col-md-4 control-label">@lang('label.INSERT_BORDER_FROM_PERMANENT_ADDRESS'):</label>
        <div class="col-md-4">
            {!! Form::text('border_from_permanent_address',isset($prevRecruitData->border_from_permanent_address)? $prevRecruitData->border_from_permanent_address : null,['class'=>'form-control integer-decimal-only','id'=>'borderFromPermanentAddress','tabindex'=>'8']) !!}
        </div>
        @lang('label.KM')
    </div>
    <div class="form-group">
        <label class="col-md-4 " for="presentAddress">@lang('label.PRESENT_ADDRESS'):</label>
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
        <div class="form-group">
            <label class=" col-md-4 ">@lang('label.INSERT_BORDER_FROM_PRESENT_ADDRESS')</label>
            <div class="col-md-4">
                {!! Form::text('border_from_present_address',isset($prevRecruitData->border_from_present_address)? $prevRecruitData->border_from_present_address : null,['class'=>'form-control integer-decimal-only','id'=>'borderFromPresentAddress','tabindex'=>'17']) !!}
            </div>
            @lang('label.KM')
        </div>
    </div>   
    <!-------------------------->


    <input type="hidden" name="recruit_id" value="{{!empty($prevRecruitData->recruit_id)? $prevRecruitData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="address_id" value="{{!empty($prevRecruitData->id)? $prevRecruitData->id :''}}" id="addressId"/>
</div>
<div class="text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" tabindex="18" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green getrecruitAddress" tabindex="19" name="{!! ($request->type == 'Create')?  __('label.SAVE'): __('label.UPDATE') !!}"><i class="fa fa-check"></i>
            {{  empty($request->address_id)  ?  __('label.SAVE'): __('label.UPDATE') }}
        </button>
    </div>

</div>

<link href="{{asset('public/assets/global/plugins/select2/css/select2-bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}


<script type="text/javascript">
    $(function () {


<?php
if (!empty($prevRecruitData->same_as_permanent)) {
    ?>
        $('#presentAddressInfo').hide();
        return false;
<?php } ?>
    });
</script>