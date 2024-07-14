@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    @include('layouts.flash')
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.CONFIGURATION')
            </div>
        </div>

        <div class="portlet-body">
            {!! Form::open(array('group' => 'form', 'url' => '#','class' => 'form-horizontal','id' => 'submitForm')) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label col-md-4" for="trainingYearId">@lang('label.TRAINING_YEAR') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4" id="preTerm">
                            {!! Form::select('training_year_id', $trainingYearList, Request::get('training_year_id'), ['class' => 'form-control js-source-states', 'id' => 'trainingYearId']) !!}
                            <span class="text-danger">{{ $errors->first('training_year_id') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            <div id="showBatch" >
                                {!! Form::select('batch_id', $batchList, null,  ['class' => 'form-control js-source-states', 'id' => 'batchId']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>
                    </div>
                    {{-- @if(in_array(Auth::user()->group_id, ['1','2','3']))
                    <div class="form-group">
                        <label class="control-label col-md-4" for="centerId">@lang('label.CENTER'):<span class="text-danger"> *</span></label>
                        <div class="col-md-4">
                            {!! Form::select('center_id', $centerList, Request::get('center_id'), ['class' =>'form-control js-source-states', 'id' => 'centerId']) !!}
                            <span class="text-danger">{{ $errors->first('center_id') }}</span>
                        </div>
                    </div>
                    @endif --}}
                    @if(!empty(Auth::user()->center_id))
                    {!! Form::hidden('center_id',Auth::user()->center_id,['id'=>'centerId']) !!}
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div id="showSubject"></div>
                </div>
            </div>
            <div id="data">
            </div>
            {!! Form::close() !!}
        </div>
    </div>

</div>
<script type="text/javascript">
    $(function () {
        $(document).on("change", "#trainingYearId", function () {
            var trainingYearId = $("#trainingYearId").val();
            $('#showCenter').html('');
            $.ajax({
                url: "{{ URL::to('/configuration/getBatch')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    training_year_id: trainingYearId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#showBatch').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
            });//ajax
        });
        $(document).on("change", "#batchId,#centerId", function () {
            var trainingYearId = $("#trainingYearId").val();
            var batchId = $("#batchId").val();
            var centerId = $("#centerId").val();
            $('#showSubject').html('');
            $.ajax({
                url: "{{ URL::to('/configuration/getCenterSubject')}}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    batch_id: batchId,
                    training_year_id: trainingYearId,
                    center_id: centerId
                },
                beforeSend: function () {
                    App.blockUI({boxed: true});
                },
                success: function (res) {
                    $('#centerId').html(res.center);
                    if (res.subject != '') {
                        $('#showSubject').html(res.subject);
                    }
                    $(".js-source-states").select2();
                    $('.tooltips').tooltip();

                    App.unblockUI();
                },
                error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                }
            });//ajax
        });

        $(document).on('click', '.button-submit', function (e) {
            e.preventDefault();
            var form_data = new FormData($('#submitForm')[0]);

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, Cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{URL::to('configuration/saveSubject')}}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function (res) {
                            toastr.success(res, '@lang("label.THE_PASS_MARK_HAS_BEEN_SUCCESSFULLY_SET")', options);
                            var trainingYearId = $("#trainingYearId").val();
                            var batchId = $("#batchId").val();
                            var centerId = $("#centerId").val();
                            $('#showSubject').html('');
                            $.ajax({
                                url: "{{ URL::to('/configuration/getCenterSubject')}}",
                                type: "POST",
                                dataType: "json",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    batch_id: batchId,
                                    training_year_id: trainingYearId,
                                    center_id: centerId
                                },
                                beforeSend: function () {
                                    App.blockUI({boxed: true});
                                },
                                success: function (res) {
                                    $('#centerId').html(res.center);
                                    if (res.subject != '') {
                                        $('#showSubject').html(res.subject);
                                    }
                                    $(".js-source-states").select2();
                                    $('.tooltips').tooltip();

                                    App.unblockUI();
                                },
                                error: function (jqXhr, ajaxOptions, thrownError) {
//                    App.unblockUI();
                                }
                            });//ajax
                        },
                        error: function (jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;

                                $.each(errors.pass, function (key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                $.each(errors.event, function (k, v) {
                                    errorsHtml += '<li>' + v + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }

            });

        });
    });
</script>
@stop
