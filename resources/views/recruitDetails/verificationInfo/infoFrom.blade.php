<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {!! empty($request->verification_info_id) ? __('label.ADD_VERIFICATION_INFORMATION') : __('label.UPDATE_VERIFICATION_INFORMATION') !!}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'verifactionInfo')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">
        <label class="col-md-4 control-label" for="sendingDate">@lang('label.SENDING_DATE'):<span class="text-danger">*</span></label>
        <div class="col-md-6">
            <div class="input-group date datepicker">
                {{ Form::text('sending_date',isset($existingData->sending_date)? $existingData->sending_date : null, ['id'=> 'sendingDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                <span class="input-group-btn">
                    <button class="btn default reset-date" type="button" remove="sendingDate">
                        <i class="fa fa-times"></i>
                    </button>
                    <button class="btn default date-set" type="button">
                        <i class="fa fa-calendar"></i>
                    </button>
                </span>
            </div>
            <div>

            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-md-4" for="receivedDate">@lang('label.RECEIVED_DATE'):</label>
        <div class="col-md-6">
            <div class="input-group date datepicker">
                {{ Form::text('received_date',isset($existingData->received_date)? $existingData->received_date : null, ['id'=> 'receivedDate', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                <span class="input-group-btn">
                    <button class="btn default reset-date" type="button" remove="receivedDate">
                        <i class="fa fa-times"></i>
                    </button>
                    <button class="btn default date-set" type="button">
                        <i class="fa fa-calendar"></i>
                    </button>
                </span>
            </div>
            <div>

            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-4 control-label" for="status">@lang('label.STATUS'):</label>
        <div class="col-md-6">
            {!! Form::select('status', $verificationStatusArr,isset($existingData->status)? $existingData->status :  null, ['class' => 'form-control js-source-states', 'id' => 'status']) !!}
        </div>
    </div>
    <div id="showRemarks" style="display: none;">
        <div class="form-group">
            <label class="col-md-4 control-label" for="remarks">@lang('label.REMARKS'):<span class="text-danger">*</span></label>
            <div class="col-md-6">
                {!! Form::textarea('remarks',isset($existingData->remarks)? $existingData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40]) !!}
            </div>
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($existingData->recruit_id)? $existingData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="verification_info_id" value="{{!empty($existingData->id)? $existingData->id :''}}" id="verificationInfoId"/>
</div>
<div class="text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green" id="infoButtonSubmit"><i class="fa fa-check"></i>
            {!! empty($request->verification_info_id) ? __('label.SAVE'): __('label.UPDATE') !!}
        </button>
    </div>
</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}
<script type="text/javascript">
            $(document).ready(function() {
    // START:: if staus is inserted in database as 2
<?php
if(!empty($existingData->status)){
if ($existingData->status == '2') {
?>
    $("#showRemarks").show();
<?php
}
}
?>
    // END:: if staus is inserted in database as 2


    $("#status").on('change', function() {
    var status = $(this).val();
            if (status == '2') {
    $("#showRemarks").show();
    } else {
    $("#showRemarks").hide();
    }

    });
    });
</script>