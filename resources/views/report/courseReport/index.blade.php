@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.COURSE_REPORT')
            </div>
        </div>
        <div class="portlet-body">

            <div class="row">
                <!-- Begin Filter-->
                {!! Form::open(array('group' => 'form', 'url' => 'courseReport/filter','class' => 'form-horizontal'))
                !!}
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('recruit_no[]', Request::get('recruit_no'),
                                    ['class' =>'form-control tooltips','placeholder'=>'Enter Recruit No','autocomplete'=>'off','id' => 'recruitNo',' data-placement'=>'bottom','title' =>__('label.FORMAT_SUPPORT')]) !!}
                                    {{-- <span class="font-blue-steel">@lang('label.FORMAT_SUPPORT')</span> --}}
                                    <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label col-md-4" for="nameSearch">@lang('label.RECRUIT_NAME'):</label>
                                <div class="col-md-8">
                                    {!! Form::text('name_search',Request::get('name_search'),
                                     ['class' => 'form-control tooltips', 'title' => 'Name', 'placeholder' => 'Name' ,'autocomplete'=>'off','id' => 'nameSearch']) !!}
                                    {!! Form::hidden('recruit_id',Request::get('recruit_id'),['id'=>'recruitId']) !!}
                                    <div id="nameShow"></div>
                                </div>
                            </div>
                        </div>
                        
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR'):</label>
                            <div class="col-md-8">
                                {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' =>'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                                <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                            </div>
                        </div>
                    </div>
             
                    </div>
                </div>
                <div class="row">
                <div class="col-md-12">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):</label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>'form-control js-source-states', 'id' => 'batchId']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batteryId">@lang('label.BATTERY'):</label>
                            <div class="col-md-8">
                                {!! Form::select('battery_id', $batteryList, Request::get('battery_id'), ['class' =>'form-control js-source-states', 'id' => 'batteryId']) !!}
                                <span class="text-danger">{{ $errors->first('battery_id') }}</span>
                            </div>
                        </div>
                    </div>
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

                </div>
                </div>
                <div class="row">

                    <div class=" col-md-4 col-md-offset-5">
                        <button type="submit" class="btn btn-md green  filter-submit margin-bottom-20">
                            <i class="fa fa-search"></i> @lang('label.GENERATE')
                        </button>
                    </div>
                </div>
            </div>

            {!! Form::close() !!}
            <!-- End Filter -->

            @if(request()->generate == 'true')
            <div id="reportBody">
                <!-- START:: User Basic Info -->
                <div class="portlet-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="sample webkit-scrollbar" style="max-height: 550px;">
                                <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                    <thead>
                                        <tr>
                                            <th class="vcenter">@lang('label.SL_NO')</th>
                                            <th class=" vcenter text-center">@lang('label.PHOTO')</th>
                                            <th class="text-center vcenter">@lang('label.RECRUIT_NO')</th>
                                            <th class=" vcenter">@lang('label.NAME')</th>
                                            <th class=" vcenter text-center">@lang('label.TRAINING_YEAR')</th>
                                            <th class=" vcenter text-center">@lang('label.BATCH')</th>
                                            <th class=" vcenter text-center">@lang('label.TRADE')</th>
                                            <th class=" vcenter text-center">@lang('label.UNIT')</th>
                                            <th class=" vcenter text-center">@lang('label.STATUS')</th>
                                            <th class=" vcenter text-center">@lang('label.ACTION')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!$recruitInfoArr->isEmpty())
                                        <?php $sl = 0; ?>
                                        @foreach($recruitInfoArr as $target)
                                        <tr>
                                            <td class="vcenter">{!! ++$sl !!}</td>
                                            <td class="vcenter text-center">
                                                @if(!empty($target->photo))
                                                <img width="50" height="60" src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target->photo !!}" alt="{!! $target->full_name !!}"/>
                                                @else
                                                <img width="50" height="60" src="{!! URL::to('/') !!}/public/img/unknown.png" alt="{!! $target->full_name !!}"/>
                                                @endif
                                            </td>
                                            <td class="vcenter text-center">{!! $target->recruit_no !!} </td>
                                            <td class="vcenter">{!! $target->full_name . (!empty($target->nick_name) ? ' ('. $target->nick_name .')' : '') !!}</td>
                                            <td class="vcenter text-center">
                                                {{!empty($trainingYearList[$target->training_year_id])?$trainingYearList[$target->training_year_id]:''}}
                                            </td>
                                            <td class="vcenter text-center">{{$target->batch_name}}</td>
                                            <td class="vcenter text-center">{{$target->tradeName ??__('label.NOT_ASSIGNED_TRADE')}}</td>
                                            <td class="vcenter text-center">{{$target->unitName ??__('label.NOT_ASSIGNED_YET')}}</td>
                                         
                                            <td class="vcenter text-center">
                                                @if($target->course_report_status == '2')
                                                <label class="label label-sm label-warning">@lang('label.GENERATED_BUT_NOT_FINALIZED')</label>
                                                @elseif($target->course_report_status == '3')
                                                <label class="label label-sm label-success">@lang('label.GENERATED')</label>
                                                @else
                                                <label class="label label-sm label-danger">@lang('label.NOT_GENERATED')</label>
                                                @endif
                                            </td>
                                            <td class="vcenter text-center">
                                                @if($target->course_report_status == '2')
                                                <a class="btn blue-madison tooltips vcenter" title="@lang('label.EDIT_COURSE_REPORT')"
                                                   href="{!! URL::to('courseReport/reportEdit/'.$target->recruit_id)!!}">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                {{ Form::open(array('url' => 'courseReport/deleteReport/' . $target->recruit_id)) }}
                                                {{ Form::hidden('_method', 'DELETE') }}
                                                <button class="btn btn-icon-only btn-danger delete tooltips margin-top-10" title="@lang('label.DELETE_COURSE_REPORT')" type="submit" data-placement="top" data-rel="tooltip" data-original-title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                {{ Form::close() }}
                                                @elseif($target->course_report_status == '3')
                                                <a class="btn yellow-gold tooltips vcenter" title="@lang('label.VIEW_COURSE_REPORT')"
                                                   href="{!! URL::to('courseReport/reportView/'.$target->recruit_id)!!}">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @else
                                                <a class="btn green-haze tooltips vcenter" title="@lang('label.GENERATE_COURSE_REPORT')"
                                                   href="{!! URL::to('courseReport/reportGenerate/'.$target->recruit_id)!!}">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td class="vcenter" colspan="11">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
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
    $(function () {
        //data table
//        $('#dataTable').dataTable({
//            "paging": true,
//            "info": false
//        });
        //End data table
        $("#fixTable").tableHeadFixer({
            "left": 7
        });
        // start scrollbar //
        $('.sample').floatingScrollbar();
        $(document).on("change", "#trainingYearId", function () {
            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#recruitId').html('<option value="0">@lang("label.SELECT_RECRUIT_OPT")</option>');
            $('#batteryId').html('<option value="0">@lang("label.SELECT_BATTERY_OPT")</option>');
            $('#squadId').html('<option value="0">@lang("label.SELECT_SQUAD_OPT")</option>');
            $('#reportBody').html('');
            var trainingYearId = $("#trainingYearId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('courseReport/getBatch')}}",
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
                    if (res.batchList != '') {
                          var optionList = '';
                        $.each(res.batchList,function(index,value){
                             optionList +=`<option value="${index}">${value}</option>`;
                          });

                          $('#batchId').html(optionList); 
                      
                        $('.js-source-states').select2();
                    } else {
                        $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
                        $('#reportBody').html('');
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

        //get battery
        $(document).on("change", "#batchId", function () {
            $('#batteryId').html('<option value="0">@lang("label.SELECT_BATTERY_OPT")</option>');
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
                url: "{{ URL::to('courseReport/getBattery')}}",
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

                    if (res.batteryList != '') {

                        var optionList = '';
                        $.each(res.batteryList,function(index,value){
                             optionList +=`<option value="${index}">${value}</option>`;
                          });

                          $('#batteryId').html(optionList); 
                        
                        $('.js-source-states').select2();
                    } else {
                        $('#reportBody').html('');
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });


           //get squad
           $(document).on("change", "#batteryId", function () {
            $('#squadId').html('<option value="0">@lang("label.SELECT_BATTERY_OPT")</option>');
            $('#reportBody').html('');
            var batchId = $("#batchId").val();
            var batteryId = $("#batteryId").val();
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
                url: "{{ URL::to('courseReport/getSquad')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    battery_id: batteryId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {

                    if (res.squadList != '') {

                        var optionList = '';
                        $.each(res.squadList,function(index,value){
                             optionList +=`<option value="${index}">${value}</option>`;
                          });

                          $('#squadId').html(optionList); 

                        $('.js-source-states').select2();
                    } else {
                        $('#reportBody').html('');
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            }); //ajax
        });


        //name search
        //Type Batch Card

        $('#nameSearch').keyup(function (e) {
            e.preventDefault();
            var maxlength = 3;
            var value = $(this).val();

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
                    url: "{{URL::to('courseReport/loadRecruitName')}}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'search_keyword': value
                    },
                    beforeSend: function () {
                        App.blockUI({boxed: true});
                    },
                    success: function (res) {
                        //we need to check if the value is the same
                        //Receiving the result of search here
                        $('#nameShow').html(res.html);
                        $("#searchResult li").bind("click", function () {
                            setRecruitText($(this));
                        });
                        App.unblockUI();
                    },
                    error: function (jqXhr, ajaxOptions, thrownError) {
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
                $("#searchResult").click(function (event) {
                    event.stopPropagation();
                });
            } else {
                $("#nameSearch").val(value);
                $("#recruitId").val(id);
                $("#searchResult").empty();
            }

        }// EOF --FUNCTION

        // AFTER SEARCH BY BATCH TOKEN, CLICK ANOTHER SPACE AND HIDE THE TOKEN CONTAINER :: START
        $(document).mouseup(function (e)
        {
            var container = $("#searchResult"); // YOUR CONTAINER SELECTOR
            if (!container.is(e.target) // if the target of the click isn't the container...
                    && container.has(e.target).length === 0) // ... nor a descendant of the container
            {
                container.hide();
            }
        });
        // AFTER SEARCH BY BATCH TOKEN, CLICK ANOTHER SPACE AND HIDE THE TOKEN CONTAINER :: END


    });
</script>
@stop
