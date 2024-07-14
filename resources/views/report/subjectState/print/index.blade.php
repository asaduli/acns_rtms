{{-- for incresing php.ini memory limit to convert large file to domPdf --}}
@php
    if ($request->view == 'pdf') {
        ini_set('memory_limit', '1000M');
        ini_set("pcre.backtrack_limit", "3000000");
    } else {
        ini_set('memory_limit', '512M');
    }
@endphp
@if ($request->view == 'pdf' || $request->view == 'print')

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
        @endif
    </head>

    <body>

        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <p>(@lang('label.SUBJECT_STATE'))</p>
        </div>
        <div class="report-title"></div>
        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
            | <span>@lang('label.STATUS'): {{ $statusList[$request->status_id] }}</span>
        </h5>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <?php
                    $rowspan = 1;
                    if ($eventWiseCol == 1) {
                        $rowspan = 3;
                    } else {
                        $rowspan = 2;
                    }
                    ?>
                    <th class="vcenter" rowspan="{{ $rowspan }}">@lang('label.SL_NO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.PHOTO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.CHEST_NO')</th>
                    <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')</th>
                    <th class=" text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.NAME')</th>
                    {{-- <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.ARMS_SVC')</th> --}}

                    <th class="text-center vcenter"
                        colspan="{{ !empty($countSubWiseEvent) ? array_sum($countSubWiseEvent) : 1 }}">
                        @lang('label.WT') (@lang('label.PARCENTAGE'))</th>
                </tr>
                @if ($eventWiseCol == 1)
                    @if (!empty($subWithEventArr))
                        <tr>
                            @foreach ($subWithEventArr as $subjectId => $eventArr)
                                <th class="text-center vcenter"
                                    colspan="{{ isset($countSubWiseEvent[$subjectId]) ? $countSubWiseEvent[$subjectId] : 1 }}">
                                    {{ isset($subjectNameList[$subjectId]) ? $subjectNameList[$subjectId] : '' }}
                                </th>
                            @endforeach
                        </tr>
                    @endif
                @endif
                @if (!empty($subWithEventArr))
                    <tr>
                        @foreach ($subWithEventArr as $subjectId => $eventArr)
                            @if (empty($eventArr[0]))
                                <th class="text-center vcenter">
                                    {{ isset($subjectNameList[$subjectId]) ? $subjectNameList[$subjectId] : '' }}
                                    @isset($subPercentArr[$subjectId])
                                        ({{ $subPercentArr[$subjectId] }}@lang('label.PARCENTAGE'))
                                    @endisset
                                </th>
                            @else
                                @foreach ($eventArr as $eventId)
                                    <th class="text-center vcenter">
                                        {{-- <br />@lang('label.EVENT'): --}}
                                        {{ isset($eventList[$eventId]) ? $eventList[$eventId] : '' }}
                                        ({{ isset($eventPercentArr[$eventId]) ? $eventPercentArr[$eventId] : '' }}@lang('label.PARCENTAGE'))
                                    </th>
                                @endforeach
                            @endif
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <?php
                        $totalSubject = 0;
                        if (!empty($target['subject_id'])) {
                            $totalSubject = count($target['subject_id']);
                        }
                        ?>
                        @if (count($subjectIdArr) == $totalSubject)
                            <tr>
                                <td class="vcenter">{!! ++$sl !!}</td>
                                <td class="vcenter text-center">
                                    @if (!empty($target['photo']))
                                        @if (Request::get('view') == 'pdf')
                                            <img width="50" height="60"
                                                src="{!! base_path() !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                                alt="{!! $target['name'] !!}" />
                                        @else
                                            <img width="50" height="60"
                                                src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                                alt="{!! $target['name'] !!}" />
                                        @endif
                                    @else
                                        @if (Request::get('view') == 'pdf')
                                            <img width="50" height="60"
                                                src="{!! base_path() !!}/public/img/unknown.png"
                                                alt="{!! $target['name'] !!}" />
                                        @else
                                            <img width="50" height="60"
                                                src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                alt="{!! $target['name'] !!}" />
                                        @endif
                                    @endif
                                </td>
                                <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                <td class="vcenter">{!! $target['name'] !!}</td>
                                {{-- <td class="vcenter text-center">{!! $target['arms_service'] !!}</td> --}}
                                @foreach ($subWithEventArr as $subjectId => $eventArr)
                                    @if (empty($eventArr[0]))
                                        @if (!empty($targetArr[$recruitId]['subject_id'][$subjectId]))
                                            <td class="vcenter text-center">
                                                {{ isset($targetArr[$recruitId]['subject_id'][$subjectId]) ? $targetArr[$recruitId]['subject_id'][$subjectId] : '' }}
                                            </td>
                                        @else
                                            <td class="vcenter text-center">

                                            </td>
                                        @endif
                                    @else
                                        @foreach ($eventArr as $eventId)
                                            @if (!empty($targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId]))
                                                <td class="vcenter text-center">
                                                    {{ isset($targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId]) ? $targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId] : '' }}
                                                </td>
                                            @else
                                                <td class="vcenter text-center">

                                                </td>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->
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
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                    <b>@lang('label.SWAPNOLOKE')</b>
                </td>
            </tr>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th colspan="{{ count($subjectNameList) + 5 }}" rowspan="2"
                        style="text-align : center; vertical-align: middle; font-size:15px;font-weight:bold; ">
                        @lang('label.SUBJECT_STATE')</th>
                </tr>
                <tr></tr>
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="{{ count($subjectNameList) + 5 }}"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
                        | <span>@lang('label.STATUS'): {{ $statusList[$request->status_id] }}</span>
                    </th>
                </tr>
                <tr></tr>
                <tr>
                    <?php
                    $rowspan = 1;
                    if ($eventWiseCol == 1) {
                        $rowspan = 3;
                    } else {
                        $rowspan = 2;
                    }
                    ?>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="{{ $rowspan }}">@lang('label.SL_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="{{ $rowspan }}">@lang('label.PHOTO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                    rowspan="{{ $rowspan }}">@lang('label.CHEST_NO')</th>    
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')</th>
                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="{{ $rowspan }}">@lang('label.NAME')</th>
                    {{-- <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        rowspan="{{ $rowspan }}">@lang('label.ARMS_AND_SERVICES')</th> --}}

                    <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                        colspan="{{ !empty($countSubWiseEvent) ? array_sum($countSubWiseEvent) : 1 }}">
                        @lang('label.WT') (@lang('label.PARCENTAGE'))</th>
                </tr>
                @if ($eventWiseCol == 1)
                    @if (!empty($subWithEventArr))
                        <tr>
                            @foreach ($subWithEventArr as $subjectId => $eventArr)
                                <th style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;"
                                    colspan="{{ isset($countSubWiseEvent[$subjectId]) ? $countSubWiseEvent[$subjectId] : 1 }}">
                                    {{ isset($subjectNameList[$subjectId]) ? $subjectNameList[$subjectId] : '' }}
                                </th>
                            @endforeach
                        </tr>
                    @endif
                @endif
                @if (!empty($subWithEventArr))
                    <tr>
                        @foreach ($subWithEventArr as $subjectId => $eventArr)
                            @if (empty($eventArr[0]))
                                <th
                                    style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">
                                    {{ isset($subjectNameList[$subjectId]) ? $subjectNameList[$subjectId] : '' }}
                                    @isset($subPercentArr[$subjectId])
                                        ({{ $subPercentArr[$subjectId] }}@lang('label.PARCENTAGE'))
                                    @endisset
                                </th>
                            @else
                                @foreach ($eventArr as $eventId)
                                    <th
                                        style="border:1px solid #000; text-align : center;  vertical-align: middle;font-weight: bold;">

                                        {{ isset($eventList[$eventId]) ? $eventList[$eventId] : '' }}
                                        ({{ isset($eventPercentArr[$eventId]) ? $eventPercentArr[$eventId] : '' }}@lang('label.PARCENTAGE'))
                                    </th>
                                @endforeach
                            @endif
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @if (!empty($targetArr))
                    <?php $sl = 0; ?>
                    @foreach ($targetArr as $recruitId => $target)
                        <?php
                        $totalSubject = 0;
                        if (!empty($target['subject_id'])) {
                            $totalSubject = count($target['subject_id']);
                        }
                        ?>
                        @if (count($subjectIdArr) == $totalSubject)
                            <tr>
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! ++$sl !!}</td>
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
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! $target['army_no'] !!}</td>
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! $target['recruit_no'] !!}</td>
                                <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! $target['name'] !!}</td>
                                {{-- <td style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                    {!! $target['arms_service'] !!}</td> --}}
                                @foreach ($subWithEventArr as $subjectId => $eventArr)
                                    @if (empty($eventArr[0]))
                                        @if (!empty($targetArr[$recruitId]['subject_id'][$subjectId]))
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                {{ isset($targetArr[$recruitId]['subject_id'][$subjectId]) ? $targetArr[$recruitId]['subject_id'][$subjectId] : '' }}
                                            </td>
                                        @else
                                            <td
                                                style="border:1px solid #000; text-align : center; vertical-align: middle;">

                                            </td>
                                        @endif
                                    @else
                                        @foreach ($eventArr as $eventId)
                                            @if (!empty($targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId]))
                                                <td
                                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">
                                                    {{ isset($targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId]) ? $targetArr[$recruitId]['subject_id'][$subjectId]['event_id'][$eventId] : '' }}
                                                </td>
                                            @else
                                                <td
                                                    style="border:1px solid #000; text-align : center; vertical-align: middle;">

                                                </td>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                    <!-- end foreach targetArr -->
                @else
                    <tr>
                        <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                    </tr>
                @endif
                <!-- end check targetArr -->

            </tbody>
        </table>
        <table>
            <tr>
                <td colspan="5" style="border:1px solid #000; text-align : left; vertical-align: middle;">
                    @lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        '
                                                                                                                                                                                                                        ' .
                        Auth::user()->full_name }}
                </td>
                <td colspan="{{ count($subjectNameList) }} "
                    style="border:1px solid #000; text-align : right; vertical-align: middle;">@lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                    @lang('label.POWERED_BY')
                    &nbsp;<b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>

@endif

@if ($request->view == 'print')
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) {
            window.print();
        });
    </script>
@endif
</body>

</html>
