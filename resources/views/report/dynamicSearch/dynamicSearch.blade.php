
<div id="mySidenav" class="sidenav">
    <div class="dynamic-border-style">
        <span class="dynamic-title">@lang('label.DYNAMIC_SEARCH')</span>
        <span><a href="javascript:void(0)" class="closebtn" onclick="closeNav()" id="closeSearchBtn">&times;</a></span>
    </div>
    <div class="margin-top-20">
        <!--form start-->
        {!! Form::open(array('group' => 'form', 'url' => 'dynamicSearch/filter','class' => 'form-horizontal')) !!}

        <div class="dynamic-padding-5">
            <table>
                <tbody>
                   
                    <tr>
                        <td width="50%">
                            <label for="chestNo">@lang('label.CHEST_NO'):</label>
                        </td>
                        <td width="50%" class="for_search_btn_stayed width-180" >
                            {!! Form::text('chest_no', Request::get('chest_no'), [ 'data-placement'=>'bottom', 'class' => 'dynamic-form-control width-inherit tooltips', 'id' => 'chestNo', 'title' =>__('label.CHEST_NO_FORMAT_SUPPORT'),'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="recruitNo" class="label-margin-20">@lang('label.TEMP_NO')</label>:
                        </td>
                        <td width="50%" class="width-180 for_search_btn_stayed">
                            {!! Form::text('recruit_no', Request::get('recruit_no'), ['data-placement'=>'bottom','class' => 'dynamic-form-control width-inherit tooltips margin-top-10', 'id' => 'recruitNo', 'title' => __('label.FORMAT_SUPPORT'),'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
              
                    <tr>
                        <td width="50%">
                            <label for="filSearch" class="label-margin-20">@lang('label.NAME')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::text('fil_search', Request::get('fil_search'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10', 'id' => 'filSearch', 'title' => 'Name', 'list' =>'recruitName', 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="dateOfBirth" class="label-margin-20">@lang('label.DT_OF_BIRTH')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            <div class="input-group date datepicker width-inherit">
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
                            <label for="nidNo" class="label-margin-20">@lang('label.NID')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::text('nid_no', Request::get('nid_no'), ['id'=> 'nidNo', 'class' => 'dynamic-form-control width-inherit integer-decimal-only tooltips margin-top-10','title'=>__('label.NID'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="birthCertificateNo" class="label-margin-20">@lang('label.BIRTH_CERT_NO')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::text('birth_certificate_no',  Request::get('birth_certificate_no'), ['id'=> 'birthCertificateNo', 'class' => 'dynamic-form-control width-inherit integer-decimal-only tooltips margin-top-10','title'=>__('label.BIRTH_CERT_NO'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="height" class="">@lang('label.HT')</label>:
                        </td>
                        <td class="text-center vcenter width-180"  width="50%">
                            <div class="input-group  margin-top-10 bootstrap-touchspin width-inherit">
                                <span class="input-group-addon bootstrap-touchspin-prefix">@lang('label.FT')</span>
                                {!! Form::text('ft', Request::get('ft'), ['id'=> 'ft', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.INCH')</span>
                                {!! Form::text('inch', Request::get('inch'), ['id'=> 'inch', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                            </div>
                            <span>@lang('label.To')</span>
                            <div class="input-group bootstrap-touchspin width-inherit">
                                <span class="input-group-addon bootstrap-touchspin-prefix">@lang('label.FT')</span>
                                {!! Form::text('ft_to', Request::get('ft_to'), ['id'=> 'ftTo', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.INCH')</span>
                                {!! Form::text('inch_to', Request::get('inch_to'), ['id'=> 'inchTo', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="email" class="label-margin-20">@lang('label.EMAIL')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::email('email', Request::get('email'), ['id'=> 'email', 'class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.EMAIL'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="mobileNo" class="label-margin-20">@lang('label.MOBILE')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::text('mobile_no',  Request::get('mobile_no'), ['id'=> 'mobileNo', 'class' => 'dynamic-form-control width-inherit integer-decimal-only tooltips margin-top-10','title'=>__('label.MOBILE'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="transUnit" class="label-margin-20">@lang('label.TRANSFERRED_UNIT')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('trans_unit',$unitList,  Request::get('trans_unit'), ['id'=> 'transUnit', 'class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.TRANSFERRED_UNIT'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="ifc_mark" class="label-margin-20">@lang('label.IDENT_MK')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::text('ifc_mark',  Request::get('ifc_mark'), ['id'=> 'ifc_mark', 'class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.IDENTIFICATION_MARK'), 'autocomplete' => 'off']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="recruitTrade" class="label-margin-20">@lang('label.RECT_TRADE')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('recruit_trade', $tradeList,  Request::get('recruit_trade'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.RECRUIT_TRADE'), 'id' => 'recruitTrade']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%" class="width-180">
                            <label for="religionId" class="label-margin-20">@lang('label.RELIGION')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('religion_id', $religionList,  Request::get('religion_id'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.RELIGION'), 'id' => 'religionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="batchId" class="label-margin-20">@lang('label.BATCH')</label>:&nbsp;
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.BATCH'), 'id' => 'batchId']) !!}
                        </td>
                    </tr>

                    <tr>
                        <td width="50%">
                            <label for="armsSvcId" class="label-margin-20">@lang('label.ARMS_SERVICES')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('arms_svc_id', $armsServiceList, Request::get('arms_svc_id'),['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.ARMS_SERVICES'), 'id' => 'armsSvcId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="tradeId" class="label-margin-20">@lang('label.ALLOCATE_TRADE')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('trade_id', $allocteTradeList,  Request::get('trade_id'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.ALLOCATE_TRADE'), 'id' => 'tradeId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="skillId" class="label-margin-20">@lang('label.SKILL')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('skill_id', $skillList, Request::get('skill_id'),['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.SKILL'), 'id' => 'skillId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="presentDivisionId" class="label-margin-20">@lang('label.DIVISION')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('division_id', $divisionList, Request::get('division_id'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.DIVISION'), 'id' => 'presentDivisionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="permanentDistrictId" class="label-margin-20">@lang('label.DIST')</label>:&nbsp;
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('district_id', $districtList,Request::get('district_id'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.DISTRICT'), 'id' => 'permanentDistrictId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="permanentThanaId" class="label-margin-20">@lang('label.THANA')</label>: &nbsp;
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('thana_id', $thanaList,  Request::get('thana_id'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.THANA'), 'id' => 'permanentThanaId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="borderFromAddress" class="label-margin-20">@lang('label.BORDER_DSTN')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            <div class="input-group  margin-top-10 bootstrap-touchspin width-inherit">
                                {!! Form::text('border_dist', Request::get('border_dist'),['class'=>'form-control dynamic-input-w-style integer-decimal-only text-input-width-100-per tooltips ','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderFromAddress']) !!}
                                <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.To')</span>
                                {!! Form::text('bor_dist_to', Request::get('bor_dist_to'),['class'=>'dynamic-form-control integer-decimal-only tooltips text-input-width-100-per','placeholder'=>'Km','title'=>__('label.BORDER_DISTANCE'),'id'=>'borderDistto']) !!}
                            </div>

                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="academicId" class="label-margin-20">@lang('label.ACADEMIC_LEVEL')</label>:
                        </td>
                        <td width="50%"class="width-180">
                            {!! Form::select('academic_level_id', $academicLevelList, Request::get('academic_level_id'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.ACADEMIC_LEVEL'), 'id' => 'academicId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="boardId" class="label-margin-20">@lang('label.BOARD')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('board_id', $boardList, Request::get('board_id'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.BOARD'), 'id' => 'boardId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="division" class="label-margin-20">@lang('label.DIV')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('edu_division', $eduDivisionList, Request::get('edu_division'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.DIVISION'), 'id' => 'division']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="gradeId" class="label-margin-20">@lang('label.GRADE')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            <div class="input-group  margin-top-10 bootstrap-touchspin width-inherit">
                                {!! Form::select('grade_id', $gradeList, Request::get('grade_id'), ['class' =>'dynamic-select-form-control-left text-input-width-100-per tooltips','title'=>__('label.GRADE'), 'id' => 'gradeId']) !!}
                                <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.To')</span>
                                {!! Form::select('grade_id_to', $gradeList, Request::get('grade_id_to'), ['class' =>'dynamic-select-form-control-right text-input-width-100-per tooltips','title'=>__('label.GRADE'), 'id' => 'gradeIdTo']) !!}
                            </div>

                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="residence" class="label-margin-20">@lang('label.RESIDENCE')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('residence', $residenceList, Request::get('residence'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.RESIDENCE'), 'id' => 'residence']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="marital_status" class="label-margin-20">@lang('label.MARITAL_STATUS')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('marital_status', $maritalStatusList, Request::get('marital_status'), ['class' =>'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.MARITAL_STATUS'), 'id' => 'marital_status']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="civilCaseCatId" class="label-margin-20">@lang('label.CIVIL_CASE_CAT'):</label>
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('case_id',$civilCaseCatList, Request::get('case_id'), ['class' => 'form-control  width-inherit tooltips margin-top-10','title'=>__('label.CIVIL_CASE_CATEGORY'), 'id' => 'civilCaseCatId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="professionId" class="label-margin-20">@lang('label.FAMILY_BACKGROUND'):</label>
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('profession_id', $professionList, Request::get('profession_id'), ['class' => 'form-control width-inherit tooltips margin-top-10','title'=>__('label.FAMILY_MEMBER'), 'id' => 'professionId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="familyRelId" class="label-margin-20">@lang('label.DEPENDAN_OF_RELATION'):</label>
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('rel_fm_id', $familyRelationList,Request::get('rel_fm_id'), ['class' => 'dynamic-form-control tooltips width-inherit margin-top-10','title'=>__('label.MAIN_EARNING_MEMBER'), 'id' => 'familyRelId']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="status" class="label-margin-20">@lang('label.VERIFICATION')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('vf_status', $verificationList,Request::get('vf_status'), ['class' => 'dynamic-form-control width-inherit tooltips margin-top-10','title'=>__('label.VERIFICATION'), 'id' => 'status']) !!}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            <label for="status" class="label-margin-20">@lang('label.COY')</label>:
                        </td>
                        <td width="50%" class="width-180">
                            {!! Form::select('company_id', $companyList,Request::get('company_id'), ['class' => 'form-control js-source-states width-inherit tooltips margin-top-10','title'=>__('label.COMPANY'), 'id' => 'status']) !!}
                        </td>
                    </tr>

                    <tr>
                        <td width="100%" colspan="2">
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
            <div class="form margin-top-10 text-center dyn-srch-div-mr-bottom-50" id="dynamicSearchBtn">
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

<script>
    $(document).ready(function () {
        $(document).on('click', '#closeSearchBtn', function () {
            $("#dynamicSearchBtn").fadeOut();
        });
    });
</script>
