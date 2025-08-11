   {{-- for incresing php.ini memory limit to convert large file to domPdf --}}
   {{-- @php
       if ($request->view == 'pdf') {
        ini_set("pcre.backtrack_limit", "3000000");
           ini_set('memory_limit', '3000M');
           ini_set('max_execution_time ', 360);
       }
   @endphp --}}


   @if (request()->view == 'print' || request()->view == 'pdf')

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

               <p>@lang('label.NOMINAL_ROLL')</p>
           </div>
           <div class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
               <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
               <span>@lang('label.BATCH'):
                   {{ !empty(request()->batch_id) ? $batchList[request()->batch_id] : __('label.ALL') }}</span> |
               <span>@lang('label.TERM'):
                   {{ !empty(request()->term_id) ? $termList[request()->term_id] : __('label.ALL') }}</span>
               |
               <span>@lang('label.BATTERY'):
                   {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span> |
               <span>@lang('label.SQUAD'):
                   {{ !empty(request()->squad_id) ? $squadList[request()->squad_id] : __('label.ALL') }}</span>
           </div>
           <table class="table table-bordered table-hover">
               <thead>
                   <?php
                   $rowspan = 0;
                   if (!empty(Request::get('show_result'))) {
                       $rowspan = 2;
                   }
                   $numCol = 10;
                   ?>
                   <tr>
                       <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SL_NO')</th>
                       <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')</th>
                       <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.PHOTO')</th>
                       <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.NAME')</th>
                       @if (!empty(Request::get('batch_id')))
                       <?php $numCol++; ?>
                       <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.BATCH')</th>
                       @endif

                       <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SQUAD')</th>
                       <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.BATTERY')</th>
                       {{-- <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.MOBILE')</th> --}}
                       <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.TRADE')</th>
                       {{-- <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.TRANSFERRED_UNIT')</th> --}}
                       <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.GRAND_TOTAL') (@lang('label.WEIGHT'))
                        </th>
                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.SQUAD_POSITION')
                        </th>
                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.BATTERY_POSITION')
                        </th>
                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.OVERALL_POSITION')
                        </th>

                       @if (!empty(Request::get('show_result')))
                           <th class="text-center vcenter" colspan="{{ $rowspan }}">@lang('label.WT')</th>
                       @endif
                   </tr>
                   @if (!empty(Request::get('show_result')))
                       <?php $numCol += 2; ?>
                       <tr>
                           <th class="vcenter text-center">@lang('label.TOTAL')</th>
                           <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                       </tr>
                   @endif
               </thead>
               <tbody>
                   <tr></tr>
                   @if ($targetArr->isNotEmpty())
                       <?php
                       $sl = 0;
                       $squadId = null;
                       ?>
                       @foreach ($targetArr as $item)
                           {{-- <?php
                           if ($item->squad_id != $squadId) {
                               $squadId = $item->squad_id;

                               if (!empty($squadList[$item->squad_id])) {
                                   $squadName = $squadList[$item->squad_id];
                               } else {
                                   $squadName = null;
                               }
                               echo '<tr class="bg-grey-steel">
                                                                                                                                                                                                                                                                                                                                                    <th colspan="' .
                                   $numCol .
                                   '" class="text-center">' .
                                   $squadName .
                                   '</th>
                                                                                                                                                                                                                                                                                                                                                </tr>';
                           }
                           ?> --}}
                           <tr>
                               <td class="vcenter text-center">{!! ++$sl !!}</td>
                               <td class="vcenter text-center">{!! $item->recruit_no !!}</td>
                               <td class="vcenter text-center">
                                   @if (!empty($item->photo))
                                       @if (Request::get('view') == 'pdf')
                                           <img width="50" height="60"
                                               src="{!! base_path() !!}/public/uploads/recruit/{!! $item->photo !!}"
                                               alt="{!! $item->full_name !!}" />
                                       @else
                                           <img width="50" height="60"
                                               src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $item->photo !!}"
                                               alt="{!! $item->full_name !!}" />
                                       @endif
                                   @else
                                       @if (Request::get('view') == 'pdf')
                                           <img width="50" height="60"
                                               src="{!! base_path() !!}/public/img/unknown.png"
                                               alt="{!! $item->full_name !!}" />
                                       @else
                                           <img width="50" height="60"
                                               src="{!! URL::to('/') !!}/public/img/unknown.png"
                                               alt="{!! $item->full_name !!}" />
                                       @endif
                                   @endif
                               </td>
                               <td class="vcenter text-left">{!! $item->full_name !!}</td>
                               @if (!empty(Request::get('batch_id')))
                               <td class="vcenter  text-center">{!! !empty($batchList[$item->batch_id]) ? $batchList[$item->batch_id] : '' !!}</td>
                               @endif
                               <td class="vcenter text-center">{!! $squadList[$item->squad_id] ?? '' !!}</td>
                               <td class="vcenter text-center">{!! $batteryList[$item->battery_id] ?? '' !!}</td>
                               {{-- <td class="vcenter text-left">{!! $item->mobile_no !!}</td> --}}
                               <td class="vcenter text-center">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.TRADE_1') !!}</td>
                               {{-- <td class="vcenter  text-center">{!! isset($unitArr[$item->id]) ? $unitArr[$item->id] : ""  !!}</td> --}}
                               <td class="vcenter text-center">{!! Helper::numberFormat($item->total_weight) ?? "" !!} </td>
                               <td class="vcenter text-center">{{  $item->squad_position ??''}}</td>
                               <td class="vcenter text-center">{{ $item->battery_position ??'' }} </td>
                               <td class="vcenter text-center">{{ $item->position ??''  }} </td>

                               @if (!empty(Request::get('show_result')))
                                   <td class="vcenter text-center">
                                    <?php
                                    //calculation grand total mks and wt
                                    // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                                    $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                    $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                    $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                    $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                    ?>
                                       {!! !empty($gTotalWt) ? Helper::numberFormat($gTotalWt) : '' !!}
                                   </td>
                                   <td class="vcenter text-center">
                                       <?php

                                       ?>
                                       {!! !empty($finalArr[$item->id]['total_weight'])
                                           ? Helper::numberFormat($finalArr[$item->id]['total_weight'])
                                           : '--' !!}

                                   </td>
                               @endif
                           </tr>
                       @endforeach
                       <!-- end foreach tergetArr -->
                   @else
                       <tr>
                           <td colspan="{{ $numCol }}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                       </tr>
                   @endif
                   <!-- end check recruitArr -->
               </tbody>
           </table>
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
                   <td class="no-border  text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b>
                   </td>
               </tr>
           </table>
       @else
            <table>
                <thead>
                    <tr>
                        <th colspan="13" rowspan="2"
                            style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                            @lang('label.NOMINAL_ROLL')
                        </th>
                    </tr>
                    <tr>

                    </tr>
                </thead>
            </table>
           <table class="table table-bordered table-hover">
               <thead>
                   <tr>
                    <th colspan="11" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                    <span>@lang('label.TRAINING_YEAR'):{{ $trainingYearList[request()->training_year_id] }}</span> |
                    <span>@lang('label.BATCH'):{{ !empty(request()->fil_batch_id) ? $batchList[request()->fil_batch_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.TERM'):{{ !empty(request()->term_id) ? $termList[request()->term_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.BATTERY'):{{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.SQUAD'):{{ !empty(request()->squad_id) ? $squadList[request()->squad_id] : __('label.ALL') }}</span>

                   </th>

                   </tr>

               </thead>
           </table>

           <table>

               <thead>

                   <?php
                   $rowspan = 0;
                   if (!empty(Request::get('show_result'))) {
                       $rowspan = 2;
                   }
                   $numCol = 9;
                   ?>
                   <tr>
                       <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           @lang('label.SL_NO')</th>
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.RECRUIT_NO')</th>    
                       <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           @lang('label.PHOTO')</th>
                           <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           @lang('label.NAME')</th>
                        {{-- <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.CHEST_NO')</th> --}}
                     
                        @if (!empty(Request::get('batch_id')))
                        <?php $numCol++; ?>
                        <th class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;"
                            rowspan="2">@lang('label.BATCH')</th>
                       @endif
                       <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           {{ __('label.SQUAD') }}</th>
                       <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           {{ __('label.BATTERY') }}</th>
                       {{-- <th class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                           @lang('label.MOBILE')</th> --}}
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.TRADE')</th>
                        {{-- <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        {{ __('label.TRANSFERRED_UNIT') }}</th> --}}
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.GRAND_TOTAL') (@lang('label.WEIGHT'))</th>
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.SQUAD_POSITION')</th>
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.BATTERY_POSITION')</th>
                        <th class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; vertical-align: middle;font-weight:bold;" rowspan="2">
                        @lang('label.OVERALL_POSITION')</th>  


                       @if (!empty(Request::get('show_result')))
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight:bold;"
                               colspan="2">@lang('label.WT')</th>
                       @endif
                   </tr>
                   @if (!empty(Request::get('show_result')))
                       <?php $numCol += 2; ?>
                       <tr>

                           <th class="vcenter text-center"  style="border:1px solid #000; text-align : center;font-weight:bold;">@lang('label.TOTAL')</th>
                           <th class="text-center vcenter"  style="border:1px solid #000; text-align : center;font-weight:bold;">@lang('label.ACHIEVED')</th>
                       </tr>
                   @else
                       <tr></tr>
                   @endif
               </thead>


               <tbody>

                   @if ($targetArr->isNotEmpty())
                       <?php
                       $sl = 0;
                       $squadId = null;
                       ?>
                       @foreach ($targetArr as $item)
                           {{-- <?php
                           if ($item->squad_id != $squadId) {
                               $squadId = $item->squad_id;

                               if (!empty($squadList[$item->squad_id])) {
                                   $squadName = $squadList[$item->squad_id];
                               } else {
                                   $squadName = null;
                               }

                               echo '<tr class="bg-grey-steel">
                                                                                                                                                                                                                                                                                                                                                <th colspan="' .
                                   $numCol .
                                   '" class="text-center" style="border:1px solid #000; text-align : center;">' .
                                   $squadName .
                                   '</th>
                                                                                                                                                                                                                                                                                                                                            </tr>';
                           }
                           ?> --}}
                           <tr>
                               <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {!! ++$sl !!}
                               </td>
                               <td class="vcenter text-center"
                               style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                               {{ $item['recruit_no'] }}
                                 </td>

                               <td class="text-center vcenter"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                   @if (!empty($item['photo']) && File::exists('public/uploads/recruit/' . $item['photo']))
                                       <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                           width="50" height="60"
                                           src="public/uploads/recruit/{{ $item['photo'] }}"
                                           alt="{!! $item->full_name ?? '' !!}">
                                   @else
                                       <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                           width="50" height="60" src="public/img/unknown.png"
                                           alt="{!! $item->full_name ?? '' !!}">
                                   @endif
                               </td>

                               <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ $item['full_name'] }}
                               </td>

                               {{-- <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ $item['army_no'] }}
                               </td> --}}

                             
                               @if (!empty(Request::get('batch_id')))
                               <td  style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ !empty($batchList[$item->batch_id]) ? $batchList[$item->batch_id] : '' }}
                               </td>
                              @endif


                               <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ $squadList[$item->squad_id] ?? ''}}
                               </td>
                               <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ $batteryList[$item->battery_id] ?? ''}}
                               </td>
                               {{-- <td class="vcenter text-center"
                                   style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                   {{ $item['mobile_no'] }}
                               </td> --}}
                               <td class="vcenter text-center"
                               style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {{ !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.TRADE_1') }}
                              </td>
                               {{-- <td class="vcenter text-center"
                               style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                               {{ isset($unitArr[$item->id]) ? $unitArr[$item->id] : ""  }}
                           </td> --}}

                           <td class="vcenter text-center"
                           style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {{ Helper::numberFormat($item->total_weight)?? "" }}
                          </td>
                          <td class="vcenter text-center"
                          style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                           {{  $item->squad_position ??'' }}
                         </td>
                         <td class="vcenter text-center"
                         style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                          {{ $item->battery_position ??'' }}
                        </td>
                        <td class="vcenter text-center"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                         {{ $item->position ??'' }}
                       </td>


                               @if (!empty(Request::get('show_result')))
                                   <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       <?php
                                       //calculation grand total mks and wt
                                       // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                                       $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                       $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                       $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                       $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                       ?>
                                       {!! !empty($gTotalWt) ? Helper::numberFormat($gTotalWt) : '' !!}
                                   </td>
                                   <td class="vcenter text-center" style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                       {!! !empty($finalArr[$item->id]['total_weight'])
                                           ? Helper::numberFormat($finalArr[$item->id]['total_weight'])
                                           : '--' !!}

                                   </td>
                               @endif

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

                <td class="no-border  text-right" style="text-align : right;vertical-align: middle;" colspan="5" rowspan="2">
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
