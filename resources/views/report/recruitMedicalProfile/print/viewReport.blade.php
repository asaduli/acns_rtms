<html>
    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if(Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
            <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/printBioData.css')}}" rel="stylesheet" type="text/css" />
            <link href="{{asset('public/assets/global/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
            <link href="{{asset('public/assets/global/css/components.min.css')}}" rel="stylesheet" type="text/css" />
            <link href="{{asset('public/assets/layouts/layout/css/custom.css')}}" rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            {{-- <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/printBioData.css'}}" rel="stylesheet" type="text/css" />
            <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css'}}" rel="stylesheet" type="text/css" /> --}}
        @endif
    </head>
    <body>

        {{-- <div class="row">
            <div class="col-md-12">
                <h4 class="text-center uppercase-r">@lang('label.CONFIDENTIAL')</h4>
            </div>
        </div> --}}

        {{-- <div class="header">
            @if(Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
        </div> --}}

        <div class="row">
            <div class="col-md-12">

                <h4 class="text-center text-underline"><b>@lang('label.HEALTH_PROFILE')</b></h4>
                <div class="text-center">
                    <img class="pic-bordered border border-default recruit-profile-photo-full" width="150" src='{{ asset($recruit->photo ? "public/uploads/recruit/$recruit->photo" : "public/img/unknown.png") }}' alt="{{ $recruit->full_name }}"/>
                </div>
                <table class="table table-hover table-bordered m-block-25">
                    <thead>
                        <tr>
                            <th class="vcenter text-center">@lang('label.RECRUIT_NO')</th>
                            <th class="vcenter text-center">@lang('label.RANK')</th>
                            <th class="vcenter text-center">@lang('label.NAME')</th>
                            <th class="vcenter text-center">@lang('label.AGE')</th>
                            <th class="vcenter text-center">@lang('label.HEIGHT')</th>
                            <th class="vcenter text-center">@lang('label.WEIGHT')</th>
                            <th class="vcenter text-center">@lang('label.BATTERY')</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">{{ $recruit->recruit_no }}</td>
                            <td class="text-center">Snk</td>
                            <td>{{ $recruit->full_name }}</td>
                            <td class="text-center"></td>
                            <td class="text-center">{{ $recruit->height }}</td>
                            <td class="text-center"></td>
                            <td class="text-center">{{ $recruit->battery }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- START:: Health history-->
                @php($recruitHealthHistory = $recruit->health_history)
                <h5 class="text-center text-underline m-block-25"><b>@lang('label.HEALTH_HISTORY')</b></h5>

                @if(!empty($recruitHealthHistory))
                <div class="col-xs-12 form-horizontal print-view" id="healthHistorySection">

                    {{-- present_disease --}}
                    <div class="col-xs-12">
                        <div class="col-xs-1 control-label">1.</div>
                        <div class="col-xs-11">
                            <label class="control-label col-xs-4">@lang('label.CURRENTLY_ANY_DISEASE'):</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->present_disease->diseased === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->present_disease->diseased === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                            <div class="col-xs-4 control-label">
                                <label>@lang('label.DISEASE'): </label>
                                {!! $recruitHealthHistory->present_disease->disease_name ?? '&nbsp;' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                    {{-- ongoing_medicine --}}
                    <div class="col-xs-12">
                        <div class="col-xs-1 control-label">2.</div>
                        <div class="col-xs-11">
                            <label class="control-label col-xs-4">@lang('label.ANY_MEDICINE_THAT_BE_TAKEN_REGULARLY'):</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->ongoing_medicine->on_medication === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->ongoing_medicine->on_medication === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                            <div class="col-xs-4 control-label">
                                <label>@lang('label.MEDICINE'): </label>
                                    {!! $recruitHealthHistory->ongoing_medicine->medicine_name ?? '&nbsp;' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                    {{-- previous_health_issue --}}
                    <div class="col-xs-12">
                        <div class="col-xs-1 control-label">3.</div>
                        <div class="col-xs-11">
                            <label class="control-label col-xs-4">@lang('label.PREVIOUSLY_ANY_MAJOR_HEALTH_ISSUE'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->previous_health_issue ?? '&nbsp;' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                    {{-- covid --}}
                    <div class="col-xs-12">
                        <div class="col-xs-1 control-label">4.</div>
                        <div class="col-xs-11">
                            <label class="control-label col-xs-4">a. @lang('label.AFFECTED_BY_COVID'):</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->covid->affected_by_covid === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->covid->affected_by_covid === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">b. @lang('label.SHORTNESS_OF_BREATH')</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->covid->shortness_of_breath === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->covid->shortness_of_breath === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.LUNG_INFECTION_(PERCENTAGE)'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->covid->lung_infection ?? '&nbsp;' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                    {{-- vaccine --}}
                    <div class="col-xs-12">
                        <div class="col-xs-2 control-label">5. <u>@lang('label.VACCINE')</u></div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">a. @lang('label.COVID_19'):</label>
                            @foreach ($recruitHealthHistory->vaccine->covid_19 as $dose)
                                <div class="col-xs-1 control-label">
                                    {!! $dose ? '&#9745;' : '&#9744;' !!}
                                    @if($loop->index == 0)
                                        @lang('label.1ST')
                                    @elseif($loop->index == 1)
                                        @lang('label.2ND')
                                    @elseif($loop->index == 2)
                                        @lang('label.3RD')
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">b. @lang('label.HEPATITIS_B'):</label>
                            @foreach ($recruitHealthHistory->vaccine->hepatitis_b as $dose)
                                <div @class(['col-xs-2' => $loop->last, 'col-xs-1' => !$loop->last, 'control-label'])>
                                    {!! $dose ? '&#9745;' : '&#9744;' !!}
                                    @if($loop->index == 0)
                                        @lang('label.1ST')
                                    @elseif($loop->index == 1)
                                        @lang('label.2ND')
                                    @elseif($loop->index == 2)
                                        @lang('label.BOOSTER')
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.TETANUS'):</label>
                            @foreach ($recruitHealthHistory->vaccine->tetanus as $dose)
                                <div class="col-xs-1 control-label">
                                    {!! $dose ? '&#9745;' : '&#9744;' !!}
                                    @if($loop->index == 0)
                                        @lang('label.1ST')
                                    @elseif($loop->index == 1)
                                        @lang('label.2ND')
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- family_health_history --}}
                    <div class="col-xs-12">
                        <div class="col-xs-3 control-label">6. <u>@lang('label.FAMILY_HEALTH_HISTORY')</u></div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">a. @lang('label.FATHER'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->family_health_history->father ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">b. @lang('label.MOTHER')</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->family_health_history->mother ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.HEREDITARY_DISEASE'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->family_health_history->hereditary_disease ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                    {{-- health_test --}}
                    <div class="col-xs-12">
                        <div class="col-xs-3 control-label">7. <u>@lang('label.HEALTH_TEST')</u></div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">a. @lang('label.PULSE'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->pulse ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">b. @lang('label.BLOOD_PRESSURE'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->blood_pressure ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.CHEST_SIZE'):</label>
                            <div class="col-xs-4 control-label">
                                <label>@lang('label.NORMAL'): </label>
                                {!! $recruitHealthHistory->health_test->chest_size->normal ?? '&nbsp' !!}
                                <hr>
                            </div>
                            <div class="col-xs-4 control-label">
                                <label>@lang('label.INFLATED'): </label>
                                {!! $recruitHealthHistory->health_test->chest_size->inflated ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.HEART'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->heart ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.LUNG'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->lung ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.3_BALL_TEST'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->{'3_ball_test'} ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.ENT'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->health_test->ent ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.GROSS_KNOCK_KNEE'):</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->health_test->gross_knock_knee === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->health_test->gross_knock_knee === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.VARICOSE_VEIN'):</label>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->health_test->vericose_vein === true ? '&#9745;' : '&#9744;' !!} Yes
                            </div>
                            <div class="col-xs-1 control-label">
                                {!! $recruitHealthHistory->health_test->vericose_vein === false ? '&#9745;' : '&#9744;' !!} No
                            </div>
                        </div>
                    </div>

                    {{-- screening_lab_test --}}
                    <div class="col-xs-12">
                        <div class="col-xs-3 control-label">8. <u>@lang('label.SCREENING_LAB_TEST')</u></div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">a. @lang('label.CBC'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->screening_lab_test->cbc ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">b. @lang('label.ECG'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->screening_lab_test->ecg ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.CXR'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->screening_lab_test->cxr ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                        <div class="col-xs-offset-1 col-xs-11">
                            <label class="control-label col-xs-4">c. @lang('label.S_CREATININE'):</label>
                            <div class="col-xs-6 control-label">
                                {!! $recruitHealthHistory->screening_lab_test->s_creatinine ?? '&nbsp' !!}
                                <hr>
                            </div>
                        </div>
                    </div>

                </div>
                @else

                <p>@lang('label.NO_DATA_FOUND')</p>

                @endif
                <!-- END:: Health history-->

                <!-- START:: Health issue during training time-->
                <h5 class="text-center text-underline m-block-25"><b>@lang('label.HEALTH_ISSUE_TRAINING_PERIOD')</b></h5>
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th class="vcenter text-center">@lang('label.SL_NO')</th>
                            <th class="vcenter text-center">@lang('label.DATE')</th>
                            <th class="vcenter text-center">@lang('label.PROBLEMS')</th>
                            <th class="vcenter text-center">@lang('label.TEST_RESULT')</th>
                            <th class="vcenter text-center">@lang('label.DISPOSAL')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($recruitHealthIssueDuringTraining = $recruit->health_issue_during_training)
                            @foreach ($recruitHealthIssueDuringTraining as $healthIssue)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $healthIssue->date }}</td>
                                    <td>{{ $healthIssue->problems }}</td>
                                    <td>{{ $healthIssue->test_result }}</td>
                                    <td>{{ $healthIssue->disposal }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="red">@lang('label.NO_DATA_FOUND')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <!-- END:: Health issue during training time-->

            </div>
        </div>

        {{-- <div class="row">
            <div class="col-md-12">
                <h4 class="text-center uppercase-r">@lang('label.CONFIDENTIAL')</h4>
            </div>
        </div>
        <table class="table borderless margin-top-20">
            <tr>
                <td class="borderless text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.' '.Auth::user()->full_name }}</td>
                <td class="borderless text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table> --}}

        <style type="text/css" media="print">
            @page { size: landscape; }
            /* @page {
                size: A4;
                margin: auto;
            }
            @media print {
                html, body {
                    width: 210mm;
                    height: 297mm;
                }
            } */
        </style>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function (event) {
                window.print();
            });
        </script>
    </body>
</html>
