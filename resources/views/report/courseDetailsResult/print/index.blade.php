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
                    <span>@lang('label.BATTERY'):
                        {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span>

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
                    rowspan="4">@lang('label.ARMY_NO')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.RECRUIT_NO')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.NAME')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.BATTERY')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.TRADE')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.SQUAD')</th>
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
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2" rowspan="3">@lang('label.EVENT_TOTAL')</th>
                @if (!empty($characterAssessmentList))
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        colspan="{{ count($characterAssessmentList) * 2 + 2 }}" rowspan="2">
                        @lang('label.CHARACTER_ASSESSMENT')
                    </th>
                @endif
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="8" rowspan="2">@lang('label.OBSERVATION_MARKS')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2" rowspan="3">@lang('label.GRAND_TOTAL')
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="3" rowspan="3">@lang('label.POSITION')
                </th>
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
                                rowspan="{{ $event['particular'] == '0' ? 2 : 1 }}" colspan="{{ $eventColspan }}">
                                {{ $event['event_name'] ?? null }}
                            </th>
                        @endforeach
                        <!-- end foreach values -->
                    @endforeach
                    <!-- end foreach eventList -->
                @endif
                <!-- check eventList -->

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

                <!-- show characterAssessment list -->
                @if (!empty($characterAssessmentList))
                    @foreach ($characterAssessmentList as $name)
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                            colspan="2">{{ $name }}</th>
                    @endforeach
                @endif
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.TOTAL')</th>

                {{-- obsn list --}}
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.RECTOIC_OBSN')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.SI_OBSN')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.CI_OBSN')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.TOTAL')</th>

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
                                        @lang('label.MKS') <span>({{ Helper::numberformat($val['mark']) ?? 0 }})</span>
                                    </th>
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.WT')
                                        <span>({{ Helper::numberformat($val['weight']) ?? 0 }})</span>
                                    </th>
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
                                    <span>({!! isset($eventData[$subjectId][$eventId]['mark'])
                                        ? Helper::numberFormat($eventData[$subjectId][$eventId]['mark'])
                                        : 0 !!})</span>
                                </th>
                                <th
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                    @lang('label.WT')
                                    <span>({!! isset($eventData[$subjectId][$eventId]['weight'])
                                        ? Helper::numberFormat($eventData[$subjectId][$eventId]['weight'])
                                        : 0 !!})</span>
                                </th>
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
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS') <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span>({!! !empty($eventTotalWt) ? Helper::numberFormat($eventTotalWt) : null !!})</span>
                </th>
                {{-- event total mks & wt --}}


                {{-- characterAssessment start --}}
                @if (!empty($characterAssessmentList))
                    @if (!empty($characterAssessmentWeightMarkRange))
                        @foreach ($characterAssessmentWeightMarkRange as $data)
                            <th
                                style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                @lang('label.MKS')
                                <span>({{ !empty($data['mark']) ? Helper::numberFormat($data['mark']) : 0 }})</span>
                            </th>

                            <th
                                style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                @lang('label.WT')
                                <span>({{ !empty($data['weight']) ? Helper::numberFormat($data['weight']) : 0 }})</span>
                            </th>
                        @endforeach
                    @endif
                @endif

                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                </th>

                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                </th>
                {{-- characterAssessment end --}}


                <?php

                //grand total wt and mks range calculation here
                $grandTotalMksRange = $grandTotalWtRange = $obsnTotalMksRange = $obsnTotalWtRange = 0;

                $obsnTotalMksRange = (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) + (isset($ciObservationWtDisInfo['mark']) ? $ciObservationWtDisInfo['mark'] : 0);

                $obsnTotalWtRange = (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) + (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) + (isset($ciObservationWtDisInfo['weight']) ? $ciObservationWtDisInfo['weight'] : 0);

                $grandTotalMksRange = (!empty($eventTotalMks) ? $eventTotalMks : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + $obsnTotalMksRange;

                $grandTotalWtRange = (!empty($eventTotalWt) ? $eventTotalWt : 0) + (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) + $obsnTotalWtRange;
                ?>


                {{-- Obsn mks and wt range --}}
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({!! isset($rectOicObservationWtDisInfo['mark'])
                        ? Helper::numberFormat($rectOicObservationWtDisInfo['mark'])
                        : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({!! isset($rectOicObservationWtDisInfo['weight'])
                        ? Helper::numberFormat($rectOicObservationWtDisInfo['weight'])
                        : null !!})</span>
                </th>


                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({!! isset($siObservationWtDisInfo['mark']) ? Helper::numberFormat($siObservationWtDisInfo['mark']) : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({!! isset($siObservationWtDisInfo['weight']) ? Helper::numberFormat($siObservationWtDisInfo['weight']) : null !!})</span>
                </th>



                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({!! isset($ciObservationWtDisInfo['mark']) ? Helper::numberFormat($ciObservationWtDisInfo['mark']) : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({!! isset($ciObservationWtDisInfo['weight']) ? Helper::numberFormat($ciObservationWtDisInfo['weight']) : null !!})</span>
                </th>


                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                </th>



                {{-- geand total mks & wt range --}}
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS')
                    <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT')
                    <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                </th>
                {{-- geand total mks & wt range --}}

                {{-- position title --}}
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.SQUAD')
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.BATTERY')
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.OVERALL')
                </th>
                {{-- position title --}}
            </tr>
        </thead>
        <tbody>
            @if (!empty($targetArr))
                <?php $sl = 0; ?>
                @foreach ($targetArr as $recruitId => $target)
                    <tr>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ ++$sl }}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                    width="50" height="60" src="public/uploads/recruit/{{ $target['photo'] }}"
                                    alt="{{ $target->name ?? '' }}">
                            @else
                                <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                    width="50" height="60" src="public/img/unknown.png"
                                    alt="{{ $target->name ?? '' }}">
                            @endif
                        </td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ $target['army_no'] }}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ $target['recruit_no'] }}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ $target['name'] }}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ $batteryList[$target['battery_id']] }}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') }}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {{ isset($squadList[$target['squad_id']]) ? $squadList[$target['squad_id']] : '' }}</td>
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
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                : '--' !!}</td>
                        <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                : '--' !!}</td>
                        {{-- end show achieved total event mark & wt  --}}

                        {{-- characterAssmt start --}}
                        @if (!empty($characterAssessmentList))
                            @foreach ($characterAssessmentList as $characId => $name)
                                <td
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                    {!! isset($characterAssessmentDataArr['mark'][$characId][$recruitId])
                                        ? Helper::numberFormat($characterAssessmentDataArr['mark'][$characId][$recruitId])
                                        : '--' !!}</td>

                                <td
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                    {!! isset($characterAssessmentDataArr['weight'][$characId][$recruitId])
                                        ? Helper::numberFormat($characterAssessmentDataArr['weight'][$characId][$recruitId])
                                        : '--' !!}</td>
                            @endforeach
                        @endif

                        {{-- total character assessment mark & wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($targetArr[$recruitId]['total_character_assess_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_mark'])
                                : 0 !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($targetArr[$recruitId]['total_character_assess_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_weight'])
                                : 0 !!}</td>
                        {{-- end total character assessment mark & wt --}}




                        {{-- RectOic Obsn recruit mark --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($rectOicObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['mark'][$recruitId]) : '--' }}
                        </td>

                        {{-- RectOic Obsn recruit wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($rectOicObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['weight'][$recruitId]) : '--' }}
                        </td>

                        {{-- Si Obsn recruit mark --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($siObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['mark'][$recruitId]) : '--' }}
                        </td>

                        {{-- Si Obsn recruit wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($siObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['weight'][$recruitId]) : '--' }}
                        </td>

                        {{-- Ci Obsn recruit mark --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($ciObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['mark'][$recruitId]) : '--' }}
                        </td>

                        {{-- Ci Obsn recruit wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ isset($ciObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['weight'][$recruitId]) : '--' }}
                        </td>

                        {{-- total obsn mark & wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($targetArr[$recruitId]['total_obsn_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_mark'])
                                : 0 !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($targetArr[$recruitId]['total_obsn_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_weight'])
                                : 0 !!}</td>
                        {{-- end total obsn mark & wt --}}

                        {{-- grand total mark & wt --}}
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($targetArr[$recruitId]['total_mark']) ? Helper::numberFormat($targetArr[$recruitId]['total_mark']) : 0 !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            <span class="tooltips" title="{!! isset($targetArr[$recruitId]['total_weight']) ? $targetArr[$recruitId]['total_weight'] : 0 !!}">
                                {!! isset($targetArr[$recruitId]['total_weight'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['total_weight'])
                                    : 0 !!}
                            </span>
                        </td>
                        {{-- end grand total mark & wt --}}

                        {{-- position --}}

                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($target['squad_position']) ? $target['squad_position'] : '--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($target['battery_position']) ? $target['battery_position'] : '--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {!! isset($target['position']) ? $target['position'] : '--' !!}</td>

                    </tr>
                @endforeach
                <!-- end foreach targetArr -->
            @else
                <tr>
                    <td colspan="88">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
                @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
                <b>@lang('label.SWAPNOLOKE')</b>
            </td>
        </tr>
    </table>

</body>

</html>
