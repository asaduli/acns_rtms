{{-- for incresing php.ini memory limit to convert large file to domPdf --}}
@php
if(request()->view=='pdf'){
    ini_set('memory_limit','1000M');
}else{
    ini_set('memory_limit','512M');
}
@endphp

@if(request()->view=='print'||request()->view=='pdf')
    <html>

        <head>
            <title>@lang('label.RTMS_TITLE')</title>
            @if(Request::get('view') == 'print')
                <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
                <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet"
                    type="text/css" /> @elseif(Request::get('view') == 'pdf')
                <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
                <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/print.css'}}" rel="stylesheet"
                    type="text/css" />
                <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css'}}" rel="stylesheet"
                    type="text/css" />
            @endif
        </head>

        <body>
            <div class="header">
                @if(Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" /> @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" /> @endif
                <p>@lang('label.REPORT_ANALYSIS')</p>
            </div>
            <div class="report-title"></div>
            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                <span>@lang('label.TRAINING_YEAR'): {{$trainingYearSelect[request()->training_year_id]}}</span> |
                <span>@lang('label.BATCH'): {{ empty(request()->batch_id) ? __('label.ALL') : $batchSelect[request()->batch_id] }}</span> |
                @if (isset(request()->wt_above))
                    <span>@lang('label.ABOVE'): {{ request()->wt_above }}%</span>
                @elseif (isset(request()->wt_from) || isset(request()->wt_to))
                    <span>@lang('label.FROM'): {{ request()->wt_from }}</span> <span>@lang('label.BORDER_TO'): {{ request()->wt_to }}</span>
                @elseif (isset(request()->wt_below))
                    <span>@lang('label.BELOW'): {{ request()->wt_below }}%</span>
                @endif
            </h5>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="2" >@lang('label.PHOTO')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.CHEST_NO')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.NAME')</th>
                        {{-- <th class="text-center vcenter" rowspan="2" >@lang('label.ARMS_SVC')</th> --}}
                        <th class="text-center vcenter" rowspan="2">@lang('label.BATCH')</th>
                        <th class=" vcenter text-center" colspan="3">@lang('label.WT')</th>
                    </tr>
                    <tr>
                        <th class="text-center vcenter">@lang('label.TOTAL')</th>
                        <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                        <th class="text-center vcenter">@lang('label.PARCENTAGE')</th>
                    </tr>
                </thead>
                <tbody>
                    @if($perStudentsTotalMarking->isNotEmpty())
                        @foreach($perStudentsTotalMarking as $student)
                            <tr>
                                <td class="vcenter">{{ $loop->iteration }}</td>
                                <td class="vcenter text-center">
                                    <img width="50" height="60"
                                        src="{{ asset($student->photo ? "public/uploads/recruit/$student->photo" : "public/img/unknown.png") }}"
                                        alt="{{ $student->full_name }}" />
                                </td>
                                <td class="vcenter text-center">{{ $student->army_no }}</td>
                                <td class="vcenter text-center">{{ $student->recruit_no }}</td>
                                <td class="vcenter">{{ $student->full_name }}</td>
                                {{-- <td class="vcenter text-center">{{ $student->arms_svc }}</td> --}}
                                <td class="vcenter">{{ $student->batch }}</td>
                                <td class="vcenter text-center">{{ $curatedWeight }}</td>
                                <td class="vcenter text-center">{{ Helper::numberFormat($student->total_achived_weight) }}</td>
                                <td class="vcenter text-center">{{ Helper::numberFormat($student->percentage) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <table class="no-border">
                <tr>
                    <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                        '.Auth::user()->full_name }}
                    </td>
                    <td class="no-border  text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                        <b>@lang('label.SWAPNOLOKE')</b></td>
                </tr>
            </table>
@else
            <table>
                <thead>
                    <tr>
                        <th colspan="9" rowspan="2" style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">@lang('label.REPORT_ANALYSIS')</th>
                    </tr>
                </thead>
            </table>
            <table>
                <thead>
                    <tr>
                        <th  colspan="9" style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">

                            {{-- <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearSelect[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ empty($batchArr[request()->batch_id]) ? __('label.ALL') : $batchArr[request()->batch_id] }}</span> |
                            @if (request()->wt_above)
                                <span>@lang('label.ABOVE'): {{request()->wt_above}}%</span>
                            @elseif (isset(request()->wt_from) || isset(request()->wt_to))
                                <span>@lang('label.FROM'): {{isset(request()->wt_from)?request()->wt_from.'%':'--'}}</span> <span>@lang('label.BORDER_TO'): {{isset(request()->wt_to)?request()->wt_to.'%':'--'}}</span>
                            @elseif (isset(request()->wt_below))
                                <span>@lang('label.BELOW'): {{request()->wt_below}}%</span>
                            @endif

 --}}


                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearSelect[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ empty(request()->batch_id) ? __('label.ALL') : $batchSelect[request()->batch_id] }}</span> |
                            @if (request()->wt_above)
                                <span>@lang('label.ABOVE'): {{ request()->wt_above }}%</span>
                            @elseif (request()->has(['wt_from', 'wt_to']))
                                <span>@lang('label.FROM'): {{ request()->wt_from }}</span>&nbsp;<span>@lang('label.BORDER_TO'): {{ request()->wt_to }}</span>
                            @elseif (request()->wt_below)
                                <span>@lang('label.BELOW'): {{request()->wt_below}}%</span>
                            @endif
                        </th>
                    </tr>
                    <tr>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.SL_NO')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2" >@lang('label.PHOTO')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.CHEST_NO')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.RECRUIT_NO')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.NAME')</th>
                        {{-- <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2" >@lang('label.ARMS_AND_SERVICES')</th> --}}
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" rowspan="2">@lang('label.BATCH')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;" colspan="3">@lang('label.WT')</th>
                    </tr>
                    <tr>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.TOTAL')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.ACHIEVED')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">@lang('label.PARCENTAGE')</th>
                    </tr>
                </thead>
                <tbody>
                    @if($perStudentsTotalMarking->isNotEmpty())
                        @foreach($perStudentsTotalMarking as $student)
                            <tr>
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{{ $loop->iteration }}</td>
                                <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    @if (!empty($student->photo) && File::exists('public/uploads/recruit/' . $student->photo))
                                        <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                            width="50" height="60"
                                            src="public/uploads/recruit/{{ $student->photo }}"
                                            alt="{!! $student->full_name !!}">
                                    @else
                                        <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                            width="50" height="60" src="public/img/unknown.png"
                                            alt="{!! $student->full_name !!}">
                                    @endif
                                </td>
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{!! $student->army_no !!}</td>
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{!! $student->recruit_no !!}</td>
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{!! $student->full_name !!}</td>
                                {{-- <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{!! $student->arms_svc !!}</td> --}}
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{!! $student->batch  !!}</td>
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{{ $curatedWeight }}</td>
                                <td  style="border:1px solid #000; text-align : center; vertical-align: middle;">{{ $student->total_achived_weight }}</td>
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{ $student->percentage }}</td>
                            </tr>
                        @endforeach
                    @else
                    <tr>
                        <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
                            '
                                                                                                                                                                                                                                                                                                                                                                                                                                            ' .
                            Auth::user()->full_name }}
                    </td>

                    <td   style="text-align : right; vertical-align: middle; " colspan="5" rowspan="2">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')&nbsp;<b>@lang('label.SWAPNOLOKE')</b>
                    </td>
                </tr>
            </table>
            @endif
            <script type="text/javascript">
                document.addEventListener("DOMContentLoaded", function (event) {
                    window.print();
                });
            </script>
        </body>
    </html>
