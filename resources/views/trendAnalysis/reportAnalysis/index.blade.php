@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.REPORT_ANALYSIS')
            </div>
            @if(isset($perStudentsTotalMarking))
                @if($perStudentsTotalMarking->isNotEmpty())
                    <div class="actions">
                        <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
                        <a class="btn btn-md green-seagreen vcenter" target="_blank"
                        href="{!! URL::full().$oparator.'view=print' !!}">
                            <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span>
                        </a>
                        <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                            <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i
                                    class="fa fa-file-pdf-o"></i></span>
                        </a>
                        <a class="btn btn-primary vcenter" href="{!! URL::full().$oparator.'view=excel' !!}">
                            <span class="tooltips" title="@lang('label.EXCEL_DOWNLOAD')"><i class="fa fa-file-excel-o"></i> </span>
                        </a>
                    </div>
                @endif
            @endif
        </div>
        <div class="portlet-body">

            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'reportAnalysis/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label col-md-5"
                               for="trainingYearId">@lang('label.TRG_YR'):<span class="text-danger"> *</span></label>
                        <div class="col-md-7">
                            {!! Form::select('training_year_id', $trainingYearSelect, Request::get('training_year_id'), ['class' =>
                            'form-control
                            js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                        <div class="col-md-8">
                            {!! Form::select('batch_id', $batchSelect??['0' => __('label.SELECT_BATCH_OPT')], Request::get('batch_id'), ['class' =>
                            'form-control
                            js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div id="subjectShow">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="subjectId">@lang('label.SUBJECT'): </label>
                            <div class="col-md-8">
                                <span class="multiselect-native-select">
                                    {!! Form::select('subject_id[]', $subjectList??[], request()->subject_id, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'subjectId', 'multiple' , 'data-width' => '100%']) !!}
                                </span><br/>
                                <span class="text-danger">{{ $errors->first('subject_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div id="eventShow">
                        <div class="form-group">
                            <label class="control-label col-md-3" for="eventId">@lang('label.EVENT'):</label>
                            <div class="col-md-9">
                                <span class="multiselect-native-select">
                                    {!! Form::select('event_id[]', $eventList??[], request()->event_id, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'eventId', 'multiple' , 'data-width' => '100%']) !!}
                                </span><br/>
                                <span class="text-danger">{{ $errors->first('event_id') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">           
             
                    <!--hiden input-->
                    @if(empty(request()->check_id))
                    {!! Form::hidden('check_id',1, ['id'=>'hiddenCheckID']) !!}
                    @else
                    {!! Form::hidden('check_id',Request::get('check_id'), ['id'=>'hiddenCheckID']) !!}
                    @endif
                    <div class="col-md-3 text-center">
                        <div class="form-group">
                            <span>
                                <input type="radio" name="check" id="checkId1"   class="icheck"> @lang('label.ABOVE'):
                                {!! Form::text('wt_above', Request::get('wt_above'), ['id'=>'wtAbove','class' => 'analysis-padding-2 mks-input-w-style tooltips','onkeypress'=>'isInputNumber(event)','placeholder'=>__('label.WT'),'title'=>__('label.WT')]) !!}%</span>
                            <br/><span class="text-danger">{{ $errors->first('wt_above') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="form-group">
                            <span>
                                <input type="radio" name="check"  id="checkId3" class="icheck"> @lang('label.BELOW'):
                                {!! Form::text('wt_below', Request::get('wt_below'), ['id'=>'wtBelow','class' => 'analysis-padding-2 mks-input-w-style tooltips','onkeypress'=>'isInputNumber(event)','placeholder'=>__('label.WT'),'title'=>__('label.WT')]) !!}%
                            </span><br/>
                            <span class="text-danger">{{ $errors->first('wt_below') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="form-group">
                            <span>
                                <input type="radio" name="check" id="checkId2"  class="icheck"> @lang('label.FROM'):
                                {!! Form::text('wt_from', Request::get('wt_from'), ['id'=>'wtFrom','class' => 'analysis-padding-2 mks-input-w-style tooltips','onkeypress'=>'isInputNumber(event)','placeholder'=>__('label.WT'),'title'=>__('label.WT')]) !!}
                            </span><span class="btn default analysis-padding-1">@lang('label.To')</span>
                            <span>
                                {!! Form::text('wt_to', Request::get('wt_to'), ['id'=>'wtTo','class' => 'analysis-padding-2 mks-input-w-style tooltips','onkeypress'=>'isInputNumber(event)','placeholder'=>__('label.WT'),'title'=>__('label.WT')]) !!}%
                            </span><br/>
                            <span class="text-danger">{{ $errors->first('wt_from') }}</span><br>
                            <span class="text-danger">{{ $errors->first('wt_to') }}</span>
                        </div>

                    </div>
                  
                    <div class="text-left col-md-3">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
          
                {!! Form::close() !!}
                <!-- End Filter -->
            </div>

            @if(request()->generate == 'true')
                <div id="reportBody">
                    <h5 class="bold bg-blue-dark bg-font-blue-dark" style="padding: 10px;">
                        <span>@lang('label.TRAINING_YEAR'): {{ $trainingYearSelect[request()->training_year_id] }}</span> |
                        <span>@lang('label.BATCH'): {{ empty(request()->batch_id) ? __('label.ALL') : $batchSelect[request()->batch_id] }}</span> |
                        @if (request()->wt_above)
                            <span>@lang('label.ABOVE'): {{ request()->wt_above }}%</span>
                        @elseif (request()->has(['wt_from', 'wt_to']))
                            <span>@lang('label.FROM'): {{ request()->wt_from }}</span> <span>@lang('label.BORDER_TO'): {{ request()->wt_to }}</span>
                        @elseif (request()->wt_below)
                            <span>@lang('label.BELOW'): {{request()->wt_below}}%</span>
                        @endif
                    </h5>
                    <div class="sample webkit-scrollbar" style="max-height: 550px;">
                        <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                            <thead>
                                <tr>
                                    <th class="vcenter" rowspan="2">@lang('label.SL_NO')</th>
                                    <th class="text-center vcenter" rowspan="2" >@lang('label.PHOTO')</th>
                                    <th class="text-center vcenter" rowspan="2">@lang('label.CHEST_NO')</th>
                                    <th class="text-center vcenter" rowspan="2">@lang('label.RECRUIT_NO')</th>
                                    <th class="text-center vcenter" rowspan="2">@lang('label.NAME')</th>
                                    {{-- <th class="text-center vcenter" rowspan="2" >@lang('label.ARMS_SVC')</th> --}}
                                    <th class="text-center vcenter" rowspan="2">@lang('label.BATCH')</th>
                                    <th class=" vcenter text-center" colspan="3">@lang('label.WT')</th>
                                </tr>
                                <tr>
                                    <th class="text-center vcenter">@lang('label.TOTAL')</th>
                                    <th class="text-center vcenter">@lang('label.ACHIEVED')</th>
                                    <th class="text-center vcenter">@lang('label.PARCENTAGE')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($perStudentsTotalMarking->isNotEmpty())
                                    @foreach($perStudentsTotalMarking as $student)
                                        <tr>
                                            <td class="vcenter">{{ $loop->iteration }}</td>
                                            <td class="vcenter text-center">
                                                <img width="50" height="60"
                                                    src="{{ asset($student->photo ? "public/uploads/recruit/$student->photo" : "public/img/unknown.png") }}"
                                                    alt="{{ $student->full_name }}" />
                                            </td>
                                            <td class="vcenter text-center">{{ $student->army_no }}</td>
                                            <td class="vcenter text-center">{{ $student->recruit_no }}</td>
                                            <td class="vcenter">{{ $student->full_name }}</td>
                                            {{-- <td class="vcenter text-center">{{ $student->arms_svc }}</td> --}}
                                            <td class="vcenter">{{ $student->batch }}</td>
                                            <td class="vcenter text-center">{{ $curatedWeight }}</td>
                                            <td class="vcenter text-center">{{ $student->total_achived_weight }}</td>
                                            <td class="vcenter text-center">{{ $student->percentage }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<script type="text/javascript">
    // only integer and float number suport function
    function isInputNumber(evt) {
        var ch = String.fromCharCode(evt.which);
        if (!(/[0-9.]+/.test(ch))) {
            evt.preventDefault();
        }
    }
    $(function () {
        $("#fixTable").tableHeadFixer({
            "left": 7
        });
        // start scrollbar //
        $('.sample').floatingScrollbar();

        //all select script
        var allSelected = false;
        $('#subjectId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '100%',
            enableCaseInsensitiveFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
                allSelected = true;
            },
            onChange: function () {
                allSelected = false;
            }
        });
        var allSelected = false;
        $('#eventId').multiselect({
            numberDisplayed: 0,
            buttonWidth: '100%',
            enableCaseInsensitiveFiltering: true,
            includeSelectAllOption: true,
            onSelectAll: function () {
                allSelected = true;
            },
            onChange: function () {
                allSelected = false;
            }
        });
        //ENDOF all select script

        // radio button click enable/disable
        //system 1
<?php if (isset(request()->wt_above) || isset(request()->wt_below) || isset(request()->wt_from) || isset(request()->wt_to) || (!empty(request()->check_id))) { ?>
    <?php if (isset(request()->wt_above) || (request()->check_id == 1)) { ?>
                $('#checkId1').attr('checked', 'checked').change();
                $('#wtAbove').prop('disabled', false);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', true);
    <?php } ?>
    <?php if (isset(request()->wt_from) || isset(request()->wt_to) || (request()->check_id == 2)) { ?>
                $('#checkId2').attr('checked', 'checked').change();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', false);
                $('#wtTo').prop('disabled', false);
                $('#wtBelow').prop('disabled', true);
    <?php } ?>
    <?php if (isset(request()->wt_below) || (request()->check_id == 3)) { ?>
                $('#checkId3').attr('checked', 'checked').change();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', false);
    <?php } ?>

            $(document).on("change", "#checkId1", function () {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', false);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', true);
            });
            $(document).on("change", "#checkId2", function () {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', false);
                $('#wtTo').prop('disabled', false);
                $('#wtBelow').prop('disabled', true);
            });

            $(document).on("change", "#checkId3", function () {
                var checkId2 = $("#checkId2").val();
                $('#wtAbove').prop('disabled', true);
                $('#wtFrom').prop('disabled', true);
                $('#wtTo').prop('disabled', true);
                $('#wtBelow').prop('disabled', false);
            });

    <?php
} else {
    ?>
            $('input[type=radio]').change(function ()
            {
                if ($(this).is(':checked')) {
                    $('input[type=text]').attr('disabled', 'enabled');
                    $(this).next().removeAttr('disabled');
                }
            });

            $('input[type=radio]:first').attr('checked', 'checked').change();
            //system 2
            $(document).on("change", "#checkId2", function () {
                var checkId2 = $("#checkId2").val();
                $('#wtTo').prop('disabled', false);
            });
            <?php
        }
        ?>

        //validatoion check Hiden id value pass
        $(document).on("change", "#checkId1", function () {
            $('#hiddenCheckID').val('1');
        });
        $(document).on("change", "#checkId2", function () {
            $('#hiddenCheckID').val('2');
        });
        $(document).on("change", "#checkId3", function () {
            $('#hiddenCheckID').val('3');
        });


        // ENDOF check Hiden id value pass
        //end radio button click enable/disable
        $(document).on("change", "#trainingYearId", function () {
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#reportBody').html('');
            var trainingYearId = $("#trainingYearId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('reportAnalysis/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.html != '') {
                        $('#batchId').html(res.html);
                        $('.js-source-states').select2();
                    } else {
                        toastr.error('@lang("label.THERE_IS_NO_ACTIVE_BATCH")', 'Error', options);
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });
        $(document).on("change", "#batchId", function () {
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#reportBody').html('');
            var batchId = $("#batchId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('reportAnalysis/getSubject')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.subject != '') {
                        $('#subjectShow').html(res.subject);
                        $('.js-source-states').select2();
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });

        $(document).on("change", "#batchId,#subjectId", function () {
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
                url: "{{ URL::to('reportAnalysis/getEvent')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    center_id: 1,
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


        $(document).on("change", "#eventId", function () {
            $('#reportBody').html('');
        });
    });
</script>
@stop
