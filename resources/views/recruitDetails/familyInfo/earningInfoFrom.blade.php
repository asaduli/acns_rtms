<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($existingData->id) ? __('label.ADD_EARNING_MEMBER_INFORMATION') : __('label.UPDATE_EARNING_MEMBER_INFORMATION') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'earningInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="relation_family_id">@lang('label.RELATION'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::select('relation_family_id', $familyRelationArr, isset($existingData->relation_family_id)? $existingData->relation_family_id : null, ['class' => 'form-control js-source-states', 'id' => 'familyRelId']) !!}
        </div>
        <label class="col-md-2 control-label" for="name">@lang('label.NAME'):<span class="text-danger">*</span></label>
        <div class="col-md-4">
            {!! Form::text('name',isset($existingData->name)? $existingData->name : null,['class'=>'form-control','id'=>'name','autocomplete' => 'off']) !!}
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="mobile">@lang('label.MOBILE'):</label>
        <div class="col-md-4">
            {!! Form::number('mobile',isset($existingData->mobile)? $existingData->mobile : null,['class'=>'form-control','id'=>'mobile']) !!}
        </div>
        <label class="col-md-2 control-label" for="professionId">@lang('label.PROFESSION'):</label>
        <div class="col-md-4">
            {!! Form::select('profession_id', $professionArr, isset($existingData->profession_id)? $existingData->profession_id : null, ['class' => 'form-control js-source-states', 'id' => 'professionId']) !!}
        </div>
    </div>
    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="natureOfBusiness">@lang('label.NATURE_OF_BUSINESS'):</label>
        <div class="col-md-4">
            {!! Form::text('nature_of_business',isset($existingData->nature_of_business)? $existingData->nature_of_business : null,['class'=>'form-control','id'=>'natureOfBusiness']) !!}
        </div>

        <label class="col-md-2 control-label" for="monthlyIncome">@lang('label.MONTHLY_INCOME'):</label>
        <div class="col-md-4">
            {!! Form::text('monthly_income',isset($existingData->monthly_income)? $existingData->monthly_income : null,['class'=>'form-control','id'=>'monthlyIncome']) !!}
        </div>
    </div> 



    <div class="form-group">
        <label class="col-md-3 control-label" for="detailAddress">@lang('label.DETAIL_ADDRESS'):</label>
        @if(!empty($prevRelationList))
        <div class="">
            <div class="col-md-3">
                <div class="md-checkbox-inline">
                    <div class="md-checkbox">
                        {!! Form::checkbox('copy_from', 1, !empty($existingData->copy_from) ? true : false, ['class' => 'md-check','id' => 'detailCopyFrom']) !!}
                        <label for="detailCopyFrom">
                            <span></span>
                            <span class="check"></span>
                            <span class="box"></span>@lang('label.COPY_FROM')
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                {!! Form::select('copy_from_ralation_id', $prevRelationList, isset($existingData->copy_from_ralation_id)? $existingData->copy_from_ralation_id : null, ['class' => 'form-control js-source-states', 'id' => 'prevRelationId']) !!}
            </div>
        </div>
        @endif
    </div>
    <div id="detailAddress">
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
    </div>






    <div class="form-group col-md-12">
        <label class="col-md-2 control-label" for="remarks">@lang('label.REMARKS'):</label>
        <div class="col-md-6">
            {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
        </div>
    </div>
    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="info_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="infoId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="earningButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($existingData->id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}
<script type="text/javascript">
    <?php
if (!empty($existingData->copy_from)) {
    ?>
        $('#detailAddress').hide();
<?php } ?>
    
    // Permanent Country Wise Division Load
    $(document).on('change', '#permanentCountryId', function (e) {
    var countryId = $(this).val();
    if (countryId != '18'){
    $('#permanentDivisionId').html('0');
    } else{
    $.ajax({
    url: "{{ URL::to('recruitDetails/getCountryWiseDivision') }}",
            type: "POST",
            dataType: "json",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
            country_id: countryId,
                    type : 1 // Type 1 for Permanent Address
            },
            beforeSend: function() {
            App.blockUI({boxed: true,zIndex: 20000,});
            },
            success: function(res) {
            $('#showDivisionPermanent').html(res.html);
            $('.js-source-states').select2();
            App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {

            var errorsHtml = '';
            if (jqXhr.status == 400) {
            var errors = jqXhr.responseJSON.message;
            $.each(errors, function(key, value) {
            errorsHtml += '<li>' + value[0] + '</li>';
            });
            toastr.error(errorsHtml, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 500) {
            toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 401) {
            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            }
            $('#showDivisionPermanent').html('0');
            }
    });
    }
    });
    // EOF --Permanent Country Wise Division Load

    // Permanent Division Wise District Load
    $(document).on('change', '#permanentDivisionId', function (e) {
    var divisionId = $(this).val();
    $.ajax({
    url: "{{ URL::to('recruitDetails/getDivisionWiseDistrict') }}",
            type: "POST",
            dataType: "json",
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
            division_id: divisionId,
                    type : 1 // Type 1 for Permanent Address
            },
            beforeSend: function() {
            App.blockUI({boxed: true,zIndex: 20000,});
            },
            success: function(res) {
            $('#showDistrictPermanent').html(res.html);
            $('.js-source-states').select2();
            App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {

            var errorsHtml = '';
            if (jqXhr.status == 400) {
            var errors = jqXhr.responseJSON.message;
            $.each(errors, function(key, value) {
            errorsHtml += '<li>' + value[0] + '</li>';
            });
            toastr.error(errorsHtml, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 500) {
            toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 401) {
            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            }
            $('#showDistrictPermanent').html('0');
            }
    });
    });
    // EOF --Permanent Division Wise District Load


    // Permanent District Wise Thana
    $(document).on('change', '#permanentDistrictId', function (e) {
    var districtId = $(this).val();
    $.ajax({
    url: "{{ URL::to('recruitDetails/getDistrictWiseThana') }}",
            type: "POST",
            dataType: "json",
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
            district_id: districtId,
                    type : 1 // Type 1 for Permanent Address
            },
            beforeSend: function() {
            App.blockUI({boxed: true,zIndex: 20000,});
            },
            success: function(res) {
            $('#showThanaPermanent').html(res.html);
            $('.js-source-states').select2();
            App.unblockUI();
            },
            error: function(jqXhr, ajaxOptions, thrownError) {

            var errorsHtml = '';
            if (jqXhr.status == 400) {
            var errors = jqXhr.responseJSON.message;
            $.each(errors, function(key, value) {
            errorsHtml += '<li>' + value[0] + '</li>';
            });
            toastr.error(errorsHtml, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 500) {
            toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {"closeButton": true, "positionClass": "toast-top-right"});
            } else if (jqXhr.status == 401) {
            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading, {"closeButton": true, "positionClass": "toast-top-right"});
            }
            $('#showThanaPermanent').html('0');
            }
    });
    });
    // EOF --Permanent District Wise Thana
</script>