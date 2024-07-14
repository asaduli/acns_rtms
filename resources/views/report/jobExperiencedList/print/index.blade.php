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
            <p>@lang('label.JOB_EXPERIENCED_LIST')</p>
        </div>
        <div id="reportBody">
            <div class="row">
                <div class="col-md-12">
                    @if (!empty($request->batch_id) && !empty($centerId))
                        <div class="table-responsive">
                            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                                <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
                                @if (in_array(Auth::user()->group_id, [1, 2]))
                                    |
                                    <span>@lang('label.CENTER'): {{ $centerList[$centerId] }}</span>
                                @endif
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.SERIAL')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.NAME')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.ARMS_SERVICES')</th>
                                        <th class="text-center vcenter" colspan="5">@lang('label.GOVT_EXPERIENCE')</th>
                                    </tr>
                                    <tr class="text-center">
                                        <th class="vcenter" rowspan="2"> {{ __('label.INSTITUTE_NAME') }} </th>
                                        <th class="vcenter" rowspan="2"> {{ __('label.APPOINTMENT') }} </th>
                                        <th class="vcenter text-center"colspan="2"> {{ __('label.DURATION') }} </th>
                                        <th class="tooltips vcenter text-center" rowspan="2">
                                            {{ __('label.REMARKS') }} </th>
                                    </tr>
                                    <tr>
                                        <th>@lang('label.FROM_DATE')</th>
                                        <th>@lang('label.TO_DATE')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$jobExpRectInfo->isEmpty())
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($jobExpRectInfo as $target)
                                            <tr>
                                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience); ?>">
                                                    {{ ++$sl }}</td>
                                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience); ?>">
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
                                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience); ?>">
                                                    {{ $target->recruit_no }}</td>
                                                <td class="text-left vcenter" rowspan="<?php echo count($target->govtJobExperience); ?>">
                                                    {{ $target->full_name }}</td>
                                                <td class="text-center vcenter" rowspan="<?php echo count($target->govtJobExperience); ?>">
                                                    {{ $target->code }}</td>
                                                <?php
                                                $i = 0;
                                                ?>
                                                @foreach ($target->govtJobExperience as $jobExperience)
                                                    <?php
                                                    if ($i > 0) {
                                                        echo '<tr>';
                                                    }
                                                    ?>
                                                    <td class="text-center vcenter">
                                                        {{ $jobExperience->institute_name }}</td>
                                                    <td class="text-center vcenter">{{ $jobExperience->appointment }}
                                                    </td>
                                                    <td class="text-center vcenter">{{ $jobExperience->from_date }}
                                                    </td>
                                                    <td class="text-center vcenter">{{ $jobExperience->to_date }}</td>
                                                    <td class="text-center vcenter">{{ $jobExperience->remarks }}</td>
                                                    <?php $i++; ?>
                                                @endforeach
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
                                @if (in_array(Auth::user()->group_id, [1, 2]))
                                    |
                                    <span>@lang('label.CENTER'):
                                        {{ !empty($centerId) ? $centerList[$centerId] : __('label.ALL') }}</span>
                                @endif
                            </h5>
                            <table class="table table-bordered table-hover table-head-fixer-color">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center vcenter">@lang('label.SERIAL')</th>
                                        @if (!empty(Auth::user()->center_id))
                                            <th class="text-center vcenter">@lang('label.BATCH')</th>
                                        @else
                                            <th class="text-center vcenter">@lang('label.CENTER')</th>
                                        @endif
                                        <th class="text-center vcenter">@lang('label.RECT')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($jobExpSummaryArr))
                                        <?php
                                        $sl = 0;
                                        ?>
                                        @foreach ($jobExpSummaryArr as $target)
                                            <tr>
                                                <td class="text-center vcenter">{{ ++$sl }}</td>
                                                @if (!empty(Auth::user()->center_id))
                                                    <td class="text-center vcenter">
                                                        {{ $target['batch_name'] }}
                                                    </td>
                                                @else
                                                    <td class="text-center vcenter">
                                                        {{ $target['center_name'] }}
                                                    </td>
                                                @endif
                                                <td class="text-center vcenter bold">{{ $target['total_rect'] }}</td>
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
                    <td colspan="7" rowspan="2" class="text-center vcenter"
                        style="text-align : center; display: inline-block; vertical-align: middle;">
                        {{ __('label.JOB_EXPERIENCED_LIST') }}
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
                    {{-- @if (in_array(Auth::user()->group_id, [1, 2, 3]))
                        <th class="text-left"
                            style="text-align : center; display: inline-block; vertical-align: middle;">
                            {{ __('label.CENTER') }}
                        </th>
                    @endif --}}

                </tr>

                <tr>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->training_year_id) ? $trainingYearList[$request->training_year_id] : __('label.ALL') !!}
                    </th>
                    <th class="text-left" style="text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($request->batch_id) ? $batchList[$request->batch_id] : __('label.ALL') !!}
                    </th>

                    {{-- @if (in_array(Auth::user()->group_id, [1, 2, 3]))
                        <th class="text-left"
                            style="text-align : center; display: inline-block; vertical-align: middle;">
                            {!! !empty($request->center_id) ? $centerList[$request->center_id] : __('label.ALL') !!}
                        </th>
                    @endif --}}
                </tr>
            </thead>
        </table>



        <table>

            <thead>

                @if (!empty($request->batch_id) && !empty($centerId))
                    <tr>
                        <th class="vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;">
                            @lang('label.SL_NO')</th>
                        <th class="vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;">
                            @lang('label.PHOTO')</th>
                        <th class="vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;">
                            @lang('label.RECRUIT_NO')</th>
                        <th class="vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;">
                            @lang('label.NAME')</th>
                        <th class="vcenter text-center" rowspan="3"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.ARMS_SERVICE') }}</th>
                        <th class="vcenter text-center" colspan="5"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.GOVT_EXPERIENCE') }}</th>

                    </tr>

                    <tr>

                        <th class="vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.INSTITUTE_NAME') }}</th>
                        <th class="vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.APPOINTMENT') }}</th>
                        <th class="vcenter text-center" colspan="2"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.DURATION') }}</th>
                        <th class="vcenter text-center" rowspan="2"
                            style="border:1px solid #000; text-align : center;">
                            {{ __('label.REMARKS') }}</th>

                    </tr>

                    <tr>


                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            @lang('label.FROM_DATE')</th>

                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;">
                            {{ __('label.TO_DATE') }}</th>


                    </tr>
                @else
                    <tr>

                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" colspan="3">
                            @lang('label.SERIAL')</th>

                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" colspan="3">
                            {{ __('label.BATCH') }}</th>

                        @if (in_array(Auth::user()->group_id, [1, 2]))
                            <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" colspan="3">
                                {{ __('label.CENTER') }}</th>
                        @endif
                        <th class="vcenter text-center" style="border:1px solid #000; text-align : center;" colspan="3">
                            {{ __('label.RECT') }}</th>

                    </tr>
                @endif

            </thead>

            @if (!empty($request->batch_id) && !empty($centerId))

                <tbody>

                    @if (!$jobExpRectInfo->isEmpty())
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($jobExpRectInfo as $target)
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
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    rowspan="<?php echo count($target->govtJobExperience); ?>">
                                    {!! $target['recruit_no'] !!}
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    rowspan="<?php echo count($target->govtJobExperience); ?>">
                                    {!! $target['full_name'] !!}
                                </td>

                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;"
                                    rowspan="<?php echo count($target->govtJobExperience); ?>">
                                    {!! $target['code'] !!}
                                </td>


                                <?php
                                $i = 0;
                                ?>
                                @foreach ($target->govtJobExperience as $jobExperience)
                                    <?php
                                    if ($i > 0) {
                                        echo '<tr>';
                                    }
                                    ?>

                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {{ $jobExperience->institute_name }}
                                    </td>
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {{ $jobExperience->appointment }}
                                    </td>
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {{ $jobExperience->from_date }}
                                    </td>
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {{ $jobExperience->to_date }}
                                    </td>
                                    <td class="vcenter text-center"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                                        {{ $jobExperience->remarks }}
                                    </td>

                                    <?php $i++; ?>
                                @endforeach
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

                    @if (!empty($jobExpSummaryArr))
                        <?php
                        $sl = 0;
                        ?>
                        @foreach ($jobExpSummaryArr as $target)
                            <tr>
                                <td class="vcenter text-center"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;" colspan="3">
                                    {!! ++$sl !!}
                                </td>


                                @if (!empty(Auth::user()->center_id))
                                    <td class="text-center vcenter"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;" colspan="3">
                                        {{ $target['batch_name'] }}
                                    </td>
                                @else
                                    <td class="text-center vcenter"
                                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;" colspan="3">
                                        {{ $target['center_name'] }}
                                    </td>
                                @endif
                                <td class="text-center vcenter bold"
                                    style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;" colspan="3">
                                    {{ $target['total_rect'] }}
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

                <td></td>
                <td></td>

                <td class="no-border  text-right" style="text-align : right;" colspan="2" rowspan="2">
                    @lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY') @lang('label.SWAPNOLOKE')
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
