 {{-- for incresing php.ini memory limit to convert large file to domPdf --}}
 {{-- @php
     if ($request->view == 'pdf') {
         ini_set('memory_limit', '1000M');
         ini_set("pcre.backtrack_limit", "3000000");

     } else {
         ini_set('memory_limit', '512M');
     }
 @endphp --}}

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
             {{-- <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}" rel="stylesheet"
            type="text/css" /> --}}
         @endif
     </head>

     <body>
         <div class="header">
             @if (Request::get('view') == 'pdf')
                 <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
             @else
                 <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
             @endif
             <p>@lang('label.SQUAD_WISE_RESULT_REPORT')</p>
         </div>
         <div class="report-title"></div>
         @if(!empty($remarksCount))
         <p class="bold bg-green-haze font-purple" style="padding: 10px;">

             <span>@lang('label.TOTAL_RECRUIT') : {{ sizeof($targetArr) }}</span> |
             @foreach ($remarksCount as $remarksId => $countValue)
                 <span>{{ $remarksList[$remarksId] }} : {{ $countValue }}</span>
                 @if (!$loop->last)
                     |
                 @endif
             @endforeach
         </p>

         @endif
         <p class=" bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
            <span>@lang('label.TERM'): {{ $termList[$request->term_id] }}</span> |
            <span>@lang('label.BATTERY'): {{!empty($request->battery_id)? $batteryList[$request->battery_id]:__('label.ALL')}}</span>  |
            <span>@lang('label.SQUAD'):{{ !empty($request->squad_id) ? $squadList[$request->squad_id] : __('label.ALL') }}</span> |
             <span>@lang('label.MODULE'): {!! $moduleInfo->name ?? '' !!} </span> |
             <span>@lang('label.SUBJECT'): {!! $subjectInfo->name ?? '' !!}</span> |
             <span>@lang('label.EVENT'): {{ $eventList[$request->event_id] }}</span> |
             <span>@lang('label.PARTICULAR'): {{ !empty($request->particular_id) ? $particularList[$request->particular_id] : __('label.ALL') }}</span>
         </p>
         <table class="table table-bordered table-hover">
             <thead>
                 <?php
                 $colspan = 4;
                 if (!empty($particularData)) {
                     $colspan = count($particularData) * 2 + 2;
                     $rowspan =3;
                 } else {
                     $colspan = 2;
                     $rowspan=2;
                 }
                 ?>
                 <tr class="header-color">
                     <th class=" vcenter" rowspan="{{ $rowspan }}">@lang('label.SL_NO')</th>
                     <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.PHOTO')</th>
                     <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')</th>
                     <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.ARMY_NO')</th>
                     <th class="vcenter" rowspan="{{ $rowspan }}">@lang('label.NAME')</th>
                     <th class=" vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.BATTERY')</th>
                     <th class=" vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SQUAD')</th>
                     <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.TRADE')</th>
                     <th class="vcenter text-center" colspan="{!! $colspan !!}">{!! $eventInfo->name ?? null !!}</th>
                     <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.POSITION')</th>
                 </tr>
                 <tr>
                     <!-- show particular name-->
                     @if (!empty($particularData))
                         <!-- check particularData -->
                         @foreach ($particularData as $particularId => $val)
                             <!-- foreach particularData -->
                             <th class="vcenter text-center" colspan="2">{!! $particularList[$particularId] ?? null !!}</th>
                         @endforeach
                         <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                     @elseif(!empty($eventData))
                         <th class="vcenter text-center" >@lang('label.MKS')
                             <span>
                                 ({!! isset($eventData[$eventInfo->id]['mark']) ? Helper::numberFormat($eventData[$eventInfo->id]['mark']) : 0 !!})
                             </span>
                         </th>
                         <th class="vcenter text-center" >@lang('label.WT')
                             <span>
                                 ({!! isset($eventData[$eventInfo->id]['weight']) ? Helper::numberFormat($eventData[$eventInfo->id]['weight']) : 0 !!})
                             </span>
                         </th>
                     @endif
                     <!-- end check particularData -->

                 </tr>
                 @if (!empty($particularData))
                 <tr>
                     <!--show particular wise distributed mark and weight-->

                         <!-- check particularData -->
                         @foreach ($particularData as $particularId => $mks_wt)
                             <!-- foreach particularData -->
                             <th class="vcenter text-center">@lang('label.MKS')
                                 <span>
                                     ({!! isset($mks_wt['mark']) ? Helper::numberFormat($mks_wt['mark']) : 0 !!})
                                 </span>
                             </th>
                             <th class="vcenter text-center">@lang('label.WT')
                                 <span>
                                     ({!! isset($mks_wt['weight']) ? Helper::numberFormat($mks_wt['weight']) : 0 !!})
                                 </span>
                             </th>
                         @endforeach
                         <!-- end foreach particularData -->
                         <!-- event wise total mark and weight header-->
                         <th class="vcenter text-center">@lang('label.MKS')
                             <span>
                                 ({!! isset($headerPartMksWtTotalArr['total_mark'])
                                     ? Helper::numberFormat($headerPartMksWtTotalArr['total_mark'])
                                     : 0 !!})
                             </span>
                         </th>
                         <th class="vcenter text-center">@lang('label.WT')
                             <span>
                                 ({!! isset($headerPartMksWtTotalArr['total_weight'])
                                     ? Helper::numberFormat($headerPartMksWtTotalArr['total_weight'])
                                     : 0 !!})</span>
                         </th>
                   <!-- end check particularData -->

                 </tr>
                 @endif
             </thead>
             <tbody>
                 @if (!empty($targetArr))
                     <?php $sl = 0; ?>
                     @foreach ($targetArr as $target)
                         <tr>
                             <td class="vcenter">{!! ++$sl !!}</td>
                             <td class="text-center vcenter">
                                 {{-- @php
                                dd($targetArr);
                            @endphp --}}

                                 <?php
                                 $fileName = !empty($target['photo']) ? '/public/uploads/recruit/' . $target['photo'] : '/public/img/unknown.png';
                                 ?>
                                 @if (Request::get('view') == 'pdf')
                                     <img width="50" height="60" src="{{ base_path() . $fileName }}"
                                         alt="{{ $target['name'] }}" />
                                 @else
                                     <img width="50" height="60" src="{{ URL::to('/') . $fileName }}"
                                         alt="{{ $target['name'] }}" />
                                 @endif
                             </td>
                             <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                             <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                             <td class="vcenter">{!! $target['name'] !!}</td>
                             <td class="vcenter text-center" rowspan="">{!! $batteryList[$target['battery_id']] !!}</td>
                             <td class="vcenter text-center" rowspan="">{!! $squadList [$target['squad_id']] !!}</td>
                             <td class="vcenter text-center">{!! !empty($target['trade'])  ? $target['trade'] : __('label.NOT_ASSIGNED_YET')  !!}</td>
                             <!-- show mark and weight -->
                             @if (!empty($target['mark']))
                                 @if (is_array($target['mark']))
                                     @foreach ($target['mark'] as $particularId => $val)
                                         <td class="vcenter text-center">{!! $val !!}</td>
                                         <td class="vcenter text-center">{!! $target['weight'][$particularId] !!}</td>
                                     @endforeach
                                 @else
                                     <td class="vcenter text-center">{!! $target['mark'] !!}</td>
                                     <td class="vcenter text-center">{!! $target['weight'] !!}</td>
                                 @endif
                             @endif
                             @if (empty($eventData))
                                 <td class="vcenter text-center">{!! isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' !!}</td>
                                 <td class="vcenter text-center">{!! $target['total_weight'] ?? null !!}</td>
                             @endif
                             <!-- show mark and weight -->
                             <td class="vcenter text-center">
                                 {!! !empty($target['position']) ? $target['position'] : '0' !!}
                             </td>
                         </tr>
                     @endforeach
                     <!-- end foreach recruitArr -->
                 @else
                     <tr>
                         <td colspan="{!! $colspan + 11 !!}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                     </tr>
                 @endif
                 <!-- end check recruitArr -->
             </tbody>
         </table>
     @else

     <table>
        <thead>
            <tr>
                <th colspan="13" rowspan="2"
                    style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                    @lang('label.SQUAD_WISE_RESULT')
                </th>
            </tr>
            <tr>

            </tr>
        </thead>
    </table>
         <table class="table table-bordered table-hover">

             <?php
             $colspan = 4;
             if (!empty($particularData)) {
                 $colspan = count($particularData) * 2 + 2;
             } else {
                 $colspan = 2;
             }
             ?>

             <thead>
                <tr>
                    <th colspan="13" rowspan="2" style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        @if(!empty($remarksCount))
                            <span>@lang('label.TOTAL_RECRUIT') : {{ sizeof($targetArr) }}</span> |
                            @foreach ($remarksCount as $remarksId => $countValue)
                                <span>{{ $remarksList[$remarksId] }} : {{ $countValue }}</span>
                                @if (!$loop->last)
                                    |
                                @endif
                            @endforeach
                        @endif
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <th colspan="13" rowspan="2" style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                        <span>@lang('label.TERM'): {{ $termList[$request->term_id] }}</span> |
                        <span>@lang('label.BATTERY'): {{ !empty($request->battery_id)?$batteryList[$request->battery_id]:__('label.ALL') }}</span> |
                        <span>@lang('label.SQUAD'):{{ !empty($request->squad_id) ? $squadList[$request->squad_id] : __('label.ALL') }}</span> |
                        <span>@lang('label.MODULE'): {{ $moduleInfo->name ?? ''  }}</span> |
                        <span>@lang('label.SUBJECT'): {{ $subjectInfo->name ?? '' }}</span> |
                        <span>@lang('label.EVENT'): {{ $eventList[$request->event_id] }}</span> |
                        <span>@lang('label.PARTICULAR'): {{ !empty($request->particular_id) ? $particularList[$request->particular_id] : __('label.ALL') }}</span>

                    </th>
                </tr>
                <tr></tr>
             </thead>

         </table>


         <table>
             <thead>

                 <?php
                 $colspan = 4;
                 if (!empty($particularData)) {
                     $colspan = count($particularData) * 2 + 2;
                 } else {
                     $colspan = 2;
                 }
                 ?>

                 <tr>
                     <th class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold " rowspan="3">
                         @lang('label.SL_NO')</th>
                     <th class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold " rowspan="3">
                         @lang('label.PHOTO')</th>
                    <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold " rowspan="3">
                        {{ __('label.ARMY_NO') }}</th>
                     <th class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold" rowspan="3">
                         @lang('label.RECRUIT_NO')</th>


                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold" rowspan="3">
                    @lang('label.NAME')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold" rowspan="3">
                    @lang('label.BATTERY')</th>
                     <th class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold" rowspan="3">
                         @lang('label.SQUAD')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold " rowspan="3">
                    @lang('label.TRADE')</th>

                     <th class="text-center vcenter" style="border:1px solid #000; text-align : center;font-weight: bold"
                         colspan="{!! $colspan !!}">{!! $eventInfo->name ?? null !!}
                     </th>

                     <th class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight: bold " rowspan="3">
                         @lang('label.POSITION')</th>
                 </tr>

                 <tr>
                     <!-- show particular name-->
                     @if (!empty($particularData))
                         <!-- check particularData -->
                         @foreach ($particularData as $particularId => $val)
                             <!-- foreach particularData -->
                             <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold"
                                 colspan="2">{!! $particularList[$particularId] ?? null !!}</th>
                         @endforeach

                         <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold"
                             colspan="2">@lang('label.TOTAL')</th>
                     @elseif(!empty($eventData))
                         <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold"
                             rowspan="2">@lang('label.MKS')
                             <span>
                                 ({!! isset($eventData[$eventInfo->id]['mark']) ? Helper::numberFormat($eventData[$eventInfo->id]['mark']) : 0 !!})
                             </span>
                         </th>
                         <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold"
                             rowspan="2">@lang('label.WT')
                             <span>
                                 ({!! isset($eventData[$eventInfo->id]['weight']) ? Helper::numberFormat($eventData[$eventInfo->id]['weight']) : 0 !!})
                             </span>
                         </th>
                     @endif
                     <!-- end check particularData -->
                 </tr>
                 <tr>
                     <!--show particular wise distributed mark and weight-->
                     @if (!empty($particularData))
                         <!-- check particularData -->

                         {{-- <th colspan="7"></th> --}}
                         @foreach ($particularData as $particularId => $mks_wt)
                             <!-- foreach particularData -->
                             {{-- <th colspan="7"></th> --}}
                             <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold">
                                 @lang('label.MKS')
                                 <span>
                                     ({!! isset($mks_wt['mark']) ? Helper::numberFormat($mks_wt['mark']) : 0 !!})
                                 </span>
                             </th>
                             <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold">
                                 @lang('label.WT')
                                 <span>
                                     ({!! isset($mks_wt['weight']) ? Helper::numberFormat($mks_wt['weight']) : 0 !!})
                                 </span>
                             </th>
                         @endforeach
                         <!-- end foreach particularData -->
                         <!-- event wise total mark and weight header-->
                         <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold">
                             @lang('label.MKS')
                             <span>
                                 ({!! isset($headerPartMksWtTotalArr['total_mark'])
                                     ? Helper::numberFormat($headerPartMksWtTotalArr['total_mark'])
                                     : 0 !!})
                             </span>
                         </th>
                         <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold">
                             @lang('label.WT')
                             <span>
                                 ({!! isset($headerPartMksWtTotalArr['total_weight'])
                                     ? Helper::numberFormat($headerPartMksWtTotalArr['total_weight'])
                                     : 0 !!})</span>
                         </th>
                     @endif <!-- end check particularData -->

                 </tr>


             </thead>


             <tbody>

                 @if (!empty($targetArr))
                     <?php $sl = 0; ?>
                     @foreach ($targetArr as $target)
                         <tr>
                             <td class="vcenter text-center"
                                 style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                 {!! ++$sl !!}
                             </td>

                             <td class="vcenter text-center"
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
                             <td class="vcenter text-center"
                             style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                             {{$target['army_no'] }}
                            </td>

                             <td class="vcenter text-center"
                                 style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                 {{ $target['recruit_no']}}
                             </td>




                             <td class="vcenter text-center"
                             style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                             {{ $target['name'] }}
                         </td>
                         <td class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                         {{ $batteryList [$target['battery_id']] }}
                          </td>

                             <td class="vcenter text-center"
                                 style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                 {{ $squadList[$target['squad_id'] ]}}
                             </td>
                             <td class="vcenter text-center"
                             style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                             {{ !empty($target['trade'])  ? $target['trade'] : __('label.NOT_ASSIGNED_YET')   }}
                         </td>

                             @if (!empty($target['mark']))
                                 @if (is_array($target['mark']))
                                     @foreach ($target['mark'] as $particularId => $val)
                                         <td class="vcenter text-center"
                                             style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                             {{ $val }}</td>
                                         <td class="vcenter text-center"
                                             style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                             {{ $target['weight'][$particularId] }}</td>
                                     @endforeach
                                 @else
                                     <td class="vcenter text-center"
                                         style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                         {{ $target['mark'] }}</td>
                                     <td class="vcenter text-center"
                                         style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                         {{ $target['weight'] }}</td>
                                 @endif
                             @endif
                             @if (empty($eventData))
                                 <td class="vcenter text-center"
                                     style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                     {{ isset($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : '--' }}
                                 </td>
                                 <td class="vcenter text-center"
                                     style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                     {{ $target['total_weight'] ?? null }}</td>
                             @endif
                             <!-- show mark and weight -->
                             <td class="vcenter text-center"
                                 style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                 {{ !empty($target['position']) ? $target['position'] : '0' }}
                             </td>

                         </tr>
                     @endforeach
                     <!-- end foreach recruitArr -->
                 @else
                     <tr>
                         <td colspan="{!! $colspan + 11 !!}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                     </tr>
                 @endif
             </tbody>
         </table>

         <table>
            <tr></tr>
            <tr>
                <td colspan="6" rowspan="2"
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
                <td class="no-border  text-right" style="text-align : center; vertical-align: middle;" colspan="5" rowspan="2">
                    @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                    &nbsp; <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>

 @endif

 @if ($request->view == 'print' || $request->view == 'pdf')
     <table class="no-border">
         <tr>
             <td class="no-border text-left">@lang('label.REPORT_GENERATED_ON')
                 {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                     ' by ' .
                     Auth::user()->rank->code .
                     ' ' .
                     Auth::user()->full_name }}
             </td>
             <td class="no-border text-right">
                 @lang('label.PRINTED_FROM_ACNS_SOFTWARE')
                 @lang('label.POWERED_BY') &nbsp;
                 <b>@lang('label.SWAPNOLOKE')</b>
             </td>
         </tr>
     </table>
     <script type="text/javascript">
         document.addEventListener("DOMContentLoaded", function(event) {
             window.print();
         });
     </script>
     </body>
 @endif


 </html>
