{{-- @php
    if (request('view') == 'pdf') {
        ini_set('memory_limit', '3000M');
        ini_set('max_execution_time ', 360);
    } else {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time ', 120);
    }
@endphp --}}
<html>
    <head>
        <title>@lang('label.PARADE_STATE')</title>
        @if (request('view') == 'print')
            <link rel="shortcut icon" href="{{ asset('public/img/favicon.png') }}" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset('public/assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset('public/assets/layouts/layout/css/custom.css') }}" rel="stylesheet" type="text/css" />
            {{-- <link href="{{ asset('public/assets/global/css/components.min.css') }}" rel="stylesheet" type="text/css" /> --}}
            {{-- <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.png" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset('public/assets/global/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" /> --}}
        @elseif(request('view') == 'pdf')
            <link rel="shortcut icon" href="{{ asset('public/img/favicon.png') }}" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/pdf.css') }}" rel="stylesheet" type="text/css" />
            {{-- <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.png" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}" rel="stylesheet" type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}" rel="stylesheet" type="text/css" /> --}}
        @endif
    </head>
    <body>
        <div class="header">
            <img src="{{ asset('public/img/logo_small_print.png') }}" alt="@lang('label.LOGO')" />
            <p>@lang('label.PARADE_STATE')</p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                <thead>
                    <tr>
                        <th class="vcenter">@lang('label.BATTERY')</th>
                        <th class="vcenter text-center">@lang('label.TOTAL_RECRUIT')</th>
                        @foreach ($targetArr->first()['info'] as $item)
                            <th class="vcenter text-center">{{ $item['parade_state_name'] }}</th>
                        @endforeach
                        <th class="vcenter text-center">@lang('label.TOTAL_ABSENT')</th>
                        <th class="vcenter text-center">@lang('label.TOTAL_PRESENT')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($targetArr as $target)
                        <tr>
                            <td> {{ $target['battery_name'] }} </td>
                            <td class="text-center"> {{ $target['recruit_count'] }} </td>
                            @foreach ($target['info'] as $data)
                                <td class="text-center"> {{ $data['recruits']->count() }} </td>
                            @endforeach
                            <td class="text-center"> {{ $target['info']->pluck('recruits')->collapse()->count() }} </td>
                            <td class="text-center"> {{ $target['recruit_count'] - $target['info']->pluck('recruits')->collapse()->count() }} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (request('is_detail'))
            <h5 class="bg-primary p-5 text-center">@lang('label.DETAIL_REPORT')</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                    <thead>
                        <tr>
                            <th class="text-center">@lang('label.RECRUIT_NO')</th>
                            <th class="text-center">@lang('label.PHOTO')</th>
                            <th class="text-center">@lang('label.RECRUIT_NAME')</th>
                            <th class="text-center">@lang('label.REMARKS')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($targetArr->pluck('info')->collapse()->pluck('recruits')->collapse()->sortBy('parade_order')->groupBy('parade_state') as $recruits)
                            <tr>
                                <th class="bg-default text-center" colspan="4"> {{ $recruits->first()['parade_state_name'] }} </th>
                            </tr>
                            @foreach ($recruits as $recruit)
                                <tr>
                                    <td class="text-center vcenter">{{ $recruit['recruit_no'] }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset($recruit['recruit_photo'] ? "public/uploads/recruit/{$recruit['recruit_photo']}" : "public/img/unknown.png") }}" alt="@lang('label.PHOTO')" width="50px">
                                    </td>
                                    <td class="vcenter">{{ $recruit['recruit_name'] }}</td>
                                    <td @class([
                                        'text-center' => blank($recruit['remarks']),
                                        'vcenter'
                                    ])>{{ $recruit['remarks'] ?? '--' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td class="no-border text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>

    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) {
            window.print();
        });
    </script>
    {{-- <style>
        @media print {
            * {
                /* background-color: #1a4567 !important; */
                print-color-adjust: exact !important;
            }
        }
    </style> --}}
    </body>
</html>
