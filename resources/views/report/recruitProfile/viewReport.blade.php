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
                        <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full() . $oparator . 'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <div class="row">
                    <div id="reportBody">

                        @if (!empty($recruitInfo))
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-head-fixer-color">
                                            <thead>
                                                <tr class="text-center">
                                                    <th colspan="6" class="text-center bold">@lang('label.PERSONAL_PROFILE')</th>
                                                </tr>
                                                <tr class="text-center">
                                                    <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                                    <th class="text-center vcenter">@lang('label.CHEST_NO')</th>
                                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                                    <th class="text-center vcenter">@lang('label.NAME')</th>
                                                    <th class="text-center vcenter">@lang('label.ARMS_SERVICES')</th>
                                                    {{-- <th class="text-center vcenter">@lang('label.RECRUIT_TRADE')</th> --}}
                                                    <th class="text-center vcenter">@lang('label.TRADE')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center vcenter">
                                                        <?php if (!empty($recruitInfo->photo)) { ?>
                                                        <img width="60" height="60"
                                                            src="{{ URL::to('/') }}/public/uploads/recruit/{{ $recruitInfo->photo }}"
                                                            alt="{{ $recruitInfo->full_name }}" />
                                                        <?php } else { ?>
                                                        <img width="60" height="60"
                                                            src="{{ URL::to('/') }}/public/img/unknown.png"
                                                            alt="{{ $recruitInfo->full_name }}" />
                                                        <?php } ?>
                                                    </td>
                                                    <td class="text-center vcenter">{{ $recruitInfo->army_no }}</td>
                                                    <td class="text-center vcenter">{{ $recruitInfo->recruit_no }}</td>
                                                    <td class="text-center vcenter">{{ $recruitInfo->full_name }}</td>
                                                    <td class="text-center vcenter">{{ $recruitInfo->arms_service_code }}
                                                    </td>
                                                    {{-- <td class="vcenter text-center">{!! !empty($tradeArr[$recruitInfo->recruit_trade]) ? $tradeArr[$recruitInfo->recruit_trade] : '' !!} </td> --}}
                                                    <td class="text-center vcenter">{!! !empty($allotedTradeArr[$recruitInfo->trade_id])
                                                        ? $allotedTradeArr[$recruitInfo->trade_id]
                                                        : __('label.NOT_ASSIGNED_TRADE') !!}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-head-fixer-color">
                                            <thead>
                                                <tr class="text-center">
                                                    <th colspan="5" class="text-center bold">@lang('label.COURSE_RESULT')
                                                        (@lang('label.TERM_WISE'))</th>
                                                </tr>
                                                <tr class="text-center">
                                                    <th class="text-center vcenter">@lang('label.TERM')</th>
                                                    <th class="text-center vcenter">@lang('label.PLATOON')</th>
                                                    <th class="text-center vcenter">@lang('label.MKS')
                                                        <span>({!! isset($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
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
                                                @if (!empty($markList))
                                                    @foreach ($markList as $termId => $mark)
                                                        <?php
                                                        $percentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($mark['weight']) ? $mark['weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                                                        ?>
                                                        <tr>
                                                            <td class="vcenter text-center">{!! $termList[$termId] ?? null !!}</td>
                                                            <td class="vcenter text-center">{!! $platoonList[$request->recruit_id] ?? null !!}</td>
                                                            <td class="vcenter text-center">{!! isset($mark['mark']) ? Helper::numberFormat($mark['mark']) : null !!}</td>
                                                            <td class="vcenter text-center">{!! isset($mark['weight']) ? Helper::numberFormat($mark['weight']) : null !!}</td>
                                                            <td class="vcenter text-center">{!! $percentage ?? null !!}</td>
                                                        </tr>
                                                    @endforeach
                                                    <tr class="bg-default">
                                                        <?php
                                                        $totalPercentage = Helper::numberFormat($headerMksWtTotalArr['total_weight'] == 0.0 ? null : ((isset($totalMark['total_weight']) ? $totalMark['total_weight'] : 0) * 100) / $headerMksWtTotalArr['total_weight']);
                                                        ?>
                                                        <td class="vcenter text-right" colspan="2">
                                                            <strong>@lang('label.TOTAL')</strong>
                                                        </td>
                                                        <td class="vcenter text-center">
                                                            <strong>{!! isset($totalMark['total_mark']) ? Helper::numberFormat($totalMark['total_mark']) : null !!}</strong>
                                                        </td>
                                                        <td class="vcenter text-center">
                                                            <strong>{!! isset($totalMark['total_weight']) ? Helper::numberFormat($totalMark['total_weight']) : null !!}</strong>
                                                        </td>
                                                        <td class="vcenter text-center">
                                                            <strong>{!! $totalPercentage ?? null !!}</strong>
                                                        </td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="5" class="vcenter">@lang('label.RESULT_NOT_AVAILABLE')</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-head-fixer-color"
                                            id="fixTable">
                                            <thead>
                                                <?php
                                                $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($totalObsnMark) ? $totalObsnMark : 0);
                                                $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) + (isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
                                                ?>
                                                <tr class="text-center">
                                                    <th colspan="9" class="text-center bold">@lang('label.AGGREGATED_PROFILE')</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center vcenter" colspan="2">@lang('label.EVENT_TOTAL')</th>

                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.ALL_INSTR_ASSESSMENT')
                                                        <span>
                                                            ({!! Helper::numberFormat($totalAllInstrAssessmentWt) ?? null !!})
                                                        </span>
                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.MUTUAL_ASSESSMENT')
                                                        <span>
                                                            ({!! Helper::numberFormat($totalMutualAssessmentWt) ?? null !!})
                                                        </span>
                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.BN_COMD_OBSN')
                                                        <span>
                                                            ({!! Helper::numberFormat($totalBnComdWt) ?? null !!})
                                                        </span>
                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.DY_COMDT_OBSN')
                                                        <span>
                                                            ({!! Helper::numberFormat($totalDyComdtWt) ?? null !!})
                                                        </span>
                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.COMDT_OBSN')
                                                        <span>
                                                            ({!! Helper::numberFormat($totalComdtWt) ?? null !!})
                                                        </span>
                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.ADDL_WT')

                                                    </th>
                                                    <th class=" vcenter text-center" rowspan="2">@lang('label.G_TOTAL')
                                                        <span>({!! isset($gTotalWt) ? Helper::numberFormat($gTotalWt) : null !!})</span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th class="vcenter text-right">@lang('label.MKS')
                                                        <span>({!! !empty($headerMksWtTotalArr['total_mark']) ? Helper::numberFormat($headerMksWtTotalArr['total_mark']) : null !!})</span>
                                                    </th>
                                                    <th class="vcenter text-right">@lang('label.WT')
                                                        <span>({!! $headerMksWtTotalArr['total_weight'] ?? null !!})</span>
                                                    </th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($markData))
                                                    <tr class="bg-default">
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['achieved_event_mark']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['achieved_event_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['all_instr_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['mutual_assmt_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['bn_comd_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['dy_comdt_weight']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['comdt_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['addl_wt']) !!}</td>
                                                        <td class="vcenter text-center">{!! Helper::numberFormat($markData['total_weight']) !!}</td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="20" class="vcenter text-center">@lang('label.RESULT_NOT_AVAILABLE')</td>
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
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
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
                            $('#recruitId').html(res.html);
                            $('.js-source-states').select2();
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
