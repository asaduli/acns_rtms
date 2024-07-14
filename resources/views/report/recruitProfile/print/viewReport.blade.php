{{--  print & pdf view start --}}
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
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.RECRUIT_PROFILE')</p>
        </div>
        <div class="report-title"></div>
        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center">
                    <th colspan="6" class="text-center bold">@lang('label.PERSONAL_PROFILE')</th>
                </tr>
                <tr class="text-center">
                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    <th class="text-center vcenter">@lang('label.NAME')</th>
                    <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                    {{-- <th class="text-center vcenter">@lang('label.RECRUIT_TRADE')</th> --}}
                    <th class="text-center vcenter">@lang('label.TRADE')</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center vcenter">
                        <?php
                        $fileName = !empty($recruitInfo->photo) ? '/public/uploads/recruit/' . $recruitInfo->photo : '/public/img/unknown.png';
                        ?>
                        @if (Request::get('view') == 'pdf')
                            <img width="50" height="60" src="{{ base_path() . $fileName }}"
                                alt="{{ $recruitInfo->full_name }}" />
                        @else
                            <img width="50" height="60" src="{{ URL::to('/') . $fileName }}"
                                alt="{{ $recruitInfo->full_name }}" />
                        @endif
                    </td>
                    <td class="text-center vcenter">{{ $recruitInfo->army_no }}</td>
                    <td class="text-center vcenter">{{ $recruitInfo->recruit_no }}</td>
                    <td class="text-center vcenter">{{ $recruitInfo->full_name }}</td>
                    <td class="text-center vcenter">{{ $recruitInfo->arms_service_code }}</td>
                    {{-- <td class="vcenter text-center">{!! !empty($tradeArr[$recruitInfo->recruit_trade]) ? $tradeArr[$recruitInfo->recruit_trade] : '' !!} </td> --}}
                    <td class="text-center vcenter">{!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                        ? $allotedTradeArr[$recruitInfo->trade_id]
                        : __('label.NOT_ASSIGNED_TRADE') !!}</td>


                </tr>
            </tbody>
        </table>
        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center">
                    <th colspan="5" class="text-center bold">@lang('label.COURSE_RESULT') (@lang('label.TERM_WISE'))</th>
                </tr>
                <tr class="text-center">
                    <th class="text-center vcenter">@lang('label.TERM')</th>
                    <th class="text-center vcenter">@lang('label.PLATOON')</th>
                    <th class="text-center vcenter">@lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})</span>
                    </th>
                    <th class="text-center vcenter">@lang('label.WT')
                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                    </th>
                    <th class="text-center vcenter">@lang('label.PARCENTAGE')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($markList))
                    @foreach ($markList as $termId => $mark)
                        <?php
                        $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <tr>
                            <td class="vcenter text-center">{!! $termList[$termId] ?? null !!}</td>
                            <td class="vcenter text-center">{!! $platoonList[$request->recruit_id] ?? null !!}</td>
                            <td class="vcenter text-center">{!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                            <td class="vcenter text-center">{!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                            <td class="vcenter text-center">{!! $percentage ?? null !!}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-default">
                        <?php
                        $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($totalMark['total_weight']) ? $totalMark['total_weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <td class="vcenter text-right" colspan="2"><strong>@lang('label.TOTAL')</strong></td>
                        <td class="vcenter text-center"><strong>{!! isset($totalMark['total_mark']) ? Helper::numberFormat($totalMark['total_mark']) : null !!}</strong></td>
                        <td class="vcenter text-center"><strong>{!! isset($totalMark['total_weight']) ? Helper::numberFormat($totalMark['total_weight']) : null !!}</strong></td>
                        <td class="vcenter text-center"><strong>{!! $totalPercentage ?? null !!}</strong></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="vcenter">@lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
            <thead>
                <?php
                $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0);
                $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) + (isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
                ?>
                <tr class="text-center">
                    <th colspan="9" class="text-center bold">@lang('label.AGGREGATED_PROFILE')</th>
                </tr>
                <tr>
                    <th class="text-center vcenter" colspan="2">@lang('label.EVENT_TOTAL')</th>

                    <th class=" vcenter text-center" rowspan="2">@lang('label.ALL_INSTR_ASSESSMENT')
                        <span>
                            ({!! Helper::numberFormat($totalAllInstrAssessmentWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')
                        <span>
                            ({!! Helper::numberFormat($totalMutualAssessmentWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.BN_COMD_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalBnComdWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.DY_COMDT_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalDyComdtWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.COMDT_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalComdtWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.ADDL_WT')

                    </th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.G_TOTAL')
                        <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                    </th>
                </tr>
                <tr>
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! !empty($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                    </th>

                </tr>
            </thead>
            <tbody>
                @if (!empty($markData))
                    <tr class="bg-default">
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['achieved_event_mark']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['achieved_event_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['all_instr_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['mutual_assmt_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['bn_comd_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['dy_comdt_weight']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['comdt_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['addl_wt']) !!}</td>
                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['total_weight']) !!}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="20" class="vcenter text-center">@lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif

            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                    ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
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
                <?php
                $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0);
                $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
                ?>
                <tr>
                    <th colspan="6" style="text-align:center;font-size:12px;font-weight:bold;">@lang('label.PERSONAL_PROFILE')
                    </th>
                </tr>

                <tr>
                    <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.PHOTO')</th>
                    <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.CHEST_NO')</th>
                    <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.RECRUIT_NO')</th>
                    <th
                        style="border:1px solid #000;border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.NAME')</th>
                    <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.ARMS') @lang('label.AND') @lang('label.SERVICE')</th>
                    {{-- <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.RECRUIT_TRADE')</th> --}}
                    <th style="border:1px solid #000;text-align : center; vertical-align: middle;font-weight:bold;">
                        @lang('label.ALLOCATE_TRADE')</th>

                </tr>

            </thead>
            <tbody>
                <tr>
                    <td class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                            <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                width="50" height="60" src="public/uploads/recruit/{{ $target['photo'] }}"
                                alt="{!! $target->name ?? '' !!}">
                        @else
                            <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                width="50" height="60" src="public/img/unknown.png"
                                alt="{!! $target->name ?? '' !!}">
                        @endif

                    </td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->army_no }}</td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->recruit_no }}</td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->full_name }}</td>
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {{ $recruitInfo->arms_service_code }}</td>
                    {{-- <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($tradeArr[$recruitInfo->recruit_trade]) ? $tradeArr[$recruitInfo->recruit_trade] : '' !!} </td> --}}
                    <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                            ? $allotedTradeArr[$recruitInfo->trade_id]
                            : __('label.NOT_ASSIGNED_TRADE') !!}</td>


                </tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <tr class="text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                    <th colspan="5" class="text-center bold" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.COURSE_RESULT') (@lang('label.TERM_WISE'))</th>
                </tr>
                <tr class="text-center">
                    <th class="text-center vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.TERM')</th>
                    <th class="text-center vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.PLATOON')</th>
                    <th class="text-center vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.MKS')
                        <span>({!! isset($headerMksWtTotalArr['total_weight'])
                            ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                            : null !!})</span>
                    </th>
                    <th class="text-center vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.WT')
                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                    </th>
                    <th class="text-center vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.PARCENTAGE')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($markList))
                    @foreach ($markList as $termId => $mark)
                        <?php
                        $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <tr>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{!! $termList[$termId] ?? null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{!! $platoonList[$request->recruit_id] ?? null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                            <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{!! $percentage ?? null !!}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-default">
                        <?php
                        $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($totalMark['total_weight']) ? $totalMark['total_weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                        ?>
                        <td class="vcenter text-right" colspan="2" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"><strong>@lang('label.TOTAL')</strong></td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"><strong>{!! isset($totalMark['total_mark']) ? Helper::numberFormat($totalMark['total_mark']) : null !!}</strong></td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"><strong>{!! isset($totalMark['total_weight']) ? Helper::numberFormat($totalMark['total_weight']) : null !!}</strong></td>
                        <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"><strong>{!! $totalPercentage ?? null !!}</strong></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="vcenter" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">@lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head-fixer-color">
            <thead>
                <?php
                $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0);
                $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) + (isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
                ?>
                <tr class="text-center"
                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                    <th colspan="9" class="text-center bold"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.AGGREGATED_PROFILE')</th>
                </tr>
                <tr>
                    <th class="text-center vcenter" colspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.EVENT_TOTAL')</th>

                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.ALL_INSTR_ASSESSMENT')
                        <span>
                            ({!! Helper::numberFormat($totalAllInstrAssessmentWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.MUTUAL_ASSESSMENT')
                        <span>
                            ({!! Helper::numberFormat($totalMutualAssessmentWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.BN_COMD_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalBnComdWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.DY_COMDT_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalDyComdtWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.COMDT_OBSN')
                        <span>
                            ({!! Helper::numberFormat($totalComdtWt) ?? null !!})
                        </span>
                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.ADDL_WT')

                    </th>
                    <th class=" vcenter text-center" rowspan="2"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.G_TOTAL')
                        <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                    </th>
                </tr>
                <tr>
                    <th class="vcenter text-right"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.MKS')
                        <span>({!! !empty($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
                    </th>
                    <th class="vcenter text-right"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.WT')
                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                    </th>

                </tr>
            </thead>
            <tbody>
                @if (!empty($markData))
                    <tr class="bg-default">
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['achieved_event_mark']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['achieved_event_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['all_instr_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['mutual_assmt_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['bn_comd_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['dy_comdt_weight']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['comdt_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['addl_wt']) !!}</td>
                        <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! Helper::numberFormat($markData['total_weight']) !!}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="20" class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.RESULT_NOT_AVAILABLE')</td>
                    </tr>
                @endif

            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td style=" text-align : left; display: inline-block; vertical-align: middle;" colspan="4">
                    @lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                    ' .
                        Auth::user()->full_name }}
                </td>
                <td colspan="5" style=" text-align : right; display: inline-block; vertical-align: middle;">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')  &nbsp;  <b>@lang('label.SWAPNOLOKE')</b></td>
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
