{{-- for incresing php.ini memory limit to convert large file to domPdf --}}
@php
if($request->view=='pdf'||$request->view=='excel'){
 ini_set('memory_limit','2000M');
}else{
 ini_set('memory_limit','512M');
}
@endphp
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
            <p>@lang('label.DISTRICT_SUMMARY')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'):
                                {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.BATCH'):
                                {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>

                        </h5>
                        <div id="tableHolder">
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.DISTRICT')</th>
                                        <th class="text-center vcenter">@lang('label.NO_OF_RECT')</th>
                                        <th class="text-center vcenter">@lang('label.PERCENT_OF_RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($zonalStateArr))
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($zonalStateArr as $districtId => $district)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">{{ $district['district'] }}</td>
                                                <td class="text-center vcenter">{{ $district['no_of_rect'] }}</td>
                                                <td class="text-center vcenter">{{ $district['parcent'] }}</td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td class="text-center vcenter" colspan="2">@lang('label.TOTAL')</td>
                                            <td class="text-center vcenter">{{ $totalRectArr['total'] }}</td>
                                            <td class="text-center vcenter">100%</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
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
                    <th colspan="5" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">
                        @lang('label.DISTRICT_SUMMARY')</th>
                </tr>
                <tr></tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="4"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'):
                            {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.BATCH'):
                            {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                       
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.SERIAL')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.DISTRICT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.NO_OF_RECT')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                        @lang('label.PERCENT_OF_RECT')</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($zonalStateArr))
                    <?php
                    $sl = 0;
                    ?>
                    @foreach ($zonalStateArr as $districtId => $district)
                        <tr>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ ++$sl }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $district['district'] }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $district['no_of_rect'] }}</td>
                            <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                {{ $district['parcent'] }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="border:1px solid #000; text-align : center; vertical-align: middle;" colspan="2">
                            @lang('label.TOTAL')</td>
                        <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                            {{ $totalRectArr['total'] }}</td>
                        <td style="border:1px solid #000; text-align : center; vertical-align: middle;">100%</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table>
            <tr>
                <td colspan="5" style="border:1px solid #000; text-align : left; vertical-align: middle;">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                    '.Auth::user()->full_name }}
                </td>
                <td colspan="6 " style="border:1px solid #000; text-align : right; vertical-align: middle;">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b></td>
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
