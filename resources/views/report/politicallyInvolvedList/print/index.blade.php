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
            <p>@lang('label.POLITICAL_INVOLVED_LIST')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    @if(!empty($request->batch_id) && !empty($centerId))
                    <div class="table-responsive">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR') :{{$trainingYearList[$request->training_year_id]}}</span> |
                            <span>@lang('label.BATCH') :{{$batchList[$request->batch_id]}}</span>
                            @if(in_array(Auth::user()->group_id, [1, 2, 3]))
                            | <span>@lang('label.CENTER') :{{$centerList[$centerId]}}</span>
                            @endif
                        </h5>
                        <table class="table table-bordered table-hover table-head-fixer-color">
                            <thead>
                                <tr>        
                                    <th class="text-center vcenter" rowspan="3">@lang('label.SERIAL')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.NAME')</th>
                                    <th class="text-center vcenter" rowspan="3">@lang('label.ARMS_SERVICES')</th>
                                    <th class="text-center vcenter" colspan="6">@lang('label.POLITICAL_ACTIVITIES')</th>
                                </tr>
                                <tr class="text-center">        
                                    <th class="vcenter" rowspan="2"> @lang('label.POLITICAL_PARTY_NAME') </th>
                                    <th class="vcenter" rowspan="2"> @lang('label.YEAR') </th>
                                    <th class="vcenter" rowspan="2">@lang('label.DESIGNATION') </th>
                                    <th class="text-center vcenter" colspan="2">@lang('label.TENURE') </th>
                                    <th class="vcenter" rowspan="2"> @lang('label.REMARKS') </th>
                                </tr>
                                <tr>
                                    <th>@lang('label.FROM_DATE')</th>
                                    <th>@lang('label.TO_DATE')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!$politicallyInvolvedInfo->isEmpty())
                                <?php
                                $sl = 0;
                                ?>
                                @foreach($politicallyInvolvedInfo as $target)
                                <tr>
                                    <td class="text-center vcenter"   rowspan="<?php echo count($target->politicalActivity) ?>">{{++$sl}}</td>
                                    <td class="text-center vcenter"   rowspan="<?php echo count($target->politicalActivity) ?>">
                                        @if(Request::get('view') == 'pdf')
                                        <?php if (!empty($target->photo)) { ?>
                                            <img width="50" height="auto"
                                                 src="{!! base_path() !!}/public/uploads/recruit/{{$target->photo}}"
                                                 alt="{{ $target->full_name}}" />
                                             <?php } else { ?>
                                            <img width="50" height="auto" src="{!! base_path() !!}/public/img/unknown.png"
                                                 alt="{{ $target->full_name}}" />
                                             <?php } ?>
                                        @else
                                        <?php if (!empty($target->photo)) { ?>
                                            <img width="50" height="auto"
                                                 src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}"
                                                 alt="{{ $target->full_name}}" />
                                             <?php } else { ?>
                                            <img width="50" height="auto" src="{{URL::to('/')}}/public/img/unknown.png"
                                                 alt="{{ $target->full_name}}" />
                                             <?php } ?>
                                        @endif

                                    </td>
                                    <td class="text-center vcenter"   rowspan="<?php echo count($target->politicalActivity) ?>">{{$target->recruit_no}}</td>
                                    <td class="text-left vcenter"  rowspan="<?php echo count($target->politicalActivity) ?>">{{$target->full_name}}</td>
                                    <td class="text-center vcenter"  rowspan="<?php echo count($target->politicalActivity) ?>">{{$target->code}}</td>
                                    <?php
                                    $i = 0;
                                    ?>
                                    @foreach($target->politicalActivity as $politicalActivityInfo)
                                    <?php
                                    if ($i > 0) {
                                        echo '<tr>';
                                    }
                                    ?>
                                    <td class="text-center vcenter">{!! $politicalActivityInfo->political_party_name !!}</td>
                                    <td class="text-center vcenter">{!! $politicalActivityInfo->year !!}</td>
                                    <td class="text-center vcenter">{!! $politicalActivityInfo->designation !!}</td>
                                    <td class="text-center vcenter">{!! $politicalActivityInfo->from_date !!}</td>
                                    <td class="text-center vcenter">{!!$politicalActivityInfo->to_date !!}</td>
                                    <td class="text-center vcenter">{!! $politicalActivityInfo->remarks !!}</td>
                                    <?php $i++; ?>
                                    @endforeach
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    @else
                    <!--details--> 
                    <div class="table-responsive">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR') :{{!empty($request->training_year_id)?$trainingYearList[$request->training_year_id]:__('label.ALL')}}</span> |
                            <span>@lang('label.BATCH') :{{!empty($request->batch_id)?$batchList[$request->batch_id]:__('label.ALL')}}</span>
                            @if(in_array(Auth::user()->group_id, [1, 2, 3]))
                            | <span>@lang('label.CENTER') :{{!empty($centerId)?$centerList[$centerId]:__('label.ALL')}}</span>
                            @endif
                        </h5>

                        <table class="table table-bordered table-hover table-head-fixer-color">
                            <thead>
                                <tr class="text-center">        
                                    <th class="text-center vcenter">@lang('label.SERIAL')</th>                  
                                    @if(!empty(Auth::user()->center_id))
                                    <th class="text-center vcenter">@lang('label.BATCH')</th>    
                                    @else
                                    <th class="text-center vcenter">@lang('label.CENTER')</th>    
                                    @endif               
                                    <th class="text-center vcenter">@lang('label.RECT')</th>               
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($politicallySummaryArr))
                                <?php
                                $sl = 0;
                                ?>
                                @foreach($politicallySummaryArr as $target)
                                <tr>
                                    <td class="text-center vcenter">{{++$sl}}</td>
                                    @if(!empty(Auth::user()->center_id))
                                    <td class="text-center vcenter">{{$target['batch_name']}}</td>  
                                    @else
                                    <td class="text-center vcenter">{{$target['center_name']}}</td> 
                                    @endif
                                    <td class="text-center vcenter bold">{{$target['total_rect']}}</td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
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
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON') {{ Helper::printDateTime(date('Y-m-d H:i:s')).' by '.Auth::user()->rank->code.'
                    '.Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function (event) {
                window.print();
            });
        </script>
    </body>
</html>
