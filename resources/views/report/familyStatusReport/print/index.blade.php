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
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}" rel="stylesheet"
                type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}" rel="stylesheet"
                type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>@lang('label.FAMILY_STATUS_REPORT')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    @if (
                        !empty($request->batch_id) &&
                            !empty($centerId) &&
                            !empty($request->profession_id) &&
                            !empty($request->relation_family_id))
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR') :{{ $trainingYearList[$request->training_year_id] }}</span> |
                                <span>@lang('label.BATCH') :{{ $batchList[$request->batch_id] }}</span> |
                                <span>@lang('label.PROFESSION') :{{ $professionList[$request->profession_id] }}</span> |
                                <span>@lang('label.RELATION') :{{ $relationList[$request->relation_family_id] }}</span>
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">
                                            {{ $relationList[$request->relation_family_id] }} @lang('label.NAME')</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$familyStatusInfo->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($familyStatusInfo as $target)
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
                                                <td class="text-left vcenter">{{ $target->name }}</td>

                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6">@lang('label.NO_DATA_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!--details-->
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR')
                                    :{{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.BATCH')
                                    :{{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                                |

                                <span>@lang('label.PROFESSION')
                                    :{{ !empty($request->profession_id) ? $professionList[$request->profession_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.RELATION')
                                    :{{ !empty($request->relation_family_id) ? $relationList[$request->relation_family_id] : __('label.ALL') }}</span>
                            </h5>

                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PROFESSION')</th>
                                        <th class="text-center vcenter">@lang('label.TOTAL')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$FmRelationSummary->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($FmRelationSummary as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">
                                                    {{ $target->profession }}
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
                        </div>
                    @endif
                </div>
            </div>
        </div>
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
                    <th colspan="8" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">
                        @lang('label.FAMILY_STATUS_REPORT')</th>
                </tr>
                <tr></tr>
            </thead>
        </table>
        <table>
            <thead>
                <tr>

                    <th colspan="8"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR')
                            :{{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.BATCH')
                            :{{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span> |
                        
                        <span>@lang('label.PROFESSION')
                            :{{ !empty($request->profession_id) ? $professionList[$request->profession_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.RELATION')
                            :{{ !empty($request->relation_family_id) ? $relationList[$request->relation_family_id] : __('label.ALL') }}</span>
                    </th>
                </tr>
            </thead>
        </table>

        @if (
            !empty($request->batch_id) &&
                !empty($centerId) &&
                !empty($request->profession_id) &&
                !empty($request->relation_family_id));
            <table>
                <thead>
                    <tr>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.SERIAL')</th>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.PHOTO')</th>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.RECRUIT_NO')</th>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.NAME')</th>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            @lang('label.ARMS_AND_SERVICES')</th>
                        <th
                            style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                            {{ $relationList[$request->relation_family_id] }} @lang('label.NAME')</th>

                    </tr>
                </thead>
                <tbody>
                    @if (!$familyStatusInfo->isEmpty())
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($familyStatusInfo as $target)
                            <tr>
                                <td class="text-center vcenter">{{ ++$sl }}</td>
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

                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->recruit_no }}</td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->full_name }}</td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->code }}</td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->name }}</td>

                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                @lang('label.NO_DATA_FOUND')</td>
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

                    <td   style="text-align : right; display: inline-block; vertical-align: middle; " colspan="4" rowspan="2">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                   <b>@lang('label.SWAPNOLOKE')</b>
                    </td>
                </tr>
            </table>
          @else
            <table>
                <thead>
                    <tr>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            @lang('label.SERIAL')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            @lang('label.PROFESSION')</th>
                        <th style="border:1px solid #000; text-align : center;  vertical-align: middle;">
                            @lang('label.TOTAL')</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!$FmRelationSummary->isEmpty())
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($FmRelationSummary as $target)
                            <tr>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ ++$sl }}</td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->profession }}
                                </td>
                                <td
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {{ $target->total_rect }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3">@lang('label.NO_DATA_FOUND')</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <table>
                <tr>
                    <td colspan="6" rowspan="2"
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

                    <td   style="text-align : right; vertical-align: middle; " colspan="6" rowspan="2">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                   &nbsp;<b>@lang('label.SWAPNOLOKE')</b>
                    </td>
                </tr>
            </table>


        @endif

@endif
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function(event) {
        window.print();
    });
</script>
</body>

</html>
