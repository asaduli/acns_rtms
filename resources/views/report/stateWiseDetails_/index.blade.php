@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.STATE_WISE_DETAILS')
            </div>
            @if(!empty($recruitArr))
            @if(!$recruitArr->isEmpty())
            <div class="actions">
                <?php $oparator = (count($_GET)) ? '&' : '?'; ?>
                <a class="btn btn-md green-seagreen vcenter" target="_blank" href="{!! URL::full().$oparator.'view=print' !!}">
                    <span class="tooltips" title="@lang('label.PRINT')"><i class="fa fa-print"></i> </span> 
                </a>
                <a class="btn btn-warning vcenter" href="{!! URL::full().$oparator.'view=pdf' !!}">
                    <span class="tooltips" title="@lang('label.PDF_DOWNLOAD')"><i class="fa fa-file-pdf-o"></i></span>
                </a>
            </div>
            @endif
            @endif
        </div>
        <div class="portlet-body">

            <!-- Begin Filter-->
            {!! Form::open(array('group' => 'form', 'url' => 'stateWiseDetails/filter','class' => 'form-horizontal')) !!}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4"
                               for="trainingYearId">@lang('label.TRAINING_YEAR'):<span class="text-danger"> *</span></label>
                        @if(Auth::user()->group_id == '8') <!--check pl Cmdr -->
                        <div class="col-md-8">
                            <div class="control-label"></div> <strong> {{$trainingYearInfo->name}}
                            </strong>
                            {!! Form::hidden('training_year_id', $trainingYearInfo->id, ['id' => 'trainingYearId']) !!}
                        </div>
                        @else
                        <div class="col-md-8">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' =>'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                        @endif<!--check pl Cmdr -->
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('batch_id', $batchList, Request::get('batch_id'), ['class' =>
                            'form-control
                            js-source-states', 'id' => 'batchId']) !!}
                            <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                        </div>
                    </div>
                </div>

                <?php $endRow = 0; ?>

                @if(in_array(Auth::user()->group_id, ['1','2','3']))
                <?php $endRow = 1; ?>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="centerId">@lang('label.CENTER'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>
                            'form-control
                            js-source-states', 'id' => 'centerId']) !!}
                            <span class="text-danger">{{ $errors->first('center_id') }}</span>
                        </div>
                    </div>
                </div>
                @endif
                @if($endRow=='1')    
            </div>
            <div class="row">
                @endif  
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="termId">@lang('label.TERM'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('term_id', $termList, Request::get('term_id'), ['class' => 'form-control js-source-states', 'id' => 'termId']) !!}
                            <span class="text-danger">{{ $errors->first('term_id') }}</span>
                        </div>
                    </div>
                </div>
                @if($endRow=='0')    
            </div>
            <div class="row">
                @endif  

                @if(Auth::user()->group_id != '8') <!--check pl Cmdr -->
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="platoonId">@lang('label.PLATOON'):<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('platoon_id', $platoonList, Request::get('platoon_id'), ['class' =>'form-control js-source-states', 'id' => 'platoonId']) !!}
                            <span class="text-danger">{{ $errors->first('platoon_id') }}</span>
                        </div>
                    </div>
                </div>
                @else
                <?php
                $endRow = 3;
                ?>
                {!! Form::hidden('platoon_id', Request::get('platoon_id'), ['id' => 'platoonId'])!!}
                @endif
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="dateOfState">@lang('label.DATE_OF_STATE') :<span class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            <div class="input-group date datepicker" data-date-start-date="" data-date-end-date="{!! date('Y-m-d') !!}" style="z-index: 999 !important;">
                                {!! Form::text('date_of_state',  !empty(Request::get('date_of_state')) ? Request::get('date_of_state') : date('Y-m-d'), ['id'=> 'dateOfState', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) !!} 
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
                @if($endRow=='1')    
            </div>
            <div class="row">
                @endif  
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="control-label col-md-8" for="onParade">@lang('label.ON_PARADE') :</label>
                        <div class="col-md-2">
                            <div class="md-checkbox has-success">
                                {!! Form::checkbox('on_parade', 1, empty(Request::get('on_parade')) ? false : true, array('id'=>'onParade')) !!}
                                <label for="onParade">
                                    <span class="inc"></span>
                                    <span class="check" id="onParadeCheck"></span>
                                    <span class="box" id="onParadeBox"></span></label>
                            </div>
                            <br />
                            <div>
                                <span class="text-danger">{{ $errors->first('on_parade') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @if($endRow=='0')    
            </div>
            <div class="row">
                @endif  
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="absentId">@lang('label.ABSENT') :</label>
                        <div class="col-md-8">
                            <span class="multiselect-native-select">
                                {!! Form::select('absent_id[]', $absentList, $absentIds, [ 'class' => 'mt-multiselect btn btn-default', 'id' => 'absentId', 'multiple' , 'data-width' => '100%']) !!}
                            </span>
                        </div>
                        <div>
                            <span class="text-danger">{{ $errors->first('absent_id') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-md green filter-submit margin-bottom-20">
                        <i class="fa fa-search"></i> @lang('label.GENERATE')
                    </button>
                </div>
            </div>
            {!! Form::close() !!}
            <!-- End Filter -->

            <div class="row">
                <div id="reportBody">
                    @if($request->generate == 'true')
                    <div class="col-md-12">
                        <div  class="sample webkit-scrollbar" style="max-height: 550px;">
                            <table class="table table-bordered table-hover table-head-fixer-color" id="fixTable">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="vcenter">@lang('label.SL_NO')</th>
                                        <th rowspan="2" class="vcenter text-center">@lang('label.PHOTO')</th>
                                        <th rowspan="2" class="vcenter text-center">@lang('label.RECRUIT_NO')</th>
                                        <th rowspan="2" class="vcenter">@lang('label.NAME')</th>
                                        <th rowspan="2" class="text-center vcenter">@lang('label.ARMS_SERVICE')</th>
                                        <th rowspan="2" class="vcenter text-center">@lang('label.ON_PARADE')</th>
                                        <th class="vcenter text-center" colspan="4">@lang('label.ABSENT')</th>
                                    <tr>
                                        @if(!empty($rctStateArr))
                                        @foreach($rctStateArr as $id => $state)
                                        @if($id > 1)
                                        <th class="vcenter text-center">{!! $state !!}</th>
                                        @endif
                                        @endforeach
                                        @endif
                                    </tr>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(!empty($recruitArr))
                                    @if(!$recruitArr->isEmpty())
                                    <?php $sl = 0; ?>
                                    @foreach($recruitArr as $target)
                                    <tr>
                                        <td class="vcenter">{!! ++$sl !!}</td>
                                        <td class="vcenter text-center">
                                            @if(!empty($target['photo']))
                                            <img width="50" height="auto" src="{!! URL::to('/') !!}/public/uploads/recruit/{!! $target['photo'] !!}" alt="{!! $target['name']!!}"/>
                                            @else
                                            <img width="50" height="auto" src="{!! URL::to('/') !!}/public/img/unknown.png" alt="{!! $target['name'] !!}"/>
                                            @endif
                                        </td>
                                        <td class="vcenter text-center">{!! $target['recruit_no'] !!}</td>
                                        <td class="vcenter">{!! $target['full_name'] !!}</td>
                                        <td class="vcenter text-center">{!! $target['arms_service']  !!}</td>
                                        @if(!empty($rctStateArr))
                                        @foreach($rctStateArr as $stateId => $val)
                                            <?php
                                            $glyphicon = $textColor = '';
                                            if (!empty($rectStateList[$target['id']])) {
                                                if (!empty($rctStateInfo)) {
                                                    $glyphicon = ($stateId == $rectStateList[$target['id']] ? 'glyphicon glyphicon-ok' : 'glyphicon glyphicon-remove');
                                                    $textColor = ($stateId == $rectStateList[$target['id']] ? 'text-primary' : 'text-danger');
                                                }
                                            }
                                            ?>
                                        <td class="text-center vcenter">
                                            @if(!empty($rctStateInfo)) 
                                            <span class="{!! $glyphicon.' '. $textColor !!}  " > </span>
                                            @endif
                                        </td>
                                        @endforeach
                                        @endif
                                    </tr>
                                    @endforeach
                                    <!--end foreach recruitArr--> 
                                    @endif
                                    @else
                                    <tr>
                                        <td colspan="10" class="vcenter">@lang('label.RECRUIT_NOT_AVAILABLE')</td>
                                    </tr>
                                    @endif
                                    <!--end check recruitArr--> 
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {
        $('#absentId').multiselect({
            includeSelectAllOption: true,
        });
        
        $("#fixTable").tableHeadFixer({
            "left": 7
        });
        // start scrollbar //
        $('.sample').floatingScrollbar();

        $(document).on("change", "#trainingYearId", function () {

            $('#batchId').html('<option value="0">@lang("label.SELECT_BATCH_OPT")</option>');
            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#termId').html('<option value="0">@lang("label.SELECT_TERM_OPT")</option>');
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            $('#reportBody').html('');

            var trainingYearId = $("#trainingYearId").val();
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('stateWiseDetails/getBatch')}}",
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
            });//ajax
        });

        //get center and term
        $(document).on("change", "#batchId,#centerId", function () {

            //            $('#centerId').html('<option value="0">@lang("label.SELECT_CENTER_OPT")</option>');
            $('#termId').html('<option value="0">@lang("label.SELECT_TERM_OPT")</option>');
            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            $('#reportBody').html('');

            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('stateWiseDetails/getCenterTerm')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.term != '') {
                        $('#termId').html(res.term);
                        $('.js-source-states').select2();
                    }

                    if (res.center != '') {
                        $('#centerId').html(res.center);
                        $('.js-source-states').select2();
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on("change", "#termId", function () {

            $('#platoonId').html('<option value="0">@lang("label.SELECT_PLATOON_OPT")</option>');
            $('#reportBody').html('');

            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            $.ajax({
                url: "{{ URL::to('stateWiseDetails/getPlatoon')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    center_id: centerId,
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    if (res.platoon != '') {
<?php
if (Auth::user()->group_id == '8') {
    ?>
                            $('#platoonId').val(res.platoon);
    <?php
} else {
    ?>
                            $('#platoonId').html(res.platoon);
                            $('.js-source-states').select2();
    <?php
}
?>
                    }
                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
                    toastr.error('@lang("label.SOMETHING_WENT_WRONG")', 'Error', options);
                    App.unblockUI();
                }
            });//ajax
        });


        //            $('#absentId').on('click', function () {
        //                $('#absentId').multiselect('selectAll', false);
        //                $('#absentId').multiselect('updateButtonText');
        //            });

    });
</script>
@stop
