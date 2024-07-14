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
            <p>@lang('label.RECRUIT_LIST')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                        <span>@lang('label.TRAINING_YEAR')
                            :{{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.BATCH')
                            :{{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                        |

                        <span>@lang('label.SKILL')
                            :{{ !empty($request->rec_skill_id) ? $skillList[$request->rec_skill_id] : __('label.ALL') }}</span>
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="center">
                                    <th class="vcenter text-center">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                    <th class="vcenter text-center">@lang('label.NAME')</th>
                                    {{-- <th class="vcenter text-center">@lang('label.ARMS_SVC')</th> --}}
                                    <th class="vcenter text-center">@lang('label.RECRUIT_TRADE')</th>
                                    <th class="vcenter text-center">@lang('label.TRADE')</th>
                                    <th class="text-center vcenter">@lang('label.MOBILE')</th>
                                </tr>
                            </thead>
                            <tbody id="exerciseData">
                                @if (!empty($recruitArr))
                                    <?php $sl = 0; ?>
                                    @foreach ($recruitArr as $item)
                                        <tr>
                                            <td class="vcenter text-center">{!! ++$sl !!}</td>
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
                                                    <img width="50" height="60"
                                                        src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                        alt="{!! $item->full_name !!}" />
                                                @endif
                                            </td>
                                            <td class="vcenter text-center">{!! $item->army_no !!}</td>
                                            <td class="vcenter text-center">{!! $item->recruit_no !!}</td>
                                            <td class="vcenter text-left">{!! $item->full_name !!}</td>
                                            {{-- <td class="vcenter text-left">{!! $item->arms_name !!}</td> --}}
                                            <td class="vcenter text-left">{!! !empty($recruitTradeArr[$item->recruit_trade]) ? $recruitTradeArr[$item->recruit_trade] : null !!}</td>
                                            <td class="vcenter text-left">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}</td>
                                            <td class="vcenter text-left">{!! $item->mobile_no !!}</td>
                                    @endforeach
                                @else
                                    <tr>
                                        <th colspan="2" class="text-center text-danger">
                                            @lang('label.NO_DATA_FOUND')
                                        </th>
                                    </tr>
                                @endif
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
                                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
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
                    <td colspan="7" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.RECRUIT_LIST') }}
                    </td>
                </tr>

                <tr></tr>

                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.TRAINING_YEAR')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.BATCH')
                    </th>


                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.SKILL')
                    </th>

                </tr>

                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') !!}
                    </th>


                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->rec_skill_id) ? $skillList[$request->rec_skill_id] : __('label.ALL') !!}
                    </th>

            </thead>
        </table>


        <table>
            <thead>

                <tr>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.SERIAL')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.PHOTO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.CHEST_NO')</th>   
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.RECRUIT_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.NAME')</th>
                    {{-- <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        {{ __('label.ARMS_SERVICE') }}</th> --}}
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.RECRUIT_TRADE')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.TRADE')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                        @lang('label.MOBILE')</th>

                </tr>

            </thead>


            <tbody>
              
                @if (!empty($recruitArr))
                    <?php $sl = 0; ?>
                    @foreach ($recruitArr as $item)
                        <tr>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! ++$sl !!}
                            </td>

                            <td class="text-center vcenter"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">

                                @if (!empty($item['photo']) && File::exists('public/uploads/recruit/' . $item['photo']))
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60" src="public/uploads/recruit/{{ $item['photo'] }}"
                                        alt="{!! $item->full_name ?? '' !!}">
                                @else
                                    <img style="text-align : center; display: inline-block; vertical-align: middle;"
                                        width="50" height="60" src="public/img/unknown.png"
                                        alt="{!! $item->full_name ?? '' !!}">
                                @endif
                            </td>
                            <td class="vcenter text-center"
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                             {!! $item['army_no'] !!}
                           </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['recruit_no'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['full_name'] !!}
                            </td>

                            {{-- <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $item['arms_name'] !!}
                            </td> --}}

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($recruitTradeArr[$item->recruit_trade]) ? $recruitTradeArr[$item->recruit_trade] : null !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.NOT_ASSIGNED_TRADE') !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($item->mobile_no) ? $item['mobile_no'] : '' !!}
                            </td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="vcenter">@lang('label.NO_DATA_FOUND')</td>
                    </tr>
                @endif

            </tbody>

        </table>


        <table>
            <thead>

                <tr></tr>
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

                    <td></td>
                    <td></td>

                    <td class="no-border  text-right" style="text-align : right; vertical-align: middle;" colspan="5" rowspan="2">
                        @lang('label.PRINTED_FROM_RTMS_SOFTWARE'),
                        @lang('label.POWERED_BY') &nbsp;
                        @lang('label.SWAPNOLOKE')
                    </td>
                </tr>

            </thead>
        </table>



@endif

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
