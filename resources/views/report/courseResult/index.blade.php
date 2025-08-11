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
                                    {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id') ?? $activeTrainingYearInfo->id ?? null, [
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
                                    {!! Form::select('batch_id', $batchList, Request::get('batch_id') ?? $activeBatch->id ?? null, [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'batchId',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY') : </label>
                                <div class="col-md-8">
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
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>

                                    <tr>
                                        <th class="vcenter" rowspan="3">@lang('label.SL_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.PHOTO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.ARMY_NO')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.RECRUIT_NO')</th>
                                        <th class=" vcenter" rowspan="3">@lang('label.NAME')</th>
                                        <th class=" vcenter" rowspan="3">@lang('label.BATTERY')</th>
                                        <th class="text-center vcenter" rowspan="3">@lang('label.TRADE')</th>
                                        <th class="text-center vcenter" colspan="2" rowspan="2">@lang('label.EVENT_TOTAL') </th>
                                        <th class=" vcenter text-center" colspan="2" rowspan="2">  @lang('label.CHARACTER_ASSESSMENT') @lang('label.TOTAL')  </th>
                                        <th class=" vcenter text-center" colspan="8">@lang('label.OBSERVATION_MARKS')</th>
                                        <th class=" vcenter text-center" colspan="2" rowspan="2">@lang('label.GRAND_TOTAL') </th>
                                        <th class="vcenter text-center" rowspan="3">@lang('label.POSITION')</th>
                                    </tr>

                                    <tr>
                                        @foreach ($observerList as $observer )
                                        <th class=" vcenter text-center" colspan="2">{{ $observer }}</th>
                                        @endforeach
                                         <th class=" vcenter text-center" colspan="2">@lang('label.TOTAL')</th>
                                       
                                     </tr>
                                

                                    <tr>
                                        <th class="vcenter text-right">@lang('label.MKS')<span>({{ Helper::numberFormat($eventMarkWtTotal->event_mark_total ?? 0 )}})</span></th>
                                        <th class="vcenter text-right">@lang('label.WT')<span>({{ Helper::numberFormat($eventMarkWtTotal->event_weight_total ?? 0) }})</span> </th>                    
                                        <th class="vcenter text-center">@lang('label.MKS')<span>({{ Helper::numberFormat($characterAssessmentMarkWtTotal->total_mark ?? 0) }})</span> </th>
                                        <th class="vcenter text-center">@lang('label.WT') <span>({{ Helper::numberFormat($characterAssessmentMarkWtTotal->total_weight ?? 0) }})</span> </th>
                                
                                        {{-- Obsn mks and wt range --}}
                                      
                                        @foreach ($observerList as $key=>$observer)
                                         <th class="vcenter text-right">@lang('label.MKS') <span>({!! isset($observationWtDisArr[$key]['mark'])  ? Helper::numberFormat($observationWtDisArr[$key]['mark'])   : null !!})</span> </th>
                                         <th class="vcenter text-right">@lang('label.WT')  <span>({!! isset($observationWtDisArr[$key]['weight']) ? Helper::numberFormat($observationWtDisArr[$key]['weight']): null !!})</span>  </th>
                         
                                        @endforeach
                             
                                        <th class="vcenter text-right">@lang('label.MKS') <span>({!! $observationWtDisArr->isNotEmpty()? Helper::numberFormat($observationWtDisArr->sum('mark')) : 0 !!})</span></th>
                                        <th class="vcenter text-right">@lang('label.WT')   <span>({!! $observationWtDisArr->isNotEmpty() ? Helper::numberFormat($observationWtDisArr->sum('weight')) : 0 !!})</span> </th>

                                        {{-- geand total mks & wt range --}}

                                        @php
                                            $grandTotalMark= ($eventMarkWtTotal->event_mark_total ?? 0 ) + ($characterAssessmentMarkWtTotal->total_mark ?? 0 )+ ($observationWtDisArr->sum('mark')??0 );
                                            $grandTotalWeight = ( $eventMarkWtTotal->event_weight_total ?? 0 )+ ($characterAssessmentMarkWtTotal->total_weight ?? 0 )+ ($observationWtDisArr->sum('weight')?? 0 );
                                        @endphp
                                        <th class="vcenter text-right">@lang('label.MKS') <span>({!! !empty($grandTotalMark) ? Helper::numberFormat($grandTotalMark) : null !!})</span> </th>
                                        <th class="vcenter text-right">@lang('label.WT') <span>({!! !empty($grandTotalWeight) ? Helper::numberFormat($grandTotalWeight) : null !!})</span> </th>
                                        {{-- geand total mks & wt range --}}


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
                                                <td class="vcenter">{!! $target['full_name'] !!}</td>
                                                <td class="vcenter text-center">{!! $batteryList[$target['battery_id']] !!}</td>
                                                <td class="vcenter text-center">{!! !empty($target['trade']) ? $target['trade'] : __('label.NOT_ASSIGNED_YET') !!}</td>
                                                <td class="vcenter text-right">{!! isset($target->event_total_mark) ? Helper::numberFormat($target->event_total_mark) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target->event_total_weight) ? Helper::numberFormat($target->event_total_weight) : '--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target->character_assessment_total_mark) ? Helper::numberFormat($target->character_assessment_total_mark) : '--'!!}</td>
                                                <td class="vcenter text-right">{!! isset($target->character_assessment_total_weight)? Helper::numberFormat($target->character_assessment_total_weight) : '--' !!}</td>
                                                 
                                                 @foreach ($observerList as $key=>$observer)
                                                 <td class="vcenter text-right">{{ isset($observationMarkData->where('recruit_id',$target->id)->where('observer_id',$key)->first()->mark) ? Helper::numberFormat($observationMarkData->where('recruit_id',$target->id)->where('observer_id',$key)->first()->mark) : '--' }} </td>
                                                 <td class="vcenter text-right">  {{ isset($observationMarkData->where('recruit_id',$target->id)->where('observer_id',$key)->first()->weight) ? Helper::numberFormat($observationMarkData->where('recruit_id',$target->id)->where('observer_id',$key)->first()->weight) : '--' }}   </td>
                                                 @endforeach

                                                {{-- total obsn mark & wt --}}
                                                <td class="vcenter text-right">{!! isset($target->observation_total_mark) ? Helper::numberFormat($target->observation_total_mark)  :'--' !!}</td>
                                                <td class="vcenter text-right">{!! isset($target->observation_total_weight)  ? Helper::numberFormat($target->observation_total_weight) : '--' !!}</td>
                                                {{-- end total obsn mark & wt --}}

                                                {{-- grand total mark & wt --}}
                                                <td class="vcenter text-right">{!! isset($target->grand_total_mark) ? Helper::numberFormat($target->grand_total_mark) : 0 !!}</td>
                                                <td class="vcenter text-right"> <span class="tooltips" title="{!! isset($target->grand_total_weight) ? $target->grand_total_weight : 0 !!}"> {!! isset($target->grand_total_weight)? Helper::numberFormat($target->grand_total_weight) : 0 !!}  </span> </td>
                                                {{-- end grand total mark & wt --}}

                                                {{-- position --}}
                                                <td class="vcenter text-center">{!! isset($target['position']) ? $target['position'] : 0 !!}</td>
                                            </tr>
                                        @endforeach
                                        <!-- end foreach targetArr -->
                                    @else
                                        <tr>
                                            <td colspan="28" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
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
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('courseResult/getBattery') }}",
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
                                '<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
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
