@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.RECRUIT_PERFORMANCE')
            </div>
        </div>
        <div class="portlet-body">
            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'recruitPerformance/filter','class' => 'form-horizontal'))
            !!}
            <div class="row margin-top-10">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label col-md-5" for="chestNo">@lang('label.CHEST_NO'): <span
                                class="text-danger"> *</span></label>
                        <div class="col-md-7">
                            <!--<div class="input-icon right">-->
                            <!--<i class="fa fa-warning tooltips" data-original-title="@lang('label.FORMAT_SUPPORT')"></i>-->
                            {!! Form::text('chest_no[]', Request::get('chest_no'), 
                            ['class' =>'form-control tooltips','placeholder'=>'Enter Chest No','autocomplete'=>'off','id' => 'chestNo','data-placement'=>'bottom','title' =>__('label.CHEST_NO_FORMAT_SUPPORT')])
                            !!}

                            <!--FOR VALIDATION-->
                            @if(Request::get('chest_no'))
                            {!! Form::hidden('chest_No',1, ['id'=>'chestNoCheck']) !!}
                            @else
                            {!! Form::hidden('chest_No',null, ['id'=>'chestNoCheck']) !!}
                            @endif
                            <span class="text-danger">{{ $errors->first('chest_No') }}</span><br />
                            {{-- <span class="font-red-pink">@lang('label.CHEST_NO_FORMAT_SUPPORT')</span> --}}
                            <!--END OF VALIDATION-->
                            <!--</div>-->
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span
                                class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'form-control
                            js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div id="subjectShow">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'): <span
                                    class="text-danger">
                                    *</span></label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('subject_id[]',
                                    $subjectList,!empty($subjectIdArr)?$subjectIdArr:null, [ 'class' => 'mt-multiselect
                                    btn btn-default', 'id' => 'subjectId', 'multiple' , 'data-width' => '100%']) !!}
                                </span><br />
                                <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div id="eventShow">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="eventId">@lang('label.EVENT'): </label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('event_id[]', $eventList, !empty($event_id)?$event_id:null, [
                                    'class' => 'mt-multiselect btn btn-default', 'id' => 'eventId', 'multiple' ,
                                    'data-width' => '100%']) !!}
                                </span><br />
                                <span class="text-danger">{{ $errors->first('event_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center col-md-8">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.GENERATE')
                    </button>
                </div>
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>

            <div id="reportBody">
                @if($request->generate == 'true')
                <div class="row">
                    <div class="col-md-12 margin-top-20">
                        <div id="chart" style="width: 100%; height: 500px; margin: 0 auto;"></div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<script src="{{asset('public/js/apexcharts.min.js')}}" type="text/javascript"></script>
<script type="text/javascript">
        $(function () {

    //Event multiple select
    var allSelected = false;
    $('#subjectId').multiselect({
        numberDisplayed: 0,
            buttonWidth: '100%',
            //            enableFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
            allSelected = true;
            },
            onChange: function () {
            allSelected = false;
            }
    });
    //Subject multiple select
    var allSelected = false;
    $('#eventId').multiselect({
    numberDisplayed: 0,
            buttonWidth: '100%',
            //            enableFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
            allSelected = true;
            },
            onChange: function () {
            allSelected = false;
            }
    });
                    //recruit No change action
             $(document).keyup("#chestNo", function () {
                var chestNo = $("#chestNo").val();
                if (chestNo == ''){
                $("#chestNoCheck").val('');
                $("#batchId").val('0');
                $('#reportBody').html('');
                $('.js-source-states').select2();
                } else{
                $("#chestNoCheck").val('1');
                $("#batchId").val('0');
                $('#reportBody').html('');
                $('.js-source-states').select2();
                }

                });
                //Endof recruit No change function

                //get subject under batch
                $(document).on("change", "#batchId", function () {
                $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
                $('#subjectId').html('<option value="0">@lang("label.SELECT_SUBJECT_OPT")</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var chestNo = $("#chestNo").val();
                var options = {
                closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                };
                $.ajax({
                url: "{{ URL::to('recruitPerformance/getSubject')}}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                                batch_id: batchId,
                                chest_no: chestNo,
                        },
                        beforeSend: function () {
                        App.blockUI({boxed: true});
                        },
                        success: function (res) {
                        if (res.html != '') {
                        $('#subjectShow').html(res.html);
                        $('.js-source-states').select2();
                        } else {
                        toastr.error('@lang("label.TERM_TO_EVENT_NOT_ASSIGNED")', 'Error', options);
                        }
                        App.unblockUI();
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                        errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                        } else {
                        toastr.error('Error', 'Something went wrong', options);
                        }
                        $("#batchId").val('0');
                        $('.js-source-states').select2();
                        App.unblockUI();
                        }
                }); //ajax
                });
                //get event under subject
                $(document).on("change", "#subjectId", function () {
                $('#eventId').html('<option value="0">@lang("label.SELECT_EVENT_OPT")</option>');
                $('#reportBody').html('');
                var batchId = $("#batchId").val();
                var subjectId = $("#subjectId").val();
                var options = {
                closeButton: true,
                        debug: false,
                        positionClass: "toast-bottom-right",
                        onclick: null
                };
                $.ajax({
                url: "{{ URL::to('recruitPerformance/getEvent')}}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                        batch_id: batchId,
                                subject_id: subjectId,
                        },
                        beforeSend: function () {
                        App.blockUI({boxed: true});
                        },
                        success: function (res) {
                        if (res.html != '') {
                        $('#eventShow').html(res.html);
                        $('.js-source-states').select2();
                        } else {
                        toastr.error('@lang("label.TERM_TO_EVENT_NOT_ASSIGNED")', 'Error', options);
                        }
                        App.unblockUI();
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function (key, value) {
                        errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                        } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                        } else {
                        toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                        }
                }); //ajax
                });
                //LINE CHART START
                var options = {
                chart: {
                height: 500,
                        type: 'line',
                        shadow: {
                        enabled: true,
                                color: '#000',
                                top: 18,
                                left: 7,
                                blur: 10,
                                opacity: 1
                        },
                        toolbar: {
                        show: false
                        }
                },
                        colors: ['#369EAD', '#C24642', '#7F6084', '#4B77BE', '#1BA39C', '#E08283', '#F2784B', '#E35B5A', '#5E738B', '#E08283', '#9A12B3', '#E87E04', '#D91E18', '#555555', '#C49F47'],
                        dataLabels: {
                        enabled: true,
                        },
                        stroke: {
                        curve: 'smooth'
                        },
                        series: [
                <?php
                if (!empty($recruitIdArr)) {
                    foreach ($recruitIdArr as $chest_no => $recruit_id) {
                        ?>{
                                name: "{{$chest_no}}",
                                        data: [
                        <?php
                        if (!empty($eventOrSubjectArr)) {
                            foreach ($eventOrSubjectArr as $eventId => $eventName) {
                                $recruitWt = !empty($targetArr[$eventId][$chest_no]) ? $targetArr[$eventId][$chest_no] : 0;
                                ?>
                                                "{{$recruitWt}}",
                                <?php
                            }
                        }
                        ?>
                                        ]
                                },
                        <?php
                    }
                }
                ?>

                        ],
                        title: {
                        text: '.',
                                align: 'left'
                        },
                        grid: {
                        borderColor: '#e7e7e7',
                                row: {
                                colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                                        opacity: 0.5
                                },
                        },
                        markers: {

                        size: 6
                        },
                        xaxis: {
                        categories: [
                <?php
                if (!empty($eventOrSubjectArr)) {
                    foreach ($eventOrSubjectArr as $eventId => $eventName) {
                        ?>
                                "{{$eventName}}",
                        <?php
                    }
                }
                ?>
                        ],
                                title: {
                <?php
                $title = '';
                if (!empty($request->event_id)) {
                    $title = 'Event';
                } else {
                    if (!empty($request->subject_id)) {
                        $title = 'Subject';
                    }
                }
                ?>
                                text: "<?php echo $title; ?>"
                                }
                        },
                        yaxis: {
                        },
                        legend: {
                        position: 'top',
                                horizontalAlign: 'right',
                                floating: true,
                                offsetY: - 25,
                                offsetX: - 5
                        }
                }

                var chart = new ApexCharts(
                        document.querySelector("#chart"),
                        options
                        );
                chart.render();
//ENDOF LINE CHART
});
</script>
@stop