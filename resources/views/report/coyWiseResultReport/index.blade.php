@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.COMPANY_WISE_RESULT')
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
                {!! Form::open(['group' => 'form', 'url' => 'coyWiseResult/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger">*</span></label>

                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control
                                                            js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>

                            <!--check auth -->
                        </div>
                    </div>
                    <div class="col-md-4">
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

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('term_id') }}</span>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('company_id', $companyList, Request::get('company_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'companyId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('company_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON'):</label>
                            <div class="col-md-8">

                                {!! Form::select('platoon_id', $platoonList, Request::get('platoon_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'platoonId',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center ">
                        <button type="submit" class="btn btn-md green  filter-submit ">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
                <div class="row">
                    @if (request()->generate == 'true')
                        <div class=" text-right col-md-4 col-md-offset-8">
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

                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    @if (request()->generate == 'true')
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">

                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                            <span>@lang('label.TERM'): {{ $termList[request()->term_id] }}</span> |
                            <span>@lang('label.COMPANY'): {{ $companyList[request()->company_id] }}</span> |
                            <span>@lang('label.PLATOON'):  {{ !empty($request->platoon_id) ? $platoonList[request()->platoon_id] : __('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>

                                    <tr class="header-color">
                                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.CHEST_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.COMPANY')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.PLATOON')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                                        <th class=" vcenter text-center" colspan="{!! count($eventMksWtArr) * 2 + 2 !!}"> @lang('label.EVENT')</th>
                                        <th class=" vcenter text-center" colspan="{{ count($instructorList) + 2 }}"> @lang('label.CHARACTER_ASSESSMENT') </th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.BN_COMD_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.DY_COMDT_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.COMDT_OBSN')</th>
                                        <th class=" vcenter text-center" rowspan="2">@lang('label.TOTAL')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.BONUS')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.PENALTY')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.ADDL_WT')</th>
                                        <th class=" vcenter text-center" rowspan="3">@lang('label.TERM_TOTAL_WT')</th>
                                        <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>

                                    </tr>

                                    <tr>
                                        <!-- show event name-->
                                        @if (!empty($eventMksWtArr))
                                            <!-- check eventMksWtArr -->
                                            @foreach ($eventMksWtArr as $eventId => $val)
                                                <!-- foreach eventMksWtArr -->
                                                <th class="vcenter text-center" colspan="2">{!! $eventList[$eventId] ?? null !!}
                                                </th>
                                            @endforeach
                                            <!-- end foreach eventMksWtArr -->
                                            <th class="vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                        @endif
                                        <!-- end check eventMksWtArr -->

                                        @foreach ($instructorList as $instructor)
                                            <th>{{ $instructor }}</th>
                                        @endforeach
                                        <th class=" vcenter text-center">@lang('label.MUTUAL_ASSESSMENT')</th>
                                        <th class=" vcenter text-center">@lang('label.TOTAL')</th>

                                    </tr>
                                    <tr>
                                        <?php
                                        //calculation grand total mks and wt
                                        $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                                        $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                        $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                        $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                        $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                        ?>
                                        <!--show event wise distributed mark and weight-->
                                        @if (!empty($eventMksWtArr))
                                            <!-- check eventMksWtArr -->
                                            @foreach ($eventMksWtArr as $eventId => $mks_wt)
                                                <!-- foreach eventMksWtArr -->
                                                <th class="vcenter text-center">@lang('label.MKS')
                                                    <span>({!! Helper::numberformat($mks_wt['mark']) ?? 0 !!})</span>
                                                </th>
                                                <th class="vcenter text-center">@lang('label.WT')
                                                    <span>({!! Helper::numberFormat($mks_wt['weight']) ?? 0 !!})</span>
                                                </th>
                                            @endforeach
                                            <!-- end foreach eventMksWtArr -->
                                            <!-- event wise total mark and weight header-->
                                            <th class="vcenter text-center">@lang('label.MKS')
                                                <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : 0 !!})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! isset($headerMksWtTotalArr['total_weight']) ? Helper::numberFormat($headerMksWtTotalArr['total_weight']) : 0 !!})</span>
                                            </th>
                                            <!-- oic observation mark and weight header-->


                                            <!-- show grand total mark and weight header-->
                                            {{-- <th class="vcenter text-center">@lang('label.MKS') <span>({!! Helper::numberFormat($gTotalMks)
                                        !!})</span></th> --}}


                                            @foreach ($instructorList as $roleId => $roleName)
                                                <th class="vcenter text-center">@lang('label.WT') <span
                                                        id="instructorWt-"{{ $roleId }}>({{  isset ($instructorAssessmentInfo[$roleId]) ?Helper::numberFormat($instructorAssessmentInfo[$roleId]) : 0 }})</span>
                                                </th>
                                            @endforeach


                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id="muaWt">({{ isset($mutualAssessmentInfo->weight) ? Helper::numberFormat($mutualAssessmentInfo->weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! Helper::numberFormat($afterCharacterAssmtTotal) !!})</span> </th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id="bnComdObsnWt">({{ isset($bnComdObservationInfo->bn_comd_weight) ? Helper::numberFormat($bnComdObservationInfo->bn_comd_weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id = "dyComdtObsnWt">({{ isset($dyComdtObservationInfo->dy_comdt_weight) ? Helper::numberFormat($dyComdtObservationInfo->dy_comdt_weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT') <span
                                                    id = "comdtObsnWt">({{ isset($comdtObservationInfo->comdt_weight) ? Helper::numberFormat($comdtObservationInfo->comdt_weight) : 0 }})</span>
                                            </th>
                                            <th class="vcenter text-center">@lang('label.WT')
                                                <span>({!! Helper::numberFormat($gTotalWt) !!})</span></th>

                                        @endif
                                        <!-- end check eventMksWtArr -->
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
                                                <td class="vcenter text-center">{!! $target['chest_no'] !!}</td>
                                                <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                                <td class="vcenter">{!! $target['name'] !!}</td>
                                                <td class="vcenter text-center">{!! $companyList[$target['company_id']] !!}</td>
                                                <td class="vcenter text-center">{!! $platoonList[ $target['platoon_id']] !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <!-- show mark-->
                                                @if (!empty($target['marking']))
                                                    <!-- check eventMksWtArr -->
                                                    @foreach ($target['marking'] as $eventId => $item)
                                                        <!-- foreach eventMksWtArr -->
                                                        <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$eventId]['mark'])
                                                            ? Helper::numberFormat($targetArr[$recruitId]['marking'][$eventId]['mark'])
                                                            : '--' !!}</td>
                                                        <td class="vcenter text-right">{!! isset($targetArr[$recruitId]['marking'][$eventId]['weight'])
                                                            ? Helper::numberFormat($targetArr[$recruitId]['marking'][$eventId]['weight'])
                                                            : '--' !!}</td>
                                                    @endforeach
                                                @endif
                                                <!-- show mark-->
                                                {{-- show achieved total event mark & wt --}}
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_mark'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_event_mark'])
                                                    : '--' !!}</td>
                                                <td class="vcenter text-right"> {!! !empty($targetArr[$recruitId]['total_event_wt'])
                                                    ? Helper::numberFormat($targetArr[$recruitId]['total_event_wt'])
                                                    : '--' !!}</td>
                                                {{-- end show achieved total event mark & wt  --}}

                                                @foreach ($instructorList as $roleId => $roleName)
                                                    <td class="vcenter text-right"> {!! !empty($allInstrMksArr[$roleId][$recruitId])
                                                        ? Helper::numberFormat($allInstrMksArr[$roleId][$recruitId])
                                                        : '--' !!}</td>
                                                @endforeach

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
                                                <td class="vcenter text-right">{!! !empty($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['position']) ? $target['position'] : 0 !!}</td>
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
                    @endif
                </div>
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(function() {
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();


            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                $('#platoonId').html('<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('coyWiseResult/getBatch') }}",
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

                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                $('#platoonId').html('<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                //alert(centerId);return false;
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('coyWiseResult/getTerm') }}",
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
                        if (res.subject != '') {
                            $('#termId').html(res.term);
                            $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });


            $(document).on("change", "#termId", function() {
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                $('#platoonId').html('<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('coyWiseResult/getCompany') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#companyId').html(res.company);
                            $('.js-source-states').select2()
                        } else {
                            $('#companyId').html(
                                '<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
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
                $('#platoonId').html('<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var companyId = $(this).val();

                if(companyId=='0'){
                    ('#platoonId').html('<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('coyWiseResult/getPlatoon') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        batch_id: batchId,
                        term_id: termId,
                        company_id: companyId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.html != '') {
                            $('#platoonId').html(res.platoon);
                            $('.js-source-states').select2()
                        } else {
                            $('#platoonId').html(
                                '<option value="0">@lang('label.SELECT_PLATOON_OPT')</option>');
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });

            $(document).on("change", "#platoonId", function() {
                $('#reportBody').html('');

            });
        });
    </script>
@stop
