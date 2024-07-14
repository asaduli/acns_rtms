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
                        <span>@lang('label.TRAINING_YEAR'):
                            {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.BATCH'):

                        <span>@lang('label.ACADEMIC_LEVEL'):
                            {{ !empty($request->academic_level_id) ? $academicLevelList[$request->academic_level_id] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.BOARD'):
                            {{ !empty($request->board_id) ? $boardList[$request->board_id] : __('label.ALL') }}</span> |
                        <span>@lang('label.DIVISION'):
                            {{ !empty($request->division) ? $divisionList[$request->division] : __('label.ALL') }}</span>
                        |
                        <span>@lang('label.GRADE'):
                            {{ !empty($request->grade_id) ? $gradeList[$request->grade_id] : __('label.ALL') }}</span>
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                    <th class="text-center vcenter">@lang('label.NAME')</th>
                                    {{-- <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th> --}}
                                    <th class="text-center vcenter">@lang('label.RESULT')</th>

                                </tr>
                            </thead>
                            <tbody>
                                @if (!$academicLevelInfo->isEmpty())
                                    <?php
                                    $sl = 0;
                                    ?>
                                    @foreach ($academicLevelInfo as $target)
                                        <tr>
                                            <td class="text-center vcenter">{{ ++$sl }}</td>
                                            <td class="text-center vcenter">
                                                <?php if (!empty($target->photo)) { ?>
                                                @if (Request::get('view') == 'pdf')
                                                    <img width="50" height="auto"
                                                        src="{!! base_path() !!}/public/uploads/recruit/{{ $target->photo }}"
                                                        alt="{{ $target->full_name }}" />
                                                @else
                                                    <img width="50" height="auto"
                                                        src="{{ URL::to('/') }}/public/uploads/recruit/{{ $target->photo }}"
                                                        alt="{{ $target->full_name }}" />
                                                @endif
                                                <?php } else { ?>
                                                <img width="50" height="auto"
                                                    src="{{ URL::to('/') }}/public/img/unknown.png"
                                                    alt="{{ $target->full_name }}" />
                                                <?php } ?>
                                            </td>
                                            <td class="text-center vcenter">{{ $target->army_no }}</td>
                                            <td class="text-center vcenter">{{ $target->recruit_no }}</td>
                                            <td class="text-left vcenter">{{ $target->full_name }}</td>
                                            {{-- <td class="text-center vcenter">{{ $target->code }}</td> --}}
                                            <td class="text-center vcenter">{{ $target->result }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7">@lang('label.NO_DATA_FOUND')</td>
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
                        @lang('label.ACADEMIC_LEVEL')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.BOARD')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.DIVISION')
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.GRADE')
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
                        {!! !empty($request->academic_level_id) ? $academicLevelList[$request->academic_level_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->board_id) ? $boardList[$request->board_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->division) ? $divisionList[$request->division] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ !empty($request->grade_id) ? $gradeList[$request->grade_id] : __('label.ALL') }}
                    </th>
                </tr>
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
                        @lang('label.RESULT')</th>

                </tr>
            </thead>

            <tbody>

                @if (!$academicLevelInfo->isEmpty())
                    <?php
                    $sl = 0;
                    ?>
                    @foreach ($academicLevelInfo as $target)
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

                            {{-- <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! $target['code'] !!}
                            </td> --}}

                            <td class="vcenter text-center"
                                style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                {!! !empty($target->result) ? $target['result'] : '' !!}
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
                    <td colspan="3" rowspan="2"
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
                    <td class="no-border  text-right" style="text-align : right;" colspan="3" rowspan="2">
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
