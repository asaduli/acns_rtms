<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if ($pendingStatusArr['pending'] != 0)
            <span class='label label-danger'>@lang('label.PENDING_STATUS_MESSAGE') </span>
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

    {{-- <?php

    // dd($lockInfo);
    ?> --}}


    <br /><br />
    <div class="col-md-12">
        <div class="table-responsive" style="max-height: 600px;">
            <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer">
                <thead>
                    <tr>
                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.ARMS_SVC')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.SQUAD')</th>
                        <th class=" vcenter text-center" colspan="{!! count($eventMksWtArr) * 2 + 2 !!}">
                            @lang('label.EVENT')</th>
                        <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.SQUAD_INSTR_OBSN')</th>
                        <th class=" vcenter text-center" rowspan="2" colspan="1">@lang('label.G_TOTAL')</th>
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
                    </tr>
                    <tr>
                        <?php
                        //calculation grand total  wt

                        $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset( $instructorAssmtInfo->weight ) ?  $instructorAssmtInfo->weight  : 0);
                        ?>
                        <!--show event wise distributed mark and weight-->
                        @if (!empty($eventMksWtArr))
                            <!-- check eventMksWtArr -->
                            @foreach ($eventMksWtArr as $eventId => $mks_wt)
                                <!-- foreach eventMksWtArr -->
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! $mks_wt['mark'] ?? 0 !!})</span>
                                </th>
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({!! $mks_wt['weight'] ?? 0 !!})</span>
                                </th>
                            @endforeach
                            <!-- end foreach eventMksWtArr -->
                            <!-- event wise total mark and weight header-->
                            <th class="vcenter text-center">@lang('label.MKS') <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span>
                            </th>
                            <!-- oic observation mark and weight header-->
                            {{-- <th class="vcenter text-center">@lang('label.MKS') <span
                                    id="obsnMks">({!! $observationInfo->oic_mark ?? 0 !!})</span></th>
                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id="obsnWt">({!! $observationInfo->oic_weight ?? 0 !!})</span></th> --}}

                            <!-- Battery Instructor obsn mark and weight header -->

                            <th class="vcenter text-center" rowspan="2">@lang('label.SQUAD_POSITION') </th>
                            <th class="vcenter text-center">@lang('label.WT') <span id="instrObsnWt">({!! $instructorAssmtInfo->weight ?? 0 !!})</span></th>

                            <!-- show grand total mark and weight header-->
                            {{-- <th class="vcenter text-center">@lang('label.MKS') <span>({!! Helper::numberFormat($gTotalMks) !!})</span>
                            </th> --}}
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
                            if (!empty($lockInfo)) {
                                $readonly = 'readonly';
                                $disable =  'disabled';
                            } elseif ($pendingStatusArr['pending'] == 0) {
                                $readonly = '';
                                $disable = '';
                            } else {
                                $readonly = 'readonly';
                                $disable =  'disabled';
                            }
                            ?>
                            @foreach ($recruitArr as $target)
                                <!-- foreach recruitArr -->
                                <tr>
                                    <!--show recruit data-->
                                    <td class="vcenter">{!! ++$sl !!}</td>
                                    <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                                    {!! Form::hidden('recruit_number[' . $target->id . ']', $target->recruit_no, [
                                        'id' => 'recruitNo-' . $target->recruit_no,
                                    ]) !!}
                                    <td class="vcenter text-center">{!! $target->arms_service !!}</td>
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
                                    <td class="vcenter">{!! $target->full_name . ' (' . $target->nick_name . ')' !!}</td>
                                    <td class="vcenter text-center" rowspan="">{!! $squadList[$target->squad_id] !!}</td>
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
                                                'achieved_mark[' . $target->id . ']',
                                                isset($totalMark[$target->id]['event_total_mark']) ? $totalMark[$target->id]['event_total_mark'] : null,
                                                ['id' => 'achievedMark-' . $target->id],
                                            ) !!}
                                        </td>
                                        <td class="vcenter text-right">
                                            {!! isset($totalMark[$target->id]['event_total_weight'])
                                                ? Helper::numberFormat($totalMark[$target->id]['event_total_weight'])
                                                : null !!} {!! Form::hidden(
                                                'achieved_wt[' . $target->id . ']',
                                                isset($totalMark[$target->id]['event_total_weight']) ? $totalMark[$target->id]['event_total_weight'] : null,
                                                ['id' => 'achievedWt-' . $target->id],
                                            ) !!}
                                        </td>
                                        {{-- <!-- oic put observation mark and weight-->
                                    <td class="vcenter text-right">
                                        {!! Form::text(
                                            'oic_mark[' . $target->id . ']',
                                            isset($previousDataArr['oic_sign'][$target->id]) && isset($previousDataArr['oic_mark'][$target->id])
                                                ? $previousDataArr['oic_sign'][$target->id] . $previousDataArr['oic_mark'][$target->id]
                                                : null,
                                            [
                                                'id' => 'oicMark-' . $target->id,
                                                'class' => 'form-control interger-decimal-only text-right
                                                                                                            mark donation-mark-wt',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!} {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}
                                    </td>
                                    <td class="vcenter text-right">
                                        {!! Form::hidden(
                                            'oic_weight[' . $target->id . ']',
                                            isset($previousDataArr['oic_weight'][$target->id]) ? $previousDataArr['oic_weight'][$target->id] : null,
                                            ['id' => 'oicWeight_3-' . $target->id],
                                        ) !!}

                                        {!! Form::text(
                                            'oic_weight_2[' . $target->id . ']',
                                            isset($previousDataArr['oic_weight'][$target->id])
                                                ? Helper::numberformat($previousDataArr['oic_weight'][$target->id])
                                                : null,
                                            [
                                                'id' => 'oicWeight_2-' . $target->id,
                                                'class' => 'form-control text-right donation-mark-wt',
                                                'autocomplete' => 'off',
                                                'readonly',
                                            ],
                                        ) !!}
                                    </td>
 --}}

                                        {{-- Start:: OIC put Battery Instructor Mark and Weight --}}


                                        <td class="vcenter text-right">


                                            {{--
                                        {!! Form::text(
                                            'oic_mark[' . $target->id . ']',
                                            isset($previousDataArr['oic_sign'][$target->id]) && isset($previousDataArr['oic_mark'][$target->id])
                                                ? $previousDataArr['oic_sign'][$target->id] . $previousDataArr['oic_mark'][$target->id]
                                                : null,
                                            [
                                                'id' => 'oicMark-' . $target->id,
                                                'class' => 'form-control interger-decimal-only text-right mark donation-mark-wt',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!} {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}



                                        {!! Form::select('battery_tier_id', $coyTierList, Request::get('battery_tier_id'), [
                                            'class' => 'form-control
                                                                                                                                                                                                                                                                                                            js-source-states',
                                            'id' => 'oicMark-' . $target->id,,
                                        ]) !!} --}}


                                            {{-- {!! Form::text('battery_tier_id', null, ['id' => 'lll', 'class' => 'form-control interger-decimal-only text-right mark donation-mark-wt',
                                        'data-rect-id' => $target->id,
                                        'autocomplete' => 'off',
                                        $readonly, ])!!} --}}

                                            {{-- {!! Form::text(
                                            'oic_mark[' . $target->id . ']',
                                            isset($previousDataArr['oic_sign'][$target->id]) && isset($previousDataArr['oic_mark'][$target->id])
                                                ? $previousDataArr['oic_sign'][$target->id] . $previousDataArr['oic_mark'][$target->id]
                                                : null,
                                            [
                                                'id' => 'oicMark-' . $target->id,
                                                'class' => 'form-control interger-decimal-only text-right mark donation-mark-wt',
                                                'data-rect-id' => $target->id,
                                                'autocomplete' => 'off',
                                                $readonly,
                                            ],
                                        ) !!} {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}
 --}}


                                            {{-- {!! Form::select('battery_tier_id', $coyTierList, Request::get('battery_tier_id'), [
                                            'class' => 'form-control interger-decimal-only text-right mark donation-mark-wt',
                                                                                                                                                                                                                                                                                                                                                    js-source-states',
                                            'id' => 'oicMark-' . $target->id,
                                            ,
                                        ]) !!} --}}

                                            {!! Form::select(
                                                'battery_tier_id',
                                                $coyTierList,
                                                isset($previousDataArr['battery_tier_id'][$target->id])
                                                    ? $previousDataArr['battery_tier_id'][$target->id] . $previousDataArr['battery_tier_id'][$target->id]
                                                    : null,
                                                [
                                                    'id' => 'weight-' . $target->id,
                                                    'class' => 'form-control js-source-states weight w-75',
                                                    'data-rect-id' => $target->id,
                                                    'autocomplete' => 'off',
                                                    $disable,
                                                ],
                                            ) !!}


                                            {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}

                                        </td>
                                        <td class="vcenter text-right">






                                            {!! Form::text(
                                                'instr_weight[' . $target->id . ']',
                                                isset($previousDataArr['weight'][$target->id])
                                                    ? Helper::numberformat($previousDataArr['weight'][$target->id])
                                                    : null,
                                                [
                                                    'id' => 'insrtWeight-' . $target->id,
                                                    'class' => 'form-control interger-decimal-only text-right  w-75 instr-wt',
                                                    'data-rect-id' => $target->id,
                                                    $readonly,
                                                ],
                                            ) !!}


                                            {{-- {!! Form::text(
                                            'weight_2[' . $target->id . ']',
                                            isset($recruitArr['prevDataArr']['weight'][$target->id])
                                                ? Helper::numberformatSpecial($recruitArr['prevDataArr']['weight'][$target->id], 2)
                                                : null,
                                            ['id' => 'weight_2-' . $target->id, 'class' => 'form-control integer-decimal-only text-right w-75', 'readonly'],
                                        ) !!} --}}


                                        </td>

                                        {{-- End::  OIC put Battery Instructor Mark and Weight --}}


                                        <!-- show grand total mark and weight-->
                                        {{-- <td class="vcenter text-center">
                                        @if (!empty($previousDataArr))
                                            <!-- default show total achived mark. than show oic total mark thats save in database-->
                                            {!! Form::text(
                                                'total_mark[' . $target->id . ']',
                                                isset($previousDataArr['oic_total_mark'][$target->id]) ? $previousDataArr['oic_total_mark'][$target->id] : null,
                                                ['id' => 'totalMark-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                            ) !!}
                                        @else
                                            {!! Form::text(
                                                'total_mark[' . $target->id . ']',
                                                isset($totalMark[$target->id]['event_total_mark'])
                                                    ? Helper::numberFormat($totalMark[$target->id]['event_total_mark'])
                                                    : null,
                                                ['id' => 'totalMark-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                            ) !!}
                                        @endif
                                    </td> --}}
                                        <td class="vcenter text-center">
                                            @if (!empty($previousDataArr))
                                                <!-- default show total achived mark. than show oic total mark thats save in database-->
                                                {!! Form::text(
                                                    'total_weight[' . $target->id . ']',
                                                    isset($previousDataArr['inst_total_weight'][$target->id])
                                                        ? $previousDataArr['inst_total_weight'][$target->id]
                                                        : null,
                                                    ['id' => 'totalWeight-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                                ) !!}


                                                {{-- {!! Form::text(
                                                'all_inst_weight_2[' . $target->id . ']',
                                                isset($previousDataArr['all_inst_weight'][$target->id])
                                                    ? Helper::numberformat($previousDataArr['all_inst_weight_2'][$target->id])
                                                    : null,
                                                [
                                                    'id' => 'allInstWeight_2-' . $target->id,
                                                    'class' => 'form-control interger-decimal-only text-right  w-75',
                                                    'data-rect-id' => $target->id,
                                                    $readonly,
                                                ],
                                            ) !!} --}}
                                            @else
                                                {!! Form::text(
                                                    'total_weight[' . $target->id . ']',
                                                    isset($totalMark[$target->id]['event_total_weight'])
                                                        ? Helper::numberFormat($totalMark[$target->id]['event_total_weight'])
                                                        : null,
                                                    ['id' => 'totalWeight-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                                ) !!}
                                            @endif
                                        </td>
                                    @endif
                                    <td class="vcenter text-center">
                                        @if (!empty($previousDataArr))
                                            @if (!empty($previousDataArr['inst_total_weight'][$target->id]))
                                                {!! !empty($positionArr[$previousDataArr['inst_total_weight'][$target->id]])
                                                    ? $positionArr[$previousDataArr['inst_total_weight'][$target->id]]
                                                    : '' !!}
                                            @endif
                                        @else
                                            @if (!empty($totalMark[$target->id]['event_total_weight']))
                                                {!! !empty($positionArr[Helper::numberFormat($totalMark[$target->id]['event_total_weight'])])
                                                    ? $positionArr[Helper::numberFormat($totalMark[$target->id]['event_total_weight'])]
                                                    : '' !!}
                                            @endif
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
        {{-- @if ($pendingStatusArr['pending'] == 0 && empty($lockInfo))
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-5 col-md-5">
                        <button type="button" class="btn blue" id="saveAsDraft" value="1">
                            @lang('label.SAVE_AS_DRAFT')</button>

                        @if (empty($request->squad_id))
                            <button type="button" class="btn green" id="submitBtn" value="2"
                                data-remote="false">
                                @lang('label.SUBMIT_TO_CI')</button>
                        @endif
                    </div>
                </div>
            </div>
        @elseif(!empty($lockInfo) && $lockInfo->status == '1')
            <div class="col-md-offset-5 col-md-5">
                <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                    href="#unlockForMark-{!! $lockInfo->id !!}" data-placement="top" data-rel="tooltip"
                    data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i class="fa fa-unlock text-white"></i>
                    @lang('label.REQUEST_TO_UNLOCK')
                </a>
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
                    @lang('label.REQUESTED_TO_CI_BY') {!! $lockInfo->rank . ' ' . $lockInfo->full_name . '(' . $lockInfo->official_name . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                </span>
            </div>
        @endif --}}

        <div class="form-actions">
            <div class="row">

                {{-- @if (!empty($lockInfo)) --}}
                <!-- check recruitArr-->
                <?php
                $sl = 0;
                $disabled = !empty($lockInfo) ? 'disabled' : '';
                $eventPartId = !empty($lockInfo) ? $lockInfo['id'] : null;
                ?>


                {{-- Save-Lock and Submit for Coy Comd --}}

                <?php

// dd($request->all());


                ?>


                @if ($request->coy_role_id == 3)

                {{-- <?php
                // dd($lockInfo['coy_comd_status']);

                ?> --}}

                    @if (empty($lockInfo['coy_comd_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_comd_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_comd_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $recruitArr['lockInfo']->rank .
                                    ' ' .
                                    $recruitArr['lockInfo']->full_name .
                                    '(' .
                                    $recruitArr['lockInfo']->official_name .
                                    ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Coy Admin JCO --}}

                @if ($request->coy_role_id == 4)



                    @if (empty($lockInfo['coy_admin_jco_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_admin_jco_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_admin_jco_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif


                {{-- Save-Lock and Submit for Coy Training Incharge --}}


                @if ($request->coy_role_id == 5)

                    @if (empty($lockInfo['coy_trg_incharge_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_trg_incharge_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_trg_incharge_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Coy Training Coordinator --}}


                @if ($request->coy_role_id == 6)

                    @if (empty($lockInfo['coy_trg_coord_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_trg_coord_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['coy_trg_coord_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Squad PT --}}


                @if ($request->coy_role_id == 7)

                    @if (empty($lockInfo['pl_pt_instr_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_pt_instr_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_pt_instr_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Squad Drill --}}

                @if ($request->coy_role_id == 8)

                    @if (empty($lockInfo['pl_drill_instr_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_drill_instr_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_drill_instr_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Squad BMR --}}

                @if ($request->coy_role_id == 9)

                    @if (empty($lockInfo['pl_bmr_instr_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_bmr_instr_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_bmr_instr_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                {{-- Save-Lock and Submit for Squad Weapon --}}

                @if ($request->coy_role_id == 10)

                    @if (empty($lockInfo['pl_wpn_instr_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_wpn_instr_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_wpn_instr_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif


                {{-- Save-Lock and Submit for Squad Tac --}}

                @if ($request->coy_role_id == 12)

                    @if (empty($lockInfo['pl_tac_instr_status']))
                        <!-- check lockInfo -->
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>
                            @canany(['trg_branch_oic', 'branch_oic'])
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.SUBMIT_TO_BN_COMDR')</button>
                            @endcanany

                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_tac_instr_status'] == '1')
                        <div class="col-md-offset-5 col-md-5">
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $eventPartId !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        </div>
                        <div id="unlockForMark-{!! $eventPartId !!}" class="modal fade" tabindex="-1"
                            role="basic" aria-hidden="true">
                            {{ Form::hidden('event_part_id', $eventPartId, ['id' => 'eventPartId']) }}
                            {{ Form::hidden('status', 2, ['id' => 'status']) }}
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true"></button>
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
                                        <button type="button" class="btn green"
                                            id="unlockReqBtn">@lang('label.SEND_REQUEST')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($lockInfo) && $lockInfo['pl_tac_instr_status'] == '2')
                        <div class="col-md-12">
                            <span class="label label-danger">
                                @lang('label.REQUESTED_TO_OIC_BY') {!! $lockInfo['rank'] . ' ' . $lockInfo['full_name'] . '(' . $lockInfo['official_name'] . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                            </span>
                        </div>
                    @endif

                @endif

                <!-- check lockInfo -->
            </div>
        </div>



    </div>
</div>
<!-- Modal start -->
<div class="modal fade" id="showStatusModal" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showStatus"></div>
</div>
<!-- Modal end-->
{!! Form::close() !!}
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
