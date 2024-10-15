@extends('layouts.default.master')
@section('data_count')
    <div class="col-md-12">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_PROFILE')
                </div>
            </div>
            <div class="portlet-body">

                <div class="row">
                    <!-- Begin Filter-->
                    {!! Form::open([
                        'group' => 'form',
                        'url' => 'recruitProfile/filter',
                        'class' => 'form-horizontal',
                    ]) !!}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="chestNo">@lang('label.ARMY_NO'):</label>
                                    <div class="col-md-8">
                                        {!! Form::text('chest_no[]', Request::get('chest_no'), [
                                            'class' => 'form-control tooltips',
                                            'placeholder' => 'Enter Chest No',
                                            'autocomplete' => 'off',
                                            'id' => 'chestNo',
                                            'data-placement' => 'bottom',
                                            'title' => __('label.CHEST_NO_FORMAT_SUPPORT'),
                                        ]) !!}
                                        <span
                                            class="text-danger">{{ $errors->first('chest_no') }}</span>
                                        {{-- <span class="font-blue-steel">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="recruitNo">@lang('label.RECRUIT_NO'):</label>
                                    <div class="col-md-8">
                                        {!! Form::text('recruit_no[]', Request::get('recruit_no'), [
                                            'class' => 'form-control tooltips',
                                            'placeholder' => 'Enter Recruit No',
                                            'autocomplete' => 'off',
                                            'id' => 'recruitNo',
                                            'data-placement' => 'bottom',
                                            'title' => __('label.FORMAT_SUPPORT'),
                                        ]) !!}
                                        <span
                                            class="text-danger">{{ $errors->first('recruit_no') }}</span>
                                        {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="nameSearch">@lang('label.RECRUIT_NAME'):</label>
                                    <div class="col-md-8">
                                        {!! Form::text('name_search', Request::get('name_search'), [
                                            'class' => 'form-control tooltips',
                                            'title' => 'Name',
                                            'placeholder' => 'Name',
                                            'autocomplete' => 'off',
                                            'id' => 'nameSearch',
                                        ]) !!}
                                        {!! Form::hidden('recruit_id', Request::get('recruit_id'), ['id' => 'recruitId']) !!}
                                        <div id="nameShow"></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="trainingYearId">@lang('label.TRAINING_YEAR'):</label>
                                    <div class="col-md-8">
                                        {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'trainingYearId',
                                        ]) !!}
                                        <span
                                            class="text-danger">{{ $errors->first('training_year_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="batchId">@lang('label.BATCH'):</label>
                                    <div class="col-md-8">
                                        {!! Form::select('batch_id', $batchList, Request::get('batch_id'), [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'batchId',
                                        ]) !!}
                                        <span
                                            class="text-danger">{{ $errors->first('batch_id') }}</span>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-4"
                                        for="batteryId">@lang('label.BATTERY'):</label>
                                    <div class="col-md-8">
                                        {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'batteryId',
                                        ]) !!}
                                        <span
                                            class="text-danger">{{ $errors->first('battery_id') }}</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class=" col-md-offset-5 col-md-4">
                                <button type="submit"
                                    class="btn btn-md green filter-submit margin-bottom-20">
                                    <i class="fa fa-search"></i> @lang('label.GENERATE')
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {!! Form::close() !!}
                <!-- End Filter -->

                @if ($request->generate == 'true')
                    <div id="reportBody">
                        <!-- START:: User Basic Info -->
                        <div class="portlet-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="sample webkit-scrollbar" style="max-height: 550px;">
                                        <table
                                            class="table table-bordered table-hover  table-head-fixer-color"
                                            id="fixTable">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter">@lang('label.SL_NO')</th>
                                                    <th class=" vcenter text-center">@lang('label.PHOTO')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('label.ARMY_NO')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('label.RECRUIT_NO')
                                                    </th>
                                                    <th class=" vcenter">@lang('label.NAME')</th>
                                                    <th class=" vcenter">@lang('label.ALLOCATE_TRADE')</th>
                                                    <th class=" vcenter text-center">@lang('label.TRAINING_YEAR')
                                                    </th>
                                                    <th class=" vcenter text-center" width="10%">
                                                        @lang('label.BATCH')</th>

                                                    <th class=" vcenter text-center">@lang('label.ACTION')
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!$recruitInfoArr->isEmpty())
                                                    <?php $sl = 0; ?>
                                                    @foreach ($recruitInfoArr as $target)
                                                        <tr>
                                                            <td class="vcenter">{!! ++$sl !!}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                @if (!empty($target->photo))
                                                                    <img width="50" height="60"
                                                                        src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}"
                                                                        alt="{!! $target->full_name !!}" />
                                                                @else
                                                                    <img width="50" height="60"
                                                                        src="{!! URL::to('/') !!}/public/img/unknown.png"
                                                                        alt="{!! $target->full_name !!}" />
                                                                @endif
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {!! $target->army_no !!} </td>
                                                            <td class="vcenter text-center">
                                                                {!! $target->recruit_no !!} </td>
                                                            <td class="vcenter">{!! $target->full_name . (!empty($target->nick_name) ? ' (' . $target->nick_name . ')' : '') !!}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {!! !empty($target->tradeName)
                                                                    ? $target->tradeName
                                                                    : __('label.NOT_ASSIGNED_TRADE') !!}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ !empty($trainingYearArr[$target->training_year_id]) ? $trainingYearArr[$target->training_year_id] : '' }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $target->batch_name }}</td>
                                                            <td class="vcenter text-center">
                                                                <a class="btn yellow-gold tooltips vcenter"
                                                                    title="@lang('label.VIEW_RECRUIT_PROFILE')"
                                                                    href="{!! URL::to(
                                                                        'recruitProfile/viewReport?training_year_id=' .
                                                                            $request->training_year_id .
                                                                            '&batch_id=' .
                                                                            $request->batch_id .
                                                                            '&recruit_id=' .
                                                                            $target->recruit_id .
                                                                            '&recruit_no=' .
                                                                            Request::get('recruit_no'),
                                                                    ) !!}">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="vcenter" colspan="11">
                                                            @lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- END:: User Basic Info -->
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(function() {
            //data table
            //        $('#dataTable').dataTable({
            //            "paging": true,
            //            "info": false
            //        });
            $("#fixTable").tableHeadFixer({
                "left": 7
            });
            // start scrollbar //
            $('.sample').floatingScrollbar();
            //End data table
            $(document).on("change", "#trainingYearId", function() {
                $('#batchId').html('<option value="0">@lang('label.SELECT_BATCH_OPT')</option>');
                $('#recruitId').html('<option value="0">@lang('label.SELECT_RECRUIT_OPT')</option>');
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

            //get battery
            $(document).on("change", "#batchId", function() {
                $('#batteryId').html('<option value="0">@lang('label.SELECT_BATTERY_OPT')</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var centerId = $("#centerId").val();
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
                    url: "{{ URL::to('recruitProfile/getBattery') }}",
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

                        if (res.battery != '') {
                            $('#batteryId').html(res.battery);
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


            //name search
            //Type Batch Card

            $('#nameSearch').keyup(function(e) {
                e.preventDefault();
                var maxlength = 3;
                var value = $(this).val();
                var nameSearch = $("#nameSearch").val();
                if (nameSearch == '') {
                    $("#recruitId").val('');
                }
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null,
                };

                if (value == '') {
                    $('#nameShow').html('');
                    return false;
                }
                if (value.length <= 1) {
                    toastr.error("@lang('label.PLEASE_GIVE_ATLEAST_THREE_CHARACTERS')", 'Info', options);
                    return false;
                }

                if (value.length >= maxlength) {
                    $.ajax({
                        type: 'post',
                        dataType: 'json',
                        url: "{{ URL::to('recruitProfile/loadRecruitName') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
                        },
                        data: {
                            'search_keyword': value
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            //we need to check if the value is the same
                            //Receiving the result of search here
                            $('#nameShow').html(res.html);
                            $("#searchResult li").bind("click", function() {
                                setRecruitText($(this));
                            });
                            App.unblockUI();
                        }
                    });
                }
            });


            //Set name after Type
            function setRecruitText(element) {
                var value = $(element).text();
                var id = $(element).val();
                if (id == '0') {
                    $("#searchResult").click(function(event) {
                        event.stopPropagation();
                    });
                } else {
                    $("#nameSearch").val(value);
                    $("#recruitId").val(id);
                    $("#searchResult").empty();
                }

            } // EOF --FUNCTION

            // AFTER SEARCH BY BATCH TOKEN, CLICK ANOTHER SPACE AND HIDE THE TOKEN CONTAINER :: START
            $(document).mouseup(function(e) {
                var container = $("#searchResult"); // YOUR CONTAINER SELECTOR
                if (!container.is(e
                    .target) // if the target of the click isn't the container...
                    &&
                    container.has(e.target).length === 0
                    ) // ... nor a descendant of the container
                {
                    container.hide();
                }
            });
            // AFTER SEARCH BY BATCH TOKEN, CLICK ANOTHER SPACE AND HIDE THE TOKEN CONTAINER :: END


        });
    </script>
@stop
