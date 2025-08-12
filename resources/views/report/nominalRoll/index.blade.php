@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.NOMINAL_ROLL')
                </div>
                @if ( $targetArr->isNotEmpty())
                    <div class="actions">
                        <?php $oparator = count($_GET) ? '&' : '?'; ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full() . $oparator . 'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full() . $oparator . 'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-info vcenter" href="{!! URL::full() . '&view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            </div>
            <div class="portlet-body">
                <!-- Begin Filter-->
                {!! Form::open(['group' => 'form', 'url' => 'nominalRoll/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger">*</span></label>

                                <div class="col-md-8">
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id') ?? $activeTrainingYearInfo->id??null, [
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
                                    class="text-danger">*</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id') ??  $activeBatch->id??null, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>
{{--
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="termId">@lang('label.TERM'):</label>
                            <div class="col-md-8">
                                {!! Form::select('term_id', $termList, Request::get('term_id'), [
                                    'class' => 'form-control  js-source-states',
                                    'id' => 'termId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('term_id') }}</span>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batteryId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">


                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="squad">@lang('label.SQUAD'):</label>
                            <div class="col-md-8">
                                {!! Form::select('squad_id', $squadList, Request::get('squad_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'squadId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('squad_id') }}</span>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-md-2 col-md-offset-2">
                        <div class="md-checkbox-inline">
                            <div class="md-checkbox">
                                {!! Form::checkbox('show_result', 1, !empty(Request::get('show_result')) ? true : false, [
                                    'class' => 'md-check',
                                    'id' => 'showResult',
                                ]) !!}
                                <label for="showResult">
                                    <span></span>
                                    <span class="check"></span>
                                    <span class="box"></span>@lang('label.SHOW_RESULT')
                                </label>
                            </div>
                        </div>
                    </div> --}}
                    <div class=" col-md-2 col-md-offset-2">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>


                </div>

               
                <!-- End Filter -->

                @if (request()->generate == 'true')

                
                <div class="row">
                        <div class="text-right col-md-4 col-md-offset-8">
                            <label class="control-label" for="sortBy">@lang('label.SORT_BY') :</label>&nbsp;
                            <label class="control-label" for="sortBy">
                                {!! Form::select('sort', $sortByList, Request::get('sort'), ['class' => 'form-control', 'id' => 'sortBy']) !!}
                            </label>
                            <button class="btn green-jungle" id="sortByHref" type="submit">
                                <i class="fa fa-arrow-right"></i> @lang('label.GO')
                            </button>
                        </div>
                </div>
                
                 {!! Form::close() !!}

                    <div id="reportBody">
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearList[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'):
                                {{ !empty(request()->batch_id) ? $batchList[request()->batch_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.TERM'):
                                {{ !empty(request()->term_id) ? $termList[request()->term_id] : __('label.ALL') }}</span> |
                            <span>@lang('label.BATTERY'):
                                {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}</span>
                            |
                            <span>@lang('label.SQUAD'):
                                {{ !empty(request()->squad_id) ? $squadList[request()->squad_id] :__('label.ALL') }}</span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <?php
                                    $rowspan = 0;
                                    if (!empty(Request::get('show_result'))) {
                                        $rowspan = 2;
                                    }
                                    $numCol = 10;
                                    ?>
                                    <tr>
                                        <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SL_NO')
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.RECRUIT_NO')
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.PHOTO')
                                        </th>
                                        <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.NAME')
                                        </th>
                                        @if (!empty(Request::get('batch_id')))
                                        <?php $numCol++; ?>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">
                                            @lang('label.BATCH')</th>
                                        @endif
                                        <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.SQUAD')
                                        <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.BATTERY')
                                        {{-- <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.MOBILE') --}}
                                        </th>
                                        </th>
                                        <th class="vcenter text-center" rowspan="{{ $rowspan }}">@lang('label.TRADE')
                                        </th>
                                        {{-- <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.TRANSFERRED_UNIT') --}}
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.GRAND_TOTAL') (@lang('label.WEIGHT'))
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.SQUAD_POSITION')
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.BATTERY_POSITION')
                                        </th>
                                        <th class="text-center vcenter" rowspan="{{ $rowspan }}">@lang('label.OVERALL_POSITION')
                                        </th>

                                        @if (!empty(Request::get('show_result')))
                                            <th class="text-center vcenter" colspan="{{ $rowspan }}">
                                                @lang('label.WT')</th>
                                        @endif
                                    </tr>
                                    @if (!empty(Request::get('show_result')))
                                        <?php $numCol += 2; ?>
                                        <tr>
                                            <th class="vcenter text-center">@lang('label.TOTAL')</th>
                                            <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                                        </tr>
                                    @endif
                                </thead>

                                <tbody>
                                    @if ($targetArr->isNotEmpty())


                                        <?php
                                        $sl = 0;
                                        $squad = null;
                                        ?>
                                        @foreach ($targetArr as $item)
                                            {{-- <?php
                                            if ($item->squad != $squad){
                                                $squad = $item->squad;

                                                if (!empty($squadList[$item->squad])) {
                                                    $squadme = $squadList[$item->squasquad];
                                                } else {
                                                    $squadme = null;
                                                }
                                                echo '<tr class="bg-grey-steel">  <th colspan="' . $numCol . '" class="text-center">' . $squadme . '</th> </tr>';
                                            }
                                            ?> --}}

                                            <tr>
                                                <td class="vcenter text-center">{!! ++$sl !!}</td>
                                                <td class="vcenter text-center">{!! $item->recruit_no !!}</td>

                                                <td class="vcenter text-center">
                                                    @if (!empty($item->photo))
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $item->photo !!}"
                                                            alt="{!! $item->full_name !!}" />
                                                    @else
                                                        <img width="50" height="60"
                                                            src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                            alt="{!! $item->full_name !!}" />
                                                    @endif
                                                </td>
                                                <td class="vcenter text-left">{!! $item->full_name !!}</td>
                                                @if (!empty(Request::get('batch_id')))
                                                <td class="vcenter text-center">{!! !empty($batchList[$item->batch_id]) ? $batchList[$item->batch_id] : '' !!}</td>
                                                @endif
                                                <td class="vcenter text-center">{!! $squadList[$item->squad_id] ?? '' !!}</td>
                                                <td class="vcenter text-center">{!! $batteryList[$item->battery_id] ?? '' !!}</td>
                                                {{-- <td class="vcenter text-left">{!! $item->mobile_no !!}</td> --}}
                                                <td class="vcenter text-center">{!! !empty($tradeArr[$item->id]) ? $tradeArr[$item->id] : __('label.TRADE_1') !!}</td>
                                                {{-- <td class="vcenter text-center">{!! isset($unitArr[$item->id]) ? $unitArr[$item->id] : "" !!} </td> --}}
                                                <td class="vcenter text-center">{!! Helper::numberFormat($item->total_weight)?? "" !!} </td>
                                                <td class="vcenter text-center">{{  $item->squad_position ??''}}</td>
                                                <td class="vcenter text-center">{{ $item->battery_position ??'' }} </td>
                                                <td class="vcenter text-center">{{ $item->position ??''  }} </td>

                                                @if (!empty(Request::get('show_result')))
                                                    <td class="vcenter text-center">
                                                        <?php
                                                        //calculation grand total mks and wt
                                                        // $gTotalMks = (isset($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0) + (isset($observationInfo->oic_mark) ? $observationInfo->oic_mark : 0);
                                                        $afterCharacterAssmtTotal = (isset($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0) + $instructorTotalWt + (isset($mutualAssessmentInfo->weight) ? $mutualAssessmentInfo->weight : 0);
                                                        $afterBnComdAssmtTotal = $afterCharacterAssmtTotal + (isset($bnComdObservationInfo->bn_comd_weight) ? $bnComdObservationInfo->bn_comd_weight : 0);
                                                        $afterDyComdtAssmtTotal = $afterBnComdAssmtTotal + (isset($dyComdtObservationInfo->dy_comdt_weight) ? $dyComdtObservationInfo->dy_comdt_weight : 0);
                                                        $gTotalWt = $afterDyComdtAssmtTotal + (isset($comdtObservationInfo->comdt_weight) ? $comdtObservationInfo->comdt_weight : 0);
                                                        ?>

                                                        {!! !empty($gTotalWt) ? Helper::numberFormat($gTotalWt) : '' !!}
                                                    </td>
                                                    <td class="vcenter text-center">

                                                        {!! !empty($finalArr[$item->id]['total_weight'])
                                                            ? Helper::numberFormat($finalArr[$item->id]['total_weight'])
                                                            : '--' !!}

                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        <!-- end foreach tergetArr -->
                                    @else
                                        <tr>
                                            <td colspan="{{ $numCol }}" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                        </tr>
                                    @endif
                                    <!-- end check recruitArr -->
                                </tbody>
                            </table>
                        </div>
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
                $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
                $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('nominalRoll/getBatch') }}",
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

            // $(document).on("change", "#batchId", function() {
            //     var batchId = $("#batchId").val();;
            //     $('#termId').html('<option value="0">@lang('label.SELECT_TERM_OPT')</option>');
            //     $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
            //     $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
            //     $('#reportBody').html('');
            //     $('#showRecruit').html('');
            //     $('#reportBody').html('');
            //     $('.js-source-states').select2();
            //     var options = {
            //         closeButton: true,
            //         debug: false,
            //         positionClass: "toast-bottom-right",
            //         onclick: null
            //     };
            //     $.ajax({
            //         url: "{{ URL::to('nominalRoll/getTerm') }}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,

            //         },
            //         beforeSend: function() {
            //             App.blockUI({
            //                 boxed: true
            //             });
            //         },
            //         success: function(res) {
            //             $('#termId').html(res.html);
            //             $('.js-source-states').select2();
            //             App.unblockUI();
            //         },
            //         error: function(jqXhr, ajaxOptions, thrownError) {
            //             toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
            //             App.unblockUI();
            //         }
            //     }); //ajax
            // });
            $(document).on("change", "#termId,#batteryId", function() {

                var batchId = $("#batchId").val();
                var termId = $("#termId").val();
                var batteryId = $("#batteryId").val();
                $('#showRecruit').html('');
                $('#reportBody').html('');
                $('#squad').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                if (batchId != '0' && termId != '0') {
                    $.ajax({
                        url: "{{ URL::to('nominalRoll/getSquad') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            batch_id: batchId,
                            term_id: termId,
                            battery_id: batteryId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            $('#squadId').html(res.html);
                            $('.js-source-states').select2();
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                            App.unblockUI();
                        }
                    }); //ajax
                } //if
            });

            //get battery
            $(document).on("change", "#batchId", function() {
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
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
                    url: "{{ URL::to('nominalRoll/getBattery') }}",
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

                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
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

        });
    </script>
@stop
