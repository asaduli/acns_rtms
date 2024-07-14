   {{-- for incresing php.ini memory limit to convert large file to domPdf --}}
   @php
       if ($request->view == 'pdf' || $request->view == 'excel') {
           ini_set('memory_limit', '2000M');
       } 
   @endphp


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
                   <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
               @else
                   <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
               @endif
               <p>@lang('label.RELIGOIN_WISE_SUMMARY')</p>
           </div>
           <div id="reportBody">
               <div class="row">
                   <div class="col-md-12">
                       <div class="table-responsive">
                           @if (!empty($request->batch_id) && !empty($centerId) && !empty($request->religion_id))
                               <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                   <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                                   <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                                   @if (in_array(Auth::user()->group_id, [1, 2]))
                                       <span>@lang('label.CENTER'): {{ $centerList[$centerId] }}</span> |
                                   @endif
                                   <span>@lang('label.RELIGION'): {{ $religionList[$request->religion_id] }}</span>
                               </h5>
                               <table class="table table-bordered table-hover table-head-fixer-color">
                                   <thead>
                                       <tr class="text-center">
                                           <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                           <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                           <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                           <th class="text-center vcenter">@lang('label.NAME')</th>
                                           <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                           <th class="text-center vcenter">@lang('label.HEIGHT')</th>
                                           <th class="text-center vcenter">@lang('label.DATE_OF_BIRTH')</th>
                                       </tr>
                                   </thead>
                                   <tbody>
                                       @if (!empty($religionRectInfo))
                                           <?php
                                           $sl = 0;
                                           ?>
                                           @foreach ($religionRectInfo as $target)
                                               <tr>
                                                   <td class="text-center vcenter">{{ ++$sl }}</td>
                                                   <td class="text-center vcenter">
                                                       @if (Request::get('view') == 'pdf')
                                                           <?php if (!empty($target->photo)) { ?>
                                                           <img width="50" height="auto"
                                                               src="{!! base_path() !!}/public/uploads/recruit/{{ $target->photo }}"
                                                               alt="{{ $target->full_name }}" />
                                                           <?php } else { ?>
                                                           <img width="50" height="auto"
                                                               src="{!! base_path() !!}/public/img/unknown.png"
                                                               alt="{{ $target->full_name }}" />
                                                           <?php } ?>
                                                       @else
                                                           <?php if (!empty($target->photo)) { ?>
                                                           <img width="50" height="auto"
                                                               src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                                               alt="{{ $target->full_name }}" />
                                                           <?php } else { ?>
                                                           <img width="50" height="auto"
                                                               src="{{ URL::to('/') }}/public/img/unknown.png"
                                                               alt="{{ $target->full_name }}" />
                                                           <?php } ?>
                                                       @endif

                                                   </td>
                                                   <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                                                   <td class="text-left vcenter">{{ $target->full_name }}</td>
                                                   <td class="text-center vcenter">{{ $target->code }}</td>
                                                   <?php
                                                   $height = $target['ht_ft'] . '\' ' . $target['ht_inch'] . '"';
                                                   if ($target['ht_ft'] == 0 && $target['ht_inch'] == 0) {
                                                       $height = '';
                                                   }
                                                   ?>
                                                   <td class="text-center vcenter">{{ $height }}</td>
                                                   <td class="text-center vcenter">
                                                       {{ Helper::formatDate2($target->date_of_birth) }}</td>
                                               </tr>
                                           @endforeach
                                       @else
                                           <tr>
                                               <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
                                           </tr>
                                       @endif
                                   </tbody>
                               </table>
                           @else
                               <!--details-->
                               <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                   <span>@lang('label.TRAINING_YEAR'):
                                       {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                                   |
                                   <span>@lang('label.BATCH'):
                                       {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                                   |
                                   <span>@lang('label.RELIGION'):
                                       {{ !empty($request->religion_id) ? $religionList[$request->religion_id] : __('label.ALL') }}</span>
                               </h5>
                               <table class="table table-bordered table-hover table-head-fixer-color">
                                   <thead>
                                       <tr class="text-center">
                                           <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                           <th class="text-center vcenter">@lang('label.RELIGION')</th>
                                           <th class="text-center vcenter">@lang('label.RECT')</th>
                                       </tr>
                                   </thead>
                                   <tbody>
                                       @if (!empty($religionRectSummary))
                                           <?php
                                           $sl = 0;
                                           ?>
                                           @foreach ($religionRectSummary as $target)
                                               <tr>
                                                   <td class="text-center vcenter">{{ ++$sl }}</td>
                                                   <td class="text-center vcenter">
                                                       @if (!empty($religionList[$target->religion_id]))
                                                           {{ $religionList[$target->religion_id] }}
                                                       @endif
                                                   </td>
                                                   <td class="text-center vcenter bold">{{ $target->total_rect }}</td>
                                               </tr>
                                           @endforeach
                                       @else
                                           <tr>
                                               <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
                                           </tr>
                                       @endif
                                   </tbody>
                               </table>
                           @endif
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
                           ' ' .
                           Auth::user()->full_name }}
                   </td>
                   <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b>
                   </td>
               </tr>
           </table>
       @else
           <table>
               <thead>

                   <tr>
                       <td colspan="7" rowspan="2" class="text-center vcenter"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           {{ __('label.RELIGOIN_WISE_SUMMARY') }}
                       </td>
                   </tr>

                   <tr></tr>
                   <tr>
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           @lang('label.TRAINING_YEAR')
                       </th>
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           @lang('label.BATCH')
                       </th>
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           {{ __('label.RELIGION') }}
                       </th>
                   </tr>

                   <tr>
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           {!! !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') !!}
                       </th>
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') !!}
                       </th>
                       @if (in_array(Auth::user()->group_id, [1, 2]))
                           <th class="text-left"
                               style="text-align : center; display: inline-block; vertical-align: middle;">
                               {!! !empty($request->center_id) ? $centerList[$request->center_id] : __('label.ALL') !!}
                           </th>
                       @endif
                       <th class="text-left"
                           style="text-align : center; display: inline-block; vertical-align: middle;">
                           {!! !empty($request->religion_id) ? $religionList[$request->religion_id] : __('label.ALL') !!}
                       </th>

                   </tr>

               </thead>

           </table>

           <table>

               <thead>

                   @if (!empty($request->batch_id) && !empty($centerId) && !empty($request->religion_id))
                       <tr>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.SL_NO')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.PHOTO')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.RECRUIT_NO')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.NAME')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               {{ __('label.ARMS_SERVICE') }}</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               {{ __('label.HEIGHT') }}</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.DATE_OF_BIRTH')</th>
                       @else
                       <tr>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.SL_NO')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.RELIGION')</th>
                           <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                               @lang('label.RECT')</th>

                       </tr>
                   @endif
               </thead>

               @if (!empty($request->batch_id) && !empty($centerId) && !empty($request->religion_id))

                   <tbody>

                       @if (!empty($religionRectInfo))
                           <?php
                           $sl = 0;
                           ?>
                           @foreach ($religionRectInfo as $target)
                               <tr>
                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! ++$sl !!}
                                   </td>

                                   <td class="text-center vcenter"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                       @if (!empty($target['photo']) && File::exists('public/uploads/recruit/' . $target['photo']))
                                           <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                               width="50" height="60"
                                               src="public/uploads/recruit/{{ $target['photo'] }}"
                                               alt="{!! $target->full_name ?? '' !!}">
                                       @else
                                           <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                               width="50" height="60" src="public/img/unknown.png"
                                               alt="{!! $target->full_name ?? '' !!}">
                                       @endif
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! $target['recruit_no'] !!}
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! $target['full_name'] !!}
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! $target['code'] !!}
                                   </td>

                                   <?php
                                   $height = $target['ht_ft'] . '\' ' . $target['ht_inch'] . '"';
                                   if ($target['ht_ft'] == 0 && $target['ht_inch'] == 0) {
                                       $height = '';
                                   }
                                   ?>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! $height !!}
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! Helper::formatDate2($target->date_of_birth) !!}
                                   </td>

                               </tr>
                           @endforeach
                       @else
                           <tr>
                               <td colspan="12" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                           </tr>
                       @endif
                   </tbody>
               @else
                   <tbody>
                       @if (!empty($religionRectSummary))
                           <?php
                           $sl = 0;
                           ?>
                           @foreach ($religionRectSummary as $target)
                               <tr>
                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! ++$sl !!}
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       @if (!empty($religionList[$target->religion_id]))
                                           {{ $religionList[$target->religion_id] }}
                                       @endif
                                   </td>

                                   <td class="vcenter text-center"
                                       style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                       {!! $target['total_rect'] !!}
                                   </td>
                               </tr>
                           @endforeach
                       @else
                           <tr>
                               <td colspan="12" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                           </tr>

                       @endif

                   </tbody>
               @endif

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
                           ' ' .
                           Auth::user()->full_name }}
                   </td>
                   <td></td>
                   <td class="no-border" style="vertical-align: middle;" colspan="6" rowspan="2">
                       @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                       @lang('label.POWERED_BY')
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
