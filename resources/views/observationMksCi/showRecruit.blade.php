<br />
<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if (empty($lockInfoForSi))
            <span class='label label-danger'>@lang('label.SI_OBSN_PENDING_STATUS_MESSAGE') </span>
        @endif
    </div>
</div>
<br />
<div class="row">
    <div class="col-md-6">
        {{-- @if (!empty($termArr))
            @foreach ($termArr as $term)
                <button class='label label-primary' href="#showStatusModal" id="forwrdedStatus"
                    data-id="{!! $term->id !!}" data-toggle="modal" title="">@lang('label.EVENT_STATUS')
                    {!! $term->name !!}</button>
            @endforeach
        @endif --}}
    </div>

    @if (empty($lockInfo))
        <div class="col-md-4 col-md-offset-2">
            <div class="form-group">
                <label class="control-label col-md-5" for="commonMark">@lang('label.SET_PERCENTAGE') :</label>
                <div class="col-md-3">
                    <div class="percent-box input-group">
                        {!! Form::text('common_mark', Request::get('common_mark'), [
                            'class' => 'form-control integer-decimal-only',
                            'id' => 'commonMark',
                        ]) !!}
                        <span class="input-append">%</span>
                    </div>

                </div>

                <div class="col-md-3">
                    <button type="button" class='label label-primary' id="generateMarks" title="@lang('label.GENERATE_MARKS')">
                        @lang('label.GENERATE')</button>
                </div>
            </div>


        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive" style="max-height: 600px;">
            <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer" style="border-collapse: separate; border-spacing: 0px 1px;">
                <thead>
                    <tr style="outline: 0.5px solid #c3c3c3;">
                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.SQUAD')</th>
                        <th class=" vcenter text-center" colspan="{!! count($eventMksWtArr) * 2 + 2 !!}">@lang('label.EVENT')</th>
                        <th class=" vcenter text-center" colspan="{{ count($characterAssessmentList) * 2 + 2 }}">
                            @lang('label.CHARACTER_ASSESSMENT')
                        </th>
                        <th class=" vcenter text-center" colspan="6">@lang('label.OBSERVATION_MARKS')</th>
                        <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.G_TOTAL')</th>
                        <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.RECRUIT_NO')/@lang('label.NAME')</th>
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

                        <!-- show characterAssessment list -->
                        @if (!empty($characterAssessmentList))
                            @foreach ($characterAssessmentList as $name)
                                <th class="vcenter text-center" colspan="2">{{ $name }}</th>
                            @endforeach
                        @endif
                        <th class=" vcenter text-center" colspan="2">@lang('label.TOTAL')</th>

                        <th class=" vcenter text-center" colspan="2">@lang('label.RECTOIC_OBSN')</th>
                        <th class=" vcenter text-center" colspan="2">@lang('label.SI_OBSN')</th>
                        <th class=" vcenter text-center" colspan="2">@lang('label.CI_OBSN')</th>
                    </tr>
                    <tr>
                        <?php
                        //calculation grand total mks and wt

                        $totalMksBeforeObsn = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0); //total mks range before ci obsn part

                        $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) + (isset($observationWtDisInfo['mark']) ? $observationWtDisInfo['mark'] : 0);

                        $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) + (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) + (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) + (isset($observationWtDisInfo['weight']) ? $observationWtDisInfo['weight'] : 0);
                        ?>

                        {!! Form::hidden('total_mks_range_before_obs_mks', $totalMksBeforeObsn, [
                            'id' => 'totalMksRangeBeforeObsMks',
                        ]) !!}

                        <!--show event wise distributed mark and weight-->
                        @if (!empty($eventMksWtArr))
                            <!-- check eventMksWtArr -->
                            @foreach ($eventMksWtArr as $eventId => $mks_wt)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! Helper::numberFormat($mks_wt['mark']) ?? 0 !!})</span>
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


                            {{-- characterAssessment start --}}
                            @if (!empty($characterAssessmentWeightMarkRange))
                                @foreach ($characterAssessmentWeightMarkRange as $data)
                                    <th class="vcenter text-center">@lang('label.MKS')
                                        <span>({{ !empty($data['mark']) ? Helper::numberFormat($data['mark']) : 0 }})</span>
                                    </th>

                                    <th class="vcenter text-center">@lang('label.WT')
                                        <span>({{ !empty($data['weight']) ? Helper::numberFormat($data['weight']) : 0 }})</span>
                                    </th>
                                @endforeach
                            @endif

                            <th class="vcenter text-center">@lang('label.MKS')
                                <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                            </th>

                            <th class="vcenter text-center">@lang('label.WT')
                                <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                            </th>
                            {{-- characterAssessment end --}}


                            {{-- RectOic Obsn mks range --}}
                            <th class="vcenter text-center">@lang('label.MKS')
                                <span>({{ isset($rectOicObservationWtDisInfo['mark']) ? Helper::numberFormat($rectOicObservationWtDisInfo['mark']) : 0 }})</span>
                            </th>
                            {{-- RectOic Obsn wt range --}}
                            <th class="vcenter text-center">@lang('label.WT')
                                <span>({{ isset($rectOicObservationWtDisInfo['weight']) ? Helper::numberFormat($rectOicObservationWtDisInfo['weight']) : 0 }})</span>
                            </th>

                            {{-- SI Obsn mks range --}}
                            <th class="vcenter text-center">@lang('label.MKS')
                                <span>({{ isset($siObservationWtDisInfo['mark']) ? Helper::numberFormat($siObservationWtDisInfo['mark']) : 0 }})</span>
                            </th>
                            {{-- SI Obsn wt range --}}
                            <th class="vcenter text-center">@lang('label.WT')
                                <span>({{ isset($siObservationWtDisInfo['weight']) ? Helper::numberFormat($siObservationWtDisInfo['weight']) : 0 }})</span>
                            </th>

                            {{-- Obsn mks range --}}
                            <th class="vcenter text-center">@lang('label.MKS')
                                <span>({{ isset($observationWtDisInfo['mark']) ? Helper::numberFormat($observationWtDisInfo['mark']) : 0 }})</span>
                            </th>
                            {{-- Obsn wt range --}}
                            <th class="vcenter text-center">@lang('label.WT')
                                <span>({{ isset($observationWtDisInfo['weight']) ? Helper::numberFormat($observationWtDisInfo['weight']) : 0 }})</span>
                            </th>

                            {!! Form::hidden(
                                'obsn_mark_range',
                                isset($observationWtDisInfo['mark']) ? Helper::numberFormat($observationWtDisInfo['mark']) : 0,
                                [
                                    'id' => 'ObsnMarkRange',
                                ],
                            ) !!}

                            {!! Form::hidden(
                                'obsn_wt_range',
                                isset($observationWtDisInfo['weight']) ? Helper::numberFormat($observationWtDisInfo['weight']) : 0,
                                [
                                    'id' => 'ObsnWtRange',
                                ],
                            ) !!}

                            <th class="vcenter text-center">@lang('label.MKS') <span>({!! Helper::numberFormat($gTotalMks) !!})</span>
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
                        if (!empty($mutualAssmtLockInfo) && !empty($batteryWiseAssmtLockInfo) && !empty($squadWiseAssmtLockInfo) && empty($lockInfo)) {
                            $readonly = '';
                        } else {
                            $readonly = 'readonly';
                        }
                        ?>
                        @foreach ($recruitArr as $target)
                        @php
                        $rowOutline = in_array($target->id, $dropRct) ? 'outline: 1px solid red;' : '';
                        @endphp
                            <!-- foreach recruitArr -->
                            <tr style="{{ $rowOutline }}">
                                <!--show recruit data-->
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                                {!! Form::hidden('recruit_number[' . $target->id . ']', $target->recruit_no, [
                                    'id' => 'recruitNo-' . $target->recruit_no,
                                ]) !!}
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
                                <td class="vcenter">{!! $target->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '') !!}</td>
                                <td class="vcenter text-center">{!! isset($squadList[$target->squad_id]) ? $squadList[$target->squad_id] : '--' !!}</td>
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
                                            : null !!}
                                        {!! Form::hidden(
                                            'achieved_event_mark[' . $target->id . ']',
                                            isset($totalMark[$target->id]['event_total_mark']) ? $totalMark[$target->id]['event_total_mark'] : null,
                                            ['id' => 'achievedEventMark-' . $target->id],
                                        ) !!}
                                    </td>
                                    <td class="vcenter text-right">
                                        {!! isset($totalMark[$target->id]['event_total_weight'])
                                            ? Helper::numberFormat($totalMark[$target->id]['event_total_weight'])
                                            : null !!}
                                        {!! Form::hidden(
                                            'achieved_event_wt[' . $target->id . ']',
                                            isset($totalMark[$target->id]['event_total_weight'])
                                                ? Helper::numberFormatSpecial($totalMark[$target->id]['event_total_weight'], 6)
                                                : null,
                                            ['id' => 'achievedEventWt-' . $target->id],
                                        ) !!}
                                    </td>
                                @endif


                                {{-- characterAssmt start --}}
                                @if (!empty($characterAssessmentList))
                                    @foreach ($characterAssessmentList as $characId => $name)
                                        <td class="vcenter text-right">{!! isset($characterAssessmentDataArr['mark'][$characId][$target->id])
                                            ? Helper::numberFormat($characterAssessmentDataArr['mark'][$characId][$target->id])
                                            : '--' !!}</td>

                                        <td class="vcenter text-right">{!! isset($characterAssessmentDataArr['weight'][$characId][$target->id])
                                            ? Helper::numberFormat($characterAssessmentDataArr['weight'][$characId][$target->id])
                                            : '--' !!}</td>
                                    @endforeach
                                @endif

                                <td class="vcenter text-right">{!! isset($recruitTotalCharacMark[$target->id])
                                    ? Helper::numberFormat($recruitTotalCharacMark[$target->id])
                                    : '--' !!}</td>

                                <td class="vcenter text-right">{!! isset($recruitTotalCharacWeight[$target->id])
                                    ? Helper::numberFormat($recruitTotalCharacWeight[$target->id])
                                    : '--' !!}</td>
                                {{-- characterAssmt end --}}

                                <?php
                                $eventTotalMks = $eventTotalWt = $totalMksBeforeObsMks = $totalWtBeforeObsMks = $finalMarks = $finalWeight = 0;
                                $readonly = null;
                                $eventTotalMks = isset($totalMark[$target->id]['event_total_mark']) ? $totalMark[$target->id]['event_total_mark'] : null;
                                $eventTotalWt = isset($totalMark[$target->id]['event_total_weight']) ? $totalMark[$target->id]['event_total_weight'] : null;

                                //total mks before ci obsn
                                $totalMksBeforeObsMks = $eventTotalMks + (isset($recruitTotalCharacMark[$target->id]) ? $recruitTotalCharacMark[$target->id] : 0) + (isset($rectOicObsnDataArr['mark'][$target->id]) ? $rectOicObsnDataArr['mark'][$target->id] : 0) + (isset($siObsnDataArr['mark'][$target->id]) ? $siObsnDataArr['mark'][$target->id] : 0);
                                //total wt before ci obsn
                                $totalWtBeforeObsMks = $eventTotalWt + (isset($recruitTotalCharacWeight[$target->id]) ? $recruitTotalCharacWeight[$target->id] : 0) + (isset($rectOicObsnDataArr['weight'][$target->id]) ? $rectOicObsnDataArr['weight'][$target->id] : 0) + (isset($siObsnDataArr['weight'][$target->id]) ? $siObsnDataArr['weight'][$target->id] : 0);

                                //total after si obsn
                                $finalMarks = $totalMksBeforeObsMks + (isset($obsnDataArr['mark'][$target->id]) ? $obsnDataArr['mark'][$target->id] : 0);
                                $finalWeight = $totalWtBeforeObsMks + (isset($obsnDataArr['weight'][$target->id]) ? $obsnDataArr['weight'][$target->id] : 0);

                                if (!empty($lockInfo)) {
                                    $readonly = true;
                                } else {
                                    $readonly = false;
                                }
                                ?>

                                {!! Form::hidden('total_mks_before_obs_mks[' . $target->id . ']', $totalMksBeforeObsMks, [
                                    'id' => 'totalMksBeforeObsnMks-' . $target->id,
                                    'class' => 'totalMksBeforeObsMks',
                                ]) !!}

                                {!! Form::hidden('total_wt_before_obs_mks[' . $target->id . ']', $totalWtBeforeObsMks, [
                                    'id' => 'totalWtBeforeObsnMks-' . $target->id,
                                    'class' => 'totalWtBeforeObsMks',
                                ]) !!}



                                {{-- RectOic Obsn recruit mark --}}
                                <td class="vcenter text-right">
                                    {{ isset($rectOicObsnDataArr['mark'][$target->id]) ? Helper::numberFormat($rectOicObsnDataArr['mark'][$target->id]) : '--' }}
                                </td>

                                {{-- RectOic Obsn recruit wt --}}
                                <td class="vcenter text-right">
                                    {{ isset($rectOicObsnDataArr['weight'][$target->id]) ? Helper::numberFormat($rectOicObsnDataArr['weight'][$target->id]) : '--' }}
                                </td>

                                {{-- Si Obsn recruit mark --}}
                                <td class="vcenter text-right">
                                    {{ isset($siObsnDataArr['mark'][$target->id]) ? Helper::numberFormat($siObsnDataArr['mark'][$target->id]) : '--' }}
                                </td>

                                {{-- Si Obsn recruit wt --}}
                                <td class="vcenter text-right">
                                    {{ isset($siObsnDataArr['weight'][$target->id]) ? Helper::numberFormat($siObsnDataArr['weight'][$target->id]) : '--' }}
                                </td>


                                {{-- Obsn recruit mark --}}
                                <td class="vcenter text-right">
                                    {!! Form::text(
                                        'obs_mks[' . $target->id . ']',
                                        isset($obsnDataArr['mark'][$target->id]) ? Helper::numberFormat($obsnDataArr['mark'][$target->id]) : null,
                                        [
                                            'id' => 'obsnMksTwoDigit-' . $target->id,
                                            'data-id' => $target->id,
                                            'class' => 'form-control text-right obsnMks integer-decimal-only ',
                                            'readonly' => $readonly,
                                        ],
                                    ) !!}

                                    {!! Form::hidden(
                                        'obs_mks[' . $target->id . ']',
                                        isset($obsnDataArr['mark'][$target->id]) ? $obsnDataArr['mark'][$target->id] : null,
                                        [
                                            'id' => 'obsnMks-' . $target->id,
                                            'class' => 'text-right integer-decimal-only',
                                        ],
                                    ) !!}
                                </td>

                                {{-- Obsn recruit wt --}}
                                <td class="vcenter text-right">
                                    <span class="form-control text-right obsnWt" readonly
                                        id="obsnWtTwoDigit-{{ $target->id }}">{{ isset($obsnDataArr['weight'][$target->id]) ? Helper::numberFormat($obsnDataArr['weight'][$target->id]) : '' }}</span>
                                    {!! Form::hidden(
                                        'obs_wt[' . $target->id . ']',
                                        isset($obsnDataArr['weight'][$target->id]) ? $obsnDataArr['weight'][$target->id] : null,
                                        [
                                            'id' => 'obsnWt-' . $target->id,
                                            'class' => 'text-right integer-decimal-only',
                                        ],
                                    ) !!}
                                </td>

                                <!-- show grand total marks-->
                                <td class="vcenter text-center">
                                    <span class="form-control text-right" readonly
                                        id="totalMks-{{ $target->id }}">{{ Helper::numberFormat($finalMarks) }}</span>

                                </td>

                                <!-- show grand total weight-->
                                <td class="vcenter text-center">
                                    <span class="form-control text-right tooltips" readonly
                                        title="{{ $finalWeight }}"
                                        id="totalWt-{{ $target->id }}">{{ Helper::numberFormat($finalWeight) }}</span>
                                </td>
                                <td class="vcenter text-center">
                                    {{ isset($positionArr[$target->id]) ? $positionArr[$target->id] : '' }}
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
                                <td class="vcenter"><strong>{!! $target->recruit_no !!}</strong>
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

        @if (!empty($lockInfoForSi))
            @if (empty($lockInfo))
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>

                            @if (empty($request->battery_id) && empty($request->squad_id))
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.LOCK_AND_FORWARD')</button>
                            @endif

                        </div>
                    </div>
                </div>
            @elseif(!empty($lockInfo) && $lockInfo->status == '1')
                <div class="col-md-offset-5 col-md-5">

                    {{-- @if (!empty($lockInfoForNext) && $lockInfoForNext->status == '1')
                    <span class='label label-danger'>
                        @lang('label.CI_OBSN_MARKS_HAS_BEEN_LOCKED')
                    </span>
                @else --}}
                    @if (empty($request->battery_id) && empty($request->squad_id))
                        <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                            href="#unlockForMark-{!! $lockInfo->id !!}" data-placement="top" data-rel="tooltip"
                            data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i class="fa fa-unlock text-white"></i>
                            @lang('label.REQUEST_TO_UNLOCK')
                        </a>
                    @endif
                    {{-- @endif --}}
                </div>
                <div id="unlockForMark-{!! $lockInfo->id !!}" class="modal fade" tabindex="-1" role="basic"
                    aria-hidden="true">
                    {{ Form::hidden('lock_id', !empty($lockInfo->id) ? $lockInfo->id : null, ['id' => 'lockId']) }}
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header clone-modal-header">
                                <button type="button" class="close" data-dismiss="modal"
                                    aria-hidden="true"></button>
                                <h4 class="modal-title text-center">@lang('label.REQUEST_TO_UNLOCK')</h4>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        {{-- <div class="request-to-unlock">
                                        <i class="fa fa-exclamation-triangle fa-fw"></i> @lang('label.ALERT_MESSAGE_FOR_SI_OBSN_MARKS')
                                    </div> --}}
                                        <span>@lang('label.UNLOCK_INSTRUCTION_FOR_MARK_INFO') <span class="text-danger"> *</span></span>
                                        {{ Form::textarea('unlock_message', null, ['class' => 'form-control', 'required', 'id' => 'unlockMessage']) }}

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal"
                                    class="btn btn-outline dark">@lang('label.CANCEL')</button>
                                <button type="button" class="btn green"
                                    id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif(!empty($lockInfo) && $lockInfo->status == '2')
                <div class="col-md-6 col-md-offset-3">
                    <span class="label label-danger">
                        @lang('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_CI_BY') {!! $lockInfo->rank . ' ' . $lockInfo->full_name . '(' . $lockInfo->official_name . ')' !!} @lang('label.AT') {!! Helper::dateTimeFormat($lockInfo->locked_at) !!}
                    </span>
                </div>
            @endif
        @endif

    </div>
