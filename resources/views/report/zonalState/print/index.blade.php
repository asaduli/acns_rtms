@if ($request->view == 'print' || $request->view == 'pdf')


    <html>

    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.FAMILY_STATUS_REPORT')</p>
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
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                            <span>@lang('label.DIVISION'): {{ $divisionList[$request->permanent_division_id] }}</span> |
                            <span>@lang('label.DISTRICT'): {{ $districtList[$request->permanent_district_id] }}</span> |
                            <span>@lang('label.THANA'): {{ $thanaList[$request->permanent_thana_id] }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$zonalStateInfo->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($zonalStateInfo as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">
                                                    <?php if (!empty($target->photo)) { ?>
                                                    <img width="50" height="auto"
                                                        src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                                        alt="{{ $target->full_name }}" />
                                                    <?php } else { ?>
                                                    <img width="50" height="auto"
                                                        src="{{ URL::to('/') }}/public/img/unknown.png"
                                                        alt="{{ $target->full_name }}" />
                                                    <?php } ?>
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
                                                <td class="text-left vcenter">
                                                    {{ !empty($target->permanent_post_code) ? $target->permanent_post_code : '' }}
                                                </td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="8">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!--details-->
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'):
                                {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.BATCH'):
                                {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.DIVISION'):
                                {{ !empty($request->permanent_division_id) ? $divisionList[$request->permanent_division_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.DISTRICT'):
                                {{ !empty($request->permanent_district_id) ? $districtList[$request->permanent_district_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.THANA'):
                                {{ !empty($request->permanent_thana_id) ? $thanaList[$request->permanent_thana_id] : __('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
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
                                    @if (!empty($zonalStateArr))
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($zonalStateArr as $divisionId => $division)
                                            <tr>
                                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                    class="text-center vcenter">{{ ++$sl }}</td>
                                                <td rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                    class="text-center vcenter">{{ $divisionArr[$divisionId] }}</td>

                                            </tr>
                                            <?php $i = 0; ?>
                                            @foreach ($division as $districtId => $district)
                                                <?php
                                                if ($i > 0) {
                                                    echo '<tr>';
                                                }
                                                ?>
                                                <td rowspan="{{ count($division[$districtId]) }}"
                                                    class="text-center vcenter">{{ $districtArr[$districtId] }}</td>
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
                                                    <td class="text-center vcenter">
                                                        <a href="#modalShow" class="view-recruit tooltips"
                                                            title="@lang('label.VIEW_RECRUIT')" data-toggle="modal"
                                                            data-permanent-division-id="{{ !empty($divisionId) ? $divisionId : 0 }}"
                                                            data-permanent-district-id="{{ !empty($districtId) ? $districtId : 0 }}"
                                                            data-permanent-thana-id="{{ !empty($thanaId) ? $thanaId : 0 }}"
                                                            data-year-id="{{ !empty($request->training_year_id) ? $request->training_year_id : 0 }}"
                                                            data-batch-id="{{ !empty($request->batch_id) ? $request->batch_id : 0 }}"
                                                            data-center-id="{{ !empty($centerId) ? $centerId : '' }}">
                                                            {{ $thana['no_of_rect'] }}
                                                        </a>
                                                    </td>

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
                                                    <a href="#modalShow" class="view-recruit tooltips"
                                                        title="@lang('label.VIEW_RECRUIT')" data-toggle="modal"
                                                        data-permanent-division-id="{{ !empty($divisionId) ? $divisionId : 0 }}"
                                                        data-permanent-district-id="{{ 0 }}"
                                                        data-permanent-thana-id="{{ 0 }}"
                                                        data-year-id="{{ !empty($request->training_year_id) ? $request->training_year_id : 0 }}"
                                                        data-batch-id="{{ !empty($request->batch_id) ? $request->batch_id : 0 }}"
                                                        data-center-id="{{ !empty($centerId) ? $centerId : '' }}">
                                                        {{ $totalRectArr['total'][$divisionId] }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach <!--end division foreach-->

                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                            <table class="no-border mb-3">
                                <tr>
                                    <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                                        {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                                            ' by ' .
                                            Auth::user()->rank->code .
                                            ' ' .
                                            Auth::user()->full_name }}
                                    </td>
                                    <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                                        <b> @lang('label.SWAPNOLOKE')</b>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <table>
            <thead>

                <tr>
                    <td colspan="7" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.FAMILY_STATUS_REPORT') }}
                    </td>
                </tr>
                <tr></tr>
                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.TRAINING_YEAR')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.BATCH')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.DIVISION')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.DISTRICT')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.THANA')
                    </th>
                </tr>
                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') !!}
                    </th>

                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->permanent_division_id) ? $divisionList[$request->permanent_division_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->permanent_district_id) ? $districtList[$request->permanent_district_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->permanent_thana_id) ? $thanaList[$request->permanent_thana_id] : __('label.ALL') !!}
                    </th>
                </tr>
            </thead>
        </table>

        <table>
            <thead>
                @if (
                    !empty($request->batch_id) &&
                        !empty($centerId) &&
                        !empty($request->permanent_division_id) &&
                        !empty($request->permanent_district_id) &&
                        !empty($request->permanent_thana_id))
                    <tr>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.SL_NO')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.PHOTO')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.RECRUIT_NO')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.NAME')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            {{ __('label.ARMS_SERVICE') }}</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            {{ __('label.VILL_ROAD_HOUSE') }}</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.POST_OFFICE')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.POST_CODE')</th>
                    </tr>
                @else
                    <tr>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.SL_NO')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.DIVISION')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.DISTRICT')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.THANA')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.NO_OF_RECT')</th>

                    </tr>
                @endif
            </thead>

            @if (
                !empty($request->batch_id) &&
                    !empty($centerId) &&
                    !empty($request->permanent_division_id) &&
                    !empty($request->permanent_district_id) &&
                    !empty($request->permanent_thana_id))

                <tbody>
                    @if (!$zonalStateInfo->isEmpty())
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($zonalStateInfo as $target)
                            <tr>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! ++$sl !!}
                                </td>

                                <td class="text-center vcenter"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                    @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                        <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                            width="50" height="60"
                                            src="public/uploads/recruit/{{ $target['photo'] }}"
                                            alt="{!! $target->full_name ?? '' !!}">
                                    @else
                                        <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                            width="50" height="60" src="public/img/unknown.png"
                                            alt="{!! $target->full_name ?? '' !!}">
                                    @endif
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! $target['recruit_no'] !!}
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! $target['full_name'] !!}
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! $target['code'] !!}
                                </td>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! !empty($target->permanent_vil_road_house) ? $target->permanent_vil_road_house : '' !!}
                                </td>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! !empty($target->permanent_post_office) ? $target->permanent_post_office : '' !!}
                                </td>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! !empty($target->permanent_post_code) ? $target->permanent_post_code : '' !!}
                                </td>
                            </tr>
                        @endforeach
                    @endif

                </tbody>
            @else
                <tbody>
                    @if (!empty($zonalStateArr))
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($zonalStateArr as $divisionId => $division)
                            @php
                                $divCount = 1;
                            @endphp

                            @foreach ($division as $districtId => $district)
                                @php
                                    $distCount = 1;
                                @endphp
                                @foreach ($district as $thanaId => $thana)
                                    <tr>
                                        @if ($divCount == 1)
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                class="text-center vcenter">
                                                {{ ++$sl }}</td>
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                rowspan="{{ $rowspanArr['rowspan'][$divisionId] }}"
                                                class="text-center vcenter">
                                                {{ $divisionArr[$divisionId] }}</td>
                                        @endif

                                        @if ($distCount == 1)
                                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                                rowspan="{{ count($division[$districtId]) }}"
                                                class="text-center vcenter">
                                                {{ $districtArr[$districtId] }}</td>
                                        @endif
                                        <td
                                            style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                            {{ $thana['thana'] }}</td>
                                        <td
                                            style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                                            {{ $thana['no_of_rect'] }}</td>

                                        @php
                                            $divCount++;
                                            $distCount++;
                                        @endphp
                                    </tr>
                                @endforeach <!--end thana foreach-->
                            @endforeach <!--end district foreach-->
                            <!--division total tr-->
                            <tr>
                                <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    class="bg-default" colspan="4">@lang('label.TOTAL')</td>
                                <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    class="bg-default text-center bold">
                                    {{ $totalRectArr['total'][$divisionId] }}

                                </td>
                            </tr>
                        @endforeach <!--end division foreach-->
                    @else
                        <tr>
                            <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                colspan="6">@lang('label.NO_DATA_FOUND')</td>
                        </tr>
                    @endif
                </tbody>
        </table>
        <table>
            <tr>
                <td colspan="4" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        ' ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border text-right" style="text-align : center; vertical-align: middle;" colspan="5"
                    rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE')  
                    @lang('label.POWERED_BY') 
                    @lang('label.SWAPNOLOKE')
                </td>
            </tr>
        </table>

@endif

@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
