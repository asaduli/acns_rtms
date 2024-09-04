@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-line-chart"></i>@lang('label.EDIT_PUNISHMENT_RECORD_FOR_A_RECRUIT')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('recruitPunishment.update', $target->id), 'method' => 'PATCH', 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-offset-1 col-md-7" id="punishmentEntry">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('recruit_id', [$recruit->id => $recruit->recruit_no], $recruit->id, [
                                    'disabled',
                                    'id' => 'recruitId',
                                    'class' => 'form-control js-source-states',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('recruit_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="date">@lang('label.DATE') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker">
                                    {!! Form::text('date', null, [
                                        'id' => 'date',
                                        'class' => 'form-control',
                                        'placeholder' => 'yyyy-mm-dd',
                                        // 'readonly',
                                        'autocomplete' => 'off',
                                        'tabindex' => '8',
                                    ]) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="date">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('date') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="punishmentId">@lang('label.PUNISHMENT') :<span
                                    class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('punishment_id', $punishmentIdArr, null, [
                                    'id' => 'punishmentId',
                                    'class' => 'form-control js-source-states',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('punishment_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="remarks">@lang('label.REMARKS') :</label>
                            <div class="col-md-8">
                                {!! Form::textarea('remarks', null, [
                                    'id' => 'remarks',
                                    'class' => 'form-control',
                                    'autocomplete' => 'off',
                                    'rows' => '5',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('remarks') }}</span>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-7" id="punishmentRecord">
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('recruitPunishment'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script src="{{ asset('public/assets/global/plugins/gsap/gsap.min.js') }}"></script>
<script>

    function animate(){
        var timeline = gsap.timeline();

        if($('#punishmentEntry').is('.col-md-offset-1, .col-md-7')){
            timeline.to('#punishmentEntry', {
                marginLeft: 0,
                duration: 0.3,
                width: '41.66667%',
                onComplete: function(){
                    $(this.targets()[0]).removeClass('col-md-offset-1 col-md-7').removeAttr('style').addClass('col-md-5');
                }
            })
        }

        timeline.fromTo('#punishmentRecord', {
            y: '+5',
        },{
            y: 0,
            display: 'block',
            opacity: 1,
            duration: 0.2,
            onComplete: function(){
                $(this.targets()[0]).css({'border-left': '1px solid #c2c2c2'})
            }
        })
    }
    function revertAnimate(){
        $('#punishmentRecord').removeAttr('style').html('');
        gsap.to('#punishmentEntry', {
            marginLeft: '8.33333%',
            width: '58.33333%',
            onComplete: function(){
                $(this.targets()[0]).addClass('col-md-offset-1 col-md-7').removeAttr('style')
            }
        })
    }

    $(function(){
        $(document).on('change', '#date, #recruitId', function() {
            var recruitId = $('#recruitId').val();
            var date = $('#date').val();
            if(recruitId == '0'){
                revertAnimate()
            }

            if(recruitId != 0 && date){
                $.ajax({
                    url: `{!! URL::to('recruitPunishment/getPunishment?recruit_id=${recruitId}&date=${date}') !!}`,
                    type: "GET",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
                        gsap.set("#punishmentRecord", {display: 'none', opacity: 0});
                    },
                    success: function(res) {
                        $('#punishmentRecord').html(res.html);
                        animate();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        // var errorsHtml = '';
                        // if (jqXhr.status == 400) {
                        //     var errors = jqXhr.responseJSON.message;
                        //     $.each(errors, function(key, value) {
                        //         errorsHtml += '<li>' + value[0] + '</li>';
                        //     });
                        //     toastr.error(errorsHtml, jqXhr.responseJSON.heading, {
                        //         "closeButton": true,
                        //         "positionClass": "toast-top-right"
                        //     });
                        // } else if (jqXhr.status == 500) {
                        //     toastr.error(jqXhr.responseJSON.error.message, jqXhr.statusText, {
                        //         "closeButton": true,
                        //         "positionClass": "toast-top-right"
                        //     });
                        // } else if (jqXhr.status == 401) {
                        //     toastr.error(jqXhr.responseJSON.message, jqXhr.responseJSON
                        //     .heading, {
                        //         "closeButton": true,
                        //         "positionClass": "toast-top-right"
                        //     });
                        // }
                        // $(`#${filteredType}ThanaList`).html('0');
                    }
                });
            }
        });
    })

</script>
@stop
