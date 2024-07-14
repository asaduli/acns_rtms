
    <html>

    <head>
        {{-- <title>@lang('label.RTMS_TITLE')</title> --}}
    </head>

    <body>

    @php
        ini_set('memory_limit', '100000M');
        ini_set('max_execution_time', 180);
    @endphp
        <table>
            <thead>
                <tr>
                    <th colspan="13" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                        @lang('label.COURSE_DETAILS_RESULT')
                    </th>
                </tr>
                <tr>

                </tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="13" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                        <span>@lang('label.COMPANY'): {{ !empty(request()->company_id)?$companyList[request()->company_id]:__('label.ALL') }}</span>

                    </th>
                </tr>
                <tr></tr>
                <tr></tr>
                <tr>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.SL_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.PHOTO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.CHEST_NO')</th>    
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.RECRUIT_NO')</th>               
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.NAME')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.COMPANY')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.TRADE')</th>
                    <!-- show subject -->
                    @if (!empty($eventList))<!-- check eventList -->
                        @foreach ($eventList as $subjectId => $values)
                            <!-- foreach eventList -->
                            <?php
                            $totalEvent = (isset($totalEventList[$subjectId]) ? $totalEventList[$subjectId] : 0) * 2;
                            $subjectColspan = (isset($countEventList[$subjectId]) ? $countEventList[$subjectId] : 0) + (isset($countParticularList[$subjectId]) ? $countParticularList[$subjectId] : 0);
                            ?>
                            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                colspan="{{ $subjectColspan * 2 + $totalEvent }}">
                                {{ $subjectList[$subjectId] ?? null }}
                            </th>
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    <!-- check eventList -->
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" colspan="2" rowspan="3">@lang('label.EVENT_TOTAL')</th>
                    {{-- check Instructor List --}}
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        colspan="{{ count($instructorList) + 2 }}">@lang('label.CHARACTER_ASSESSMENT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        colspan="4">@lang('label.OBSN_MKS')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.BONUS')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.PENALTY')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.ADDL_WT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.TERM_1_TOTAL')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.TERM_2_TOTAL')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.TOTAL_TERM_WT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.PARCENTAGE')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.POSITION')</th>
                </tr>
                <!-- show event -->
                <tr>
                    @if (!empty($eventList))<!-- check eventList -->
                        @foreach ($eventList as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                <?php
                                if ($event['particular'] == '0') {
                                    //event mks/wt colspan
                                    $eventColspan = 2;
                                } else {
                                    //particular mks/wt colspan
                                    $eventColspan = isset($particularData[$subjectId][$eventId]) ? (count($particularData[$subjectId][$eventId]) + 1) * 2 : '';
                                }
                                ?>
                                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                    rowspan="{{ $event['particular'] == '0' ? 2 : 1 }}"
                                    colspan="{{ $eventColspan }}">
                                    {{ $event['event_name'] ?? null }}
                                </th>
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    <!-- check eventList -->
                    @foreach ($instructorList as $instructor)
                        <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">{{ $instructor }}</th>
                    @endforeach
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.TOTAL')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.BN_COMD_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.DY_COMDT_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.COMDT_OBSN')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.TOTAL')</th>
                </tr>
                <!-- show particular -->
                <tr>
                    @if (!empty($eventList))<!-- check eventList -->
                        @foreach ($eventList as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                @if (isset($particularData[$subjectId][$eventId]))
                                    <!-- check particular Data -->
                                    @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                        <!-- foreach particular Data -->
                                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                            colspan="2">
                                            {{ $particularList[$subjectId . '_' . $eventId . '_' . $particularId] ?? null }}
                                        </th>
                                    @endforeach
                                    <!-- foreach particular Data -->
                                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                        colspan="2">@lang('label.TOTAL')</th>
                                @endif
                                <!-- end check particular Data -->
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    <!-- check eventList -->
                </tr>
                <!-- show event and particular mark/wt-->
                <tr>
                    @if (!empty($eventList))<!-- check eventList -->
                        @foreach ($eventList as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                @if (isset($particularData[$subjectId][$eventId]))
                                    <!-- check particular Data -->
                                    @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                        <!-- foreach particular Data -->
                                        <!-- show particular mark/wt -->
                                        <th
                                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                            @lang('label.MKS') <span>({{ Helper::numberformat($val['mark']) ?? 0 }})</span></th>
                                        <th
                                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                            @lang('label.WT') <span>({{ Helper::numberformat($val['weight']) ?? 0 }})</span></th>
                                    @endforeach
                                    <!-- foreach particular Data -->
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.MKS')<span>({{ isset($totalParticular[$subjectId][$eventId]['total_particular_mark']) ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_mark']) : null }})</span>
                                    </th>
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.WT')<span>({{ isset($totalParticular[$subjectId][$eventId]['total_particular_weight']) ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_weight']) : null }})</span>
                                    </th>
                                @else
                                    <!-- show event mark/wt -->
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.MKS')
                                        <span>({{ $eventData[$subjectId][$eventId]['mark'] ?? 0 }})</span></th>
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.WT')
                                        <span>({{ $eventData[$subjectId][$eventId]['weight'] ?? 0 }})</span></th>
                                @endif
                                <!-- end check particular Data -->
                                <!-- oic observation mark and weight header-->
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    <!-- check eventList -->
                    {{-- event total mks & wt --}}
                    <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.MKS') <span>({!! !empty($eventTotalMks)?Helper::numberFormat($eventTotalMks):null!!})</span>
                    </th>
                    <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!! $eventTotalWt ?? null !!})</span>
                    </th>
                    {{-- event total mks & wt --}}
                  {{-- intructors wt --}}
                    @foreach($instructorList as $roleId=>$roleName)
                    <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!isset( $instructorAssessmentInfo[$roleId]) ? Helper::numberFormat( $instructorAssessmentInfo[$roleId]) : 0 !!})</span></th>
                    @endforeach
                  {{-- end: instructor wt --}}

                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!isset($totalMutualAssessmentWt) ? Helper::numberFormat($totalMutualAssessmentWt) : 0 !!})</span></th>
                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!! isset($afterCharacterAssmtWt) ? Helper::numberFormat($afterCharacterAssmtWt) : 0  ?? 0 !!})</span></th>
                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!  isset($totalBnComdWt) ? Helper::numberFormat($totalBnComdWt) : 0  !!})</span></th>
                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!  isset($totalDyComdtWt) ? Helper::numberFormat($totalDyComdtWt) : 0  !!})</span></th>
                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!! isset($totalComdtWt) ? Helper::numberFormat($totalComdtWt) : 0 !!})</span></th>
                  <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!isset($afterObsnWt) ? Helper::numberFormat($afterObsnWt) :0 !!})</span></th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <?php
                        $totalWt = Helper::numberFormat($target['total_weight']);
                        $grandTotalWeight = Helper::numberFormat($afterObsnWt);

                        if (!empty($afterObsnWt) && !empty($target['total_weight'])) {
                            $percentage = Helper::numberFormat(($totalWt * 100) / $grandTotalWeight);
                        } else {
                            $percentage = Helper::numberFormat(0);
                        }
                        ?>
                        <tr>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{ ++$sl }}</td>
                            <td
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60"
                                        src="public/uploads/recruit/{{ $target['photo'] }}"
                                        alt="{{ $target->name ?? '' }}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60" src="public/img/unknown.png"
                                        alt="{{ $target->name ?? '' }}">
                                @endif
                            </td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{ $target['chest_no'] }}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{$target['recruit_no'] }}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{ $target['name'] }}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{ $companyList [$target['company_id']]  }}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {{ !empty($target['trade']) ? $target['trade'] :__('label.NOT_ASSIGNED_YET') }}</td>    
                            <!-- show mark-->
                            @if (!empty($eventList))
                                <!-- check eventList -->
                                @foreach ($eventList as $subjectId => $values)
                                    <!-- foreach eventList -->
                                    @foreach ($values as $eventId => $event)
                                        <!-- foreach values -->
                                        @if (isset($particularData[$subjectId][$eventId]))
                                            <!-- check particular Data -->
                                            <!-- show particular mark -->
                                            @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                <!-- foreach particular Data -->
                                                <td
                                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                    {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark']) : '--' }}
                                                </td>
                                                <td
                                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                    {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight']) : '--' }}
                                                </td>
                                            @endforeach
                                        @else
                                            <!-- show event mark -->
                                            <td
                                                style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark']) : '--' }}
                                            </td>
                                            <td
                                                style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight']) : '--' }}
                                            </td>
                                        @endif
                                        <!-- end check particular Data -->
                                        <!-- show only particular total, event total not showing-->
                                        @if ($event['particular'] == '1')
                                            <!-- check particular-->
                                            <td
                                                style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark']) ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark']) : '--' }}
                                            </td>
                                            <td
                                                style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight']) ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight']) : '--' }}
                                            </td>
                                        @endif
                                        <!-- check particular-->
                                    @endforeach
                                    <!-- end foreach values -->
                                @endforeach
                                <!-- end foreach eventList -->
                            @endif
                            <!-- check eventList -->
                            <!-- show mark-->
                             {{-- show achieved total event mark & wt --}}
                             <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['total_event_mark']) ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark']) : '--' !!}</td>
                             <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['total_event_wt']) ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt']) : '--' !!}</td>
                               {{-- end show achieved total event mark & wt  --}}
                               @foreach ($instructorList as $roleId=>$roleName)
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($instrWtArr[$roleId][$recruitId]['termTotalWeight'])  ? Helper::numberFormat($instrWtArr[$roleId][$recruitId]['termTotalWeight']): '--' !!}</td>                    
                                @endforeach
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['mutual_assmt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['total_character_assmt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['bn_comd_wt']) ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['dy_comdt_weight']) ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['obsn_total_wt']) ? Helper::numberFormat($targetArr[$recruitId]['obsn_total_wt']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['bonus_weight']) ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($targetArr[$recruitId]['penalty_weight']) ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {{  !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{!! !empty($target['term1_total_weight']) ? Helper::numberFormat($target['term1_total_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{!! !empty($target['term2_total_weight']) ? Helper::numberFormat($target['term2_total_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{!! !empty($percentage) && $percentage != 0.00 ? $percentage : '--' !!}</td>
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{!! $target['position'] !!}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="14">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->
            </tbody>
        </table>

        <table>
            <tr>
                <td colspan="6" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                                                                                                                                                                                                                                                                                                                                                        ' .
                        Auth::user()->full_name }}
                </td>

                <td style="text-align : right;  vertical-align: middle; " colspan="6" rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>

</body>

</html>
