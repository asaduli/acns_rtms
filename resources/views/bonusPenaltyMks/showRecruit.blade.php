<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if (empty($comdtLockInfo))
            <span class='label label-danger'>@lang('label.BONUS_PENALTY_PENDING_STATUS_MESSAGE') </span>
        @endif
    </div>
    <br /><br />
    <div class="col-md-12">
        @if (!empty($termArr))
            @foreach ($termArr as $term)
                <button class='label label-primary' href="#showStatusModal" id="forwrdedStatus"
                    data-id="{!! $term->id !!}" data-toggle="modal" title="">@lang('label.EVENT_STATUS')
                    {!! $term->name !!}</button>
            @endforeach
        @endif
    </div>
    <br /><br />
    <div class="col-md-12">
        <div class="table-responsive" style="max-height: 600px;">
            <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer">
                <thead>
                    <tr>
                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.CHEST_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.PLATOON')</th>
                        <th class=" vcenter text-center" colspan="{!! count($eventMksWtArr) * 2 + 2 !!}">@lang('label.EVENT')</th>
                        <th class=" vcenter text-center" colspan="{{ count($instructorArr) + 2 }}">@lang('label.CHARACTER_ASSESSMENT')
                        </th>
                        <th class=" vcenter text-center" colspan="2">@lang('label.BN_COMD_OBSERVATION')</th>
                        <th class=" vcenter text-center" colspan="2">@lang('label.DY_COMDT_OBSERVATION')</th>
                        <th class=" vcenter text-center" colspan="2">@lang('label.COMDT_OBSN')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.BONUS')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.PENALTY')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.ADDL_WT')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.TERM_TOTAL_WT')</th>
                        <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.CHEST_NO')/@lang('label.NAME')</th>
                    </tr>
                    <tr>
                        <!-- show event name-->
                        @if (!empty($eventMksWtArr))
                            <!-- check eventMksWtArr -->
                            @foreach ($eventMksWtArr as $eventId => $val)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center" colspan="2">{!! $eventList[$eventId] ?? null !!}</th>
                            @endforeach
                            <!-- end foreach eventMksWtArr -->
                            <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                        @endif
                        <!-- end check eventMksWtArr -->

                        @foreach ($instructorArr as $instructor)
                            <th>{{ $instructor }}</th>
                        @endforeach
                        <th class=" vcenter text-center">@lang('label.MUTUAL_ASSESSMENT')</th>
                        <th class=" vcenter text-center">@lang('label.TOTAL')</th>
                        <th class=" vcenter text-center">@lang('label.BN_COMD_OBSN')</th>
                        <th class=" vcenter text-center">@lang('label.TOTAL')</th>
                        <th class=" vcenter text-center">@lang('label.DY_COMDT_OBSN')</th>
                        <th class=" vcenter text-center">@lang('label.TOTAL')</th>
                        <th class=" vcenter text-center">@lang('label.COMDT_OBSN')</th>
                        <th class=" vcenter text-center">@lang('label.TOTAL')</th>
                    </tr>
                    <tr>
                        <?php
                        //calculation grand total mks and wt
                        $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                        $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                        $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                        $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                        $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                        ?>
                        <!--show event wise distributed mark and weight-->
                        @if (!empty($eventMksWtArr))
                            <!-- check eventMksWtArr -->
                            @foreach ($eventMksWtArr as $eventId => $mks_wt)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! Helper::numberformat($mks_wt['mark']) ?? 0 !!})</span>
                                </th>
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({!! Helper::numberFormat($mks_wt['weight']) ?? 0 !!})</span>
                                </th>
                            @endforeach
                            <!-- end foreach eventMksWtArr -->
                            <!-- event wise total mark and weight header-->
                            <th class="vcenter text-center">@lang('label.MKS') <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span>
                            </th>
                            <!-- oic observation mark and weight header-->


                            <!-- show grand total mark and weight header-->
                            {{-- <th class="vcenter text-center">@lang('label.MKS') <span>({!! Helper::numberFormat($gTotalMks)
                                !!})</span></th> --}}

                             @foreach ($instructorArr as $roleId=>$roleName)
                                <th class="vcenter text-center">@lang('label.WT') <span
                                        id="instructorWt-"{{ $roleId }}>({{ isset($instructorAssessmentInfo[$roleId]) ? Helper::numberFormat($instructorAssessmentInfo[$roleId]) : 0 }})</span>
                                </th>
                              @endforeach

                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id="muaWt">({{  isset($mutualAssessmentInfo->weight) ? Helper::numberFormat($mutualAssessmentInfo->weight) : 0 }})</span></th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({{ Helper::numberFormat($afterCharacterAssmtTotal) }})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id="bnComdObsnWt">({{ isset($bnComdObservationInfo->bn_comd_weight) ?  Helper::numberFormat($bnComdObservationInfo->bn_comd_weight) : 0 }})</span></th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! Helper::numberFormat($afterBnComdAssmtTotal) !!})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id = "dyComdtObsnWt">({{  isset($dyComdtObservationInfo->dy_comdt_weight) ? Helper::numberFormat($dyComdtObservationInfo->dy_comdt_weight) : 0 }})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! Helper::numberFormat($afterBnComdAssmtTotal) + (isset($dyComdtObservationInfo->dy_comdt_weight)? $dyComdtObservationInfo->dy_comdt_weight: 0) !!})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span  id = "comdtObsnWt">({{ isset($comdtObservationInfo->comdt_weight) ?  Helper::numberFormat($comdtObservationInfo->comdt_weight) : 0 }})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! Helper::numberFormat($gTotalWt) !!})</span>
                            </th>

                        @endif
                        <!-- end check eventMksWtArr -->
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($recruitArr))
                        <!-- check recruitArr -->
                        <?php
                        $sl = 0;
                        if (!empty($comdtLockInfo) && empty($lockInfo)) {
                            $readonly = '';
                        } else {
                            $readonly = 'readonly';
                        }
                        ?>

                        @foreach ($recruitArr as $target)
                            <!-- foreach recruitArr -->
                            <tr>
                                <!--show recruit data-->
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">{!! $target->army_no !!}</td>
                                <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                                {!! Form::hidden('recruit_number[' . $target->id . ']', $target->recruit_no, [ 'id' => 'recruitNo-' . $target->recruit_no, ]) !!}
                                {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}
                                {{-- <td class="vcenter text-center">{!! $target->arms_service !!}</td> --}}
                                <td class="vcenter text-center">{!! $tradeList[$target->id] ?? null !!}</td>
                                <td class="vcenter text-center">
                                    @if (!empty($target->photo))
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}"
                                            alt="{!! $target->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                            alt="{!! $target->full_name !!}" />
                                    @endif
                                </td>
                                <td class="vcenter">{!! $target->full_name . (!empty($recruit->nick_name) ?' (' . $recruit->nick_name . ')':'' ) !!}</td>
                                <td class="vcenter text-center" rowspan="">{!! isset($platoonList[$target->platoon_id]) ? $platoonList[$target->platoon_id] : '--' !!}</td>
                                <!--show recruit wise mark/weight data-->
                                @if (!empty($eventMksWtArr))
                                    <!-- check eventMksWtArr -->
                                    @foreach ($eventMksWtArr as $eventId => $item)
                                        <!-- foreach eventMksWtArr -->
                                        <td class="vcenter text-right">{!! isset($markData[$target->id][$eventId]['mark'])
                                            ? Helper::numberFormat($markData[$target->id][$eventId]['mark'])
                                            : null !!}</td>
                                        <td class="vcenter text-right">{!! isset($markData[$target->id][$eventId]['weight'])
                                            ? Helper::numberFormat($markData[$target->id][$eventId]['weight'])
                                            : null !!}</td>
                                    @endforeach
                                    <!--show event wise total mark/weight data-->
                                    <td class="vcenter text-right">
                                        {!! isset($totalMark[$target->id]['event_total_mark'])
                                            ? Helper::numberFormat($totalMark[$target->id]['event_total_mark'])
                                            : null !!} {!! Form::hidden(
                                            'achieved_event_mark[' . $target->id . ']',
                                            isset($totalMark[$target->id]['event_total_mark']) ? $totalMark[$target->id]['event_total_mark'] : null,
                                            ['id' => 'achievedMark-' . $target->id],
                                        ) !!}
                                    </td>
                                    <td class="vcenter text-right">
                                        {!! isset($totalMark[$target->id]['event_total_weight'])
                                            ? Helper::numberFormat($totalMark[$target->id]['event_total_weight'])
                                            : null !!}
                                        {!! Form::hidden(
                                            'achieved_event_wt[' . $target->id . ']',
                                            isset($totalMark[$target->id]['event_total_weight']) ? Helper::numberFormatSpecial ($totalMark[$target->id]['event_total_weight'],6 ): null,
                                            ['id' => 'achievedEventWt-' . $target->id],
                                        ) !!}
                                    </td>
                                    <!-- oic put observation mark and weight-->
                                @endif
                                @foreach ($instructorArr as $roleId=>$roleName)
                                <td class="vcenter text-right">
                                    {{ !empty($allInstrMksArr[$roleId][$target->id]) ? Helper::numberFormat($allInstrMksArr[$roleId][$target->id]) : '--' }}
                                </td>
                               
                                @endforeach
                           

                                <td class="vcenter text-right">{!! isset($muaDataArr['term_weight'][$target->id])
                                    ? Helper::numberFormat($muaDataArr['term_weight'][$target->id])
                                    : '--' !!}</td>

                                <td class="vcenter text-right">{!! isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                    ? Helper::numberFormat($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                    : null !!}</td>
                                {!! Form::hidden( 'character_assmt_achieved_wt[' . $target->id . ']',
                                    isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])  ? Helper::numberFormatSpecial ( $characterAssmtAchievedWtArr['total_achieved_weight'][$target->id] , 6 ) : null,
                                    ['id' => 'characterAssmtlAchievedWt-' . $target->id],
                                ) !!}

                                <td class="vcenter text-right">{!! isset($bnComdDataArr['term_weight'][$target->id])
                                    ? Helper::numberFormat($bnComdDataArr['term_weight'][$target->id])
                                    : '--' !!}</td>

                                {{-- Show Bn Comd  Total Weight --}}
                                <td class="vcenter text-center">
                                    @if (!empty($bnComdDataArr['total_weight'][$target->id]))
                                        {!! isset($bnComdDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($bnComdDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'bn_comd_achieved_wt[' . $target->id . ']',
                                            isset($bnComdDataArr['total_weight'][$target->id]) ? $bnComdDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'bnComdAchievedWt-' . $target->id],
                                        ) !!}
                                    @else
                                        {!! isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            ? Helper::numberFormat($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'bn_comd_achieved_wt[' . $target->id . ']',
                                            isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                                ? $characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]
                                                : null,
                                            ['id' => 'bnComdAchievedWt-' . $target->id],
                                        ) !!}
                                    @endif
                                </td>
                                <td class="vcenter text-right">{!! isset($dyComdtDataArr['term_weight'][$target->id])
                                    ? Helper::numberFormat($dyComdtDataArr['term_weight'][$target->id])
                                    : '--' !!}</td>

                                {{-- Show Bn Comd  Total Weight --}}
                                <td class="vcenter text-center">
                                    @if (!empty($dyComdtDataArr['total_weight'][$target->id]))
                                        {!! isset($dyComdtDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($dyComdtDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'dy_comdt_achieved_wt[' . $target->id . ']',
                                            isset($dyComdtDataArr['total_weight'][$target->id]) ? $dyComdtDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'dyComdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @elseif (!empty($bnComdDataArr))
                                        {!! isset($bnComdDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($bnComdDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'dy_comdt_achieved_wt[' . $target->id . ']',
                                            isset($bnComdDataArr['total_weight'][$target->id]) ? $bnComdDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'dyComdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @else
                                        {!! isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            ? Helper::numberFormat($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'dy_comdt_achieved_wt[' . $target->id . ']',
                                            isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                                ? $characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]
                                                : null,
                                            ['id' => 'dyComdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @endif
                                </td>
                                <td class="vcenter text-right">{!! isset($comdtDataArr['term_weight'][$target->id])
                                    ? Helper::numberFormat($comdtDataArr['term_weight'][$target->id])
                                    : '--' !!}</td>

                                {{-- Show Bn Comd  Total Weight --}}
                                <td class="vcenter text-center">
                                    @if (!empty($comdtDataArr['total_weight'][$target->id]))
                                        {!! isset($comdtDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($comdtDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'comdt_achieved_wt[' . $target->id . ']',
                                            isset($comdtDataArr['total_weight'][$target->id]) ? $comdtDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'comdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @elseif (!empty($dyComdtDataArr))
                                        {!! isset($dyComdtDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($dyComdtDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'comdt_achieved_wt[' . $target->id . ']',
                                            isset($dyComdtDataArr['total_weight'][$target->id]) ? $dyComdtDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'comdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @elseif (!empty($bnComdDataArr))
                                        {!! isset($bnComdDataArr['total_weight'][$target->id])
                                            ? Helper::numberFormat($bnComdDataArr['total_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'comdt_achieved_wt[' . $target->id . ']',
                                            isset($bnComdDataArr['total_weight'][$target->id]) ? $bnComdDataArr['total_weight'][$target->id] : null,
                                            ['id' => 'comdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @else
                                        {!! isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            ? Helper::numberFormat($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                            : null !!}
                                        {!! Form::hidden(
                                            'comdt_achieved_wt[' . $target->id . ']',
                                            isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                                ? $characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]
                                                : null,
                                            ['id' => 'comdtAchievedWt-' . $target->id],
                                        ) !!}
                                    @endif
                                </td>

                                <td class="vcenter">
                                    @if (!empty($previousDataArr))
                                        {!! Form::text(
                                            'bonus_wt[' . $target->id . ']',
                                            isset($previousDataArr['bonus_weight'][$target->id])
                                                ? Helper::numberFormat($previousDataArr['bonus_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'bonusWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only bonus text-center donation-mark-wt',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!}

                                    {!! Form::hidden(
                                        'bonus_wt[' . $target->id . ']',
                                        isset($previousDataArr['bonus_weight'][$target->id])? Helper::numberFormatSpecial ($previousDataArr['bonus_weight'][$target->id] ,6): null,
                                        ['id' => 'bonusWtSixDigit-' . $target->id],
                                    ) !!}

                                    @elseif (!empty($independentBonusPenaltyWtData))
                                        {!! Form::text(
                                            'bonus_wt[' . $target->id . ']',
                                            isset($independentBonusPenaltyWtData[$target->id]['bonus'])
                                                ? Helper::numberFormat($independentBonusPenaltyWtData[$target->id]['bonus'])
                                                : null,
                                            [
                                                'id' => 'bonusWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only bonus text-center donation-mark-wt',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!}

                                    {!! Form::hidden(
                                        'bonus_wt[' . $target->id . ']',
                                        isset($independentBonusPenaltyWtData[$target->id]['bonus'])? Helper::numberFormatSpecial ($independentBonusPenaltyWtData[$target->id]['bonus'] ,6): null,
                                        ['id' => 'bonusWtSixDigit-' . $target->id],
                                    ) !!}
                                    @else
                                        {!! Form::text('bonus_wt[' . $target->id . ']', '0.00', [
                                            'id' => 'bonusWt-' . $target->id,
                                            'class' => 'form-control integer-decimal-only text-center donation-mark-wt  bonus ',
                                            'data-rect-id' => $target->id,
                                            'autocomplete' => 'off',
                                            $readonly,
                                        ]) !!}
                                  {!! Form::hidden( 'bonus_wt[' . $target->id . ']','0.000000', ['id' => 'bonusWtSixDigit-' . $target->id], ) !!}
                                    @endif


                                </td>
                                <td class="vcenter">
                                    @if (!empty($previousDataArr))
                                        {!! Form::text(
                                            'penalty_wt[' . $target->id . ']',
                                            isset($previousDataArr['penalty_weight'][$target->id])
                                                ? Helper::numberFormat($previousDataArr['penalty_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'penaltyWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-center donation-mark-wt penalty ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!}

                                    {!! Form::hidden(
                                        'penalty_wt[' . $target->id . ']',
                                        isset($previousDataArr['penalty_weight'][$target->id])? Helper::numberFormatSpecial ($previousDataArr['penalty_weight'][$target->id] ,6): null,
                                        ['id' => 'penaltyWtSixDigit-' . $target->id],
                                    ) !!}
                                    @elseif (!empty($independentBonusPenaltyWtData))
                                        {!! Form::text(
                                            'penalty_wt[' . $target->id . ']',
                                            isset($independentBonusPenaltyWtData[$target->id]['penalty'])
                                                ? Helper::numberFormat($independentBonusPenaltyWtData[$target->id]['penalty'])
                                                : null,
                                            [
                                                'id' => 'penalty-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-center donation-mark-wt penalty ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!}
                                        {!! Form::hidden(
                                        'penalty_wt[' . $target->id . ']',
                                        isset($independentBonusPenaltyWtData[$target->id]['penalty'])? Helper::numberFormatSpecial ($independentBonusPenaltyWtData[$target->id]['penalty'] ,6): null,
                                        ['id' => 'penaltyWtSixDigit-' . $target->id],
                                    ) !!}
                                    @else
                                        {!! Form::text('penalty_wt[' . $target->id . ']', '0.00', [
                                            'id' => 'penaltyWt-' . $target->id,
                                            'class' => 'form-control integer-decimal-only text-center donation-mark-wt penalty ',
                                            'data-rect-id' => $target->id,
                                            'autocomplete' => 'off',
                                            $readonly,
                                        ]) !!}
                                         {!! Form::hidden( 'penalty_wt[' . $target->id . ']','0.000000', ['id' => 'penaltyWtSixDigit-' . $target->id], ) !!}
                                    @endif
                                </td>
                                <td class="vcenter">
                                    @if (!empty($previousDataArr))
                                        {!! Form::text(
                                            'addl_wt[' . $target->id . ']',
                                            isset($previousDataArr['additional_weight'][$target->id])
                                                ? Helper::numberFormat($previousDataArr['additional_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'addlWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-center donation-mark-wt addlWt ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                'readonly',
                                            ],
                                        ) !!}
                                        {!! Form::hidden( 'addl_wt[' . $target->id . ']',
                                        isset($previousDataArr['additional_weight'][$target->id])? Helper::numberFormatSpecial ($previousDataArr['additional_weight'][$target->id] ,6): null,
                                        ['id' => 'addlWtSixDigit-' . $target->id],
                                        ) !!}

                                    @elseif (!empty($independentBonusPenaltyWtData))
                                        <div class="addlWt-input-with-icon">
                                            {!! Form::text(
                                                'addl_wt[' . $target->id . ']',
                                                isset($independentBonusPenaltyWtData[$target->id]['addlWt'])
                                                    ? Helper::numberFormat($independentBonusPenaltyWtData[$target->id]['addlWt'])
                                                    : null,
                                                [
                                                    'id' => 'addlWt-' . $target->id,
                                                    'class' => 'form-control integer-decimal-only text-center donation-mark-wt  addlWt ',
                                                    'data-rect-id' => $target->id,
                                                    'autocomplete' => 'off',
                                                    'readonly',
                                                ],
                                            ) !!}
                                            {{-- show bonusPenaltyDetails --}}

                                            <a class="show-bonus-penalty"  data-toggle="modal"
                                                data-id= '{{ $target->id }}' id="showAddlWtmodal"><i
                                                    class="fa fa-eye tooltips" title="View Additional Weight Details"></i>
                                            </a>
                                        </div>
                                        {!! Form::hidden( 'addl_wt[' . $target->id . ']',
                                        isset($independentBonusPenaltyWtData[$target->id]['addlWt'])? Helper::numberFormatSpecial ($independentBonusPenaltyWtData[$target->id]['addlWt'] ,6): null,
                                        ['id' => 'addlWtSixDigit-' . $target->id],
                                        ) !!}
                                    @else
                                        {!! Form::text('addl_wt[' . $target->id . ']', '0.00', [
                                            'id' => 'addlWt-' . $target->id,
                                            'class' => 'form-control integer-decimal-only text-center mark donation-mark-wt  addlWt',
                                            'data-rect-id' => $target->id,
                                            'autocomplete' => 'off',
                                            'readonly',
                                        ]) !!}
                                         {!! Form::hidden( 'addl_wt[' . $target->id . ']','0.000000', ['id' => 'addlWtSixDigit-' . $target->id] ) !!}
                                    @endif
                                </td>
                                <td class="vcenter">
                                    @if (!empty($previousDataArr))
                                          
                                    @php
                                        if(!empty($previousDataArr['total_weight'][$target->id])){
                                            $totalWt = $previousDataArr['total_weight'][$target->id];
                                        }
                                        else {
                                            $totalWt =($previousDataArr['additional_weight'][$target->id] ?? null) + ($comdtDataArr['total_weight'][$target->id] ?? null);
                                        }
                                    @endphp
                                        {!! Form::text( 'term_total_wt[' . $target->id . ']', isset($totalWt)? Helper::numberFormat($totalWt)  : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-right term-total  donation-mark-wt term-total ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                'readonly',
                                            ],
                                        ) !!}
                                        {!! Form::hidden( 'term_total_wt[' . $target->id . ']',
                                          isset($totalWt)? Helper::numberFormatSpecial($totalWt,6) : null,
                                        ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @elseif (!empty($independentBonusPenaltyWtData))


                                    @php 
                                     $totalInpdtWt = 0;

                                     if(!empty($comdtDataArr)){
                                        $totalInpdtWt =   $comdtDataArr['total_weight'][$target->id] + $independentBonusPenaltyWtData[$target->id]['addlWt'];
                                     }
                                     else if(!empty($dyComdtDataArr)){
                                        $totalInpdtWt =   $dyComdtDataArr['total_weight'][$target->id] + $independentBonusPenaltyWtData[$target->id]['addlWt'];
                                     }
                                     else if(!empty($bnComdDataArr)){
                                        $totalInpdtWt =   $bnComdDataArr['total_weight'][$target->id] + $independentBonusPenaltyWtData[$target->id]['addlWt'];

                                     }else if(!empty($characterAssmtAchievedWtArr)){
                                        
                                        $totalInpdtWt =  ($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]) + $independentBonusPenaltyWtData[$target->id]['addlWt'];
            
                                    }


                                    @endphp
                                        {!! Form::text(
                                            'term_total_wt[' . $target->id . ']',
                                            !empty($totalInpdtWt) ? Helper::numberFormat($totalInpdtWt ) : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-right  donation-mark-wt term-total ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                'readonly',
                                            ],
                                        ) !!}
                                         {!! Form::hidden( 'term_total_wt[' . $target->id . ']', !empty($totalInpdtWt)  ? Helper::numberFormatSpecial($totalInpdtWt,6) : null, ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @elseif (!empty($comdtDataArr))
                                        {!! Form::text(
                                            'term_total_wt[' . $target->id . ']',
                                            isset($comdtDataArr['total_weight'][$target->id])
                                                ? Helper::numberFormat($comdtDataArr['total_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-right  donation-mark-wt term-total ',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                'readonly',
                                            ],
                                        ) !!}
                                    {!! Form::hidden( 'term_total_wt[' . $target->id . ']',
                                    isset($comdtDataArr['total_weight'][$target->id])? Helper::numberFormatSpecial($comdtDataArr['total_weight'][$target->id] ??0,6) : null,
                                    ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @elseif(!empty($dyComdtDataArr))
                                        {!! Form::text(
                                            'term_total_wt[' . $target->id . ']',
                                            isset($dyComdtDataArr['total_weight'][$target->id])
                                                ? Helper::numberFormat($dyComdtDataArr['total_weight'][$target->id] + $defaultWeight)
                                                : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only text-right donation-mark-wt',
                                                'readonly',
                                            ],
                                        ) !!}
                                    {!! Form::hidden( 'term_total_wt[' . $target->id . ']',
                                    isset($dyComdtDataArr['total_weight'][$target->id])? Helper::numberFormatSpecial($dyComdtDataArr['total_weight'][$target->id]??0,6) : null,
                                    ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @elseif (!empty($bnComdDataArr))
                                        {!! Form::text(
                                            'term_total_wt[' . $target->id . ']',
                                            isset($bnComdDataArr['total_weight'][$target->id])
                                                ? Helper::numberFormat($bnComdDataArr['total_weight'][$target->id] + $defaultWeight)
                                                : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control  integer-decimal-only text-right donation-mark-wt',
                                                'readonly',
                                            ],
                                        ) !!}
                                    {!! Form::hidden( 'term_total_wt[' . $target->id . ']',
                                    isset($bnComdDataArr['total_weight'][$target->id])? Helper::numberFormatSpecial($bnComdDataArr['total_weight'][$target->id],6) : null,
                                    ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @else
                                        {!! Form::text(
                                            'term_total_wt[' . $target->id . ']',
                                            isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                                ? Helper::numberFormat($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'termTotalWt-' . $target->id,
                                                'class' => 'form-control integer-decimal-only  text-right donation-mark-wt',
                                                'readonly',
                                            ],
                                        ) !!}
                                    {!! Form::hidden( 'term_total_wt[' . $target->id . ']',
                                    isset($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id])? Helper::numberFormatSpecial($characterAssmtAchievedWtArr['total_achieved_weight'][$target->id],6) : null,
                                    ['id' => 'termTotalWtSixDigit-' . $target->id] ) !!}
                                    @endif
                                </td>

                                <td class="vcenter text-center">

                                    @if (!empty($previousDataArr['total_weight'][$target->id]))
                                        {!! !empty($positionArr[$previousDataArr['total_weight'][$target->id]])
                                            ? $positionArr[$previousDataArr['total_weight'][$target->id]]
                                            : '' !!}
                                    @elseif (!empty($comdtDataArr))
                                        {!! isset($positionArr[$comdtDataArr['total_weight'][$target->id]])
                                            ? $positionArr[$comdtDataArr['total_weight'][$target->id]]
                                            : null !!}
                                    @elseif (!empty($dyComdtDataArr))
                                        {!! isset($positionArr[$dyComdtDataArr['total_weight'][$target->id]])
                                            ? $positionArr[$dyComdtDataArr['total_weight'][$target->id]]
                                            : null !!}
                                    @elseif (!empty($bnComdDataArr))
                                        {!! isset($positionArr[$bnComdDataArr['total_weight'][$target->id]])
                                            ? $positionArr[$bnComdDataArr['total_weight'][$target->id]]
                                            : null !!}
                                    @elseif (!empty($characterAssmtAchievedWtArr))
                                        {!! isset($positionArr[$characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]])
                                            ? $positionArr[$characterAssmtAchievedWtArr['total_achieved_weight'][$target->id]]
                                            : '' !!}
                                   @else
                                   {!! !empty($positionArr[$totalMark[$target->id]['event_total_weight']])
                                       ? $positionArr[$totalMark[$target->id]['event_total_weight']]
                                       : '' !!}
                                   @endif


                                </td>
                                <td class="vcenter text-center">
                                    @if (!empty($target->photo))
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}"
                                            alt="{!! $target->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                            alt="{!! $target->full_name !!}" />
                                    @endif
                                </td>
                                <td class="vcenter"><strong>{!! $target->army_no !!}</strong>
                                    <br />{!! $target->full_name . ' (' . $target->nick_name . ')' !!}
                                </td>

                                <!-- end check eventMksWtArr -->
                            </tr>
                        @endforeach
                        <!-- end foreach recruitArr -->
                    @else
                        <tr>
                            <td colspan="20" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
                        </tr>
                    @endif


                    <!-- end check recruitArr -->
                </tbody>
            </table>
        </div>
        <div class="clear-fix"></div>
        @if (!empty($comdtLockInfo) && empty($lockInfo))
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-5 col-md-5">
                        <button type="button" class="btn blue" id="saveAsDraft" value="1">
                            @lang('label.SAVE_AS_DRAFT')</button>

                        @canany(['trg_cell_oic'])

                        @if(empty($request->platoon_id))
                            <button type="button" class="btn green" id="submitBtn" value="2" data-remote="false">
                                @lang('label.LOCK_AND_FORWARD')</button>
                        @endif
                        @endcanany
                    </div>
                </div>
            </div>
        @elseif(!empty($lockInfo) && $lockInfo->status == '1')
            <div class="col-md-offset-5 col-md-5">
                @canany(['trg_cell_oic'])
                    <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                        href="#unlockForMark-{!! $lockInfo->id !!}" data-placement="top" data-rel="tooltip"
                        data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i class="fa fa-unlock text-white"></i>
                        @lang('label.REQUEST_TO_UNLOCK')
                    </a>
                @endcanany
                </div>
                <div id="unlockForMark-{!! $lockInfo->id !!}" class="modal fade" tabindex="-1" role="basic"
                    aria-hidden="true">
                    {{ Form::hidden('lock_id', !empty($lockInfo->id) ? $lockInfo->id : null, ['id' => 'lockId']) }}
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                <h4 class="modal-title">@lang('label.REQUEST_TO_UNLOCK')</h4>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p>@lang('label.UNLOCK_INSTRUCTION_FOR_MARK_INFO') <span class="text-danger"> *</span></p>
                                        {{ Form::textarea('unlock_message', null, ['class' => 'form-control', 'required', 'id' => 'unlockMessage']) }}

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal"
                                    class="btn btn-outline dark">@lang('label.CANCEL')</button>
                                <button type="button" class="btn green" id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(!empty($lockInfo) && $lockInfo->status == '2')
                <div class="col-md-12">
                    <span class="label label-danger">
                        @lang('label.REQUESTED_TO_ACTING_AUTHORITY') @lang('label.REQUEST_BY') {!! $lockInfo->rank . ' ' . $lockInfo->full_name . '(' . $lockInfo->official_name . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                    </span>
                </div>
            @endif

        </div>
    </div>
    <!-- Modal start -->
    <div class="modal fade" id="showStatusModal" tabindex="-1" role="basic" aria-hidden="true">
        <div id="showStatus"></div>
    </div>
    <!-- Modal end-->


    {{-- modal start for Additional Weight Details  --}}
    <div class="modal fade" id="dataModal" tabindex="-1" role="basic" aria-hidden="true">
        <div id="bonusPenaltyDetails"></div>
    </div>
    {{-- modal end  --}}

    {!! Form::close() !!}
    <script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
        $(function() {
            $("#headerFixer").tableHeadFixer();

            $(document).on("keyup", ".mark", function() {
                var recruitId = $(this).data('rect-id');
                $('#oicMark-' + recruitId).css({
                    'border-color': '#E1E1E1'
                });
            });
        });
    </script>
