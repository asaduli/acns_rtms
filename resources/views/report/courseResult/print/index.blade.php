@if (request()->view == 'print' || request()->view == 'pdf')

    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.COURSE_RESULT')</p>
        </div>
        <div class="report-title"></div>
        <p class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
            <span>@lang('label.BATTERY'):
                {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span>
        </p>
        <table class="table table-bordered table-hover">
            <thead>

                <tr>
                    <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.ARMY_NO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                    <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                    <th class=" vcenter" rowspan="3">@lang('label.BATTERY')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>

                    <th class="text-center vcenter" colspan="2" rowspan="2">@lang('label.EVENT_TOTAL')
                    </th>
                    @if (!empty($characterAssessmentList))
                        <th class=" vcenter text-center" colspan="2" rowspan="2">
                            @lang('label.CHARACTER_ASSESSMENT') @lang('label.TOTAL')
                        </th>
                    @endif
                    <th class=" vcenter text-center" colspan="8">@lang('label.OBSERVATION_MARKS')
                    </th>
                    <th class=" vcenter text-center" colspan="2" rowspan="2">@lang('label.GRAND_TOTAL')
                    </th>
                    <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                </tr>

                <tr>
                    {{-- obsn list --}}
                    <th class=" vcenter text-center" colspan="2">@lang('label.RECTOIC_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">@lang('label.SI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">@lang('label.CI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                </tr>
                <?php

                //grand total wt and mks range calculation here
                $grandTotalMksRange = $grandTotalWtRange = $obsnTotalMksRange = $obsnTotalWtRange = 0;

                $obsnTotalMksRange = (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) + (isset($ciObservationWtDisInfo['mark']) ? $ciObservationWtDisInfo['mark'] : 0);

                $obsnTotalWtRange = (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) + (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) + (isset($ciObservationWtDisInfo['weight']) ? $ciObservationWtDisInfo['weight'] : 0);

                $grandTotalMksRange = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + $obsnTotalMksRange;

                $grandTotalWtRange = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) + $obsnTotalWtRange;
                ?>

                <tr>
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                            : null !!})</span>
                    </th>

                    <th class="vcenter text-center">@lang('label.MKS')
                        <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                    </th>

                    <th class="vcenter text-center">@lang('label.WT')
                        <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                    </th>

                    {{-- Obsn mks and wt range --}}
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! isset($rectOicObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($rectOicObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>


                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! isset($siObservationWtDisInfo['mark']) ? Helper::numberFormat($siObservationWtDisInfo['mark']) : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($siObservationWtDisInfo['weight']) ? Helper::numberFormat($siObservationWtDisInfo['weight']) : null !!})</span>
                    </th>



                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! isset($ciObservationWtDisInfo['mark']) ? Helper::numberFormat($ciObservationWtDisInfo['mark']) : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($ciObservationWtDisInfo['weight']) ? Helper::numberFormat($ciObservationWtDisInfo['weight']) : null !!})</span>
                    </th>


                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                    </th>



                    {{-- geand total mks & wt range --}}
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                    </th>
                    {{-- geand total mks & wt range --}}


                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <tr>
                            <td class="vcenter">{!! ++$sl !!}</td>
                            <td class="vcenter text-center">
                                @if (!empty($target['photo']))
                                    <img width="50" height="60"
                                        src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                        alt="{!! $target['name'] !!}" />
                                @else
                                    <img width="50" height="60"
                                        src="{!! URL::to('/') !!}/public/img/unknown.png"
                                        alt="{!! $target['name'] !!}" />
                                @endif
                            </td>
                            <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                            <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                            <td class="vcenter">{!! $target['name'] !!}</td>
                            <td class="vcenter text-center">{!! $batteryList[$target['battery_id']] !!}</td>
                            <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                            <td class="vcenter text-right">{!! isset($target['achieved_event_mark']) ? Helper::numberFormat($target['achieved_event_mark']) : '--' !!}</td>
                            <td class="vcenter text-right">{!! isset($target['achieved_event_wt']) ? Helper::numberFormat($target['achieved_event_wt']) : '--' !!}</td>

                            {{-- total character assessment mark & wt --}}
                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_character_assess_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_mark'])
                                : 0 !!}</td>
                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_character_assess_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_weight'])
                                : 0 !!}</td>
                            {{-- end total character assessment mark & wt --}}


                            {{-- RectOic Obsn recruit mark --}}
                            <td class="vcenter text-right">
                                {{ isset($rectOicObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- RectOic Obsn recruit wt --}}
                            <td class="vcenter text-right">
                                {{ isset($rectOicObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- Si Obsn recruit mark --}}
                            <td class="vcenter text-right">
                                {{ isset($siObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- Si Obsn recruit wt --}}
                            <td class="vcenter text-right">
                                {{ isset($siObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- Ci Obsn recruit mark --}}
                            <td class="vcenter text-right">
                                {{ isset($ciObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- Ci Obsn recruit wt --}}
                            <td class="vcenter text-right">
                                {{ isset($ciObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- total obsn mark & wt --}}
                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_obsn_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_mark'])
                                : 0 !!}</td>
                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_obsn_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_weight'])
                                : 0 !!}</td>
                            {{-- end total obsn mark & wt --}}

                            {{-- grand total mark & wt --}}
                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_mark']) ? Helper::numberFormat($targetArr[$recruitId]['total_mark']) : 0 !!}</td>
                            <td class="vcenter text-right">
                                <span class="tooltips" title="{!! isset($targetArr[$recruitId]['total_weight']) ? $targetArr[$recruitId]['total_weight'] : 0 !!}">
                                    {!! isset($targetArr[$recruitId]['total_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['total_weight'])
                                        : 0 !!}
                                </span>
                            </td>
                            {{-- end grand total mark & wt --}}

                            {{-- position --}}
                            <td class="vcenter text-center">{!! isset($target['position']) ? $target['position'] : 0 !!}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="28" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->
            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        ' ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th colspan="14" rowspan="2"
                        style="text-align : center; vertical-align: middle;font-size:15px;font-weight:bold;">
                        @lang('label.COURSE_RESULT')
                    </th>
                </tr>
                <tr></tr>

            </thead>
        </table>
        <table>

            <thead>
                <tr>
                    <th colspan="14" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                        <span>@lang('label.BATTERY'):
                            {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span>
                    </th>
                </tr>
                <tr></tr>

                <tr>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.SL_NO')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.PHOTO')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.ARMY_NO')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.RECRUIT_NO')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.NAME')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.BATTERY')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.TRADE')</th>

                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2" rowspan="2">@lang('label.EVENT_TOTAL')
                    </th>
                    @if (!empty($characterAssessmentList))
                        <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                            colspan="2" rowspan="2">
                            @lang('label.CHARACTER_ASSESSMENT') @lang('label.TOTAL')
                        </th>
                    @endif
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="8">@lang('label.OBSERVATION_MARKS')
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2" rowspan="2">@lang('label.GRAND_TOTAL')
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        rowspan="3">@lang('label.POSITION')</th>
                </tr>

                <tr>
                    {{-- obsn list --}}
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2">@lang('label.RECTOIC_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2">@lang('label.SI_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2">@lang('label.CI_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                        colspan="2">@lang('label.TOTAL')</th>
                </tr>
                @php

                    //grand total wt and mks range calculation here
                    $grandTotalMksRange = $grandTotalWtRange = $obsnTotalMksRange = $obsnTotalWtRange = 0;

                    $obsnTotalMksRange =
                        (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) +
                        (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) +
                        (isset($ciObservationWtDisInfo['mark']) ? $ciObservationWtDisInfo['mark'] : 0);

                    $obsnTotalWtRange =
                        (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) +
                        (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) +
                        (isset($ciObservationWtDisInfo['weight']) ? $ciObservationWtDisInfo['weight'] : 0);

                    $grandTotalMksRange =
                        (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) +
                        (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) +
                        $obsnTotalMksRange;

                    $grandTotalWtRange =
                        (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) +
                        (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) +
                        $obsnTotalWtRange;
                @endphp

                <tr>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                            : null !!})</span>
                    </th>

                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                    </th>

                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                    </th>

                    {{-- Obsn mks and wt range --}}
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! isset($rectOicObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! isset($rectOicObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>


                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! isset($siObservationWtDisInfo['mark']) ? Helper::numberFormat($siObservationWtDisInfo['mark']) : null !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! isset($siObservationWtDisInfo['weight']) ? Helper::numberFormat($siObservationWtDisInfo['weight']) : null !!})</span>
                    </th>



                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! isset($ciObservationWtDisInfo['mark']) ? Helper::numberFormat($ciObservationWtDisInfo['mark']) : null !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! isset($ciObservationWtDisInfo['weight']) ? Helper::numberFormat($ciObservationWtDisInfo['weight']) : null !!})</span>
                    </th>


                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                    </th>



                    {{-- geand total mks & wt range --}}
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.MKS')
                        <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                        @lang('label.WT')
                        <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                    </th>
                    {{-- geand total mks & wt range --}}


                </tr>
            </thead>

            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <tr>
                            <td
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! ++$sl !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60"
                                        src="public/uploads/recruit/{{ $target['photo'] }}"
                                        alt="{!! $target->name ?? '' !!}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60" src="public/img/unknown.png"
                                        alt="{!! $target->name ?? '' !!}">
                                @endif

                            </td>
                            <td
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['army_no'] !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['recruit_no'] !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! $target['name'] !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! $batteryList[$target['battery_id']] !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($target['achieved_event_mark']) ? Helper::numberFormat($target['achieved_event_mark']) : '--' !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($target['achieved_event_wt']) ? Helper::numberFormat($target['achieved_event_wt']) : '--' !!}</td>

                            {{-- total character assessment mark & wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($targetArr[$recruitId]['total_character_assess_mark'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_mark'])
                                    : 0 !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($targetArr[$recruitId]['total_character_assess_weight'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_weight'])
                                    : 0 !!}</td>
                            {{-- end total character assessment mark & wt --}}


                            {{-- RectOic Obsn recruit mark --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($rectOicObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- RectOic Obsn recruit wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($rectOicObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- Si Obsn recruit mark --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($siObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- Si Obsn recruit wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($siObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- Ci Obsn recruit mark --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($ciObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['mark'][$recruitId]) : '--' }}
                            </td>

                            {{-- Ci Obsn recruit wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {{ isset($ciObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['weight'][$recruitId]) : '--' }}
                            </td>

                            {{-- total obsn mark & wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($targetArr[$recruitId]['total_obsn_mark'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_mark'])
                                    : 0 !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($targetArr[$recruitId]['total_obsn_weight'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_weight'])
                                    : 0 !!}</td>
                            {{-- end total obsn mark & wt --}}

                            {{-- grand total mark & wt --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($targetArr[$recruitId]['total_mark']) ? Helper::numberFormat($targetArr[$recruitId]['total_mark']) : 0 !!}</td>
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                <span class="tooltips" title="{!! isset($targetArr[$recruitId]['total_weight']) ? $targetArr[$recruitId]['total_weight'] : 0 !!}">
                                    {!! isset($targetArr[$recruitId]['total_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['total_weight'])
                                        : 0 !!}
                                </span>
                            </td>
                            {{-- end grand total mark & wt --}}

                            {{-- position --}}
                            <td
                                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                                {!! isset($target['position']) ? $target['position'] : 0 !!}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="28" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->
            </tbody>

        </table>

        <table>
            <tr>
                <td colspan="5" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        ' ' .
                        Auth::user()->full_name }}
                </td>

                <td style="text-align : right; vertical-align: middle;" colspan="3" rowspan="2">
                    @lang('label.PRINTED_FROM_ACNS_SOFTWARE')
                    @lang('label.POWERED_BY') &nbsp;
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>

@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
