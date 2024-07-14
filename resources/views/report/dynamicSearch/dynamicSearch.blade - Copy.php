
<div id="mySidenav" class="sidenav">
    <div class="dynamic-border-style">
        <span class="dynamic-title">@lang('label.DYNAMIC_SEARCH')</span>
        <span><a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a></span>
    </div>
    <div class="margin-top-20">
        <!--form start-->
        {!! Form::open(array('group' => 'form', 'url' => 'dynamicSearch/filter','class' => 'form-horizontal')) !!}

        <div class="dynamic-padding-5">
            
            <div>
                @lang('label.RECT_NO'): {!! Form::text('recruit_no', Request::get('recruit_no'), ['class' => 'dynamic-form-control dyn-input-w-1 tooltips', 'id' => 'recruitNo', 'title' =>__('label.FORMAT_SUPPORT'),'autocomplete' => 'off']) !!}
            </div>
            <div class="margin-top-10">
                <label for="armyNo">@lang('label.ARMY_NO')</label>: 
                {!! Form::text('army_no', Request::get('army_no'), ['class' => 'dynamic-form-control dyn-input-w-2 tooltips', 'id' => 'armyNo', 'title' => 'Army No','autocomplete' => 'off']) !!}
            </div>

            <div class="margin-top-10"> 
                <label for="filSearch">@lang('label.NAME')</label>: 
                {!! Form::text('fil_search', Request::get('fil_search'), ['class' => 'dynamic-form-control dyn-input-w-3
                tooltips', 'id' => 'filSearch', 'title' => 'Name', 'list' =>
                'recruitName', 'autocomplete' => 'off']) !!}
            </div>
            <div class="margin-top-10">
                <label for="dateOfBirth">@lang('label.DATE_OF_BIRTH')</label>: 
                <div class="input-group date datepicker">
                    {!! Form::text('date_of_birth', Request::get('date_of_birth'), ['id'=> 'dateOfBirth','title'=>__('label.DATE_OF_BIRTH'), 'class' => 'form-control tooltips', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) !!} 
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="dateOfBirth">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
            </div>

            <div class="margin-top-10">
                <label for="nidNo">@lang('label.NID')</label>: 
                {!! Form::text('nid_no', Request::get('nid_no'), ['id'=> 'nidNo', 'class' => 'dynamic-form-control dyn-input-w-4 integer-decimal-only tooltips','title'=>__('label.NID'), 'autocomplete' => 'off']) !!} 
            </div>
            <div class="margin-top-10">
                <label for="birthCertificateNo">@lang('label.BIRTH_CERT_NO')</label>: 
                {!! Form::text('birth_certificate_no',  Request::get('birth_certificate_no'), ['id'=> 'birthCertificateNo', 'class' => 'dynamic-form-control dyn-input-w-5 integer-decimal-only tooltips','title'=>__('label.BIRTH_CERT_NO'), 'autocomplete' => 'off']) !!}
            </div>
            <div class="margin-top-10">
                <div class="input-group">
                    <label for="height">@lang('label.HEIGHT')</label>:
                    <div>
                        <span>{!! Form::text('height', Request::get('height'), ['id'=> 'height', 'class' => 'form-control dynamic-input-w-style tooltips','placeholder'=>'Feet','title'=>__('label.HEIGHT'), 'autocomplete' => 'off']) !!}</span><span class="btn default">@lang('label.To')</span>
                        <span>{!! Form::text('height_to', Request::get('height_to'), ['id'=> 'heightTo', 'class' => 'dynamic-form-control tooltips','placeholder'=>'Feet','title'=>__('label.HEIGHT'), 'autocomplete' => 'off']) !!}</span>
                    </div>
                </div>
            </div>
            <div class="margin-top-10">
                <label for="email">@lang('label.EMAIL')</label>: 
                {!! Form::email('email', Request::get('email'), ['id'=> 'email', 'class' => 'dynamic-form-control dyn-input-w-3 tooltips','title'=>__('label.EMAIL'), 'autocomplete' => 'off']) !!}
            </div>
            <div class="margin-top-10">
                <label for="mobileNo">@lang('label.MOBILE')</label>: 
                {!! Form::text('mobile_no',  Request::get('mobile_no'), ['id'=> 'mobileNo', 'class' => 'dynamic-form-control dyn-input-w-6 integer-decimal-only tooltips','title'=>__('label.MOBILE'), 'autocomplete' => 'off']) !!} 
            </div> 
            <div class="margin-top-10">
                <label for="transUnit">@lang('label.TRANSFERRED_UNIT')</label>: 
                {!! Form::text('trans_unit',  Request::get('trans_unit'), ['id'=> 'transUnit', 'class' => 'dynamic-form-control dyn-input-w-7 tooltips','title'=>__('label.TRANSFERRED_UNIT'), 'autocomplete' => 'off']) !!} 
            </div> 
            <div class="margin-top-10">
                <label for="ifc_mark">@lang('label.IDENTIFICATION_MARK')</label>:
                {!! Form::text('ifc_mark',  Request::get('ifc_mark'), ['id'=> 'ifc_mark', 'class' => 'dynamic-form-control dyn-input-w-8 tooltips','title'=>__('label.IDENTIFICATION_MARK'), 'autocomplete' => 'off']) !!} 
            </div> 
            <div class="margin-top-10">
                <label for="recruitTrade">@lang('label.RECRUIT_TRADE')</label>: 
                {!! Form::select('recruit_trade', $tradeList,  Request::get('recruit_trade'), ['class' => 'dynamic-form-control dyn-input-w-5 tooltips','title'=>__('label.RECRUIT_TRADE'), 'id' => 'recruitTrade']) !!}
            </div>
            <div class="margin-top-10">
                <label for="religionId">@lang('label.RELIGION')</label>: 
                {!! Form::select('religion_id', $religionList,  Request::get('religion_id'), ['class' => 'dynamic-form-control dyn-input-w-9 tooltips','title'=>__('label.RELIGION'), 'id' => 'religionId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="batchId">@lang('label.BATCH')</label>:&nbsp;
                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'dynamic-form-control dyn-input-w-3 tooltips','title'=>__('label.BATCH'), 'id' => 'batchId']) !!}
            </div>
            @if(in_array(Auth::user()->group_id, ['1', '2', '3']))
            <div class="margin-top-10">
                <label for="centerId">@lang('label.CENTER')</label>: 
                {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>'dynamic-form-control dyn-input-w-6 tooltips','title'=>__('label.CENTER'), 'id' => 'centerId']) !!}
            </div>
            @endif
            <div class="margin-top-10">
                <label for="armsSvcId">@lang('label.ARMS_SERVICES')</label>: 
                {!! Form::select('arms_svc_id', $armsServiceList, Request::get('arms_svc_id'),['class' => 'dynamic-form-control dyn-input-w-10 tooltips','title'=>__('label.ARMS_SERVICES'), 'id' => 'armsSvcId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="tradeId">@lang('label.ALLOCATE_TRADE')</label>: 
                {!! Form::select('trade_id', $allocteTradeList,  Request::get('trade_id'), ['class' => 'dynamic-form-control dyn-input-w-11 tooltips','title'=>__('label.ALLOCATE_TRADE'), 'id' => 'tradeId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="skillId">@lang('label.SKILL')</label>: 
                {!! Form::select('skill_id', $skillList, Request::get('skill_id'),['class' => 'dynamic-form-control dyn-input-w-12 tooltips','title'=>__('label.SKILL'), 'id' => 'skillId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="presentDivisionId">@lang('label.DIVISION')</label>: 
                {!! Form::select('division_id', $divisionList, Request::get('division_id'), ['class' =>'dynamic-form-control dyn-input-w-13 tooltips','title'=>__('label.DIVISION'), 'id' => 'presentDivisionId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="permanentDistrictId">@lang('label.DISTRICT')</label>:&nbsp;
                {!! Form::select('district_id', $districtList,Request::get('district_id'), ['class' => 'dynamic-form-control dyn-input-w-13 tooltips','title'=>__('label.DISTRICT'), 'id' => 'permanentDistrictId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="permanentThanaId">@lang('label.THANA')</label>: &nbsp;
                {!! Form::select('thana_id', $thanaList,  Request::get('thana_id'), ['class' => 'dynamic-form-control dyn-input-w-13 tooltips','title'=>__('label.THANA'), 'id' => 'permanentThanaId']) !!}
            </div>
            <div class="margin-top-10">
                <div class="input-group">
                    <label for="borderFromAddress">@lang('label.BORDER_DISTANCE')</label>: 
                    <div>
                        {!! Form::text('border_dist', Request::get('border_dist'),['class'=>'form-control dynamic-input-w-style integer-decimal-only tooltips','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderFromAddress']) !!}
                        <span class="btn default">@lang('label.To')</span>
                        {!! Form::text('bor_dist_to', Request::get('bor_dist_to'),['class'=>'dynamic-form-control integer-decimal-only tooltips','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderDistto']) !!}
                    </div>
                </div>
            </div>
            <div class="margin-top-10">
                <label for="academicId">@lang('label.ACADEMIC_LEVEL')</label>: 
                {!! Form::select('academic_level_id', $academicLevelList, Request::get('academic_level_id'), ['class' =>'dynamic-form-control dyn-input-w-7 tooltips','title'=>__('label.ACADEMIC_LEVEL'), 'id' => 'academicId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="boardId">@lang('label.BOARD')</label>: 
                {!! Form::select('board_id', $boardList, Request::get('board_id'), ['class' =>'dynamic-form-control dyn-input-w-14 tooltips','title'=>__('label.BOARD'), 'id' => 'boardId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="division">@lang('label.DIVISION')</label>: 
                {!! Form::select('edu_division', $eduDivisionList, Request::get('edu_division'), ['class' =>'dynamic-form-control dyn-input-w-13 tooltips','title'=>__('label.DIVISION'), 'id' => 'division']) !!}
            </div>
            <div class="margin-top-10">
                <label for="gradeId">@lang('label.GRADE')</label>: 
                <div>
                    {!! Form::select('grade_id', $gradeList, Request::get('grade_id'), ['class' =>'dynamic-select-form-control-left tooltips','title'=>__('label.GRADE'), 'id' => 'gradeId']) !!}
                    <span class="btn default">@lang('label.To')</span>
                    {!! Form::select('grade_id_to', $gradeList, Request::get('grade_id_to'), ['class' =>'dynamic-select-form-control-right tooltips','title'=>__('label.GRADE'), 'id' => 'gradeIdTo']) !!}
                </div>

            </div>
            <div class="margin-top-10">
                <label for="residence">@lang('label.RESIDENCE')</label>: 
                {!! Form::select('residence', $residenceList, Request::get('residence'), ['class' =>'dynamic-form-control dyn-input-w-15 tooltips','title'=>__('label.RESIDENCE'), 'id' => 'residence']) !!}
            </div>
            <div class="margin-top-10">
                <label for="marital_status">@lang('label.MARITAL_STATUS')</label>: 
                {!! Form::select('marital_status', $maritalStatusList, Request::get('marital_status'), ['class' =>'dynamic-form-control dyn-input-w-16 tooltips','title'=>__('label.MARITAL_STATUS'), 'id' => 'marital_status']) !!}
            </div>
            <div class="margin-top-10">
                <label for="civilCaseCatId">@lang('label.CIVIL_CASE_CATEGORY')</label>: 
                {!! Form::select('case_id',$civilCaseCatList, Request::get('case_id'), ['class' => 'form-control js-source-states tooltips','title'=>__('label.CIVIL_CASE_CATEGORY'), 'id' => 'civilCaseCatId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="professionId">@lang('label.PROFESSION') (@lang('label.FAMILY_MEMBER'))</label>: 
                {!! Form::select('profession_id', $professionList, Request::get('profession_id'), ['class' => 'form-control js-source-states tooltips','title'=>__('label.FAMILY_MEMBER'), 'id' => 'professionId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="familyRelId">@lang('label.RELATION') (@lang('label.MAIN_EARNING_MEMBER'))</label>:
                {!! Form::select('rel_fm_id', $familyRelationList,Request::get('rel_fm_id'), ['class' => 'form-control js-source-states tooltips','title'=>__('label.MAIN_EARNING_MEMBER'), 'id' => 'familyRelId']) !!}
            </div>
            <div class="margin-top-10">
                <label for="status">@lang('label.VERIFICATION')</label>: 
                {!! Form::select('vf_status', $verificationList,Request::get('vf_status'), ['class' => 'dynamic-form-control dyn-input-w-17 tooltips','title'=>__('label.VERIFICATION'), 'id' => 'status']) !!}
            </div>
            <div class="margin-top-10">
                <label for="status">@lang('label.COMPANY')</label>: 
                {!! Form::select('company_id', $companyList,Request::get('company_id'), ['class' => 'form-control js-source-states tooltips','title'=>__('label.COMPANY'), 'id' => 'status']) !!}
            </div>
            <div class="margin-top-20">
                <div class="md-checkbox-inline">
                    <div class="md-checkbox">
                        {!! Form::checkbox('show_result', 1, !empty(Request::get('show_result')) ? true : false, ['class' => 'md-check','id' => 'showResult']) !!}
                        <label for="showResult">
                            <span></span>
                            <span class="check"></span>
                            <span class="box"></span>@lang('label.SHOW_RESULT')
                        </label>
                    </div>
                </div>
            </div>

            {!! Form::hidden('column_id_2', $request->column_id) !!}
            <!--submit form-->
            <div class="form margin-top-10 text-center dyn-srch-div-mr-bottom-50">
                <button type="submit"
                        class="btn btn-md green filter-submit border dyn-srch-margin-bottom-3 filter-btn navbar-fixed-bottom dyn-srch-mr-left">
                    <i class="fa fa-search"></i> @lang('label.SEARCH')
                </button>
            </div>

        </div>
        {!! Form::close() !!}
        <!-- End Filter -->
    </div>
</div>