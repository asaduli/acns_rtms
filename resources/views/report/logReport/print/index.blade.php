
       <html>
       <head>
           <title>@lang('label.RTMS_TITLE')</title>
           @if (Request::get('view') == 'print')
               <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.png" />
               <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                   type="text/css" />
           @elseif(Request::get('view') == 'pdf')
               <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.png" />
               <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                   rel="stylesheet" type="text/css" />
               <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                   rel="stylesheet" type="text/css" />
           @endif
       </head>

       <body>
           <div class="header">
               @if (Request::get('view') == 'pdf')
                   <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="AC&S Logo" />
               @else
                   <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="AC&S Logo" />
               @endif

               <p>@lang('label.LOG_REPORT')</p>
           </div>
           <div class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
               <span>{{ "From: ".request()->from_date." To: ".request()->to_date }}</span> 
           </div>
           <table class="table table-bordered table-hover">
               <thead>     
                   <tr>
                    <th class="vcenter text-center">@lang('label.DATE')</th>
                    <th class="vcenter text-center">@lang('label.NAME')</th>
                    <th class="vcenter text-center">@lang('label.USER_GROUP')</th>
                    <th class="vcenter text-center">@lang('label.LOGIN')</th>
                    <th class="vcenter text-center">@lang('label.LOGOUT')</th>
                   </tr>
               </thead>
               <tbody> 
                @if ($logData->isNotEmpty())

                @foreach ($logData as $date=>$users)

                     @foreach ($users as $userData)

                        @foreach ( $userData['info'] as $item )                                
                 
                            <tr>

                                @if(isset($item['date_span_count']))
                                <td rowspan="{{ $item['date_span_count'] }}"  class="vcenter">{{ $date }}</td>
                                @endif
                                @if(isset($item['user_span_count']))
                                <td rowspan="{{ $item['user_span_count'] }}" class="vcenter">{{ $userData['user_name'] }} </td>
                                <td rowspan="{{ $item['user_span_count'] }}" class="vcenter">{{  $userData['group_name'] }}</td>
                                @endif                                       
                                <td>{{  !empty($item['login_datetime']) ?"{$item['login_datetime']->format('F, d Y h:i:s A')} ({$item['login_datetime']->diffForHumans()})" :''}}</td>
                                <td>{{  !empty($item['logout_datetime']) ? "{$item['logout_datetime']->format('F, d Y h:i:s A')} ({$item['logout_datetime']->diffForHumans()})":''}}</td>
                            </tr>
                        @endforeach

                    @endforeach

                @endforeach
                <!--end foreach recruitArr-->

                    @else
                        <tr>
                            <td colspan="5" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                        </tr>
                    @endif
    
               </tbody>
           </table>

           <table class="no-border">
               <tr class="no-border">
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

   <script type="text/javascript">
       document.addEventListener("DOMContentLoaded", function(event) {
           window.print();
       });
   </script>

   </body>
   </html>
