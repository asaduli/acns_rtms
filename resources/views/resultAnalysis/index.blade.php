@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RESULT_ANALYSIS')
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
                {!! Form::open(['group' => 'form', 'url' => 'resultAnalysis/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRG_YR'):<span
                                    class="text-danger">*</span></label>
                            @if (Auth::user()->group_id == '8')
                                <!--check auth -->
                                <div class="col-md-8">
                                    <div class="control-label"></div> <strong> {{ $trainingYearInfo->name }}
                                    </strong>
                                    {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId']) !!}
                                </div>
                            @else
                                <div class="col-md-8">
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                        'class' => 'form-control
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    js-source-states',
                                        'id' => 'trainingYearId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                                </div>
                            @endif
                            <!--check auth -->
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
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
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):</label>
                            <div class="col-md-8">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div id="subjectShow">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'):</label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select('subject_id[]', $subjectList, !empty($subjectIdArr) ? $subjectIdArr : null, [
                                            'class' => 'mt-multiselect btn btn-default',
                                            'id' => 'subjectId',
                                            'multiple',
                                            'data-width' => '100%',
                                        ]) !!}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    

                    <div class="col-md-3">
                        <div id="eventShow">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'):</label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select('event_id[]', $eventList, !empty($eventIdArr) ? $eventIdArr : null, [
                                            'class' => 'mt-multiselect btn btn-default',
                                            'id' => 'eventId',
                                            'multiple',
                                            'data-width' => '100%',
                                        ]) !!}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'companyId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div id="platoonShow">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON'):</label>
                                <div class="col-md-8">
                                    <span class="multiselect-native-select">
                                        {!! Form::select('platoon_id[]', $platoonList, !empty($platoonIdArr) ? $platoonIdArr : null, [
                                            'class' => 'mt-multiselect btn btn-default',
                                            'id' => 'platoonId',
                                            'multiple',
                                            'data-width' => '100%',
                                        ]) !!}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitNo">@lang('label.TEMP_NO'):</label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_no[]', Request::get('recruit_no'), [
                                    'class' => 'form-control tooltips',
                                    'placeholder' => 'Enter Recruit No',
                                    'autocomplete' => 'off',
                                    'id' => 'recruitNo',
                                    'data-placement'=>'bottom',
                                    'title' => __('label.FORMAT_SUPPORT')

                                ]) !!}
                                {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}
                                <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                            </div>
                        </div>
                    </div>
              
                </div>
                <div class="row">
               
                    <!--hiden input-->
                    @if (empty($request->check_id))
                        {!! Form::hidden('check_id', 1, ['id' => 'hiddenCheckID']) !!}
                    @else
                        {!! Form::hidden('check_id', Request::get('check_id'), ['id' => 'hiddenCheckID']) !!}
                    @endif

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="chestNo">@lang('label.CHEST_NO'):</label>
                            <div class="col-md-8">
                                {!! Form::text('chest_no[]', Request::get('chest_no'), [
                                    'class' => 'form-control tooltips',
                                    'placeholder' => 'Enter Chest No',
                                    'autocomplete' => 'off',
                                    'id' => 'chestNo',
                                    'data-placement'=>'bottom',
                                    'title' => __('label.CHEST_NO_FORMAT_SUPPORT')
                                ]) !!}
                                {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}
                                <span class="text-danger">{{ $errors->first('chest_no') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="form-group">
                            <span>
                                <input type="radio" name="check" id="checkId1" class="icheck"> @lang('label.ABOVE'):
                                {!! Form::text('wt_above', Request::get('wt_above'), [
                                    'id' => 'wtAbove',
                                    'class' => 'analysis-padding-2 mks-input-w-style tooltips',
                                    'onkeypress' => 'isInputNumber(event)',
                                    'placeholder' => __('label.WT'),
                                    'title' => __('label.WT'),
                                ]) !!}%</span>
                
                            <span>
                                <input type="radio" name="check" id="checkId3" class="icheck"> @lang('label.BELOW'):
                                {!! Form::text('wt_below', Request::get('wt_below'), [
                                    'id' => 'wtBelow',
                                    'class' => 'analysis-padding-2 mks-input-w-style tooltips',
                                    'onkeypress' => 'isInputNumber(event)',
                                    'placeholder' => __('label.WT'),
                                    'title' => __('label.WT'),
                                ]) !!}%
                            </span><br />
                            <span class="text-danger">{{ $errors->first('wt_below') }}</span>
                        <span class="text-danger">{{ $errors->first('wt_above') }}</span>
                        </div>
                    </div>
                  
                    <div class="col-md-3 text-center">
                        <div class="form-group">
                            <span>
                                <input type="radio" name="check" id="checkId2" class="icheck"> @lang('label.FROM'):
                                {!! Form::text('wt_from', Request::get('wt_from'), [
                                    'id' => 'wtFrom',
                                    'class' => 'analysis-padding-2 mks-input-w-style tooltips',
                                    'onkeypress' => 'isInputNumber(event)',
                                    'placeholder' => __('label.WT'),
                                    'title' => __('label.WT'),
                                ]) !!}
                            </span><span class="btn default analysis-padding-1">@lang('label.To')</span>
                            <span>
                                {!! Form::text('wt_to', Request::get('wt_to'), [
                                    'id' => 'wtTo',
                                    'class' => 'analysis-padding-2 mks-input-w-style tooltips',
                                    'onkeypress' => 'isInputNumber(event)',
                                    'placeholder' => __('label.WT'),
                                    'title' => __('label.WT'),
                                ]) !!}%
                            </span><br />
                            <span class="text-danger">{{ $errors->first('wt_from') }}</span>
                            <span class="text-danger">{{ $errors->first('wt_to') }}</span>
                        </div>

                    </div>  
                    <div class="text-left col-md-2 col-md-offset-1 ">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>      
                </div>

       
                @if ($request->generate == 'true')
                <div class="row">
                            <div class=" text-right col-md-4 col-md-offset-8">
                                <label class="control-label" for="sortBy">@lang('label.SORT_BY') :</label>&nbsp;
                                <label class="control-label" for="sortBy">
                                    {!! Form::select('sort', $sortByList, Request::get('sort'), ['class' => 'form-control', 'id' => 'sortBy']) !!}
                                </label>
                                <button class="btn green-jungle" id="sortByHref" type="submit">
                                    <i class="fa fa-arrow-right"></i> @lang('label.GO')
                                </button>
                            </div>
                </div>
                @endif

                <!-- End Filter -->

                @if ($request->generate == 'true')
                    <div id="reportBody">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>

                            @if (!empty($request->term_id))
                                |
                                <span>@lang('label.TERM'): {{ $termList[$request->term_id] }}</span>
                            @endif
                            @if (!empty($request->company_id))
                                |
                                <span>@lang('label.COMPANY'): {{ $companyList[$request->company_id] }}</span>
                            @endif
                            @if (isset($request->wt_above))
                                |
                                <span>@lang('label.ABOVE'): {{ $request->wt_above }}%</span>
                            @elseif (isset($request->wt_from) || isset($request->wt_to))
                                |
                                <span>@lang('label.FROM'):
                                    {{ isset($request->wt_from) ? $request->wt_from . '%' : '--' }}</span>
                                <span>@lang('label.BORDER_TO'):
                                    {{ isset($request->wt_to) ? $request->wt_to . '%' : '--' }}</span>
                            @elseif (isset($request->wt_below))
                                |
                                <span>@lang('label.BELOW'): {{ $request->wt_below }}%</span>
                            @endif
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="vcenter" rowspan="4">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.CHEST_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.TRADE')</th>
                                        <th class=" vcenter" rowspan="4">@lang('label.NAME')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.PLATOON')</th>
                                        <!-- show subject -->
                                        @if (!empty($eventList2))
                                            <!-- check eventList -->
                                            @foreach ($eventList2 as $subjectId => $values)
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

                                        @if (empty($request->subject_id) && empty($request->event_id))
                                            <th class=" vcenter text-center" colspan="2" rowspan="3">
                                                @lang('label.EVENT_TOTAL')
                                            </th>
                                            <!-- check eventList -->
                                            <th class=" vcenter text-center" colspan="{{ count($instructorList) + 2 }}">
                                                @lang('label.CHARACTER_ASSESSMENT')
                                            </th>

                                            <th class=" vcenter text-center" rowspan="3">@lang('label.BN_COMD_OBSN')</th>
                                            <th class=" vcenter text-center" rowspan="3">@lang('label.DY_COMDT_OBSN')</th>
                                            <th class=" vcenter text-center" rowspan="3">@lang('label.COMDT_OBSN')</th>
                                            <th class=" vcenter text-center" rowspan="3">@lang('label.TOTAL')</th>
                                            <th class=" vcenter text-center" rowspan="4">@lang('label.BONUS')</th>
                                            <th class=" vcenter text-center" rowspan="4">@lang('label.PENALTY')</th>
                                            <th class=" vcenter text-center" rowspan="4">@lang('label.ADDL_WT')</th>
                                        @endif
                                        <th class=" vcenter text-center" rowspan="3" >@lang('label.G_TOTAL')
                                        </th>
                                        <th class="vcenter text-center" rowspan="5">@lang('label.PARCENTAGE')</th>
                                        <th class="vcenter text-center" rowspan="5">@lang('label.POSITION')</th>
                                    </tr>
                                    <!-- show event -->
                                    <tr>
                                        @if (!empty($eventList2))
                                            <!-- check eventList -->
                                            @foreach ($eventList2 as $subjectId => $values)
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

                                        @if (empty($request->subject_id) && empty($request->event_id))
                                            @if (!empty($instructorList))
                                                @foreach ($instructorList as $instructor)
                                                    <th class=" vcenter text-center" rowspan="2">{{ $instructor }}
                                                    </th>
                                                @endforeach
                                            @endif

                                            <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')</th>
                                            <th class=" vcenter text-center" rowspan="2">@lang('label.TOTAL')</th>
                                        @endif
                                    </tr>
                                    <!-- show particular -->
                                    <tr>
                                        @if (!empty($eventList2))
                                            <!-- check eventList -->
                                            @foreach ($eventList2 as $subjectId => $values)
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
                                    </tr>
                                    <!-- show event and particular mark/wt-->
                                    <tr>
                                        @if (!empty($eventList2))
                                            <!-- check eventList -->
                                            @foreach ($eventList2 as $subjectId => $values)
                                                <!-- foreach eventList -->
                                                @foreach ($values as $eventId => $event)
                                                    <!-- foreach values -->
                                                    @if (isset($particularData[$subjectId][$eventId]))
                                                        <!-- check particular Data -->
                                                        @foreach ($particularData[$subjectId][$eventId] as $particularId => $val)
                                                            <!-- foreach particular Data -->
                                                            <!-- show particular mark/wt -->
                                                            <th class="vcenter text-center">@lang('label.MKS')
                                                                <span>
                                                                    ({!! $val['mark'] ?? 0 !!})
                                                                </span>
                                                            </th>
                                                            <th class="vcenter text-center">@lang('label.WT')
                                                                <span>
                                                                    ({!! $val['weight'] ?? 0 !!})
                                                                </span>
                                                            </th>
                                                        @endforeach
                                                        <!-- foreach particular Data -->
                                                        <th class="vcenter text-center">@lang('label.MKS')
                                                            <span>
                                                                ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                                    ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_mark'])
                                                                    : null !!})
                                                            </span>
                                                        </th>
                                                        <th class="vcenter text-center">@lang('label.WT')
                                                            <span>
                                                                ({!! isset($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                                    ? Helper::numberFormat($totalParticular[$subjectId][$eventId]['total_particular_weight'])
                                                                    : null !!})
                                                            </span>
                                                        </th>
                                                    @else
                                                        <!-- show event mark/wt -->
                                                        <th class="vcenter text-center">@lang('label.MKS')
                                                            <span>
                                                                ({!! $eventData[$subjectId][$eventId]['mark'] ?? 0 !!})
                                                            </span>
                                                        </th>
                                                        <th class="vcenter text-center">@lang('label.WT')
                                                            <span>
                                                                ({!! $eventData[$subjectId][$eventId]['weight'] ?? 0 !!})
                                                            </span>
                                                        </th>
                                                    @endif
                                                    <!-- end check particular Data -->
                                                    <!-- oic observation mark and weight header-->
                                                @endforeach
                                                <!-- end foreach values -->
                                            @endforeach
                                            <!-- end foreach eventList -->
                                        @endif


                                        <?php
                                        //calculation grand total mks and wt
                                        // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                                        $characterAssmtWtTotal = $instructorAssessmentInfo->sum() + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                        $obervationWt = (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0)
                                        + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0)
                                        + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                        $afterCharacterAssmtTotal = (isset($eventTotalWt) ? $eventTotalWt : 0) + $instructorAssessmentInfo->sum() + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                        $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                        $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);

                                        if (empty($request->subject_id) && empty($request->event_id)) {
                                            $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                        } else {
                                            $gTotalWt = isset($eventTotalWt) ? $eventTotalWt : 0;
                                        }
                                        // $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                        ?>

                                        @if (empty($request->subject_id) && empty($request->event_id))
                                            {{-- event total mks & wt --}}
                                            <th class="vcenter text-right">@lang('label.MKS')
                                                <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : 0 !!})</span>
                                            </th>
                                            <th class="vcenter text-right">@lang('label.WT')
                                                <span>({!! !empty($eventTotalWt) ? Helper::numberFormat($eventTotalWt) : 0 !!})</span>
                                            </th>
                                            {{-- event total mks & wt --}}
                                            <!-- check eventList -->

                                            @if (!empty($instructorAssessmentInfo))
                                                @foreach ($instructorList as $roleId=>$roleName)
                                                    <?php
                                                    // $instructorTotalWt += $instructorWt[$instructor->instructor_id] ?? 0;
                                                    ?>
                                                    <th class="vcenter text-center">@lang('label.WT') <span
                                                            id="instructorWt-"{{ $roleId}}>({{ $instructorAssessmentInfo[$roleId] ?? 0 }})</span>
                                                    </th>
                                                @endforeach
                                            @endif

                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id="muaWt">({!! !empty($mutualAssessmentInfo) ? Helper::numberFormat($mutualAssessmentInfo->weight) : 0 !!})</span></th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! Helper::numberFormat($characterAssmtWtTotal) !!})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id="bnComdObsnWt">({!! !empty($bnComdObservationInfo) ? Helper::numberFormat($bnComdObservationInfo->bn_comd_weight) : 0 !!})</span></th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id = "dyComdtObsnWt">({{ !empty($dyComdtObservationInfo) ? Helper::numberFormat($dyComdtObservationInfo->dy_comdt_weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id = "comdtObsnWt">({{ !empty($comdtObservationInfo) ? Helper::numberFormat($comdtObservationInfo->comdt_weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! Helper::numberFormat($obervationWt) !!})</span>
                                            </th>

                                        @endif
                                        <!-- grand total mark and weight header-->
                                        {{-- <th class="vcenter text-center">@lang('label.MKS')
                                            <span>({!! isset($grandTotalMark) ? Helper::numberFormat($grandTotalMark) : null !!})</span>
                                        </th> --}}
                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($targetArr))
                                        <?php $sl = 0; ?>
                                        @foreach ($targetArr as $recruitId => $target)
                                            <?php
                                            $totalWt = Helper::numberFormat($target['total_weight']);
                                            $gTotalWt = Helper::numberFormat($gTotalWt);

                                            if (!empty($gTotalWt) && !empty($target['total_weight'])) {
                                                $percentage = Helper::numberFormat(($totalWt * 100) / $gTotalWt);
                                            } else {
                                                $percentage = Helper::numberFormat(0);
                                            }
                                            ?>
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
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['chest_no'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['trade'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['platoon'] !!}</td>
                                                <!-- show mark-->
                                                @if (!empty($eventList2))
                                                    <!-- check eventList -->
                                                    @foreach ($eventList2 as $subjectId => $values)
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
                                                @if (empty($request->subject_id) && empty($request->event_id))
                                                    {{-- show achieved total event mark & wt --}}
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                                        : null !!}</td>
                                                    {{-- end show achieved total event mark & wt  --}}

                                                       @foreach ($instructorList as $roleId=>$roleName )
                                                       <td class="vcenter text-right"> {!! !empty($instrWtArr[$roleId][$recruitId]) ? Helper::numberFormat(($instrWtArr[$roleId][$recruitId])): null !!}</td>
                                                       @endforeach
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['mutual_assmt_wt'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_character_assmt_wt'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bn_comd_wt'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['dy_comdt_weight'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['only_obsn_total_weight'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['only_obsn_total_weight'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bonus_weight'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['penalty_weight'])
                                                        ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight'])
                                                        : null !!}</td>
                                                    <td class="vcenter text-right">
                                                        {{ !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}
                                                    </td>
                                                @endif
                                                {{-- <td class="vcenter text-right">{!! !empty($target['total_mark']) ? Helper::numberFormat($target['total_mark']) : null !!}</td> --}}
                                                <td class="vcenter text-right">{!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : null !!}</td>
                                                <td class="vcenter text-right">{!! !empty($percentage) && $percentage != 0.0 ? $percentage : null !!}</td>
                                                <td class="vcenter text-center">{!! $target['position'] !!}</td>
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
        // only integer and float number suport function
        function isInputNumber(evt) {
            var ch = String.fromCharCode(evt.which);
            if (!(/[0-9.]+/.test(ch))) {
                evt.preventDefault();
            }
        }
        $(function() {
            //  event multiple select
            var allSelected = false;
            $('#subjectId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            // event multiple select
            var allSelected = false;
            $('#eventId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            // platoon multiple select
            var allSelected = false;
            $('#platoonId').multiselect({
                numberDisplayed: 0,
                buttonWidth: '100%',
                enableCaseInsensitiveFiltering: true,
                includeSelectAllOption: true,
                onSelectAll: function() {
                    allSelected = true;
                },
                onChange: function() {
                    allSelected = false;
                }
            });
            //endof multiple select

            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();

            //******************___********************
            // radio button click enable/disable
            //system 1
            <?php if (isset($request->wt_above) || isset($request->wt_below) || isset($request->wt_from) || isset($request->wt_to) || (!empty($request->check_id))) { ?>
            <?php if (isset($request->wt_above) || ($request->check_id == 1)) { ?>
            $('#checkId1').attr('checked', 'checked').change();
            $('#wtAbove').prop('disabled', false);
            $('#wtFrom').prop('disabled', true);
            $('#wtTo').prop('disabled', true);
            $('#wtBelow').prop('disabled', true);
            <?php } ?>
            <?php if (isset($request->wt_from) || isset($request->wt_to) || ($request->check_id == 2)) { ?>
            $('#checkId2').attr('checked', 'checked').change();
            $('#wtAbove').prop('disabled', true);
            $('#wtFrom').prop('disabled', false);
            $('#wtTo').prop('disabled', false);
            $('#wtBelow').prop('disabled', true);
            <?php } ?>
            <?php if (isset($request->wt_below) || ($request->check_id == 3)) { ?>
            $('#checkId3').attr('checked', 'checked').change();
            $('#wtAbove').prop('disabled', true);
            $('#wtFrom').prop('disabled', true);
            $('#wtTo').prop('disabled', true);
            $('#wtBelow').prop('disabled', false);
            <?php } ?>

            $(document).on("change", "#checkId1", function() {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', false);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', true);
            });
            $(document).on("change", "#checkId2", function() {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', false);
                $('#wtTo').prop('disabled', false);
                $('#wtBelow').prop('disabled', true);
            });

            $(document).on("change", "#checkId3", function() {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', false);
            });

            <?php
} else {
    ?>
            $('input[type=radio]').change(function() {
                if ($(this).is(':checked')) {
                    if ($(this).attr('id') == 'checkId1') {
                        $('#wtFrom').prop('disabled', true);
                        $('#wtTo').prop('disabled', true);
                        $('#wtBelow').prop('disabled', true);
                        $('#wtAbove').prop('disabled', false);
                    } else if ($(this).attr('id') == 'checkId2') {
                        $('#wtFrom').prop('disabled', false);
                        $('#wtTo').prop('disabled', false);
                        $('#wtBelow').prop('disabled', true);
                        $('#wtAbove').prop('disabled', true);
                    } else if ($(this).attr('id') == 'checkId3') {
                        $('#wtFrom').prop('disabled', true);
                        $('#wtTo').prop('disabled', true);
                        $('#wtBelow').prop('disabled', false);
                        $('#wtAbove').prop('disabled', true);

                    }
                }
            });

            $('input[type=radio]:first').attr('checked', 'checked').change();
            //system 2
            $(document).on("change", "#checkId2", function() {
                var checkId2 = $("#checkId2").val();
                $('#wtTo').prop('disabled', false);
            });
            <?php
}
?>
            //                validatoion check Hiden id value pass
            $(document).on("change", "#checkId1", function() {
                $('#hiddenCheckID').val('1');
            });
            $(document).on("change", "#checkId2", function() {
                $('#hiddenCheckID').val('2');
            });
            $(document).on("change", "#checkId3", function() {
                $('#hiddenCheckID').val('3');
            });
            // ENDOF check Hiden id value pass
            //end radio button click enable/disable

            //****************************************

            //TRY YEAR WISE BATCH
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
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
                    url: "{{ URL::to('resultAnalysis/getBatch') }}",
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

            //BATCH WISE CENTER & SUBJECT
            $(document).on("change", "#batchId", function() {
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('resultAnalysis/getCenterSubject') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {

                        if (res.center != '') {
                            $('#centerId').html(res.center);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }
                        if (res.subject != '') {
                            $('#subjectShow').html(res.subject);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            //BATCH & CENTER WISE TERM & COMPANY
            $(document).on("change", "#batchId,#centerId", function() {
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();

                $('#reportBody').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('resultAnalysis/getTermCompany') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.term != '') {
                            $('#termId').html(res.term);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }

                        if (res.company != '') {
                            $('#companyId').html(res.company);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            //BATCH & CENTER OR TERM OR COMPANY WISE PLATOON
            $(document).on("change", "#batchId,#centerId,#termId,#companyId", function() {
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                var termId = $("#termId").val();
                var companyId = $("#companyId").val();

                $('#reportBody').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('resultAnalysis/getPlatoon') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                        term_id: termId,
                        company_id: companyId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.platoon != '') {
                            $('#platoonShow').html(res.platoon);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });


            //SUBJECT OR TERM WISE EVENT
            $(document).on("change", "#subjectId,#termId", function() {
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                var subjectId = $("#subjectId").val();
                var termId = $("#termId").val();

                $('#reportBody').html('');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('resultAnalysis/getEvent') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        center_id: centerId,
                        subject_id: subjectId,
                        term_id: termId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.event != '') {
                            $('#eventShow').html(res.event);
                            $('.js-source-states').select2();
                        } else {
                            $('#reportBody').html('');
                        }

                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });


            //platoon set if term selected
            $(document).on("change", "#platoonId", function() {
                var termId = $("#termId").val();
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
                var companyId = $("#companyId").val();

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                if (!(termId) || termId == '0') {
                    toastr.error('Please Select Term', 'Error', options);
                    $.ajax({
                        url: "{{ URL::to('resultAnalysis/getPlatoon') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            center_id: centerId,
                            term_id: termId,
                            company_id: companyId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.platoon != '') {
                                $('#platoonShow').html(res.platoon);
                                $('.js-source-states').select2();
                            } else {
                                $('#reportBody').html('');
                            }

                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax
                }
            });
        });
    </script>
@stop
