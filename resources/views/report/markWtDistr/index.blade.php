@extends('layouts.default.master')

@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.MARKS_WT_DISTRIBUTION')
                </div>
                @if ($combinedData->isNotEmpty())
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
                                        {!! Form::select(
                                            'training_year_id',
                                            $trainingYearList,
                                            Request::get('training_year_id') ?? $activeTrainingYearInfo->id ??null,
                                            [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'trainingYearId',
                                            ],
                                        ) !!}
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
                                        {!! Form::select('batch_id', $batchList, Request::get('batch_id') ?? $activeBatch->id??null, [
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
                @if (request()->generate == 'true')
                    <h5 class="wt-bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span>
                    </h5>
                    <div class="sample webkit-scrollbar" style="max-height: 550px;" id='content'>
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
                                            $subjectPrint = false;
                                        @endphp
                                        @foreach ($subjectArr as $eventId => $eventArr)
                                            @if (!is_array($eventArr))
                                                @foreach ($eventArr as $particularId => $particular)
                                                    <tr>


                                                        @if ($loop->parent->first && !$subjectPrint)
                                                            <td class="vcenter"
                                                                rowspan="{{ $subjectRowSpanCount[$subjectId] }}">
                                                                {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                                            </td>

                                                            @php
                                                                $subjectPrint = true;
                                                            @endphp
                                                        @endif


                                                        @if ($loop->first)
                                                            <td class="vcenter"
                                                                rowspan="{{ $eventRowSpanCount[$eventId] }}">
                                                                {!! !empty($eventList[$eventId]) ? $eventList[$eventId] : null !!}
                                                            </td>
                                                        @endif
                                                        <td>{!! $particular['name'] !!}</td>
                                                        <td class="text-right">{!! Helper::numberformat($particular['mark']) ?? null !!}</td>
                                                        <td class="text-right">{!! Helper::numberformat($particular['weight']) ?? null !!}</td>

                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>


                                                    @if ($loop->first && !$subjectPrint)
                                                        <td class="vcenter"
                                                            rowspan="{{ $subjectRowSpanCount[$subjectId] }}">
                                                            {!! !empty($subjectList[$subjectId]) ? $subjectList[$subjectId] : null !!}
                                                        </td>
                                                        @php
                                                            $subjectPrint = true;
                                                        @endphp
                                                    @endif

                                                    <td class="vcenter" colspan="2">{!! $eventList[$eventId] ?? null !!}</td>
                                                    <td class="text-right">{!! Helper::numberformat($eventArr['mark']) ?? null !!}</td>
                                                    <td class="text-right">{!! Helper::numberformat($eventArr['weight']) ?? null !!}</td>
                                                </tr>
                                            @endif
                                        @endforeach

                                        <tr class="bg-default">
                                            <td colspan="3" class="wt-bold text-left">@lang('label.TOTAL')</td>
                                            <td class="wt-bold text-right">
                                                {{ !empty($subjectTotalMarkArray[$subjectId]) ? Helper::numberformat($subjectTotalMarkArray[$subjectId]) : '' }}
                                            </td>
                                            <td class="wt-bold text-right">
                                                {{ !empty($subjectTotalWtArray[$subjectId]) ? Helper::numberformat($subjectTotalWtArray[$subjectId]) : '' }}
                                            </td>
                                        </tr>
                                    @endforeach

                                @endif

                                <!-- end check recruitArr -->
                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.EVENT_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($subjectTotalMarkArray->sum()) }}</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($subjectTotalWtArray->sum()) }}</td>
                                </tr>

                                @foreach ($characterAssessmentWtDistrData as $characterAssmtId => $value)
                                    <tr>
                                        @if ($loop->first)
                                            <td class="vcenter" rowspan="{{ $characterAssessmentWtDistrData->count() }}">
                                                @lang('label.CHARACTER_ASSESSMENT')
                                            </td>
                                        @endif

                                        <td colspan="2">{{ $characterAssessmentParameterList[$characterAssmtId] }}</td>
                                        <td class="text-right">{{ Helper::numberformat($value['mark']) ?? null }}</td>
                                        <td class="text-right">{{ Helper::numberformat($value['weight']) ?? null }}</td>

                                    </tr>
                                @endforeach
                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.CHARACTER_ASSESSMENT_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($characterAssessmentWtDistrData->sum('mark')) }}</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($characterAssessmentWtDistrData->sum('weight')) }}</td>
                                </tr>


                                @foreach ($observationWtDistrData as $observerId => $value)
                                    <tr>
                                        @if ($loop->first)
                                            <td class="vcenter" rowspan="{{ $observationWtDistrData->count() }}">
                                                @lang('label.CHARACTER_ASSESSMENT')
                                            </td>
                                        @endif

                                        <td colspan="2">{{ $observerList[$observerId] }}</td>
                                        <td class="text-right">{{ Helper::numberformat($value['mark']) }}</td>
                                        <td class="text-right">{{ Helper::numberformat($value['weight']) }}</td>

                                    </tr>
                                @endforeach
                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.OBSERVATION_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($observationWtDistrData->sum('mark')) }}</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($observationWtDistrData->sum('weight')) }}</td>
                                </tr>

                                <tr class="bg-default">
                                    <td colspan="3" class="text-right wt-bold">@lang('label.GRAND_TOTAL')</td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($subjectTotalMarkArray->sum() + $characterAssessmentWtDistrData->sum('mark') + $observationWtDistrData->sum('mark')) }}
                                    </td>
                                    <td class="wt-bold text-right">
                                        {{ Helper::numberformat($subjectTotalWtArray->sum() + $characterAssessmentWtDistrData->sum('weight') + $observationWtDistrData->sum('weight')) }}
                                    </td>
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

                $('#content').html('');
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
        });
    </script>
@stop
