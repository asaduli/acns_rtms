<div class="modal-header clone-modal-header">
    <button type="button" data-dismiss="modal" tabindex="-1" class="btn red pull-right">@lang('label.CLOSE')</button>
    <h4 class="modal-title">
        {{ empty($request->skill_id)? __('label.ADD_RECRUIT_SKILL') : __('label.UPDATE_RECRUIT_SKILL')}}
    </h4>
</div>
{{ Form::open(array('role' => 'form', 'url' => '', 'class' => 'form-horizontal form-row-seperated', 'id'=>'recruitSkillInformation')) }}
{{csrf_field()}}
<div class="modal-body">
    <div class="form-group">

            <label class="col-md-4 control-label" for="recSkillId">@lang('label.RECRUIT_SKILL'): <span class='text-danger'>*</span></label>
            <div class="col-md-7 " >
                {!! Form::select('rec_skill_id', $rectSkillArr, isset($prevRecruitSkillData->rec_skill_id)? $prevRecruitSkillData->rec_skill_id : null, ['class' => 'form-control js-source-states', 'id' => 'recSkillId','tabindex'=>'1']) !!}
            </div>

    </div>
    <div id="showSkillInfo" style="display: none;">
        <div class="form-group">
            <label class="col-md-4 control-label" for="awardInst">@lang('label.AWARD_INST'):</label>
            <div class="col-md-7">
                {!! Form::text('award_inst',isset($prevRecruitSkillData->award_inst)? $prevRecruitSkillData->award_inst : null,['class'=>'form-control','id'=>'awardInst','tabindex'=>'2']) !!}
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="achievement">@lang('label.ACHIEVEMENT'):</label>
            <div class="col-md-7">
                {!! Form::text('achievement',isset($prevRecruitSkillData->achievement)? $prevRecruitSkillData->achievement : null,['class'=>'form-control','id'=>'achievement','tabindex'=>'3']) !!}
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="skillLevelId">@lang('label.SKILL_LEVEL'):</label>
            <div class="col-md-7">
                {!! Form::select('level', $levelArr, isset($prevRecruitSkillData->level) ? $prevRecruitSkillData->level : null, ['class'=>'form-control', 'id'=>'skillLevelId', 'tabindex'=>'4']) !!}
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="remarks">@lang('label.REMARKS'):</label>
            <div class="col-md-7">
                {!! Form::textarea('remarks',isset($prevRecruitSkillData->remarks)? $prevRecruitSkillData->remarks : null,['class'=>'form-control','id'=>'remarks', 'rows' => 5, 'cols' =>40,'tabindex'=>'4']) !!}
            </div>
        </div>
    </div>

    <input type="hidden" name="recruit_id" value="{{!empty($prevRecruitSkillData->recruit_id)? $prevRecruitSkillData->recruit_id :$request->recruit_id}}" id="recruitId"/>
    <input type="hidden" name="skill_id" value="{{!empty($prevRecruitSkillData->id)? $prevRecruitSkillData->id :''}}" id="skillId"/>
</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-6">
        <button type="button" data-dismiss="modal" tabindex="5" class="btn dark btn-outline center-align">@lang('label.CLOSE')</button>
        <button type="button" class="btn green getrecruitSkill" tabindex="6" name="{!! ($request->type == 'Create')?  __('label.SAVE'): __('label.UPDATE') !!}"><i class="fa fa-check"></i>
            {{   empty($request->rec_skill_id)?  __('label.SAVE'): __('label.UPDATE')}}
        </button>
    </div>

</div>
{{ Form::close() }}
<script type="text/javascript">
//    document.querySelector('[tabindex="-1"]').focus();

    $(document).ready(function () {
        $('select').on("select2:close", function () {
            $(this).focus();
        });

        // START:: if any skill is inserted in database
<?php if (!empty($request->skill_id)) { ?>
            $("#showSkillInfo").show();
<?php } ?>
        // END:: if any skill is inserted in database


        $("#recSkillId").on('change', function () {
            var skillId = $(this).val();

            if (skillId == '0') {
                $("#showSkillInfo").hide();
            } else {
                $("#showSkillInfo").show();
            }

        });
    });
</script>
