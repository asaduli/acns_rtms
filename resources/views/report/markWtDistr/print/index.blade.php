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
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/pdf.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
        <style type="text/css" media="print">
            @page { size: landscape; }
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        </style>
    </head>

    <body>
        <div class="header">
            @if (Request::get('view') == 'pdf')
                <img src="{!! base_path() !!}/public/img/logo_small_print.png" alt="RTMS Logo" />
            @else
                <img src="{!! asset('public/img/logo_small_print.png') !!}" alt="RTMS Logo" />
            @endif
            <br>
            <br>
            <h2>@lang('label.MARKS_WT_DISTRIBUTION')</h2>
        </div>
        @if (request()->generate == 'true')
            <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span>
            </h5>
            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                <thead>
                    <tr>
                        <th class=" vcenter">@lang('label.SUBJECT')</th>
                        <th class=" vcenter">@lang('label.EVENT')</th>
                        <th class=" vcenter">@lang('label.PARTICULAR')</th>
                        <th class=" vcenter">@lang('label.MKS')</th>
                        <th class=" vcenter">@lang('label.WT')</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($combinedData->isNotEmpty())
            
                            @foreach ($combinedData as $subjectId => $subjectArr)


                                       @php
                                           $subjectPrint =false;
                                       @endphp
                                @foreach ($subjectArr as $eventId => $eventArr)
                                    @if (!is_array($eventArr))
                                        @foreach ($eventArr as $particularId => $particular)
                                        <tr>


                                            @if($loop->parent->first && !$subjectPrint)
                                            <td class="vcenter" rowspan="{{ $subjectRowSpanCount[$subjectId]}}">
                                                {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                            </td> 

                                              @php
                                                 $subjectPrint=true; 
                                              @endphp
                                            @endif


                                            @if($loop->first)
                                             <td class="vcenter" rowspan="{{ $eventRowSpanCount[$eventId]}}">
                                                {!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}
                                            </td> 

                                            @endif
                                            <td>{!! $particular['name'] !!}</td>
                                            <td class="text-right">{!! Helper::numberformat($particular['mark']) ??null !!}</td>
                                            <td class="text-right">{!! Helper::numberformat($particular['weight']) ??null !!}</td>
                                        
                                        </tr> 
                                      
                                        @endforeach
                                    @else

                                            <tr>

                                        
                                            @if($loop->first && !$subjectPrint)

                                            <td class="vcenter" rowspan="{{ $subjectRowSpanCount[$subjectId] }}">
                                                {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                            </td> 
                                            @php
                                            $subjectPrint=true; 
                                            @endphp

                                            @endif

                                                <td class="vcenter" colspan="2">{!! $eventList[$eventId] ?? null !!}</td>
                                                {{-- <td class="vcenter text-center"></td> --}}
                                                <td class="text-right">{!!Helper::numberformat( $eventArr['mark']) ?? null !!}</td>
                                                <td class="text-right">{!!Helper::numberformat($eventArr['weight'])  ?? null !!}</td>
                                            </tr>                             
                                    @endif
                         
                                @endforeach

                                <tr>
                                    <td colspan="3" class="bold text-left">@lang('label.TOTAL')</td>
                                    <td class="bold text-right">
                                        {{ !empty($subjectTotalMarkArray[$subjectId]) ? Helper::numberformat($subjectTotalMarkArray[$subjectId]) : '' }}
                                    </td>
                                    <td class="bold text-right">
                                        {{ !empty($subjectTotalWtArray[$subjectId]) ? Helper::numberformat($subjectTotalWtArray[$subjectId]) :'' }}
                                    </td>
                                </tr>
                            @endforeach

                    @endif

                    <!-- end check recruitArr -->
                    <tr class="bg-default">
                        <td colspan="3" class="text-right bold">@lang('label.EVENT_TOTAL')</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($subjectTotalMarkArray->sum()) }}</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($subjectTotalWtArray->sum()) }}</td>
                    </tr>

                    @foreach ($characterAssessmentWtDistrData as $characterAssmtId=>$value )
                            <tr>
                                 @if($loop->first)
                                 <td class="vcenter" rowspan="{{ $characterAssessmentWtDistrData->count() }}">
                                      @lang('label.CHARACTER_ASSESSMENT')
                                </td> 
                                 @endif

                                 <td  colspan="2">{{ $characterAssessmentParameterList[$characterAssmtId] }}</td>
                                 <td class="text-right">{{ Helper::numberformat( $value['mark']) ??null }}</td>
                                 <td class="text-right">{{ Helper::numberformat( $value['weight']) ??null }}</td>

                            </tr>  
                    @endforeach
                        <tr class="bg-default">
                            <td colspan="3" class="text-right bold">@lang('label.CHARACTER_ASSESSMENT_TOTAL')</td>
                            <td class="bold text-right">
                                {{ Helper::numberformat($characterAssessmentWtDistrData->sum('mark')) }}</td>
                            <td class="bold text-right">
                                {{ Helper::numberformat($characterAssessmentWtDistrData->sum('weight')) }}</td>
                        </tr>


                        @foreach ($observationWtDistrData as $observerId=>$value )
                        <tr>
                             @if($loop->first)
                             <td class="vcenter" rowspan="{{ $observationWtDistrData->count() }}">
                                  @lang('label.CHARACTER_ASSESSMENT')
                            </td> 
                             @endif

                             <td  colspan="2">{{ $observerList[$observerId] }}</td>
                             <td class="text-right">{{ Helper::numberformat( $value['mark']) }}</td>
                             <td class="text-right">{{ Helper::numberformat( $value['weight']) }}</td>

                        </tr>  
                @endforeach
                    <tr class="bg-default">
                        <td colspan="3" class="text-right bold">@lang('label.OBSERVATION_TOTAL')</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($observationWtDistrData->sum('mark')) }}</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat($observationWtDistrData->sum('weight')) }}</td>
                    </tr>
              
                    <tr class="bg-default">
                        <td colspan="3" class="text-right bold">@lang('label.GRAND_TOTAL')</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat(($subjectTotalMarkArray->sum())+($characterAssessmentWtDistrData->sum('mark'))+($observationWtDistrData->sum('mark'))) }}</td>
                        <td class="bold text-right">
                            {{ Helper::numberformat(($subjectTotalWtArray->sum())+($characterAssessmentWtDistrData->sum('weight'))+($observationWtDistrData->sum('weight'))) }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
        <table class="no-border">
            <tr>
                <td class="no-border text-left ">@lang('label.REPORT_GENERATED_ON')
                    {{ Helper::printDateTime(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->rank->code . ' ' . Auth::user()->full_name }}
                </td>
                <td class="no-border  text-right">@lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY') <b>@lang('label.SWAPNOLOKE')</b></td>
            </tr>
        </table>
    @else
    
        <table>
            <thead>
                <tr>
                    <th colspan="11" rowspan="2" style="text-align : center; vertical-align: middle;font-size:15px;font-weight:bold;">
                    {{ __('label.MARKS_WT_DISTRIBUTION') }}
                    </th>
                </tr>
                <tr></tr>

            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th colspan="5" rowspan="2"
                        style="border:1px solid #000; text-align : left; vertical-align: middle; font-size:12px;font-weight:bold;">
                        <span>@lang('label.TRAINING_YEAR'): {{ !empty(request()->training_year_id) ? $trainingYearList[request()->training_year_id] : __('label.ALL') }}</span> |
                        <span>@lang('label.BATCH'): {{ !empty(request()->batch_id) ? $batchList[request()->batch_id] : __('label.ALL') }}</span> 
                      

                    </th>
                </tr>
                <tr></tr>              
            </thead>
        </table>

        <table>
            <thead>
                <tr>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold"
                    rowspan="2" colspan="2">
                        @lang('label.SUBJECT')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold"
                    rowspan="2" colspan="3">
                        @lang('label.EVENT')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold"
                    rowspan="2" colspan="4">
                        @lang('label.PARTICULAR')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold"
                    rowspan="2">
                        @lang('label.MKS')</th>
                    <th class="vcenter text-center"
                    style="border:1px solid #000; text-align : center; vertical-align: middle; font-weight: bold"
                    rowspan="2">
                        {{ __('label.WT') }}</th>
                </tr>
                <tr></tr>
            </thead>
            <tbody>
                @if ($combinedData->isNotEmpty())

                    @foreach ($combinedData as $subjectId => $subjectArr)
                        @php
                            $subjectPrint = false;
                        @endphp
                        @foreach ($subjectArr as $eventId => $eventArr)
                            @if (!is_array($eventArr))
                                @foreach ($eventArr as $particularId => $particular)
                                    <tr>


                                        @if ($loop->parent->first && !$subjectPrint)
                                            <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;"
                                                rowspan="{{ $subjectRowSpanCount[$subjectId] }}" colspan="2">
                                                {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                            </td>

                                            @php
                                                $subjectPrint = true;
                                            @endphp
                                        @endif


                                        @if ($loop->first)
                                            <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;"
                                                rowspan="{{ $eventRowSpanCount[$eventId] }}" colspan="3">
                                                {!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}
                                            </td>
                                        @endif
                                        <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;" colspan="4">{!! $particular['name'] !!}</td>
                                        <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">{!! Helper::numberformat($particular['mark']) ?? null !!}</td>
                                        <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">{!! Helper::numberformat($particular['weight']) ?? null !!}</td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>


                                    @if ($loop->first && !$subjectPrint)
                                        <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;"
                                            rowspan="{{ $subjectRowSpanCount[$subjectId] }}" colspan="2">
                                            {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                        </td>
                                        @php
                                            $subjectPrint = true;
                                        @endphp
                                    @endif

                                    <td style="border:1px solid #000; text-left : center; display: inline-block; vertical-align: middle;" colspan="7">{!! $eventList[$eventId] ?? null !!}</td>
                                    {{-- <td style="border:1px solid #000; text-left : center; display: inline-block; vertical-align: middle;"></td> --}}
                                    <td style="border:1px solid #000; text-right : center; display: inline-block; vertical-align: middle;">{!! Helper::numberformat($eventArr['mark']) ?? null !!}</td>
                                    <td style="border:1px solid #000; text-right : center; display: inline-block; vertical-align: middle;">{!! Helper::numberformat($eventArr['weight']) ?? null !!}</td>
                                </tr>
                            @endif
                        @endforeach

                        <tr>
                            <td colspan="9" style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">@lang('label.TOTAL')</td>
                            <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold; background-color:lightsteelblue">
                                {{ !empty($subjectTotalMarkArray[$subjectId]) ? Helper::numberformat($subjectTotalMarkArray[$subjectId]) : '' }}
                            </td>
                            <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">
                                {{ !empty($subjectTotalWtArray[$subjectId]) ? Helper::numberformat($subjectTotalWtArray[$subjectId]) : '' }}
                            </td>
                        </tr>
                    @endforeach

                @endif

                <!-- end check recruitArr -->
                <tr class="bg-default">
                    <td colspan="9" style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">@lang('label.EVENT_TOTAL')</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($subjectTotalMarkArray->sum()) }}</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($subjectTotalWtArray->sum()) }}</td>
                </tr>

                @foreach ($characterAssessmentWtDistrData as $characterAssmtId => $value)
                    <tr>
                        @if ($loop->first)
                            <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;" rowspan="{{ $characterAssessmentWtDistrData->count()}}" colspan="2">
                                @lang('label.CHARACTER_ASSESSMENT')
                            </td>
                        @endif

                        <td colspan="7" style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;" >{{ $characterAssessmentParameterList[$characterAssmtId] }}</td>
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{ Helper::numberformat($value['mark']) ?? null }}</td>
                        <td style="border:1px solid #000; text-align : center; display: inline-block; vertical-align: middle;">{{ Helper::numberformat($value['weight']) ?? null }}</td>

                    </tr>
                @endforeach
                <tr class="bg-default">
                    <td colspan="9" style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue">@lang('label.CHARACTER_ASSESSMENT_TOTAL')</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($characterAssessmentWtDistrData->sum('mark')) }}</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($characterAssessmentWtDistrData->sum('weight')) }}</td>
                </tr>


                @foreach ($observationWtDistrData as $observerId => $value)
                    <tr>
                        @if ($loop->first)
                            <td style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;" rowspan="{{ $observationWtDistrData->count() }}" colspan="2">
                                @lang('label.CHARACTER_ASSESSMENT')
                            </td>
                        @endif

                        <td colspan="7" style="border:1px solid #000; text-align : left; display: inline-block; vertical-align: middle;">{{ $observerList[$observerId] }}</td>
                        <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">{{ Helper::numberformat($value['mark']) }}</td>
                        <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;">{{ Helper::numberformat($value['weight']) }}</td>

                    </tr>
                @endforeach
                <tr class="bg-default">
                    <td colspan="9" style="border:1px solid #000; text-align :right ; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">@lang('label.OBSERVATION_TOTAL')</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($observationWtDistrData->sum('mark')) }}</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($observationWtDistrData->sum('weight')) }}</td>
                </tr>

                <tr class="bg-default">
                    <td colspan="9" style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle;font-weight: bold;background-color:lightsteelblue ">@lang('label.GRAND_TOTAL')</td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($subjectTotalMarkArray->sum() + $characterAssessmentWtDistrData->sum('mark') + $observationWtDistrData->sum('mark')) }}
                    </td>
                    <td style="border:1px solid #000; text-align : right; display: inline-block; vertical-align: middle; font-weight: bold;background-color:lightsteelblue">
                        {{ Helper::numberformat($subjectTotalWtArray->sum() + $characterAssessmentWtDistrData->sum('weight') + $observationWtDistrData->sum('weight')) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <table>
            <tr></tr>
            <tr>
                <td colspan="7" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                    {{ __('label.REPORT_GENERATED_ON') .
                        ' ' .
                        Helper::printDateTime(date('Y-m-d H:i:s')) .
                        ' by ' .
                        Auth::user()->rank->code .
                        ' ' .
                        Auth::user()->full_name }}
                </td>
                <td></td>
                <td class="no-border  text-right" style="text-align : center; vertical-align: middle;" colspan="7"
                    rowspan="2">
                    @lang('label.PRINTED_FROM_ACNS_SOFTWARE') @lang('label.POWERED_BY')
                    &nbsp; <b>@lang('label.SWAPNOLOKE')</b>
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
