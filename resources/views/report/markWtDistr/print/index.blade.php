@if ($request->view == 'print' || $request->view == 'pdf')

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
        <style type="text/css" media="print">
            @page { size: landscape; }
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        </style>
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <br>
            <br>
            <h2>@lang('label.MARKS_WT_DISTRIBUTION')</h2>
        </div>
        @if ($request->generate == 'true')
            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
            </h5>
            <table class="table table-bordered" id="fixTable">
                <thead>
                    <tr>
                        <th class="vcenter">@lang('label.SUBJECT')</th>
                        <th class="vcenter">@lang('label.EVENT')</th>
                        <th class="vcenter">@lang('label.PARTICULAR')</th>
                        <th class="vcenter">@lang('label.MKS')</th>
                        <th class="vcenter">@lang('label.WT')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($targetArr as $moduleId => $moduleArr)
                        @foreach ($moduleArr as $subjectId => $subjectArr)
                            <td class="vcenter text-left" rowspan="{!! $totalRowsapnCount[$subjectId] !!}">
                                {{ !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : '' }} </td>
                            @foreach ($subjectArr as $eventId => $eventArr)
                                @if (is_array($eventArr))
                                    <?php $i = 0; ?>
                                    <td class="vcenter" rowspan="{!! count($eventArr) !!}">
                                        {!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}
                                    </td>
                                    @foreach ($eventArr as $particularId => $particular)
                                        @if (Request::get('view') == 'print')
                                            <?php
                                            if ($i > 0) {
                                                echo '<tr>';
                                            }
                                            ?>
                                        @else
                                            <?php
                                            if ($i >= 0) {
                                                echo '<tr>';
                                            }
                                            ?>
                                        @endif
                                        <td>{!! $particular !!}</td>
                                        <td class="text-right">{!! Helper::numberformat($markWtList[$moduleId][$subjectId][$eventId][$particularId]['mark']) !!}</td>
                                        <td class="text-right">{!! Helper::numberformat($markWtList[$moduleId][$subjectId][$eventId][$particularId]['weight']) !!}</td>
                                        </tr>
                                        <?php $i++; ?>
                                    @endforeach
                                    </tr>
                                    <tr class="bg-default">
                                        <td colspan="2">@lang('label.TOTAL')</td>
                                        <td class="text-right">{!! !empty($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                            ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                            : '' !!}
                                        </td>
                                        <td class="text-right">{!! $totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight']
                                            ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight'])
                                            : '' !!}
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="vcenter">{!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}</td>
                                        <td class="vcenter text-center"></td>
                                        <td class="text-right">{!! !empty($markWtList[$moduleId][$subjectId][$eventId]['mark'])
                                            ? $markWtList[$moduleId][$subjectId][$eventId]['mark']
                                            : null !!}
                                        </td>
                                        <td class="text-right">{!! !empty($markWtList[$moduleId][$subjectId][$eventId]['weight'])
                                            ? $markWtList[$moduleId][$subjectId][$eventId]['weight']
                                            : null !!}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr class="bg-default">
                                <td colspan="3" class="bold text-left">@lang('label.TOTAL')</td>
                                <td class="bold text-right">
                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) ? Helper::numberformat($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) : '' }}
                                </td>
                                <td class="bold text-right">
                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_wt']) ? Helper::numberformat($subMksWtArr[$moduleId][$subjectId]['total_sub_wt']) : '' }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach

                    <!-- end check recruitArr -->
                    <tr class="bg-default">
                        <td colspan="3" class="bold">@lang('label.EVENT_TOTAL')</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($totalParMksWtArr['event_grand_mark']) }}
                        </td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($totalParMksWtArr['event_grand_wt']) }}
                        </td>
                    </tr>
                    {{-- Morshed start --}}
                    <tr>
                        <td rowspan="10" class="vcenter wt-bold">@lang('label.CHARACTER_ASSESSMENT')</td>
                    </tr>
                    @foreach ($instructorNameAndWt as $insId => $info)
                        <tr>
                            <td colspan="2" class="vcenter">{{ $info['name'] ?? '' }}</td>
                            <td class="vcenter text-right">0.00</td>
                            <td class="vcenter text-right">{{ $info['weight'] ?? '' }}</td>
                        </tr>
                    @endforeach
                    {{-- mutual assesment --}}
                    <tr class="bg-default">
                        <td colspan="3" class="wt-bold">@lang('label.MUTUAL_ASSESSMENT')</td>
                        <td class="wt-bold text-right">0.00</td>
                        <td class="wt-bold text-right">{!! isset($totalMutualAssessmentWt) ? Helper::numberFormat($totalMutualAssessmentWt) : 0 !!}
                        </td>
                    </tr>
                    {{-- Obsn Mks --}}
                    <tr>
                        <td rowspan="4" class="vcenter text-center wt-bold">@lang('label.OBSN_MKS')</td>
                    </tr>
                    <tr>
                        <td colspan="2">@lang('label.BN_COMD_OBSN')</td>
                        <td class="text-right">0.00</td>
                        <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalBnComdWt) : 0 !!}</td>
                    </tr>
                    <tr>
                        <td colspan="2">@lang('label.DY_COMDT_OBSN')</td>
                        <td class="text-right">0.00</td>
                        <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalDyComdtWt) : 0 !!}</td>
                    </tr>
                    <tr>
                        <td colspan="2">@lang('label.COMDT_OBSN')</td>
                        <td class="text-right">0.00</td>
                        <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalComdtWt) : 0 !!}</td>
                    </tr>
                    {{-- Morshed end --}}
                    <tr class="bg-default">
                        <td colspan="3" class="text-right bold">@lang('label.GRAND_TOTAL')</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($totalParMksWtArr['grand_total_mark']) }}
                        </td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($totalParMksWtArr['grand_total_wt']) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        @endif
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
    @else
    <?php
    //echo '<pre>';print_r($totalRowsapnCount);exit;
        ?>

        <table>
            <thead>
                <tr>
                    <th colspan="5" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.MARKS_WT_DISTRIBUTION') }}
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <th class="text-left" style="text-align : right;">
                        @lang('label.TRAINING_YEAR') :
                    </th>
                    <th class="text-left" style="text-align : left;">
                        {!! !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : right;">
                        @lang('label.BATCH') :
                    </th>
                    <th colspan="2" class="text-left" style="text-align : left;">
                        {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') !!}
                    </th>
                </tr>
            </thead>
        </table>
        <table>
            <thead>
                <tr>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.SUBJECT')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.EVENT')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.PARTICULAR')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.MKS')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        {{ __('label.WT') }}</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    @foreach ($targetArr as $moduleId => $moduleArr)
                        @foreach ($moduleArr as $subjectId => $subjectArr)
                            @php
                                $subjCount = 1;
                            @endphp
                            <tr></tr>
                            @if ($subjCount == 1)
                                <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    rowspan="{!! $totalRowsapnCount[$subjectId] !!}" class="text-center vcenter">
                                    {{ !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : '' }}
                                </td>
                            @endif
                            @foreach ($subjectArr as $eventId => $eventArr)
                                @php
                                    $eventCount = 1;
                                @endphp
                                @if ($eventCount == 1)
                                    @if (is_array($eventArr))
                                        @foreach ($eventArr as $particularId => $particular)
                                            <tr>
                                                @if ($eventCount == 1)
                                                    <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                        rowspan="{!! count($eventArr) !!}"
                                                        class="text-center vcenter">
                                                        {{ !empty($eventList[$eventId]) ? $eventList[$eventId] : null }}
                                                    </td>
                                                @endif
                                                <td
                                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                    {{ $particular }}</td>
                                                <td
                                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                    {!! $markWtList[$moduleId][$subjectId][$eventId][$particularId]['mark'] !!}</td>
                                                <td
                                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                    {!! $markWtList[$moduleId][$subjectId][$eventId][$particularId]['weight'] !!}</td>
                                            </tr>
                                            @php
                                                $eventCount++;
                                                $subjCount++;
                                            @endphp
                                        @endforeach
                                        <tr>
                                            <td colspan="2"
                                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                                @lang('label.TOTAL')</td>

                                            <td class="text-right"
                                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                                {!! !empty($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                                    ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                                    : '' !!}
                                            </td>
                                            <td class="text-right"
                                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                                {!! $totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight']
                                                    ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight'])
                                                    : '' !!}
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                class="vcenter">
                                                {{ !empty($eventList[$eventId]) ? $eventList[$eventId] : null }}</td>
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                class="vcenter text-center"></td>
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                class="text-right">{!! $markWtList[$moduleId][$subjectId][$eventId]['mark'] ?? null !!}</td>
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                class="text-right">{!! $markWtList[$moduleId][$subjectId][$eventId]['weight'] ?? null !!}</td>
                                        </tr>
                                    @endif
                                @endif
                            @endforeach
                            <tr>
                                <td colspan="2"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    @lang('label.TOTAL')</td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) ? Helper::numberformat($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) : '' }}
                                </td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_wt']) ? Helper::numberformat($subMksWtArr[$moduleId][$subjectId]['total_sub_wt']) : '' }}
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                    <tr>
                        <td colspan="3"
                            style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;"
                            class="bold">@lang('label.EVENT_TOTAL')</td>
                        <td class="bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {{ Helper::numberformat($totalParMksWtArr['event_grand_mark']) }}
                        </td>
                        <td class="bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {{ Helper::numberformat($totalParMksWtArr['event_grand_wt']) }}
                        </td>
                    </tr>
                    <tr>
                        <td rowspan="10" class="vcenter text-center wt-bold"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.CHARACTER_ASSESSMENT')</td>
                    </tr>
                    @foreach ($instructorNameAndWt as $insId => $info)
                        <tr>
                            <td colspan="2" class="vcenter"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $info['name'] ?? '' !!}</td>
                            <td class="vcenter text-right"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                0.00</td>
                            <td class="vcenter text-right"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $info['weight'] ?? '' !!}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-default">
                        <td colspan="3" class="wt-bold"
                            style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">
                            @lang('label.MUTUAL_ASSESSMENT')</td>
                        <td class="wt-bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            0.00</td>
                        <td class="wt-bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($totalMutualAssessmentWt) ? Helper::numberFormat($totalMutualAssessmentWt) : 0 !!}
                        </td>
                    </tr>
                    <tr>
                        <td rowspan="4" class="vcenter text-center wt-bold"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.OBSN_MKS')</td>
                    </tr>
                    <tr>
                        <td colspan="2"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.BN_COMD_OBSN')</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            0.00</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($totalBnComdWt) ? Helper::numberFormat($totalBnComdWt) : 0 !!}</td>
                    </tr>
                    <tr>
                        <td colspan="2"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.DY_COMDT_OBSN')</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            0.00</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($totalBnComdWt) ? Helper::numberFormat($totalDyComdtWt) : 0 !!}</td>
                    </tr>
                    <tr>
                        <td colspan="2"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.COMDT_OBSN')</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            0.00</td>
                        <td class="text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($totalBnComdWt) ? Helper::numberFormat($totalComdtWt) : 0 !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right bold"
                            style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">
                            @lang('label.GRAND_TOTAL')</td>
                        <td class="bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {{ Helper::numberformat($totalParMksWtArr['grand_total_mark']) }}
                        </td>
                        <td class="bold text-right"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {{ Helper::numberformat($totalParMksWtArr['grand_total_wt']) }}
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table>
            <tr>
                <td colspan="2" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '' .
                        Auth::user()->full_name }}
                </td>
                <td></td>
                <td></td>
                <td class="no-border text-right" rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                    @lang('label.SWAPNOLOKE')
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
