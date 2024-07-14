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
                        <div  class="col-md-3">
                            <div class="form-group">
                              <label class="control-label col-md-5" for="companyId">@lang('label.COMPANY') : </label>
                              <div class="col-md-7">
                                  {!! Form::select('company_id', $companyList,Request::get('company_id'), ['class' => 'form-control js-source-states', 'id' => 'companyId']) !!}
                                  <span class="text-danger">{{ $errors->first('company_id') }}</span>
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
                            <span>@lang('label.COMPANY'): {{!empty(request()->company_id)?$companyList[request()->company_id]:__('label.ALL')}}</span> 
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 600px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="vcenter" rowspan="4">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.CHEST_NO')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="4">@lang('label.NAME')</th>
                                        <th class=" vcenter" rowspan="4">@lang('label.COMPANY')</th>
                                        <th class="text-center vcenter" rowspan="4">@lang('label.TRADE')</th>
                                        {{-- <th class=" vcenter text-center" rowspan="4">@lang('label.PLATOON')</th> --}}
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
                                        {{-- check Instructor List --}}
                                        <th class=" vcenter text-center" colspan="{{ count($instructorList) + 2 }}">
                                            @lang('label.CHARACTER_ASSESSMENT')</th>
                                        <th class=" vcenter text-center" colspan="4">@lang('label.OBSN_MKS')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.BONUS')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.PENALTY')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.ADDL_WT')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.TERM_1_TOTAL')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.TERM_2_TOTAL')</th>
                                        <th class=" vcenter text-center" rowspan="4">@lang('label.TOTAL_TERM_WT')</th>
                                        <th class="vcenter text-center" rowspan="4">@lang('label.PARCENTAGE')</th>
                                        <th class="vcenter text-center" rowspan="4">@lang('label.POSITION')</th>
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
                                        @foreach ($instructorList as $instructor)
                                            <th rowspan="2">{{ $instructor }}</th>
                                        @endforeach
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.TOTAL')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.BN_COMD_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.DY_COMDT_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.COMDT_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.TOTAL')</th>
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
                                                            <span>({!! $eventData[$subjectId][$eventId]['mark'] ?? 0 !!})</span>
                                                        </th>
                                                        <th class="vcenter text-center">@lang('label.WT')
                                                            <span>({!! $eventData[$subjectId][$eventId]['weight'] ?? 0 !!})</span>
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
                                        {{-- event total mks & wt --}}
                                        <th class="vcenter text-right">@lang('label.MKS')
                                            <span>({!! !empty($eventTotalMks) ? Helper::numberFormat($eventTotalMks) : null !!})</span>
                                        </th>
                                        <th class="vcenter text-right">@lang('label.WT')
                                            <span>({!! $eventTotalWt ?? null !!})</span>
                                        </th>
                                        {{-- event total mks & wt --}}
                                        {{-- intructors wt --}}
                                        @foreach ($instructorList as $roleId => $roleName)
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! isset($instructorAssessmentInfo[$roleId]) ? Helper::numberFormat($instructorAssessmentInfo[$roleId]) : 0 !!})</span>
                                            </th>
                                        @endforeach
                                        {{-- end: instructor wt --}}

                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($totalMutualAssessmentWt) ? Helper::numberFormat($totalMutualAssessmentWt) : 0 !!})</span>
                                        </th>

                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($afterCharacterAssmtWt) ? Helper::numberFormat($afterCharacterAssmtWt) : 0 ?? 0 !!})</span>
                                        </th>

                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($totalBnComdWt) ? Helper::numberFormat($totalBnComdWt) : 0 !!})</span>
                                        </th>
                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($totalDyComdtWt) ? Helper::numberFormat($totalDyComdtWt) : 0 !!})</span>
                                        </th>

                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($totalComdtWt) ? Helper::numberFormat($totalComdtWt) : 0 !!})</span>
                                        </th>
                                        <th class="vcenter text-center">@lang('label.WT')
                                            <span>({!! isset($afterObsnWt) ? Helper::numberFormat($afterObsnWt) : 0 !!})</span>
                                        </th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!empty($targetArr))
                                        <?php $sl = 0; ?>
                                        @foreach ($targetArr as $recruitId => $target)
                                            <?php
                                            $totalWt = Helper::numberFormat($target['total_weight']);

                                            $grandTotalWeight = Helper::numberFormat($afterObsnWt);
                                            // dd($grandTotalWeight);

                                            if (!empty($afterObsnWt) && !empty($target['total_weight'])) {
                                                $percentage = Helper::numberFormat(($totalWt * 100) / $grandTotalWeight);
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
                                                <td class="vcenter text-center">{!! $target['chest_no']  !!}</td>
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">{!!  $companyList [$target['company_id']] !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] :__('label.NOT_ASSIGNED_YET') !!}</td>
                                                {{-- <td class="vcenter text-center">{!! $target['platoon'] !!}</td> --}}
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


                                                    @foreach ($instructorList as $roleId=>$roleName)

                                                    <td class="vcenter text-right"> {!! !empty($instrWtArr[$roleId][$recruitId]['termTotalWeight'])
                                                        ? Helper::numberFormat($instrWtArr[$roleId][$recruitId]['termTotalWeight'])
                                                        : '--' !!}</td>
                                                        
                                                    @endforeach
                                                {{-- end show achieved total event mark & wt  --}}
                                               
                                              
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['mutual_assmt_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['mutual_assmt_wt'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_character_assmt_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_character_assmt_wt'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bn_comd_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['bn_comd_wt'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['dy_comdt_weight'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['dy_comdt_weight'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['comdt_wt']) ? Helper::numberFormat($targetArr[$recruitId]['comdt_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['obsn_total_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['obsn_total_wt'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['bonus_weight'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['bonus_weight'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['penalty_weight'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['penalty_weight'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right">
                                                    {{ !empty($targetArr[$recruitId]['addl_wt']) ? Helper::numberFormat($targetArr[$recruitId]['addl_wt']) : '0.00' }}
                                                </td>
                                                <td class="vcenter text-right">{!! !empty($target['term1_total_weight']) ? Helper::numberFormat($target['term1_total_weight']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! !empty($target['term2_total_weight']) ? Helper::numberFormat($target['term2_total_weight']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! !empty($percentage) && $percentage != 0.0 ? $percentage : '--' !!}</td>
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
                    $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');

                     var batchId =$(this).val();
                    if (batchId == '0') {
                    $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                    return false;
                }
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };

                    $.ajax({
                        url: "{{ URL::to('courseDetailsResult/getCompany') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                        //no request value nedded for getting company
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            if (res.company != '') {
                                $('#companyId').html(res.company);
                                $('.js-source-states').select2();
                            } else {
                                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                            }
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax                  

                    });

            $(document).on("change", "#companyId", function() {
            $('#reportBody').html('');

            });
        });
    </script>
@stop
