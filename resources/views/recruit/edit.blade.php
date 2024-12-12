@extends('layouts.default.master')
@section('data_count')
<div class="col-md-12">
    <div class="portlet box green">
        <div class="portlet-title">
            <div class="caption">
                <i class="fa fa-user"></i>@lang('label.EDIT_RECRUIT')
            </div>
        </div>
        <div class="portlet-body form">
            {!! Form::model($target, ['route' => array('recruit.update', $target->id), 'method' => 'PATCH', 'files'=> true, 'class' => 'form-horizontal'] ) !!}
            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
            {{csrf_field()}}
            <div class="form-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="batchId">@lang('label.BATCH') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('batch_id', $batchList, null, ['id' => 'batchId', 'class' => 'form-control js-source-states', 'tabindex'=>'1']) !!}
                                <span class="text-danger">{{ $errors->first('batch_id') }}</span>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="appointmentId">@lang('label.APPOINTMENT') :</label>
                            <div class="col-md-8">
                                {!! Form::select('appointment_id', $appointmentArr, null, ['id' => 'appointmentId', 'class' => 'form-control js-source-states', 'tabindex'=>'1']) !!}
                                <span class="text-danger">{{ $errors->first('appointment_id') }}</span>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="armsSvcId">@lang('label.ARMS_SERVICES') :</label>
                            <div class="col-md-8">
                                {!! Form::select('arms_svc_id', $armsServiceList, null, ['id' => 'armsSvcId', 'class' => 'form-control js-source-states', 'tabindex'=>'2']) !!}
                                <span class="text-danger">{{ $errors->first('arms_svc_id') }}</span>
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label col-md-4" for="bruId">@lang('label.BRU_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('bru_id', $bruArr, null, ['id' => 'bruId', 'class' => 'form-control js-source-states', 'tabindex'=>'3']) !!}
                                <span class="text-danger">{{ $errors->first('bru_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="tradeId">@lang('label.TRADE') :</label>
                            <div class="col-md-8">
                                {!! Form::select('trade_id', [null => null] + $tradeArr, $target->recruitToTrade?->trade_id, ['id' => 'tradeId', 'class' => 'form-control js-source-states', 'tabindex'=>'3']) !!}
                                <span class="text-danger">{{ $errors->first('trade_id') }}</span>
                                <div class="clearfix margin-top-10">
                                    <span class="label label-info"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
                                    @lang('label.RECRUITS_OF_UNALLOCATED_TRADE_WILL_PARTICIPATE_IN_TRADE_DISTRIBUTION')
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="recruitNo">@lang('label.RECRUIT_NO') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('recruit_no', null, ['id'=> 'recruitNo', 'class' => 'form-control integer-decimal-only', 'autocomplete' => 'off', 'tabindex'=>'4']) !!}
                                <span class="text-danger">{{ $errors->first('recruit_no') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="armyNo">@lang('label.ARMY_NO') :</label>
                            <div class="col-md-8">
                                {!! Form::text('army_no', null, ['id'=> 'armyNo', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'5']) !!}
                                <span class="text-danger">{{ $errors->first('army_no') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="fullName">@lang('label.FULL_NAME') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::text('full_name', null, ['id'=> 'fullName', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'6']) !!}
                                <span class="text-danger">{{ $errors->first('full_name') }}</span>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="nickName">@lang('label.NICK_NAME') :</label>
                            <div class="col-md-8">
                                {!! Form::text('nick_name', null, ['id'=> 'nickName', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'7']) !!}
                                <span class="text-danger">{{ $errors->first('nick_name') }}</span>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="dateOfBirth">@lang('label.DATE_OF_BIRTH') :</label>
                            <div class="col-md-8">
                                <div class="input-group date datepicker">
                                    {!! Form::text('date_of_birth', null, ['id'=> 'dateOfBirth', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly', 'tabindex'=>'8']) !!}
                                    <span class="input-group-btn">
                                        <button class="btn default reset-date" type="button" remove="dateOfBirth">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <button class="btn default date-set" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                                </div>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="nidNo">@lang('label.NID_NO') :</label>
                            <div class="col-md-8">
                                {!! Form::text('nid_no', null, ['id'=> 'nidNo', 'class' => 'form-control integer-decimal-only', 'autocomplete' => 'off', 'tabindex'=>'9']) !!}
                                <span class="text-danger">{{ $errors->first('nid_no') }}</span>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="birthCertificateNo">@lang('label.BIRTH_CERTIFICATE_NO') :</label>
                            <div class="col-md-8">
                                {!! Form::text('birth_certificate_no', null, ['id'=> 'birthCertificateNo', 'class' => 'form-control integer-decimal-only', 'autocomplete' => 'off', 'tabindex'=>'10']) !!}
                                <span class="text-danger">{{ $errors->first('birth_certificate_no') }}</span>
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label col-md-4" for="religionId">@lang('label.RELIGION') :<span class="text-danger"> *</span></label>
                            <div class="col-md-8">
                                {!! Form::select('religion_id', $religionList, null, ['id' => 'religionId', 'class' => 'form-control js-source-states', 'tabindex'=>'11']) !!}
                                <span class="text-danger">{{ $errors->first('religion_id') }}</span>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="bloodGroupId">@lang('label.BLOOD_GROUP') :</label>
                            <div class="col-md-8">
                                {!! Form::select('blood_group_id', $bloodGroupList, null, ['id' => 'bloodGroupId', 'class' => 'form-control js-source-states', 'tabindex'=>'11']) !!}
                                <span class="text-danger">{{ $errors->first('blood_group_id') }}</span>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="email">@lang('label.EMAIL') :</label>
                            <div class="col-md-8">
                                {!! Form::email('email', null, ['id'=> 'email', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'12']) !!}
                                <span class="text-danger">{{ $errors->first('email') }}</span>
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label col-md-4" for="mobileNo">@lang('label.PHONE') :</label>
                            <div class="col-md-8">
                                {!! Form::text('mobile_no', null, ['id'=> 'mobileNo', 'class' => 'form-control integer-decimal-only', 'autocomplete' => 'off', 'tabindex'=>'13']) !!}
                                <span class="text-danger">{{ $errors->first('mobile_no') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-4" for="height">@lang('label.HEIGHT') :</label>
                            <div class="col-md-8">
                                <div class="input-group bootstrap-touchspin width-inherit">
                                    <span class="input-group-addon bootstrap-touchspin-prefix">@lang('label.FT')</span>
                                    {!! Form::text('height_feet', null, ['id'=> 'heightFeet', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                    <span class="input-group-addon bootstrap-touchspin-postfix">@lang('label.INCH')</span>
                                    {!! Form::text('height_inch', null, ['id'=> 'heightInch', 'class' => 'form-control integer-decimal-only text-input-width-100-per']) !!}
                                </div>
                                <span class="text-danger">{{ $errors->first('height_feet') }}</span>
                                @if($errors->first('height_feet'))
                                    <br>
                                @endif
                                <span class="text-danger">{{ $errors->first('height_inch') }}</span>
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="transferred">@lang('label.TRANSFERRED_UNIT') :</label>
                            <div class="col-md-8">
                                {!! Form::text('transferred_unit', null, ['id'=> 'transferred', 'class' => 'form-control interger-decimal-only', 'autocomplete' => 'off', 'tabindex'=>'15']) !!}
                                <span class="text-danger">{{ $errors->first('transferred_unit') }}</span>
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="indentificationMark">@lang('label.IDENTIFICATION_MARK') :</label>
                            <div class="col-md-8">
                                {!! Form::text('indentification_mark', null, ['id'=> 'indentificationMark', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'16']) !!}
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="cast">@lang('label.CAST') :</label>
                            <div class="col-md-8">
                                {!! Form::text('cast', null, ['id'=> 'cast', 'class' => 'form-control', 'autocomplete' => 'off', 'tabindex'=>'17']) !!}
                            </div>
                        </div> --}}

                        {{-- <div class="form-group">
                            <label class="control-label col-md-4" for="interviewTaken">@lang('label.INTERVIEW_TAKEN') :</label>
                            <div class="col-md-8 checkbox-center md-checkbox has-success">
                                {!! Form::checkbox('interview_taken', 1, null, ['id' => 'interviewTaken', 'class'=> 'md-check']) !!}
                                <label for="interviewTaken">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label>
                                <span class="text-success">@lang('label.PUT_TICK_TO_MARK_AS_INTERVIEW_IS_TAKEN')</span>
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label col-md-4" for="player">@lang('label.PLAYER') :</label>
                            <div class="col-md-8 checkbox-center md-checkbox has-success">
                                {!! Form::checkbox('is_player', 1, null, ['id' => 'player', 'class'=> 'md-check']) !!}
                                <label for="player">
                                    <span class="inc"></span>
                                    <span class="check mark-caheck"></span>
                                    <span class="box mark-caheck"></span>
                                </label>
                                <h6 class="text-success">@lang('label.PUT_TICK_MARK_IF_THIS_RECRUIT_ADMITTED_AS_A_PLAYER')</h6>
                            </div>
                        </div>

                        {{-- <div class="form-group interview-remarks">
                            <label class="control-label col-md-4" for="interviewRemarks">@lang('label.INTERVIEW_REMARKS') :</label>
                            <div class="col-md-8">
                                {!! Form::textarea('interview_remarks', null, ['id'=> 'interviewRemarks', 'class' => 'form-control', 'autocomplete' => 'off', 'size' => '50x5']) !!}
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('label.STATUS') :</label>
                            <div class="col-md-8">
                                {!! Form::select('status', ['1' => __('label.ACTIVE'), '2' => __('label.INACTIVE')], '1', ['id' => 'status', 'class' => 'form-control js-source-states-2', 'tabindex'=>'18']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="fileinput fileinput-new" data-provides="fileinput" tabindex="19">
                            <div class="fileinput-preview thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;">
                                @if ($target->photo)
                                <img src="{{URL::to('/')}}/public/uploads/recruit/{{$target->photo}}" alt="photo" style="max-width: 200px; max-height: auto;">
                                @else
                                <img src="{{URL::to('/')}}/public/img/unknown.png" alt="photo" style="max-width: 200px; max-height: auto;">
                                @endif
                            </div>
                            <div>
                                <span class="btn red btn-outline btn-file">
                                    <span class="fileinput-new"> Select image </span>
                                    <span class="fileinput-exists"> Change </span>
                                    {!! Form::file('photo', null, ['id'=> 'photo']) !!}
                                </span>
                                <a href="javascript:;" class="btn red fileinput-exists" data-dismiss="fileinput"> Remove </a>
                            </div>
                        </div>
                        <div class="clearfix margin-top-10">
                            <span class="label label-danger">@lang('label.NOTE')</span> @lang('label.USER_IMAGE_FOR_IMAGE_DESCRIPTION')
                        </div>
                    </div>


                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-offset-4 col-md-8">
                        <button class="btn btn-circle green" type="submit" tabindex="20">
                            <i class="fa fa-check"></i> @lang('label.SUBMIT')
                        </button>
                        <a href="{{ URL::to('recruit'.Helper::queryPageStr($qpArr)) }}" class="btn btn-circle btn-outline grey-salsa">@lang('label.CANCEL')</a>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<script type="text/javascript">
    $(function () {

        // $('#interviewTaken').on('click', function () {
        //     if ($(this).is(":checked")) {
        //         $(".interview-remarks").show();
        //     } else {
        //         $("#interviewRemarks").val('');
        //         $(".interview-remarks").hide();
        //     }
        // });
        // $('#interviewTaken').trigger('click');

        $('#tradeId').select2({
            placeholder: "{{ __('label.SELECT_TRADE_OPT') }}",
        });
    });
</script>
@stop
