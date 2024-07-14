<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header clone-modal-header">
            <button type="button" class="btn white pull-right tooltips" data-dismiss="modal"
                title="@lang('label.CLOSE_THIS_POPUP')">@lang('label.CLOSE')</button>
            <h3 class="modal-title text-center">
                @lang('label.ADDITIONAL_WT_DETAILS')
            </h3>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-3 ">
                    @lang('label.TRAINING_YEAR') : <strong>{!! $finalArr['activeTrainingYearInfo']['name'] !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.BATCH'): <strong>{!! $finalArr['batchInfo']['name'] !!}</strong>
                </div>
                <div class="col-md-3">
                    @lang('label.TERM'): <strong>{!! $finalArr['termInfo']['name'] !!}</strong>
                </div>
             
                
            </div>
                  @if(!empty($recruitInfo))
                    <div class="row ">
                           <div class="col-md-3">
                           @lang('label.CHEST_NO'): <strong>{!! $recruitInfo->army_no !!}</strong>   
                        </div> 
                        
                        <div class="col-md-3"> @lang('label.RECRUIT_NO'): <strong>{!! $recruitInfo->recruit_no !!}</strong> </div>
                            <div class="col-md-4">
                                <span>@lang('label.NAME'): <strong>{!! $recruitInfo->full_name . ' (' . $recruitInfo->nick_name . ')' !!}</strong> </span>                              
                            </div>
                   
                        <div class="col-md-2">
                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                    style="width: 120px; height: 70px;">
                                    @if (!empty($recruitInfo->photo))
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $recruitInfo->photo !!}"
                                            alt="{!! $recruitInfo->full_name !!}" />
                                    @else
                                        <img width="50" height="60"
                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                            alt="{!! $recruitInfo->full_name !!}" />
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

               @endif
        
            <div class="row">
                <div class="col-md-6">
                    <span class="label label-sm label-success bold">@lang('label.BONUS')</span>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.CATEGORY')</th>
                                    <th class="text-center vcenter">@lang('label.WEIGHT')</th>
                                </tr>
                            </thead>
                            <tbody>  
                                <?php $sl = 0; ?>               
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.FIRST_IN_ANY_TEST')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($firstInTestMks)
                                                    ? Helper::numberFormat($firstInTestMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.BEST_PLAYER_IN_COMPETITION')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($bestPlayerInCompetitionMks)
                                                    ? Helper::numberFormat($bestPlayerInCompetitionMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.PARTICIPATION_IN_COMPETITION')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($participationInCompetitionMks)
                                                    ? Helper::numberFormat($participationInCompetitionMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.BEST_IN_CULTURAL_AZAAN_KERAT_COMPETITION')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($bestInCulturalCompetitionMks)
                                                    ? Helper::numberFormat($bestInCulturalCompetitionMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.OUTDOOR_EXERCISES_DRILLS_GIVING_CORRECT_ANSWERS')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($outdoorExerciseBonusMks)
                                                    ? Helper::numberFormat($outdoorExerciseBonusMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter" colspan="2">@lang('label.TOTAL_BONUS_WT')</td>
                                            <td class="text-center">
                                                {!! isset($totalBonusWeightData)
                                                    ? Helper::numberFormat($totalBonusWeightData)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="col-md-6">
                    <span class="label label-sm  label-danger  bold">@lang('label.PENALTY')</span>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.CATEGORY')</th>
                                    <th class="text-center vcenter">@lang('label.WEIGHT')</th>
                                </tr>
                            </thead>
                            <tbody>
                                    <?php $sl = 0; ?>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.IMPRISONMENT_PENALTY')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($imprisonmentPenaltyMks)
                                                    ? Helper::numberFormat($imprisonmentPenaltyMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.CHARACTER_WARNING_PENALTY')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($characterWarningPenaltyMks)
                                                    ? Helper::numberFormat($characterWarningPenaltyMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.EXTRA_DRILL_PENALTY')</td>

                                            {{-- For Extra Drill Penalty Weight --}}

                                            <td class="vcenter text-center">
                                                {!! isset($extraDrillPenaltyMks)
                                                    ? Helper::numberFormat($extraDrillPenaltyMks)
                                                    : '0.00' !!}
                                            </td>

                                        </tr>
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">@lang('label.ABSENT_PENALTY')</td>
                                            <td class="vcenter text-center">
                                                {!! isset($absentPenaltyMks)
                                                    ? Helper::numberFormat($absentPenaltyMks)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="vcenter" colspan="2">@lang('label.TOTAL_PENALTY_WT')</td>
                                            <td class="text-center">
                                                {!! isset($totalPenaltyWeightData)
                                                    ? Helper::numberFormat($totalPenaltyWeightData)
                                                    : '0.00' !!}
                                            </td>
                                        </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <span class="label label-sm label-primary bold">@lang('label.ADDITIONAL_WT')</span>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center vcenter">@lang('label.TOTAL_BONUS_WT')</th>
                                    <th class="text-center vcenter">@lang('label.TOTAL_PENALTY_WT')</th>
                                    <th class="text-center vcenter">@lang('label.ADDITIONAL_WT')</th>
                                </tr>
                            </thead>
                            <tbody>
                                        <tr>
                                            <td class="vcenter text-center">
                                                {!! isset($totalBonusWeightData)
                                                    ? Helper::numberFormat($totalBonusWeightData)
                                                    : '0.00' !!}
                                            </td>
                                            <td class="vcenter text-center">
                                                {!! isset($totalPenaltyWeightData)
                                                    ? Helper::numberFormat($totalPenaltyWeightData)
                                                    : '0.00' !!}
                                            </td>

                                            {{-- For Additional Weight --}}
                                            <td class="vcenter text-center">
                                                {!! isset($totalAdditionalWeightData)
                                                    ? Helper::numberFormat($totalAdditionalWeightData)
                                                    : '0.00' !!}
                                            </td>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
