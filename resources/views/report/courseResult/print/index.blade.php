{{-- for incresing php.ini memory limit to convert large file to domPdf --}}
{{-- @php
    if ($request->view == 'pdf') {
        ini_set('memory_limit', '1000M');
        ini_set("pcre.backtrack_limit", "3000000");
    } else {
        ini_set('memory_limit', '512M');
    }
@endphp --}}

@if (request()->view == 'print' || request()->view == 'pdf')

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
            <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="DSCSC Logo" />
        @else
            <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
        @endif
        <p>@lang('label.COURSE_RESULT')</p>
    </div>
    <div class="report-title"></div>
    <p class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
        <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
        <span>@lang('label.COMPANY'): {{ !empty(request()->company_id)? $companyList[request()->company_id] : __('label.ALL')}}</span> 
    </p>
    <table class="table table-bordered table-hover">
        <thead>
            <?php
             $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0);
             $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) +(isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0)  + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
            ?>
          <tr>
            <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
            <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
            <th class="text-center vcenter" rowspan="2">@lang('label.CHEST_NO')</th>
            <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
            <th class=" vcenter" rowspan="2">@lang('label.NAME')</th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.COMPANY')</th>
            <th class="text-center vcenter" rowspan="2">@lang('label.TRADE')</th>
            <th class="text-center vcenter" colspan="2">@lang('label.EVENT_TOTAL')</th>

            <th class=" vcenter text-center" rowspan="2">@lang('label.ALL_INSTR_ASSESSMENT')
                <span>
                    ({!! Helper::numberFormat($totalAllInstrAssessmentWt )?? null !!})
                </span>
            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')
                <span>
                    ({!!  Helper::numberFormat($totalMutualAssessmentWt ) ?? null !!})
                </span>
            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.BN_COMD_OBSN')
                <span>
                    ({!!  Helper::numberFormat($totalBnComdWt) ?? null !!})
                </span>
            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.DY_COMDT_OBSN')
                <span>
                    ({!! Helper::numberFormat($totalDyComdtWt ) ?? null !!})
                </span>
            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.COMDT_OBSN')
                <span>
                    ({!! Helper::numberFormat($totalComdtWt ) ?? null !!})
                </span>
            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.ADDL_WT')

            </th>
            <th class=" vcenter text-center" rowspan="2">@lang('label.G_TOTAL')
                <span>({!!
                    isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
            </th>
            <th class="vcenter text-center" rowspan="2">@lang('label.POSITION')</th>
        </tr>
        <tr>
            <th class="vcenter text-right">@lang('label.MKS') <span>({!! !empty($headerMksWtTotalArr['total_mark'])?Helper::numberFormat($headerMksWtTotalArr['total_mark']):null!!})</span>
            </th>
            <th class="vcenter text-right">@lang('label.WT') <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
            </th>

        </tr>
        </thead>
        <tbody>
            @if (!empty($targetArr))
                <?php $sl = 0; ?>
                @foreach ($targetArr as $target)
                    <tr>
                        <td class="vcenter">{!! ++$sl !!}</td>
                        <td class="text-center vcenter">
                            <?php
                            $fileName = !empty($target['photo']) ? '/public/uploads/recruit/' . $target['photo'] : '/public/img/unknown.png';
                            ?>
                            @if (Request::get('view') == 'pdf')
                                <img width="50" height="60" src="{{ base_path() . $fileName }}"
                                    alt="{{ $target['name'] }}" />
                            @else
                                <img width="50" height="60" src="{{ URL::to('/') . $fileName }}"
                                    alt="{{ $target['name'] }}" />
                            @endif
                        </td>
                        <td class="vcenter text-center">{!! $target['chest_no'] !!}</td>
                        <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                        <td class="vcenter">{!! $target['name'] !!}</td>
                        <td class="vcenter text-center">{!! $companyList [ $target['company_id']] !!}</td>
                        <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                        <td class="vcenter text-right">{!! isset($target['achieved_event_mark']) ? Helper::numberFormat($target['achieved_event_mark']): '--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['achieved_event_wt']) ? Helper::numberFormat($target['achieved_event_wt']) : '--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['all_instr_wt']) ? Helper::numberFormat($target['all_instr_wt']): '--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['mutual_assmt_wt']) ? Helper::numberFormat($target['mutual_assmt_wt']) :'--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['bn_comd_wt']) ? Helper::numberFormat($target['bn_comd_wt']): '--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['dy_comdt_weight']) ? Helper::numberFormat($target['dy_comdt_weight']): '--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['comdt_wt'])  ? Helper::numberFormat($target['comdt_wt']):'--' !!}</td>
                        <td class="vcenter text-right">{!! isset($target['addl_wt']) ? Helper::numberFormat($target['addl_wt']): '--' !!}</td>
                        <td class="vcenter text-right">{!!isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                        <td class="vcenter text-center">
                            {!! isset($target['position']) ? $target['position']: 0 !!}
                        </td>
                    </tr>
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
                    ' ' .
                    Auth::user()->full_name }}
            </td>
            <td class="no-border text-right">@lang('label.PRINTED_FROM_RTMS_SOFTWARE') @lang('label.POWERED_BY')
                <b>@lang('label.SWAPNOLOKE')</b>
            </td>
        </tr>
    </table>
