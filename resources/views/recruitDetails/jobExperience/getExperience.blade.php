<div class="modal-header clone-modal-header">
    <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')">Close</button>
    <h4 class="modal-title">
        {{ empty($request->gov_job_ex_id)? __('label.ADD_RECRUIT_GOV_JOB_EXP') : __('label.UPDATE_RECRUIT_GOV_JOB_EXP')}}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'recruitJobExperience')) }}
{{csrf_field()}}
<div class="modal-body">

    @if($jobExperienceCount <= 0)
    <div class="form-group">
        <label class="col-md-4 control-label">{{ Form::radio('applicable',1,true,['class'=>'','id'=>'applicableId']) }} @lang('label.APPLICABLE')</label>
        <label class="col-md-4 control-label">{{ Form::radio('applicable',2,false,['class'=>'','id'=>'notApplicableId']) }} @lang('label.NOT_APPLICABLE') </label>
    </div>
    @endif
    <div id="gobExhideId">
        <div class="form-group">
            <label class="col-md-4 control-label">@lang('label.INSTITUTE_NAME'):<span class="text-danger"> *</span></label>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-btn">
                        {{ Form::text('institute_name',isset($prevRecruitExperienceData->institute_name)? $prevRecruitExperienceData->institute_name :null,['class'=>'form-control','id'=>'instituteNameId']) }}
                        {{ $errors->institute_name }}
                    </span>
                </div>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label">@lang('label.APPOINTMENT'):<span class="text-danger"> *</span></label>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-btn">
                        {{ Form::text('appointment',isset($prevRecruitExperienceData->appointment)? $prevRecruitExperienceData->appointment : null,['class'=>'form-control','id'=>'appointmentId']) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4" for="fromDateId">@lang('label.FROM_DATE') :</label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('from_date',isset($prevRecruitExperienceData->from_date)? $prevRecruitExperienceData->from_date : null, ['id'=> 'fromDateId', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="fromDateId">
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
            <label class="control-label col-md-4" for="toDateId">@lang('label.TO_DATE'):</label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('to_date',isset($prevRecruitExperienceData->to_date)? $prevRecruitExperienceData->to_date : null, ['id'=> 'toDateId', 'class' => 'form-control', 'placeholder' => 'yyyy-mm-dd', 'readonly' => '']) }} 
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="toDateId">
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
            <label class="col-md-4 control-label">@lang('label.REMARKS'):</label>
            <div class="col-md-6">
                <div class="input-group">

                    {{ Form::textarea('remarks',isset($prevRecruitExperienceData->remarks)? $prevRecruitExperienceData->remarks :null,['class'=>'form-control','id'=>'remarksId', 'rows' => 5, 'cols' =>40]) }}
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($prevRecruitExperienceData->recruit_id)? $prevRecruitExperienceData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="gov_job_ex_id" value="{{!empty($prevRecruitExperienceData->id)? $prevRecruitExperienceData->id:''}}" id="GovJobExpId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-5">
        <button type="button" class="btn grey-salsa btn-outline" data-dismiss="modal">Close</button>
        <button type="button" class="btn green getrecruitExperience" name="{!!($request->type == 'Create')?  __('label.SAVE'): __('label.UPDATE') !!}">
            <i class="fa fa-check"></i>
            {{ empty($request->gov_job_ex_id)?  __('label.SAVE'): __('label.UPDATE')}}
        </button>
    </div>

</div>
<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
{{ Form::close() }}
<script type="text/javascript">
    $(document).ready(function () {
        // Hide displayed paragraphs
        $("#notApplicableId").on('click', function () {
            $("#gobExhideId").hide();
        });
        $("#applicableId").on('click', function () {
            $("#gobExhideId").show();
        });
    });
</script>
    