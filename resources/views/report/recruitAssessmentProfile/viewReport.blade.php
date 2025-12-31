@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_ASSESSMENT_PROFILE')
                </div>
                @if (!empty($recruitBasicInfo))
                    <div class="actions">
                        <a class="btn btn-md green-seagreen vcenter" target="_blank"
                            href="{{ url()->full()."&view=print" }}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        {{-- <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                                    class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i
                                    class="fa fa-file-excel-o"></i> </span>
                        </a> --}}
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <div id="reportBody">
                  
                     {{-- Report Header --}}
                    <div class="text-center">

                        <h4 class="text-underline">
                             @lang('label.RECRUIT_ASSESSMENT_PROFILE') - {{ $batchName ?? ''}}
                        </h4>

                    </div>

                    {{-- Basic Info ,Personal Remarks & Position  Section --}}
                    <div class="row">

                        {{-- Basic Info & Educational Info Section  --}}
                        <div class="col-md-6" style="border-right: 1px solid rgb(158, 153, 153)">
                            {{-- Basic Info --}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-head-fixer-color">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="7" class="text-center bold">  @lang('label.PERSONAL_PROFILE')</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                            <th class="text-center vcenter">@lang('label.NAME')</th>
                                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                            <th class="text-center vcenter">@lang('label.TRADE')</th>
                                            <th class="text-center vcenter">@lang('label.HEIGHT')</th>
                                            <th class="text-center vcenter">@lang('label.SQUAD')</th>
                                            <th class="text-center vcenter">@lang('label.BATTERY')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center vcenter">
                                                
                                                @if(!empty($recruitBasicInfo->photo ) && file_exists("{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitBasicInfo->photo }}"))
                                                <img width="75" height="100"  src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitBasicInfo->photo }}"  alt="{{ $recruitBasicInfo->full_name }}" />
                                                @else 
                                                <img width="75" height="100" src="{{ URL::to('/') }}/public/img/unknown.png"  alt="{{ $recruitBasicInfo->full_name }}" />
                                                @endif   
                                            </td>
                                            <td class="text-center vcenter"> {{ $recruitBasicInfo->full_name ?? '' }} </td>
                                            <td class="text-center vcenter">  {{ $recruitBasicInfo->recruit_no ?? '' }}</td>
                                            <td class="text-center vcenter"> {{ $recruitBasicInfo->trade_name ?? '' }}  </td>
                                            <td class="text-center vcenter"> {{ "{$recruitBasicInfo->height_feet} feet {$recruitBasicInfo->height_inch} inch" }}  </td>
                                            <td class="text-center vcenter"> {{ $recruitBasicInfo->squad_name ?? '' }}  </td>
                                            <td class="text-center vcenter"> {{ $recruitBasicInfo->battery_name ?? '' }}  </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            {{-- Educational Info --}}
                             <div class="table-responsive">
                                <table class="table table-bordered table-hover table-head-fixer-color">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="7" class="text-center bold">  @lang('label.EDUCATIONAL_BACKGROUND')</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.NAME')</th>
                                            <th class="text-center vcenter">@lang('label.RESULT')</th>
                                            <th class="text-center vcenter">@lang('label.DIVISION')</th>
                                    
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @if(isset($recruitEducationalInfo))

                                        @foreach ($recruitEducationalInfo as $info )
                                            <tr>
                                                <td class="text-center vcenter"> {{ $info->academic_level_name ?? ''}}  </td>
                                                <td class="text-center vcenter"> {{ $info->result ?? '' }}  </td>
                                                <td class="text-center vcenter"> {{ $info->academic_division_name ?? '' }}  </td>
                                            </tr> 
                                        @endforeach
                                    

                                        @else

                                            <tr>
                                                <td class="text-center vcenter" colspan="3">@lang('label.NO_DATA_FOUND')</td>
                                            </tr>

                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        {{-- Personal Remarks & Position Section --}}
                        <div class="col-md-6">
                            {{-- Personal Remarks --}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-head-fixer-color">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="7" class="text-center bold">  @lang('label.PERSONAL_REMARKS')</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.PERSONAL_ACHIEVEMENT')</th>
                                            <th class="text-center vcenter">@lang('label.GOOD_SIDE')</th>
                                            <th class="text-center vcenter">@lang('label.BAD_SIDE')</th>
                                    
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @if(isset($personalRemarks))
                                        <tr>
                                            <td class="text-center vcenter"> {{ $personalRemarks->personal_achievement ?? ''}}  </td>
                                            <td class="text-center vcenter"> {{ $personalRemarks->good_side ?? '' }}  </td>
                                            <td class="text-center vcenter"> {{ $personalRemarks->bad_side ?? '' }}  </td>
                                        </tr>
                                        @else
                                           <tr>
                                              <td class="text-center vcenter" colspan="3"> @lang('label.NO_DATA_FOUND') </td>
                                           </tr>

                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{-- Position Table --}}
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-head-fixer-color">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="7" class="text-center bold">  @lang('label.RECRUIT_POSITION')</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.TYPE')</th>
                                            <th class="text-center vcenter">@lang('label.POSITION')</th>
                                            <th class="text-center vcenter">@lang('label.TOTAL_RECRUIT')</th>
                                    
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center vcenter"> @lang('label.SQUAD')  </td>
                                            <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking[$recruitId]['squad_position'] : '' }}  </td>
                                            <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking->where('squad_id',$totalMarking[$recruitId]['squad_id'])->count() : '' }}  </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center vcenter"> @lang('label.BATTERY')  </td>
                                            <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking[$recruitId]['battery_position'] : '' }}  </td>
                                            <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking->where('battery_id',$totalMarking[$recruitId]['battery_id'])->count() : '' }}  </td>   
                                        </tr>

                                        <tr>
                                            <td class="text-center vcenter"> @lang('label.BATCH')  </td>
                                             <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking[$recruitId]['position'] : '' }}  </td>
                                            <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? $totalMarking->count(): '' }}  </td>     
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                    </div>
                   
                    {{-- Marking & Graph Section  --}}
                    <div class="row margin-top-20">
                        {{-- Marking Table --}}
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-head-fixer-color">
                                    <thead>
                                        <tr class="text-center">
                                            <th colspan="7" class="text-center bold">  @lang('label.ASSESSMENT_INFO')</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="text-center vcenter">@lang('label.SUBJECT')</th>
                                            <th class="text-center vcenter">@lang('label.TOTAL_WT')</th>
                                            <th class="text-center vcenter">@lang('label.ACHIEVED') @lang('label.WT')</th>
                                            <th class="text-center vcenter">@lang('label.PERCENTAGE')</th>
                                            <th class="text-center vcenter">@lang('label.POSITION')</th>
                                    
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($subjectWtDistributionData as $subjectId=>$subjectInfo )
                                            <tr>
                                                <td class="text-center vcenter"> {{ $subjectInfo->name ?? '' }}  </td>
                                                <td class="text-center vcenter"> {{ Helper::numberFormat($subjectInfo->weight) ?? '' }}  </td>
                                                <td class="text-center vcenter"> {{  Helper::numberFormat($subjectWiseMarkingWithRank[$recruitId][$subjectId]->total_weight) ?? '' }}  </td>
                                                @php
                                                        $percentage =  ($subjectWiseMarkingWithRank[$recruitId][$subjectId]->total_weight * 100)/$subjectInfo->weight ;
                                                @endphp
                                                <td class="text-center vcenter"> {{ Helper::numberFormat($percentage).' %' ?? ''  }}  </td>
                                                <td class="text-center vcenter"> {{$subjectWiseMarkingWithRank[$recruitId][$subjectId]->position ?? '' }}  </td>
                                            </tr>

                                        @endforeach

                                        <tr>
                                             <td class="text-center vcenter"> @lang('label.CHARACTER_ASSESSMENT')  </td>
                                             <td class="text-center vcenter"> {{ Helper::numberFormat($characterAssmtWtDistributionData) ?? '' }} </td>
                                             <td class="text-center vcenter"> {{  isset($characterAssmtMarkingWithRank[$recruitId]) ? Helper::numberFormat($characterAssmtMarkingWithRank[$recruitId]->total_weight) : ''  }}  </td>
                                             @php
                                                 $characterPercentage = ($characterAssmtMarkingWithRank[$recruitId]->total_weight ?? 0) * 100 / $characterAssmtWtDistributionData;
                                             @endphp
                                            <td class="text-center vcenter"> {{  isset($characterAssmtMarkingWithRank[$recruitId]) ? Helper::numberFormat($characterPercentage).' %' : ''  }}  </td>
                                            <td class="text-center vcenter"> {{  isset($characterAssmtMarkingWithRank[$recruitId]) ? $characterAssmtMarkingWithRank[$recruitId]->position: ''  }}  </td>

                                        </tr>
                                           {{-- Observation Marking --}}
                                        <tr>
                                             <td class="text-center vcenter"> @lang('label.OBSERVATION')  </td>
                                             <td class="text-center vcenter"> {{ Helper::numberFormat($observationWtDistributionData) ?? '' }} </td>
                                             <td class="text-center vcenter"> {{  isset($observationMarkingWithRank[$recruitId]) ? Helper::numberFormat($observationMarkingWithRank[$recruitId]->total_weight) : ''  }}  </td>
                                             @php
                                                 $characterPercentage = ($observationMarkingWithRank[$recruitId]->total_weight ?? 0 ) * 100 / $observationWtDistributionData;
                                             @endphp
                                            <td class="text-center vcenter"> {{  isset($observationMarkingWithRank[$recruitId]) ? Helper::numberFormat($characterPercentage).' %' : ''  }}  </td>
                                            <td class="text-center vcenter"> {{  isset($observationMarkingWithRank[$recruitId]) ? $observationMarkingWithRank[$recruitId]->position: ''  }}  </td>

                                        </tr>

                                        {{-- Total Count --}}
                                        <tfoot>
                                            <tr>

                                                <td class="text-center vcenter font-weight-bold"> @lang('label.TOTAL')  </td>
                                                @php
                                                    $totalWt = ($subjectWtDistributionData->sum('weight') ?? 0 )+ ($characterAssmtWtDistributionData ?? 0 ) + ($observationWtDistributionData ?? 0);
                                                @endphp
                                                <td class="text-center vcenter">{{ !empty($totalWt) ? Helper::numberFormat($totalWt) : ''}}  </td>
                                                <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? Helper::numberFormat($totalMarking[$recruitId]['total_weight']) : ''  }} </td>
                                                @php
                                                    $totalPercentage = ($totalMarking[$recruitId]['total_weight'] ?? 0 ) * 100 / $totalWt;
                                                @endphp
                                                <td class="text-center vcenter"> {{ isset($totalMarking[$recruitId]) ? Helper::numberFormat($totalPercentage).' %' : ''  }} </td>
                                                <td class="text-center vcenter">{{ isset($totalMarking[$recruitId]) ? $totalMarking[$recruitId]['position'] : '' }}  </td>

                                            </tr>
                                        </tfoot>    
                              
                                      
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        {{-- Graph --}}
                        <div class="col-md-6">
                            <div class="dashboard-stat-v2 dashboard-stat">
                                <div id="subjectWiseMarkChart" style="min-width: 310px; height: 400px; margin: 0 auto;">
                                </div>
                            </div>
                        </div>

                    </div>
    
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/js/apexcharts.min.js') }}" type="text/javascript"></script>
    <script type="text/javascript">
    
       $(function() {

            var subjectList = {{ Js::from($subjectWtDistributionData->pluck('name') ?? [])}};

            var otherAssmtList =['Char Assmt','Observation'];

            let allSubjectList = [...subjectList, ...otherAssmtList];

            var totalWtList = {{ Js::from($subjectWtDistributionData->pluck('weight') ??[])}};

            var characterAssmtTotalWt =  {{ Js::from($characterAssmtWtDistributionData)}};

            var observationTotalWt =  {{ Js::from($observationWtDistributionData)}};

            let allTotalWtList = [...totalWtList, ...[characterAssmtTotalWt,observationTotalWt]];

            var achievedWtList = {{ Js::from($subjectWiseMarkingWithRank[$recruitId]->pluck('total_weight') ?? [])}};

            let achievedWtListTwoDigit = achievedWtList.map(item =>parseFloat(item).toFixed(2));

            let achievedCharacterWt = {{ Js::from($characterAssmtMarkingWithRank[$recruitId]->total_weight ?? 0) }};

            let achievedObservationWt = {{ Js::from($observationMarkingWithRank[$recruitId]->total_weight ?? 0) }};


            let finalAchievedWt = [...achievedWtListTwoDigit, ...[achievedCharacterWt,achievedObservationWt]];

        
        var options = {
                        series: [{
                        name: "Total Wt",   
                        data: allTotalWtList
                        }, 
                        {
                        name: "Achieved Wt", 
                        data:finalAchievedWt
                        }],

                        chart: {
                        type: 'bar',
                        height: 400
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '85%', 
                                vertical: true,
                                dataLabels: {
                                position: 'top',
                                },
                            }
                        },
                        theme: { palette: 'palette2' },
                        dataLabels: {
                            enabled: true,
                            textAnchor: 'middle',
                            offsetX: -1,
                            style: {
                                fontSize: '11px',
                                colors: ['#fff']
                            }
                        },
                      
                        stroke: {
                        show: true,
                        width: 1,
                        colors: ['#fff']
                        },
                        tooltip: {
                        shared: true,
                        intersect: false
                        },
                        xaxis: {
                        categories:allSubjectList,
                        },
        };

        var chart = new ApexCharts(document.querySelector("#subjectWiseMarkChart"), options);
        chart.render();
      
       })
    
    </script>
@endsection

          