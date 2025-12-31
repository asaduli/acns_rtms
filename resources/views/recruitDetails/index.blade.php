@extends('layouts.default.master')
@section('data_count')
<!-- BEGIN CONTENT BODY -->
<!-- BEGIN PORTLET-->
@include('layouts.flash')
<!-- END PORTLET-->
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN PROFILE SIDEBAR -->
        <div class="profile-content">
            <div class="col-md-2">
                <br>
                <!-- PORTLET MAIN -->
                <ul class="list-unstyled profile-nav">
                    <li>
                        @if (!empty($recruitProfile->photo))
                        <img src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitProfile->photo }}"
                            class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                            alt="{{ $recruitProfile->full_name . ' ' . (!empty($recruitProfile->nick_name) ? $recruitProfile->nick_name : '') }}"
                            style="width: 250px;height: auto;" />
                        @else
                        <img src="{{ URL::to('/') }}/public/img/unknown.png"
                            class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                            alt="{{ $recruitProfile->full_name . ' ' . (!empty($recruitProfile->nick_name) ? $recruitProfile->nick_name : '') }}"
                            style="width: 250px;height: auto;" />
                        @endif
                    </li>
                </ul>
                <!-- SIDEBAR USER TITLE -->
                <div class="profile-usertitle">
                    <div class="text-center profile-usertitle-name">
                        {{ $recruitProfile->full_name . (!empty($recruitProfile->nick_name) ? ' (' .
                        $recruitProfile->nick_name . ')' : '') }}
                    </div>
                </div>
                <!-- END SIDEBAR USER TITLE -->
                <!-- END PORTLET MAIN -->
            </div>
            <!-- START:: User Basic Info -->
            <div class="col-md-10">
                <br>
                <!--<div class="column sortable ">-->
                <div class="portlet portlet-sortable box green-color-style">
                    <div class="portlet-title ui-sortable-handle">
                        <div class="caption">
                            <i class="fa fa-info-circle green-color-style-color"></i>@lang('label.BASIC_INFORMATION')
                        </div>
                    </div>
                    <div class="portlet-body" style="padding: 8px !important">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td class="fit bold info">@lang('label.BATCH')</td>
                                    <td>{{ $recruitProfile->batch_name }}</td>
                                    <td class="fit bold info">@lang('label.BRU_NAME')</td>
                                    <td>{{ $recruitProfile->bru }}</td>
                                </tr>
                                <tr>
                                    <td class="fit bold info">@lang('label.RECRUIT_NO')</td>
                                    <td colspan="3">{{ $recruitProfile->recruit_no }}</td>
                                </tr>
                                {{-- <tr>
                                    <td class="fit bold info">@lang('label.BATCH')</td>
                                    <td colspan="3">{{ $recruitProfile->batch_name }}</td>
                                    <td class="fit bold info">@lang('label.ARMS_SERVICES')</td>
                                    <td> {{ !empty($armsServiceArr[$recruitProfile->arms_svc_id]) ?
                                        $armsServiceArr[$recruitProfile->arms_svc_id] : '' }}
                                    </td>
                                </tr> --}}
                                <tr>
                                    <td class="fit bold info">@lang('label.ARMY_NO')</td>
                                    <td colspan="3">{{ $recruitProfile->army_no }}</td>
                                </tr>
                                <tr>
                                    <td class="fit bold info">@lang('label.TRADE')</td>
                                    <td colspan="3">{{ $recruitProfile->trade }}</td>
                                </tr>
                                <tr>
                                    <td class="fit bold info">@lang('label.MOBILE_NO')</td>
                                    <td colspan="3">{{ $recruitProfile->mobile_no }}</td>
                                    {{-- <td class="fit bold info">@lang('label.CAST')</td>
                                    <td>{{ $recruitProfile->cast }}</td> --}}
                                </tr>
                                <tr>
                                    <td class="fit bold info">@lang('label.HEIGHT')</td>
                                    <td colspan="3">
                                        @if ($recruitProfile->height_feet && $recruitProfile->height_inch)
                                            {{ "$recruitProfile->height_feet' $recruitProfile->height_inch\""}}
                                        @endif
                                    </td>
                                    {{-- <td class="fit bold info">@lang('label.BLOOD_GROUP')</td>
                                    <td> {{ !empty($recruitProfile->blood_group_id) ?
                                        Helper::bloodGroup($recruitProfile->blood_group_id) : '' }}
                                    </td> --}}
                                </tr>
                                {{-- <tr>
                                    <td class="fit bold info">@lang('label.NID')</td>
                                    <td>{{ $recruitProfile->nid_no }}</td>
                                    <td class="fit bold info">@lang('label.IDENTIFICATION_MARK')</td>
                                    <td>{{ $recruitProfile->indentification_mark }}</td>
                                </tr> --}}

                                <tr>
                                    <td class="fit bold info">@lang('label.RELIGION')</td>
                                    <td colspan="3">{{ !empty($recruitProfile->religion_id) ?
                                        $religionList[$recruitProfile->religion_id] : '' }}
                                    </td>
                                    {{-- <td class="fit bold info">@lang('label.EMAIL')</td>
                                    <td>{{ $recruitProfile->email }}</td> --}}
                                </tr>
                                {{-- <tr>
                                    <td class="fit bold info">@lang('label.DATE_OF_BIRTH')</td>
                                    <td>{{ $recruitProfile->date_of_birth }}</td>
                                    <td class="fit bold info">@lang('label.BIRTH_CERTIFICATE_NO')</td>
                                    <td>{{ $recruitProfile->birth_certificate_no }}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td class="fit bold info">@lang('label.APPOINMENT')</td>
                                    <td>{{ !empty($recruitProfile->appointment_id) ?  $battalionAppointmentList[$recruitProfile->appointment_id] : ''  }}</td>
                                    <td class="fit bold info">@lang('label.TRANSFERRED_UNIT')</td>
                                    <td colspan="3">{{ isset($recruitUnitArr[$recruitProfile->id]) ? $recruitUnitArr[$recruitProfile->id]: ''}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td class="fit bold info">@lang('label.INTERVIEW_TAKEN')</td>
                                    <td colspan="{{ !empty($recruitProfile->interview_taken) ? '1' : '3' }}">
                                        {{ !empty($recruitProfile->interview_taken) ? __('label.YES') : __('label.NO')
                                        }}
                                    </td>
                                    @if (!empty($recruitProfile->interview_taken))
                                    <td class="fit bold info">@lang('label.INTERVIEW_REMARKS')</td>
                                    <td>{{ $recruitProfile->interview_remarks }}</td>
                                    @endif
                                </tr> --}}
                            </table>
                        </div>
                    </div>
                </div>
                <!--</div>-->
            </div>
            <!-- END:: User Basic Info -->

            <div class="col-md-12">
                <br>
                <div class="column sortable ">
                    <div class="portlet portlet-sortable box green-color-style">
                        <div class="portlet-title ui-sortable-handle">
                            <div class="caption">
                                <i class="fa fa-cogs green-color-style-color"></i>@lang('label.SPECIAL_SKILL')
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                            </div>
                            <div class="actions">
                                <a href="#recruitSkillModal" role="button"
                                    class="btn border border-default btn-sm tooltips" id="recruitSkillId"
                                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}"
                                    data-toggle="modal" data-type="Create" title="@lang('label.CREATE_SKILL')">
                                    <i class="fa fa-plus"></i> {{ __('label.ADD') }}
                                </a>

                            </div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="vcenter"> {{ __('label.SERIAL') }} </th>
                                            <th class="vcenter"> {{ __('label.RECRUIT_SKILL') }} </th>
                                            <th class="vcenter"> {{ __('label.AWARD_INST') }} </th>
                                            <th class="vcenter"> {{ __('label.ACHIEVEMENT') }} </th>
                                            <th class="vcenter"> {{ __('label.SKILL_LEVEL') }} </th>
                                            <th class="vcenter"> {{ __('label.REMARKS') }} </th>
                                            <th class="text-center vcenter" style="width: 20%;">
                                                {{ trans('label.ACTION') }} </th>
                                        </tr>
                                    </thead>
                                    @if (!$specialSkill->isEmpty())
                                    <?php $serial = 1; ?> @foreach ($specialSkill as $skill)
                                    <tr>
                                        <td class="fit"> {{ $serial++ }}</td>
                                        <td class="vcenter">
                                            {{ !empty($rectSkillArr[$skill->rec_skill_id]) ?
                                            $rectSkillArr[$skill->rec_skill_id] : '' }}
                                        </td>
                                        <td class="vcenter">{{ $skill->award_inst }}</td>
                                        <td class="vcenter">{{ $skill->achievement }}</td>
                                        <td class="vcenter">{{ $skill->level ? Helper::skillLevel($skill->level) : null }}</td>
                                        <td class="vcenter">{{ $skill->remarks }}</td>
                                        <td>
                                            <div class='text-center'>
                                                <a class="btn  btn-primary btn-xs " data-toggle="modal"
                                                    data-skill-id="{{ !empty($skill->id) ? $skill->id : '' }}"
                                                    data-recruit-id="{{ !empty($skill->recruit_id) ? $skill->recruit_id : '' }}"
                                                    href="#recruitSkillModal" title="Edit" id="recruitSkillId">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <button class="btn btn-danger btn-xs delete_skill tooltips vcenter"
                                                    title="Delete"
                                                    data-skill-id="{{ !empty($skill->id) ? $skill->id : '' }}"
                                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                                    data-rel="tooltip" data-original-title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="6">{{ __('label.NO_DATA_FOUND') }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- BEGIN PROFILE CONTENT -->
<div class="profile-content">
    <br />
    <!-- START:: Address  Information -->
    <div class="col-md-12 column sortable ">
        <div class="portlet portlet-sortable box green-color-style">
            <div class="portlet-title ui-sortable-handle">
                <div class="caption">
                    <i class="fa fa-map green-color-style-color"></i>@lang('label.ADDRESS')
                </div>
                <div class="tools">
                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                </div>
                @if (count($recruitAddress) <= 0) <div class="actions">
                    <a href="#recruitAddressModal" role="button" class="btn border border-default btn-sm tooltips"
                        id="recruitAddressId"
                        data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}"
                        data-toggle="modal" title="@lang('label.CREATE_ADDRESS')">
                        <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                    </a>
            </div>
            @endif
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr class="">
                            <th class="vcenter"> {{ trans('label.SERIAL') }} </th>
                            <th class="vcenter"> {{ trans('label.PERMANENT_ADDRESS') }} </th>
                            <th class="vcenter"> {{ trans('label.PRESENT_ADDRESS') }} </th>
                            <th class="vcenter"> {{ trans('label.BORDER_FROM_PERMANENT_ADDRESS') }} </th>
                            <th class="vcenter"> {{ trans('label.BORDER_FROM_PRESENT_ADDRESS') }} </th>
                            <th class="text-center vcenter" style="width: 20%;"> {{ trans('label.ACTION') }}
                            </th>
                        </tr>
                    </thead>
                    @if (!$recruitAddress->isEmpty())
                    <?php $serial = 1; ?> @foreach ($recruitAddress as $recAddress)
                    <tr>
                        <td class="fit">{{ $serial++ }}</td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($countryArr[$recAddress->permanent_country_id])
                            ? $countryArr[$recAddress->permanent_country_id]
                            : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($countryWiseDivisionArr[$recAddress->permanent_division_id])
                            ? $countryWiseDivisionArr[$recAddress->permanent_division_id]
                            : ' ' !!}
                            <br />
                            <b>@lang('label.DISTRICT'):</b>
                            {!! !empty($districtArr[$recAddress->permanent_district_id])
                            ? $districtArr[$recAddress->permanent_district_id]
                            : ' ' !!}
                            <br />
                            <b>@lang('label.THANA'):</b>
                            {!! !empty($thanaArr[$recAddress->permanent_thana_id]) ?
                            $thanaArr[$recAddress->permanent_thana_id] : ' ' !!}
                            <br />
                            <b>@lang('label.POST_OFFICE'):</b>
                            {!! !empty($recAddress->permanent_post_office) ? $recAddress->permanent_post_office : ' '
                            !!}
                            <br />
                            <b>@lang('label.POST_CODE'):</b>
                            {!! !empty($recAddress->permanent_post_code) ? $recAddress->permanent_post_code : ' ' !!}
                            <br />
                            <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                            {!! !empty($recAddress->permanent_vil_road_house) ? $recAddress->permanent_vil_road_house :
                            ' ' !!}

                        </td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($countryArr[$recAddress->present_country_id]) ?
                            $countryArr[$recAddress->present_country_id] : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($recAddress->present_division_id) ?
                            $countryWiseDivisionArr[$recAddress->present_division_id] : ' ' !!}
                            <br />
                            <b>@lang('label.DISTRICT'):</b>
                            {!! !empty($recAddress->present_district_id) ?
                            $districtArr[$recAddress->present_district_id] : ' ' !!}
                            <br />
                            <b>@lang('label.THANA'):</b>
                            {!! !empty($recAddress->present_thana_id) ? $thanaArr[$recAddress->present_thana_id] : ' '
                            !!}
                            <br />
                            <b>@lang('label.POST_OFFICE'):</b>
                            {!! !empty($recAddress->present_post_office) ? $recAddress->present_post_office : ' ' !!}
                            <br />
                            <b>@lang('label.POST_CODE'):</b>
                            {!! !empty($recAddress->present_post_code) ? $recAddress->present_post_code : ' ' !!}
                            <br />
                            <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                            {!! !empty($recAddress->present_vil_road_house) ? $recAddress->present_vil_road_house : ' '
                            !!}
                        </td>
                        <td class="text-center vcenter">
                            {{ !empty($recAddress->border_from_permanent_address) ?
                            $recAddress->border_from_permanent_address . ' ' . __('label.KM') : '' }}
                        </td>
                        <td class="text-center vcenter">
                            {{ !empty($recAddress->border_from_present_address) ?
                            $recAddress->border_from_present_address . ' ' . __('label.KM') : '' }}
                        </td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn  btn-primary btn-xs tooltips" data-toggle="modal"
                                    data-address-id="{{ !empty($recAddress->id) ? $recAddress->id : '' }}"
                                    data-recruit-id="{{ !empty($recAddress->recruit_id) ? $recAddress->recruit_id : '' }}"
                                    href="#recruitAddressModal" title="Edit" data-type="Edit" id="recruitAddressId">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <button class="btn btn-danger btn-xs delete_address tooltips vcenter" title="Delete"
                                    data-address-id="{{ !empty($recAddress->id) ? $recAddress->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="submit" data-placement="top"
                                    data-rel="tooltip" data-ordelete_btniginal-title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="6">{{ trans('label.NO_DATA_FOUND') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- END:: Address  Information -->

@if(false)
    <!-- START:: Health history experience-->
    <div class="col-md-12 column sortable">
        <div class="portlet portlet-sortable box green-color-style">
            <div class="portlet-title ui-sortable-handle">
                <div class="caption">
                    <i class="fa fa-heartbeat green-color-style-color"></i>@lang('label.HEALTH_HISTORY')
                </div>
                <div class="tools">
                    <a class="collapse"></a>
                </div>
                <div class="actions">
                    <a href="#recruitHealthHistoryModal" role="button" class="btn border border-default btn-sm tooltips"
                        id="recruitHealthHistoryId"
                        data-recruit-id="{{$recruitProfile->id}}" data-toggle="modal"
                        title="@lang('label.ADD_HEALTH_HISTORY')">
                        @if($recruitHealthProfile?->health_history)
                            <i class="fa fa-edit"></i> @lang('label.EDIT')
                        @else
                            <i class="fa fa-plus"></i> @lang('label.ADD')
                        @endif
                    </a>
                </div>
            </div>
            <div class="portlet-body form">

                @if($recruitHealthHistory = optional($recruitHealthProfile)->health_history)
                    <div class="d-table form-horizontal" id="healthHistorySection" inert>

                        {{-- present_disease --}}
                        <div class="form-group col-md-12">
                            <label class="control-label col-md-4">1. Currently any disease:</label>
                            <div class="checkbox col-md-1 control-label">
                                <label>
                                    <input name="present_disease.diseased" disabled {{ $recruitHealthHistory->present_disease->diseased === true ? 'checked' : null }} value="true" type="radio"> Yes
                                </label>
                            </div>
                            <div class="checkbox col-md-1 control-label">
                                <label>
                                <input name="present_disease.diseased" disabled {{ $recruitHealthHistory->present_disease->diseased === false ?  'checked' : null }} value="false" type="radio"> No
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="present_disease.disease_name" readonly value="{{ $recruitHealthHistory->present_disease->disease_name }}" class="form-control" placeholder="Disease name">
                            </div>
                        </div>

                        {{-- ongoing_medicine --}}
                        <div class="form-group col-md-12">
                            <label class="control-label col-md-4">2. Any Medicine that be taken regularly:</label>
                            <div class="checkbox col-md-1 control-label">
                                <label>
                                    <input name="ongoing_medicine.on_medication" disabled {{ $recruitHealthHistory->ongoing_medicine->on_medication === true ? 'checked' : null }} value="true" type="radio"> Yes
                                </label>
                            </div>
                            <div class="checkbox col-md-1 control-label">
                                <label>
                                <input name="ongoing_medicine.on_medication" disabled {{ $recruitHealthHistory->ongoing_medicine->on_medication === false ? 'checked' : null }} value="false" type="radio"> No
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input name="ongoing_medicine.medicine_name" readonly type="text" class="form-control" value="{{ $recruitHealthHistory->ongoing_medicine->medicine_name }}" placeholder="Medicine name">
                            </div>
                        </div>

                        {{-- previous_health_issue --}}
                        <div class="form-group col-md-12">
                            <label class="control-label col-md-4">3. Previouly, any Major health issue:</label>
                            <div class="col-md-6">
                                <input type="text" name="previous_health_issue" readonly value="{{ $recruitHealthHistory->previous_health_issue }}" class="form-control">
                            </div>
                        </div>

                        {{-- covid --}}
                        <fieldset class="form-group col-md-12">
                            <legend>4. Covid</legend>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">a. Affected by COVID:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="covid.affected_by_covid" disabled value="true" {{ $recruitHealthHistory->covid->affected_by_covid === true ? 'checked' : null }} type="radio"> Yes
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="covid.affected_by_covid" disabled value="false" {{ $recruitHealthHistory->covid->affected_by_covid === false ? 'checked' : null }} type="radio"> No
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">b. Shortness of breath:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="covid.shortness_of_breath" disabled value="true" {{ $recruitHealthHistory->covid->shortness_of_breath === true ? 'checked' : null }} type="radio"> Yes
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="covid.shortness_of_breath" disabled value="false" {{ $recruitHealthHistory->covid->shortness_of_breath === false ? 'checked' : null }} type="radio"> No
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">c. Lung infection (percentage):</label>
                                <div class="col-md-6">
                                    <input type="text" name="covid.lung_infection" readonly value="{{ $recruitHealthHistory->covid->lung_infection }}" class="form-control">
                                </div>
                            </div>
                        </fieldset>

                        {{-- vaccine --}}
                        <fieldset class="form-group col-md-12">
                            <legend>5. Vaccine</legend>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">a. COVID-19:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="vaccine.covid_19.0" disabled value="1st" {{ $recruitHealthHistory->vaccine->covid_19[0] ? 'checked' : null }} type="checkbox"> 1st
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="vaccine.covid_19.1" disabled value="2nd" {{ $recruitHealthHistory->vaccine->covid_19[1] ? 'checked' : null }} type="checkbox"> 2nd
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="vaccine.covid_19.2" disabled value="3rd" {{ $recruitHealthHistory->vaccine->covid_19[2] ? 'checked' : null }} type="checkbox"> 3rd
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">b. Hepatitis B:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="vaccine.hepatitis_b.0" disabled value="1st" {{ $recruitHealthHistory->vaccine->hepatitis_b[0] ? 'checked' : null }} type="checkbox"> 1st
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="vaccine.hepatitis_b.1" disabled value="2nd" {{ $recruitHealthHistory->vaccine->hepatitis_b[1] ? 'checked' : null }} type="checkbox"> 2nd
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="vaccine.hepatitis_b.2" disabled value="booster" {{ $recruitHealthHistory->vaccine->hepatitis_b[2] ? 'checked' : null }} type="checkbox"> booster
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">c. Tetanus:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="vaccine.tetanus.0" disabled value="1st" {{ $recruitHealthHistory->vaccine->tetanus[0] ? 'checked' : null }} type="checkbox"> 1st
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                    <input name="vaccine.tetanus.1" disabled value="2nd" {{ $recruitHealthHistory->vaccine->tetanus[1] ? 'checked' : null }} type="checkbox"> 2nd
                                    </label>
                                </div>
                            </div>
                        </fieldset>

                        {{-- family_health_history --}}
                        <fieldset class="form-group col-md-12">
                            <legend>6. Family health history</legend>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">a. Father:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="family_health_history.father" value="{{ $recruitHealthHistory->family_health_history->father }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">b. Mother:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="family_health_history.mother" value="{{ $recruitHealthHistory->family_health_history->mother }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">c. Hereditary disease:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="family_health_history.hereditary_disease" value="{{ $recruitHealthHistory->family_health_history->hereditary_disease }}" class="form-control">
                                </div>
                            </div>
                        </fieldset>

                        {{-- health_test --}}
                        <fieldset class="form-group col-md-12">
                            <legend>7. Health test</legend>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">a. Pulse:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.pulse" value="{{ $recruitHealthHistory->health_test->pulse }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">b. Blood pressure:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.blood_pressure" value="{{ $recruitHealthHistory->health_test->blood_pressure }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">c. Chest size:</label>
                                <label class="control-label col-md-1">normal</label>
                                <div class="col-md-2">
                                    <input type="text" readonly name="health_test.chest_size.normal" value="{{ $recruitHealthHistory->health_test->chest_size->normal }}" class="form-control">
                                </div>
                                <label class="control-label col-md-1">inflated</label>
                                <div class="col-md-2">
                                    <input type="text" readonly name="health_test.chest_size.inflated" value="{{ $recruitHealthHistory->health_test->chest_size->inflated }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">d. Heart:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.heart" value="{{ $recruitHealthHistory->health_test->heart }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">e. Lung:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.lung" value="{{ $recruitHealthHistory->health_test->lung }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">f. 3 ball test:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.3_ball_test" value="{{ $recruitHealthHistory->health_test->{'3_ball_test'} }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">g. ENT:</label>
                                <div class="col-md-6">
                                    <input type="text" readonly name="health_test.ent" value="{{ $recruitHealthHistory->health_test->ent }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">h. Gross Knock Knee:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="health_test.gross_knock_knee" disabled {{ $recruitHealthHistory->health_test->gross_knock_knee === true ? 'checked' : null }} value="true" type="radio"> Yes
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="health_test.gross_knock_knee" disabled {{ $recruitHealthHistory->health_test->gross_knock_knee === false ? 'checked' : null }} value="false" type="radio"> No
                                    </label>
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">i. Varicose vein:</label>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="health_test.vericose_vein" disabled value="true" {{ $recruitHealthHistory->health_test->vericose_vein === true ? 'checked' : null }} type="radio"> Yes
                                    </label>
                                </div>
                                <div class="checkbox col-md-1 control-label">
                                    <label>
                                        <input name="health_test.vericose_vein" disabled value="false" {{ $recruitHealthHistory->health_test->vericose_vein === false ? 'checked' : null }} type="radio"> No
                                    </label>
                                </div>
                            </div>
                        </fieldset>

                        {{-- screening_lab_test --}}
                        <fieldset class="form-group col-md-12">
                            <legend>8. Screening lab test</legend>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">a. CBC:</label>
                                <div class="col-md-6">
                                    <input type="text" name="screening_lab_test.cbc" readonly value="{{ $recruitHealthHistory->screening_lab_test->cbc }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">b. ECG:</label>
                                <div class="col-md-6">
                                    <input type="text" name="screening_lab_test.ecg" readonly value="{{ $recruitHealthHistory->screening_lab_test->ecg }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">c. CXR:</label>
                                <div class="col-md-6">
                                    <input type="text" name="screening_lab_test.cxr" readonly value="{{ $recruitHealthHistory->screening_lab_test->cxr }}" class="form-control">
                                </div>
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label col-md-4">d. S. Creatinine:</label>
                                <div class="col-md-6">
                                    <input type="text" name="screening_lab_test.s_creatinine" readonly value="{{ $recruitHealthHistory->screening_lab_test->s_creatinine }}" class="form-control">
                                </div>
                            </div>
                        </fieldset>

                    </div>
                @else
                    <div class="alert alert-info margin-bottom-0" role="alert"> @lang('label.NO_DATA_FOUND')</div>
                @endif

            </div>
        </div>
    </div>
    <!-- END:: Health history experience-->

    <!-- START:: Health issue during training time-->
    <div class="col-md-12 column sortable">
        <div class="portlet portlet-sortable box green-color-style">
            <div class="portlet-title ui-sortable-handle">
                <div class="caption">
                    <i class="fa fa-edit green-color-style-color"></i>
                    @lang('label.HEALTH_ISSUE_TRAINING_PERIOD')
                </div>
                <div class="tools">
                    <a class="collapse"></a>
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::open(['group' => 'form', 'id' => 'trainingTimeHealthIssue']) !!}
                {{-- {!! Form::hidden('recruit_id', $recruitProfile->id) !!} --}}
                <div class="form-body">
                    <div class="form-group mt-repeater">
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-center" width="20%">@lang('label.DATE')</th>
                                            <th class="text-center" width="30%">@lang('label.PROBLEMS')</th>
                                            <th class="text-center" width="20%">@lang('label.TEST_RESULT')</th>
                                            <th class="text-center" width=20%>@lang('label.DISPOSAL')</th>
                                            <th class="text-center"width="10%">
                                                <a data-repeater-create class="btn btn-icon-only purple pull-right" id="reapterCreateBtn">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div data-repeater-list="health_issue_during_training">

                            {{-- @if (!$medicalIssuePrevData->isEmpty())
                                @foreach ($medicalIssuePrevData as $item)
                                    <div data-repeater-item
                                        class="mt-repeater-item prev-course-style">
                                        <div class="row mt-repeater-row">
                                            <table class="table no-border">
                                                <tbody>
                                                    <tr>

                                                        <td width="20%">   {{ Form::text('date',isset($value)? $value : null, ['class' => 'form-control datetimepicker','placeholder'=>'YYYY--MM-DD']) }}</td>
                                                <td width="30%"> {!! Form::text('problems', isset($value) ? $value : null, ['class' => 'form-control', 'placeholder' => 'Enter Problems here']) !!} </td>
                                                <td width ="20%"> {!! Form::text('test_result',isset($value)? $value :null, ['class' => 'form-control', 'placeholder' => 'Enter Test Result']) !!} </td>
                                                <td width ="20%"> {!! Form::text('disposal', isset($value) ? $value : null, ['class' => 'form-control', 'placeholder' => 'Enter Disposal']) !!} </td>
                                                <td width="10%">
                                                    <a href="javascript:;" data-repeater-delete
                                                        class="btn btn-danger">
                                                        <i class="fa fa-close"></i>
                                                    </a>
                                                </td>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            @else --}}

                            @if($recruitHealthProfile?->health_issue_during_training)
                                @foreach ($recruitHealthProfile->health_issue_during_training as $item)
                                    <div data-repeater-item>
                                        <div class="row">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%">{!! Form::text('date', $item->date, ['class' => 'form-control datetimepicker','placeholder'=>'YYYY--MM--DD']) !!}</td>
                                                        <td width="30%">{!! Form::text('problems', $item->problems, ['class' => 'form-control', 'placeholder' => 'Enter Problems here']) !!}</td>
                                                        <td width="20%">{!! Form::text('test_result', $item->test_result, ['class' => 'form-control', 'placeholder' => 'Enter Test Result']) !!}</td>
                                                        <td width="20%">{!! Form::text('disposal', $item->disposal, ['class' => 'form-control', 'placeholder' => 'Enter Disposal']) !!}</td>
                                                        <td width="10%">
                                                            <a data-repeater-delete class="btn btn-danger">
                                                                <i class="fa fa-close"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div data-repeater-item>
                                    <div class="row">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <td width="20%">{!! Form::text('date', null, ['class' => 'form-control datetimepicker','placeholder'=>'YYYY--MM--DD']) !!}</td>
                                                    <td width="30%">{!! Form::text('problems', null, ['class' => 'form-control', 'placeholder' => 'Enter Problems here']) !!}</td>
                                                    <td width="20%">{!! Form::text('test_result', null, ['class' => 'form-control', 'placeholder' => 'Enter Test Result']) !!}</td>
                                                    <td width="20%">{!! Form::text('disposal', null, ['class' => 'form-control', 'placeholder' => 'Enter Disposal']) !!}</td>
                                                    <td width="10%">
                                                        <a data-repeater-delete class="btn btn-danger">
                                                            <i class="fa fa-close"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                        </div>
                        <div class="row">
                            <div class="text-center col-md-12">
                                <button type="submit" class="btn green" data-recruit-id="{{ $recruitProfile->id }}" id="trainingTimeHealthIssueSubmit">@lang('label.SAVE')</button>
                            </div>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <!-- END:: Health issue during training time-->
@endif

<!-- START:: Government Job experience table-->
<div class="col-md-12 column sortable ">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i class="fa fa-briefcase green-color-style-color"></i>@lang('label.GOVT_EXPERIENCE')
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>

            @if (!isset($govtJobExperience[0]) || $govtJobExperience[0]->applicable_status == '1')
            <div class="actions">
                <a href="#recruitJobExperienceModal" role="button" class="btn border border-default btn-sm tooltips"
                    id="recruitJobExperienceId"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_JOB_EXPERIENCE')">
                    <i class="fa fa-plus"></i> {{ __('label.ADD') }}
                </a>
            </div>
            @endif
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th> {{ __('label.SERIAL') }} </th>
                            <th> {{ __('label.INSTITUTE_NAME') }} </th>
                            <th> {{ __('label.APPOINTMENT') }} </th>
                            <th> {{ __('label.FROM_DATE') }} </th>
                            <th> {{ __('label.TO_DATE') }} </th>
                            <th class="tooltips"> {{ __('label.REMARKS') }} </th>
                            <th style="width: 10%;"> {{ trans('label.ACTION') }} </th>
                        </tr>
                    </thead>
                    @if (!$govtJobExperience->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($govtJobExperience as $jobExperience)
                    <tr>
                        @if ($jobExperience->applicable_status == '2')
                        <td colspan="6">{{ __('label.NOT_APPLICABLE') }}</td>
                        @else
                        <td class="fit"> {{ $serial++ }}</td>
                        <td>{{ $jobExperience->institute_name }}</td>
                        <td>{{ $jobExperience->appointment }}</td>
                        <td>{{ $jobExperience->from_date }}</td>
                        <td>{{ $jobExperience->to_date }}</td>
                        <td>{{ $jobExperience->remarks }}</td>
                        @endif
                        <td>
                            <div class='text-center'>
                                @if ($jobExperience->applicable_status == '1')
                                <a class="btn  btn-primary btn-xs " data-toggle="modal"
                                    data-gov-job-ex-id="{{ !empty($jobExperience->id) ? $jobExperience->id : '' }}"
                                    data-recruit-id="{{ !empty($jobExperience->recruit_id) ? $jobExperience->recruit_id : '' }}"
                                    href="#recruitJobExperienceModal" title="Edit" id="recruitJobExperienceId">
                                    <i class="fa fa-edit"></i>
                                </a>
                                @endif

                                <button class="btn btn-danger btn-xs delete_gov_job_ex tooltips vcenter" title="Delete"
                                    data-gov-job-ex-id="{{ !empty($jobExperience->id) ? $jobExperience->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="submit" data-placement="top"
                                    data-rel="tooltip" data-original-title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="8">{{ __('label.NO_DATA_FOUND') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
{{-- </div> --}}
<!-- END:: Government Job experience table-->

<!-- START:: Education Level -->
<div class="col-md-12 column sortable ">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i class="fa fa-institution green-color-style-color"></i>@lang('label.EDUCATIONAL_LEVEL')
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#eduLevelModal" role="button" class="btn border border-default btn-sm tooltips" id="eduLevelId"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    data-type="Create" title="@lang('label.CREATE_EDUCATIONAL_LEVEL')">
                    <i class="fa fa-plus"></i> {{ __('label.ADD') }}
                </a>

            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr class="">
                            <th class="vcenter"> {{ __('label.SERIAL') }} </th>
                            <th class="vcenter"> {{ __('label.ACADEMIC_LEVEL') }} </th>
                            <th class="vcenter"> {{ __('label.INSTITUTE_NAME') }} </th>
                            <th class="vcenter"> {{ __('label.YEAR_ACHIVEMENT') }} </th>
                            <th class="vcenter"> {{ __('label.REGISTRATION_NUMBER') }} </th>
                            <th class="vcenter"> {{ __('label.DIVISION') }} </th>
                            <th class="vcenter"> {{ __('label.BOARD') }} </th>
                            <th class="vcenter"> {{ __('label.RESULT') }} </th>
                            <th class="vcenter"> {{ __('label.GRADE') }} </th>
                            <th class="vcenter"> {{ __('label.REMARKS') }} </th>
                            <th class="text-center vcenter" style="width: 10%;"> {{ trans('label.ACTION') }} </th>
                        </tr>
                    </thead>
                    @if (!$eduLevel->isEmpty())
                    <?php $serial = 1; ?> @foreach ($eduLevel as $educationalLevel)
                    <tr>

                        <td class="fit"> {{ $serial++ }}</td>
                        <td class="vcenter">
                            {{ !empty($educationalLevel->academic_level_id) ?
                            $academicLevelArr[$educationalLevel->academic_level_id] : null }}
                        </td>
                        <td class="vcenter">{{ $educationalLevel->institute_name }}</td>
                        <td class="vcenter">{{ $educationalLevel->year_achivement }}</td>
                        <td class="vcenter">{{ $educationalLevel->registration_no }}</td>
                        <td class="vcenter">
                            {{ !empty($divisionArr[$educationalLevel->division]) ?
                            $divisionArr[$educationalLevel->division] : '' }}
                        </td>
                        <td class="vcenter">
                            {{ !empty($boardArr[$educationalLevel->board_id]) ? $boardArr[$educationalLevel->board_id] :
                            null }}
                        </td>
                        <td class="vcenter">{{ $educationalLevel->result }}</td>
                        <td class="vcenter">
                            {{ !empty($gradeArr[$educationalLevel->grade_id]) ? $gradeArr[$educationalLevel->grade_id] :
                            '' }}
                        </td>
                        <td class="vcenter">{{ $educationalLevel->remarks }}</td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                    data-edu-level-id="{{ !empty($educationalLevel->id) ? $educationalLevel->id : '' }}"
                                    data-recruit-id="{{ !empty($educationalLevel->recruit_id) ? $educationalLevel->recruit_id : '' }}"
                                    href="#eduLevelModal" title="Edit" id="eduLevelId">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <button class="btn btn-danger btn-xs delete-edu-level tooltips vcenter" title="Delete"
                                    data-edu-level-id="{{ !empty($educationalLevel->id) ? $educationalLevel->id : '' }}"
                                    type="button" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="11">{{ __('label.NO_DATA_FOUND') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- END:: Educational Level -->

<!-- Start:: Academic Student Activities  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-graduation-cap green-color-style-color"></i>@lang('label.STUDENT_LIFE')&nbsp;(@lang('label.IMPORTANT_ACADEMIC_ACTIVITIES'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            @if (!isset($academicStudents[0]) || $academicStudents[0]->applicable_status == '1')
            <div class="actions">
                <a href="#academicModal" role="button"
                    class="btn border border-default btn-sm tooltips academic-activities"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_IMPORTANT_ACADEMIC_ACTIVITIES')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

            </div>
            @endif
        </div>
        <div class="portlet-body">
            <div class="table-scrollable table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter"> @lang('label.INSTITUTE_NAME') </th>
                            <th class="vcenter">@lang('label.STUDY_DURATION') </th>
                            <th class="vcenter"> @lang('label.CLASS') </th>
                            <th class="vcenter">@lang('label.ACHIEVEMENT')</th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$academicStudents->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($academicStudents as $academicStudentInfo)
                    <tr>
                        <td class="fit"> {!! $serial++ !!}</td>
                        <td class="vcenter">{!! $academicStudentInfo->institute_name !!}</td>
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
                        <td class="vcenter">{!! $academicStudentInfo->class !!}</td>
                        <td class="vcenter"> {!! $academicStudentInfo->achievement !!}</td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn  btn-primary btn-xs academic-activities" data-toggle="modal"
                                    data-activities-id="{{ !empty($academicStudentInfo->id) ? $academicStudentInfo->id : '' }}"
                                    data-recruit-id="{{ !empty($academicStudentInfo->recruit_id) ? $academicStudentInfo->recruit_id : '' }}"
                                    href="#academicModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-academic-activity tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-activities-id="{{ !empty($academicStudentInfo->id) ? $academicStudentInfo->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Academic Student Activities -->

<!-- Start:: Political Student Activities  -->
{{-- <div class="col-md-12 column sortable ">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-graduation-cap green-color-style-color"></i>@lang('label.STUDENT_LIFE')&nbsp;(@lang('label.POLITICAL_ACTIVITIES'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#politicalModal" role="button"
                    class="btn border border-default btn-sm tooltips political-activities"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_POLITICAL_ACTIVITIES')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>
            </div>

        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter" rowspan="2"> @lang('label.SERIAL') </th>
                            <th class="vcenter" rowspan="2"> @lang('label.POLITICAL_PARTY_NAME') </th>
                            <th class="vcenter" rowspan="2"> @lang('label.YEAR') </th>
                            <th class="vcenter" rowspan="2">@lang('label.DESIGNATION') </th>
                            <th class="text-center vcenter" colspan="2">@lang('label.TENURE') </th>
                            <th class="vcenter" rowspan="2"> @lang('label.REMARKS') </th>
                            <th class="vcenter" rowspan="2"> @lang('label.ACTION')</th>
                        </tr>
                        <tr>
                            <th>@lang('label.FROM_DATE')</th>
                            <th>@lang('label.TO_DATE')</th>
                        </tr>
                    </thead>
                    @if (!$politicalActivities->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($politicalActivities as $politicalActivityInfo)
                    <tr>
                        <td class="fit"> {!! $serial++ !!}</td>
                        <td>{!! $politicalActivityInfo->political_party_name !!}</td>
                        <td>{!! $politicalActivityInfo->year !!}</td>
                        <td>{!! $politicalActivityInfo->designation !!}</td>
                        <td>{!! $politicalActivityInfo->from_date !!}</td>
                        <td>{!! $politicalActivityInfo->to_date !!}</td>
                        <td>{!! $politicalActivityInfo->remarks !!}</td>
                        <td>
                            <div class='text-center'>
                                <a class="btn  btn-primary btn-xs political-activities" data-toggle="modal"
                                    data-activities-id="{{ !empty($politicalActivityInfo->id) ? $politicalActivityInfo->id : '' }}"
                                    data-recruit-id="{{ !empty($politicalActivityInfo->recruit_id) ? $politicalActivityInfo->recruit_id : '' }}"
                                    href="#politicalModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-political-activity tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-activities-id="{{ !empty($politicalActivityInfo->id) ? $politicalActivityInfo->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div> --}}
<!-- End:: Political Student Activities -->

<!-- Start:: Family Information (General Information)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.GENERAL_INFORMATION'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            @if (count($generalInfo) <= 0) <div class="actions">
                <a href="#generalInfoModal" role="button" class="btn border border-default btn-sm tooltips general-info"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_GENERAL_INFO')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>
        </div>
        @endif
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="vcenter"> @lang('label.SERIAL') </th>
                        <th class="vcenter"> @lang('label.RESIDENCE') </th>
                        <th class="vcenter"> @lang('label.PARTICIPATION') </th>
                        <th class="vcenter"> @lang('label.OTHERS') </th>
                        <th class="vcenter"> @lang('label.CIVIL_CASE_CATEGORY') </th>
                        <th class="vcenter"> @lang('label.SECTION') </th>
                        <th class="vcenter">@lang('label.MARITAL_STATUS') </th>
                        <th class="text-center vcenter"> @lang('label.ACTION')</th>
                    </tr>
                </thead>
                @if (!$generalInfo->isEmpty())
                <?php $serial = 1; ?>
                @foreach ($generalInfo as $information)
                <tr>
                    <td class="fit"> {!! $serial++ !!}</td>
                    <td>{!! !empty($residenceArr[$information->residence]) ? $residenceArr[$information->residence] :
                        null !!}</td>
                    <td>{!! $information->participation !!}</td>
                    <td>{!! !empty($information->other) ? $information->other : null !!}</td>
                    <td>{!! !empty($civilCaseCatArr[$information->civil_case_cat_id])
                        ? $civilCaseCatArr[$information->civil_case_cat_id]
                        : null !!}</td>
                    <td>{!! !empty($information->section) ? $information->section : null !!}</td>
                    <td>{!! !empty($maritalStatusArr[$information->marital_status])
                        ? $maritalStatusArr[$information->marital_status]
                        : null !!}</td>
                    <td>
                        <div class='text-center'>
                            <a class="btn  btn-primary btn-xs general-info tooltips" data-toggle="modal"
                                data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                data-recruit-id="{{ !empty($information->recruit_id) ? $information->recruit_id : '' }}"
                                href="#generalInfoModal" title="@lang('label.EDIT')">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-xs delete-general-info tooltips vcenter"
                                title="@lang('label.DELETE')"
                                data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                data-token="{{ csrf_token() }}" type="button" data-placement="top" data-rel="tooltip"
                                data-original-title="@lang('label.DELETE')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
</div>
</div>
<!-- End:: Family Information (General Information) -->

<!-- Start:: Family Information (Member)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.MEMBER'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#memberModal" role="button" class="btn border border-default btn-sm tooltips member-info"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_MEMBER')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter"> @lang('label.RELATION') </th>
                            <th class="vcenter"> @lang('label.NAME') </th>
                            <th class="vcenter">@lang('label.AGE') </th>
                            <th class="vcenter">@lang('label.PERMANENT_ADDRESS') </th>
                            <th class="vcenter">@lang('label.PRESENT_ADDRESS') </th>
                            <th class="vcenter">@lang('label.PROFESSION') </th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$memberInfo->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($memberInfo as $information)
                    <tr>
                        <td class="fit vcenter"> {!! $serial++ !!}</td>
                        <td class="vcenter">{!! !empty($information->relation_family_id) ?
                            $familyRelationArr[$information->relation_family_id] : '' !!}</td>
                        <td class="vcenter">{!! $information->name !!}</td>
                        <td class="vcenter">{!! $information->age !!}</td>

                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($information->permanent_country_id) ?
                            $countryArr[$information->permanent_country_id] : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($information->permanent_division_id)
                            ? $countryWiseDivisionArr[$information->permanent_division_id]
                            : ' ' !!}
                            <br />
                            <b>@lang('label.DISTRICT'):</b>
                            {!! !empty($information->permanent_district_id) ?
                            $districtArr[$information->permanent_district_id] : ' ' !!}
                            <br />
                            <b>@lang('label.THANA'):</b>
                            {!! !empty($information->permanent_thana_id) ? $thanaArr[$information->permanent_thana_id] :
                            ' ' !!}
                            <br />
                            <b>@lang('label.POST_OFFICE'):</b>
                            {!! !empty($information->permanent_post_office) ? $information->permanent_post_office : ' '
                            !!}
                            <br />
                            <b>@lang('label.POST_CODE'):</b>
                            {!! !empty($information->permanent_post_code) ? $information->permanent_post_code : ' ' !!}
                            <br />
                            <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                            {!! !empty($information->permanent_vil_road_house) ? $information->permanent_vil_road_house
                            : ' ' !!}

                        </td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($information->present_country_id) ? $countryArr[$information->present_country_id]
                            : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($information->present_division_id) ?
                            $countryWiseDivisionArr[$information->present_division_id] : ' ' !!}
                            <br />
                            <b>@lang('label.DISTRICT'):</b>
                            {!! !empty($information->present_district_id) ?
                            $districtArr[$information->present_district_id] : ' ' !!}
                            <br />
                            <b>@lang('label.THANA'):</b>
                            {!! !empty($information->present_thana_id) ? $thanaArr[$information->present_thana_id] : ' '
                            !!}
                            <br />
                            <b>@lang('label.POST_OFFICE'):</b>
                            {!! !empty($information->present_post_office) ? $information->present_post_office : ' ' !!}
                            <br />
                            <b>@lang('label.POST_CODE'):</b>
                            {!! !empty($information->present_post_code) ? $information->present_post_code : ' ' !!}
                            <br />
                            <b>@lang('label.VILL_ROAD_HOUSE'):</b>
                            {!! !empty($information->present_vil_road_house) ? $information->present_vil_road_house : '
                            ' !!}
                        </td>
                        <td class="vcenter">{!! !empty($professionArr[$information->profession_id]) ?
                            $professionArr[$information->profession_id] : '' !!} </td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn btn-primary btn-xs member-info tooltips" data-toggle="modal"
                                    data-member-id="{{ !empty($information->id) ? $information->id : '' }}"
                                    data-recruit-id="{{ !empty($information->recruit_id) ? $information->recruit_id : '' }}"
                                    href="#memberModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-member-info tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-member-id="{{ !empty($information->id) ? $information->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Family Information (Member) -->

<!-- Start:: Family Information (Main Earning Member)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.MAIN_EARNING_MEMBER'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#earningInfoModal" role="button" class="btn border border-default btn-sm tooltips earning-info"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_MAIN_EARNING_MEMBER')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter"> @lang('label.NAME') </th>
                            <th class="vcenter"> @lang('label.RELATION') </th>
                            <th class="vcenter">@lang('label.DETAIL_ADDRESS') </th>
                            <th class="vcenter">@lang('label.MOBILE') </th>
                            <th class="vcenter">@lang('label.PROFESSION') </th>
                            <th class="vcenter">@lang('label.MONTHLY_INCOME') </th>
                            <th class="vcenter">@lang('label.REMARKS') </th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$earningInfo->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($earningInfo as $information)
                    <tr>
                        <td class="vcenter fit"> {!! $serial++ !!}</td>
                        <td class="vcenter">{!! $information->name !!}</td>
                        <td class="vcenter">{!! !empty($information->relation_family_id) ?
                            $familyRelationArr[$information->relation_family_id] : '' !!}</td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($information->country_id) ? $countryArr[$information->country_id] : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($information->division_id) ? $countryWiseDivisionArr[$information->division_id] :
                            ' ' !!}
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
                        <td class="vcenter">{!! !empty($professionArr[$information->profession_id]) ?
                            $professionArr[$information->profession_id] : '' !!} </td>
                        <td class="vcenter">{!! $information->monthly_income !!}</td>
                        <td class="vcenter">{!! $information->remarks !!}</td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn btn-primary btn-xs earning-info tooltips" data-toggle="modal"
                                    data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                    data-recruit-id="{{ !empty($information->recruit_id) ? $information->recruit_id : '' }}"
                                    href="#earningInfoModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-earning-info tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Family Information (Main Earning Member) -->

<!-- Start:: Family Information (Close Relative Info)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.CLOSE_RELATIVES_INFORMATION'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#relativeInfoModal" role="button"
                    class="btn border border-default btn-sm tooltips relative-info"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_CLOSE_RELATIVES_INFORMATION')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter"> @lang('label.RELATION') </th>
                            <th class="vcenter"> @lang('label.NAME') </th>
                            <th class="vcenter">@lang('label.AGE') </th>
                            <th class="vcenter">@lang('label.PERMANENT_ADDRESS') </th>
                            <th class="vcenter">@lang('label.PRESENT_ADDRESS') </th>
                            <th class="vcenter">@lang('label.PROFESSION') </th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$relativeInfo->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($relativeInfo as $info)
                    <tr>
                        <td class="vcenter fit"> {!! $serial++ !!}</td>
                        <td class="vcenter">{!! !empty($info->relation_close_relative_id) ?
                            $closeRelationArr[$info->relation_close_relative_id] : '' !!}</td>
                        <td class="vcenter">{!! $info->name !!}</td>
                        <td class="vcenter">{!! $info->age !!}</td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($info->permanent_country_id) ? $countryArr[$info->permanent_country_id] : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($info->permanent_division_id) ?
                            $countryWiseDivisionArr[$info->permanent_division_id] : ' ' !!}
                            <br />
                            <b>@lang('label.DISTRICT'):</b>
                            {!! !empty($info->permanent_district_id) ? $districtArr[$info->permanent_district_id] : ' '
                            !!}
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
                            {!! !empty($info->present_country_id) ? $countryArr[$info->present_country_id] : ' ' !!}
                            <br /> --}}
                            <b>@lang('label.DIVISION'):</b>
                            {!! !empty($info->present_division_id) ? $countryWiseDivisionArr[$info->present_division_id]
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
                        <td class="vcenter">{!! !empty($professionArr[$info->profession_id]) ?
                            $professionArr[$info->profession_id] : '' !!} </td>
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn btn-primary btn-xs relative-info tooltips" data-toggle="modal"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-recruit-id="{{ !empty($info->recruit_id) ? $info->recruit_id : '' }}"
                                    href="#relativeInfoModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-relative-info tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Family Information (Close Relative Info) -->

<!-- Start:: Family Information (Overseas Relative Info)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.OVERSEAS_RELATIVES_INFORMATION'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>

            <div class="actions">
                <a href="#overseasRelModal" role="button"
                    class="btn border border-default btn-sm tooltips overseas-relative"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_OVERSEAS_RELATIVES_INFORMATION')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>
            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter"> @lang('label.RELATION') </th>
                            <th class="vcenter"> @lang('label.NAME') </th>
                            <th class="vcenter">@lang('label.AGE') </th>
                            <th class="vcenter">@lang('label.PROFESSION') </th>
                            <th class="vcenter">@lang('label.ADDRESS_OF_RESIDENCE') </th>
                            <th class="vcenter">@lang('label.REMARKS') </th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$overseasRelativeInfo->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($overseasRelativeInfo as $info)
                    <tr>
                        <td class="fit"> {!! $serial++ !!}</td>
                        <td>{!! $info->relation !!}</td>
                        <td>{!! $info->name !!}</td>
                        <td>{!! $info->age !!}</td>
                        <td>{!! !empty($professionArr[$info->profession_id]) ? $professionArr[$info->profession_id] : ''
                            !!}</td>
                        <td>{!! $info->residence_address !!}</td>
                        <td>{!! $info->remarks !!}</td>
                        <td>
                            <div class='text-center'>
                                <a class="btn btn-primary btn-xs overseas-relative tooltips" data-toggle="modal"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-recruit-id="{{ !empty($info->recruit_id) ? $info->recruit_id : '' }}"
                                    href="#overseasRelModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-overseas-info tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Family Information (Overseas Relative Info) -->

<!-- Start:: Family Information (Serving Relative Info)  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i
                    class="fa fa-info-circle green-color-style-color"></i>@lang('label.FAMILY_INFORMATION')&nbsp;(@lang('label.ARMED_FORCES_LAW_ENFORCING_ORG'))
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            <div class="actions">
                <a href="#servingRelModal" role="button"
                    class="btn border border-default btn-sm tooltips serving-relative"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_SERVING_RELATIVES_INFORMATION')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

            </div>
        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter">@lang('label.DESIGNATION') &AMP; @lang('label.NAME')</th>
                            <th class="vcenter"> @lang('label.RELATION') </th>
                            <th class="vcenter">@lang('label.APPOINTMENT') </th>
                            <th class="vcenter">@lang('label.ORGANIZATION') </th>
                            <th class="vcenter">@lang('label.ADDRESS') </th>
                            <th class="vcenter">@lang('label.REMARKS') </th>
                            <th class="text-center vcenter"> @lang('label.ACTION')</th>
                        </tr>
                    </thead>
                    @if (!$servingRelativeInfo->isEmpty())
                    <?php $serial = 1; ?>
                    @foreach ($servingRelativeInfo as $info)
                    <tr>
                        <td class="vcenter fit"> {!! $serial++ !!}</td>
                        <td class="vcenter">{!! $info->designation . '' . $info->name !!}</td>
                        <td class="vcenter">{!! $info->relation !!}</td>
                        <td class="vcenter">{!! $info->appointment !!}</td>
                        <td class="vcenter">{!! $info->organization !!}</td>
                        <td class="vcenter">
                            {{-- <b>@lang('label.COUNTRY'):</b>
                            {!! !empty($info->country_id) ? $countryArr[$info->country_id] : ' ' !!}
                            <br /> --}}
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
                        <td class="vcenter">
                            <div class='text-center'>
                                <a class="btn btn-primary btn-xs serving-relative tooltips" data-toggle="modal"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-recruit-id="{{ !empty($info->recruit_id) ? $info->recruit_id : '' }}"
                                    href="#servingRelModal" title="@lang('label.EDIT')">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-xs delete-serving-info tooltips vcenter"
                                    title="@lang('label.DELETE')"
                                    data-relative-id="{{ !empty($info->id) ? $info->id : '' }}"
                                    data-token="{{ csrf_token() }}" type="button" data-placement="top"
                                    data-rel="tooltip" data-original-title="@lang('label.DELETE')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End:: Family Information (Serving Relative Info) -->

<!-- Start:: Verification Information  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i class="fa fa-check green-color-style-color"></i>@lang('label.VERIFICATION_INFORMATION')
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            @if (count($verificationInfo) <= 0) <div class="actions">
                <a href="#verificationInfoModal" role="button"
                    class="btn border border-default btn-sm tooltips verification-info"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_VERIFICATION_INFORMATION')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

        </div>
        @endif
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="vcenter"> @lang('label.SERIAL') </th>
                        <th class="vcenter">@lang('label.SENDING_DATE')</th>
                        <th class="vcenter"> @lang('label.RECEIVED_DATE') </th>
                        <th class="vcenter">@lang('label.STATUS') </th>
                        <th class="vcenter">@lang('label.REMARKS') </th>
                        <th class="text-center vcenter"> @lang('label.ACTION')</th>
                    </tr>
                </thead>
                @if (!$verificationInfo->isEmpty())
                <?php $serial = 1; ?>
                @foreach ($verificationInfo as $info)
                <tr>
                    <td class="vcenter fit"> {!! $serial++ !!}</td>
                    <td class="vcenter">{!! $info->sending_date !!}</td>
                    <td class="vcenter">{!! $info->received_date !!}</td>
                    <td class="vcenter">{!! !empty($info->status) ? ($info->status == '1' ? __('label.YES') :
                        __('label.NO')) : '' !!}</td>
                    <td class="vcenter">{!! $info->status == '2' ? $info->remarks : '' !!}</td>
                    <td class="vcenter">
                        <div class='text-center'>
                            <a class="btn btn-primary btn-xs verification-info tooltips" data-toggle="modal"
                                data-info-id="{{ !empty($info->id) ? $info->id : '' }}"
                                data-recruit-id="{{ !empty($info->recruit_id) ? $info->recruit_id : '' }}"
                                href="#verificationInfoModal" title="@lang('label.EDIT')">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-xs delete-verification-info tooltips vcenter"
                                title="@lang('label.DELETE')" data-info-id="{{ !empty($info->id) ? $info->id : '' }}"
                                data-token="{{ csrf_token() }}" type="button" data-placement="top" data-rel="tooltip"
                                data-original-title="@lang('label.DELETE')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
</div>
</div>
<!-- End:: Verification Information -->

<!-- Start:: Personal Remarks  -->
<div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i class="fa fa-info-circle green-color-style-color"></i>@lang('label.PERSONAL_REMARKS')
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>
            @if (count($rectPersonalRemark) <= 0) <div class="actions">
                <a href="#personalRemarkModal" role="button"
                    class="btn border border-default btn-sm tooltips personal-remark"
                    data-recruit-id="{{ !empty($recruitProfile->id) ? $recruitProfile->id : '' }}" data-toggle="modal"
                    title="@lang('label.CREATE_PERSONAL_REMARKS')">
                    <i class="fa fa-plus"></i>&nbsp;{{ __('label.ADD') }}
                </a>

        </div>
        @endif
    </div>
    <div class="portlet-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="vcenter"> @lang('label.SERIAL') </th>
                        <th class="vcenter">@lang('label.PERSONAL_ACHIEVEMENT')</th>
                        <th class="vcenter"> @lang('label.GOOD_SIDE') </th>
                        <th class="vcenter">@lang('label.BAD_SIDE') </th>
                        {{-- <th class="vcenter">@lang('label.OTHERS') </th> --}}
                        <th class="text-center vcenter"> @lang('label.ACTION')</th>
                    </tr>
                </thead>
                @if (!$rectPersonalRemark->isEmpty())
                <?php $serial = 1; ?>
                @foreach ($rectPersonalRemark as $info)
                <tr>
                    <td class="vcenter fit"> {!! $serial++ !!}</td>
                    <td class="vcenter">{!! $info->personal_achievement !!}</td>
                    <td class="vcenter">{!! $info->good_side !!}</td>
                    <td class="vcenter">{!! $info->bad_side !!}</td>
                    {{-- <td class="vcenter">{!! $info->others !!}</td> --}}
                    <td class="vcenter">
                        <div class='text-center'>
                            <a class="btn btn-primary btn-xs personal-remark tooltips" data-toggle="modal"
                                data-per-rem-id="{{ !empty($info->id) ? $info->id : '' }}"
                                data-recruit-id="{{ !empty($info->recruit_id) ? $info->recruit_id : '' }}"
                                href="#personalRemarkModal" title="@lang('label.EDIT')">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-xs delete-personal-remark tooltips vcenter"
                                title="@lang('label.DELETE')" data-per-rem-id="{{ !empty($info->id) ? $info->id : '' }}"
                                data-token="{{ csrf_token() }}" type="button" data-placement="top" data-rel="tooltip"
                                data-original-title="@lang('label.DELETE')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
</div>
</div>
<!-- End:: Personal Remarks -->

<!-- Start:: Parade State Information  -->
{{-- <div class="col-md-12 column sortable">
    <div class="portlet portlet-sortable box green-color-style">
        <div class="portlet-title ui-sortable-handle">
            <div class="caption">
                <i class="fa fa-check green-color-style-color"></i>@lang('label.PARADE_STATE_INFORMATION')
            </div>
            <div class="tools">
                <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
            </div>

        </div>
        <div class="portlet-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th class="vcenter"> @lang('label.SERIAL') </th>
                            <th class="vcenter">@lang('label.DATE')</th>
                            <th class="vcenter"> @lang('label.CAUSE_OF_ABSENCE') </th>
                            <th class="vcenter">@lang('label.REMARKS') </th>
                        </tr>
                    </thead>
                    @if (!empty($paradeStateInfoArr))
                    <?php $serial = 1; ?>
                    @foreach ($paradeStateInfoArr as $date => $info)
                    <tr>
                        <td class="vcenter fit"> {!! $serial++ !!}</td>
                        <td class="vcenter">{{ !empty($date) ? Helper::printDateOnly($date) : '' }}</td>
                        <td class="vcenter">

                            {{ !empty($info['absent_id']) && !empty($rctStateArr) ? $rctStateArr[$info['absent_id']] :
                            '' }}
                        </td>
                        <td class="vcenter">{{ $info['absent_remarks'] ?? '' }}</td>

                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div> --}}
<!-- End:: Verification Information -->


<!-- START:: Modal Block -->
<div id="recruitHealthHistoryModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewHealthHistory">
            </div>
        </div>
    </div>
</div>
<div id="recruitAddressModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true" style="overflow:hidden;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewAddress">


            </div>
        </div>
    </div>
</div>
<div id="recruitSkillModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewSkill">

            </div>
        </div>
    </div>
</div>
<div id="recruitJobExperienceModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewJobExperience">

            </div>
        </div>
    </div>
</div>
<div id="eduLevelModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewEduLevel">

            </div>
        </div>
    </div>
</div>

<!-- START:: Student Life Academic Activities -->
<div id="academicModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewAcademicActivities">
            </div>
        </div>
    </div>
</div>
<!-- END:: Student Life Academic Activities -->

<!-- START:: Student Life Political Activities -->
<div id="politicalModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewPoliticalActivities">
            </div>
        </div>
    </div>
</div>
<!-- END:: Student Life Political Activities -->

<!-- START:: Family Information(General Info) -->
<div id="generalInfoModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div id="viewGeneralInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(General Info) -->

<!-- START:: Family Information(Main Earning Member) -->
<div id="earningInfoModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewEarningInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(Main Earning Member) -->

<!-- START:: Family Information(Member) -->
<div id="memberModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewMemberInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(Member) -->

<!-- START:: Family Information(Close Relatives) -->
<div id="relativeInfoModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewRelativeInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(Close Relatives) -->

<!-- START:: Family Information(Overseas Relatives) -->
<div id="overseasRelModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewOverseasInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(Overseas Relatives) -->

<!-- START:: Family Information(Serving Relatives) -->
<div id="servingRelModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="viewServingInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Family Information(Serving Relatives) -->

<!-- START:: Verification Information -->
<div id="verificationInfoModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewVerificationInfo">
            </div>
        </div>
    </div>
</div>
<!-- END:: Verification Information -->

<!-- START:: Personal Remark -->
<div id="personalRemarkModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="viewPersonalRemark">
            </div>
        </div>
    </div>
</div>
<!-- END:: Personal Remark -->


<!-- END:: Modal Block -->
<link rel="stylesheet" href="{{ asset('public/assets/pages/css/profile.min.css') }}">
<link rel="stylesheet" href="{{ asset('public/assets/global/plugins/typeahead/typeahead.css') }}">
<script src="{{ asset('public/assets/global/plugins/jquery-repeater/jquery.repeater.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/assets/pages/scripts/form-repeater.js') }}" type="text/javascript"></script>

<!-- END PAGE LEVEL SCRIPTS -->
<script type="text/javascript">
    $(document).ready(function() {



            $('.datetimepicker').datepicker({
                    format: 'yyyy-mm-dd',
            });

            $(document).on('click',"#reapterCreateBtn",function(){
                $('.datetimepicker').datepicker({
                    format: 'yyyy-mm-dd',
                });
            });


            //recruit health history's form open
            $(document).on("click", "#recruitHealthHistoryId", function() {
                // console.log('recruitHealthHistory')
                var recruitId = $(this).attr("data-recruit-id");
                $.ajax({
                    url: `{{ URL::to('recruitDetails/${recruitId}/healthHistory') }}`,
                    type: "GET",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewHealthHistory').html(res.html);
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

                    }
                });
            });

            //recruit health history's form save
            $(document).on("click", "#saveHealthHistory", function(e) {
                e.preventDefault()
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                formData = new FormData($('#healthHistory')[0]).entries()
                objectFormData = {};





                $('input[type="radio"]:not(:checked), input[type="checkbox"]:not(:checked)').each(function(index, value){
                    objectFormData[value.name] = null
                })

                formData.forEach(element => {
                    if(element[1] == 'true'){
                        objectFormData[element[0]] = true
                    }
                    else if(element[1] == 'false'){
                        objectFormData[element[0]] = false
                    }else{
                        objectFormData[element[0]] = element[1]
                    }
                });

                // console.log(objectFormData);
                // return



                var recruitId = $(this).attr("data-recruit-id");
                $.ajax({
                    url: `{{ URL::to('recruitDetails/${recruitId}/healthHistory/save') }}`,
                    type: "POST",
                    dataType: "json",
                    // processData: false,
                    // contentType: false,
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: JSON.stringify(objectFormData),
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        App.unblockUI();
                        toastr.success(res.heading, res.message, options);
                        setTimeout(() => location.reload(), 500)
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
                        } else if(jqXhr.status == 422){
                            // console.log(jqXhr.responseJSON)
                            $.each(jqXhr.responseJSON.errors, function (indexInArray, valueOfElement) {
                                toastr.error(valueOfElement, jqXhr.responseJSON
                                .heading, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                            });
                        }
                        App.unblockUI();
                    }
                });
            });


            //"training time recruit's health issue" form save
            $(document).on("click", "#trainingTimeHealthIssueSubmit", function(e) {
                e.preventDefault()
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                var recruitId = $(this).attr("data-recruit-id")
                formData = new FormData($('#trainingTimeHealthIssue')[0])





                // $('input[type="radio"]:not(:checked), input[type="checkbox"]:not(:checked)').each(function(index, value){
                //     objectFormData[value.name] = null
                // })

                // formData.forEach(element => {
                //     if(element[1] == 'true'){
                //         objectFormData[element[0]] = true
                //     }
                //     else if(element[1] == 'false'){
                //         objectFormData[element[0]] = false
                //     }else{
                //         objectFormData[element[0]] = element[1]
                //     }
                // });

                // console.log(objectFormData);
                // return



                $.ajax({
                    url: `{{ URL::to('recruitDetails/${recruitId}/trainingTimeHealthIssue/save') }}`,
                    type: "POST",
                    dataType: "json",
                    processData: false,
                    contentType: false,
                    // contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        App.unblockUI();
                        toastr.success(res.heading, res.message, options);
                        setTimeout(() => location.reload(), 500)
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
                        } else if(jqXhr.status == 422){
                            // console.log(jqXhr.responseJSON)
                            $.each(jqXhr.responseJSON.errors, function (indexInArray, valueOfElement) {
                                toastr.error(valueOfElement, jqXhr.responseJSON
                                .heading, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                            });
                        }
                        App.unblockUI();
                    }
                });
            });


















            $(document).on("click", "#recruitAddressId", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var addressId = $(this).attr("data-address-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getAddress') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        address_id: addressId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewAddress').html(res.html);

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

                    }
                });
            });
            //save and update recruit address  .......................
            $(document).on("click", ".getrecruitAddress", function() {
                var formData = new FormData($('#recruitInformation')[0]);
                //   alert(formData);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveAddress') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewAddAddress').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000)
                        toastr.success(res.heading, res.message, options);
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
                                "positionClass": "toast-bottom-right"
                            });
                        } else if (jqXhr.status == 500) {
                            toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {
                                "closeButton": true,
                                "positionClass": "toast-bottom-right"
                            });
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON
                            .heading, {
                                "closeButton": true,
                                "positionClass": "toast-bottom-right"
                            });
                        }
                        App.unblockUI();
                    }
                });
            });
            //Delete Recruit Address.................................
            $(document).on('click', '.delete_address', function(e) {
                e.preventDefault();
                var addressId = $(this).attr("data-address-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteAddress') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                address_id: addressId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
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
                                    toastr.error(jqXhr.responseJSON.error.message, jqXhr
                                        .statusText, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                }

                            }
                        });
                    });
            });
            //AddSkill/Edit skill Form open

            $(document).on("click", "#recruitSkillId", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var skillId = $(this).attr("data-skill-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/gettSkill') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        skill_id: skillId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewSkill').html(res.html);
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

                    }
                });
            });
            //save and update recruit skill  .......................
            $(document).on("click", ".getrecruitSkill", function() {
                var formData = new FormData($('#recruitSkillInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveSkill') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewSkill').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                "positionClass": "toast-bottom-right"
                            });
                        } else if (jqXhr.status == 500) {
                            toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {
                                "closeButton": true,
                                "positionClass": "toast-bottom-right"
                            });
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON
                            .heading, {
                                "closeButton": true,
                                "positionClass": "toast-bottom-right"
                            });
                        }
                        App.unblockUI();
                    }

                });
            });
            //Delete Recruit Skill.................................
            $(document).on('click', '.delete_skill', function(e) {
                e.preventDefault();
                var skillId = $(this).attr("data-skill-id");
                var token = $(this).data("token");
                //alert(skillId);return false;
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteSkill') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                skill_id: skillId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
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
                                    toastr.error(jqXhr.responseJSON.error.message, jqXhr
                                        .statusText, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                }

                            }
                        });
                    });
            });
            //recruit job experience Add/edit form open
            $(document).on("click", "#recruitJobExperienceId", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var govJobExId = $(this).attr("data-gov-job-ex-id");
                //alert(govJobExId);return false;
                var savetype = $(this).attr("data-type");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getJobExperience') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        gov_job_ex_id: govJobExId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewJobExperience').html(res.html);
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

                    }
                });
            });
            //save and update recruit job experience  .......................
            $(document).on("click", ".getrecruitExperience", function() {
                var formData = new FormData($('#recruitJobExperience')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveJobExperience') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#recruitJobExperienceModal').modal('hide');
                        $('#viewJobExperience').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000)
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $('#recruitJobExperienceModal').modal('show');
                        var errorsHtml = '';
                        if (jqXhr.status == 400) {
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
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
                        App.unblockUI();
                    }
                });
            });
            //Delete Recruit Govt Job Experience.................................
            $(document).on('click', '.delete_gov_job_ex', function(e) {
                e.preventDefault();
                var govJobExId = $(this).attr("data-gov-job-ex-id");
                var token = $(this).data("token");
                // alert(govJobExId);return false;
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteGovJobEx') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                gov_job_ex_id: govJobExId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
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
                                    toastr.error(jqXhr.responseJSON.error.message, jqXhr
                                        .statusText, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                }

                            }
                        });
                    });
            });
            //Educational Level form
            $(document).on("click", "#eduLevelId", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var eduLevelId = $(this).attr("data-edu-level-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getEduLevel') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        edu_level_id: eduLevelId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewEduLevel').html(res.html);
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

                    }
                });
            });

            /* START:: Save and Update Educational Level  */
            $(document).on("click", "#eduButtonSubmit", function() {
                var formData = new FormData($('#educationalLevel')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveEduLevel') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewEduLevel').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Educational Level  */

            /* START: Delete Educational Level */
            $(document).on('click', '.delete-edu-level', function(e) {
                e.preventDefault();
                var eduLevelId = $(this).attr("data-edu-level-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteEduLevel') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                edu_level_id: eduLevelId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Educational Level */


            /* START:: To Get Student Academic Activities Modal */
            $(document).on("click", ".academic-activities", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var activityId = $(this).attr("data-activities-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getAcademicStudent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        academic_activity_id: activityId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewAcademicActivities').html(res.html);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();

                    }
                });
            });
            /* END:: To Get Student Academic Activities Modal*/

            /* START:: Save and Update recruit Student Life Academic Activities  */
            $(document).on("click", "#academicButtonSubmit", function() {
                var formData = new FormData($('#academicInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveAcademicInformation') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewAcademicActivities').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update recruit Student Life Academic Activities  */


            /* START: Delete Academic Activities */
            $(document).on('click', '.delete-academic-activity', function(e) {
                e.preventDefault();
                var activityId = $(this).attr("data-activities-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteAcademicActivity') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                academic_activity_id: activityId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Academic Activities */

            /* START:: To Get Student Political Activities Modal */
            $(document).on("click", ".political-activities", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var activityId = $(this).attr("data-activities-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getPoliticalActivity') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        political_activity_id: activityId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewPoliticalActivities').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Student Political Activities Modal*/


            /* START:: Save and Update recruit Student Life Political Activities  */
            $(document).on("click", "#politicalButtonSubmit", function() {
                var formData = new FormData($('#politicalInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/savePoliticalInformation') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewPoliticalActivities').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update recruit Student Life Political Activities  */

            /* START: Delete Political Activities */
            $(document).on('click', '.delete-political-activity', function(e) {
                e.preventDefault();
                var activityId = $(this).attr("data-activities-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deletePoliticalActivity') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                political_activity_id: activityId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Political Activities */


            /* START:: To Get Family Info(General Inofrmation) Modal */
            $(document).on("click", ".general-info", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getGenralInfo') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        info_id: infoId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewGeneralInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(General Inofrmation) Modal */


            /* START:: Save and Update Family Info(General Inofrmation)  */
            $(document).on("click", "#generalButtonSubmit", function() {
                var formData = new FormData($('#generalInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveGeneralInfo') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewGeneralInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(General Inofrmation)  */

            /* START: Delete Family Info(General Inofrmation) */
            $(document).on('click', '.delete-general-info', function(e) {
                e.preventDefault();
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteGeneralInfo') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                info_id: infoId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(General Inofrmation) */


            /* START:: To Get Family Info(Earning Member Model) Modal */
            $(document).on("click", ".earning-info", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getEarningInfo') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        info_id: infoId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewEarningInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(Earning Inofrmation) Modal */


            /* START:: Save and Update Family Info(Earning Member Inofrmation)  */
            $(document).on("click", "#earningButtonSubmit", function() {
                var formData = new FormData($('#earningInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveMainInfo') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewEarningInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(Earning Member Inofrmation)  */

            /* START: Delete Family Info(Earning Member Inofrmation) */
            $(document).on('click', '.delete-earning-info', function(e) {
                e.preventDefault();
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteEarningInfo') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                info_id: infoId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Main Earning Member Inofrmation) */

            /* START:: To Get Family Info(Member Model) Modal */
            $(document).on("click", ".member-info", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var infoId = $(this).attr("data-member-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getMember') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        member_id: infoId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewMemberInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(Member) Modal */


            /* START:: Save and Update Family Info(Member)  */
            $(document).on("click", "#memberButtonSubmit", function() {
                var formData = new FormData($('#memberInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveMember') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewMemberInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(Member Inofrmation)  */

            /* START: Delete Family Info(Member Inofrmation) */
            $(document).on('click', '.delete-member-info', function(e) {
                e.preventDefault();
                var memberId = $(this).attr("data-member-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteMember') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                member_id: memberId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Member Inofrmation) */


            /* START:: To Get Family Info(Close Relative) Modal */
            $(document).on("click", ".relative-info", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var relatveId = $(this).attr("data-relative-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getRelative') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        relative_id: relatveId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewRelativeInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(Close Relative) Modal */


            /* START:: Save and Update Family Info(Close Relative)  */
            $(document).on("click", "#relativeButtonSubmit", function() {
                var formData = new FormData($('#relativeInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveRelative') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewRelativeInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(Close Relative)  */

            /* START: Delete Family Info(Close Relative) */
            $(document).on('click', '.delete-relative-info', function(e) {
                e.preventDefault();
                var relativeId = $(this).attr("data-relative-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteRelative') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                relative_id: relativeId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Close Relative) */

            /* START:: To Get Family Info(Overseas Relative) Modal */
            $(document).on("click", ".overseas-relative", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var relatveId = $(this).attr("data-relative-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getOverseasRelative') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        overseas_relative_id: relatveId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewOverseasInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(Overseas Relative) Modal */


            /* START:: Save and Update Family Info(Overseas Relative)  */
            $(document).on("click", "#overseasButtonSubmit", function() {
                var formData = new FormData($('#overseasInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveOverseasRelative') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewOverseasInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(Overseas Relative)  */

            /* START: Delete Family Info(Overseas Relative) */
            $(document).on('click', '.delete-overseas-info', function(e) {
                e.preventDefault();
                var relativeId = $(this).attr("data-relative-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteOverseasRelative') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                relative_id: relativeId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Overseas Relative) */


            /* START:: To Get Family Info(Serving Relative) Modal */
            $(document).on("click", ".serving-relative", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var relatveId = $(this).attr("data-relative-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getServingRelative') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        serving_relative_id: relatveId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewServingInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Family Info(Serving Relative) Modal */


            /* START:: Save and Update Family Info(Serving Relative)  */
            $(document).on("click", "#servingButtonSubmit", function() {
                var formData = new FormData($('#servingInformation')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveServingRelative') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewServingInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Family Info(Serving Relative)  */

            /* START: Delete Family Info(Serving Relative) */
            $(document).on('click', '.delete-serving-info', function(e) {
                e.preventDefault();
                var relativeId = $(this).attr("data-relative-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteServingRelative') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                serving_relative_id: relativeId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Serving Relative) */
            /*************************************** Verfication Information ********************/
            /* START:: To Get Verfication Information Modal */
            $(document).on("click", ".verification-info", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getVerificationInfo') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        verification_info_id: infoId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewVerificationInfo').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Verfication Information Modal */


            /* START:: Save and Update Verfication Information  */
            $(document).on("click", "#infoButtonSubmit", function() {
                var formData = new FormData($('#verifactionInfo')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/saveVerificationInfo') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewVerificationInfo').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Verfication Information  */

            /* START: Delete Verfication Information */
            $(document).on('click', '.delete-verification-info', function(e) {
                e.preventDefault();
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deleteVerificationInfo') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                verification_info_id: infoId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Verfication Information */


             /*************************************** Personal Remarks ********************/
            /* START:: To Get Personal Remark Modal */
            $(document).on("click", ".personal-remark", function() {
                var recruitId = $(this).attr("data-recruit-id");
                var perRemId = $(this).attr("data-per-rem-id");
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getPersonalRemark') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        recruit_id: recruitId,
                        per_rem_id: perRemId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewPersonalRemark').html(res.html);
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

                    }
                });
            });
            /* END:: To Get Personal Remark Modal */


            /* START:: Save and Update Personal Remarks  */
            $(document).on("click", "#personalRemarkButtonSubmit", function() {
                var formData = new FormData($('#personalRemarkInfo')[0]);
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('recruitDetails/savePersonalRemark') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewPersonalRemark').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.message, options);
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            });
            /* END:: Save and Update Personal Remark  */

            /* START: Delete Personal Remarks */
            $(document).on('click', '.delete-personal-remark', function(e) {
                e.preventDefault();
                var perRemId = $(this).attr("data-per-rem-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                        title: "@lang('label.ARE_YOU_SURE')",
                        text: "@lang('label.YOU_WILL_NOT_BE_ABLE_TO_RECOVER_THIS_DATA')",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "@lang('label.YES_DELETE_IT')",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('recruitDetails/deletePersonalRemark') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                per_rem_id: perRemId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.message, options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON.heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.heading, jqXhr
                                        .responseJSON.message, options);
                                } else {
                                    toastr.error('Error', 'Something went wrong', options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Personal Remark */






























            // Permanent Country Wise Division Load
            $(document).on('change', '#permanentCountryId', function() {
                var countryId = $(this).val();
                if (countryId != '18') {
                    $('#permanentDivisionId').html('<option value="0">@lang('label.SELECT_DIVISION_OPT')</option>');
                    $('#permanentDistrictId').html('<option value="0">@lang('label.SELECT_DISTRICT_OPT')</option>');
                    $('#permanentThanaId').html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');
                    $('#permanentPostOffice').val('');
                    $('#permanentPostCode').val('');
                    $('#permanentVillReoadHouse').val('');
                    return false;
                } else {
                    $.ajax({
                        url: "{{ URL::to('recruitDetails/getCountryWiseDivision') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            country_id: countryId,
                            type: 1 // Type 1 for Permanent Address
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true,
                                zIndex: 20000,
                            });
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
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                            } else if (jqXhr.status == 500) {
                                toastr.error(jqXhr.responseJSON.error.message, jqXhr
                                .statusText, {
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
                            $('#showDivisionPermanent').html('0');
                        }
                    });
                }
            });
            // EOF --Permanent Country Wise Division Load

            // Permanent Division Wise District Load



            $(document).on('change', '#permanentDivisionId', function() {
                $('#permanentThanaId').html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');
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
                        type: 1 // Type 1 for Permanent Address
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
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
                        $('#showDistrictPermanent').html('0');

                    }
                });
            });
            // EOF --Permanent Division Wise District Load

            // Permanent District Wise Thana
            $(document).on('change', '#permanentDistrictId', function() {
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
                        type: 1 // Type 1 for Permanent Address
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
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
                        $('#showThanaPermanent').html('0');
                    }
                });
            });
            // EOF --Permanent District Wise Thana

            // if present address is checked as permanent address
            $(document).on('change', '#sameAsPermanent', function(e) {
                if ($('#sameAsPermanent').is(":checked")) {
                    $('#presentAddressInfo').hide();
                    return false;
                } else {
                    $('#presentAddressInfo').show();
                    return false;
                }
            });
            // EOF --if present address is checked as permanent address

            // if present address is checked as permanent address
            $(document).on('change', '#copyFrom', function(e) {
                if ($('#copyFrom').is(":checked")) {
                    $('#permanentAddressInfo').hide();
                    return false;
                } else {
                    $('#permanentAddressInfo').show();
                    return false;
                }
            });

            $(document).on('change', '#detailCopyFrom', function(e) {
                if ($('#detailCopyFrom').is(":checked")) {
                    $('#detailAddress').hide();
                    return false;
                } else {
                    $('#detailAddress').show();
                    return false;
                }
            });

            // START:: PRESENT_ADDRESS Info Related JQUERY
            // Present Country Wise Division Load

            $(document).on('change', '#presentCountryId', function(e) {
                var countryId = $(this).val();
                if (countryId != '18') {
                    $('#presentDivisionId').html('<option value="0">@lang('label.SELECT_DIVISION_OPT')</option>');
                    $('#presentDistrictId').html('<option value="0">@lang('label.SELECT_DISTRICT_OPT')</option>');
                    $('#presentThanaId').html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');
                    $('#presentPostOffice').val('');
                    $('#presentPostCode').val('');
                    $('#presentVilReoadHouse').val('');
                } else {
                    $.ajax({
                        url: "{{ URL::to('recruitDetails/getCountryWiseDivision') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            country_id: countryId,
                            type: 2 // type 2 for present address
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            $('#showDivisionPresent').html(res.html);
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
                                toastr.error(jqXhr.responseJSON.error.message, jqXhr
                                .statusText, {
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
                            $('#showDivisionPresent').html('0');
                        }
                    });
                }
            });
            // EOF --Present Country Wise Division Load


            // Present Division Wise District Load
            $(document).on('change', '#presentDivisionId', function() {
                $('#presentThanaId').html('<option value="0">@lang('label.SELECT_THANA_OPT')</option>');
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
                        type: 2 // type 2 for present address
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
                    },
                    success: function(res) {
                        $('#showDistrictPresent').html(res.html);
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
                        $('#showDistrictPresent').html('0');
                    }
                });
            });


            // EOF --Present Division Wise District Load


            // Present District Wise Thana
            $(document).on('change', '#presentDistrictId', function(e) {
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
                        type: 2 // type 2 for present address
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
                    },
                    success: function(res) {
                        $('#showThanaPresent').html(res.html);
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
                        $('#showThanaPresent').html('0');
                    }
                });
            });
            // EOF --Present District Wise Thana


            //END:: PRESENT_ADDRESS Info Related JQUERY

            // Load Member Name by relationId
            $(document).on('change', '#familyRelId', function() {
                var relFamilyId = $(this).val();
                var recruitId = $('#recruitId').val();
                $.ajax({
                    url: "{{ URL::to('recruitDetails/getMemberName') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        rel_family_id: relFamilyId,
                        recruit_id: recruitId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.member_name != '') {
                            $('#name').val(res.member_name).attr('readonly', true);
                        } else {
                            $('#name').val('').attr('readonly', false);;
                        }
                        App.unblockUI();
                    },
                });
            });

            // EOF --Present Division Wise District Load









        });
</script>
@stop
