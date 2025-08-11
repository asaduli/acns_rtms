@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.STATE_WISE_DETAILS')
                </div>
                <div class="actions">
                    <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! url()->full() . '&view=print' !!}">
                        <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                    </a>
                    {{-- <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                        <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                    </a> --}}
                </div>
            </div>
            <div class="portlet-body">

                {!! Form::open(['group' => 'form', 'url' => 'paradeStateReport/filter', 'class' => 'form-horizontal']) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, request('training_year_id') ?? $trainingYears->where('status', '1')->first()?->id , [
                                        'class' => 'form-control js-source-states',
                                        'id' => 'trainingYearId',
                                    ]) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, request('batch_id') ?? $batches->where('status', '1')->first()?->id, [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'batchId',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batteryIds">@lang('label.BATTERY') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('battery_ids[]', $batteryList, request('battery_ids'), [
                                        'class' => 'mt-multiselect btn btn-default',
                                        'id' => 'batteryIds',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                </span>
                                <span class="text-danger">{{ $errors->first('battery_ids') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    {{-- <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="squadIds">@lang('label.SQUAD') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('squad_ids[]', $squadList, null, [
                                        'class' => 'mt-multiselect btn btn-default',
                                        'id' => 'squadIds',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                </span>
                            </div>
                            <div>
                                <span class="text-danger">{{ $errors->first('squad_ids') }}</span>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="dateOfState">@lang('label.DATE_OF_STATE') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker" data-date-end-date="{!! date('Y-m-d') !!}" style="z-index: 999 !important;">
                                    {!! Form::text(
                                        'date_of_state',
                                        request('date_of_state'),
                                        ['id' => 'dateOfState', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => ''],
                                        ) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="dateOfState">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('date_of_state') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="absentIds">@lang('label.PARAMETERS') :</label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('absent_ids[]', $absentList ?? [], request('absent_ids'), [
                                        'class' => 'mt-multiselect btn btn-default',
                                        'id' => 'absentIds',
                                        'multiple',
                                        'data-width' => '100%',
                                    ]) !!}
                                </span>
                                <span class="text-danger">{{ $errors->first('absent_ids') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="isDetail">@lang('label.DETAIL_REPORT') :</label>
                            <div class="control-label col-md-8">
                                {!! Form::checkbox('is_detail', null, request('is_detail'), ['id' => 'isDetail', 'class' => 'col-md-1 m-0', 'tabindex'=>'1']) !!}
                                {{-- <span class="text-danger">{{ $errors->first('is_details') }}</span> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
                {!! Form::close() !!}

                <div class="row">
                    <div id="reportBody">
                        @if (request('generate') == 'true')
                            <div class="col-md-12">
                                @if($targetArr->isNotEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter">@lang('label.BATTERY')</th>
                                                    <th class="vcenter text-center">@lang('label.TOTAL_RECRUIT')</th>
                                                    {{-- @dump($targetArr) --}}
                                                    @foreach ($targetArr->first()['info'] as $item)
                                                        <th class="vcenter text-center">{{ $item['parade_state_name'] }}</th>
                                                    @endforeach
                                                    <th class="vcenter text-center">@lang('label.TOTAL_ABSENT')</th>
                                                    <th class="vcenter text-center">@lang('label.TOTAL_PRESENT')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($targetArr as $target)
                                                    <tr>
                                                        <td> {{ $target['battery_name'] }} </td>
                                                        <td class="text-center"> {{ $target['recruit_count'] }} </td>
                                                        @foreach ($target['info'] as $data)
                                                            <td class="text-center"> {{ $data['recruits']->count() }} </td>
                                                        @endforeach

                                                        <td class="text-center"> {{ $target['info']->pluck('recruits')->collapse()->count() }} </td>
                                                        <td class="text-center"> {{ $target['recruit_count'] - $target['info']->pluck('recruits')->collapse()->count() }} </td>
                                                    </tr>
                                                @endforeach
                                                <tr>
                                                    <td>@lang('label.TOTAL')</td>
                                                    <td class="text-center"> {{ $targetArr->pluck('recruit_count')->sum() }} </td>
                                                    @foreach ($targetArr->pluck('info')->collapse()->groupBy('parade_state_name') as $target)
                                                            <td class="text-center"> {{ $target->pluck('recruits')->collapse()->count() }}</td>
                                                    @endforeach
                                                    <td class="text-center"> {{ $targetArr->pluck('info')->collapse()->pluck('recruits')->collapse()->count() }} </td>
                                                    <td class="text-center"> {{ $targetArr->sum('recruit_count') - $targetArr->pluck('info')->collapse()->pluck('recruits')->collapse()->count() }} </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    @if (request('is_detail'))
                                        <h5 class="bg-primary p-5 text-center">@lang('label.DETAIL_REPORT')</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">@lang('label.RECRUIT_NO')</th>
                                                        <th class="text-center">@lang('label.PHOTO')</th>
                                                        <th class="text-center">@lang('label.RECRUIT_NAME')</th>
                                                        <th class="text-center">@lang('label.REMARKS')</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($targetArr->pluck('info')->collapse()->pluck('recruits')->collapse()->sortBy('parade_order')->groupBy('parade_state') as $recruits)
                                                        <tr>
                                                            <th class="bg-default text-center" colspan="4"> {{ $recruits->first()['parade_state_name'] }} </th>
                                                        </tr>
                                                        @foreach ($recruits as $recruit)
                                                            <tr>
                                                                <td class="text-center vcenter">{{ $recruit['recruit_no'] }}</td>
                                                                <td class="text-center">
                                                                    <img src="{{ asset($recruit['recruit_photo'] ? "public/uploads/recruit/{$recruit['recruit_photo']}" : "public/img/unknown.png") }}" alt="@lang('label.PHOTO')" width="50px">
                                                                </td>
                                                                <td class="vcenter">{{ $recruit['recruit_name'] }}</td>
                                                                <td @class([
                                                                    'text-center' => blank($recruit['remarks']),
                                                                    'vcenter'
                                                                ])>{{ $recruit['remarks'] ?? '--' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                @else
                                    <div class="alert alert-info alert-dismissible" role="alert">
                                        @lang('label.NO_DATA_FOUND')
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            $('#batteryIds').multiselect({
                includeSelectAllOption: true,
                buttonWidth: '100%',
            });

            $('#squadIds').multiselect({
                includeSelectAllOption: true,
                buttonWidth: '100%',
            });

            $('#absentIds').multiselect({
                includeSelectAllOption: true,
                buttonWidth: '100%',
            });

            // $("#fixTable").tableHeadFixer({
            //     "left": 7
            // });
            // $('.sample').floatingScrollbar();

            $(document).on("change", "#trainingYearId", function() {

                $('#batchId').val('0').trigger('change');;
                $('#batteryIds').empty().multiselect('rebuild');
                $('#squadIds').empty().multiselect('rebuild');
                $('#dateOfState').val(null);
                $('#reportBody').empty('');

                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('paradeStateReport/getBatch') }}",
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
                $('#batteryIds').empty().multiselect('rebuild');
                $('#squadIds').empty().multiselect('rebuild');
                $('#reportBody').html('');

                var batchId = $("#batchId").val();

                if(batchId == 0){
                    return;
                }

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                $.ajax({
                    url: "{{ URL::to('paradeStateReport/getBatterySquad') }}",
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
                            $('#batteryIds').html(res.battery).multiselect('rebuild');
                            // $('.js-source-states').select2();
                        }
                        if (res.squad != '') {
                            $('#squadIds').html(res.squad).multiselect('rebuild');
                            // $('.js-source-states').select2();
                        }
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
                        App.unblockUI();
                    }
                });
            });

            // $(document).on("change", "#termId", function() {

            //     $('#squadId').html('<option value="0">@lang('label.SELECT_SQUAD_OPT')</option>');
            //     $('#reportBody').html('');

            //     var batchId = $("#batchId").val();
            //     var batteryIds = $("#batteryIds").val();

            //     var options = {
            //         closeButton: true,
            //         debug: false,
            //         positionClass: "toast-bottom-right",
            //         onclick: null
            //     };

            //     $.ajax({
            //         url: "{{ URL::to('paradeStateReport/getSquad') }}",
            //         type: "POST",
            //         dataType: "json",
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         data: {
            //             batch_id: batchId,
            //             center_id: centerId,
            //         },
            //         beforeSend: function() {
            //             App.blockUI({
            //                 boxed: true
            //             });
            //         },
            //         success: function(res) {
            //             if (res.squad != '') {

            //                 $('#squadId').html(res.squad);
            //                 $('.js-source-states').select2();

            //             }
            //             App.unblockUI();
            //         },
            //         error: function(jqXhr, ajaxOptions, thrownError) {
            //             toastr.error('@lang('label.SOMETHING_WENT_WRONG')', 'Error', options);
            //             App.unblockUI();
            //         }
            //     }); //ajax
            // });


            // $('#absentId').on('click', function () {
            //     $('#absentId').multiselect('selectAll', false);
            //     $('#absentId').multiselect('updateButtonText');
            // });

        });
    </script>
@stop
