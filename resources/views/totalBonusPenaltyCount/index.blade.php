@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')

        <div class="portlet-body">
            <div class="row">
                <br /><br />
                <div class="col-md-12">
                    <div class="table-responsive" style="max-height: 600px;">
                        <table class="table table-bordered table-hover table-head-fixer-color" id="headerFixer">
                            <thead>
                                <tr>
                                    <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.ARMS_SVC')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                    <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>

                                    <th class=" vcenter text-center">@lang('label.PARTICIPATION_IN_COMPETITION_WT')</th>
                                    <th class=" vcenter text-center">@lang('label.FIRST_POSITION_WT')</th>
                                    <th class=" vcenter text-center">@lang('label.IMPRISONMENT_PENALTY_WT')</th>
                                    <th class=" vcenter text-center">@lang('label.CHARACTER_WARNING_PENALTY_WT')</th>
                                    <th class=" vcenter text-center">@lang('label.EXTRA_DRILL_PENALTY_WT')</th>
                                    <th class="vcenter text-center">@lang('label.ABSENT_PENALTY_WT')</th>
                                    <th class="vcenter text-center">@lang('label.TOTAL_BONUS_WT')</th>
                                    <th class="vcenter text-center">@lang('label.TOTAL_PENALTY_WT')</th>
                                    <th class="vcenter text-center">@lang('label.ADDITIONAL_WT')</th>

                                </tr>
                            </thead>


                            <tbody>

                                @if (!empty($recruitArr))
                                    <!-- check recruitArr -->
                                    <?php
                                    $sl = 0;

                                    ?>
                                    @foreach ($recruitArr as $target)
                                        <?php
                                        // dd($target);
                                        ?>

                                        <!-- foreach recruitArr -->
                                        <tr>
                                            <!--show recruit data-->
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">{!! $target->recruit_no !!}</td>
                                            {!! Form::hidden('recruit_number[' . $target->id . ']', $target->recruit_no, [
                                                'id' => 'recruitNo-' . $target->recruit_no,
                                            ]) !!}
                                            <td class="vcenter text-center">{!! $target->arms_service !!}</td>
                                            {{-- <td class="vcenter text-center">{!! $tradeList[$target->id] ?? null !!}</td> --}}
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


                                            {{-- For Participation in competition Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($bonusData[$target->id]['event_weight'])
                                                    ? Helper::numberFormat($bonusData[$target->id]['event_weight'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'event_weight[' . $target->id . ']',
                                                    isset($bonusData[$target->id]['event_weight']) ? $bonusData[$target->id]['event_weight'] : null,
                                                    ['id' => 'eventWeight-' . $target->id],
                                                ) !!}
                                            </td>


                                            {{-- For First Position Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($bonusData[$target->id]['first_position_wt'])
                                                    ? Helper::numberFormat($bonusData[$target->id]['first_position_wt'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'first_position_wt[' . $target->id . ']',
                                                    isset($bonusData[$target->id]['first_position_wt']) ? $bonusData[$target->id]['first_position_wt'] : null,
                                                    ['id' => 'firstPositionWt-' . $target->id],
                                                ) !!}
                                            </td>


                                            {{-- For Imprisonment Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($imprisonmentPenaltyData[$target->id]['total_weight'])
                                                    ? Helper::numberFormat($imprisonmentPenaltyData[$target->id]['total_weight'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'imprisonment_total_weight[' . $target->id . ']',
                                                    isset($imprisonmentPenaltyData[$target->id]['total_weight'])
                                                        ? $imprisonmentPenaltyData[$target->id]['total_weight']
                                                        : null,
                                                    ['id' => 'imprisonmentWeight-' . $target->id],
                                                ) !!}
                                            </td>

                                            {{-- For Character Warning Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($characterWarningPenaltyData[$target->id]['weight'])
                                                    ? Helper::numberFormat($characterWarningPenaltyData[$target->id]['weight'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'ch_warning_weight[' . $target->id . ']',
                                                    isset($characterWarningPenaltyData[$target->id]['weight'])
                                                        ? $characterWarningPenaltyData[$target->id]['weight']
                                                        : null,
                                                    ['id' => 'chWarningWeight-' . $target->id],
                                                ) !!}
                                            </td>


                                            {{-- For Extra Drill Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($extraDrillPenaltyData[$target->id]['per_day_weight'])
                                                    ? Helper::numberFormat($extraDrillPenaltyData[$target->id]['per_day_weight'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'extra_drill_weight[' . $target->id . ']',
                                                    isset($extraDrillPenaltyData[$target->id]['per_day_weight'])
                                                        ? $extraDrillPenaltyData[$target->id]['per_day_weight']
                                                        : null,
                                                    ['id' => 'extraDrillWeight-' . $target->id],
                                                ) !!}
                                            </td>



                                            {{-- For Absent Record Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($absentPenaltyData[$target->id]['total_weight'])
                                                    ? Helper::numberFormat($absentPenaltyData[$target->id]['total_weight'])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'absent_weight[' . $target->id . ']',
                                                    isset($absentPenaltyData[$target->id]['total_weight'])
                                                        ? $absentPenaltyData[$target->id]['total_weight']
                                                        : null,
                                                    ['id' => 'absentRecordWeight-' . $target->id],
                                                ) !!}
                                            </td>

                                            {{-- For Total Bonus Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($totalBonusWeightData[$target->id])
                                                    ? Helper::numberFormat($totalBonusWeightData[$target->id])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'total_bonus_weight[' . $target->id . ']',
                                                    isset($totalBonusWeightData[$target->id])
                                                        ? $totalBonusWeightData[$target->id]
                                                        : null,
                                                    ['id' => 'totalBonusWeight-' . $target->recruit_no],
                                                ) !!}
                                            </td>

                                            {{-- For Total Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($totalPenaltyWeightData[$target->id])
                                                    ? Helper::numberFormat($totalPenaltyWeightData[$target->id])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'total_penalty_weight[' . $target->id . ']',
                                                    isset($totalPenaltyWeightData[$target->id])
                                                        ? $totalPenaltyWeightData[$target->id]
                                                        : null,
                                                    ['id' => 'totalPenaltyWeight-' . $target->recruit_no],
                                                ) !!}
                                            </td>

                                            {{-- For Additional Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($totalAdditionalWeightData[$target->id])
                                                    ? Helper::numberFormat($totalAdditionalWeightData[$target->id])
                                                    : '0.00' !!} {!! Form::hidden(
                                                    'additional_weight[' . $target->id . ']',
                                                    isset($totalAdditionalWeightData[$target->id])
                                                        ? $totalAdditionalWeightData[$target->id]
                                                        : null,
                                                    ['id' => 'additionalWeight-' . $target->recruit_no],
                                                ) !!}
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


                    <div class="form-actions">
                        <div class="row">

                            {{-- @if (!empty($lockInfo)) --}}
                            <!-- check recruitArr-->
                            <?php
                            $sl = 0;
                            $disabled = !empty($lockInfo) ? 'disabled' : '';
                            $eventPartId = !empty($lockInfo) ? $lockInfo['id'] : null;
                            ?>

                            <?php
                            ?>
                            <!-- check lockInfo -->
                        </div>
                    </div>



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

@stop
