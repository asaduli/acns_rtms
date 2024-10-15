@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_BIO_DATA')
                </div>
                <div class="actions">
                    <?php $oparator = count($_GET) ? '&' : '?'; ?>
                    <a class="btn green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                        <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i>
                        </span>
                    </a>
                    <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                        <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                                class="fa fa-file-pdf-o"></i></span>
                    </a>
                    <a class="btn btn-primary vcenter"
                        href="{{ url('recruitBioData/docxDownload?' . '&recruit_id=' . Request::get('recruit_id') . '&recruit_no=' . Request::get('recruit_no')) }}">
                        <span class="tooltips" title="@lang('label.DOCX')">
                            <i class="fa fa-file-word-o"></i></span>
                    </a>
                </div>
            </div>
            <div class="portlet-body">
                <div id="reportBody">
                    <div class="row">
                        <div class="col-md-12 margin-bottom-20">
                            <h4 class="text-center uppercase">@lang('label.CONFIDENTIAL')</h4>
                        </div>
                        <div class="col-md-12">
                            <div class="text-center bold"><u>@lang('label.DETAILS_INFORMATION_RECRUIT')</u></div>
                        </div>
                    </div>
                    @if (!empty($recruitProfile))
                        <div class="row margin-top-30">
                            <div class="col-md-12">
                                <!-- START:: User Basic Info -->
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="border-style-r2 bold">@lang('label.BASIC_INFORMATION').</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-hover borderless">
                                                    <tbody>
                                                        <tr>
                                                            <td class="bold">1.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.NAME')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($recruitProfile->full_name) ? $recruitProfile->full_name : '' }}
                                                            </td>
                                                            <td class="text-left" rowspan="10">
                                                                @if (!empty($recruitProfile->photo))
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-new thumbnail"
                                                                            style="width: 140px; height: 150px;">
                                                                            <img src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitProfile->photo }}"
                                                                                alt="{{ $recruitProfile->full_name }}" />
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div class="fileinput fileinput-new"
                                                                        data-provides="fileinput">
                                                                        <div class="fileinput-new thumbnail"
                                                                            style="width: 140px; height: 150px;">
                                                                            <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                                                alt="" />
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">2.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.BATCH')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->batch_name }}</td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <td class=" bold">7.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.BLOOD_GROUP')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($recruitProfile->blood_group_id) ? Helper::bloodGroup($recruitProfile->blood_group_id) : '' }}
                                                            </td>
                                                        </tr> --}}
                                                        <tr>
                                                            <td class=" bold">3.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.RECRUIT_NO')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->recruit_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">4.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.ARMY_NO')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->army_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">5.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.RELIGION')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($religionList[$recruitProfile->religion_id]) ? $religionList[$recruitProfile->religion_id] : '' }}
                                                            </td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <td class=" bold">10.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.NID')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->nid_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">11.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.BIRTH_CERTIFICATE_NO')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->birth_certificate_no }}
                                                            </td>
                                                        </tr> --}}
                                                        <tr>
                                                            <td class=" bold">6.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.MOBILE_NO')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->mobile_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">7.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.ALLOCATE_TRADE')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($recruitProfile->trade_id) ? $allotedTradeArr[$recruitProfile->trade_id] : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">8.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.HEIGHT')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <?php
                                                            $height = $recruitProfile->height_feet . '\' ' . $recruitProfile->height_inch . '"';
                                                            if ($recruitProfile->height_feet == 0 && $recruitProfile->height_inch == 0) {
                                                                $height = '';
                                                            }
                                                            ?>
                                                            <td class="text-left">{{ $height }}
                                                            </td>
                                                        </tr>
                                                        {{-- <tr>
                                                            <td class=" bold">16.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.EMAIL')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ $recruitProfile->email }}</td>
                                                        </tr>

                                                        <tr>
                                                            <td class=" bold">17.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.DATE_OF_BIRTH')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($recruitProfile->date_of_birth) ? Helper::formatDate2($recruitProfile->date_of_birth) : '' }}
                                                            </td>
                                                        </tr> --}}

                                                        <tr>
                                                            <td class=" bold">9.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.BRU_NAME')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">
                                                                {{ !empty($recruitProfile->bru_id) ? $bruList[$recruitProfile->bru_id] : '' }}
                                                            </td>

                                                        </tr>
                                                        {{-- <tr>
                                                            <td class=" bold">21.
                                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.TRANSFERRED_UNIT')
                                                            </td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{ $rctTransUnit }}
                                                            </td>

                                                        </tr> --}}

                                                        <tr>
                                                            <!--DIV PROBLEM SOLVE NEXT DAY-->
                                                            <td colspan="4" class="bold">10.
                                                                &nbsp;&nbsp;&nbsp;@lang('label.ADDRESS_BIRTH_CER_NID_ACCORDING')<br />
                                                                <div
                                                                    class="margin-left-r font-normal-r">
                                                                    (a).
                                                                    &nbsp;&nbsp;&nbsp;@lang('label.PERMANENT')
                                                                    :
                                                                    <b>@lang('label.DIVISION'):</b>
                                                                    @if (!empty($recruitAddress->permanent_division_id))
                                                                        {!! !empty($countryWiseDivisionArr[$recruitAddress->permanent_division_id])
                                                                            ? $countryWiseDivisionArr[$recruitAddress->permanent_division_id]
                                                                            : ' ' !!}
                                                                    @endif
                                                                    <b> @lang('label.DISTRICT'):</b>
                                                                    {!! !empty($recruitAddress->permanent_district_id)
                                                                        ? $districtArr[$recruitAddress->permanent_district_id]
                                                                        : ' ' !!}
                                                                    <b>@lang('label.THANA'):</b>
                                                                    {!! !empty($recruitAddress->permanent_thana_id)
                                                                        ? $thanaArr[$recruitAddress->permanent_thana_id]
                                                                        : ' ' !!}
                                                                    <b>@lang('label.POST_OFFICE'):</b>
                                                                    {!! !empty($recruitAddress->permanent_post_office)
                                                                        ? $recruitAddress->permanent_post_office
                                                                        : ' ' !!}
                                                                    <b> @lang('label.POST_CODE'):</b>
                                                                    {!! !empty($recruitAddress->permanent_post_code)
                                                                        ? $recruitAddress->permanent_post_code
                                                                        : ' ' !!}
                                                                    <b> @lang('label.VILL_ROAD_HOUSE'):</b>
                                                                    {!! !empty($recruitAddress->permanent_vil_road_house)
                                                                        ? $recruitAddress->permanent_vil_road_house
                                                                        : ' ' !!}

                                                                    <br />
                                                                    (b).
                                                                    &nbsp;&nbsp;&nbsp;@lang('label.PRESENT')
                                                                    :

                                                                    <b>@lang('label.DIVISION'):</b>
                                                                    @if (!empty($recruitAddress->present_division_id))
                                                                        {!! !empty($countryWiseDivisionArr[$recruitAddress->present_division_id])
                                                                            ? $countryWiseDivisionArr[$recruitAddress->present_division_id]
                                                                            : ' ' !!}
                                                                    @endif
                                                                    <b>@lang('label.DISTRICT'):</b>
                                                                    @if (!empty($recruitAddress->present_district_id))
                                                                        {!! !empty($districtArr[$recruitAddress->present_district_id])
                                                                            ? $districtArr[$recruitAddress->present_district_id]
                                                                            : ' ' !!}
                                                                    @endif
                                                                    <b> @lang('label.THANA'):</b>

                                                                    @if (!empty($recruitAddress->present_thana_id))
                                                                        {!! !empty($thanaArr[$recruitAddress->present_thana_id])
                                                                            ? $thanaArr[$recruitAddress->present_thana_id]
                                                                            : ' ' !!}
                                                                    @endif
                                                                    <b>@lang('label.POST_OFFICE'):</b>
                                                                    {!! !empty($recruitAddress->present_post_office)
                                                                        ? $recruitAddress->present_post_office
                                                                        : ' ' !!}

                                                                    <b>@lang('label.POST_CODE'):</b>
                                                                    {!! !empty($recruitAddress->present_post_code) ? $recruitAddress->present_post_code : ' ' !!}
                                                                    <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                                    {!! !empty($recruitAddress->present_vil_road_house)
                                                                        ? $recruitAddress->present_vil_road_house
                                                                        : ' ' !!}
                                                                    <br />
                                                                    (c).
                                                                    &nbsp;&nbsp;&nbsp;@lang('label.INSERT_BORDER_FROM_PERMANENT_ADDRESS'):
                                                                    {{ !empty($recruitAddress->border_from_permanent_address) ? $recruitAddress->border_from_permanent_address . ' ' . __('label.KM') : '' }}<br />
                                                                    (d).
                                                                    &nbsp;&nbsp;&nbsp;@lang('label.INSERT_BORDER_FROM_PRESENT_ADDRESS'):
                                                                    {{ !empty($recruitAddress->border_from_present_address) ? $recruitAddress->border_from_present_address . ' ' . __('label.KM') : '' }}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <!--endif generate condition-->
                    <!--start Special skill-->
                    <div class="row margin-top-20">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">11. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.SPECIAL_SKILL').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr class="">
                                                <th class="vcenter"> {{ __('label.SERIAL') }} </th>
                                                <th class="vcenter"> {{ __('label.RECRUIT_SKILL') }}
                                                </th>
                                                <th class="vcenter"> {{ __('label.AWARD_INST') }}
                                                </th>
                                                <th class="vcenter"> {{ __('label.ACHIEVEMENT') }}
                                                </th>
                                                <th class="vcenter"> {{ __('label.REMARKS') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$specialSkill->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach ($specialSkill as $skill)
                                                    <tr>
                                                        <td class="text-center">{{ ++$sl }}
                                                        </td>
                                                        <td class="vcenter">
                                                            {{ !empty($rectSkillArr[$skill->rec_skill_id]) ? $rectSkillArr[$skill->rec_skill_id] : '' }}
                                                        </td>
                                                        <td class="vcenter">{{ $skill->award_inst }}
                                                        </td>
                                                        <td class="vcenter">{{ $skill->achievement }}
                                                        </td>
                                                        <td class="vcenter">{{ $skill->remarks }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="10">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Special skill-->
                    <!--start job  -->
                    <div class="row margin-top-20">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">12. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.GOVT_EXPERIENCE').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="vcenter" rowspan="2">
                                                    {{ __('label.SERIAL') }} </th>
                                                <th class="vcenter" rowspan="2">
                                                    {{ __('label.INSTITUTE_NAME') }} </th>
                                                <th class="vcenter" rowspan="2">
                                                    {{ __('label.APPOINTMENT') }} </th>
                                                <th class="vcenter text-center"colspan="2">
                                                    {{ __('label.DURATION') }} </th>
                                                <th class="tooltips vcenter text-center"
                                                    rowspan="2"> {{ __('label.REMARKS') }} </th>
                                            </tr>
                                            <tr>
                                                <th>@lang('label.FROM_DATE')</th>
                                                <th>@lang('label.TO_DATE')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$govtJobExperience->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach ($govtJobExperience as $jobExperience)
                                                    <tr>
                                                        @if ($jobExperience->applicable_status == '2')
                                                            <td colspan="6">
                                                                {{ __('label.NOT_APPLICABLE') }}</td>
                                                        @else
                                                            <td class="text-center">
                                                                {{ ++$sl }}</td>
                                                            <td>{{ $jobExperience->institute_name }}
                                                            </td>
                                                            <td>{{ $jobExperience->appointment }}</td>
                                                            <td>{{ $jobExperience->from_date }}</td>
                                                            <td>{{ $jobExperience->to_date }}</td>
                                                            <td>{{ $jobExperience->remarks }}</td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="10">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End job -->
                    <!--start education lavel-->
                    <div class="row margin-top-20">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">13. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.EDUCATIONAL_LEVEL').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr class="">
                                                <th class="vcenter"> {{ __('label.SERIAL') }} </th>
                                                <th class="vcenter"> {{ __('label.ACADEMIC_LEVEL') }}
                                                </th>
                                                <th class="vcenter"> {{ __('label.INSTITUTE_NAME') }}
                                                </th>
                                                <th class="vcenter"> {{ __('label.YEAR_ACHIVEMENT') }}
                                                </th>
                                                <th class="vcenter">
                                                    {{ __('label.REGISTRATION_NUMBER') }} </th>
                                                <th class="vcenter"> {{ __('label.DIVISION') }} </th>
                                                <th class="vcenter"> {{ __('label.BOARD') }} </th>
                                                <th class="vcenter"> {{ __('label.RESULT') }} </th>
                                                <th class="vcenter"> {{ __('label.GRADE') }} </th>
                                                <th class="vcenter"> {{ __('label.REMARKS') }} </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$eduLevel->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach ($eduLevel as $edu)
                                                    <tr>
                                                        <td class="text-center">{{ ++$sl }}
                                                        </td>
                                                        <td class="vcenter">
                                                            {{ !empty($edu->academic_level_id) ? $academicLevelArr[$edu->academic_level_id] : null }}
                                                        </td>
                                                        <td class="vcenter">{{ $edu->institute_name }}
                                                        </td>
                                                        <td class="vcenter">
                                                            {{ $edu->year_achivement }}</td>
                                                        <td class="vcenter">
                                                            {{ $edu->registration_no }}</td>
                                                        <td class="vcenter">
                                                            {{ !empty($divisionArr[$edu->division]) ? $divisionArr[$edu->division] : '' }}
                                                        </td>
                                                        <td class="vcenter">
                                                            {{ !empty($boardArr[$edu->board_id]) ? $boardArr[$edu->board_id] : null }}
                                                        </td>
                                                        <td class="vcenter">{{ $edu->result }}</td>
                                                        <td class="vcenter">
                                                            {{ !empty($gradeArr[$edu->grade_id]) ? $gradeArr[$edu->grade_id] : '' }}
                                                        </td>
                                                        <td class="vcenter">{{ $edu->remarks }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="10">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end education lavel-->
                    <!--student life important activities-->
                    <div class="row margin-top-20">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">14. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.STUDENT_LIFE_IMPORTANT_ACT').</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="margin-left-r">
                                            (a). <span
                                                class="border-style-r2 bold">&nbsp;&nbsp;@lang('label.ACADEMIC_IMPORTANT_ACTIVITIES').</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr class="">
                                                <th class="vcenter text-center"> @lang('label.SERIAL')
                                                </th>
                                                <th class="vcenter"> @lang('label.INSTITUTE_NAME') </th>
                                                <th class="vcenter">@lang('label.STUDY_DURATION') </th>
                                                <th class="vcenter"> @lang('label.CLASS') </th>
                                                <th class="vcenter">@lang('label.ACHIEVEMENT')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!$academicStudents->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach ($academicStudents as $academicStudentInfo)
                                                    <tr>
                                                        <td class="text-center">{{ ++$sl }}
                                                        </td>
                                                        <td class="vcenter">{!! $academicStudentInfo->institute_name !!}
                                                        </td>
                                                        <td class="vcenter">
                                                            <?php
                                                            if (!empty($academicStudentInfo->study_from_year) && !empty($academicStudentInfo->study_to_year)) {
                                                                echo $academicStudentInfo->study_from_year . '-' . $academicStudentInfo->study_to_year;
                                                            } elseif (!empty($academicStudentInfo->study_from_year)) {
                                                                echo $academicStudentInfo->study_from_year;
                                                            } elseif (!empty($academicStudentInfo->study_to_year)) {
                                                                echo $academicStudentInfo->study_to_year;
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="vcenter">{!! $academicStudentInfo->class !!}
                                                        </td>
                                                        <td class="vcenter"> {!! $academicStudentInfo->achievement !!}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                                <!--end of academic act-->
                                {{-- <div class="row">
                                <div class="col-md-6 margin-bottom-10">
                                    <span class="margin-left-r">
                                        (b). <span class="border-style-r2 bold">&nbsp;&nbsp;@lang('label.POLITICAL_ACTIVITIES').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="vcenter" rowspan="2"> @lang('label.SERIAL') </th>
                                            <th class="vcenter" rowspan="2"> @lang('label.POLITICAL_PARTY_NAME') </th>
                                            <th class="vcenter" rowspan="2"> @lang('label.YEAR') </th>
                                            <th class="vcenter" rowspan="2">@lang('label.DESIGNATION') </th>
                                            <th class="text-center vcenter" colspan="2">@lang('label.TENURE') </th>
                                            <th class="vcenter" rowspan="2"> @lang('label.REMARKS') </th>
                                        </tr>
                                        <tr>
                                            <th>@lang('label.FROM_DATE')</th>
                                            <th>@lang('label.TO_DATE')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$politicalActivities->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($politicalActivities as $politicalActivityInfo)
                                        <tr>
                                            <td class="text-center">{{++$sl}}</td>
                                            <td>{!! $politicalActivityInfo->political_party_name !!}</td>
                                            <td>{!! $politicalActivityInfo->year !!}</td>
                                            <td>{!! $politicalActivityInfo->designation !!}</td>
                                            <td>{!! $politicalActivityInfo->from_date !!}</td>
                                            <td>{!!$politicalActivityInfo->to_date !!}</td>
                                            <td>{!! $politicalActivityInfo->remarks !!}</td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div> --}}
                                <!--end political act-->
                            </div>
                        </div>
                    </div>
                    <!--end student life important activities-->
                    <!--family info general -->
                    <div class="row margin-top-20">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                {{-- <div class="row">
                                <div class="col-md-6 margin-bottom-10">
                                    <span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION').</span>
                                </div>
                            </div> --}}
                                <div class="row">
                                    <div class="col-md-6 margin-bottom-10">
                                        <span class="bold">15. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold"> @lang('label.FAMILY_INFORMATION')
                                            (@lang('label.GENERAL')).</span>
                                    </div>
                                </div>
                                <div class="table-responsive margin-left-r">
                                    <table class="table table-hover borderless">
                                        <tbody>
                                            <tr>
                                                <td class="text-left">
                                                    <div>(a). &nbsp;&nbsp;&nbsp;<span><b>@lang('label.RESIDENCE')
                                                                :</b>
                                                            @if (!empty($generalInfo->residence))
                                                                {{ !empty($residenceArr[$generalInfo->residence]) ? $residenceArr[$generalInfo->residence] . ' ' . __('label.FAMILY') . '.' : '' }}
                                                            @endif
                                                        </span></div>
                                                    <div>(b).
                                                        &nbsp;&nbsp;&nbsp;<span><b>@lang('label.PARTICIPATION'):</b>
                                                            {{ !empty($generalInfo->participation) ? $generalInfo->participation : '' }}</span>
                                                    </div>
                                                    <div>(c). &nbsp;&nbsp;&nbsp;<span><b>@lang('label.OTHER')
                                                                : </b>
                                                            {{ !empty($generalInfo->other) ? $generalInfo->other : '' }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end family info general-->
                    <!--case info-->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="portlet-body">
                                <div class="row">
                                    <div class="col-md-7 margin-bottom-10">
                                        <span class="bold">16. </span>&nbsp;&nbsp;&nbsp;<span
                                            class="border-style-r2 bold">@lang('label.CASE_RELATED_INFORMATION'):</span>
                                    </div>
                                </div>
                                @if (
                                    !empty($generalInfo->civil_case_cat_id) ||
                                        !empty($generalInfo->section) ||
                                        !empty($generalInfo->description))
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.CATEGORY')
                                                    </th>
                                                    <th class="vcenter"> @lang('label.SECTION') </th>
                                                    <th class="vcenter"> @lang('label.DESCRIPTION') </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td class="text-center vcenter">
                                                        {!! !empty($civilCaseCatArr[$generalInfo->civil_case_cat_id])
                                                            ? $civilCaseCatArr[$generalInfo->civil_case_cat_id]
                                                            : null !!}</td>
                                                    <td class="vcenter">{!! !empty($generalInfo->section) ? $generalInfo->section : null !!}</td>
                                                    <td class="vcenter">{!! !empty($generalInfo->description) ? $generalInfo->description : null !!}</td>
                                                </tr>

                                            </tbody>
                                        </table>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!--end case info-->
                <!--Main Earning Member-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <span class="bold">17. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.MARITAL_STATUS'):</span><span
                                        class="border-style-r3">
                                        @if (!empty($generalInfo))
                                            {!! !empty($maritalStatusArr[$generalInfo->marital_status])
                                                ? $maritalStatusArr[$generalInfo->marital_status]
                                                : null !!}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Main Earning Member-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-7 margin-bottom-10">
                                    <span class="bold">18. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.MAIN_EARNING_MEMBER_OF_FAMILY').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                            <th class="vcenter"> @lang('label.NAME') </th>
                                            <th class="vcenter"> @lang('label.RELATION') </th>
                                            <th class="vcenter">@lang('label.DETAIL_ADDRESS') </th>
                                            <th class="vcenter">@lang('label.MOBILE') </th>
                                            <th class="vcenter">@lang('label.PROFESSION') </th>
                                            <th class="vcenter">@lang('label.MONTHLY_INCOME') </th>
                                            <th class="vcenter">@lang('label.REMARKS') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$earningInfo->isEmpty())
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($earningInfo as $information)
                                                <tr>
                                                    <td class="text-center vcenter">
                                                        {{ ++$sl }}</td>
                                                    <td class="vcenter">{!! $information->name !!}</td>
                                                    <td class="vcenter">{!! !empty($information->relation_family_id)
                                                        ? $familyRelationArr[$information->relation_family_id]
                                                        : '' !!}</td>
                                                    <td class="vcenter">
                                                        {{-- <b>@lang('label.COUNTRY'):</b>
                                                {!!
                                                !empty($information->country_id) ? $countryArr[$information->country_id] : ' '
                                                !!}
                                                <br/> --}}
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($information->division_id)
                                                            ? $countryWiseDivisionArr[$information->division_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($information->district_id) ? $districtArr[$information->district_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($information->thana_id) ? $thanaArr[$information->thana_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($information->post_office) ? $information->post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($information->post_code) ? $information->post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($information->vil_road_house) ? $information->vil_road_house : ' ' !!}
                                                    </td>
                                                    <td class="vcenter">{!! $information->mobile !!}</td>
                                                    <td class="vcenter">{!! !empty($professionArr[$information->profession_id])
                                                        ? $professionArr[$information->profession_id]
                                                        : '' !!} </td>
                                                    <td class="vcenter">{!! $information->monthly_income !!}</td>
                                                    <td class="vcenter">{!! $information->remarks !!}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Main Earning Member-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-12 margin-bottom-10">
                                    <span class="bold">19. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.DESCRIPTION_OF_FAMILY_MEMBER').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter"> @lang('label.SERIAL') </th>
                                            <th class="vcenter"> @lang('label.RELATION') </th>
                                            <th class="vcenter"> @lang('label.NAME') </th>
                                            <th class="vcenter">@lang('label.AGE') </th>
                                            <th class="vcenter">@lang('label.PERMANENT_ADDRESS') </th>
                                            <th class="vcenter">@lang('label.PRESENT_ADDRESS') </th>
                                            <th class="vcenter">@lang('label.PROFESSION') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$memberInfo->isEmpty())
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($memberInfo as $information)
                                                <tr>
                                                    <td class="vcenter text-center">
                                                        {{ ++$sl }}</td>
                                                    <td class="vcenter">{!! !empty($information->relation_family_id)
                                                        ? $familyRelationArr[$information->relation_family_id]
                                                        : '' !!}</td>
                                                    <td class="vcenter">{!! $information->name !!}</td>
                                                    <td class="vcenter">{!! $information->age !!}</td>

                                                    <td class="vcenter">
                                                        {{-- <b>@lang('label.COUNTRY'):</b>
                                                {!!
                                                !empty($information->permanent_country_id) ? $countryArr[$information->permanent_country_id] : ' '
                                                !!}
                                                <br/> --}}
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($information->permanent_division_id)
                                                            ? $countryWiseDivisionArr[$information->permanent_division_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($information->permanent_district_id)
                                                            ? $districtArr[$information->permanent_district_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($information->permanent_thana_id)
                                                            ? $thanaArr[$information->permanent_thana_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($information->permanent_post_office) ? $information->permanent_post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($information->permanent_post_code) ? $information->permanent_post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($information->permanent_vil_road_house)
                                                            ? $information->permanent_vil_road_house
                                                            : ' ' !!}

                                                    </td>
                                                    <td class="vcenter">
                                                        {{-- <b>@lang('label.COUNTRY'):</b>
                                                {!!
                                                !empty($information->present_country_id) ? $countryArr[$information->present_country_id] : ' '
                                                !!}
                                                <br/> --}}
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($information->present_division_id)
                                                            ? $countryWiseDivisionArr[$information->present_division_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($information->present_district_id)
                                                            ? $districtArr[$information->present_district_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($information->present_thana_id) ? $thanaArr[$information->present_thana_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($information->present_post_office) ? $information->present_post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($information->present_post_code) ? $information->present_post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($information->present_vil_road_house)
                                                            ? $information->present_vil_road_house
                                                            : ' ' !!}
                                                    </td>
                                                    <td class="vcenter">{!! !empty($professionArr[$information->profession_id])
                                                        ? $professionArr[$information->profession_id]
                                                        : '' !!} </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end memeber info-->
                <!--close relative info-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-8 margin-bottom-10">
                                    <span class="bold">20. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.DESCRIPTION_OF_CLOSE_RELATIVES').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                            <th class="vcenter"> @lang('label.RELATION') </th>
                                            <th class="vcenter"> @lang('label.NAME') </th>
                                            <th class="vcenter">@lang('label.AGE') </th>
                                            <th class="vcenter">@lang('label.PERMANENT_ADDRESS') </th>
                                            <th class="vcenter">@lang('label.PRESENT_ADDRESS') </th>
                                            <th class="vcenter">@lang('label.PROFESSION') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$relativeInfo->isEmpty())
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($relativeInfo as $info)
                                                <tr>
                                                    <td class="vcenter text-center">
                                                        {{ ++$sl }}</td>
                                                    <td class="vcenter">{!! !empty($info->relation_close_relative_id)
                                                        ? $closeRelationArr[$info->relation_close_relative_id]
                                                        : '' !!}</td>
                                                    <td class="vcenter">{!! $info->name !!}</td>
                                                    <td class="vcenter">{!! $info->age !!}</td>
                                                    <td class="vcenter">
                                                        {{-- <b>@lang('label.COUNTRY'):</b>
                                                {!!
                                                !empty($info->permanent_country_id) ? $countryArr[$info->permanent_country_id] : ' '
                                                !!}
                                                <br/> --}}
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($info->permanent_division_id)
                                                            ? $countryWiseDivisionArr[$info->permanent_division_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($info->permanent_district_id) ? $districtArr[$info->permanent_district_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($info->permanent_thana_id) ? $thanaArr[$info->permanent_thana_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($info->permanent_post_office) ? $info->permanent_post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($info->permanent_post_code) ? $info->permanent_post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($info->permanent_vil_road_house) ? $info->permanent_vil_road_house : ' ' !!}
                                                    </td>
                                                    <td class="vcenter">
                                                        {{-- <b>@lang('label.COUNTRY'):</b>
                                                {!!
                                                !empty($info->present_country_id) ? $countryArr[$info->present_country_id] : ' '
                                                !!}
                                                <br/> --}}
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($info->present_division_id)
                                                            ? $countryWiseDivisionArr[$info->present_division_id]
                                                            : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($info->present_district_id) ? $districtArr[$info->present_district_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($info->present_thana_id) ? $thanaArr[$info->present_thana_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($info->present_post_office) ? $info->present_post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($info->present_post_code) ? $info->present_post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($info->present_vil_road_house) ? $info->present_vil_road_house : ' ' !!}
                                                    </td>
                                                    <td class="vcenter">{!! !empty($professionArr[$info->profession_id]) ? $professionArr[$info->profession_id] : '' !!} </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end close relative info-->
                <!--Overseas Relatives info-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-8 margin-bottom-10">
                                    <span class="bold">21. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.CLOSE_RELATIVES_LIVING_OVERSEAS').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                            <th class="vcenter"> @lang('label.RELATION') </th>
                                            <th class="vcenter"> @lang('label.NAME') </th>
                                            <th class="vcenter">@lang('label.AGE') </th>
                                            <th class="vcenter">@lang('label.PROFESSION') </th>
                                            <th class="vcenter">@lang('label.ADDRESS_OF_RESIDENCE') </th>
                                            <th class="vcenter">@lang('label.REMARKS') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$overseasRelativeInfo->isEmpty())
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($overseasRelativeInfo as $info)
                                                <tr>
                                                    <td class="vcenter text-center">
                                                        {{ ++$sl }}</td>
                                                    <td>{!! $info->relation !!}</td>
                                                    <td>{!! $info->name !!}</td>
                                                    <td>{!! $info->age !!}</td>
                                                    <td>{!! !empty($professionArr[$info->profession_id]) ? $professionArr[$info->profession_id] : '' !!}</td>
                                                    <td>{!! $info->residence_address !!}</td>
                                                    <td>{!! $info->remarks !!}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Overseas Relatives info-->
                <!--Serving Relatives info-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-10 margin-bottom-10">
                                    <span class="bold">22. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.INFORMATION_OF_SERVING_RELATIVES')
                                        (@lang('label.ARMED_FORCES_LAW_ENFORCING_ORG')).</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                            <th class="vcenter">@lang('label.DESIGNATION') &AMP;
                                                @lang('label.NAME')</th>
                                            <th class="vcenter"> @lang('label.RELATION') </th>
                                            <th class="vcenter">@lang('label.APPOINTMENT') </th>
                                            <th class="vcenter">@lang('label.ORGANIZATION') </th>
                                            <th class="vcenter">@lang('label.ADDRESS') </th>
                                            <th class="vcenter">@lang('label.REMARKS') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!$servingRelativeInfo->isEmpty())
                                            <?php
                                            $sl = 0;
                                            ?>
                                            @foreach ($servingRelativeInfo as $info)
                                                <tr>
                                                    <td class="vcenter text-center">
                                                        {{ ++$sl }}</td>
                                                    <td class="vcenter">{!! $info->designation . '' . $info->name !!}</td>
                                                    <td class="vcenter">{!! $info->relation !!}</td>
                                                    <td class="vcenter">{!! $info->appointment !!}</td>
                                                    <td class="vcenter">{!! $info->organization !!}</td>
                                                    <td class="vcenter">
                                                        <b>@lang('label.COUNTRY'):</b>
                                                        {!! !empty($info->country_id) ? $countryArr[$info->country_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DIVISION'):</b>
                                                        {!! !empty($info->division_id) ? $countryWiseDivisionArr[$info->division_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.DISTRICT'):</b>
                                                        {!! !empty($info->district_id) ? $districtArr[$info->district_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.THANA'):</b>
                                                        {!! !empty($info->thana_id) ? $thanaArr[$info->thana_id] : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_OFFICE'):</b>
                                                        {!! !empty($info->post_office) ? $info->post_office : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.POST_CODE'):</b>
                                                        {!! !empty($info->post_code) ? $info->post_code : ' ' !!}
                                                        <br />
                                                        <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                                                        {!! !empty($info->vil_road_house) ? $info->vil_road_house : ' ' !!}
                                                    </td>
                                                    <td class="vcenter">{!! $info->remarks !!}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Serving Relatives info-->
                <!--Verification Information info-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-10 margin-bottom-10">
                                    <span class="bold">23. </span>&nbsp;&nbsp;&nbsp;<span
                                        class="border-style-r2 bold">@lang('label.VERIFICATION_INFORMATION').</span>
                                </div>
                            </div>
                            <div class="table-responsive margin-left-r">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr class="">
                                            <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                            <th class="vcenter">@lang('label.SENDING_DATE')</th>
                                            <th class="vcenter"> @lang('label.RECEIVED_DATE') </th>
                                            <th class="vcenter">@lang('label.STATUS') </th>
                                            <th class="vcenter">@lang('label.REMARKS') </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($verificationInfo))
                                            <?php
                                            $sl = 0;
                                            ?>
                                            <tr>
                                                <td class="vcenter text-center">{{ ++$sl }}
                                                </td>
                                                <td class="vcenter">{!! $verificationInfo->sending_date !!}</td>
                                                <td class="vcenter">{!! $verificationInfo->received_date !!}</td>
                                                <td class="vcenter">{!! !empty($verificationInfo->status)
                                                    ? ($verificationInfo->status == '1'
                                                        ? __('label.YES')
                                                        : __('label.NO'))
                                                    : '' !!}</td>
                                                <td class="vcenter">{!! $verificationInfo->status == '2' ? $verificationInfo->remarks : '' !!}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end Verification Information info-->

                <!--agreement-->
                <div class="row margin-top-20">
                    <div class="col-md-12">
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-12 margin-bottom-10">
                                    <span class="bold">24. </span>&nbsp;&nbsp;&nbsp;<span
                                        class=" bold"
                                        style="border-bottom: 1px solid #000">@lang('label.AGREEMENT')</span>
                                    &nbsp;&nbsp;<span>@lang('label.AGREEMENT_TITLE').</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end aggrement-->
        <div class="row margin-top-30">
            <div class="col-md-12 margin-bottom-20">
                <h4 class="text-center uppercase">@lang('label.CONFIDENTIAL')</h4>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {

            $(document).on("change", "#trainingYearId", function() {
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitBioData/getBatch') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        training_year_id: trainingYearId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#batchId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            $('#batchId').html(
                                '<option value="0">@lang('label.SELECT_BATCH_OPT')</option>'
                            );
                            $('#reportBody').html('');
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error',
                                options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                            options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            <?php
if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
    ?>
            $(document).on("change", "#batchId", function() {
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                if (batchId == '0') {
                    $('#reportBody').html('');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitBioData/getCenter') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                            options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            <?php } ?>
            $(document).on("change", "#batchId,#centerId", function() {
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                $('#reportBody').html('');
                $('.js-source-states').select2();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitBioData/getRecruit') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#recruitId').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                            options);
                        App.unblockUI();
                    }
                }); //ajax
            });
        });
    </script>
@stop
