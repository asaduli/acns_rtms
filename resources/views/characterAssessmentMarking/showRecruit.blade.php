<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if (!empty($pendingStatus))
            <span class='label label-danger'>@lang('label.CHARACTER_ASSESSMENT_PENDING_STATUS_MESSAGE') </span>
        @endif
    </div>
    <div class="col-md-offset-3 col-md-6">
        @if (empty($characterAssessmentInfo))
            <span class='label label-danger'>@lang('label.CHARACTER_ASSESSMENT_MARK_WT_PENDING_STATUS_MESSAGE') </span>
        @endif
    </div>
    @if (!empty($characterAssessmentInfo))
        @if (!empty($termArr))
            <div class="col-md-12 margin-bottom-10">
                @foreach ($termArr as $term)
                    <button class='btn btn-primary btn-circle' href="#showStatusModal" id="forwardedStatus"
                        data-id="{!! $term->id !!}" data-toggle="modal" title="">@lang('label.EVENT_STATUS')
                        {!! $term->name !!}</button>
                @endforeach
            </div>
        @endif
        <div class="col-md-12">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer" style="border-collapse: separate; border-spacing: 0px 1px;">
                    <thead>
                        <tr style="outline: 0.5px solid #c3c3c3;">
                            <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                            <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                            <th class=" vcenter text-center" rowspan="3">@lang('label.SQUAD')</th>
                            <th class=" vcenter text-center" colspan="{!! count($eventWtDistrData) * 2 + 2 !!}">
                                @lang('label.EVENT')</th>
                            <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.CHARACTER_ASSESSMENT')</th>
                            <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.G_TOTAL')</th>
                            <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                            <th class=" vcenter" rowspan="3">@lang('label.ARMY_NO')/@lang('label.NAME')</th>
                        </tr>
                        <tr>
                            <!-- show event name-->
                            @if (!empty($eventWtDistrData))
                                <!-- check eventMksWtArr -->
                                @foreach ($eventWtDistrData as $eventId => $val)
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
                            $gTotalMks = (isset($eventWtDistrData) ? $eventWtDistrData->sum('mark') : 0) + (isset($characterAssessmentInfo->mark) ? $characterAssessmentInfo->mark : 0);
                            $gTotalWt = (isset($eventWtDistrData) ? $eventWtDistrData->sum('weight') : 0) + (isset($characterAssessmentInfo->weight) ? $characterAssessmentInfo->weight : 0);
                            ?>
                            <!--show event wise distributed mark and weight-->
                            @if (!empty($eventWtDistrData))
                                <!-- check eventMksWtArr -->
                                @foreach ($eventWtDistrData as $eventId => $mks_wt)
                                    <!-- foreach eventMksWtArr -->
                                    <th class="vcenter text-center">@lang('label.MKS')
                                        <span>({{ isset($mks_wt['mark']) ? Helper::numberformat($mks_wt['mark']) : 0 }})</span>
                                    </th>
                                    <th class="vcenter text-center">@lang('label.WT')
                                        <span>({{ isset($mks_wt['weight']) ? Helper::numberformat($mks_wt['weight']) : 0 }})</span>
                                    </th>
                                @endforeach
                                <!-- end foreach eventMksWtArr -->
                                <!-- event wise total mark and weight header-->
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! isset($eventWtDistrData) ? Helper::numberFormat($eventWtDistrData->sum('mark')) : 0 !!})</span>
                                </th>
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({!! isset($eventWtDistrData) ? Helper::numberFormat($eventWtDistrData->sum('weight')) : 0 !!})</span>
                                </th>
                                <!-- oic observation mark and weight header-->
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({{ isset($characterAssessmentInfo->mark) ? Helper::numberformat($characterAssessmentInfo->mark) : 0 }})</span>
                                </th>
                                {!! Form::hidden(
                                    'mark_limit',
                                    isset($characterAssessmentInfo->mark) ? Helper::numberformat($characterAssessmentInfo->mark) : 0,
                                    ['id' => 'characterMarkLimit'],
                                ) !!}
                                <th class="vcenter text-center">@lang('label.WT') <span
                                        id="characterWt">({{ isset($characterAssessmentInfo->weight) ? Helper::numberformat($characterAssessmentInfo->weight) : 0 }})</span>
                                </th>
                                {!! Form::hidden(
                                    'weight_limit',
                                    isset($characterAssessmentInfo->weight) ? Helper::numberformat($characterAssessmentInfo->weight) : 0,
                                    ['id' => 'characterWeightLimit'],
                                ) !!}
                                <!-- show grand total mark and weight header-->

                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! Helper::numberFormat($gTotalMks) !!})</span>
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({!! Helper::numberFormat($gTotalWt) !!})</span>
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
                                // } elseif ($pendingStatusArr['pending'] == 0) {
                                //     $readonly = '';
                                // } else {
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
                                    <td class="vcenter text-center">{!! $squadList[$target->squad_id] !!}</td>

                                    {!! Form::hidden('recruit_id[]', $target->id, ['id' => 'recruitId-' . $target->id]) !!}
                                    <!--show recruit wise mark/weight data-->
                                    @if (!empty($eventWtDistrData))
                                        <!-- check eventMksWtArr -->
                                        @foreach ($eventWtDistrData as $eventId => $item)
                                            <!-- foreach eventMksWtArr -->
                                            <td class="vcenter text-right">{!! isset($markArr[$target->id][$eventId]['mark'])
                                                ? Helper::numberFormat($markArr[$target->id][$eventId]['mark'])
                                                : null !!}</td>
                                            <td class="vcenter text-right">{!! isset($markArr[$target->id][$eventId]['weight'])
                                                ? Helper::numberFormat($markArr[$target->id][$eventId]['weight'])
                                                : null !!}</td>
                                        @endforeach
                                        <!--show event wise total mark/weight data-->
                                        <td class="vcenter text-right">
                                            {!! isset($eventTotal[$target->id]['total_mark'])
                                                ? Helper::numberFormat($eventTotal[$target->id]['total_mark'])
                                                : null !!} {!! Form::hidden(
                                                'achieved_mark[' . $target->id . ']',
                                                isset($eventTotal[$target->id]['total_mark']) ? $eventTotal[$target->id]['total_mark'] : null,
                                                ['id' => 'achievedMark-' . $target->id],
                                            ) !!}
                                        </td>
                                        <td class="vcenter text-right">
                                            {!! isset($eventTotal[$target->id]['total_weight'])
                                                ? Helper::numberFormat($eventTotal[$target->id]['total_weight'])
                                                : null !!}
                                            {!! Form::hidden(
                                                'achieved_wt[' . $target->id . ']',
                                                isset($eventTotal[$target->id]['total_weight'])
                                                    ? Helper::numberFormatSpecial($eventTotal[$target->id]['total_weight'], 6)
                                                    : null,
                                                ['id' => 'achievedWt-' . $target->id],
                                            ) !!}
                                        </td>


                                        <td class="vcenter">
                                            {!! Form::text(
                                                'mark[' . $target->id . ']',
                                                isset($previousDataArr[$target->id]['mark']) ? Helper::numberFormat($previousDataArr[$target->id]['mark']) : null,
                                                [
                                                    'id' => 'characterMark-' . $target->id,
                                                    'class' => 'form-control integer-decimal-only text-right mark  donation-mark-wt ',
                                                    'data-rect-id' => $target->id,
                                                    'autocomplete' => 'off',
                                                   
                                                    // $readonly,
                                                ],
                                            ) !!}

                                        </td>


                                        <td class="vcenter">
                                            {!! Form::text(
                                                'weight[' . $target->id . ']',
                                                isset($previousDataArr[$target->id]['weight'])
                                                    ? Helper::numberFormat($previousDataArr[$target->id]['weight'])
                                                    : null,
                                                [
                                                    'id' => 'Weight-' . $target->id,
                                                    'class' => 'form-control integer-decimal-only text-right weight  donation-mark-wt',
                                                    'data-rect-id' => $target->id,
                                                    'autocomplete' => 'off',
                                                    'readonly',
                                                    'tabindex'=>-1
                                                ],
                                            ) !!}
                                            {!! Form::hidden(
                                                'weight[' . $target->id . ']',
                                                isset($previousDataArr[$target->id]['weight']) ? $previousDataArr[$target->id]['weight'] : null,
                                                ['id' => 'weight-six-digit-' . $target->id],
                                            ) !!}
                                        </td>


                                        <td class="vcenter text-center">
                                            @if (!empty($previousDataArr[$target->id]))
                                                @php
                                                    $total_mark =
                                                        ($previousDataArr[$target->id]['mark'] ?? 0) +
                                                        ($eventTotal[$target->id]['total_mark'] ?? 0);
                                                @endphp
                                                <!-- default show total achived mark. than show oic total mark thats save in database-->
                                                {!! Form::text(
                                                    'total_mark[' . $target->id . ']',
                                                    isset($total_mark) ? Helper::numberFormat($total_mark) : null,
                                                    [
                                                        'id' => 'totalMark-' . $target->id,
                                                        'class' => 'form-control text-right donation-mark-wt ',
                                                        'readonly',
                                                        'disabled',
                                                    ],
                                                ) !!}
                                            @else
                                                {!! Form::text(
                                                    'total_mark[' . $target->id . ']',
                                                    isset($eventTotal[$target->id]['total_mark']) ? Helper::numberFormat($eventTotal[$target->id]['total_mark']) : null,
                                                    ['id' => 'totalMark-' . $target->id, 'class' => 'form-control text-right width-100', 'readonly', 'disabled'],
                                                ) !!}
                                            @endif

                                        </td>

                                        <!-- show grand total weight-->

                                        <td class="vcenter text-center">
                                            @if (!empty($previousDataArr[$target->id]))
                                                @php
                                                    $total_weight =
                                                        ($previousDataArr[$target->id]['weight'] ?? 0.0) +
                                                        ($eventTotal[$target->id]['total_weight'] ?? 0.0);

                                                @endphp
                                                <!-- default show total achived mark. than show oic total mark thats save in database-->
                                                {!! Form::text(
                                                    'total_weight[' . $target->id . ']',
                                                    isset($total_weight) ? Helper::numberFormat($total_weight) : null,
                                                    [
                                                        'id' => 'totalWeight-' . $target->id,
                                                        'class' => 'form-control text-right donation-mark-wt',
                                                        'readonly',
                                                        'disabled',
                                                    ],
                                                ) !!}
                                            @else
                                                {!! Form::text(
                                                    'total_weight[' . $target->id . ']',
                                                    isset($eventTotal[$target->id]['total_weight'])
                                                        ? Helper::numberFormat($eventTotal[$target->id]['total_weight'])
                                                        : null,
                                                    [
                                                        'id' => 'totalWeight-' . $target->id,
                                                        'class' => 'form-control text-right donation-mark-wt',
                                                        'readonly',
                                                        'disabled',
                                                    ],
                                                ) !!}
                                            @endif

                                        </td>
                                    @endif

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
                                    <td class="vcenter">
                                    <a href="#showPunishmentModal" id="punishmentModal"
                                        data-id="{!! $target->id !!}" data-toggle="modal" data-toggle="tooltip" 
                                        title="Show Punishments">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                        <strong>{!! $target->army_no !!}</strong>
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
            @if (empty($pendingStatus) && empty($lockInfo))
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-5">
                            <button type="button" class="btn blue" id="saveAsDraft" value="1">
                                @lang('label.SAVE_AS_DRAFT')</button>


                            @if (empty($request->squad_id) && empty($request->battery_id))
                                <button type="button" class="btn green" id="submitBtn" value="2"
                                    data-remote="false">
                                    @lang('label.LOCK_AND_FORWARD')</button>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif(isset($lockInfo))
                <div class="col-md-offset-5 col-md-5">
                    @canany(['br_oic', 'rect_oic'])
                        @if (empty($brOicMarkingLockStatus))
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $lockInfo->id !!}" data-placement="top" data-rel="tooltip"
                                data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        @else
                            <span class='label label-danger'>
                                @lang('label.OBSERVATION_MARK_HAS_BEEN_LOCKED')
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
                                <button type="button" class="close" data-dismiss="modal"
                                    aria-hidden="true"></button>
                                <h4 class="modal-title">@lang('label.REQUEST_TO_UNLOCK')</h4>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="request-to-unlock">
                                            <i class="fa fa-exclamation-triangle fa-fw"></i>@lang('label.ALERT_MESSAGE_FOR_MUTUAL_ASSESSMENT_COMD')
                                        </div>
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
            @elseif(!empty($lockInfo) && $lockInfo->status == '2')
                <div class="col-md-12">
                    <span class="label label-danger">
                        @lang('label.REQUESTED_TO_CI_BY') {!! $lockInfo->rank . ' ' . $lockInfo->full_name . '(' . $lockInfo->official_name . ')' !!} @lang('label.AT') {!! date('Y-m-d H:i:s') !!}
                    </span>
                </div>
            @endif
        </div>

    @endif
</div>
<!-- Modal start -->
<div class="modal fade" id="showStatusModal" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showStatus"></div>
</div>
<!-- Modal end-->

<!-- Punishment Modal start -->
<div class="modal fade" id="showPunishmentModal" tabindex="-1" role="basic" aria-hidden="true">
    <div id="showPunishment"></div>
</div>
<!-- Punishment Modal end-->

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

<script type='text/javascript'>
$(document).ready(function(){
    $('#punishmentModal').tooltip(); 
});
</script>
