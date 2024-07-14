@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.COURSE_RESULT')
                </div>
                @if (!empty($targetArr))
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
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'courseResult/filter', 'class' => 'form-horizontal']) !!}

                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-3">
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
                            <div  class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label col-md-4" for="companyId">@lang('label.COMPANY') : </label>
                                  <div class="col-md-8">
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
                            <span>@lang('label.COMPANY'): {{ !empty(request()->company_id)? $companyList[request()->company_id] : __('label.ALL')}}</span>  

                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <?php
                                    $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0);
                                    $gTotalWt = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + (isset($totalAllInstrAssessmentWt) ? $totalAllInstrAssessmentWt : 0) + (isset($totalMutualAssessmentWt) ? $totalMutualAssessmentWt : 0) + (isset($totalObsnWeight) ? $totalObsnWeight : 0);
                                    ?>
                                    <tr>
                                        <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.CHEST_NO')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="2">@lang('label.NAME')</th>
                                        <th class=" vcenter" rowspan="2">@lang('label.COMPANY')</th>
                                        <th class="text-center vcenter" rowspan="2">@lang('label.TRADE')</th>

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
                                        <th class="vcenter text-center" rowspan="2">@lang('label.POSITION')</th>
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
                                    @if (!empty($targetArr))
                                        <?php $sl = 0; ?>
                                        @foreach ($targetArr as $target)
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
                                                <td class="vcenter text-center">{!! $companyList [$target['company_id'] ]!!}</td>
                                                <td class="vcenter text-center" >{!!  !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['achieved_event_mark']) ? Helper::numberFormat($target['achieved_event_mark']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['achieved_event_wt']) ? Helper::numberFormat($target['achieved_event_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['all_instr_wt']) ? Helper::numberFormat($target['all_instr_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['mutual_assmt_wt']) ? Helper::numberFormat($target['mutual_assmt_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['bn_comd_wt']) ? Helper::numberFormat($target['bn_comd_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['dy_comdt_weight']) ? Helper::numberFormat($target['dy_comdt_weight']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['comdt_wt']) ? Helper::numberFormat($target['comdt_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['addl_wt']) ? Helper::numberFormat($target['addl_wt']) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target['total_weight']) ? Helper::numberFormat($target['total_weight']) : '--' !!}</td>
                                                <td class="vcenter text-center"> {!! isset($target['position']) ? $target['position'] : 0 !!}</td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach targetArr -->
                                    @else
                                        <tr>
                                            <td colspan="20" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
            $("#fixTable").tableHeadFixer();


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
                    url: "{{ URL::to('courseResult/getBatch') }}",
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
           
            $(document).on("change", "#batchId", function() {

                $('#reportBody').html('');
                $('#companyId').html('<option value="0">@lang('label.SELECT_COMPANY_OPT')</option>');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('courseResult/getCompany') }}",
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
