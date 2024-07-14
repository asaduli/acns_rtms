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
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.PLATOON_LIST')</p>
        </div>
        <div class="report-title"></div>
        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |

            <span>@lang('label.TERM'):
                {{ !empty($request->term_id) ? $termList[$request->term_id] : __('label.ALL') }}</span>
            @if (!empty($request->company_id))
                |
                <span>@lang('label.COMPANY'):
                    {{ !empty($companyList[$request->company_id]) ? $companyList[$request->company_id] : '' }}</span>
            @endif
        </h5>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="vcenter">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter">@lang('label.PLATOON')</th>
                </tr>
            </thead>
            <tbody>
                @if (!$platoonArr->isEmpty())
                    <?php
                    $sl = 0;
                    $termId = null;
                    ?>
                    @foreach ($platoonArr as $target)
                        <tr>
                            <td class="text-center vcenter">{{ ++$sl }}</td>
                            <td class="text-center vcenter">{{ $target->platoon_name }}</td>
                        </tr>
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="3" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '  ' .
                        Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <td colspan="7" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.PASSOUT_STATE') }}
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
                        {{ __('label.TERM') }}
                    </th>

                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.COMPANY')
                    </th>
                </tr>

                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! $trainingYearList[$request->training_year_id] !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : '' !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->term_id) ? $termList[$request->term_id] : __('label.ALL') !!}
                    </th>

                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->company_id) ? $companyList[$request->company_id] : __('label.ALL') !!}
                    </th>
                </tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="5" class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.SL_NO')</th>
                    <th colspan="5" class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.PLATOON')</th>
                </tr>
            </thead>

            <tbody>
                @if (!$platoonArr->isEmpty())
                    <?php
                    $sl = 0;
                    $termId = null;
                    ?>
                    @foreach ($platoonArr as $target)
                        <tr>
                            <td colspan="5" class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! ++$sl !!}
                            </td>

                            <td colspan="5" class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['platoon_name'] !!}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table>
            <tr></tr>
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
                <td></td>
                <td class="no-border  text-right" style="text-align : right; vertical-align: middle;" colspan="6"
                    rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                    @lang('label.POWERED_BY') &nbsp;
                    @lang('label.SWAPNOLOKE')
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
