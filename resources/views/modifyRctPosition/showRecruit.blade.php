<br />
<div class="row">
    <div class="col-md-offset-3 col-md-6">
        @if (empty($lockInfoCi))
            <span class='label label-danger'>@lang('label.CI_PENDING_STATUS_MESSAGE_FOR_MODIFY_POSITION') </span>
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


</div>
@if (!empty($lockInfoCi))
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer">
                    <thead>
                        <tr>
                            <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                            <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                            <th class=" vcenter text-center" rowspan="3">@lang('label.SQUAD')</th>
                            <th class=" vcenter text-center" colspan="{!! count($eventWtDistrData) * 2 + 2 !!}">@lang('label.EVENT')</th>
                            <th class=" vcenter text-center"
                                colspan="{{ count($characterAssessmentWtDistrInfo) * 2 + 2 }}">
                                @lang('label.CHARACTER_ASSESSMENT')
                            </th>
                            <th class=" vcenter text-center" colspan="6">@lang('label.OBSERVATION_MARKS')</th>
                            <th class=" vcenter text-center" rowspan="2" colspan="2">@lang('label.G_TOTAL')</th>
                            <th class="vcenter text-center" rowspan="3">@lang('label.SYSTEM_POSITION')</th>
                            <th class="vcenter text-center" rowspan="3">@lang('label.CUSTOM_POSIION')</th>
                            <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                            <th class=" vcenter" rowspan="3">@lang('label.RECRUIT_NO')/@lang('label.NAME')</th>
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

                            <!-- show characterAssessment list -->
                            @if ($characterAssessmentWtDistrInfo->isNotEmpty())
                                @foreach ($characterAssessmentWtDistrInfo as $item)
                                    <th class="vcenter text-center" colspan="2">{{ $item->name }}</th>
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
                            
                            $totalMksBeforeObsn = (isset($eventWtDistrData) ? $eventWtDistrData->sum('mark') : 0) + ($characterAssessmentWtDistrInfo->isNotEmpty() ? $characterAssessmentWtDistrInfo->sum('mark') : 0) + (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0); //total mks range before ci obsn part
                            
                            $gTotalMks = (isset($eventWtDistrData) ? $eventWtDistrData->sum('mark') : 0) + ($characterAssessmentWtDistrInfo->isNotEmpty() ? $characterAssessmentWtDistrInfo->sum('mark') : 0) + ($observationWtDisArr->isNotEmpty() ? $observationWtDisArr->sum('mark') : 0);
                            
                            $gTotalWt = (isset($eventWtDistrData) ? $eventWtDistrData->sum('weight') : 0) + ($characterAssessmentWtDistrInfo->isNotEmpty() ? $characterAssessmentWtDistrInfo->sum('weight') : 0) + ($observationWtDisArr->isNotEmpty() ? $observationWtDisArr->sum('weight') : 0);
                            ?>


                            <!--show event wise distributed mark and weight-->
                            @if (!empty($eventWtDistrData))
                                <!-- check eventMksWtArr -->
                                @foreach ($eventWtDistrData as $eventId => $mks_wt)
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
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! isset($eventWtDistrData) ? Helper::numberFormat($eventWtDistrData->sum('mark')) : 0 !!})</span>
                                </th>

                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({!! isset($eventWtDistrData) ? Helper::numberFormat($eventWtDistrData->sum('weight')) : 0 !!})</span>
                                </th>


                                {{-- characterAssessment start --}}
                                @if ($characterAssessmentWtDistrInfo->isNotEmpty())
                                    @foreach ($characterAssessmentWtDistrInfo as $parameterId => $item)
                                        <th class="vcenter text-center">@lang('label.MKS')
                                            <span>({{ !empty($item->mark) ? Helper::numberFormat($item->mark) : 0 }})</span>
                                        </th>

                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({{ !empty($item->weight) ? Helper::numberFormat($item->weight) : 0 }})</span>
                                        </th>
                                    @endforeach
                                @endif

                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({{ $characterAssessmentWtDistrInfo->isNotEmpty() ? Helper::numberFormat($characterAssessmentWtDistrInfo->sum('mark')) : 0 }})</span>
                                </th>

                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({{ $characterAssessmentWtDistrInfo->isNotEmpty() ? Helper::numberFormat($characterAssessmentWtDistrInfo->sum('weight')) : 0 }})</span>
                                </th>
                                {{-- characterAssessment end --}}


                                {{-- RectOic Obsn mks range --}}
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({{ isset($observationWtDisArr[1]['mark']) ? Helper::numberFormat($observationWtDisArr[1]['mark']) : 0 }})</span>
                                </th>
                                {{-- RectOic Obsn wt range --}}
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({{ isset($observationWtDisArr[1]['weight']) ? Helper::numberFormat($observationWtDisArr[1]['weight']) : 0 }})</span>
                                </th>

                                {{-- SI Obsn mks range --}}
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({{ isset($observationWtDisArr[2]['mark']) ? Helper::numberFormat($observationWtDisArr[2]['mark']) : 0 }})</span>
                                </th>
                                {{-- SI Obsn wt range --}}
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({{ isset($observationWtDisArr[2]['weight']) ? Helper::numberFormat($observationWtDisArr[2]['weight']) : 0 }})</span>
                                </th>

                                {{-- Obsn mks range --}}
                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({{ isset($observationWtDisArr[3]['mark']) ? Helper::numberFormat($observationWtDisArr[3]['mark']) : 0 }})</span>
                                </th>
                                {{-- Obsn wt range --}}
                                <th class="vcenter text-center">@lang('label.WT')
                                    <span>({{ isset($observationWtDisArr[3]['weight']) ? Helper::numberFormat($observationWtDisArr[3]['weight']) : 0 }})</span>
                                </th>


                                <th class="vcenter text-center">@lang('label.MKS')
                                    <span>({!! Helper::numberFormat($gTotalMks) !!})</span>
                                </th>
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

                            @php
                                $sl=0;
                            @endphp
                    
                            @foreach ($recruitArr as $target)

                
                                <!-- foreach recruitArr -->
                                <tr>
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
                                                : null !!}
                                        </td>
                                        <td class="vcenter text-right">
                                            {!! isset($eventTotal[$target->id]['total_weight'])
                                                ? Helper::numberFormat($eventTotal[$target->id]['total_weight'])
                                                : null !!}

                                        </td>
                                    @endif


                                    {{-- characterAssmt start --}}
                                    @if (!empty($characterAssessmentWtDistrInfo))
                                        @foreach ($characterAssessmentWtDistrInfo as $characId => $value)
                                            <td class="vcenter text-right">{!! isset($characterAssessmentData[$target->id][$characId]['mark'])
                                                ? Helper::numberFormat($characterAssessmentData[$target->id][$characId]['mark'])
                                                : '--' !!}</td>

                                            <td class="vcenter text-right">{!! isset($characterAssessmentData[$target->id][$characId]['weight'])
                                                ? Helper::numberFormat($characterAssessmentData[$target->id][$characId]['weight'])
                                                : '--' !!}</td>
                                        @endforeach
                                    @endif

                                    <td class="vcenter text-right">{!! isset($characterAssessmentTotal[$target->id]['total_mark'])
                                        ? Helper::numberFormat($characterAssessmentTotal[$target->id]['total_mark'])
                                        : '--' !!}</td>

                                    <td class="vcenter text-right">{!! isset($characterAssessmentTotal[$target->id]['total_weight'])
                                        ? Helper::numberFormat($characterAssessmentTotal[$target->id]['total_weight'])
                                        : '--' !!}</td>
                                    {{-- characterAssmt end --}}

                                    {{-- RectOic Obsn recruit mark --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][1]['mark']) ? Helper::numberFormat($observationData[$target->id][1]['mark']) : '--' }}
                                    </td>

                                    {{-- RectOic Obsn recruit wt --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][1]['weight']) ? Helper::numberFormat($observationData[$target->id][1]['weight']) : '--' }}
                                    </td>

                                    {{-- Si Obsn recruit mark --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][2]['mark']) ? Helper::numberFormat($observationData[$target->id][2]['mark']) : '--' }}
                                    </td>

                                    {{-- Si Obsn recruit wt --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][2]['weight']) ? Helper::numberFormat($observationData[$target->id][2]['weight']) : '--' }}
                                    </td>


                                    {{-- Obsn recruit mark --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][3]['mark']) ? Helper::numberFormat($observationData[$target->id][3]['mark']) : '--' }}
                                    </td>

                                    {{-- Obsn recruit wt --}}
                                    <td class="vcenter text-right">
                                        {{ isset($observationData[$target->id][3]['weight']) ? Helper::numberFormat($observationData[$target->id][3]['weight']) : '--' }}
                                    </td>
                                    <?php
                                    $finalMarks = $finalWeight = 0;
                                    $readonly = null;
                                    
                                    $finalMarks =(isset($eventTotal[$target->id]['total_mark'])?$eventTotal[$target->id]['total_mark']:0 ) + 
                                                    (isset($characterAssessmentTotal[$target->id]['total_mark'])?$characterAssessmentTotal[$target->id]['total_mark']:0 ) +
                                                    (isset($observationTotalDataArr[$target->id]['total_mark'])?$observationTotalDataArr[$target->id]['total_mark']:0 ) ;
                                    
                                    $finalWeight =  (isset($eventTotal[$target->id]['total_weight'])?$eventTotal[$target->id]['total_weight']:0 ) + 
                                                    (isset($characterAssessmentTotal[$target->id]['total_weight'])?$characterAssessmentTotal[$target->id]['total_weight']:0 ) +
                                                    (isset($observationTotalDataArr[$target->id]['total_weight'])?$observationTotalDataArr[$target->id]['total_weight']:0 ) ;
        
                                    if (!empty($modifyLockInfo)) {
                                        $readonly = true;
                                    } else {
                                        $readonly = false;
                                    }
                                    ?>
                       
                                    <!-- show grand total marks-->
                                    <td class="vcenter text-center">
                                        {{ isset($finalMarks) ? Helper::numberFormat($finalMarks) : '' }}</span>
                                    </td>

                                    <!-- show grand total weight-->
                                    <td class="vcenter text-center">
                                        {{ isset($finalWeight) ? Helper::numberFormat($finalWeight) : '' }}
                                    </td>
                                    <td class="vcenter text-center">
                                        {{ isset($positionArr[$target->id]) ? $positionArr[$target->id] : '' }}

                                        {!! Form::hidden(
                                            'rct_system_position[' . $target->id . ']',
                                            !empty($positionArr[$target->id]) ? $positionArr[$target->id] : '',
                                            ['id' => 'rctSystemPosition-' . $target->id],
                                        ) !!}
                                    </td>
                                    <td class="vcenter text-center">
                                        {!! Form::text(
                                            'rct_position[' . $target->id . ']',
                                            isset($modifyPositionArr[$target->id]) ? $modifyPositionArr[$target->id] : $positionArr[$target->id],
                                            [
                                                'id' => 'rctPosition-' . $target->id,
                                                'class' => 'form-control integer-only text-right',
                                                $readonly,
                                            ],
                                        ) !!}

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

            @if (!empty($lockInfoCi))
                @if (empty($modifyLockInfo))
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
                @elseif(!empty($modifyLockInfo) && $modifyLockInfo->status == '1')
                    <div class="col-md-offset-5 col-md-5">

                        {{-- @if (!empty($lockInfoForNext) && $lockInfoForNext->status == '1')
                    <span class='label label-danger'>
                        @lang('label.CI_OBSN_MARKS_HAS_BEEN_LOCKED')
                    </span>
                @else --}}
                        @if (empty($request->battery_id) && empty($request->squad_id))
                            <a class="btn btn-md btn-danger tooltips" data-toggle="modal"
                                href="#unlockForMark-{!! $modifyLockInfo->id !!}" data-placement="top"
                                data-rel="tooltip" data-original-title="@lang('label.REQUEST_TO_UNLOCK')"><i
                                    class="fa fa-unlock text-white"></i>
                                @lang('label.REQUEST_TO_UNLOCK')
                            </a>
                        @endif
                        {{-- @endif --}}
                    </div>
                    <div id="unlockForMark-{!! $modifyLockInfo->id !!}" class="modal fade" tabindex="-1"
                        role="basic" aria-hidden="true">
                        {{ Form::hidden('lock_id', !empty($modifyLockInfo->id) ? $modifyLockInfo->id : null, ['id' => 'lockId']) }}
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
                                            <span>@lang('label.UNLOCK_INSTRUCTION_FOR_MODIFIED_POSITION_INFO') <span class="text-danger"> *</span></span>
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
                @elseif(!empty($modifyLockInfo) && $modifyLockInfo->status == '2')
                    <div class="col-md-6 col-md-offset-3">
                        <span class="label label-danger">
                            @lang('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_CI_BY') {!! $modifyLockInfo->rank . ' ' . $modifyLockInfo->full_name . '(' . $modifyLockInfo->official_name . ')' !!} @lang('label.AT') {!! Helper::dateTimeFormat($modifyLockInfo->locked_at) !!}
                        </span>
                    </div>
                @endif
            @endif

        </div>
    </div>

@endif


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


    });
</script>
