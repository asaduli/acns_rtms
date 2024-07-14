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
            <p>@lang('label.ACADEMIC_REPORT')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    @if (
                        !empty($request->batch_id) &&
                            !empty($centerId) &&
                            !empty($request->academic_level_id) &&
                            !empty($request->board_id) &&
                            !empty($request->division))
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                                <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |

                                <span>@lang('label.ACADEMIC_LEVEL'): {{ $academicLevelList[$request->academic_level_id] }}</span> |
                                <span>@lang('label.BOARD'): {{ $boardList[$request->board_id] }}</span> |
                                <span>@lang('label.DIVISION'): {{ $divisionList[$request->division] }}</span>
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.NAME')</th>
                                        <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter">@lang('label.GRADE')</th>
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
                                                <td class="text-center vcenter">{{ $target->grade }}</td>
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
                        </div>
                    @else
                        <!--details-->
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'):
                                    {{ !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.BATCH'):
                                    {{ !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') }}</span>
                                |

                                <span>@lang('label.ACADEMIC_LEVEL'):
                                    {{ !empty($request->academic_level_id) ? $academicLevelList[$request->academic_level_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.BOARD'):
                                    {{ !empty($request->board_id) ? $boardList[$request->board_id] : __('label.ALL') }}</span>
                                |
                                <span>@lang('label.DIVISION'):
                                    {{ !empty($request->division) ? $divisionList[$request->division] : __('label.ALL') }}</span>
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th rowspan="2" class="text-center vcenter">@lang('label.SERIAL')</th>
                                        <th rowspan="2" class="text-center vcenter">@lang('label.ACADEMIC_LEVEL')</th>
                                        <th colspan="{{ count($gradeArr) }}" class="text-center vcenter">
                                            @lang('label.GRADE')</th>
                                    </tr>
                                    <tr class="text-center">
                                        @if (!empty($gradeArr))
                                            @foreach ($gradeArr as $item)
                                                <th class="text-center vcenter">{{ $item }}</th>
                                            @endforeach
                                        @endif
                                    </tr>

                                </thead>
                                <tbody>
                                    @if (!empty($academicSummaryArr))
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($academicSummaryArr as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                <td class="text-center vcenter">
                                                    @if (!empty($academicLevelList[$target['academic_level']]))
                                                        {{ $academicLevelList[$target['academic_level']] }}
                                                    @endif
                                                </td>
                                                @if (!empty($gradeArr))
                                                    @foreach ($gradeArr as $gradeId => $item)
                                                        <td class="text-center vcenter bold">
                                                            {{ !empty($target[$gradeId]) ? $target[$gradeId] : 0 }}
                                                        </td>
                                                    @endforeach
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="{{ count($gradeArr) + 2 }}">@lang('label.NO_DATA_FOUND')</td>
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
                    <td colspan="7" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.ACADEMIC_REPORT') }}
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
                </tr>

            </thead>
        </table>


        <table>
            <thead>

                @if (
                    !empty($request->batch_id) &&
                        !empty($centerId) &&
                        !empty($request->academic_level_id) &&
                        !empty($request->board_id) &&
                        !empty($request->division))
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
                            {{ __('label.GRADE') }}</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.RESULT')</th>

                    </tr>
                @else
                    <tr>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" rowspan="2">
                            @lang('label.SERIAL')</th>
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" rowspan="2">
                            @lang('label.ACADEMIC_LEVEL')</th>
                        <th class="vcenter text-center" colspan="{{ count($gradeArr) }}"
                            style="border:1px solid #000; text-align : center;">
                            @lang('label.GRADE')</th>

                    </tr>

                    <tr class="text-center">
                        @if (!empty($gradeArr))
                            @foreach ($gradeArr as $item)
                                <th class="text-center vcenter" style="border:1px solid #000; text-align : center;">{{ $item }}</th>
                            @endforeach
                        @endif
                    </tr>

                @endif

            </thead>



            @if (
                !empty($request->batch_id) &&
                    !empty($centerId) &&
                    !empty($request->academic_level_id) &&
                    !empty($request->board_id) &&
                    !empty($request->division))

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


                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! !empty($target->grade) ? $target['grade'] : '' !!}
                                </td>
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
            @else
                <tbody>
                    @if (!empty($academicSummaryArr))
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($academicSummaryArr as $target)
                            <tr>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    {!! ++$sl !!}
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                    @if (!empty($academicLevelList[$target['academic_level']]))
                                        {{ $academicLevelList[$target['academic_level']] }}
                                    @endif
                                </td>


                                @if (!empty($gradeArr))
                                    @foreach ($gradeArr as $gradeId => $item)
                                        <td class="vcenter text-center"
                                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                            {{ !empty($target[$gradeId]) ? $target[$gradeId] : 0 }}
                                        </td>
                                    @endforeach
                                @endif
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
