<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if ($pendingStatusArr['pending'] != 0)
            <span class='label label-danger'>@lang('label.COY_INSTR_PENDING_STATUS_MESSAGE') </span>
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
            <table class="table table-bordered table-hover table-head-fixer-color z-in-10" id="headerFixer">
                <thead>
                    <tr>
                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.CHEST_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                        <th class=" vcenter text-center" rowspan="3">@lang('label.PLATOON')</th>
                        <th class=" vcenter text-center" colspan="{!! count($eventMksWtArr) * 2 + 2 !!}">
                            @lang('label.EVENT')</th>
                        <th class=" vcenter text-center" rowspan="2" colspan="3">@lang('label.COMPANY_INSTR_OBSN')</th>
                        {{-- <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.COMPANY_INSTR_OBSN')</th> --}}
                        <th class=" vcenter text-center" rowspan="2" colspan="1">@lang('label.G_TOTAL')</th>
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
                    </tr>
                    <tr>
                        <?php
                        //calculation grand total mks and wt

                        $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($instructorAssmtInfo->weight) ? $instructorAssmtInfo->weight : 0);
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
                                    <span>({!! Helper::numberformat($mks_wt['weight']) ?? 0 !!})</span>
                                </th>
                            @endforeach
                            <!-- end foreach eventMksWtArr -->
                            <!-- event wise total mark and weight header-->
                            <th class="vcenter text-center">@lang('label.MKS') <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span>
                            </th>


                            <!-- Company Instructor obsn mark and weight header -->

                            <th class="vcenter text-center" rowspan="2">@lang('label.RECRUIT_POSITION')</th>
                            <th class="vcenter text-center" rowspan="2">@lang('label.COMPANY_POSITION')</th>
                            <th class="vcenter text-center">@lang('label.WT') <span
                                    id="instrObsnWt">({!! isset($instructorAssmtInfo->weight) ? Helper::numberFormat($instructorAssmtInfo->weight) : 0 !!})</span></th>

                            <!-- show grand total mark and weight header-->
                            {{-- <th class="vcenter text-center">@lang('label.MKS') <span>({!! Helper::numberFormat($gTotalMks) !!})</span>
                            </th> --}}
                            <th class="vcenter text-center">@lang('label.WT') <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : 0 !!})</span>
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
                            $disable = 'disabled';
                        } elseif ($pendingStatusArr['pending'] == 0) {
                            $readonly = '';
                            $disable = '';
                        } else {
                            $readonly = 'readonly';
                            $disable = 'disabled';
                        }
                        ?>
                        @foreach ($recruitArr as $target)
                            <!-- foreach recruitArr -->
                            <tr>
                                <!--show recruit data-->
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">{!! $target->army_no !!}</td>
                                <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                                {!! Form::hidden('chest_number[' . $target->id . ']', $target->army_no, [
                                    'id' => 'recruitNo-' . $target->army_no,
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
                                <td class="vcenter">{!! $target->full_name . (!empty($recruit->nick_name) ?' (' . $recruit->nick_name . ')':'' ) !!}</td>
                                <td class="vcenter text-center" rowspan="">{!! $platoonList[$target->platoon_id] !!}</td>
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
                                            : null !!}
                                         {!! Form::hidden( 'achieved_wt[' . $target->id . ']',isset($totalMark[$target->id]['event_total_weight']) ? Helper:: numberformatSpecial($totalMark[$target->id]['event_total_weight'] , 6) : null, ['id' => 'achievedWt-' . $target->id], ) !!}
                                    </td>
                                    <td class="vcenter text-right">
                                        {!! Form::text(
                                            'rct_position[' . $target->id . ']',  isset($previousDataArr['rct_position'][$target->id])
                                                ? $previousDataArr['rct_position'][$target->id]
                                                : null,
                                            [
                                                'id' => 'rctPosition-' . $target->id,
                                                'class' => 'form-control integer-only text-right  w-75 rct-position',
                                                'data-rect-id' => $target->id,
                                                $disable,
                                            ],
                                        ) !!}
                                    </td>

                                    <td class="vcenter text-right">
                                        {!! Form::select(
                                            'company_tier_id[' . $target->id . ']',
                                            $coyTierList,
                                            isset($previousDataArr['company_tier_id'][$target->id]) ? $previousDataArr['company_tier_id'][$target->id] : null,
                                            [
                                                'id' => 'tierId-' . $target->id,
                                                'class' => 'form-control coy-tier-id obsn-mark-width',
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
                                                'class' => 'form-control integer-decimal-only text-right  w-75 instr-wt',
                                                'data-rect-id' => $target->id,
                                                $disable,
                                            ],
                                        ) !!}
                                        {!! Form::hidden( 'instr_weight[' . $target->id . ']',isset($previousDataArr['weight'][$target->id]) ? $previousDataArr['weight'][$target->id]: null, ['id' => 'insrtWeight6Digit-' . $target->id], ) !!}
                                    </td>


                                    <td class="vcenter text-center">
                                        @if (!empty($previousDataArr))
                                            <!-- default show total achived mark. than show oic total mark thats save in database-->
                                            {!! Form::text( 'total_weight[' . $target->id . ']',
                                                isset($previousDataArr['inst_total_weight'][$target->id]) ? Helper::numberFormat($previousDataArr['inst_total_weight'][$target->id]) : null,
                                                ['id' => 'totalWeight-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                            ) !!}

                                    {!! Form::hidden( 'total_weight[' . $target->id . ']',isset($previousDataArr['inst_total_weight'][$target->id]) ? $previousDataArr['inst_total_weight'][$target->id]: null, ['id' => 'totalWeight6Digit-' . $target->id], ) !!}
                                        @else
                                            {!! Form::text(
                                                'total_weight[' . $target->id . ']',
                                                isset($totalMark[$target->id]['event_total_weight'])
                                                    ? Helper::numberFormat($totalMark[$target->id]['event_total_weight'])
                                                    : null,
                                                ['id' => 'totalWeight-' . $target->id, 'class' => 'form-control text-right donation-mark-wt', 'readonly'],
                                            ) !!}
                                               {!! Form::hidden( 'total_weight[' . $target->id . ']',isset($totalMark[$target->id]['event_total_weight']) ? Helper:: numberformatSpecial ($totalMark[$target->id]['event_total_weight'], 6): null, ['id' => 'totalWeight6Digit-' . $target->id], ) !!}
                                        @endif

                                    </td>
                                @endif
                                <td class="vcenter text-center">
                                    @if (isset($previousDataArr['inst_total_weight'][$target->id]))
                                        @if (!empty($previousDataArr['inst_total_weight'][$target->id]))
                                            {!! !empty($positionArr[$previousDataArr['inst_total_weight'][$target->id]])
                                                ? $positionArr[$previousDataArr['inst_total_weight'][$target->id]]
                                                : '' !!}
                                        @endif
                                    @else
                                        @if (!empty($totalMark[$target->id]['event_total_weight']))
                                            {!! !empty($positionArr[(string)$totalMark[$target->id]['event_total_weight']])
                                                ? $positionArr[(string)$totalMark[$target->id]['event_total_weight']]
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

        @if ($pendingStatusArr['pending'] == 0 && empty($lockInfo))
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-5 col-md-5">
                        <button type="button" class="btn blue" id="saveAsDraft" value="1">
                            @lang('label.SAVE_AS_DRAFT')</button>

                        {{-- @if (empty($request->platoon_id)) --}}

                        @canany(['trg_cell_oic'])
                            <button type="button" class="btn green" id="submitBtn" value="2" data-remote="false">
                                @lang('label.LOCK_AND_FORWARD')</button>
                        @endcanany

                        {{-- @endif --}}
                    </div>
                </div>
            </div>
        @elseif(!empty($lockInfo) && $lockInfo->status == '1')
            <div class="col-md-offset-5 col-md-5">

                @canany(['trg_cell_oic'])
                    @if (is_null($lockStatus))
                        <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                            href="#unlockForMark-{!! $lockInfo->id !!}" data-placement="top" data-rel="tooltip"
                            data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i class="fa fa-unlock text-white"></i>
                            @lang('label.REQUEST_TO_UNLOCK')
                        </a>
                    @else
                        <span class='label label-danger'>
                            @lang('label.BN_COMDT_MARKS_HAS_BEEN_LOCKED')
                        </span>
                    @endif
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
                                    <div class="request-to-unlock">
                                        <i class="fa fa-exclamation-triangle fa-fw"></i> @lang('label.ALERT_MESSAGE_FOR_ALL_INST_ASSESSMENT')
                                    </div>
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
                    @lang('label.REQUESTED_TO_BN_COMD_BY') {!! $lockInfo->rank . ' ' . $lockInfo->full_name . '(' . $lockInfo->official_name . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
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
{!! Form::close() !!}

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $("#headerFixer").tableHeadFixer();

        $(document).on("keyup", ".mark", function() {
            var recruitId = $(this).data('rect-id');
            $('#oicMark-' + recruitId).css({
                'border-color': '#E1E1E1'
            });
        });

        $('.coy-tier-id').on('mousedown', function(e){
	        e.preventDefault();
        })
    });
</script>
