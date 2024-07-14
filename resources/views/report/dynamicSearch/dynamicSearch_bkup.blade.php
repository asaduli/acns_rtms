
<div id="mySidenav" class="sidenav">
    <div class="dynamic-border-style">
        <span class="dynamic-title">@lang('label.DYNAMIC_SEARCH')</span>
        <span><a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a></span>
    </div>
    <div class="margin-top-20">
        <!--form start-->
        {!! Form::open(array('group' => 'form', 'url' => 'dynamicSearch/filter','class' => 'form-horizontal')) !!}

        <div class="dynamic-padding-5">
            <table>
                <tbody>
                    <tr>
                        <td width="50%"> 
                            @lang('label.RECT_NO'): 
                        </td>
                        <td width="50%">
                            {!! Form::text('recruit_no', Request::get('recruit_no'), ['class' => 'dynamic-form-control width-100 tooltips', 'id' => 'recruitNo', 'title' =>__('label.FORMAT_SUPPORT'),'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="armyNo">@lang('label.ARMY_NO')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('army_no', Request::get('army_no'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10', 'id' => 'armyNo', 'title' => 'Army No','autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="filSearch">@lang('label.NAME')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('fil_search', Request::get('fil_search'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10', 'id' => 'filSearch', 'title' => 'Name', 'list' =>'recruitName', 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="dateOfBirth">@lang('label.DT_OF_BIRTH')</label>:
                        </td>
                        <td width="50%">
                            <div class="input-group date datepicker">
                                {!! Form::text('date_of_birth', Request::get('date_of_birth'), ['id'=> 'dateOfBirth','title'=>__('label.DATE_OF_BIRTH'), 'class' => 'form-control tooltips tooltips margin-top-10', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) !!} 
                                <span class="input-group-btn ">
                                    <button class="btn default reset-date tooltips margin-top-10" type="button" remove="dateOfBirth">
                                        <i class="fa fa-times"></i>
                                    </button>
                                    <button class="btn default date-set tooltips margin-top-10" type="button">
                                        <i class="fa fa-calendar"></i>
                                    </button>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="nidNo">@lang('label.NID')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('nid_no', Request::get('nid_no'), ['id'=> 'nidNo', 'class' => 'dynamic-form-control width-100 integer-decimal-only tooltips margin-top-10','title'=>__('label.NID'), 'autocomplete' => 'off']) !!} 
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="birthCertificateNo">@lang('label.BIRTH_CERT_NO')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('birth_certificate_no',  Request::get('birth_certificate_no'), ['id'=> 'birthCertificateNo', 'class' => 'dynamic-form-control width-100 integer-decimal-only tooltips margin-top-10','title'=>__('label.BIRTH_CERT_NO'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="height">@lang('label.HT')</label>:
                        </td>
                        <td width="50%">
                            <div class="input-group">
                                <div>
                                    <span>{!! Form::text('height', Request::get('height'), ['id'=> 'height', 'class' => 'form-control dynamic-input-w-style tooltips margin-top-10','placeholder'=>'Feet','title'=>__('label.HEIGHT'), 'autocomplete' => 'off']) !!}</span><span class="btn default margin-top-10">@lang('label.To')</span>
                                    <span>{!! Form::text('height_to', Request::get('height_to'), ['id'=> 'heightTo', 'class' => 'dynamic-form-control width-40 tooltips margin-top-10','placeholder'=>'Feet','title'=>__('label.HEIGHT'), 'autocomplete' => 'off']) !!}</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="email">@lang('label.EMAIL')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::email('email', Request::get('email'), ['id'=> 'email', 'class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.EMAIL'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="mobileNo">@lang('label.MOBILE')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('mobile_no',  Request::get('mobile_no'), ['id'=> 'mobileNo', 'class' => 'dynamic-form-control width-100 integer-decimal-only tooltips margin-top-10','title'=>__('label.MOBILE'), 'autocomplete' => 'off']) !!} 
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="transUnit">@lang('label.TRANSFERRED_UNIT')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::text('trans_unit',  Request::get('trans_unit'), ['id'=> 'transUnit', 'class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.TRANSFERRED_UNIT'), 'autocomplete' => 'off']) !!} 
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="ifc_mark">@lang('label.IDENT_MK')</label>:
                        </td>
                        <td width="50%">
                            {!! Form::text('ifc_mark',  Request::get('ifc_mark'), ['id'=> 'ifc_mark', 'class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.IDENTIFICATION_MARK'), 'autocomplete' => 'off']) !!} 
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="recruitTrade">@lang('label.RECT_TRADE')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('recruit_trade', $tradeList,  Request::get('recruit_trade'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.RECRUIT_TRADE'), 'id' => 'recruitTrade']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="religionId">@lang('label.RELIGION')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('religion_id', $religionList,  Request::get('religion_id'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.RELIGION'), 'id' => 'religionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="batchId">@lang('label.BATCH')</label>:&nbsp;
                        </td>
                        <td width="50%">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.BATCH'), 'id' => 'batchId']) !!}
                        </td>
                    </tr>
                    @if(in_array(Auth::user()->group_id, ['1', '2', '3']))
                    <tr>
                        <td width="50%"> 
                            <label for="centerId">@lang('label.CENTER')</label>:
                        </td>
                        <td width="50%">
                            {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.CENTER'), 'id' => 'centerId']) !!}
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td width="50%"> 
                            <label for="armsSvcId">@lang('label.ARMS_SERVICES')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('arms_svc_id', $armsServiceList, Request::get('arms_svc_id'),['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.ARMS_SERVICES'), 'id' => 'armsSvcId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="tradeId">@lang('label.ALLOCATE_TRADE')</label>:
                        </td>
                        <td width="50%">
                            {!! Form::select('trade_id', $allocteTradeList,  Request::get('trade_id'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.ALLOCATE_TRADE'), 'id' => 'tradeId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="skillId">@lang('label.SKILL')</label>:
                        </td>
                        <td width="50%">
                            {!! Form::select('skill_id', $skillList, Request::get('skill_id'),['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.SKILL'), 'id' => 'skillId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="presentDivisionId">@lang('label.DIV')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('division_id', $divisionList, Request::get('division_id'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.DIVISION'), 'id' => 'presentDivisionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="permanentDistrictId">@lang('label.DIST')</label>:&nbsp;
                        </td>
                        <td width="50%">
                            {!! Form::select('district_id', $districtList,Request::get('district_id'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.DISTRICT'), 'id' => 'permanentDistrictId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="permanentThanaId">@lang('label.THANA')</label>: &nbsp;
                        </td>
                        <td width="50%">
                            {!! Form::select('thana_id', $thanaList,  Request::get('thana_id'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.THANA'), 'id' => 'permanentThanaId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="borderFromAddress">@lang('label.BORDER_DSTN')</label>: 
                        </td>
                        <td width="50%">
                            <div class="input-group">
                                <div>
                                    {!! Form::text('border_dist', Request::get('border_dist'),['class'=>'form-control dynamic-input-w-style integer-decimal-only tooltips margin-top-10','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderFromAddress']) !!}
                                    <span class="btn default margin-top-10">@lang('label.To')</span>
                                    {!! Form::text('bor_dist_to', Request::get('bor_dist_to'),['class'=>'dynamic-form-control integer-decimal-only tooltips width-40 margin-top-10','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderDistto']) !!}
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="academicId">@lang('label.ACADEMIC_LEVEL')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('academic_level_id', $academicLevelList, Request::get('academic_level_id'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.ACADEMIC_LEVEL'), 'id' => 'academicId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="boardId">@lang('label.BOARD')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('board_id', $boardList, Request::get('board_id'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.BOARD'), 'id' => 'boardId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="division">@lang('label.DIV')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('edu_division', $eduDivisionList, Request::get('edu_division'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.DIVISION'), 'id' => 'division']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="gradeId">@lang('label.GRADE')</label>: 
                        </td>
                        <td width="50%">
                            <div>
                                {!! Form::select('grade_id', $gradeList, Request::get('grade_id'), ['class' =>'dynamic-select-form-control-left width-42 tooltips margin-top-10','title'=>__('label.GRADE'), 'id' => 'gradeId']) !!}
                                <span class="btn default margin-top-10">@lang('label.To')</span>
                                {!! Form::select('grade_id_to', $gradeList, Request::get('grade_id_to'), ['class' =>'dynamic-select-form-control-right width-40 tooltips margin-top-10','title'=>__('label.GRADE'), 'id' => 'gradeIdTo']) !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="residence">@lang('label.RESIDENCE')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('residence', $residenceList, Request::get('residence'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10','title'=>__('label.RESIDENCE'), 'id' => 'residence']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="marital_status">@lang('label.MARITAL_STATUS')</label>:
                        </td>
                        <td width="50%">
                            {!! Form::select('marital_status', $maritalStatusList, Request::get('marital_status'), ['class' =>'dynamic-form-control width-100 tooltips margin-top-10 margin-bottom-10','title'=>__('label.MARITAL_STATUS'), 'id' => 'marital_status']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="civilCaseCatId">@lang('label.CIVIL_CASE_CAT'):</label>
                        </td>
                        <td width="50%">
                            {!! Form::select('case_id',$civilCaseCatList, Request::get('case_id'), ['class' => 'form-control  width-100 tooltips margin-top-10','title'=>__('label.CIVIL_CASE_CATEGORY'), 'id' => 'civilCaseCatId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="professionId">@lang('label.PROFESSION') (@lang('label.FAMILY_MEMBER')):</label>
                        </td>
                        <td width="50%">
                            {!! Form::select('profession_id', $professionList, Request::get('profession_id'), ['class' => 'form-control width-100 tooltips margin-top-10','title'=>__('label.FAMILY_MEMBER'), 'id' => 'professionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="familyRelId">@lang('label.RELATION') (@lang('label.MAIN_EARNING_MEMBER')):</label>
                        </td>
                        <td width="50%">
                            {!! Form::select('rel_fm_id', $familyRelationList,Request::get('rel_fm_id'), ['class' => 'dynamic-form-control tooltips width-100 margin-top-10','title'=>__('label.MAIN_EARNING_MEMBER'), 'id' => 'familyRelId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="status">@lang('label.VERIFICATION')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('vf_status', $verificationList,Request::get('vf_status'), ['class' => 'dynamic-form-control width-100 tooltips margin-top-10 margin-bottom-10','title'=>__('label.VERIFICATION'), 'id' => 'status']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%"> 
                            <label for="status">@lang('label.COY')</label>: 
                        </td>
                        <td width="50%">
                            {!! Form::select('company_id', $companyList,Request::get('company_id'), ['class' => 'form-control js-source-states tooltips margin-top-10','title'=>__('label.COMPANY'), 'id' => 'status']) !!}
                        </td>
                    </tr>

                    <tr>
                        <td width="100%">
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
                        </td>
                    </tr>
                </tbody>
        </table>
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