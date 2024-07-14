<table>
    <thead>
        <tr>
            <th colspan="13" rowspan="2"
                style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                @lang('label.TERM_WISE_RESULT')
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
                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request['training_year_id']] }}</span> |
                <span>@lang('label.BATCH'): {{ $batchList[$request['batch_id']] }}</span> |
                <span>@lang('label.TERM'): {{ $termList[request()->term_id]}}</span> |
                <span>@lang('label.COMPANY'):  {{ !empty($request->company_id) ? $companyList[$request->company_id] : __('label.ALL') }}</span> |
                <span>@lang('label.PLATOON'):  {{ !empty($request->platoon_id) ? $platoonList[$request->platoon_id] : __('label.ALL') }}</span>

            </th>
        </tr>
        <tr></tr>
        <tr>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.SL_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.PHOTO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.CHEST_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.RECRUIT_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.NAME')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.COMPANY')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.PLATOON')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.TRADE')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                colspan="{{ count($eventMksWtArr) * 2 + 2 }}">@lang('label.EVENT')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                colspan="{{ count($instructorList) + 2 }}">@lang('label.CHARACTER_ASSESSMENT') </th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="2">@lang('label.BN_COMD_OBSN')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="2">@lang('label.DY_COMDT_OBSN')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="2">@lang('label.COMDT_OBSN')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="2">@lang('label.TOTAL')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.BONUS')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.PENALTY')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.ADDL_WT')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.TERM_TOTAL_WT')</th>
            <th
                style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"rowspan="3">
                @lang('label.POSITION')</th>
        </tr>
        <tr>
            <!-- show event name-->
            @if (!empty($eventMksWtArr))
                <!-- check eventMksWtArr -->
                @foreach ($eventMksWtArr as $eventId => $val)
                    <!-- foreach eventMksWtArr -->
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        colspan="2">{{isset($eventList[$eventId]) ? $eventList[$eventId]:null }}</th>
                @endforeach
                <!-- end foreach eventMksWtArr -->
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    colspan="2">@lang('label.TOTAL')</th>
            @endif
            <!-- end check eventMksWtArr -->
            @foreach ($instructorList as $instructor)
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    {{ $instructor ?? null }}</th>
            @endforeach
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                @lang('label.MUTUAL_ASSESSMENT')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                @lang('label.TOTAL')</th>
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
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.MKS')
                        <span>({{ Helper::numberformat($mks_wt['mark']) ?? 0 }})</span>
                    </th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.WT')
                        <span>({{ Helper::numberFormat($mks_wt['weight']) ?? 0 }})</span>
                    </th>
                @endforeach
                <!-- end foreach eventMksWtArr -->
                <!-- event wise total mark and weight header-->
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS') <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span>
                </th>

                
                @foreach ($instructorList as $roleId=>$roleName)
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.WT') <span >
                    ({{ isset($instructorAssessmentInfo[$roleId] )  ?Helper::numberFormat ($instructorAssessmentInfo[$roleId]) : 0 }})</span> </th>
                 @endforeach


                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span id="muaWt">({{ isset($mutualAssessmentInfo['weight']) ? Helper::numberFormat($mutualAssessmentInfo['weight']) : 0 }})</span></th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span>({{ Helper::numberFormat($afterCharacterAssmtTotal) }})</span> </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span id="bnComdObsnWt">({{ isset($bnComdObservationInfo['bn_comd_weight']) ?  Helper::numberFormat($bnComdObservationInfo['bn_comd_weight']) : 0 }})</span></th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span
                        id = "dyComdtObsnWt">({{ isset($dyComdtObservationInfo['dy_comdt_weight']) ?  Helper::numberFormat($dyComdtObservationInfo['dy_comdt_weight']) : 0 }})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span
                        id = "comdtObsnWt">({{ isset($comdtObservationInfo['comdt_weight']) ?  Helper::numberFormat($comdtObservationInfo['comdt_weight']) : 0 }})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.WT') <span>({{ Helper::numberFormat($gTotalWt) ?? 0 }})</span></th>

            @endif
            <!-- end check eventMksWtArr -->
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
                        {{$target['chest_no'] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $target['recruit_no']}}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $target['name'] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $companyList[$target['company_id']] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{  $platoonList [$target['platoon_id']]  }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ !empty($target['trade'] ) ? $target['trade']: __('label.NOT_ASSIGNED_YET') }}</td>
                    <!-- show mark-->
                    @if (!empty($target['marking']))
                        <!-- check eventMksWtArr -->
                        @foreach ($target['marking'] as $eventId => $item)
                            <!-- foreach eventMksWtArr -->
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {!! isset($targetArr[$recruitId]['marking'][$eventId]['mark'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$eventId]['mark'])
                                    : null !!}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                {!! isset($targetArr[$recruitId]['marking'][$eventId]['weight'])
                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$eventId]['weight'])
                                    : null !!}</td>
                        @endforeach
                    @endif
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

                    {{-- start Instructor achieved wt --}}

                    @foreach ($instructorList as $roleId=>$roleName)
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($allInstrMksArr[$roleId][$recruitId])? Helper::numberFormat($allInstrMksArr[$roleId][$recruitId]) : '--' !!}
                    </td>
                    @endforeach
                  
                  
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['mutual_assmt_wt'])
                            ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['total_character_assmt_wt'])
                            ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt'])
                            : null !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['bn_comd_wt'])
                            ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['dy_comdt_weight'])
                            ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['obsn_total_wt'])
                            ? Helper::numberFormat($targetArr[$recruitId]['obsn_total_wt'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['bonus_weight'])
                            ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($targetArr[$recruitId]['penalty_weight'])
                            ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight'])
                            : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}
                    </td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! !empty($target['position']) ? $target['position'] : 0 !!}</td>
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

<table>
    <tr>
        <td colspan="6" rowspan="2" style="text-align : left; display: inline-block; vertical-align: middle; ">
            {{ __('label.REPORT_GENERATED_ON') .
                ' ' .
                Helper::printDateTime(date('Y-m-d H:i:s')) .
                ' by ' .
                Auth::user()->rank->code .
                ' ' .
                Auth::user()->full_name }}
        </td>

        <td style="text-align : right;  vertical-align: middle; " colspan="4" rowspan="2">
            @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
            <b>@lang('label.SWAPNOLOKE')</b>
        </td>
    </tr>
</table>


</body>

</html>
