<html>
    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if(Request::get('view') == 'print')
        <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
        <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/printBioData.css')}}" rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
        <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/printBioData.css'}}" rel="stylesheet" type="text/css"
              />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css'}}" rel="stylesheet" type="text/css"
              />
        @endif

    </head>
    <body>
        <div class="row">
            <div class="col-md-12">
                <h4 class="text-center uppercase-r">@lang('label.CONFIDENTIAL')</h4>
            </div>
        </div>
        <div class="header">
            @if(Request::get('view') == 'pdf')
            <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" /> @else
            <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" /> @endif
            <p>@lang('label.RECRUIT_BIO_DATA')</p>
        </div>
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-body">
                    @if($request->generate == 'true')
                    <div id="reportBody">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center bold border-style-r3">@lang('label.DETAILS_INFORMATION_RECRUIT')</div>
                            </div>
                        </div>
                        @if(!empty($recruitPersoanlInfo))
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
                                                            <td class="bold">1. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.RECRUIT_NO')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->recruit_no}}</td>
                                                            <td class="text-left" rowspan="10">
                                                                @if (!empty($recruitPersoanlInfo->photo))

                                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                    <div class="fileinput-new thumbnail" style="width: 140px; height: 150px;">
                                                                        @if(Request::get('view') == 'pdf')
                                                                        <img src="{!! base_path() !!}/public/uploads/recruit/{{$recruitPersoanlInfo->photo}}" alt="{{$recruitPersoanlInfo->full_name}}" />
                                                                        @else
                                                                        <img src="{{URL::to('/')}}/public/uploads/recruit/{{$recruitPersoanlInfo->photo}}" alt="{{$recruitPersoanlInfo->full_name}}" />
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                @else

                                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                                    <div class="fileinput-new thumbnail" style="width: 140px; height: 150px;">
                                                                        @if(Request::get('view') == 'pdf')
                                                                        <img src="{!! base_path() !!}/public/img/unknown.png" alt="" />
                                                                        @else
                                                                        <img src="{{URL::to('/')}}/public/img/unknown.png" alt="" />
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">2. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.NAME')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->full_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">3. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.NICK_NAME')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->nick_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">4. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.IDENTIFICATION_MARK')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->indentification_mark}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">5. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.ARMS_SERVICES')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->arms_service_code}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">6. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.TRAINING_COURSE_OR_BATCH_NO')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->batch_name}}</td>

                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">7. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.RELIGION')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$religionList[$recruitPersoanlInfo->religion_id]}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">8. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.CAST')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->cast}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" bold">9. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@lang('label.NID')</td>
                                                            <td class="text-left">-</td>
                                                            <td class="text-left">{{$recruitPersoanlInfo->nid_no}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">10. &nbsp;&nbsp;&nbsp;@lang('label.BIRTH_CERTIFICATE_NO')</td>
                                                            <td class="text-left">-</td>
                                                            <td>{{$recruitPersoanlInfo->birth_certificate_no}}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">11. &nbsp;&nbsp;&nbsp;@lang('label.MOBILE_NO_GUARDIAN')</td>
                                                            <td class="text-left">-</td>
                                                            <td>{{$recruitPersoanlInfo->mobile_no}}</td>
                                                        </tr>
                                                        <tr>
                                                            <!--DIV PROBLEM SOLVE NEXT DAY-->
                                                            <td class="bold">12. &nbsp;&nbsp;&nbsp;@lang('label.ADDRESS_BIRTH_CER_NID_ACCORDING')<br/>
                                                                <div class="margin-left-r font-normal-r">
                                                                    (a).  &nbsp;&nbsp;&nbsp;@lang('label.PERMANENT') : {{$recruitPersoanlInfo->permanent_address}}<br/>
                                                                    (b).  &nbsp;&nbsp;&nbsp;@lang('label.PRESENT') : {{$recruitPersoanlInfo->present_address}}<br/>
                                                                    (c).  &nbsp;&nbsp;&nbsp;@lang('label.INSERT_BORDER_FROM_PERMANENT_ADDRESS') : {{$recruitPersoanlInfo->border_from_permanent_address}}<br/>
                                                                    (d).  &nbsp;&nbsp;&nbsp;@lang('label.INSERT_BORDER_FROM_PRESENT_ADDRESS') : {{$recruitPersoanlInfo->border_from_present_address}}
                                                                </div>
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bold">13. &nbsp;&nbsp;&nbsp;@lang('label.SPECIAL_SKILL') : <span class="font-normal-r">{{$recruitPersoanlInfo->skill}}</span></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END:: User Basic Info -->
                                </div>
                            </div>
                        </div>
                        @endif  <!-- endif personal info -->
                        <!--Start gob job info-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">14. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.PREVIOUS_GOVT_JOB_EXPERIENCE').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.INSTITUTE_NAME') </th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.APPOINTMENT')</th>
                                                    <th class="vcenter text-center" colspan="2"> @lang('label.DURATION_TIME')</th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.REMARKS')<br/>
                                                        @lang('label.REASON_LEAVING_JOB')
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th class="vcenter text-center">@lang('label.FROM_DATE') </th>
                                                    <th class="vcenter text-center"> @lang('label.TO_DATE') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$recruitJobExperienceArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($recruitJobExperienceArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->institute_name}}</td>
                                                    <td class="text-center">{{$target->appointment}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->from_date)}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->to_date)}}</td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                                </div>
                            </div>
                        </div>
                        <!--end gob job info-->
                        <!--start education lavel-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">15. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.EDUCATIONAL_BACKGROUND').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.ACADEMIC_LEVEL') </th>
                                                    <th class="vcenter text-center"> @lang('label.YEAR_ACHIVEMENT')</th>
                                                    <th class="vcenter text-center"> @lang('label.DIVISION')</th>
                                                    <th class="vcenter text-center"> @lang('label.REGISTRATION_NUMBER')</th>
                                                    <th class="vcenter text-center"> @lang('label.BOARD')</th>
                                                    <th class="vcenter text-center"> @lang('label.RESULT')</th>
                                                    <th class="vcenter text-center"> @lang('label.REMARKS')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$educationLevelArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($educationLevelArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->academic_level}}</td>
                                                    <td class="text-center">{{$target->year_achivement}}</td>
                                                    <td class="text-center">{{!empty($divisionArr[$target->division])?$divisionArr[$target->division]:''}}</td>
                                                    <td class="text-center">{{$target->registration_no}}</td>
                                                    <td class="text-center">{{$target->board}}</td>
                                                    <td class="text-center">{{$target->result}}</td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                        <!--end education lavel-->
                        <!--student life important activities-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">16. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.STUDENT_LIFE_IMPORTANT_ACT').</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="margin-left-r">
                                                (a). <span class="border-style-r2 bold">&nbsp;&nbsp;@lang('label.ACADEMIC_IMPORTANT_ACTIVITIES').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.INSTITUTE_NAME') </th>
                                                    <th class="vcenter text-center"> @lang('label.STUDY_DURATION')</th>
                                                    <th class="vcenter text-center"> @lang('label.CURRENT_CLASS')</th>
                                                    <th class="vcenter text-center"> @lang('label.ACTIVITIES_DESCRIPTION')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$academicActivityArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($academicActivityArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->institute_name}}</td>
                                                    <td class="text-center">{{$target->study_duration}}</td>
                                                    <td class="text-center">{{$target->current_class}}</td>
                                                    <td class="text-center">{{$target->activities_description}}</td>
                                                </tr>
                                                @endforeach
                                                @else
                                                <tr>
                                                    <td colspan="5">@lang('label.NO_DATA_FOUND')</td>
                                                </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end of academic act-->
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="margin-left-r">
                                                (b). <span class="border-style-r2 bold">&nbsp;&nbsp;@lang('label.POLITICAL_ACTIVITIES').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.YEAR') </th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.POLITICAL_PARTY_NAME')</th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.DESIGNATION')</th>
                                                    <th class="vcenter text-center" colspan="2"> @lang('label.DURATION_TIME')</th>
                                                    <th class="vcenter text-center" rowspan="2"> @lang('label.REMARKS')</th>
                                                </tr>
                                                <tr>
                                                    <th class="vcenter text-center">@lang('label.FROM_DATE') </th>
                                                    <th class="vcenter text-center"> @lang('label.TO_DATE') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$politicalActivityArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($politicalActivityArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->year}}</td>
                                                    <td class="text-center">{{$target->political_party_name}}</td>
                                                    <td class="text-center">{{$target->designation}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->from_date)}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->to_date)}}</td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                                    <!--end political act-->
                                </div>
                            </div>
                        </div>
                        <!--end student life important activities-->
                        <!--family info seneral-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION').</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">17. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.GENERAL').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover borderless">
                                            <tbody>
                                                <tr>
                                                    <td class="text-left">
                                                        <div>(a). &nbsp;&nbsp;&nbsp;<span>@lang('label.RESIDENCE') :@if(!empty($familyGenInfo)) {{!empty($residenceArr[$familyGenInfo->residence])?$residenceArr[$familyGenInfo->residence]:''}}@endif</span></div>
                                                        <div>(b). &nbsp;&nbsp;&nbsp;<span>@lang('label.PARTICIPATION') :@if(!empty($familyGenInfo)) {{!empty($participationArr[$familyGenInfo->participation])? $participationArr[$familyGenInfo->participation]:''}} @endif</span></div>
                                                        <div>(c). &nbsp;&nbsp;&nbsp;<span>@lang('label.OTHER') :@if(!empty($familyGenInfo)) {{$familyGenInfo->other}}@endif </span></div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover borderless">
                                            <tbody>
                                                <tr>
                                                    <td class="bold">18. &nbsp;&nbsp;&nbsp;@lang('label.CASE_RELATED_INFO') : <span class="font-normal-r">@if(!empty($familyGenInfo)){{$familyGenInfo->case_related_info}}@endif</span></td>
                                                </tr>
                                                <tr>
                                                    <td class="bold">19. &nbsp;&nbsp;&nbsp;@lang('label.MARITAL_STATUS') : <span class="font-normal-r">@if(!empty($familyGenInfo)){{!empty($maritalStatusArr[$familyGenInfo->marital_status])?$maritalStatusArr[$familyGenInfo->marital_status]:''}}@endif</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end family info seneral-->
                        <!--Main Earning Member-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">20. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.MAIN_EARNING_MEMBER').</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.NAME') </th>
                                                    <th class="vcenter text-center"> @lang('label.RELATION')</th>
                                                    <th class="vcenter text-center"> @lang('label.DETAIL_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.MOBILE_NO')</th>
                                                    <th class="vcenter text-center"> @lang('label.PROFESSION') @lang('label.AND') @lang('label.MONTHLY_INCOME')</th>
                                                    <th class="vcenter text-center"> @lang('label.REMARKS')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$mainEarningArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($mainEarningArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->name}}</td>
                                                    <td class="text-center">{{$target->relation}}</td>
                                                    <td class="text-center">{{$target->detail_address}}</td>
                                                    <td class="text-center">{{$target->mobile}}</td>
                                                    <td class="text-center">
                                                        {{$target->profession}}{{(!empty($target->nature_of_business)?'('.$target->nature_of_business.')' :'')}} - ({{Helper::moneyFormat($target->monthly_income)}})
                                                    </td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                        <!--end Main Earning Member-->
                        <!--memeber info-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-6 margin-bottom-10">
                                            <span class="bold">21. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION')(@lang('label.MEMBER'))</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.RELATION') </th>
                                                    <th class="vcenter text-center"> @lang('label.NAME')</th>
                                                    <th class="vcenter text-center"> @lang('label.DATE_OF_BIRTH')</th>
                                                    <th class="vcenter text-center"> @lang('label.PERMANENT_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.PRESENT_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.PROFESSION')</th>
                                                    <th class="vcenter text-center"> @lang('label.MOBILE_NO')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$membergArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($membergArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->relation}}</td>
                                                    <td class="text-center">{{$target->name}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->date_of_birth)}}</td>
                                                    <td class="text-center">{{$target->permanent_address}}</td>
                                                    <td class="text-center">{{$target->present_address}}</td>
                                                    <td class="text-center">{{$target->profession}}</td>
                                                    <td class="text-center">{{$target->mobile}}</td>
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
                        <!--end memeber info-->
                        <!--close relative info-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-7 margin-bottom-10">
                                            <span class="bold">22. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION')(@lang('label.CLOSE_RELATIVES_INFORMATION'))</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.RELATION') </th>
                                                    <th class="vcenter text-center"> @lang('label.NAME')</th>
                                                    <th class="vcenter text-center"> @lang('label.DATE_OF_BIRTH')</th>
                                                    <th class="vcenter text-center"> @lang('label.PERMANENT_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.PRESENT_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.PROFESSION')</th>
                                                    <th class="vcenter text-center"> @lang('label.MOBILE_NO')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$closeRelativeArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($closeRelativeArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->relation}}</td>
                                                    <td class="text-center">{{$target->name}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->date_of_birth)}}</td>
                                                    <td class="text-center">{{$target->permanent_address}}</td>
                                                    <td class="text-center">{{$target->present_address}}</td>
                                                    <td class="text-center">{{$target->profession}}</td>
                                                    <td class="text-center">{{$target->mobile}}</td>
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
                        <!--end close relative info-->
                        <!--Overseas Relatives info-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-7 margin-bottom-10">
                                            <span class="bold">23. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION')(@lang('label.OVERSEAS_RELATIVES_INFORMATION'))</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.RELATION') </th>
                                                    <th class="vcenter text-center"> @lang('label.NAME')</th>
                                                    <th class="vcenter text-center"> @lang('label.DATE_OF_BIRTH')</th>
                                                    <th class="vcenter text-center"> @lang('label.PROFESSION')</th>
                                                    <th class="vcenter text-center"> @lang('label.ADDRESS_OF_RESIDENCE')</th>
                                                    <th class="vcenter text-center"> @lang('label.REMARKS')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$overseasRelativeArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($overseasRelativeArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->relation}}</td>
                                                    <td class="text-center">{{$target->name}}</td>
                                                    <td class="text-center">{{Helper::printDate($target->date_of_birth)}}</td>
                                                    <td class="text-center">{{$target->profession}}</td>
                                                    <td class="text-center">{{$target->residence_address}}</td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                                        <div class="col-md-7 margin-bottom-10">
                                            <span class="bold">24. </span>&nbsp;&nbsp;&nbsp;<span class="border-style-r2 bold">@lang('label.FAMILY_INFORMATION')(@lang('label.INFORMATION_OF_SERVING_RELATIVES'))</span>
                                        </div>
                                    </div>
                                    <div class="table-responsive margin-left-r">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter text-center"> @lang('label.SERIAL') </th>
                                                    <th class="vcenter text-center"> @lang('label.DESIGNATION') @lang('label.AND') @lang('label.NAME') </th>
                                                    <th class="vcenter text-center"> @lang('label.RELATION') </th>
                                                    <th class="vcenter text-center"> @lang('label.APPOINMENT')</th>
                                                    <th class="vcenter text-center"> @lang('label.INSTITUTE')</th>
                                                    <th class="vcenter text-center"> @lang('label.CURRENT_PROFESSIONAL_ADDRESS')</th>
                                                    <th class="vcenter text-center"> @lang('label.REMARKS')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if(!$servingRelativeArr->isEmpty())
                                                <?php
                                                $sl = 0;
                                                ?>
                                                @foreach($servingRelativeArr as $target)
                                                <tr>
                                                    <td class="text-center">{{++$sl}}</td>
                                                    <td class="text-center">{{$target->designation.' '.$target->name}}</td>
                                                    <td class="text-center">{{$target->relation}}</td>
                                                    <td class="text-center">{{$target->appointment}}</td>
                                                    <td class="text-center">{{$target->institute}}</td>
                                                    <td class="text-center">{{$target->address}}</td>
                                                    <td class="text-center">{{$target->remarks}}</td>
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
                        <!--aggrement-->
                        <div class="row margin-top-20">
                            <div class="col-md-12">
                                <div class="portlet-body">
                                    <div class="row">
                                        <div class="col-md-12 margin-bottom-10">
                                            <span class="bold">25. </span>&nbsp;&nbsp;&nbsp;<span class=" bold" style="border-bottom: 1px solid #000">@lang('label.AGREEMENT')</span>
                                            &nbsp;&nbsp;<span>@lang('label.AGREEMENT_TITLE')</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end aggrement-->
                        @endif
                        <!--endif generate condition-->
                    </div>
                </div>
            </div>
            <!--endif generate condition-->
            <div class="row margin-top-30">
                <div class="col-md-12">
                    <h4 class="text-center uppercase-r">@lang('label.CONFIDENTIAL')</h4>
                </div>
            </div>
            <table class="table borderless margin-top-20">
                <tr>
                    <td class="borderless text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                    '.Auth::user()->full_name }}
                    </td>
                    <td class="borderless text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
                </tr>
            </table>
            <script type="text/javascript">
                document.addEventListener("DOMContentLoaded", function (event) {
                    window.print();
                });
            </script>
    </body>
</html>