</div>

<!-- Modal start -->
<div class="modal fade" id="showStatusModal" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showStatus"></div>
</div>
<!-- Modal end-->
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






        $(document).on("keyup", "#commonMark", function() {

            var percent = $(this).val();
            var regex = /^\d*\.?\d*$/;

            if (!regex.test(percent)) {
                // If the input doesn't match the pattern, sliced data auto put
                $(this).val(percent.slice(0, -1));
            }

            //check for mark not greater than CI Observation mark
            if ((percent > 100) || (percent < 0)) {
                swal('@lang('label.PUT_A_VALUE_FROM_ZERO_TO_HUNDRED')');
                $(this).val('');
                return false;
            }

        });

        $(document).on("keyup", ".obsnMks", function() {

            var recruit = $(this).data('id');
            var givenMark = $("#obsnMksTwoDigit-" + recruit).val();
            var regex = /^\d*\.?\d*$/;

            if (!regex.test(givenMark)) {
                // If the input doesn't match the pattern, sliced data auto put
                $(this).val(givenMark.slice(0, -1));
            }

            if (givenMark == '') {
                var givenMark = null;
            } else {
                var givenMark = parseFloat($("#obsnMksTwoDigit-" + recruit).val());

            }
            var obsnMarkRange = $("#ObsnMarkRange").val();
            var obsnWtRange = $("#ObsnWtRange").val();

            var totalMksBeforeObsMks = parseFloat($("#totalMksBeforeObsnMks-" + recruit).val());
            var totalWtBeforeObsMks = parseFloat($("#totalWtBeforeObsnMks-" + recruit).val());

            //check for mark not greater than CI Observation mark
            if (givenMark > obsnMarkRange) {
                swal('@lang('label.PUT_A_VALUE_FROM_ZERO_TO')' + obsnMarkRange);

                $("#obsnMks-" + recruit).val('');
                $("#obsnMksTwoDigit-" + recruit).val('');

                $("#obsnWt-" + recruit).val('');
                $("#obsnWtTwoDigit-" + recruit).text('');
                $("#totalMks-" + recruit).text(totalMksBeforeObsMks.toFixed(2));
                $("#totalWt-" + recruit).text(totalWtBeforeObsMks.toFixed(2));
                return false;
            }

            if (givenMark == null) {
                $("#obsnWt-" + recruit).val('');
                $("#obsnWtTwoDigit-" + recruit).text('');
                var calculatedObsWt = 0;
            } else {

                var defaultObsnWt = (givenMark * obsnWtRange) /
                    obsnMarkRange; //depends on input obs mks and wt range

                var calculatedObsWt = parseFloat(defaultObsnWt);

                $("#obsnWt-" + recruit).val(calculatedObsWt);
                $("#obsnWtTwoDigit-" + recruit).text(calculatedObsWt.toFixed(2));
            }

            $("#obsnMks-" + recruit).val(givenMark);



            //grand total calculation here
            var gTotalMarks = (totalMksBeforeObsMks + givenMark).toFixed(2);
            var gTotalWeight = (totalWtBeforeObsMks + calculatedObsWt).toFixed(2);

            $("#totalMks-" + recruit).text(gTotalMarks);
            $("#totalWt-" + recruit).text(gTotalWeight);

            // console.log(givenMark + '/' +totalMksBeforeObsMks + '/' + totalWtBeforeObsMks)
        });




        $(document).on("click", "#generateMarks", function() {

            var commonMark = $("#commonMark").val();

            if (commonMark == '' || commonMark == '.') {
                swal('@lang('label.PUT_A_VALUE_FROM_ZERO_TO_HUNDRED')');
                return false;
            }

            var totalMksRangeBeforeObsMks = $("#totalMksRangeBeforeObsMks").val();
            var obsnMarkRange = $("#ObsnMarkRange").val();
            var obsnWtRange = $("#ObsnWtRange").val();

            // console.log(
            //     "commonMark:" + commonMark + " ,totalMksRangeBeforeObsMks:" +
            //     totalMksRangeBeforeObsMks +
            //     " ,obsnMarkRange:" + obsnMarkRange, " ,obsnWtRange:" + obsnWtRange
            // );

            // console.log('start here');
            //ui block start here
            App.blockUI({
                boxed: true
            });


            var recruitArr = @json($recruitArr);

            // Iterate over each student and modify some mks and weight
            $.each(recruitArr, function(index, recruit) {

                var totalMksBeforeObsMks = parseFloat($("#totalMksBeforeObsnMks-" + recruit.id)
                    .val());
                var totalWtBeforeObsMks = parseFloat($("#totalWtBeforeObsnMks-" + recruit.id)
                    .val());


                var markDependOnHundredPercent = (totalMksBeforeObsMks * 100) /
                    totalMksRangeBeforeObsMks;
                var markDependOnDefaultPercent = (markDependOnHundredPercent * commonMark) /
                    100;

                var defaultObsnMark = markDependOnDefaultPercent * (obsnMarkRange / 100);
                var defaultObsnWt = (defaultObsnMark * obsnWtRange) /
                    obsnMarkRange; //depends on default obs mks and wt range

                var defaultObsnMarkTwoDigit = parseFloat(defaultObsnMark).toFixed(2);
                var defaultObsnWtTwoDigit = parseFloat(defaultObsnWt).toFixed(2);

                //obns mks and wt calculation here
                $("#obsnMks-" + recruit.id).val(defaultObsnMark);
                $("#obsnWt-" + recruit.id).val(defaultObsnWt);

                $("#obsnMksTwoDigit-" + recruit.id).val(defaultObsnMarkTwoDigit);
                $("#obsnWtTwoDigit-" + recruit.id).text(defaultObsnWtTwoDigit);


                //grand total calculation here
                var gTotalMarks = (totalMksBeforeObsMks + parseFloat(defaultObsnMark)).toFixed(
                    2);
                var gTotalWeight = (totalWtBeforeObsMks + parseFloat(defaultObsnWt)).toFixed(2);

                $("#totalMks-" + recruit.id).text(gTotalMarks);
                $("#totalWt-" + recruit.id).text(gTotalWeight);

                //ui block end here
                if ((index + 1) >= recruitArr.length) {
                    App.unblockUI();
                    // console.log('stop here');
                }
                // console.log((index+1) +'/'+ recruitArr.length)
                // console.log(
                //     "markDependOnHundredPercent:" + markDependOnHundredPercent +
                //     " ,markDependOnDefaultPercent:" + markDependOnDefaultPercent +
                //     " ,defaultObsnMark:" + defaultObsnMark + " ,defaultObsnWt:" +
                //     defaultObsnWt, " ,totalMksBeforeObsMks:" + totalMksBeforeObsMks +
                //     " ,totalWtBeforeObsMks:" + totalWtBeforeObsMks + " ,gTotalMarks:" +
                //     gTotalMarks + " ,gTotalWeight:" + gTotalWeight
                // )
            });

        });


    });
</script>
