@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.CREATE_PLANNED_RECRUIT')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::open(['group' => 'form', 'url' => 'recruit/storePlannedRecruit', 'files'=> true, 'class' => 'form-horizontal', 'id' => 'createPlannedRecruit']) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

            <div class="form-body">
                <div class="row">

                    <div class="col-md-8">

                        {{-- @dump($errors) --}}

                        <div class="form-group">
                            <label class="control-label col-md-3" for="trainingYearId">@lang('label.TRAINING_YEAR') :<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                {!! Form::select('training_year_id', $trainingYearArr, null, ['class' => 'form-control js-source-states', 'id' => 'trainingYearId', 'tabindex'=>'1']) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                {!! Form::select('batch_id', $batchList, null, ['class' => 'form-control js-source-states', 'id' => 'batchId', 'tabindex'=>'1']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="fullName">@lang('label.FULL_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                {!! Form::text('full_name', null, ['id'=> 'fullName', 'class' => 'form-control', 'autocomplete' => 'off','tabindex'=>'4']) !!}
                                <span class="text-danger">{{ $errors->first('full_name') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="mobileNo">@lang('label.PHONE') : </label>
                            <div class="col-md-9">
                                {!! Form::text('mobile_no', null, ['id'=> 'mobileNo', 'class' => 'form-control integer-only', 'autocomplete' => 'off', 'tabindex'=>'13']) !!}
                                <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                            </div>
                        </div>

                        <fieldset class="mb-15 border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.FATHER')</legend>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="fatherName">@lang('label.NAME') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::text('father_name', null, ['id'=> 'fatherName', 'class' => 'form-control', 'autocomplete' => 'off','tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('father_name') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="fatherProfessionId">@lang('label.PROFESSION') :</label>
                                <div class="col-md-9">
                                    {!! Form::select('father_profession_id', $professionArr, null, ['class' => 'form-control js-source-states', 'id' => 'fatherProfessionId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('father_profession_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="fatherPhone">@lang('label.PHONE') :</label>
                                <div class="col-md-9">
                                    {!! Form::text('father_phone', null, ['id'=> 'fatherPhone', 'class' => 'form-control integer-only', 'autocomplete' => 'off','tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('father_phone') }}</span>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="mb-15 border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.MOTHER')</legend>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="motherName">@lang('label.NAME') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::text('mother_name', null, ['id'=> 'motherName', 'class' => 'form-control', 'autocomplete' => 'off','tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('mother_name') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="motherProfessionId">@lang('label.PROFESSION') :</label>
                                <div class="col-md-9">
                                    {!! Form::select('mother_profession_id', $professionArr, null, ['class' => 'form-control js-source-states', 'id' => 'motherProfessionId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('mother_profession_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="motherPhone">@lang('label.PHONE') :</label>
                                <div class="col-md-9">
                                    {!! Form::text('mother_phone', null, ['id'=> 'motherPhone', 'class' => 'form-control integer-only', 'autocomplete' => 'off','tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('mother_phone') }}</span>
                                </div>
                            </div>
                        </fieldset>

                        <div class="repeater">
                            <!--
                                The value given to the data-repeater-list attribute will be used as the
                                base of rewritten name attributes.  In this example, the first
                                data-repeater-item's name attribute would become sibling[0][sibling_name],
                                and the second data-repeater-item would become sibling[1][sibling_name]
                            -->
                            <div data-repeater-list="sibling">

                                {{-- @dump($errors, old('sibling')) --}}

                                @forelse (collect(old('sibling')) as $perSibling)
                                    <div data-repeater-item>
                                        <div class="form-group">
                                            <label class="control-label col-md-3" for="siblingName">@lang('label.SIBLING_NAME') :</label>
                                            <div class="col-md-3">
                                                {!! Form::text('sibling_name', $perSibling['sibling_name'], ['id'=> 'siblingName', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <span class="text-danger">{{ $errors->first("sibling.$loop->index.sibling_name") }}</span>
                                            </div>
                                            <label class="control-label col-md-2" for="relationId">@lang('label.RELATION') :</label>
                                            <div class="col-md-2">
                                                {!! Form::select('sibling_relation_id', $brotherOrSister, $perSibling['sibling_relation_id'], ['id' => 'relationId', 'class' => 'form-control repeater-relation', 'tabindex'=>'1']) !!}
                                                <span class="text-danger">{{ $errors->first("sibling.$loop->index.sibling_relation_id") }}</span>
                                            </div>
                                            <div class="col-md-2">
                                                <input data-repeater-delete class="btn btn-danger" type="button" value="Delete"/>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div data-repeater-item>
                                        <div class="form-group">
                                            <label class="control-label col-md-3" for="siblingName">@lang('label.SIBLING_NAME') :</label>
                                            <div class="col-md-3">
                                                {!! Form::text('sibling_name', null, ['id'=> 'siblingName', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                                <span class="text-danger">{{ $errors->first('sibling_name') }}</span>
                                            </div>
                                            <label class="control-label col-md-2" for="relationId">@lang('label.RELATION') :</label>
                                            <div class="col-md-2">
                                                {!! Form::select('sibling_relation_id', $brotherOrSister, null, ['id' => 'relationId', 'class' => 'form-control repeater-relation', 'tabindex'=>'1']) !!}
                                                <span class="text-danger">{{ $errors->first('sibling_relation_id') }}</span>
                                            </div>
                                            <div class="col-md-2">
                                                <input data-repeater-delete class="btn btn-danger" type="button" value="Delete"/>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse

                            </div>
                            <div class="row">
                                <div class="col-md-offset-3 col-md-2">
                                    <input data-repeater-create class="btn btn-primary" type="button" value="Add"/>
                                </div>
                            </div>
                        </div>

                        {{-- <fieldset class="border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.SIBLING')</legend>
                            <div class="form-body">
                                <div class="mt-repeater">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr class="text-center">
                                                    <th class="text-center" width="90%">@lang('label.NAME')</th>
                                                    <th class="text-center" width="10%">
                                                        <a data-repeater-create class="btn btn-icon-only purple pull-right" id="reapterCreateBtn">
                                                            <i class="fa fa-plus"></i>
                                                        </a>
                                                    </th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div data-repeater-list="health_issue_during_training">
                                        <div data-repeater-item>
                                            <table class="table mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="border-revert" width="90%">{!! Form::text('sibling_name', null, ['class' => 'form-control', 'placeholder'=>'']) !!}</td>
                                                        <td class="border-revert" width="10%">
                                                            <a data-repeater-delete class="btn btn-danger pull-right">
                                                                <i class="fa fa-close"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset> --}}

                        <fieldset class="mb-15 border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.PERMANENT_ADDRESS')</legend>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentDivisionId">@lang('label.DIVISION') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::select('permanent_division_id', $divisionArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentDivisionId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('permanent_division_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentDistrictId">@lang('label.DISTRICT') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9" id="permanentDistrictList">
                                    {!! Form::select('permanent_district_id', $permanentDistrictArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentDistrictId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('permanent_district_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentThanaId">@lang('label.THANA') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9" id="permanentThanaList">
                                    {!! Form::select('permanent_thana_id', $permanentThanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'permanentThanaId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('permanent_thana_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentPostOffice">@lang('label.POST_OFFICE') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::text('permanent_post_office', null, ['id'=> 'permanentPostOffice', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('permanent_post_office') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="permanentVillage">@lang('label.VILLAGE') :</label>
                                <div class="col-md-9">
                                    {!! Form::text('permanent_village', null, ['id'=> 'permanentVillage', 'class' => 'form-control', 'placeholder' => 'Village / Road & Hosue', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('permanent_village') }}</span>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="mb-15 border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.PRESENT_ADDRESS')</legend>
                            <div class="form-group">
                                <div class="col-md-offset-3 col-md-8">
                                    {!! Form::checkbox('present_address_is_same_as_permanent_address', true, null, ['id' => 'sameAsPermanentId', 'class' => 'col-md-1', 'tabindex'=>'1']) !!}
                                    <label for="sameAsPermanentId">
                                        @lang('label.SAME_AS_PERMANENT_ADDRESS')
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="presentDivisionId">@lang('label.DIVISION') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::select('present_division_id', $divisionArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentDivisionId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('present_division_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="presentDistrictId">@lang('label.DISTRICT') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9" id="presentDistrictList">
                                    {!! Form::select('present_district_id', $presentDistrictArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentDistrictId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('present_district_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="presentThanaId">@lang('label.THANA') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9" id="presentThanaList">
                                    {!! Form::select('present_thana_id', $presentThanaArr, null, ['class' => 'form-control js-source-states', 'id' => 'presentThanaId', 'tabindex'=>'1']) !!}
                                    <span class="text-danger">{{ $errors->first('present_thana_id') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="presentPostOffice">@lang('label.POST_OFFICE') :<span class="text-danger"> *</span></label>
                                <div class="col-md-9">
                                    {!! Form::text('present_post_office', null, ['id'=> 'presentPostOffice', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('present_post_office') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="presentVillage">@lang('label.VILLAGE') :</label>
                                <div class="col-md-9">
                                    {!! Form::text('present_village', null, ['id'=> 'presentVillage', 'class' => 'form-control', 'placeholder' => 'Village / Road & Hosue', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                    <span class="text-danger">{{ $errors->first('present_village') }}</span>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="mb-15 border-subtle padding-revert">
                            <legend class="border-revert width-revert margin-revert p-inline-10">@lang('label.EDUCATION')</legend>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="text-center">@lang('label.SSC')</div>
                                    <hr>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-5" for="sscDivisionId">@lang('label.DIVISION') :<span class="text-danger"> *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select('ssc_division_id', $educationDivisionArr, null, ['class' => 'form-control js-source-states', 'id' => 'sscDivisionId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('ssc_division_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-5" for="sscBoardId">@lang('label.BOARD') :<span class="text-danger"> *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select('ssc_board_id', $educationBoardArr, null, ['class' => 'form-control js-source-states', 'id' => 'sscBoardId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('ssc_board_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-5" for="sscGradeId">@lang('label.GRADE') :<span class="text-danger"> *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select('ssc_grade_id', $educationGradeArr, null, ['class' => 'form-control js-source-states', 'id' => 'sscGradeId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('ssc_grade_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-5" for="sscResult">@lang('label.RESULT') :<span class="text-danger"> *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::text('ssc_result', null, ['id'=> 'sscResult', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                            <span class="text-danger">{{ $errors->first('ssc_result') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-center">@lang('label.HSC')</div>
                                    <hr>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-4" for="hscDivisionId">@lang('label.DIVISION') :</label>
                                        <div class="col-md-8">
                                            {!! Form::select('hsc_division_id', $educationDivisionArr, null, ['class' => 'form-control js-source-states', 'id' => 'hscDivisionId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('hsc_division_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-4" for="hscBoardId">@lang('label.BOARD') :</label>
                                        <div class="col-md-8">
                                            {!! Form::select('hsc_board_id', $educationBoardArr, null, ['class' => 'form-control js-source-states', 'id' => 'hscBoardId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('hsc_board_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-4" for="hscGradeId">@lang('label.GRADE') :</label>
                                        <div class="col-md-8">
                                            {!! Form::select('hsc_grade_id', $educationGradeArr, null, ['class' => 'form-control js-source-states', 'id' => 'hscGradeId', 'tabindex'=>'1']) !!}
                                            <span class="text-danger">{{ $errors->first('hsc_grade_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 mx-0">
                                        <label class="control-label col-md-4" for="hscResult">@lang('label.RESULT') :</label>
                                        <div class="col-md-8">
                                            {!! Form::text('hsc_result', null, ['id'=> 'hscResult', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                            <span class="text-danger">{{ $errors->first('hsc_result') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="bruId">@lang('label.BRU_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                {!! Form::select('bru_id', $bruArr, null, ['class' => 'form-control js-source-states', 'id' => 'bruId', 'tabindex'=>'2']) !!}
                                <span class="text-danger">{{ $errors->first('bru_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="height">@lang('label.HEIGHT') :</label>
                            <div class="col-md-9">
                                <div class="input-group bootstrap-touchspin width-inherit">
                                    <span class="input-group-addon bootstrap-touchspin-prefix">@lang('label.FT')</span>
                                    {!! Form::text('height_feet', null, ['id'=> 'ft', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                    <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.INCH')</span>
                                    {!! Form::text('height_inch', null, ['id'=> 'inch', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('height_feet') }}</span>
                                @if($errors->first('height_feet'))
                                    <br>
                                @endif
                                <span class="text-danger">{{ $errors->first('height_inch') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="religionId">@lang('label.RELIGION') :<span class="text-danger"> *</span></label>
                            <div class="col-md-9">
                                {!! Form::select('religion_id', $religionArr, null, ['class' => 'form-control js-source-states', 'id' => 'religionId', 'tabindex'=>'2']) !!}
                                <span class="text-danger">{{ $errors->first('religion_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3" for="otherSkillId">@lang('label.CULTURAL_SKILL_OR_OTHER_SKILL'): </label>
                            <div class="col-md-9">
                                <span class="multiselect-native-select">
                                    {!! Form::select('other_skill_id[]', $skill->where('type', '2')->pluck('name', 'id')->toArray(), null, [
                                        'class' => 'mt-multiselect btn btn-default',
                                        'id' => 'otherSkillId',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                </span>
                                <br />
                                <span class="text-danger">{{ $errors->first('other_skill_id.*') }}</span>
                                {{-- @dump($errors->get('other_skill_id.*')) --}}
                                {{-- @dump($errors) --}}
                            </div>
                        </div>

                        <fieldset class="padding-revert">
                            <legend class=" p-inline-10">@lang('label.SPORT_SKILL')</legend>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="sportSkillId">@lang('label.NAME') :</label>
                                <div class="col-md-9">
                                    {!! Form::select('sport_skill_id', ['0' => __('label.SELECT_SKILL_OPT')] + $skill->where('type', '1')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control js-source-states', 'id' => 'sportSkillId', 'tabindex'=>'2']) !!}
                                    <span class="text-danger">{{ $errors->first('sport_skill_id') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="sportLevelId">@lang('label.SKILL_LEVEL') :</label>
                                <div class="col-md-9">
                                    {!! Form::select('sport_playing_level_id', $skillLevel, null, ['class' => 'form-control', 'id' => 'sportLevelId', 'tabindex'=>'2']) !!}
                                    <span class="text-danger">{{ $errors->first('sport_playing_level_id') }}</span>
                                </div>
                            </div>
                        </fieldset>

                    </div>
                    <div class="col-md-4">
                        <div class="fileinput fileinput-new" data-provides="fileinput" tabindex="19">
                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"> </div>
                            <div>
                                <span class="btn red btn-outline btn-file">
                                    <span class="fileinput-new"> Select image </span>
                                    <span class="fileinput-exists"> Change </span>
                                    {!! Form::file('photo', null, ['id'=> 'photo']) !!}
                                </span>
                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                            </div>
                            <span class="help-block text-danger"> {{ $errors->first('photo') }}</span>
                        </div>
                        <div class="clearfix margin-top-10">
                            <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.USER_IMAGE_FOR_IMAGE_DESCRIPTION')
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit" tabindex="20">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('/recruit'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script src="{{ asset('public/assets/global/plugins/jquery-repeater/jquery.repeater.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/assets/pages/scripts/form-repeater.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function () {

        $('#otherSkillId').multiselect({
            buttonWidth: '100%',
            enableCaseInsensitiveFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function() {
                allSelected = true;
            },
            onChange: function() {
                allSelected = false;
            }
        });

        $('.repeater').repeater({
            // (Optional)
            // start with an empty list of repeaters. Set your first (and only)
            // "data-repeater-item" with style="display:none;" and pass the
            // following configuration flag

            // initEmpty: true,

            // (Optional)
            // "defaultValues" sets the values of added items.  The keys of
            // defaultValues refer to the value of the input's name attribute.
            // If a default value is not specified for an input, then it will
            // have its value cleared.

            // defaultValues: {
            //     'text-input': 'foo'
            // },

            // (Optional)
            // "show" is called just after an item is added.  The item is hidden
            // at this point.  If a show callback is not given the item will
            // have $(this).show() called on it.
            show: function () {
                $(this).slideDown();
                $("select.repeater-relation").last().val($("select.repeater-relation option:first").val());
            },

            // (Optional)
            // "hide" is called when a user clicks on a data-repeater-delete
            // element.  The item is still visible.  "hide" is passed a function
            // as its first argument which will properly remove the item.
            // "hide" allows for a confirmation step, to send a delete request
            // to the server, etc.  If a hide callback is not given the item
            // will be deleted.
            hide: function (deleteElement) {
                if(confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            },

            // (Optional)
            // You can use this if you need to manually re-index the list
            // for example if you are using a drag and drop library to reorder
            // list items.

            // ready: function (setIndexes) {
            //     $dragAndDrop.on('drop', setIndexes);
            // },

            // (Optional)
            // Removes the delete button from the first list item,
            // defaults to false.
            isFirstItemUndeletable: true
        })

        $(document).on('change', '#sameAsPermanentId', function(){
            if(this.checked){
                $(this).parent().parent().siblings('div.form-group').hide(500);
            }else{
                $(this).parent().parent().siblings('div.form-group').show(500);
            }
        });

        $(document).on("change", "#trainingYearId", function() {
            $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
            var trainingYearId = $("#trainingYearId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            if(trainingYearId != 0){
                $.ajax({
                    url: `{{ URL::to('trainingYears/${trainingYearId}/batches') }}`,
                    type: "GET",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    // data: {
                    //     training_year_id: trainingYearId,
                    // },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html === null) {
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error', options);
                        } else {
                            $('#batchId').html(res.html);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                });
            }
        });

        $(document).on('change', '#permanentDivisionId, #presentDivisionId', function() {

            type = ['permanent', 'present'];
            filteredType = type.find(element => this.id.includes(element));
            $(this).parent().parent().siblings().find(`#${filteredType}DistrictId`).html('<option value="0">@lang('label.SELECT_DISTRICT_OPT')</option>');
            $(this).parent().parent().siblings().find(`#${filteredType}ThanaId`).html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');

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
                    ...(filteredType == 'permanent' && {type: 1}) // Type 1 for Permanent Address
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true,
                        zIndex: 20000,
                    });
                },
                success: function(res) {
                    $(`#${filteredType}DistrictList`).html(res.html);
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
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    } else if (jqXhr.status == 500) {
                        toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON
                        .heading, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    }
                    $(`#${filteredType}DistrictList`).html('');
                }
            });
        });

        $(document).on('change', '#permanentDistrictId, #presentDistrictId', function() {

            type = ['permanent', 'present'];
            filteredType = type.find(element => this.id.includes(element));
            // console.log(filteredType, this)
            $(this).parent().parent().siblings().find(`#${filteredType}ThanaId`).html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');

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
                    ...(filteredType == 'permanent' && {type: 1}) // Type 1 for Permanent Address
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true,
                        zIndex: 20000,
                    });
                },
                success: function(res) {
                    $(`#${filteredType}ThanaList`).html(res.html);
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
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    } else if (jqXhr.status == 500) {
                        toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON
                        .heading, {
                            "closeButton": true,
                            "positionClass": "toast-top-right"
                        });
                    }
                    $(`#${filteredType}ThanaList`).html('0');
                }
            });
        });

        $('#sameAsPermanentId:checked').trigger('change');

    });
</script>
@stop
