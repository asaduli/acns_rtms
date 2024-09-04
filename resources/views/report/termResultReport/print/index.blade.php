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
                <span>@lang('label.BATTERY'):  {{ !empty($request->battery_id) ? $batteryList[$request->battery_id] : __('label.ALL') }}</span> |
                <span>@lang('label.SQUAD'):  {{ !empty($request->squad_id) ? $squadList[$request->squad_id] : __('label.ALL') }}</span>

            </th>
        </tr>
        <tr></tr>
        <tr>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.SL_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.PHOTO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.ARMY_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.RECRUIT_NO')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.NAME')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.BATTERY')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="3">@lang('label.SQUAD')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
            rowspan="3">@lang('label.TRADE')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                colspan="{{ count($eventMksWtArr) * 2 }}">@lang('label.EVENT')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                rowspan="2" colspan="2">@lang('label.TERM_TOTAL')</th>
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

            @endif
            <!-- end check eventMksWtArr -->

        </tr>
        <tr>
            <?php
            //calculation grand total mks and wt
            $gTotalMks = isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
            $gTotalWt = isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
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

                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                    @lang('label.MKS') <span>({{ Helper::numberFormat($gTotalMks) ?? 0 }})</span></th>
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
                        {{$target['army_no'] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $target['recruit_no']}}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $target['name'] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{ $batteryList[$target['battery_id']] }}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {{  $squadList [$target['squad_id']]  }}</td>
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
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>

                    <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                        {!! isset($target['position']) ? $target['position'] : '--' !!}</td>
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
            @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
            <b>@lang('label.SWAPNOLOKE')</b>
        </td>
    </tr>
</table>


</body>

</html>
