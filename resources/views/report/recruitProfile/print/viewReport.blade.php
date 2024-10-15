{{--  print & pdf view start --}}
@if ($request->view == 'print' || $request->view == 'pdf')

    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}"
                rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link
                href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
            <link
                href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png"
                    alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.RECRUIT_PROFILE')</p>
        </div>
        <div class="table-responsive">
            <table
                class="table table-bordered table-hover table-head-fixer-color">
                <thead>
                    <tr class="text-center">
                        <th colspan="5" class="text-center bold">
                            @lang('label.PERSONAL_PROFILE')</th>
                    </tr>
                    <tr class="text-center">
                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                        <th class="text-center vcenter">@lang('label.ARMY_NO')</th>
                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter">@lang('label.NAME')</th>
                        <th class="text-center vcenter">@lang('label.ALLOCATE_TRADE')</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center vcenter">
                            <?php if (!empty($recruitInfo->photo)) { ?>
                            <img width="50" height="50"
                                src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitInfo->photo }}"
                                alt="{{ $recruitInfo->full_name }}" />
                            <?php } else { ?>
                            <img width="50" height="50"
                                src="{{ URL::to('/') }}/public/img/unknown.png"
                                alt="{{ $recruitInfo->full_name }}" />
                            <?php } ?>
                        </td>
                        <td class="text-center vcenter">
                            {{ $recruitInfo->army_no }}</td>
                        <td class="text-center vcenter">
                            {{ $recruitInfo->recruit_no }}</td>
                        <td class="text-center vcenter">
                            {{ $recruitInfo->full_name }}
                        </td>
                        <td class="text-center vcenter">
                            {!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                                ? $allotedTradeArr[$recruitInfo->trade_id]
                                : __('label.NOT_ASSIGNED_TRADE') !!}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center">
                    <th colspan="5" class="text-center bold">
                        @lang('label.COURSE_RESULT')
                        (@lang('label.TERM_WISE'))</th>
                </tr>
                <tr class="text-center">
                    <th class="text-center vcenter">@lang('label.TERM')</th>
                    <th class="text-center vcenter">@lang('label.SQUAD')</th>
                    <th class="text-center vcenter">@lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_mark'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})
                            </span>
                    </th>
                    <th class="text-center vcenter">@lang('label.WT')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                            : null !!})
                            </span>
                    </th>
                    <th class="text-center vcenter">@lang('label.PARCENTAGE')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($markArr))
                    @foreach ($markArr as $termId => $mark)
                        <?php
                        $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <tr>
                            <td class="vcenter text-center">
                                {!! $termList[$termId] ?? null !!}</td>
                            <td class="vcenter text-center">
                                {!! $squadList[$request->recruit_id] ?? null !!}</td>
                            <td class="vcenter text-center">
                                {!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                            <td class="vcenter text-center">
                                {!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                            <td class="vcenter text-center">
                                {!! $percentage ?? null !!}
                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-default">
                        <?php
                        $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($markArr['weight']) ? $markArr->sum('weight') : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <td class="vcenter text-right" colspan="2">
                            <strong>@lang('label.TOTAL')</strong>
                        </td>
                        <td class="vcenter text-center">
                            <strong>{!! isset($mark['mark']) ? Helper::numberFormat($markArr->sum('mark')) : null !!}</strong>
                        </td>
                        <td class="vcenter text-center">
                            <strong>{!! isset($mark['weight']) ? Helper::numberFormat($markArr->sum('weight')) : null !!}</strong>
                        </td>
                        <td class="vcenter text-center">
                            <strong>{!! $totalPercentage ?? null !!}</strong>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="vcenter">
                            @lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
            <thead>
                <tr class="text-center">
                    <th colspan="14" class="text-center bold">
                        @lang('label.AGGREGATED_PROFILE')</th>
                </tr>
                <tr>
                    <th class="text-center vcenter" colspan="2">
                        @lang('label.EVENT_TOTAL')</th>

                    <th class=" vcenter text-center"colspan="2">
                        @lang('label.CHARACTER_ASSESSMENT_TOTAL')
                    </th>
                    <th class=" vcenter text-center" colspan="8">
                        @lang('label.OBSERVATION_MARKS')
                    </th>

                    <th class=" vcenter text-center" colspan="2">
                        @lang('label.G_TOTAL')
                    </th>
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
                    <th class="vcenter text-right" rowspan="2">
                        @lang('label.MKS')
                        <span>({!! !empty($headerMksWtTotalArr['total_mark'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" rowspan="2">
                        @lang('label.WT')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                            : null !!})</span>
                    </th>
                    @if (!empty($characterAssessmentTotalMarkRange))
                        <th class="vcenter text-center" rowspan="2">
                            @lang('label.MKS')
                            <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                        </th>
                    @endif
                    @if (!empty($characterAssessmentTotalWeightRange))
                        <th class="vcenter text-center" rowspan="2">
                            @lang('label.WT')
                            <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                        </th>
                    @endif
                    {{-- obsn list --}}
                    <th class=" vcenter text-center" colspan="2">
                        @lang('label.RECTOIC_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">
                        @lang('label.SI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">
                        @lang('label.CI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2">
                        @lang('label.TOTAL')</th>

                    {{-- geand total mks & wt range --}}
                    <th class="vcenter text-right" rowspan="2">
                        @lang('label.MKS')
                        <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                    </th>
                    <th class="vcenter text-right" rowspan="2">
                        @lang('label.WT')
                        <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                    </th>
                    {{-- geand total mks & wt range --}}
                </tr>
                <tr>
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
                        <span>({!! isset($siObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($siObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($siObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($siObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>

                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! isset($ciObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($ciObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! isset($ciObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($ciObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                    </th>
                </tr>

            </thead>
            <tbody>
                @if (!empty($recruitInfo))
                    <tr class="bg-default">
                        <td class="vcenter text-center">
                            {!! !empty($eventMarkingArr['total_mark'])
                                ? Helper::numberFormat($eventMarkingArr['total_mark'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center">
                            {!! !empty($eventMarkingArr['total_mark'])
                                ? Helper::numberFormat($eventMarkingArr['total_weight'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center">
                            {!! !empty($CharacterObservationMarkingArr['total_mark'])
                                ? Helper::numberFormat($CharacterObservationMarkingArr['total_mark'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center">
                            {!! !empty($CharacterObservationMarkingArr['total_weight'])
                                ? Helper::numberFormat($CharacterObservationMarkingArr['total_weight'])
                                : null !!}
                        </td>
                        @if (!empty($observationWtDisArr))
                            @foreach ($observationWtDisArr as $item)
                                @if ($item->observer_id == 1)
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @elseif ($item->observer_id == 2)
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @elseif ($item->observer_id == 3)
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @endif
                            @endforeach
                        @endif
                        <td>
                            {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                : null !!}
                        </td>
                        <td>
                            {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                : null !!}
                        </td>
                        <td>
                            {!! !empty($grandTotal['total_mark'])
                                ? Helper::numberFormat($grandTotal['total_mark'])
                                : null !!}
                        </td>
                        <td>
                            {!! !empty($grandTotal['total_weight'])
                                ? Helper::numberFormat($grandTotal['total_weight'])
                                : null !!}
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="20" class="vcenter text-center">
                            @lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif

            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
        {{-- print $ pdf view end --}}

        {{-- excel view start --}}
    @else
        <table>
            <thead>
                <tr>
                    <th colspan="11" rowspan="2"
                        style="text-align : center; display: inline-block; vertical-align: middle; font-size:14px; font-weight:bold;">
                        @lang('label.RECRUIT_PROFILE')
                    </th>
                </tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="5" style="text-align:center;font-size:12px;font-weight:bold; border:1px solid #000; vertical-align: middle;">
                        @lang('label.PERSONAL_PROFILE')
                    </th>
                </tr>

                <tr>
                    <th
                        style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.PHOTO')
                    </th>
                    <th
                        style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.ARMY_NO')
                    </th>
                    <th
                        style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.RECRUIT_NO')
                    </th>
                    <th
                        style="border:1px solid #000;border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.NAME')
                    </th>
                    <th
                        style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.ALLOCATE_TRADE')
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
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
                        {{ $recruitInfo->army_no }}
                    </td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->recruit_no }}</td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->full_name }}
                    </td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                            ? $allotedTradeArr[$recruitInfo->trade_id]
                            : __('label.NOT_ASSIGNED_TRADE') !!}
                    </td>


                </tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center"
                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                    <th colspan="5" class="text-center bold"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.COURSE_RESULT') (@lang('label.TERM_WISE'))</th>
                </tr>
                <tr class="text-center">
                    <th class="text-center vcenter"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.TERM')</th>
                    <th class="text-center vcenter"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.SQUAD')</th>
                    <th class="text-center vcenter"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})</span>
                    </th>
                    <th class="text-center vcenter"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.WT')
                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                    </th>
                    <th class="text-center vcenter"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.PARCENTAGE')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($markArr))
                    @foreach ($markArr as $termId => $mark)
                        <?php
                        $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <tr>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $termList[$termId] ?? null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $squadList[$request->recruit_id] ?? null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $percentage ?? null !!}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-default">
                        <?php
                        $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($markArr['weight']) ? $markArr->sum('weight') : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <td class="vcenter text-right" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            <strong>@lang('label.TOTAL')</strong>
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            <strong>{!! isset($mark['mark']) ? Helper::numberFormat($markArr->sum('mark')) : null !!}</strong>
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            <strong>{!! isset($mark['weight']) ? Helper::numberFormat($markArr->sum('weight')) : null !!}</strong>
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            <strong>{!! $totalPercentage ?? null !!}</strong>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center">
                    <th colspan="14" class="text-center bold" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.AGGREGATED_PROFILE')</th>
                </tr>
                <tr>
                    <th class="text-center vcenter" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.EVENT_TOTAL')</th>

                    <th class=" vcenter text-center"colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.CHARACTER_ASSESSMENT_TOTAL')
                    </th>
                    <th class=" vcenter text-center" colspan="8" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.OBSERVATION_MARKS')
                    </th>

                    <th class=" vcenter text-center" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.G_TOTAL')
                    </th>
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
                    <th class="vcenter text-right" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.MKS')
                        <span>({!! !empty($headerMksWtTotalArr['total_mark'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.WT')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                            : null !!})</span>
                    </th>
                    @if (!empty($characterAssessmentTotalMarkRange))
                        <th class="vcenter text-center" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.MKS')
                            <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                        </th>
                    @endif
                    @if (!empty($characterAssessmentTotalWeightRange))
                        <th class="vcenter text-center" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.WT')
                            <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                        </th>
                    @endif
                    {{-- obsn list --}}
                    <th class=" vcenter text-center" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.RECTOIC_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.SI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.CI_OBSN')</th>
                    <th class=" vcenter text-center" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.TOTAL')</th>

                    {{-- geand total mks & wt range --}}
                    <th class="vcenter text-right" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.MKS')
                        <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                    </th>
                    <th class="vcenter text-right" rowspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.WT')
                        <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                    </th>
                    {{-- geand total mks & wt range --}}
                </tr>
                <tr>
                    {{-- Obsn mks and wt range --}}
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.MKS')
                        <span>({!! isset($rectOicObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.WT')
                        <span>({!! isset($rectOicObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($rectOicObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>

                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.MKS')
                        <span>({!! isset($siObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($siObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.WT')
                        <span>({!! isset($siObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($siObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>

                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.MKS')
                        <span>({!! isset($ciObservationWtDisInfo['mark'])
                            ? Helper::numberFormat($ciObservationWtDisInfo['mark'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.WT')
                        <span>({!! isset($ciObservationWtDisInfo['weight'])
                            ? Helper::numberFormat($ciObservationWtDisInfo['weight'])
                            : null !!})</span>
                    </th>
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.MKS')
                        <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                    </th>
                    <th class="vcenter text-right" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.WT')
                        <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($recruitInfo))
                    <tr class="bg-default">
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($eventMarkingArr['total_mark'])
                                ? Helper::numberFormat($eventMarkingArr['total_mark'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($eventMarkingArr['total_mark'])
                                ? Helper::numberFormat($eventMarkingArr['total_weight'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($CharacterObservationMarkingArr['total_mark'])
                                ? Helper::numberFormat($CharacterObservationMarkingArr['total_mark'])
                                : null !!}
                        </td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($CharacterObservationMarkingArr['total_weight'])
                                ? Helper::numberFormat($CharacterObservationMarkingArr['total_weight'])
                                : null !!}
                        </td>
                        @if (!empty($observationWtDisArr))
                            @foreach ($observationWtDisArr as $item)
                                @if ($item->observer_id == 1)
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @elseif ($item->observer_id == 2)
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @elseif ($item->observer_id == 3)
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                            : null !!}
                                    </td>
                                    <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                            : null !!}
                                    </td>
                                @endif
                            @endforeach
                        @endif
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                : null !!}
                        </td>
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                : null !!}
                        </td>
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($grandTotal['total_mark'])
                                ? Helper::numberFormat($grandTotal['total_mark'])
                                : null !!}
                        </td>
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($grandTotal['total_weight'])
                                ? Helper::numberFormat($grandTotal['total_weight'])
                                : null !!}
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="20" class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td style=" text-align : left; display: inline-block; vertical-align: middle;"
                    colspan="5">
                    @lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td colspan="4"
                    style=" text-align : right; display: inline-block; vertical-align: middle;">
                    @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') &nbsp; <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>

        {{-- excel view end --}}
@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
