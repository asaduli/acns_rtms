
@if($request->view=='pdf'||$request->view=='print')
<html>
    <head>
        <title>@lang('label.RTMS_TITLE')</title>
        @if(Request::get('view') == 'print')
        <link rel="shortcut icon" href="{{URL::to('/')}}/public/img/favicon.ico" />
        <link href="{{asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css')}}" rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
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
            <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" /> @else
            <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" /> @endif
            <p>@lang('label.RECRUIT_LIST')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    <div class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                        <span>@lang('label.TRAINING_YEAR'): {{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                        <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |

                        <span>@lang('label.DIVISION'): {{!empty($request->permanent_division_id)?$divisionList[$request->permanent_division_id]:__('label.ALL')}}</span> |
                        <span>@lang('label.DISTRICT'): {{!empty($request->permanent_district_id)?$districtList[$request->permanent_district_id]:__('label.ALL')}}</span> |
                        <span>@lang('label.THANA'): {{!empty($request->permanent_thana_id)?$thanaList[$request->permanent_thana_id]:__('label.ALL')}}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                    <th class="text-center vcenter">@lang('label.NAME')</th>
                                    {{-- <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th> --}}
                                    <th class="text-center vcenter">@lang('label.VILL_ROAD_HOUSE')</th>
                                    <th class="text-center vcenter">@lang('label.POST_OFFICE')</th>
                                    <th class="text-center vcenter">@lang('label.POST_CODE')</th>
                                    <th class="text-center vcenter">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>

                                </tr>
                            </thead>
                            <tbody>
                                @if(!$borderDistanceInfo->isEmpty())
                                <?php
                                $sl = 0;
                                ?>
                                @foreach($borderDistanceInfo as $target)
                                <tr>
                                    <td class="text-center vcenter">{{++$sl}}</td>
                                    <td class="text-center vcenter">
                                        <?php if (!empty($target->photo)) { ?>
                                         @if(Request::get('view') == 'pdf')
                                            <img width="50" height="auto" src="{{ base_path() }}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}" />
                                         @else
                                            <img width="50" height="auto" src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="{{ $target->full_name}}" />

                                         @endif
                                                <?php } else { ?>
                                            <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png" alt="{{ $target->full_name}}" />
                                             <?php } ?>
                                    </td>
                                    <td class="text-center vcenter">{{$target->army_no}}</td>
                                    <td class="text-center vcenter">{{$target->recruit_no}}</td>
                                    <td class="text-left vcenter">{{$target->full_name}}</td>
                                    {{-- <td class="text-center vcenter">{{$target->code}}</td> --}}
                                    <td class="text-left vcenter">{{!empty($target->permanent_vil_road_house)?$target->permanent_vil_road_house:''}}</td>
                                    <td class="text-left vcenter">{{!empty($target->permanent_post_office)?$target->permanent_post_office:''}}</td>
                                    <td class="text-right vcenter">{{!empty($target->permanent_post_code)?$target->permanent_post_code:''}}</td>
                                    <td class="text-right vcenter">{{!empty($target->distance)?$target->distance:''}}</td>

                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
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

                    </div>
                </div>
            </div>
        </div>
    </div>


    @else
    <table>

        <thead>
            <tr>
                <th colspan="9" rowspan="2" style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">@lang('label.RECRUIT_LIST')</th>
            </tr>
            <tr></tr>
        </thead>
    </table>

    <table>
        <thead>
            <tr>
                <th colspan="9" style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                    <span>@lang('label.TRAINING_YEAR'): {{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.BATCH'): {{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span> |

                    <span>@lang('label.DIVISION'): {{!empty($request->permanent_division_id)?$divisionList[$request->permanent_division_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.DISTRICT'): {{!empty($request->permanent_district_id)?$districtList[$request->permanent_district_id]:__('label.ALL')}}</span> |
                    <span>@lang('label.THANA'): {{!empty($request->permanent_thana_id)?$thanaList[$request->permanent_thana_id]:__('label.ALL')}}</span>
                </th>
            </tr>
            <tr></tr>
            <tr>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.SERIAL')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.PHOTO')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.CHEST_NO')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.RECRUIT_NO')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.NAME')</th>
                {{-- <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.ARMS_AND_SERVICES')</th> --}}
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.VIL_ROAD_AND_HOUSE')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.POST_OFFICE')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.POST_CODE')</th>
                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">@lang('label.BORDER_DISTANCE')<br/>(@lang('label.KM'))</th>

            </tr>

        </thead>
        <tbody>
            @if(!$borderDistanceInfo->isEmpty())
            <?php
            $sl = 0;
            ?>
            @foreach($borderDistanceInfo as $target)
            <tr>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{++$sl}}</td>
                <td
                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                        width="50" height="60"
                        src="public/uploads/recruit/{{ $target['photo'] }}"
                        alt="{!! $target->name ?? '' !!}">
                @else
                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                        width="50" height="60" src="public/img/unknown.png"
                        alt="{!! $target->name ?? '' !!}">
                @endif

            </td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{$target->army_no}}</td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{$target->recruit_no}}</td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{$target->full_name}}</td>
                {{-- <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{$target->code}}</td> --}}
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{!empty($target->permanent_vil_road_house)?$target->permanent_vil_road_house:''}}</td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{!empty($target->permanent_post_office)?$target->permanent_post_office:''}}</td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{!empty($target->permanent_post_code)?$target->permanent_post_code:''}}</td>
                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">{{!empty($target->distance)?$target->distance:''}}</td>

            </tr>
            @endforeach
            @else
            <tr>
                <td colspan="9">@lang('label.NO_DATA_FOUND')</td>
            </tr>
            @endif
        </tbody>

    </table>
    <table>
        <tr>
            <td colspan="5" rowspan="2"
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

            <td   style="text-align : right; display: inline-block; vertical-align: middle; " colspan="4" rowspan="2">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
           <b>@lang('label.SWAPNOLOKE')</b>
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
