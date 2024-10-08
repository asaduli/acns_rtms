@if ($request->view == 'print' || $request->view == 'pdf')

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
            <link
                href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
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
            <p>@lang('label.RECRUIT_PUNISHMENT')</p>
        </div>
        <div class="report-title">
        </div>
        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'):
                {{ $trainingYearList[request()->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
            <span>@lang('label.BATTERY'):
                {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}
            </span>
        </h5>
        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
            <thead>
                <tr>
                    <th class="text-center vcenter">@lang('label.DATE')</th>
                    <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                    <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    <th class="text-center vcenter">@lang('label.REMARKS')</th>
                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                </tr>
            </thead>
            <tbody>
                @forelse($targetArr as $target)
                    <tr>
                        @if ($target->dateRowSpan)
                            <td class="text-center vcenter" rowspan="{{ $target->dateRowSpan }}">
                                {{ $target->date }}
                            </td>
                        @endif
                        @if ($target->punishmentRowSpan)
                            <td class="text-center vcenter"
                                rowspan="{{ $target->punishmentRowSpan }}">
                                {{ $target->punishment }}
                            </td>
                        @endif
                        <td class="vcenter">{{ $target->full_name }}</td>
                        <td class="text-center vcenter">
                            {{ $target->recruit_no }}</td>
                        <td @class(['vcenter', 'text-center' => blank($target->remarks)])>
                            {{ $target->remarks ?? '--' }}
                        </td>
                        <td class="text-center vcenter">
                            <img width="50"
                                src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : 'public/img/unknown.png') }}'
                                alt="{{ $target->full_name }}">
                        </td>

                    </tr>
                @empty
                    <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_PUNISHMENT_FOUND')</td>
                @endforelse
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
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th colspan="9" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                        @lang('label.RECRUIT_PUNISHMENT')
                    </th>
                </tr>
                <tr>

                </tr>
            </thead>
        </table>
        <table class="table table-bordered table-hover">
            <thead>

                <tr>
                    <th colspan="9" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'):
                            {{ $trainingYearList[request()->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                        <span>@lang('label.BATTERY'):
                            {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}
                        </span>
                    </th>
                </tr>
                <tr></tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.DATE')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.PUNISHMENT')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.FULL_NAME')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.RECRUIT_NO')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.REMARKS')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.PHOTO')</th>
                </tr>
            </thead>

            <tbody>
                @if (!empty($targetArr))
                    @foreach ($targetArr as $target)
                        <tr>
                            @if ($target->dateRowSpan)
                                <td class="vcenter text-center"
                                    rowspan="{{ $target->dateRowSpan }}"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->date }}
                                </td>
                            @endif
                            @if ($target->punishmentRowSpan)
                                <td class="vcenter text-center"
                                    rowspan="{{ $target->punishmentRowSpan }}"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->punishment }}
                                </td>
                            @endif
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target->trade_name !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target->full_name !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target->remarks !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="60" height="60"
                                        src="public/uploads/recruit/{{ $target['photo'] }}"
                                        alt="{{ $target->name ?? '' }}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="60" height="60" src="public/img/unknown.png"
                                        alt="{{ $target->name ?? '' }}">
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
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

                <td class="no-border" style="vertical-align: middle;" colspan="5" rowspan="2">
                    @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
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
