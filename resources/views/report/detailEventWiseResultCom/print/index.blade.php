@if (request()->view == 'print' || request()->view == 'pdf')
    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}"
                rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link
                href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>

        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png"
                    alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.PLATOON_WISE_RESULT') (@lang('label.COMBINATION'))</p>
        </div>
        <div class="report-title"></div>
        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'):
                {{ $trainingYearList[request()->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
            <span>@lang('label.SUBJECT'): {{ $subjectInfo->name ?? '' }}</span> |
            <span>@lang('label.EVENT'): {{ $eventList[request()->event_id] }}</span> |
            <span>@lang('label.COMPANY'):
                {{ !empty($request->company_id) ? $companyList[request()->company_id] : __('label.ALL') }}</span>

        </h5>
        <table class="table table-bordered table-hover">
            <thead>
                <?php
                $colspan = 4;
                if (!empty($particularData)) {
                    $colspan = count($particularData) * 2 + 2;
                } else {
                    $colspan = 2;
                }
                ?>
                <tr>
                    <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                    <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.COMPANY')</th>
                    <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                    <!-- show event name-->
                    <th class="vcenter text-center" colspan="{!! $colspan !!}">
                        {!! $eventInfo->name ?? null !!}
                    </th>
                    <!-- end event name -->
                    <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                </tr>
                <tr>
                    <!-- show particular name-->
                    @if (!empty($particularData))
                        <!-- check particularData -->
                        @foreach ($particularData as $particularId => $val)
                            <!-- foreach particularData -->
                            <th class="vcenter text-center" colspan="2">
                                {!! $particularList[$particularId] ?? null !!}</th>
                        @endforeach
                        <th class="vcenter text-center" colspan="2">
                            @lang('label.TOTAL')</th>
                    @elseif(!empty($eventData))
                        <th class="vcenter text-center" rowspan="2">
                            @lang('label.MKS')
                            <span>
                                ({!! $eventData[$eventInfo->id]['mark'] ?? 0 !!})
                            </span>
                        </th>
                        <th class="vcenter text-center" rowspan="2">
                            @lang('label.WT')
                            <span>
                                ({!! $eventData[$eventInfo->id]['weight'] ?? 0 !!})
                            </span>
                        </th>
                    @endif
                    <!-- end check particularData -->
                </tr>
                <tr>
                    <!--show particular wise distributed mark and weight-->
                    @if (!empty($particularData))
                        <!-- check particularData -->
                        @foreach ($particularData as $particularId => $mks_wt)
                            <!-- foreach particularData -->
                            <th class="vcenter text-center">@lang('label.MKS')
                                <span> ({!! $mks_wt['mark'] ?? 0 !!}) </span>
                            </th>
                            <th class="vcenter text-center">@lang('label.WT')
                                <span> ({!! $mks_wt['weight'] ?? 0 !!}) </span>
                            </th>
                        @endforeach
                        <!-- end foreach particularData -->
                        <!-- event wise total mark and weight header-->
                        <th class="vcenter text-center">@lang('label.MKS')
                            <span>
                                ({!! isset($headerPartMksWtTotalArr['total_mark'])
                                    ? Helper::numberFormat($headerPartMksWtTotalArr['total_mark'])
                                    : 0 !!})
                            </span>
                        </th>
                        <th class="vcenter text-center">@lang('label.WT')
                            <span>
                                ({!! isset($headerPartMksWtTotalArr['total_weight'])
                                    ? Helper::numberFormat($headerPartMksWtTotalArr['total_weight'])
                                    : 0 !!})</span>
                        </th>
                    @endif <!-- end check particularData -->

                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $target)
                        <tr>
                            <td class="vcenter">{!! ++$sl !!}</td>
                            <td class="text-center vcenter">
                                <?php
                                $fileName = !empty($target['photo']) ? '/public/uploads/recruit/' . $target['photo'] : '/public/img/unknown.png';
                                ?>
                                @if (Request::get('view') == 'pdf')
                                    <img width="50" height="60"
                                        src="{{ base_path() . $fileName }}"
                                        alt="{{ $target['name'] }}" />
                                @else
                                    <img width="50" height="60"
                                        src="{{ URL::to('/') . $fileName }}"
                                        alt="{{ $target['name'] }}" />
                                @endif
                            </td>
                            <td class="vcenter text-center">{!! $target['chest_no'] !!}</td>
                            <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                            <td class="vcenter">{!! $target['name'] !!}</td>
                            <td class="vcenter text-center">{!! $companyList[$target['company_id']] !!}</td>
                            <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>

                            <!-- show mark and weight -->
                            @if (!empty($target['mark']))
                                @if (is_array($target['mark']))
                                    @foreach ($target['mark'] as $particularId => $val)
                                        <td class="vcenter text-center">
                                            {!! $val !!}</td>
                                        <td class="vcenter text-center">
                                            {!! $target['weight'][$particularId] !!}</td>
                                    @endforeach
                                @else
                                    <td class="vcenter text-center">
                                        {!! $target['mark'] !!}</td>
                                    <td class="vcenter text-center">
                                        {!! $target['weight'] !!}</td>
                                @endif
                            @endif
                            <td class="vcenter text-center">
                                {!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!} </td>
                            <td class="vcenter text-center">
                                {!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!} </td>
                            <!-- show mark and weight -->
                            <td class="vcenter text-center"> {!! $target['position'] !!} </td>
                        </tr>
                    @endforeach
                    <!-- end foreach recruitArr -->
                @else
                    <tr>
                        <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check recruitArr -->
            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
    @else
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th colspan="14" rowspan="2"
                        style="text-align : center; vertical-align: middle;font-size:15px;font-weight:bold;">
                        @lang('label.PLATOON_WISE_RESULT') (@lang('label.COMBINATION'))
                    </th>
                </tr>
                <tr></tr>

            </thead>
        </table>
        <table>
            <thead>
                <?php
                $colspan = 4;
                if (!empty($particularData)) {
                    $colspan = count($particularData) * 2 + 2;
                } else {
                    $colspan = 2;
                }
                ?>
                <tr>
                    <th colspan="14" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'):
                            {{ $trainingYearList[request()->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                        <span>@lang('label.SUBJECT'): {{ $subjectInfo->name ?? '' }}</span> |
                        <span>@lang('label.EVENT'): {{ $eventList[request()->event_id] }}</span> |
                        <span>@lang('label.COMPANY'):
                            {{ !empty($request->company_id) ? $companyList[request()->company_id] : __('label.ALL') }}</span>
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                        @lang('label.SL_NO')</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center;vertical-align: middle; font-weight:bold;">
                        @lang('label.PHOTO')</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;">
                        {{ __('label.CHEST_NO') }}</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                        @lang('label.RECRUIT_NO')</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                        @lang('label.NAME')</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;">
                        {{ __('label.COMPANY') }}</th>
                    <th rowspan="3"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;">
                        {{ __('label.TRADE') }}</th>

                    <!-- show event name-->
                    <th class="vcenter text-center" colspan="{!! $colspan !!}"
                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                        {!! $eventInfo->name ?? null !!}
                    </th>
                    <!-- end event name -->
                    <th style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;"
                        rowspan="3">@lang('label.POSITION')</th>
                </tr>
                <tr>
                    <!-- show particular name-->
                    @if (!empty($particularData))
                        <!-- check particularData -->
                        @foreach ($particularData as $particularId => $val)
                            <!-- foreach particularData -->
                            <th class="vcenter text-center" colspan="2"
                                style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                {!! $particularList[$particularId] ?? null !!}</th>
                        @endforeach
                        <th class="vcenter text-center" colspan="2"
                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                            @lang('label.TOTAL')</th>
                    @elseif(!empty($eventData))
                        <th class="vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                            @lang('label.MKS')
                            <span>
                                ({!! $eventData[$eventInfo->id]['mark'] ?? 0 !!})
                            </span>
                        </th>
                        <th class="vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                            @lang('label.WT')
                            <span>
                                ({!! $eventData[$eventInfo->id]['weight'] ?? 0 !!})
                            </span>
                        </th>
                    @endif
                    <!-- end check particularData -->
                </tr>

                <tr>
                    <!--show particular wise distributed mark and weight-->
                    @if (!empty($particularData))
                        <!-- check particularData -->
                        @foreach ($particularData as $particularId => $mks_wt)
                            <!-- foreach particularData -->
                            <th class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                @lang('label.MKS')
                                <span>
                                    ({!! $mks_wt['mark'] ?? 0 !!})
                                </span>
                            </th>
                            <th class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                @lang('label.WT')
                                <span>
                                    ({!! $mks_wt['weight'] ?? 0 !!})
                                </span>
                            </th>
                        @endforeach
                        <!-- end foreach particularData -->
                        <!-- event wise total mark and weight header-->
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                            @lang('label.MKS')
                            <span>
                                ({!! isset($headerPartMksWtTotalArr['total_mark'])
                                    ? Helper::numberFormat($headerPartMksWtTotalArr['total_mark'])
                                    : 0 !!})
                            </span>
                        </th>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                            @lang('label.WT')
                            <span>
                                ({!! isset($headerPartMksWtTotalArr['total_weight'])
                                    ? Helper::numberFormat($headerPartMksWtTotalArr['total_weight'])
                                    : 0 !!})</span>
                        </th>
                    @endif
                    <!-- end check particularData -->

                </tr>
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $target)
                        <tr>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! ++$sl !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60"
                                        src="public/uploads/recruit/{{ $target['photo'] }}"
                                        alt="{!! $target->name ?? '' !!}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60"
                                        src="public/img/unknown.png"
                                        alt="{!! $target->name ?? '' !!}">
                                @endif

                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['chest_no'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['recruit_no'] !!}
                            </td>


                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['name'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $companyList[$target['company_id']] !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}
                            </td>

                            <!-- show mark and weight -->
                            @if (!empty($target['mark']))
                                @if (is_array($target['mark']))
                                    @foreach ($target['mark'] as $particularId => $val)
                                        <td class="vcenter text-center"
                                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                            {!! $val !!}</td>
                                        <td class="vcenter text-center"
                                            style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                            {!! $target['weight'][$particularId] !!}</td>
                                    @endforeach
                                @else
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                        {!! $target['mark'] !!}</td>
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight:bold;">
                                        {!! $target['weight'] !!}</td>
                                @endif
                            @endif
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                            <!-- show mark and weight -->
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! isset($target['position']) ? $target['position'] : 0 !!}
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="14"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            @lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table>
            <tr>
                <td colspan="6" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') . ' ' . Helper::printDateTime(date('Y-m-d H:i:s')) . 'by' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>

                <td style="text-align : right; display: inline-block; vertical-align: middle; "
                    colspan="7" rowspan="2">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>

@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
