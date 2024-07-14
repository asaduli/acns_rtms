   {{-- for incresing php.ini memory limit to convert large file to domPdf --}}
   @php
       if ($request->view == 'pdf') {
           ini_set('memory_limit', '3000M');
           ini_set('max_execution_time ', 360);
       } else {
           ini_set('memory_limit', '512M');
           ini_set('max_execution_time ', 120);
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

                   <link href="{{ asset('public/assets/global/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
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
               <p>@lang('label.STATE_WISE_DETAILS')</p>
           </div>
           <div class="report-title"></div>
           <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                @foreach ($recruitCountPerParadeAllCategory as $paradeState => $count)
                    <span>{{ "$paradeState: $count" }}</span> {{ !$loop->last ? '|' : null }}
                @endforeach
           </h5>
           <table class="table table-bordered table-hover">
               <thead>
                   <tr>
                       <th rowspan="2" class="vcenter">@lang('label.SL_NO')</th>
                       <th rowspan="2" class="vcenter text-center">@lang('label.PHOTO')</th>
                       <th rowspan="2" class="vcenter text-center">@lang('label.RECRUIT_NO')</th>
                       <th rowspan="2" class="vcenter">@lang('label.NAME')</th>
                       <th rowspan="2" class="text-center vcenter">@lang('label.ARMS_SERVICE')</th>
                       <th rowspan="2" class="vcenter text-center">@lang('label.ON_PARADE')</th>
                       <th class="vcenter text-center" colspan="6">@lang('label.ABSENT')</th>
                   <tr>
                       @if (!empty($rctStateArr))
                           @foreach ($rctStateArr as $id => $state)
                               @if ($id > 1)
                                   <th class="vcenter text-center">{!! $state !!}</th>
                               @endif
                           @endforeach
                       @endif
                   </tr>
                   </tr>
               </thead>
               <tbody>
                   @if (!empty($recruitArr))
                       @if (!$recruitArr->isEmpty())
                           <?php $sl = 0; ?>
                           @foreach ($recruitArr as $target)
                               <tr>
                                   <td class="vcenter">{!! ++$sl !!}</td>
                                   <td class="text-center vcenter">
                                       @if (Request::get('view') == 'pdf')
                                           <?php if (!empty($target['photo'])) { ?>
                                           <img width="50" height="auto"
                                               src="{!! base_path() !!}/public/uploads/recruit/{{ $target['photo'] }}"
                                               alt="{{ $target['full_name'] }}" />
                                           <?php } else { ?>
                                           <img width="50" height="auto"
                                               src="{!! base_path() !!}/public/img/unknown.png"
                                               alt="{{ $target['full_name'] }}" />
                                           <?php } ?>
                                       @else
                                           <?php if (!empty($target->photo)) { ?>
                                           <img width="50" height="auto"
                                               src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target['photo'] }}"
                                               alt="{{ $target['full_name'] }}" />
                                           <?php } else { ?>
                                           <img width="50" height="auto"
                                               src="{{ URL::to('/') }}/public/img/unknown.png"
                                               alt="{{ $target['full_name'] }}" />
                                           <?php } ?>
                                       @endif

                                   </td>
                                   <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                   <td class="vcenter">{!! $target['full_name'] !!}</td>
                                   <td class="vcenter text-center">{!! $target['arms_service'] !!}</td>
                                   @if (!empty($rctStateArr))
                                       @foreach ($rctStateArr as $stateId => $val)
                                           <?php
                                           $glyphicon = $textColor = '';
                                           if (!empty($rectStateList[$target['id']])) {
                                               if (!empty($rctStateInfo)) {
                                                   $glyphicon = $stateId == $rectStateList[$target['id']] ? 'glyphicon glyphicon-ok' : 'glyphicon glyphicon-remove';
                                                   $textColor = $stateId == $rectStateList[$target['id']] ? 'text-primary' : 'text-danger';
                                               }
                                           }
                                           ?>
                                           <td class="text-center vcenter">
                                               @if (!empty($rctStateInfo))
                                                   <span class="{!! $glyphicon . ' ' . $textColor !!}"> </span>
                                               @endif
                                           </td>
                                       @endforeach
                                   @endif
                               </tr>
                           @endforeach
                           <!--end foreach recruitArr-->
                       @endif
                   @else
                       <tr>
                           <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                       </tr>
                   @endif
                   <!--end check recruitArr-->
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
                   <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b>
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
