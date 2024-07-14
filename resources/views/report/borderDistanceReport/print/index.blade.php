@if ($request->view == 'pdf' || $request->view == 'print')
    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}" rel="stylesheet"
                type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}" rel="stylesheet"
                type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.BORDER_DISTANCE_REPORT')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    @if (
                        !empty($request->batch_id) &&
                            !empty($centerId) &&
                            !empty($request->permanent_division_id) &&
                            !empty($request->permanent_district_id) &&
                            !empty($request->permanent_thana_id))
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                                <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |

                                <span>@lang('label.DIVISION'): {{ $divisionList[$request->permanent_division_id] }}</span> |
                                <span>@lang('label.DISTRICT'): {{ $districtList[$request->permanent_district_id] }}</span> |
                                <span>@lang('label.THANA'): {{ $thanaList[$request->permanent_thana_id] }}</span>
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">@lang('label.VILL_ROAD_HOUSE')</th>
                                        <th class="text-center vcenter">@lang('label.POST_OFFICE')</th>
                                        <th class="text-center vcenter">@lang('label.POST_CODE')</th>
                                        <th class="text-center vcenter">@lang('label.BORDER_DISTANCE')<br />(@lang('label.KM'))
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$borderDistanceInfo->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($borderDistanceInfo as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">
                                                    @if (Request::get('view') == 'pdf')
                                                        <?php if (!empty($target->photo)) { ?>
                                                        <img width="50" height="auto"
                                                            src="{!! base_path() !!}/public/uploads/recruit/{{ $target->photo }}"
                                                            alt="{{ $target->full_name }}" />
                                                        <?php } else { ?>
                                                        <img width="50" height="auto"
                                                            src="{!! base_path() !!}/public/img/unknown.png"
                                                            alt="{{ $target->full_name }}" />
                                                        <?php } ?>
                                                    @else
                                                        <?php if (!empty($target->photo)) { ?>
                                                        <img width="50" height="auto"
                                                            src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                                            alt="{{ $target->full_name }}" />
                                                        <?php } else { ?>
                                                        <img width="50" height="auto"
                                                            src="{{ URL::to('/') }}/public/img/unknown.png"
                                                            alt="{{ $target->full_name }}" />
                                                        <?php } ?>
                                                    @endif

                                                </td>
                                                <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                                                <td class="text-left vcenter">{{ $target->full_name }}</td>
                                                <td class="text-center vcenter">{{ $target->code }}</td>
                                                <td class="text-left vcenter">
                                                    {{ !empty($target->permanent_vil_road_house) ? $target->permanent_vil_road_house : '' }}
                                                </td>
                                                <td class="text-left vcenter">
                                                    {{ !empty($target->permanent_post_office) ? $target->permanent_post_office : '' }}
                                                </td>
                                                <td class="text-right vcenter">
                                                    {{ !empty($target->permanent_post_code) ? $target->permanent_post_code : '' }}
                                                </td>
                                                <td class="text-right vcenter">
                                                    {{ !empty($target->distance) ? $target->distance : '' }}</td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!--details-->
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'):
                                    {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.BATCH'):
                                    {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                                |

                                @if (!empty($request->border_from_address) && !empty($request->border_to_address))
                                    | <span>@lang('label.BORDER_DISTANCE_FROM'): {{ $request->border_from_address }} @lang('label.KM')
                                        @lang('label.BORDER_TO') {{ $request->border_to_address }} @lang('label.KM')</span>
                                @else
                                    @if (!empty($request->border_from_address))
                                        | <span>@lang('label.BORDER_DISTANCE'): {{ $request->border_from_address }}
                                            @lang('label.KM')</span>
                                    @endif
                                @endif
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.DIVISION')</th>
                                        <th class="text-center vcenter">@lang('label.DISTRICT')</th>
                                        <th class="text-center vcenter">@lang('label.THANA')</th>
                                        <th class="text-center vcenter">@lang('label.NO_OF_RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($borderDistanceArr))
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($borderDistanceArr as $divisionId => $division)
                                            <tr>
                                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                    class="text-center vcenter">{{ ++$sl }}</td>
                                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                    class="text-center vcenter">{{ $divisionArr[$divisionId] }}</td>
                                                <?php $i = 0; ?>
                                                @foreach ($division as $districtId => $district)
                                                    <?php
                                                    if ($i > 0) {
                                                        echo '<tr>';
                                                    }
                                                    ?>
                                                    <td rowspan="{{ count($division[$districtId]) }}"
                                                        class="text-center vcenter">{{ $districtArr[$districtId] }}
                                                    </td>
                                                    <?php
                                                    $j = 0;
                                                    ?>
                                                    @foreach ($district as $thanaId => $thana)
                                                        <?php
                                                        if ($j > 0) {
                                                            echo '<tr>';
                                                        }
                                                        ?>
                                                        <td class="text-center vcenter">{{ $thana['thana'] }}</td>
                                                        <td class="text-center vcenter">{{ $thana['no_of_rect'] }}</td>

                                            </tr>
                                            <?php $j++; ?>
                                        @endforeach <!--end thana foreach-->
                                        </tr>
                                        <?php $i++; ?>
                                    @endforeach <!--end district foreach-->
                                    <!--division total tr-->
                                    <tr>
                                        <td class="bg-default" colspan="4">@lang('label.TOTAL')</td>
                                        <td class="bg-default text-center bold">
                                            {{ $totalRectArr['total'][$divisionId] }}</td>
                                    </tr>
                    @endforeach <!--end division foreach-->
                    </tr>
                @else
                    <tr>
                        <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                    </tr>

                @endif
</tbody>
</table>
</div>
@endif
</div>
</div>
</div>
<table class="no-border">
    <tr>
        <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
            {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                ' by ' .
                Auth::user()->rank->code .
                '
                                ' .
                Auth::user()->full_name }}
        </td>
        <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
    </tr>
</table>
@else
<table>
    <thead>
        <tr>
            <th colspan="8" rowspan="2"
                style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">
                @lang('label.BORDER_DISTANCE_REPORT')</th>
        </tr>
        <tr></tr>
        <tr>

            <th colspan="5"
                style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                <span>@lang('label.TRAINING_YEAR'):
                    {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                |
                <span>@lang('label.BATCH'):
                    {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span> |
                
                @if (!empty($request->border_from_address) && !empty($request->border_to_address))
                    | <span>@lang('label.BORDER_DISTANCE_FROM'): {{ $request->border_from_address }} @lang('label.KM')
                        @lang('label.BORDER_TO') {{ $request->border_to_address }} @lang('label.KM')</span>
                @else
                    @if (!empty($request->border_from_address))
                        | <span>@lang('label.BORDER_DISTANCE'): {{ $request->border_from_address }} @lang('label.KM')</span>
                    @endif
                @endif
            </th>

        </tr>
    </thead>
</table>

<table>
    <thead>
        <tr>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.SERIAL')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.DIVISION')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.DISTRICT')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.THANA')</th>
            <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.NO_OF_RECT')</th>
        </tr>

    </thead>
    <tbody>
        @if (!empty($borderDistanceArr))
            <?php
            $sl = 0;
            ?>
            @foreach ($borderDistanceArr as $divisionId => $division)
                @php
                    //for print division
                    $rowSpanCountDivision = 1;
                @endphp
                @foreach ($division as $districtId => $district)
                    @php
                        //for print district
                        $rowSpanCountDistrict = 1;
                    @endphp

                    @foreach ($district as $thanaId => $thana)
                        <tr>
                            @if ($rowSpanCountDivision == 1)
                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                    {{ ++$sl }}</td>
                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                    {{ $divisionArr[$divisionId] }}</td>
                            @endif
                            @if ($rowSpanCountDistrict == 1)
                                <td rowspan="{{ count($division[$districtId]) }}"
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                    {{ $districtArr[$districtId] }}</td>
                            @endif
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{{ $thana['thana'] }}</td>
                            <td style="border:1px solid #000; text-align : center;  vertical-align: middle;">{{ $thana['no_of_rect'] }}</td>

                            @php
                            // counting number of rowsapn for division
                                $rowSpanCountDivision++;
                                 // counting number of rowsapn for district
                                $rowSpanCountDistrict++;
                            @endphp

                        </tr>
                    @endforeach
                @endforeach
                <tr >
                    <td  colspan="4"  style="background:yellow;border:1px solid #000; text-align : right;  vertical-align: middle;font-weight:bold;">@lang('label.TOTAL')</td>
                    <td  style="background:yellow; border:1px solid #000; text-align : center;  vertical-align: middle; font-weight: bold;">
                        {{ $totalRectArr['total'][$divisionId] }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
            </tr>
        @endif
    </tbody>
</table>


@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
