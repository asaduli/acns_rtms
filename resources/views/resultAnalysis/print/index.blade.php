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
                <img src="{!! base_path() !!}/public/img/logo_small.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.RESULT_ANALYSIS')</p>
        </div>
        <div class="report-title"></div>
        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
            <thead>
                <tr>
                    <th class="vcenter" rowspan="4">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter" rowspan="4">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter" rowspan="4">@lang('label.RECRUIT_NO')</th>
                    <th class=" vcenter" rowspan="4">@lang('label.NAME')</th>
                    <th class="text-center vcenter" rowspan="4">@lang('label.ARMS_SVC')</th>
                    <th class="text-center vcenter" rowspan="4">@lang('label.TRADE')</th>
                    <th class=" vcenter text-center" rowspan="4">@lang('label.PLATOON')</th>
                    <!-- show subject -->
                    @if (!empty($eventList2))
                        <!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
                            <!-- foreach eventList -->
                            <?php
                            $totalEvent = (isset($totalEventList[$subjectId]) ? $totalEventList[$subjectId] : 0) * 2;
                            $subjectColspan = (isset($countEventList[$subjectId]) ? $countEventList[$subjectId] : 0) + (isset($countParticularList[$subjectId]) ? $countParticularList[$subjectId] : 0);
                            ?>
                            <th class="text-center vcenter" colspan="{!! $subjectColspan * 2 + $totalEvent !!}">
                                {!! $subjectList[$subjectId] ?? null !!}
                            </th>
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif

                    <th class=" vcenter text-center" colspan="2" rowspan="3">@lang('label.EVENT_TOTAL')
                    </th>
                    <!-- check eventList -->
                    <th class=" vcenter text-center" colspan="{{ count($instructorList) + 2 }}">
                        @lang('label.CHARACTER_ASSESSMENT')
                    </th>

                    <th class=" vcenter text-center" rowspan="3">@lang('label.BN_COMD_OBSN')</th>
                    <th class=" vcenter text-center" rowspan="3">@lang('label.DY_COMDT_OBSN')</th>
                    <th class=" vcenter text-center" rowspan="3">@lang('label.COMDT_OBSN')</th>
                    <th class=" vcenter text-center" rowspan="3">@lang('label.TOTAL')</th>
                    <th class=" vcenter text-center" rowspan="4">@lang('label.BONUS')</th>
                    <th class=" vcenter text-center" rowspan="4">@lang('label.PENALTY')</th>
                    <th class=" vcenter text-center" rowspan="4">@lang('label.ADDL_WT')</th>
                    <th class=" vcenter text-center" rowspan="3" colspan="2">@lang('label.G_TOTAL')
                    </th>
                    <th class="vcenter text-center" rowspan="5">@lang('label.PARCENTAGE')</th>
                    <th class="vcenter text-center" rowspan="5">@lang('label.POSITION')</th>
                </tr>
                <!-- show event -->
                <tr>
                    @if (!empty($eventList2))
                        <!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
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
                                <th class="text-center vcenter" rowspan="{!! $event['particular'] == '0' ? 2 : '' !!}"
                                    colspan="{!! $eventColspan !!}">
                                    {!! $event['event_name'] ?? null !!}
                                </th>
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    <!-- check eventList -->

                    @if (!empty($instructorList))
                        @foreach ($instructorList as $instructor)
                            <th class=" vcenter text-center" rowspan="2">{{ $instructor }}</th>
                        @endforeach
                    @endif

                    <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')</th>
                    <th class=" vcenter text-center" rowspan="2">@lang('label.TOTAL')</th>
                </tr>
                <!-- show particular -->
                <tr>
                    @if (!empty($eventList2))
                        <!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                @if (isset($particularData[$subjectId][$eventId]))
                                    <!-- check particular Data -->
                                    @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                        <!-- foreach particular Data -->
                                        <th class="text-center vcenter" colspan="2">
                                            {!! $particularList[$subjectId . '_' . $eventId . '_' . $particularId] ?? null !!}</th>
                                    @endforeach
                                    <!-- foreach particular Data -->
                                    <th class="text-center vcenter" colspan="2">@lang('label.TOTAL')
                                    </th>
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
                    @if (!empty($eventList2))
                        <!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                @if (isset($particularData[$subjectId][$eventId]))
                                    <!-- check particular Data -->
                                    @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                        <!-- foreach particular Data -->
                                        <!-- show particular mark/wt -->
                                        <th class="vcenter text-center">@lang('label.MKS')
                                            <span>
                                                ({!! $val['mark'] ?? 0 !!})
                                            </span>
                                        </th>
                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>
                                                ({!! $val['weight'] ?? 0 !!})
                                            </span>
                                        </th>
                                    @endforeach
                                    <!-- foreach particular Data -->
                                    <th class="vcenter text-center">@lang('label.MKS')
                                        <span>
                                            ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                : null !!})
                                        </span>
                                    </th>
                                    <th class="vcenter text-center">@lang('label.WT')
                                        <span>
                                            ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                : null !!})
                                        </span>
                                    </th>
                                @else
                                    <!-- show event mark/wt -->
                                    <th class="vcenter text-center">@lang('label.MKS')
                                        <span>
                                            ({!! $eventData[$subjectId][$eventId]['mark'] ?? 0 !!})
                                        </span>
                                    </th>
                                    <th class="vcenter text-center">@lang('label.WT')
                                        <span>
                                            ({!! $eventData[$subjectId][$eventId]['weight'] ?? 0 !!})
                                        </span>
                                    </th>
                                @endif
                                <!-- end check particular Data -->
                                <!-- oic observation mark and weight header-->
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    {{-- event total mks & wt --}}
                    <th class="vcenter text-right">@lang('label.MKS')
                        <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : 0 !!})</span>
                    </th>
                    <th class="vcenter text-right">@lang('label.WT')
                        <span>({!! !empty($eventTotalWt) ? Helper::numberFormat($eventTotalWt) : 0 !!})</span>
                    </th>
                    {{-- event total mks & wt --}}
                    <!-- check eventList -->
                    @if (!empty($instructorAssessmentInfo))
                        @foreach ($instructorAssessmentInfo as $instructor)
                            <?php
                            // $instructorTotalWt += $instructorWt[$instructor->instructor_id] ?? 0;
                            ?>
                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id="instructorWt-"{{ $instructor->instructor_id }}>({{ $instructorWt[$instructor->instructor_id] ?? 0 }})</span>
                            </th>
                        @endforeach
                    @endif

                    <?php
                    //calculation grand total mks and wt
                    // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                    $afterCharacterAssmtTotal = (isset($grandTotalWt) ? $grandTotalWt : 0) + $instructorAssessmentInfo->sum() + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                    $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                    $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                    $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                    ?>

                    <th class="vcenter text-center">@lang('label.WT') <span
                            id="muaWt">({!! !empty($mutualAssessmentInfo) ? Helper::numberFormat($mutualAssessmentInfo->weight) : 0 !!})</span></th>
                    <th class="vcenter text-center">@lang('label.WT')
                        <span>({!! Helper::numberFormat($afterCharacterAssmtTotal) !!})</span>
                    </th>
                    <th class="vcenter text-center">@lang('label.WT') <span
                            id="bnComdObsnWt">({!! !empty($bnComdObservationInfo) ? Helper::numberFormat($bnComdObservationInfo->bn_comd_weight) : 0 !!})</span></th>
                    <th class="vcenter text-center">@lang('label.WT') <span
                            id = "dyComdtObsnWt">({{ !empty($dyComdtObservationInfo) ? Helper::numberFormat($dyComdtObservationInfo->dy_comdt_weight) : 0 }})</span>
                    </th>
                    <th class="vcenter text-center">@lang('label.WT') <span
                            id = "comdtObsnWt">({{ !empty($comdtObservationInfo) ? Helper::numberFormat($comdtObservationInfo->comdt_weight) : 0 }})</span>
                    </th>
                    <th class="vcenter text-center">@lang('label.WT')
                        <span>({!! Helper::numberFormat($gTotalWt) !!})</span>
                    </th>

                    <!-- grand total mark and weight header-->
                    <th class="vcenter text-center">@lang('label.MKS')
                        <span>({!! isset($grandTotalMark) ? Helper::numberFormat($grandTotalMark) : null !!})</span>
                    </th>
                    <th class="vcenter text-center">@lang('label.WT')
                        <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <?php
                        $totalWt = Helper::numberFormat($target['total_weight']);
                        $gTotalWt = Helper::numberFormat($gTotalWt);

                        if (!empty($gTotalWt) && !empty($target['total_weight'])) {
                            $percentage = Helper::numberFormat(($totalWt * 100) / $gTotalWt);
                        } else {
                            $percentage = Helper::numberFormat(0);
                        }
                        ?>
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
                            <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                            <td class="vcenter">{!! $target['name'] !!}</td>
                            <td class="vcenter text-center">{!! $target['arms_service'] !!}</td>
                            <td class="vcenter text-center">{!! $target['trade'] !!}</td>
                            <td class="vcenter text-center">{!! $target['platoon'] !!}</td>
                            <!-- show mark-->
                            @if (!empty($eventList2))
                                <!-- check eventList -->
                                @foreach ($eventList2 as $subjectId => $values)
                                    <!-- foreach eventList -->
                                    @foreach ($values as $eventId => $event)
                                        <!-- foreach values -->
                                        @if (isset($particularData[$subjectId][$eventId]))
                                            <!-- check particular Data -->
                                            <!-- show particular mark -->
                                            @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                <!-- foreach particular Data -->
                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark'])
                                                    : '--' !!}
                                                </td>
                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight'])
                                                    : '--' !!}
                                                </td>
                                            @endforeach
                                        @else
                                            <!-- show event mark -->
                                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark'])
                                                ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark'])
                                                : '--' !!}
                                            </td>
                                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight'])
                                                ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight'])
                                                : '--' !!}
                                            </td>
                                        @endif
                                        <!-- end check particular Data -->
                                        <!-- show only particular total, event total not showing-->
                                        @if ($event['particular'] == '1')
                                            <!-- check particular-->
                                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark'])
                                                ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark'])
                                                : '--' !!}
                                            </td>
                                            <td class="vcenter text-right">{!! isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight'])
                                                ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight'])
                                                : '--' !!}
                                            </td>
                                        @endif
                                        <!-- check particular-->
                                    @endforeach
                                    <!-- end foreach values -->
                                @endforeach
                                <!-- end foreach eventList -->
                            @endif
                            <!-- check eventList -->
                            {{-- show achieved total event mark & wt --}}
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                : null !!}</td>
                            {{-- end show achieved total event mark & wt  --}}
                            <!-- show mark-->

                            @foreach ($instructorList as $roleId=>$roleName )
                             <td class="vcenter text-right"> {!! !empty($instrWtArr[$roleId][$recruitId]) ? Helper::numberFormat($instrWtArr[$roleId][$recruitId]) : null !!}</td>
                             @endforeach   
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['mutual_assmt_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_character_assmt_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bn_comd_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['dy_comdt_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['obsn_total_wt'])
                                ? Helper::numberFormat($targetArr[$recruitId]['obsn_total_wt'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bonus_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight'])
                                : null !!}</td>
                            <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['penalty_weight'])
                                ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight'])
                                : null !!}</td>
                            <td class="vcenter text-right">
                                {{ !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}
                            </td>

                            <td class="vcenter text-right">{!! !empty($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : null !!}</td>
                            <td class="vcenter text-right">{!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : null !!}</td>
                            <td class="vcenter text-right">{!! !empty($percentage) && $percentage != 0.0 ? $percentage : null !!}</td>
                            <td class="vcenter text-center">{!! $target['position'] !!}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="88" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
                        '
                                                                                                                                                                                                        ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border  text-center">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th colspan="11" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                        @lang('label.RESULT_ANALYSIS')</th>
                </tr>
                <tr></tr>
            </thead>
        </table>
        <table>
            <thead>

                <tr>
                    <th colspan="13"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
                        @if (!empty($request->term_id))
                            |
                            <span>@lang('label.TERM'): {{ $termList[$request->term_id] }}</span>
                        @endif
                        @if (!empty($request->company_id))
                            |
                            <span>@lang('label.COMPANY'): {{ $companyList[$request->company_id] }}</span>
                        @endif
                        @if (isset($request->wt_above))
                            |
                            <span>@lang('label.ABOVE'): {{ $request->wt_above }}%</span>
                        @elseif (isset($request->wt_from) || isset($request->wt_to))
                            |
                            <span>@lang('label.FROM'):
                                {{ isset($request->wt_from) ? $request->wt_from . '%' : '--' }}</span>
                            <span>@lang('label.BORDER_TO'):
                                {{ isset($request->wt_to) ? $request->wt_to . '%' : '--' }}</span>
                        @elseif (isset($request->wt_below))
                            |
                            <span>@lang('label.BELOW'): {{ $request->wt_below }}%</span>
                        @endif
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.SL_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.PHOTO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.RECRUIT_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.CHEST_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.TRADE')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="4">@lang('label.NAME')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="4">@lang('label.PLATOON')</th>
                    @if (!empty($eventList2))<!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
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
                    @if (empty($request->subject_id) && empty($request->event_id))
                        <!-- check eventList -->
                        <th class=" vcenter text-center" colspan="2" rowspan="3"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.EVENT_TOTAL')
                        </th>
                        <!-- check eventList -->
                        <th class=" vcenter text-center" colspan="{{ count($instructorList) + 2 }}"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.CHARACTER_ASSESSMENT')
                        </th>

                        <th class=" vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.BN_COMD_OBSN')</th>
                        <th class=" vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.DY_COMDT_OBSN')</th>
                        <th class=" vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.COMDT_OBSN')</th>
                        <th class=" vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.TOTAL')</th>
                        <th class=" vcenter text-center" rowspan="4"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.BONUS')</th>
                        <th class=" vcenter text-center" rowspan="4"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.PENALTY')</th>
                        <th class=" vcenter text-center" rowspan="4"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.ADDL_WT')</th>
                    @endif
                    <th class=" vcenter text-center" rowspan="3"
                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.G_TOTAL')
                    </th>
                    <th class="vcenter text-center" rowspan="4"
                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.PARCENTAGE')</th>
                    <th class="vcenter text-center" rowspan="4"
                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.POSITION')</th>
                </tr>
                <!-- show event -->
                <tr>
                    @if (!empty($eventList2))<!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
                            <!-- foreach eventList -->
                            @foreach ($values as $eventId => $event)
                                <!-- foreach values -->
                                <?php
                                if ($event['particular'] == '0') {
                                    //event mks/wt colspan
                                    $eventColspan = 2;
                                    $eventRowspan = 2;
                                } else {
                                    //particular mks/wt colspan
                                    $eventColspan = isset($particularData[$subjectId][$eventId]) ? (count($particularData[$subjectId][$eventId]) + 1) * 2 : 1;
                                    $eventRowspan = 1;
                                }
                                ?>

                                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                    rowspan="{{ $eventRowspan }}" colspan="{!! $eventColspan !!}">
                                    {{ $event['event_name'] ?? null }}
                                </th>
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif
                    @if (empty($request->subject_id) && empty($request->event_id))
                        <!-- check eventList -->
                        @if (!empty($instructorList))
                            @foreach ($instructorList as $instructor)
                                <th class=" vcenter text-center" rowspan="2"
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                    {{ $instructor }}</th>
                            @endforeach
                        @endif

                        <th class=" vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.MUTUAL_ASSESSMENT')</th>
                        <th class=" vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.TOTAL')</th>
                    @endif
                </tr>
                <!-- show particular -->
                <tr>
                    @if (!empty($eventList2))<!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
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
                    @if (!empty($eventList2))<!-- check eventList -->
                        @foreach ($eventList2 as $subjectId => $values)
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
                                            @lang('label.MKS')
                                            <span>
                                                ({!! $val['mark'] ?? 0 !!})
                                            </span>
                                        </th>
                                        <th
                                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                            @lang('label.WT')
                                            <span>
                                                ({!! $val['weight'] ?? 0 !!})
                                            </span>
                                        </th>
                                    @endforeach
                                    <!-- foreach particular Data -->
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.MKS')
                                        <span>
                                            ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                : null !!})
                                        </span>
                                    </th>
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.WT')
                                        <span>
                                            ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                : null !!})
                                        </span>
                                    </th>
                                @else
                                    <!-- show event mark/wt -->
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.MKS')
                                        <span>
                                            ({!! $eventData[$subjectId][$eventId]['mark'] ?? 0 !!})
                                        </span>
                                    </th>
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                        @lang('label.WT')
                                        <span>
                                            ({!! $eventData[$subjectId][$eventId]['weight'] ?? 0 !!})
                                        </span>
                                    </th>
                                @endif
                                <!-- end check particular Data -->
                                <!-- oic observation mark and weight header-->
                            @endforeach
                            <!-- end foreach values -->
                        @endforeach
                        <!-- end foreach eventList -->
                    @endif


                    <?php
                    //calculation grand total mks and wt
                    // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                    $characterAssmtWtTotal = $instructorAssessmentInfo->sum() + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                    $obervationWt = (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0) + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0) + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                    $afterCharacterAssmtTotal = (isset($eventTotalWt) ? $eventTotalWt : 0) + $instructorAssessmentInfo->sum() + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                    $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                    $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);

                    if (empty($request->subject_id) && empty($request->event_id)) {
                        $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                    } else {
                        $gTotalWt = isset($eventTotalWt) ? $eventTotalWt : 0;
                    }
                    // $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                    ?>
                    @if (empty($request->subject_id) && empty($request->event_id))
                        <!-- check eventList -->
                        {{-- event total mks & wt --}}
                        <th class="vcenter text-right"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.MKS')
                            <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : 0 !!})</span>
                        </th>
                        <th class="vcenter text-right"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT')
                            <span>({!! !empty($eventTotalWt) ? Helper::numberFormat($eventTotalWt) : 0 !!})</span>
                        </th>
                        {{-- event total mks & wt --}}

                        <!-- check eventList -->
                        @if (!empty($instructorAssessmentInfo))
                             {{-- intructors wt --}}
                                @foreach($instructorList as $roleId=>$roleName)
                                <th  style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span>({!!isset( $instructorAssessmentInfo[$roleId]) ? Helper::numberFormat( $instructorAssessmentInfo[$roleId]) : 0 !!})</span></th>
                                @endforeach
                            {{-- end: instructor wt --}}
                        @endif


                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT') <span id="muaWt">({!! !empty($mutualAssessmentInfo) ? Helper::numberFormat($mutualAssessmentInfo->weight) : 0 !!})</span></th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT')
                            <span>({!! Helper::numberFormat($characterAssmtWtTotal) !!})</span>
                        </th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT') <span id="bnComdObsnWt">({!! !empty($bnComdObservationInfo) ? Helper::numberFormat($bnComdObservationInfo->bn_comd_weight) : 0 !!})</span></th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT') <span
                                id = "dyComdtObsnWt">({{ !empty($dyComdtObservationInfo) ? Helper::numberFormat($dyComdtObservationInfo->dy_comdt_weight) : 0 }})</span>
                        </th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT') <span
                                id = "comdtObsnWt">({{ !empty($comdtObservationInfo) ? Helper::numberFormat($comdtObservationInfo->comdt_weight) : 0 }})</span>
                        </th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.WT')
                            <span>({!! Helper::numberFormat($obervationWt) !!})</span>
                        </th>
                    @endif
                    <!-- grand total mark and weight header-->
                    {{-- <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.MKS')
                        <span>({!! isset($grandTotalMark) ? Helper::numberFormat($grandTotalMark) : null !!})</span>
                    </th> --}}
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.WT')
                        <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                    </th>

                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <?php
                        $totalWt = Helper::numberFormat($target['total_weight']);
                        $gTotalWt = Helper::numberFormat($gTotalWt);

                        if (!empty($gTotalWt) && !empty($target['total_weight'])) {
                            $percentage = Helper::numberFormat(($totalWt * 100) / $gTotalWt);
                        } else {
                            $percentage = Helper::numberFormat(0);
                        }
                        ?>
                        <tr>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ ++$sl }}</td>

                            <td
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
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $target['recruit_no'] }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $target['chest_no'] }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $target['trade'] }} </td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $target['name'] }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $target['platoon'] }}</td>
                            <!-- show mark-->
                            @if (!empty($eventList2))
                                <!-- check eventList -->
                                @foreach ($eventList2 as $subjectId => $values)
                                    <!-- foreach eventList -->
                                    @foreach ($values as $eventId => $event)
                                        <!-- foreach values -->
                                        @if (isset($particularData[$subjectId][$eventId]))
                                            <!-- check particular Data -->
                                            <!-- show particular mark -->
                                            @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                <!-- foreach particular Data -->
                                                <td
                                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                    {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark']) : '--' }}
                                                </td>
                                                <td
                                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                    {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight']) : '--' }}
                                                </td>
                                            @endforeach
                                        @else
                                            <!-- show event mark -->
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark']) : '--' }}
                                            </td>
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight']) ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight']) : '--' }}
                                            </td>
                                        @endif
                                        <!-- end check particular Data -->
                                        <!-- show only particular total, event total not showing-->
                                        @if ($event['particular'] == '1')
                                            <!-- check particular-->
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark']) ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark']) : '--' }}
                                            </td>
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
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
                            @if (empty($request->subject_id) && empty($request->event_id))
                                {{-- show achieved total event mark & wt --}}
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                        : null !!}</td>
                                {{-- end show achieved total event mark & wt  --}}

                               {{-- show instructor assessment mks --}}

                                @foreach ($instructorList as $roleId=>$roleName)
                                <td style="border:1px solid #000; text-align : center;  vertical-align: middle;"> {!! !empty($instrWtArr[$roleId][$recruitId]['termTotalWeight'])  ? Helper::numberFormat($instrWtArr[$roleId][$recruitId]['termTotalWeight']): '--' !!}</td>                    
                                @endforeach

                            {{-- end of show instructor assessment mks --}}
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['mutual_assmt_wt'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['total_character_assmt_wt'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['bn_comd_wt'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['dy_comdt_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['only_obsn_total_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['only_obsn_total_weight'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['bonus_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! !empty($targetArr[$recruitId]['penalty_weight'])
                                        ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight'])
                                        : null !!}</td>
                                <td class="vcenter text-right"
                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {{ !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}
                                </td>
                            @endif
                            {{-- <td class="vcenter text-right"
                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {!! !empty($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : null !!}</td> --}}
                            <td class="vcenter text-right"
                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : null !!}</td>
                            <td class="vcenter text-right"
                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {!! !empty($percentage) && $percentage != 0.0 ? $percentage : null !!}</td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {!! $target['position'] !!}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="40"
                            style="border:1px solid #000; text-align : center; vertical-align: middle;">
                            @lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->
            </tbody>
        </table>
        <table>
            <tr>
                <td colspan="4" rowspan="2"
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

                <td style="text-align : right; vertical-align: middle; " colspan="6" rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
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