@else
    <table>
        <thead>
            <tr>
                <th colspan="14" rowspan="2"
                    style="text-align : center; vertical-align: middle;font-size:15px;font-weight:bold;">
                    @lang('label.COURSE_RESULT')
                </th>
            </tr>
            <tr></tr>

        </thead>
    </table>
    <table>

        <thead>
            @php

             $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) ;
             $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) +(isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0)  + (isset($totalObsnWeight) ? $totalObsnWeight : 0);

            @endphp
            <tr>
                <th colspan="14" rowspan="2"
                    style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                    <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                    <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span> |
                    <span>@lang('label.COMPANY'): {{ !empty(request()->company_id)? $companyList[request()->company_id] : __('label.ALL') }}</span> 
                </th>
            </tr>
            <tr></tr>
            <tr>
                <th rowspan="2"
                    style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                    @lang('label.SL_NO')</th>
                <th rowspan="2"
                    style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                    @lang('label.PHOTO')</th>
                <th rowspan="2"
                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                {{ __('label.CHEST_NO') }}</th>    
                <th rowspan="2"
                    style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                    @lang('label.RECRUIT_NO')</th>
               
              
                <th rowspan="2"
                    style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                    @lang('label.NAME')</th>

                <th rowspan="2"
                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                {{ __('label.COMPANY') }}</th>
                <th rowspan="2"
                style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">
                {{ __('label.TRADE') }}</th>

               <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" colspan="2">@lang('label.EVENT_TOTAL')</th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.ALL_INSTR_ASSESSMENT')
                    <span>
                        ({!! Helper::numberFormat($totalAllInstrAssessmentWt )?? null !!})
                    </span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')
                    <span>
                        ({!!  Helper::numberFormat($totalMutualAssessmentWt ) ?? null !!})
                    </span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.BN_COMD_OBSN')
                    <span>
                        ({!!  Helper::numberFormat($totalBnComdWt) ?? null !!})
                    </span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.DY_COMDT_OBSN')
                    <span>
                        ({!! Helper::numberFormat($totalDyComdtWt ) ?? null !!})
                    </span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.COMDT_OBSN')
                    <span>
                        ({!! Helper::numberFormat($totalComdtWt ) ?? null !!})
                    </span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.ADDL_WT')

                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;" rowspan="2">@lang('label.G_TOTAL')
                    <span>({!!
                        isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;"
                    rowspan="2">@lang('label.POSITION')</th>
            </tr>
            <tr>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">@lang('label.MKS') <span>({!! !empty($headerMksWtTotalArr['total_mark'])?Helper::numberFormat($headerMksWtTotalArr['total_mark']):null!!})</span>
                </th>
                <th style="border:1px solid #000; text-align : center;vertical-align: middle;font-weight:bold;">@lang('label.WT') <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                </th>
            </tr>

        </thead>
        <tbody>
            @if (!empty($targetArr))
                <?php $sl = 0; ?>
                @foreach ($targetArr as $target)
                    <tr>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! ++$sl !!}
                        </td>

                        <td class="vcenter text-center"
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
                        {!! $target['chest_no'] !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!!  $target['recruit_no'] !!}</td>
                
                   
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! $target['name'] !!}</td>
                        <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {!!  $companyList [$target['company_id']] !!}</td>
                        <td
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        {!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['achieved_event_mark']) ? Helper::numberFormat($target['achieved_event_mark']):'--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['achieved_event_wt']) ? Helper::numberFormat($target['achieved_event_wt']):'--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!!  isset($target['all_instr_wt']) ? Helper::numberFormat($target['all_instr_wt']) :'--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['mutual_assmt_wt']) ? Helper::numberFormat($target['mutual_assmt_wt']): '--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!!  isset($target['bn_comd_wt']) ?Helper::numberFormat($target['bn_comd_wt']) :'--'!!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['dy_comdt_weight']) ? Helper::numberFormat($target['dy_comdt_weight']):'--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['comdt_wt']) ? Helper::numberFormat($target['comdt_wt']) :'--'!!}</td>
                            <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['addl_wt']) ? Helper::numberFormat($target['addl_wt']):'--' !!}</td>

                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) :'--' !!}</td>
                        <td
                            style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                            {!! isset($target['position']) ?  $target['position']:0 !!}
                        </td>
                    </tr>
                @endforeach
                <!-- end foreach targetArr -->
            @else
                <tr>
                    <td colspan="14"
                        style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">
                        @lang('label.RECRUIT_NOT_AVAILABLE')</td>
                </tr>
            @endif
            <!-- end check targetArr -->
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
                    ' ' .
                    Auth::user()->full_name }}
            </td>

            <td style="text-align : right; vertical-align: middle;" colspan="3" rowspan="2">
                @lang('label.PRINTED_FROM_RTMS_SOFTWARE')
                 @lang('label.POWERED_BY') &nbsp;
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
