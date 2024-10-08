@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_PUNISHMENT')
                </div>
                @if (!empty($targetArr))
                    <div class="actions">
                        <?php
                        $oparator = count($_GET) ? '&' : '?';
                        ?>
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
                <!-- Begin Filter-->
                {!! Form::open([
                    'group' => 'form',
                    'url' => 'recruit-punishment-report/filter',
                    'class' => 'form-horizontal',
                ]) !!}
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="trainingYearId">@lang('label.TRAINING_YEAR'):<span
                                    class="text-danger">*</span></label>

                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                    'class' => 'form-control js-source-states',
                                    'id' => 'trainingYearId',
                                ]) !!}
                                <span
                                    class="text-danger">{{ $errors->first('training_year_id') }}</span>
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
                            <label class="control-label col-md-4"
                                for="batteryId">@lang('label.BATTERY'):<span class="text-danger"> *</span>
                            </label>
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
                            <label class="control-label col-md-4"
                                for="recruitName">@lang('label.RECRUIT_NAME')</label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_name', Request::get('recruit_name'), [
                                    'class' => 'form-control tooltips',
                                    'id' => 'recruitName',
                                    'placeholder' => 'Full Name',
                                    'list' => 'recruitNameList',
                                    'autocomplete' => 'off',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="recruitNo">@lang('label.RECRUIT_NO')</label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_no', Request::get('recruit_no'), [
                                    'class' => 'form-control tooltips',
                                    'id' => 'recruitNo',
                                    'placeholder' => 'Recruit No',
                                    'autocomplete' => 'off',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <button type="submit" class="btn btn-md green  filter-submit ">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>

                </div>

                {!! Form::close() !!}
                <!-- End Filter -->
                <div id="reportBody">
                    @if (request()->generate == 'true')
                        <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                            <span>@lang('label.TRAINING_YEAR'):
                                {{ $trainingYearList[request()->training_year_id] }}</span> |
                            <span>@lang('label.BATCH'): {{ $batchList[request()->batch_id] }}</span> |
                            <span>@lang('label.BATTERY'):
                                {{ !empty(request()->battery_id) ? $batteryList[request()->battery_id] : __('label.ALL') }}
                            </span>
                        </h5>
                        <div class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color"
                                id="fixTable">
                                <thead>
                                    <tr>
                                        <th class="text-center vcenter">@lang('label.DATE')</th>
                                        <th class="text-center vcenter">@lang('label.PUNISHMENT')</th>
                                        <th class="text-center vcenter">@lang('label.FULL_NAME')</th>
                                        <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                        <th class="text-center vcenter">@lang('label.REMARKS')</th>
                                        <th class="text-center vcenter">@lang('label.PHOTO')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($targetArr as $target)
                                        <tr>
                                            @if ($target->dateRowSpan)
                                                <td class="text-center vcenter"
                                                    rowspan="{{ $target->dateRowSpan }}">
                                                    {{ $target->date }}
                                                </td>
                                            @endif
                                            @if ($target->punishmentRowSpan)
                                                <td class="text-center vcenter"
                                                    rowspan="{{ $target->punishmentRowSpan }}">
                                                    {{ $target->punishment }}
                                                </td>
                                            @endif
                                            <td class="vcenter">{{ $target->full_name }}</td>
                                            <td class="text-center vcenter">
                                                {{ $target->recruit_no }}</td>
                                            <td @class(['vcenter', 'text-center' => blank($target->remarks)])>
                                                {{ $target->remarks ?? '--' }}
                                            </td>
                                            <td class="text-center vcenter">
                                                <img width="50"
                                                    src='{{ asset($target->photo ? "public/uploads/recruit/$target->photo" : 'public/img/unknown.png') }}'
                                                    alt="{{ $target->full_name }}">
                                            </td>

                                        </tr>
                                    @empty
                                        <td colspan="12" class="vcenter">@lang('label.NO_RECRUIT_PUNISHMENT_FOUND')</td>
                                    @endforelse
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
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#reportBody').html('');
                var trainingYearId = $("#trainingYearId").val();
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };

                $.ajax({
                    url: "{{ URL::to('recruit-punishment-report/getBatch') }}",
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


            $(document).on("change", "#batchId", function() {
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
                    url: "{{ URL::to('recruit-punishment-report/getBattery') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {

                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
                            $('.js-source-states').select2()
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
        });
    </script>
@stop
