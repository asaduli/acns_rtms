<div class="modal-header clone-modal-header">
    <button type="button" class="btn white pull-right tooltips" data-dismiss="modal" title="@lang('label.CLOSE_THIS_POPUP')">Close</button>
    <h4 class="modal-title">
        {{ $recruitHealthProfile->id ? __('label.UPDATE_RECRUIT_HEALTH_HISTORY') : __('label.ADD_RECRUIT_HEALTH_HISTORY')}}
    </h4>
</div>

{{ Form::open(array('role' => 'form', 'class' => 'form-horizontal form-row-seperated', 'id'=>'healthHistory')) }}

<div class="modal-body">
    @php($recruitHealthHistory = $recruitHealthProfile->health_history)

    {{-- present_disease --}}
    <div class="form-group col-md-12">
        <label class="control-label col-md-4">1. Currently any disease:</label>
        <div class="checkbox col-md-1 control-label">
            <label>
                <input name="present_disease.diseased" {{ $recruitHealthHistory->present_disease->diseased === true ? 'checked' : null }} value="true" type="radio"> Yes
            </label>
        </div>
        <div class="checkbox col-md-1 control-label">
            <label>
            <input name="present_disease.diseased" {{ $recruitHealthHistory->present_disease->diseased === false ? 'checked' : null }} value="false" type="radio"> No
            </label>
        </div>
        <div class="col-md-4">
            <input type="text" name="present_disease.disease_name" value="{{ $recruitHealthHistory->present_disease->disease_name }}" class="form-control" placeholder="Disease name">
        </div>
    </div>

    {{-- ongoing_medicine --}}
    <div class="form-group col-md-12">
        <label class="control-label col-md-4">2. Any Medicine that be taken regularly:</label>
        <div class="checkbox col-md-1 control-label">
            <label>
                <input name="ongoing_medicine.on_medication" {{ $recruitHealthHistory->ongoing_medicine->on_medication === true ? 'checked' : null }} value="true" type="radio"> Yes
            </label>
        </div>
        <div class="checkbox col-md-1 control-label">
            <label>
            <input name="ongoing_medicine.on_medication" {{ $recruitHealthHistory->ongoing_medicine->on_medication === false ? 'checked' : null }} value="false" type="radio"> No
            </label>
        </div>
        <div class="col-md-4">
            <input name="ongoing_medicine.medicine_name" type="text" class="form-control" value="{{ $recruitHealthHistory->ongoing_medicine->medicine_name }}" placeholder="Medicine name">
        </div>
    </div>

    {{-- previous_health_issue --}}
    <div class="form-group col-md-12">
        <label class="control-label col-md-4">3. Previouly, any Major health issue:</label>
        <div class="col-md-6">
            <input type="text" name="previous_health_issue" value="{{ $recruitHealthHistory->previous_health_issue }}" class="form-control">
        </div>
    </div>

    {{-- covid --}}
    <fieldset class="form-group col-md-12">
        <legend>4. Covid</legend>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">a. Affected by COVID:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="covid.affected_by_covid" value="true" {{ $recruitHealthHistory->covid->affected_by_covid === true ? 'checked' : null }} type="radio"> Yes
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="covid.affected_by_covid" value="false" {{ $recruitHealthHistory->covid->affected_by_covid === false ? 'checked' : null }} type="radio"> No
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">b. Shortness of breath:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="covid.shortness_of_breath" value="true" {{ $recruitHealthHistory->covid->shortness_of_breath === true ? 'checked' : null }} type="radio"> Yes
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="covid.shortness_of_breath" value="false" {{ $recruitHealthHistory->covid->shortness_of_breath === false ? 'checked' : null }} type="radio"> No
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">c. Lung infection (percentage):</label>
            <div class="col-md-6">
                <input type="text" name="covid.lung_infection" value="{{ $recruitHealthHistory->covid->lung_infection }}" class="form-control">
            </div>
        </div>
    </fieldset>

    {{-- vaccine --}}
    <fieldset class="form-group col-md-12">
        <legend>5. Vaccine</legend>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">a. COVID-19:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="vaccine.covid_19.0" value="1st" {{ $recruitHealthHistory->vaccine->covid_19[0] ? 'checked' : null }} type="checkbox"> 1st
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="vaccine.covid_19.1" value="2nd" {{ $recruitHealthHistory->vaccine->covid_19[1] ? 'checked' : null }} type="checkbox"> 2nd
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="vaccine.covid_19.2" value="3rd" {{ $recruitHealthHistory->vaccine->covid_19[2] ? 'checked' : null }} type="checkbox"> 3rd
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">b. Hepatitis B:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="vaccine.hepatitis_b.0" value="1st" {{ $recruitHealthHistory->vaccine->hepatitis_b[0] ? 'checked' : null }} type="checkbox"> 1st
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="vaccine.hepatitis_b.1" value="2nd" {{ $recruitHealthHistory->vaccine->hepatitis_b[1] ? 'checked' : null }} type="checkbox"> 2nd
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="vaccine.hepatitis_b.2" value="booster" {{ $recruitHealthHistory->vaccine->hepatitis_b[2] ? 'checked' : null }} type="checkbox"> booster
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">c. Tetanus:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="vaccine.tetanus.0" value="1st" {{ $recruitHealthHistory->vaccine->tetanus[0] ? 'checked' : null }} type="checkbox"> 1st
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                <input name="vaccine.tetanus.1" value="2nd" {{ $recruitHealthHistory->vaccine->tetanus[1] ? 'checked' : null }} type="checkbox"> 2nd
                </label>
            </div>
        </div>
    </fieldset>

    {{-- family_health_history --}}
    <fieldset class="form-group col-md-12">
        <legend>6. Family health history</legend>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">a. Father:</label>
            <div class="col-md-6">
                <input type="text" name="family_health_history.father" value="{{ $recruitHealthHistory->family_health_history->father }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">b. Mother:</label>
            <div class="col-md-6">
                <input type="text" name="family_health_history.mother" value="{{ $recruitHealthHistory->family_health_history->mother }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">c. Hereditary disease:</label>
            <div class="col-md-6">
                <input type="text" name="family_health_history.hereditary_disease" value="{{ $recruitHealthHistory->family_health_history->hereditary_disease }}" class="form-control">
            </div>
        </div>
    </fieldset>

    {{-- health_test --}}
    <fieldset class="form-group col-md-12">
        <legend>7. Health test</legend>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">a. Pulse:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.pulse" value="{{ $recruitHealthHistory->health_test->pulse }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">b. Blood pressure:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.blood_pressure" value="{{ $recruitHealthHistory->health_test->blood_pressure }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">c. Chest size:</label>
            <label class="control-label col-md-1">normal</label>
            <div class="col-md-2">
                <input type="text" name="health_test.chest_size.normal" value="{{ $recruitHealthHistory->health_test->chest_size->normal }}" class="form-control">
            </div>
            <label class="control-label col-md-1">inflated</label>
            <div class="col-md-2">
                <input type="text" name="health_test.chest_size.inflated" value="{{ $recruitHealthHistory->health_test->chest_size->inflated }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">d. Heart:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.heart" value="{{ $recruitHealthHistory->health_test->heart }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">e. Lung:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.lung" value="{{ $recruitHealthHistory->health_test->lung }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">f. 3 ball test:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.3_ball_test" value="{{ $recruitHealthHistory->health_test->{'3_ball_test'} }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">g. ENT:</label>
            <div class="col-md-6">
                <input type="text" name="health_test.ent" value="{{ $recruitHealthHistory->health_test->ent }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">h. Gross Knock Knee:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="health_test.gross_knock_knee" {{ $recruitHealthHistory->health_test->gross_knock_knee === true ? 'checked' : null }} value="true" type="radio"> Yes
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="health_test.gross_knock_knee" {{ $recruitHealthHistory->health_test->gross_knock_knee === false ? 'checked' : null }} value="false" type="radio"> No
                </label>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">i. Varicose vein:</label>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="health_test.vericose_vein" value="true" {{ $recruitHealthHistory->health_test->vericose_vein === true ? 'checked' : null }} type="radio"> Yes
                </label>
            </div>
            <div class="checkbox col-md-1 control-label">
                <label>
                    <input name="health_test.vericose_vein" value="false" {{ $recruitHealthHistory->health_test->vericose_vein === false ? 'checked' : null }} type="radio"> No
                </label>
            </div>
        </div>
    </fieldset>

    {{-- screening_lab_test --}}
    <fieldset class="form-group col-md-12">
        <legend>8. Screening lab test</legend>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">a. CBC:</label>
            <div class="col-md-6">
                <input type="text" name="screening_lab_test.cbc" value="{{ $recruitHealthHistory->screening_lab_test->cbc }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">b. ECG:</label>
            <div class="col-md-6">
                <input type="text" name="screening_lab_test.ecg" value="{{ $recruitHealthHistory->screening_lab_test->ecg }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">c. CXR:</label>
            <div class="col-md-6">
                <input type="text" name="screening_lab_test.cxr" value="{{ $recruitHealthHistory->screening_lab_test->cxr }}" class="form-control">
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="control-label col-md-4">d. S. Creatinine:</label>
            <div class="col-md-6">
                <input type="text" name="screening_lab_test.s_creatinine" value="{{ $recruitHealthHistory->screening_lab_test->s_creatinine }}" class="form-control">
            </div>
        </div>
    </fieldset>

</div>
<div class=" text-center modal-footer">
    <div class="col-md-offset-3 col-md-5">
        <button type="button" class="btn grey-salsa btn-outline" data-dismiss="modal">Close</button>
        <button class="btn green" id="saveHealthHistory" type="submit" data-recruit-id={{ $recruitHealthProfile->recruit_id }}>
            <i class="fa fa-check"></i>
            {{ $recruitHealthProfile->id ?  __('label.UPDATE'): __('label.SAVE')}}
        </button>
    </div>
</div>

{{ Form::close() }}

<script src="{{asset('public/assets/global/scripts/app.min.js')}}" type="text/javascript"></script>
<script src="{{asset('public/js/custom.js')}}" type="text/javascript"></script>
