<html>
    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if(Request::get('view') == 'print')
        <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
        <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet" type="text/css" /> @elseif(Request::get('view') == 'pdf')
        <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/print.css'}}" rel="stylesheet" type="text/css"
        />
        <link href="{{ base_path().'/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css'}}" rel="stylesheet" type="text/css"
        /> 
        @endif
    </head>
    <body>
        <div class="header">
            @if(Request::get('view') == 'pdf')
            <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" /> @else
            <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" /> @endif
            <p>@lang('label.EVENT_WISE_RESULT_REPORT')</p>
        </div>
        <div class="report-title"></div>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.ARMS_SVC')</th>
                        <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
                        <th class=" vcenter" rowspan="2">@lang('label.NAME')</th>
                            <!-- show event name-->
                            @if(!empty($eventMksWtArr))
                            <!-- check eventMksWtArr -->
                            @foreach($eventMksWtArr as $eventId => $val)
                            <!-- foreach eventMksWtArr -->
                            <th class="vcenter text-center" colspan="2">{!! $eventList[$eventId] or null !!}</th>
                            @endforeach
                            <!-- end foreach eventMksWtArr -->
                            <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                            @endif
                            <!-- end check eventMksWtArr -->
                        <th class="vcenter text-center" rowspan="2">@lang('label.POSITION')</th>
                    </tr>
                    <tr>
                        <!--show event wise distributed mark and weight-->
                        @if(!empty($eventMksWtArr))
                        <!-- check eventMksWtArr -->
                        @foreach($eventMksWtArr as $eventId => $mks_wt)
                        <!-- foreach eventMksWtArr -->
                        <th class="vcenter text-center">@lang('label.MKS') <span>({!! $mks_wt['mark'] or 0!!})</span>
                        </th>
                        <th class="vcenter text-center">@lang('label.WT') <span>({!! $mks_wt['weight'] or 0!!})</span>
                        </th>
                        @endforeach
                        <!-- end foreach eventMksWtArr -->
                        <!-- event wise total mark and weight header-->
                        <th class="vcenter text-center">@lang('label.MKS') <span>({!!
                            isset($headerMksWtTotalArr['total_mark']) ?
                            Helper::numberFormat($headerMksWtTotalArr['total_mark']): 0 !!})</span></th>
                        <th class="vcenter text-center">@lang('label.WT') <span>({!!
                            isset($headerMksWtTotalArr['total_weight']) ?
                            Helper::numberFormat($headerMksWtTotalArr['total_weight']): 0 !!})</span></th>
                        @endif
                        <!-- end check eventMksWtArr -->
                    </tr>
                </thead>
                <tbody>
                        @if(!empty($targetArr))
                        <?php $sl = 0; ?>
                        @foreach($targetArr as $target)
                        <tr>
                            <td class="vcenter">{!! ++$sl !!}</td>
                            <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                            <td class="vcenter text-center">{!! $target['arms_service']  !!}</td>
                            <td class="text-center vcenter">
                                <?php
                                $fileName = (!empty($target['photo'])) ? '/public/uploads/recruit/' . $target['photo'] : '/public/img/unknown.png';
                                ?>
                                @if(Request::get('view') == 'pdf')
                                <img width="50" height="60" src="{{base_path().$fileName }}" alt="{{$target['name']}}"/>
                                @else
                                <img width="50" height="60" src="{{URL::to('/').$fileName }}" alt="{{$target['name']}}"/>
                                @endif
                            </td>
                            <td class="vcenter">{!! $target['name'] !!}</td>
                        
                            <!-- show mark and weight -->
                            @if(is_array($target['mark']))
                                @foreach ($target['mark'] as $eventId => $val)
                                    <td class="vcenter text-center">{!! !empty($val) ? Helper::numberFormat($val) : null !!}</td>
                                    <td class="vcenter text-center">{!! $target['weight'][$eventId] !!}</td>
                                @endforeach
                            @endif
                            <td class="vcenter text-center">{!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : null!!}</td>
                            <td class="vcenter text-center">{!! $target['total_weight'] !!}</td>
                            <!-- show mark and weight -->
                            <td class="vcenter text-center">{!! $positionArr[Helper::numberFormat($target['total_weight'])] or null !!}</td>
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
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                    '.Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function(event) {
                // window.print();
            });
        </script>
    </body>
</html>
