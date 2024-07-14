@extends('layouts.default.master')

@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.MARKS_WT_DISTRIBUTION')
                </div>
                @if (!empty($targetArr))
                    <div class="actions">
                        <?php
                        $oparator = count($_GET) ? '&' : '?';
                        ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        {{-- <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a> --}}
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">

                <div id="filterOpt">
                    <!-- Begin Filter-->
                    {!! Form::open(['group' => 'form', 'url' => 'markWtDistr/filter', 'class' => 'form-horizontal']) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                            class="text-danger">*</span></label>
                                    <div class="col-md-8">
                                        {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                            'class' => 'form-control js-source-states',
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

                            <div class="text-center col-md-4">
                                <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                                    <i class="fa fa-search"></i> @lang('label.GENERATE')
                                </button>
                            </div>


                        </div>

                    </div>
                    {!! Form::close() !!}
                    <!-- End Filter -->
                </div>
                @if ($request->generate == 'true')
                    <h5 class="wt-bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[$request->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[$request->batch_id] }}</span>
                    </h5>
                    <div class="sample webkit-scrollbar" style="max-height: 550px;">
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
                                @if (!empty($targetArr))
                                    @foreach ($targetArr as $moduleId => $moduleArr)
                                        @foreach ($moduleArr as $subjectId => $subjectArr)
                                            <td class="vcenter text-left" rowspan="{!! $totalRowsapnCount[$subjectId] !!}">
                                                {{ !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : '' }} </td>
                                            @foreach ($subjectArr as $eventId => $eventArr)
                                                @if (is_array($eventArr))
                                                    <?php $i = 0; ?>
                                                    <td class="vcenter" rowspan="{!! count($eventArr) !!}">
                                                        {!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}
                                                    </td>
                                                    @foreach ($eventArr as $particularId => $particular)
                                                        <?php
                                                        if ($i < 0) {
                                                            echo '<tr>';
                                                        }
                                                        ?>
                                                        <td>{!! $particular !!}</td>
                                                        <td class="text-right">{!! Helper::numberformat($markWtList[$moduleId][$subjectId][$eventId][$particularId]['mark']) !!}</td>
                                                        <td class="text-right">{!! Helper::numberformat($markWtList[$moduleId][$subjectId][$eventId][$particularId]['weight']) !!}</td>
                                                        </tr>
                                                        <?php
                                                        $i++;
                                                        ?>
                                                    @endforeach
                                                    </tr>
                                                    <tr class="bg-default">
                                                        <td colspan="2">@lang('label.TOTAL')</td>
                                                        <td class="text-right">
                                                            {!! !empty($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                                                ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_mark'])
                                                                : '' !!}
                                                        </td>
                                                        <td class="text-right">{!! $totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight']
                                                            ? Helper::numberformat($totalParMksWtArr[$moduleId][$subjectId][$eventId]['total_weight'])
                                                            : '' !!}
                                                        </td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td class="vcenter">{!! $eventList[$eventId] ?? null !!}</td>
                                                        <td class="vcenter text-center"></td>
                                                        <td class="text-right">{!! $markWtList[$moduleId][$subjectId][$eventId]['mark'] ?? null !!}</td>
                                                        <td class="text-right">{!! $markWtList[$moduleId][$subjectId][$eventId]['weight'] ?? null !!}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            <tr class="bg-default">
                                                <td colspan="3" class="wt-bold text-left">@lang('label.TOTAL')</td>
                                                <td class="wt-bold text-right">
                                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) ? Helper::numberformat($subMksWtArr[$moduleId][$subjectId]['total_sub_mks']) : '' }}
                                                </td>
                                                <td class="wt-bold text-right">
                                                    {{ !empty($subMksWtArr[$moduleId][$subjectId]['total_sub_wt']) ? $subMksWtArr[$moduleId][$subjectId]['total_sub_wt'] : '' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @endif

                                <!-- end check recruitArr -->
                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.EVENT_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($totalParMksWtArr['event_grand_mark']) }}</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($totalParMksWtArr['event_grand_wt']) }}</td>
                                </tr>
                                {{-- Morshed start --}}
                                {{-- Character Assessment --}}
                                <tr>
                                    <td class="vcenter" rowspan="10">@lang('label.CHARACTER_ASSESSMENT')</td>
                                </tr>
                                @if (!empty($instructorNameAndWt))
                                    @foreach ($instructorNameAndWt as $insId => $info)
                                        <tr>
                                            <td colspan="2" class="vcenter">{{ $info['name'] ?? '' }}</td>
                                            <td class="vcenter text-right">0.00</td>
                                            <td class="vcenter text-right">{{ $info['weight'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                                {{-- mutual assesment --}}

                                <tr class="bg-default">
                                    <td colspan="3">@lang('label.MUTUAL_ASSESSMENT')</td>
                                    <td class="wt-bold text-right">0.00</td>
                                    <td class="wt-bold text-right">{!! isset($totalMutualAssessmentWt) ? Helper::numberFormat($totalMutualAssessmentWt) : 0 !!}
                                    </td>
                                </tr>
                                {{-- Obsn Mks --}}
                                <tr>
                                    <td rowspan="4" class="vcenter text-center wt-bold">@lang('label.OBSN_MKS')</td>
                                </tr>
                                <tr>
                                    <td colspan="2">@lang('label.BN_COMD_OBSN')</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalBnComdWt) : 0 !!}</td>
                                </tr>

                                <tr>
                                    <td colspan="2">@lang('label.DY_COMDT_OBSN')</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalDyComdtWt) : 0 !!}</td>
                                </tr>
                                <tr>
                                    <td colspan="2">@lang('label.COMDT_OBSN')</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">{!! isset($totalBnComdWt) ? Helper::numberFormat($totalComdtWt) : 0 !!}</td>
                                </tr>
                                {{-- Morshed end --}}

                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.GRAND_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($totalParMksWtArr['grand_total_mark']) }}</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($totalParMksWtArr['grand_total_wt']) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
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
                    url: "{{ URL::to('markWtDistr/getBatch') }}",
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
            <?php if (in_array(Auth::user()->group_id, ['1', '2'])) { ?>
            $(document).on("change", "#batchId", function() {
                $('#centerId').html('<option value="0">@lang('label.SELECT_CENTER_OPT')</option>');
                var batchId = $("#batchId").val();
                if (batchId == '0') {
                    return false;
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('markWtDistr/getCenter') }}",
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
                        $('#centerId').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                }); //ajax
            });
            <?php } ?>
        });
    </script>
@stop
