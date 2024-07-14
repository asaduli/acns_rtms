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
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.DROP_RECRUIT_LIST')</p>
        </div>
        <div class="report-title">
        </div>
        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.BATCH'):{{ !empty($request->fil_batch_id) ? $batchList[$request->fil_batch_id] : __('label.ALL') }}</span> |
            <span>@lang('label.COMPANY'):{{ !empty($request->company_id) ? $companyList[$request->company_id] : __('label.ALL') }}</span> |
            <span>@lang('label.SEARCH'): {{ !empty($request->fil_search) ? $request->fil_search : __('label.ALL') }}</span>  |
            <span>@lang('label.DROP_STATUS'): {{ !empty($request->fil_drop_sts_id) ? $dropStatusList[$request->fil_drop_sts_id] : __('label.ALL') }}</span>
        </h5>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center vcenter">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                    <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                    <th class="text-center vcenter">@lang('label.BATCH')</th>
                    <th class="text-center vcenter">@lang('label.COMPANY')</th>
                    <th class="text-center vcenter">@lang('label.DROP_STATUS')</th>
                    <th class="text-center vcenter">@lang('label.DROP_DATE')</th>
                    <th class="text-center vcenter">@lang('label.DROP_REMARKS')</th>
                </tr>
            </thead>
            <tbody>
                @if (!$targetArr->isEmpty())
                    <?php
                    $page = Input::get('page');
                    $page = empty($page) ? 1 : $page;
                    $sl = ($page - 1) * Session::get('paginatorCount');
                    ?>
                    @foreach ($targetArr as $target)
                        <tr>
                            <td class="vcenter">{{ ++$sl }}</td>

                            <td class="text-center vcenter">
                                <?php if (!empty($target->photo)) {?>
                                <img width="50" height="60"
                                    src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                    alt="{{ $target->full_name }}" />
                                <?php } else {?>
                                <img width="50" height="60" src="{{ URL::to('/') }}/public/img/unknown.png"
                                    alt="{{ $target->full_name }}" />
                                <?php }?>
                            </td>

                            <td class="vcenter">{!! $target->army_no !!}</td>
                            <td class="vcenter">{!! $target->recruit_no !!}</td>
                            <td class="vcenter">{!! $target->full_name !!}</td>
                            <td class="text-center vcenter">{!! $target->batch_name !!}</td>
                            <td class="text-center vcenter">{!! $target->company !!}</td>
                            <td class="text-center vcenter">{!! $target->drop_status_name !!}</td>
                            <td class="text-center vcenter">{!! !empty($target->drop_date) ? Helper::formatDate2($target->drop_date) : '' !!}</td>
                            <td class="text-center vcenter">{!! $target->drop_remarks !!}</td>

                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_FOUND')</td>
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
    @else

            <table>
                <thead>
                    <tr>
                        <th colspan="13" rowspan="2"
                            style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold;">
                            @lang('label.DROP_RECRUIT_LIST')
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
                    <span>@lang('label.BATCH'):{{ !empty($request->fil_batch_id) ? $batchList[$request->fil_batch_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.COMPANY'):{{ !empty($request->company_id) ? $companyList[$request->company_id] : __('label.ALL') }}</span> |
                    <span>@lang('label.SEARCH'): {{ !empty($request->fil_search) ? $request->fil_search : __('label.ALL') }}</span>  |
                    <span>@lang('label.DROP_STATUS'): {{ !empty($request->fil_drop_sts_id) ? $dropStatusList[$request->fil_drop_sts_id] : __('label.ALL') }}</span>
                   </th>
                </tr>

                <tr>
                </tr>

            </thead>
        </table>

        <table>

            <thead>
                <tr>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center; font-weight: bold;">
                        @lang('label.SL_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.PHOTO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.CHEST_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.RECRUIT_NO')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.FULL_NAME')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.BATCH')</th>        
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        {{ __('label.COMPANY') }}</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.DROP_STATUS')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.DROP_DATE')</th>
                    <th class="vcenter text-center" style="border:1px solid #000; text-align : center;font-weight: bold;">
                        @lang('label.DROP_REMARKS')</th>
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
                            {!! $target['army_no'] !!}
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
                            {!! $target['batch_name'] !!}
                           </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!!  $target['company'] !!}
                            </td>

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['drop_status_name'] !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($target['drop_date']) ? Helper::formatDate2($target['drop_date']) : '' !!}
                            </td>
                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['drop_remarks'] !!}
                            </td>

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
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') &nbsp;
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
