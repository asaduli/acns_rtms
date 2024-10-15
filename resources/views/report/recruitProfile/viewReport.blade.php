@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_PROFILE')
                </div>
                @if (!empty($recruitInfo))
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank"
                            href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i>
                            </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                                    class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i
                                    class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <div id="reportBody">

                    @if (!empty($recruitInfo))
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-hover table-head-fixer-color">
                                        <thead>
                                            <tr class="text-center">
                                                <th colspan="6" class="text-center bold">
                                                    @lang('label.PERSONAL_PROFILE')</th>
                                            </tr>
                                            <tr class="text-center">
                                                <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                                <th class="text-center vcenter">@lang('label.ARMY_NO')</th>
                                                <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                                <th class="text-center vcenter">@lang('label.NAME')</th>
                                                <th class="text-center vcenter">@lang('label.ALLOCATE_TRADE')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center vcenter">
                                                    <?php if (!empty($recruitInfo->photo)) { ?>
                                                    <img width="50" height="50"
                                                        src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitInfo->photo }}"
                                                        alt="{{ $recruitInfo->full_name }}" />
                                                    <?php } else { ?>
                                                    <img width="50" height="50"
                                                        src="{{ URL::to('/') }}/public/img/unknown.png"
                                                        alt="{{ $recruitInfo->full_name }}" />
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center vcenter">
                                                    {{ $recruitInfo->army_no }}</td>
                                                <td class="text-center vcenter">
                                                    {{ $recruitInfo->recruit_no }}</td>
                                                <td class="text-center vcenter">
                                                    {{ $recruitInfo->full_name }}
                                                </td>
                                                <td class="text-center vcenter">
                                                    {!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                                                        ? $allotedTradeArr[$recruitInfo->trade_id]
                                                        : __('label.NOT_ASSIGNED_TRADE') !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-hover table-head-fixer-color">
                                        <thead>
                                            <tr class="text-center">
                                                <th colspan="5" class="text-center bold">
                                                    @lang('label.COURSE_RESULT')
                                                    (@lang('label.TERM_WISE'))</th>
                                            </tr>
                                            <tr class="text-center">
                                                <th class="text-center vcenter">@lang('label.TERM')</th>
                                                <th class="text-center vcenter">@lang('label.SQUAD')</th>
                                                <th class="text-center vcenter">@lang('label.MKS')
                                                    <span>({!! isset($headerMksWtTotalArr['total_mark'])
                                                        ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="text-center vcenter">@lang('label.WT')
                                                    <span>({!! isset($headerMksWtTotalArr['total_weight'])
                                                        ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="text-center vcenter">@lang('label.PARCENTAGE')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($markArr))
                                                @foreach ($markArr as $termId => $mark)
                                                    <?php
                                                    $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                                                    ?>
                                                    <tr>
                                                        <td class="vcenter text-center">
                                                            {!! $termList[$termId] ?? null !!}</td>
                                                        <td class="vcenter text-center">
                                                            {!! $squadList[$request->recruit_id] ?? null !!}</td>
                                                        <td class="vcenter text-center">
                                                            {!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                                                        <td class="vcenter text-center">
                                                            {!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                                                        <td class="vcenter text-center">
                                                            {!! $percentage ?? null !!}</td>
                                                    </tr>
                                                @endforeach
                                                <tr class="bg-default">
                                                    <?php
                                                    $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($markArr['weight']) ? $markArr->sum('weight') : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                                                    ?>
                                                    <td class="vcenter text-right" colspan="2">
                                                        <strong>@lang('label.TOTAL')</strong>
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        <strong>{!! isset($mark['mark']) ? Helper::numberFormat($markArr->sum('mark')) : null !!}</strong>
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        <strong>{!! isset($mark['weight']) ? Helper::numberFormat($markArr->sum('weight')) : null !!}</strong>
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        <strong>{!! $totalPercentage ?? null !!}</strong>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="5" class="vcenter">
                                                        @lang('label.RESULT_NOT_AVAILABLE')</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <div class="table-responsive">
                                    <table
                                        class="table table-bordered table-hover table-head-fixer-color"
                                        id="fixTable">
                                        <thead>
                                            <tr class="text-center">
                                                <th colspan="14" class="text-center bold">
                                                    @lang('label.AGGREGATED_PROFILE')</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center vcenter" colspan="2">
                                                    @lang('label.EVENT_TOTAL')</th>

                                                <th class=" vcenter text-center"colspan="2">
                                                    @lang('label.CHARACTER_ASSESSMENT_TOTAL')
                                                </th>
                                                <th class=" vcenter text-center" colspan="8">
                                                    @lang('label.OBSERVATION_MARKS')
                                                </th>

                                                <th class=" vcenter text-center" colspan="2">
                                                    @lang('label.G_TOTAL')
                                                </th>
                                            </tr>
                                            <?php
                                            
                                            //grand total wt and mks range calculation here
                                            $grandTotalMksRange = $grandTotalWtRange = $obsnTotalMksRange = $obsnTotalWtRange = 0;
                                            
                                            $obsnTotalMksRange = (isset($rectOicObservationWtDisInfo['mark']) ? $rectOicObservationWtDisInfo['mark'] : 0) + (isset($siObservationWtDisInfo['mark']) ? $siObservationWtDisInfo['mark'] : 0) + (isset($ciObservationWtDisInfo['mark']) ? $ciObservationWtDisInfo['mark'] : 0);
                                            
                                            $obsnTotalWtRange = (isset($rectOicObservationWtDisInfo['weight']) ? $rectOicObservationWtDisInfo['weight'] : 0) + (isset($siObservationWtDisInfo['weight']) ? $siObservationWtDisInfo['weight'] : 0) + (isset($ciObservationWtDisInfo['weight']) ? $ciObservationWtDisInfo['weight'] : 0);
                                            
                                            $grandTotalMksRange = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (!empty($characterAssessmentTotalMarkRange) ? $characterAssessmentTotalMarkRange : 0) + $obsnTotalMksRange;
                                            
                                            $grandTotalWtRange = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (!empty($characterAssessmentTotalWeightRange) ? $characterAssessmentTotalWeightRange : 0) + $obsnTotalWtRange;
                                            ?>
                                            <tr>
                                                <th class="vcenter text-right" rowspan="2">
                                                    @lang('label.MKS')
                                                    <span>({!! !empty($headerMksWtTotalArr['total_mark'])
                                                        ? Helper::numberFormat($headerMksWtTotalArr['total_mark'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="vcenter text-right" rowspan="2">
                                                    @lang('label.WT')
                                                    <span>({!! isset($headerMksWtTotalArr['total_weight'])
                                                        ? Helper::numberFormat($headerMksWtTotalArr['total_weight'])
                                                        : null !!})</span>
                                                </th>
                                                @if (!empty($characterAssessmentTotalMarkRange))
                                                    <th class="vcenter text-center" rowspan="2">
                                                        @lang('label.MKS')
                                                        <span>({{ !empty($characterAssessmentTotalMarkRange) ? Helper::numberFormat($characterAssessmentTotalMarkRange) : 0 }})</span>
                                                    </th>
                                                @endif
                                                @if (!empty($characterAssessmentTotalWeightRange))
                                                    <th class="vcenter text-center" rowspan="2">
                                                        @lang('label.WT')
                                                        <span>({{ !empty($characterAssessmentTotalWeightRange) ? Helper::numberFormat($characterAssessmentTotalWeightRange) : 0 }})</span>
                                                    </th>
                                                @endif
                                                {{-- obsn list --}}
                                                <th class=" vcenter text-center" colspan="2">
                                                    @lang('label.RECTOIC_OBSN')</th>
                                                <th class=" vcenter text-center" colspan="2">
                                                    @lang('label.SI_OBSN')</th>
                                                <th class=" vcenter text-center" colspan="2">
                                                    @lang('label.CI_OBSN')</th>
                                                <th class=" vcenter text-center" colspan="2">
                                                    @lang('label.TOTAL')</th>

                                                {{-- geand total mks & wt range --}}
                                                <th class="vcenter text-right" rowspan="2">
                                                    @lang('label.MKS')
                                                    <span>({!! !empty($grandTotalMksRange) ? Helper::numberFormat($grandTotalMksRange) : null !!})</span>
                                                </th>
                                                <th class="vcenter text-right" rowspan="2">
                                                    @lang('label.WT')
                                                    <span>({!! !empty($grandTotalWtRange) ? Helper::numberFormat($grandTotalWtRange) : null !!})</span>
                                                </th>
                                                {{-- geand total mks & wt range --}}
                                            </tr>
                                            <tr>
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
                                                    <span>({!! isset($siObservationWtDisInfo['mark'])
                                                        ? Helper::numberFormat($siObservationWtDisInfo['mark'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="vcenter text-right">@lang('label.WT')
                                                    <span>({!! isset($siObservationWtDisInfo['weight'])
                                                        ? Helper::numberFormat($siObservationWtDisInfo['weight'])
                                                        : null !!})</span>
                                                </th>

                                                <th class="vcenter text-right">@lang('label.MKS')
                                                    <span>({!! isset($ciObservationWtDisInfo['mark'])
                                                        ? Helper::numberFormat($ciObservationWtDisInfo['mark'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="vcenter text-right">@lang('label.WT')
                                                    <span>({!! isset($ciObservationWtDisInfo['weight'])
                                                        ? Helper::numberFormat($ciObservationWtDisInfo['weight'])
                                                        : null !!})</span>
                                                </th>
                                                <th class="vcenter text-right">@lang('label.MKS')
                                                    <span>({!! !empty($obsnTotalMksRange) ? Helper::numberFormat($obsnTotalMksRange) : 0 !!})</span>
                                                </th>
                                                <th class="vcenter text-right">@lang('label.WT')
                                                    <span>({!! !empty($obsnTotalWtRange) ? Helper::numberFormat($obsnTotalWtRange) : 0 !!})</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($recruitInfo))
                                                <tr class="bg-default">
                                                    <td class="vcenter text-center">
                                                        {!! !empty($eventMarkingArr['total_mark'])
                                                            ? Helper::numberFormat($eventMarkingArr['total_mark'])
                                                            : null !!}
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        {!! !empty($eventMarkingArr['total_mark'])
                                                            ? Helper::numberFormat($eventMarkingArr['total_weight'])
                                                            : null !!}
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        {!! !empty($CharacterObservationMarkingArr['total_mark'])
                                                            ? Helper::numberFormat($CharacterObservationMarkingArr['total_mark'])
                                                            : null !!}
                                                    </td>
                                                    <td class="vcenter text-center">
                                                        {!! !empty($CharacterObservationMarkingArr['total_weight'])
                                                            ? Helper::numberFormat($CharacterObservationMarkingArr['total_weight'])
                                                            : null !!}
                                                    </td>
                                                    @if (!empty($observationWtDisArr))
                                                        @foreach ($observationWtDisArr as $item)
                                                            @if ($item->observer_id == 1)
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        : null !!}
                                                                </td>
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        : null !!}
                                                                </td>
                                                            @elseif ($item->observer_id == 2)
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        : null !!}
                                                                </td>
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        : null !!}
                                                                </td>
                                                            @elseif ($item->observer_id == 3)
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['mark'])
                                                                        : null !!}
                                                                </td>
                                                                <td class="vcenter text-center">
                                                                    {!! !empty($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        ? Helper::numberFormat($observationData[$recruitInfo->id][$item->observer_id]['weight'])
                                                                        : null !!}
                                                                </td>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    <td>
                                                        {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                                            ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_mark'])
                                                            : null !!}
                                                    </td>
                                                    <td>
                                                        {!! !empty($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                                            ? Helper::numberFormat($observationTotalDataArr[$recruitInfo->id]['total_weight'])
                                                            : null !!}
                                                    </td>
                                                    <td>
                                                        {!! !empty($grandTotal['total_mark'])
                                                            ? Helper::numberFormat($grandTotal['total_mark'])
                                                            : null !!}
                                                    </td>
                                                    <td>
                                                        {!! !empty($grandTotal['total_weight'])
                                                            ? Helper::numberFormat($grandTotal['total_weight'])
                                                            : null !!}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="20" class="vcenter text-center">
                                                        @lang('label.RESULT_NOT_AVAILABLE')</td>
                                                </tr>
                                            @endif

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <script type="text/javascript">
            $(function() {

                $(document).on("change", "#trainingYearId", function() {
                    $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                    $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                    $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                    $('#reportBody').html('');
                    var trainingYearId = $("#trainingYearId").val();
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                    $.ajax({
                        url: "{{ URL::to('recruitProfile/getBatch') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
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
                                $('#batchId').html(
                                    '<option value="0">@lang('label.SELECT_BATCH_OPT')</option>'
                                );
                                $('#reportBody').html('');
                                toastr.error('@lang('label.THERE_IS_NO_ACTIVE_BATCH')', 'Error',
                                    options);
                            }
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                options);
                            App.unblockUI();
                        }
                    }); //ajax
                });
                <?php
if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
    ?>
                $(document).on("change", "#batchId", function() {
                    $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                    $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                    $('#reportBody').html('');
                    var batchId = $("#batchId").val();
                    if (batchId == '0') {
                        $('#reportBody').html('');
                        return false;
                    }
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                    $.ajax({
                        url: "{{ URL::to('recruitProfile/getCenter') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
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
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                options);
                            App.unblockUI();
                        }
                    }); //ajax
                });
                <?php } ?>
                $(document).on("change", "#batchId,#centerId", function() {
                    var batchId = $("#batchId").val();
                    var centerId = $("#centerId").val();
                    $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
                    $('#reportBody').html('');
                    $('.js-source-states').select2();
                    var options = {
                        closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                    };
                    $.ajax({
                        url: "{{ URL::to('recruitProfile/getRecruit') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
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
                            $('#recruitId').html(res.html);
                            $('.js-source-states').select2();
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error',
                                options);
                            App.unblockUI();
                        }
                    }); //ajax
                });
            });
        </script>
    @stop
