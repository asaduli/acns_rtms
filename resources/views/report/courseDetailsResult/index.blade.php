@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.COURSE_DETAILS_RESULT')
                </div>
                @if (!empty($targetArr))
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'courseDetailsResult/filter', 'class' => 'form-horizontal']) !!}

                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-5" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                        class="text-danger">*</span></label>

                                <div class="col-md-7">
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                        'class' => 'form-control  js-source-states',
                                        'id' => 'trainingYearId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                                </div>

                                <!--check auth -->
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-5" for="batchId">@lang('label.BATCH'):<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batchId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-5" for="batteryId">@lang('label.BATTERY') : </label>
                                <div class="col-md-7">
                                    {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batteryId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('label.GENERATE')
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @if (request()->generate == 'true')
                        <div class="text-right col-md-4 col-md-offset-8">
                            <label class="control-label" for="sortBy">@lang('label.SORT_BY') :</label>&nbsp;
                            <label class="control-label" for="sortBy">
                                {!! Form::select('sort', $sortByList, Request::get('sort'), ['class' => 'form-control', 'id' => 'sortBy']) !!}
                            </label>
                            <button class="btn green-jungle" id="sortByHref" type="submit">
                                <i class="fa fa-arrow-right"></i> @lang('label.GO')
                            </button>
                        </div>
                    @endif
                </div>

                <!-- End Filter -->

                @if (request()->generate == 'true')
                    <div id="reportBody">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                            <span>@lang('label.BATTERY'):
                                {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 600px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="vcenter" rowspan="4">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.ARMY_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="4">@lang('label.NAME')</th>
                                        <th class=" vcenter" rowspan="4">@lang('label.BATTERY')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.TRADE')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.SQUAD')</th>
                                        <!-- show subject -->
                                        @if (!empty($eventList))
                                            <!-- check eventList -->
                                            @foreach ($eventList as $subjectId => $values)
                                                <!-- foreach eventList -->
                                                <?php
                                                $totalEvent = (isset($totalEventList[$subjectId]) ? $totalEventList[$subjectId] : 0) * 2;
                                                $subjectColspan = (isset($countEventList[$subjectId]) ? $countEventList[$subjectId] : 0) + (isset($countParticularList[$subjectId]) ? $countParticularList[$subjectId] : 0);
                                                ?>
                                                <th class="text-center vcenter" colspan="{!! $subjectColspan * 2 + $totalEvent !!}">
                                                    {!! $subjectList[$subjectId] ?? null !!}
                                                </th>
                                            @endforeach
                                            <!-- end foreach eventList -->
                                        @endif
                                        <!-- check eventList -->
                                        <th class=" vcenter text-center" colspan="2" rowspan="3">@lang('label.EVENT_TOTAL')
                                        </th>
                                        @if (!empty($characterAssessmentList))
                                            <th class=" vcenter text-center"
                                                colspan="{{ count($characterAssessmentList) * 2 + 2 }}" rowspan="2">
                                                @lang('label.CHARACTER_ASSESSMENT')
                                            </th>
                                        @endif
                                        <th class=" vcenter text-center" colspan="8" rowspan="2">@lang('label.OBSERVATION_MARKS')
                                        </th>
                                        <th class=" vcenter text-center" colspan="2" rowspan="3">@lang('label.GRAND_TOTAL')
                                        </th>
                                        <th class="vcenter text-center" colspan="3" rowspan="3">@lang('label.POSITION')
                                        </th>
                                    </tr>
                                    <!-- show event -->
                                    <tr>
                                        @if (!empty($eventList))
                                            <!-- check eventList -->
                                            @foreach ($eventList as $subjectId => $values)
                                                <!-- foreach eventList -->
                                                @foreach ($values as $eventId => $event)
                                                    <!-- foreach values -->
                                                    <?php
                                                    if ($event['particular'] == '0') {
                                                        //event mks/wt colspan
                                                        $eventColspan = 2;
                                                    } else {
                                                        //particular mks/wt colspan
                                                        $eventColspan = isset($particularData[$subjectId][$eventId]) ? (count($particularData[$subjectId][$eventId]) + 1) * 2 : '';
                                                    }
                                                    ?>
                                                    <th class="text-center vcenter" rowspan="{!! $event['particular'] == '0' ? 2 : '' !!}"
                                                        colspan="{!! $eventColspan !!}">
                                                        {!! $event['event_name'] ?? null !!}
                                                    </th>
                                                @endforeach
                                                <!-- end foreach values -->
                                            @endforeach
                                            <!-- end foreach eventList -->
                                        @endif
                                        <!-- check eventList -->

                                    </tr>
                                    <!-- show particular -->
                                    <tr>
                                        @if (!empty($eventList))
                                            <!-- check eventList -->
                                            @foreach ($eventList as $subjectId => $values)
                                                <!-- foreach eventList -->
                                                @foreach ($values as $eventId => $event)
                                                    <!-- foreach values -->
                                                    @if (isset($particularData[$subjectId][$eventId]))
                                                        <!-- check particular Data -->
                                                        @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                            <!-- foreach particular Data -->
                                                            <th class="text-center vcenter" colspan="2">
                                                                {!! $particularList[$subjectId . '_' . $eventId . '_' . $particularId] ?? null !!}</th>
                                                        @endforeach
                                                        <!-- foreach particular Data -->
                                                        <th class="text-center vcenter" colspan="2">@lang('label.TOTAL')
                                                        </th>
                                                    @endif
                                                    <!-- end check particular Data -->
                                                @endforeach
                                                <!-- end foreach values -->
                                            @endforeach
                                            <!-- end foreach eventList -->
                                        @endif
                                        <!-- check eventList -->

                                        <!-- show characterAssessment list -->
                                        @if (!empty($characterAssessmentList))
                                            @foreach ($characterAssessmentList as $name)
                                                <th class="vcenter text-center" colspan="2">{{ $name }}</th>
                                            @endforeach
                                            <th class=" vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                        @endif

                                        {{-- obsn list --}}
                                        <th class=" vcenter text-center" colspan="2">@lang('label.RECTOIC_OBSN')</th>
                                        <th class=" vcenter text-center" colspan="2">@lang('label.SI_OBSN')</th>
                                        <th class=" vcenter text-center" colspan="2">@lang('label.CI_OBSN')</th>
                                        <th class=" vcenter text-center" colspan="2">@lang('label.TOTAL')</th>

                                    </tr>
                                    <!-- show event and particular mark/wt-->
                                    <tr>
                                        @if (!empty($eventList))
                                            <!-- check eventList -->
                                            @foreach ($eventList as $subjectId => $values)
                                                <!-- foreach eventList -->
                                                @foreach ($values as $eventId => $event)
                                                    <!-- foreach values -->
                                                    @if (isset($particularData[$subjectId][$eventId]))
                                                        <!-- check particular Data -->
                                                        @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                            <!-- foreach particular Data -->
                                                            <!-- show particular mark/wt -->
                                                            <th class="vcenter text-center">@lang('label.MKS')
                                                                <span>({!! Helper::numberformat($val['mark']) ?? 0 !!})</span>
                                                            </th>
                                                            <th class="vcenter text-center">@lang('label.WT')
                                                                <span>({!! Helper::numberformat($val['weight']) ?? 0 !!})</span>
                                                            </th>
                                                        @endforeach
                                                        <!-- foreach particular Data -->
                                                        <th class="vcenter text-center">
                                                            @lang('label.MKS')<span>({!! isset($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                                : null !!})</span></th>
                                                        <th class="vcenter text-center">
                                                            @lang('label.WT')<span>({!! isset($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                                ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                                : null !!})</span></th>
                                                    @else
                                                        <!-- show event mark/wt -->
                                                        <th class="vcenter text-center">@lang('label.MKS')
                                                            <span>({!! isset($eventData[$subjectId][$eventId]['mark'])
                                                                ? Helper::numberFormat($eventData[$subjectId][$eventId]['mark'])
                                                                : 0 !!})</span>
                                                        </th>
                                                        <th class="vcenter text-center">@lang('label.WT')
                                                            <span>({!! isset($eventData[$subjectId][$eventId]['weight'])
                                                                ? Helper::numberFormat($eventData[$subjectId][$eventId]['weight'])
                                                                : 0 !!})</span>
                                                        </th>
                                                    @endif
                                                    <!-- end check particular Data -->
                                                    <!-- oic observation mark and weight header-->
                                                @endforeach
                                                <!-- end foreach values -->
                                            @endforeach
                                            <!-- end foreach eventList -->
                                        @endif
                                        <!-- check eventList -->
                                        {{-- event total mks & wt range --}}
                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! !empty($eventTotalWt) ? Helper::numberFormat($eventTotalWt) : null !!})</span>
                                        </th>
                                        {{-- event total mks & wt range --}}


                                        {{-- characterAssessment start --}}

                                        @if (!empty($characterAssessmentList))
                                            @if (!empty($characterAssessmentWeightMarkRange))
                                                @foreach ($characterAssessmentWeightMarkRange as $data)
                                                    <th class="vcenter text-center">@lang('label.MKS')
                                                        <span>({{ !empty($data['mark']) ? Helper::numberFormat($data['mark']) : 0 }})</span>
                                                    </th>

                                                    <th class="vcenter text-center">@lang('label.WT')
                                                        <span>({{ !empty($data['weight']) ? Helper::numberFormat($data['weight']) : 0 }})</span>
                                                    </th>
                                                @endforeach
                                            @endif
                                            <th class="vcenter text-center">@lang('label.MKS')
                                                <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                                            </th>

                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                                            </th>
                                            {{-- characterAssessment end --}}
                                        @endif
                                        <?php

                                        //grand total wt and mks range calculation here
                                        $grandTotalMksRange = $grandTotalWtRange = $obsnTotalMksRange = $obsnTotalWtRange = 0;

                                        $obsnTotalMksRange = (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) + (isset($ciObservationWtDisInfo['mark']) ? $ciObservationWtDisInfo['mark'] : 0);

                                        $obsnTotalWtRange = (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) + (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) + (isset($ciObservationWtDisInfo['weight']) ? $ciObservationWtDisInfo['weight'] : 0);

                                        $grandTotalMksRange = (!empty($eventTotalMks) ? $eventTotalMks : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + $obsnTotalMksRange;

                                        $grandTotalWtRange = (!empty($eventTotalWt) ? $eventTotalWt : 0) + (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) + $obsnTotalWtRange;
                                        ?>


                                        {{-- Obsn mks and wt range --}}
                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! isset($rectOicObservationWtDisInfo['mark'])
                                                ? Helper::numberFormat($rectOicObservationWtDisInfo['mark'])
                                                : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! isset($rectOicObservationWtDisInfo['weight'])
                                                ? Helper::numberFormat($rectOicObservationWtDisInfo['weight'])
                                                : null !!})</span>
                                        </th>


                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! isset($siObservationWtDisInfo['mark']) ? Helper::numberFormat($siObservationWtDisInfo['mark']) : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! isset($siObservationWtDisInfo['weight']) ? Helper::numberFormat($siObservationWtDisInfo['weight']) : null !!})</span>
                                        </th>



                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! isset($ciObservationWtDisInfo['mark']) ? Helper::numberFormat($ciObservationWtDisInfo['mark']) : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! isset($ciObservationWtDisInfo['weight']) ? Helper::numberFormat($ciObservationWtDisInfo['weight']) : null !!})</span>
                                        </th>


                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                                        </th>



                                        {{-- geand total mks & wt range --}}
                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                                        </th>
                                        {{-- geand total mks & wt range --}}

                                        {{-- position title --}}
                                        <th class="vcenter text-right">@lang('label.SQUAD')
                                        </th>
                                        <th class="vcenter text-right">@lang('label.BATTERY')
                                        </th>
                                        <th class="vcenter text-right">@lang('label.OVERALL')
                                        </th>
                                        {{-- position title --}}

                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($targetArr))
                                        <?php $sl = 0; ?>
                                        @foreach ($targetArr as $recruitId => $target)
                                            <tr>
                                                <td class="vcenter">{!! ++$sl !!}</td>
                                                <td class="vcenter text-center">
                                                    @if (!empty($target['photo']))
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}"
                                                            alt="{!! $target['name'] !!}" />
                                                    @else
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                            alt="{!! $target['name'] !!}" />
                                                    @endif
                                                </td>
                                                <td class="vcenter text-center">{!! $target['army_no'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">{!! $batteryList[$target['battery_id']] !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <td class="vcenter text-center">{!! isset($squadList[$target['squad_id']]) ? $squadList[$target['squad_id']] : '' !!}</td>
                                                <!-- show mark-->
                                                @if (!empty($eventList))
                                                    <!-- check eventList -->
                                                    @foreach ($eventList as $subjectId => $values)
                                                        <!-- foreach eventList -->
                                                        @foreach ($values as $eventId => $event)
                                                            <!-- foreach values -->
                                                            @if (isset($particularData[$subjectId][$eventId]))
                                                                <!-- check particular Data -->
                                                                <!-- show particular mark -->
                                                                @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                                    <!-- foreach particular Data -->
                                                                    <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark'])
                                                                        ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['mark'])
                                                                        : '--' !!}
                                                                    </td>
                                                                    <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight'])
                                                                        ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId][$particularId]['weight'])
                                                                        : '--' !!}
                                                                    </td>
                                                                @endforeach
                                                            @else
                                                                <!-- show event mark -->
                                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark'])
                                                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['mark'])
                                                                    : '--' !!}
                                                                </td>
                                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight'])
                                                                    ? Helper::numberFormat($targetArr[$recruitId]['marking'][$subjectId][$eventId]['weight'])
                                                                    : '--' !!}
                                                                </td>
                                                            @endif
                                                            <!-- end check particular Data -->
                                                            <!-- show only particular total, event total not showing-->
                                                            @if ($event['particular'] == '1')
                                                                <!-- check particular-->
                                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark'])
                                                                    ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_mark'])
                                                                    : '--' !!}
                                                                </td>
                                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight'])
                                                                    ? Helper::numberFormat($targetArr[$recruitId][$subjectId][$eventId]['particular_total_weight'])
                                                                    : '--' !!}
                                                                </td>
                                                            @endif
                                                            <!-- check particular-->
                                                        @endforeach
                                                        <!-- end foreach values -->
                                                    @endforeach
                                                    <!-- end foreach eventList -->
                                                @endif
                                                <!-- check eventList -->
                                                <!-- show mark-->
                                                {{-- show achieved total event mark & wt --}}
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                                    : '--' !!}</td>
                                                {{-- end show achieved total event mark & wt  --}}


                                                {{-- characterAssmt start --}}
                                                @if (isset($characterAssessmentList))
                                                    @foreach ($characterAssessmentList as $characId => $name)
                                                        <td class="vcenter text-right">{!! isset($characterAssessmentDataArr['mark'][$characId][$recruitId])
                                                            ? Helper::numberFormat($characterAssessmentDataArr['mark'][$characId][$recruitId])
                                                            : '--' !!}</td>

                                                        <td class="vcenter text-right">{!! isset($characterAssessmentDataArr['weight'][$characId][$recruitId])
                                                            ? Helper::numberFormat($characterAssessmentDataArr['weight'][$characId][$recruitId])
                                                            : '--' !!}</td>
                                                    @endforeach
                                                @endif
                                                
                                                {{-- total character assessment mark & wt --}}
                                                @if (!empty($characterAssessmentTotalMarkRange))
                                                    <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_character_assess_mark'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_mark'])
                                                        : 0 !!}</td>
                                                @endif
                                                @if (!empty($characterAssessmentTotalWeightRange))
                                                    <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_character_assess_weight'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['total_character_assess_weight'])
                                                        : 0 !!}</td>
                                                @endif
                                                {{-- end total character assessment mark & wt --}}




                                                {{-- RectOic Obsn recruit mark --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($rectOicObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['mark'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- RectOic Obsn recruit wt --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($rectOicObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($rectOicObsnDataArr['weight'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- Si Obsn recruit mark --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($siObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['mark'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- Si Obsn recruit wt --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($siObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($siObsnDataArr['weight'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- Ci Obsn recruit mark --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($ciObsnDataArr['mark'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['mark'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- Ci Obsn recruit wt --}}
                                                <td class="vcenter text-right">
                                                    {{ isset($ciObsnDataArr['weight'][$recruitId]) ? Helper::numberFormat($ciObsnDataArr['weight'][$recruitId]) : '--' }}
                                                </td>

                                                {{-- total obsn mark & wt --}}
                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_obsn_mark'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_mark'])
                                                    : 0 !!}</td>
                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_obsn_weight'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_obsn_weight'])
                                                    : 0 !!}</td>
                                                {{-- end total obsn mark & wt --}}

                                                {{-- grand total mark & wt --}}
                                                <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['total_mark']) ? Helper::numberFormat($targetArr[$recruitId]['total_mark']) : 0 !!}</td>
                                                <td class="vcenter text-right">
                                                    <span class="tooltips" title="{!! isset($targetArr[$recruitId]['total_weight']) ? $targetArr[$recruitId]['total_weight'] : 0 !!}">
                                                        {!! isset($targetArr[$recruitId]['total_weight'])
                                                            ? Helper::numberFormat($targetArr[$recruitId]['total_weight'])
                                                            : 0 !!}
                                                    </span>
                                                </td>
                                                {{-- end grand total mark & wt --}}

                                                {{-- position --}}
                                                <td class="vcenter text-center">{!! isset($target['squad_position']) ? $target['squad_position'] : 0 !!}</td>
                                                <td class="vcenter text-center">{!! isset($target['battery_position']) ? $target['battery_position'] : 0 !!}</td>
                                                <td class="vcenter text-center">{!! isset($target['position']) ? $target['position'] : 0 !!}</td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach targetArr -->
                                    @else
                                        <tr>
                                            <td colspan="88" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                        </tr>
                                    @endif
                                    <!-- end check targetArr -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {

            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            $('.sample').floatingScrollbar();
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#batteryId').html('<option value="0">@lang('label.ALL_BATTERY')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();

                if (trainingYearId == '0') {
                    $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('courseDetailsResult/getBatch') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        training_year_id: trainingYearId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#batchId').html(res.html);
                            $('.js-source-states').select2();
                        } else {
                            $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                            $('#reportBody').html('');
                            toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error', options);
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            $(document).on("change", "#batchId", function() {

                $('#reportBody').html('');
                $('#batteryId').html('<option value="0">@lang('label.ALL_BATTERY')</option>');

                var batchId = $(this).val();
                if (batchId == '0') {
                    $('#batteryId').html('<option value="0">@lang('label.ALL_BATTERY')</option>');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('courseDetailsResult/getBattery') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        //no request value nedded for getting battery
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
                            $('.js-source-states').select2();
                        } else {
                            $('#batteryId').html(
                                '<option value="0">@lang('label.ALL_BATTERY')</option>');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax

            });

            $(document).on("change", "#batteryId", function() {
                $('#reportBody').html('');

            });
        });
    </script>
@stop
