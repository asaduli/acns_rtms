<?php

namespace App\Http\Controllers;

use App\Models\Recruit;
use App\Models\Batch;
use App\Models\ArmsService;
use App\Models\Address;
use App\Models\EduLevel;
use App\Models\CloseRelativeInfo;
use App\Models\EarningInfo;
use App\Models\GeneralInfo;
use App\Models\Member;
use App\Models\OverseasRelative;
use App\Models\ServingRelative;
use App\Models\GovtJobExperience;
use App\Models\SpecialSkill;
use App\Models\AcademicActivity;
use App\Models\BRU;
use App\Models\Battery;
use App\Models\District;
use App\Models\Division;
use App\Models\PoliticalActivity;
use App\Models\Profession;
use App\Models\RecDivision;
use App\Models\RelationFamily;
use App\Models\Skill;
use App\Models\Thana;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RecruitController extends Controller {

    private $tradeArr = ['1' => 'Trade 1', '2' => 'Trade 2'];

    public function index(Request $request) {

        $qpArr = $request->all();

        // dd($request->all(), explode(',', $request->recruit_no), explode(',', $request->army_no));

        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::orderBy('id', 'asc')
                                                                        ->where('status', '1')
                                                                        ->pluck('name', 'id')
                                                                        ->toArray();

        $batteryList =  array('0' => __('label.SELECT_BATTERY_OPT')) + Battery::where('battery.center_id', '1')
                                                                            ->pluck('battery.name', 'battery.id')
                                                                            ->toArray();

        $nameArr = Recruit::where('status', '1')->orderBy('id', 'asc')->pluck('full_name');

        $targetArr = Recruit::join('batches', 'batches.id', '=', 'recruit.batch_id')
                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->leftJoin('recruit_to_squad',function($join){
                                $join->on('recruit_to_squad.recruit_id','recruit.id')
                                ->join('squad','squad.id','recruit_to_squad.squad_id');
                            })
                            ->leftJoin('battery_to_squad', function ($join) {
                                $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                ->join('battery','battery.id','battery_to_squad.battery_id');

                            })
                            // ->leftJoin('recruit_to_squad', 'recruit_to_squad.squad_id', 'recruit_to_squad.squad_id')
                            ->when($request->fil_batch_id, fn($query, $batchId) => $query->where('army_no', $batchId))
                            ->when($request->battery_id, fn($query, $batteryId) => $query->whereIn('battery.id', $batteryId))
                            ->when($request->fil_search, fn($query, $name) => $query->where('full_name', 'LIKE', "%$name%"))

                            ->when($request->army_no, fn($query, $armyNo) => $query->whereIn('army_no', explode(',', $armyNo)))
                            ->when($request->recruit_no, fn($query, $recruitNo) => $query->whereIn('recruit_no', explode(',', $recruitNo)))

                            ->select('arms_service.code as arms_service_code', 'batches.name as batch_name','recruit.*','battery.name as battery','squad.name as squad')
                            ->orderBy('recruit.army_no', 'asc')
                            ->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('recruit?page=' . $page);
        }

        return view('recruit.index')->with(compact('qpArr', 'nameArr', 'targetArr', 'batchList', 'batteryList'));
    }

    public function create(Request $request) {

        //passing param for custom function
        $qpArr = $request->all();
        //        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::orderBy('id', 'asc')
        //                        ->where('status', '1')
        //                        ->pluck('name', 'id')->toArray();

        $batchList = Batch::orderBy('id', 'desc')
                            ->pluck('name', 'id')->toArray();


        if (empty($batchList)) {
            $void['header'] = __('label.RECRUIT_LIST');
            $void['body'] = __('label.THERE_IS_NO_RELATION_CENTER_TO_BATCH');
            return view('layouts.void', compact('void'));
        }


        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + $batchList;
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $religionList = array('0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));

        $tradeArr = ['0' => __('label.SELECT_RECRUIT_TRADE_OPT')] + $this->tradeArr;

        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();


        return view('recruit.create')->with(compact('qpArr', 'batchList', 'armsServiceList', 'religionList', 'tradeArr','bloodGroupList'));
    }

    public function store(Request $request) {

        $qpArr = $request->all();

        $messages = [
            // 'army_no.required' => 'chest no input field is required',
        ];

        $pageNumber = $qpArr['filter'];
        $rules = [
            'batch_id' => 'required|not_in:0',
            'arms_svc_id' => 'required|not_in:0',
            'recruit_trade' => 'required|not_in:0',
            'recruit_no' => 'required|numeric|unique:recruit',
            'army_no' => 'required|numeric|unique:recruit',
            'full_name' => 'required',
            'date_of_birth' => 'required|date',
            'religion_id' => 'required|not_in:0',
            'blood_group_id' => 'required|not_in:0',

        ];
        if (!empty($request->photo)) {
            $rules['photo'] = 'max:250|mimes:jpeg,png,jpg';
        }

        $validator = Validator::make($request->all(), $rules,$messages,[
            'recruit_no' => 'temporary no',
            'army_no' =>'chest no',
        ]);
        if ($validator->fails()) {
            return redirect('recruit/create' . $pageNumber)
                            ->withInput($request->except('photo'))
                            ->withErrors($validator);
        }

        //file upload
        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
        }

        $target = new Recruit;
        $target->batch_id = $request->batch_id;
        $target->center_id = 1 ;
        $target->arms_svc_id = $request->arms_svc_id;
        $target->recruit_trade = $request->recruit_trade;
        $target->recruit_no = $request->recruit_no;
        $target->army_no = $request->army_no;
        $target->full_name = $request->full_name;
        $target->nick_name = $request->nick_name;
        $target->indentification_mark = $request->indentification_mark;
        $target->email = $request->email;
        $target->cast = $request->cast;
        $target->religion_id = $request->religion_id;
        $target->blood_group_id = $request->blood_group_id;
        $target->nid_no = !empty($request->nid_no) ? $request->nid_no : null;
        $target->date_of_birth = $request->date_of_birth;
        $target->birth_certificate_no = $request->birth_certificate_no;
        $target->mobile_no = $request->mobile_no;
        $target->ht_ft = $request->ft;
        $target->ht_inch = $request->inch;
        $target->transferred_unit = $request->transferred_unit;
        $target->photo = !empty($fileName) ? $fileName : '';
        $target->status = $request->status;
        $target->interview_taken = !empty($request->interview_taken) ?  $request->interview_taken : '0';
        $target->interview_remarks = $request->interview_remarks;
        $target->covid_vac_id = $request->covid_vac_id;
        $target->bru_id = $request->bru_id;
        $target->appointment_id = $request->appointment_id;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_CREATED_SUCCESSFULLY'));
            return redirect('recruit');
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_CREATED'));
            return redirect('recruit/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {


        // Edit method can be accessable only for Super Admin

            //   Security Check
            if (! Gate::allows('super_admin')) {
                return redirect('dashboard');
            }
            // End: Security Check

        //gate facade method will check if the performing user is superadmin or not.
        //if user is not super admin then it will show en unauthorized  exception.


        $userNameArr = '';

        $qpArr = $request->all();
        $target = Recruit::find($id);


        if (empty($target)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('recruit');
        }

        //        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::orderBy('id', 'asc')
        //                        ->where('status', '1')
        //                        ->pluck('name', 'id')->toArray();
        $batchList = array('0' => __('label.SELECT_BATCH_OPT')) + Batch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'batches.id')
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('batches.id', 'desc')
                        ->pluck('batches.name', 'batches.id')->toArray();
        $armsServiceList = array('0' => __('label.SELECT_ARMS_AND_SVC')) + ArmsService::orderBy('order', 'asc')
                        ->where('status', '1')
                        ->pluck('code', 'id')->toArray();

        $religionList = array('0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));

        $tradeArr = ['0' => __('label.SELECT_RECRUIT_TRADE_OPT')] + $this->tradeArr;
        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();

        // $covidVaccineDoseList = array('0'=>__('label.SELECT_VACCINE_DOSE_OPT')) + CovidVaccineDose::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();


        $bruList = array('0'=>__('label.SELECT_BRU_OPT')) + BRU::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        // $battalionAppointmentList = array('0'=>__('label.SELECT_APPOINTMENT_OPT')) + BattalionAppointment::orderBy('order', 'asc')->where('status', '1') ->pluck('name', 'id')->toArray();

        return view('recruit.edit')->with(compact('target', 'qpArr', 'userNameArr'
                                , 'batchList', 'armsServiceList', 'religionList', 'tradeArr','bloodGroupList','covidVaccineDoseList','bruList','battalionAppointmentList'));
    }

    public function update(Request $request, $id) {


        // Update method can be accessable only for Super Admin

                //   Security Check
                if (! Gate::allows('super_admin')) {
                    return redirect('dashboard');
                }
                // End: Security Check

        //gate facade method will check if the performing user is superadmin or not.
        //if user is not super admin then it will show en unauthorized  exception.

        // Gate::authorize('super_admin');


        $target = Recruit::find($id);
        $previousFileName = !empty($target->photo) ? $target->photo : '';

        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //end back same page after update

        $messages = [
            // 'army_no.required' => 'chest no input field is required',
        ];

        $rules = [
            'batch_id' => 'required|not_in:0',
            'arms_svc_id' => 'required|not_in:0',
            'recruit_trade' => 'required|not_in:0',
            'recruit_no' => 'required|numeric|unique:recruit,recruit_no,' . $id,
            'army_no' => 'required|numeric|unique:recruit,army_no,' . $id,
            'full_name' => 'required',
            'date_of_birth' => 'required|date',
            'religion_id' => 'required|not_in:0',
            'blood_group_id' => 'required|not_in:0',

        ];


        $validator = Validator::make($request->all(), $rules,$messages,[
            'recruit_no' => 'temporary no',
            'army_no' =>'chest no',
        ]);


        if (!empty($request->photo)) {
            $validator->photo = 'max:1024|mimes:jpeg,png,gif,jpg';
        }

        if ($validator->fails()) {
            return redirect('recruit/' . $id . '/edit' . $pageNumber)
                            ->withInput($request->all)
                            ->withErrors($validator);
        }

        if (!empty($request->photo)) {
            $prevfileName = 'public/uploads/recruit/' . $target->photo;

            if (File::exists($prevfileName)) {
                File::delete($prevfileName);
            }
        }

        $file = $request->file('photo');
        if (!empty($file)) {
            $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
            $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
        }

        $target->batch_id = $request->batch_id;
        $target->center_id = 1 ;
        $target->arms_svc_id = $request->arms_svc_id;
        $target->recruit_trade = $request->recruit_trade;
        $target->recruit_no = $request->recruit_no;
        $target->army_no = $request->army_no;
        $target->full_name = $request->full_name;
        $target->nick_name = $request->nick_name;
        $target->indentification_mark = $request->indentification_mark;
        $target->email = $request->email;
        $target->cast = $request->cast;
        $target->religion_id = $request->religion_id;
        $target->blood_group_id = $request->blood_group_id;
        $target->nid_no = !empty($request->nid_no) ? $request->nid_no : null;
        $target->date_of_birth = $request->date_of_birth;
        $target->birth_certificate_no = $request->birth_certificate_no;
        $target->mobile_no = $request->mobile_no;
        $target->ht_ft = $request->ft;
        $target->ht_inch = $request->inch;
        $target->transferred_unit = $request->transferred_unit;
        $target->photo = !empty($fileName) ? $fileName : $previousFileName;
        $target->status = $request->status;
        $target->interview_taken = !empty($request->interview_taken) ?  $request->interview_taken : '0';
        $target->interview_remarks = $request->interview_remarks;
        $target->covid_vac_id = $request->covid_vac_id;
        $target->bru_id = $request->bru_id;
        $target->appointment_id = $request->appointment_id;

        if ($target->save()) {
            Session::flash('success', __('label.RECRUIT_UPDATED_SUCCESSFULLY'));
            return redirect('recruit' . $pageNumber);
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_UPDATED'));
            return redirect('recruit/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {


         // Delete method can be accessable only for Super Admin
          //   Security Check
        if (! Gate::allows('super_admin')) {
            return redirect('dashboard');
        }
        // End: Security Check

        //gate facade method will check if the performing user is superadmin or not.
        //if user is not super admin then it will show en unauthorized  exception.

        // Gate::authorize('super_admin');


        $target = Recruit::findorFail($id);



        //begin back same page after update
        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';
        //end back same page after update

        if (empty($target)) {
            Session::flash('error', __('label.INVALID_DATA_ID'));
        }
        //Check Dependency before deletion
        $dependencyArr = ['RecruitToSquad' => 'recruit_id', 'Marking' => 'recruit_id'
            , 'ObservationMarking' => 'recruit_id', 'RecruitToSquad' => 'recruit_id', 'RecruitToTrade' => 'recruit_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('recruit' . $pageNumber);
            }
        }
        //delete all recruit releted table




        Address::where(['recruit_id' => $target->id])->delete();
        EduLevel::where(['recruit_id' => $target->id])->delete();
        CloseRelativeInfo::where(['recruit_id' => $target->id])->delete();
        EarningInfo::where(['recruit_id' => $target->id])->delete();
        GeneralInfo::where(['recruit_id' => $target->id])->delete();
        Member::where(['recruit_id' => $target->id])->delete();
        OverseasRelative::where(['recruit_id' => $target->id])->delete();
        ServingRelative::where(['recruit_id' => $target->id])->delete();
        GovtJobExperience::where(['recruit_id' => $target->id])->delete();
        SpecialSkill::where(['recruit_id' => $target->id])->delete();
        AcademicActivity::where(['recruit_id' => $target->id])->delete();
        PoliticalActivity::where(['recruit_id' => $target->id])->delete();


        $fileName = 'public/uploads/recruit/' . $target->photo;
        if (File::exists($fileName)) {
            File::delete($fileName);
        }

        if ($target->delete()) {
            Session::flash('error', __('label.RECRUIT_DELETED_SUCCESSFULLY'));
        } else {
            Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_DELETED'));
        }
        return redirect('recruit' . $pageNumber);
    }

    public function filter(Request $request) {

        // $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        // $armyNo = Helper::arrayToStringUseComma($request->army_no);
        // dd($request->all());

        $url = "fil_search=$request->fil_search&fil_batch_id=$request->fil_batch_id&recruit_no=$request->recruit_no&army_no=$request->army_no&battery_id=$request->battery_id";
        return Redirect::to('recruit?' . $url);
    }

    public function createPlannedRecruit(Request $request) {

        $qpArr = $request->all();
        // if (empty($batchList)) {
        //     $void['header'] = __('label.RECRUIT_LIST');
        //     $void['body'] = __('label.THERE_IS_NO_RELATION_CENTER_TO_BATCH');
        //     return view('layouts.void', compact('void'));
        // }
        $trainingYearArr = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '0')->pluck('name', 'id')->toArray();

        $batchList = array('0' => __('label.SELECT_BATCH_OPT'));
        $batchList += old('training_year_id') ? Batch::where('training_year_id', old('training_year_id'))->pluck('name', 'id')->toArray() : [];

        $bloodGroupList = array('0'=>__('label.SELECT_BLOOD_GROUP_OPT')) + Helper::bloodGroup();
        $professionArr = ['0'=>__('label.SELECT_PROFESSION_OPT')] + Profession::orderBy('order')->pluck('name', 'id')->toArray();

        $divisionArr = ['0'=>__('label.SELECT_DIVISION_OPT')] + Division::pluck('name', 'id')->toArray();

        $permanentDistrictArr = ['0'=>__('label.SELECT_DISTRICT_OPT')];
        $permanentThanaArr  = ['0' => __('label.SELECT_THANA_OPT')];
        $permanentDistrictArr += old('permanent_division_id') ? District::where('division_id', old('permanent_division_id'))->pluck('name', 'id')->toArray() : [];
        $permanentThanaArr += old('permanent_district_id') ? Thana::where('district_id', old('permanent_district_id'))->pluck('name', 'id')->toArray() : [];

        $presentDistrictArr = ['0'=>__('label.SELECT_DISTRICT_OPT')];
        $presentThanaArr  = ['0' => __('label.SELECT_THANA_OPT')];
        $presentDistrictArr += old('present_division_id') ? District::where('division_id', old('present_division_id'))->pluck('name', 'id')->toArray() : [];
        $presentThanaArr += old('present_district_id') ? Thana::where('district_id', old('present_district_id'))->pluck('name', 'id')->toArray() : [];

        $educationDivisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::orderBy('order')->pluck('name', 'id')->toArray();
        $bruArr = ['0' => __('label.SELECT_BRU_OPT')] + Bru::orderBy('order')->pluck('name', 'id')->toArray();
        $skill = Skill::active()->get();
        $skillLevel = ['0' => __('label.SELECT_SKILL_LEVEL_OPT')] + Helper::skillLevel();
        $religionArr = array('0' => __('label.SELECT_RELIGION_OPT'),
                            '1' => __('label.ISLAM'),
                            '2' => __('label.HINDUISM'),
                            '3' => __('label.BUDDHISM'),
                            '4' => __('label.CHRISTIANITY'),
                            '5' => __('label.OTHERS'));

        return view('recruit.createPlannedRecruit')->with(compact('qpArr', 'batchList', 'religionArr', 'trainingYearArr',
                                                                'bloodGroupList', 'professionArr', 'divisionArr', 'permanentDistrictArr', 'permanentThanaArr',
                                                                'presentDistrictArr', 'presentThanaArr',
                                                                'educationDivisionArr', 'bruArr', 'skill', 'skillLevel'));
    }

    public function storePlannedRecruit(Request $request){

        // dd($request->all());

        $messages = [
            '*.not_in' => ':attribute field is required',
            '*.required' => ':attribute field is required',
            'present_post_office.required_without' => ':attribute field is required',
        ];

        $customAttributes = [
            'training_year_id' => 'training year',
            'batch_id' => 'batch',
            'father_name' => 'father\'s name',
            'father_profession_id' => 'father\'s profession',
            'mother_name' => 'mother\'s name',
            'mother_profession_id' => 'mother\'s profession',

            'permanent_division_id' => 'division',
            'permanent_district_id' => 'district',
            'permanent_thana_id' => 'thana',
            'permanent_post_office' => 'post office',

            'present_division_id' => 'division',
            'present_district_id' => 'district',
            'present_thana_id' => 'thana',
            'present_post_office' => 'post office',

            'ssc_division_id' => 'division',
            'hsc_division_id' => 'division',
            'ssc_result' => 'result',

            'bru_id' => 'bru',
            'religion_id' => 'religion'
        ];

        $rules = [
            'training_year_id' => ['required', 'not_in:0',
                                    Rule::exists(TrainingYear::class, 'id')->where(function ($query) {
                                        return $query->where('status', '0');
            })],
            'batch_id' => ['required', 'not_in:0',
                            Rule::exists(Batch::class, 'id')->where(function ($query) {
                                return $query->whereNot('status', '2');
            })],
            'full_name' => 'required',
            'photo' => 'nullable|max:250|mimes:jpeg,png,jpg',
            'mobile_no' => 'nullable|numeric',

            'father_name' => 'required',
            'father_profession_id' => 'required|not_in:0|exists:App\Models\Profession,id',
            'father_phone' => 'nullable|numeric',

            'mother_name' => 'required',
            'mother_profession_id' => 'required|not_in:0|exists:App\Models\Profession,id',
            'mother_phone' => 'nullable|numeric',

            // 'sibling' => 'array',
            // 'sibling.*.sibling_name' => 'nullable',

            'permanent_division_id' => 'required|not_in:0|exists:App\Models\Division,id',
            'permanent_district_id' => 'required|not_in:0|exists:App\Models\District,id',
            'permanent_thana_id' => 'required|not_in:0|exists:App\Models\Thana,id',
            'permanent_post_office' => 'required',
            'permanent_village' => 'nullable',

            'present_address_is_same_as_permanent_address' => 'nullable|in:1',

            'present_division_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\Division,id',
            'present_district_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\District,id',
            'present_thana_id' => 'nullable|required_without:present_address_is_same_as_permanent_address|exclude_with:present_address_is_same_as_permanent_address|not_in:0|exists:App\Models\Thana,id',
            'present_post_office' => 'nullable|required_without:present_address_is_same_as_permanent_address',
            'present_village' => 'nullable',

            'ssc_division_id' => 'required|not_in:0|exists:App\Models\RecDivision,id',
            'ssc_result' => 'required',
            'hsc_division_id' => ['nullable', 'required_with:hsc_result', Rule::excludeIf(!$request->filled('hsc_result') && $request->hsc_division_id == '0'), 'not_in:0', 'exists:App\Models\RecDivision,id'],
            'hsc_result' => 'nullable|exclude_if:hsc_division_id,0|required_with:hsc_division_id',

            'bru_id' => 'required|not_in:0|exists:App\Models\Bru,id',
            'height_ft' => 'nullable',
            'height_inch' => 'nullable',
            'religion_id' => ['required', 'not_in:0'],
            'other_skill_id' => 'nullable|array',
            'other_skill_id.*' => Rule::forEach(function ($value, $attribute) {
                return [
                    Rule::exists(Skill::class, 'id')->where('type', '2'),
                ];
            }),

            'sport_skill_id' => ['nullable', 'exclude_if:sport_skill_id,0', Rule::exists(Skill::class, 'id')->where('type', '1')],
            'sport_playing_level_id' => ['nullable', 'exclude_if:sport_playing_level_id,0', Rule::in(array_keys(Helper::skillLevel()))],
        ];


        $validatedData = collect($request->validate($rules, $messages, $customAttributes));

        if($validatedData->has('present_address_is_same_as_permanent_address')){
            $validatedData->merge([
                'present_division_id' => $validatedData->get('permanent_division_id'),
                'present_district_id' => $validatedData->get('permanent_district_id'),
                'present_thana_id' => $validatedData->get('permanent_thana_id'),
                'present_post_office' => $validatedData->get('permanent_post_office'),
                'present_village' => $validatedData->get('permanent_village'),
            ]);
        }

        // dd($validatedData);
        DB::beginTransaction();
        try {

            #region recruit
            // $file = $request->file('photo');
            $fileName = null;
            if ($file = $validatedData->get('photo')) {
                $fileName = uniqid() . "_" . Auth::user()->id . "." . $file->getClientOriginalExtension();
                $uploadSuccess = $file->move('public/uploads/recruit', $fileName);
            }

            $recruit = new Recruit;
            $recruit->batch_id = $validatedData->get('batch_id');
            $recruit->full_name = $validatedData->get('full_name');
            $recruit->mobile_no = $validatedData->get('mobile_no');
            $recruit->photo = $fileName;
            $recruit->bru_id = $validatedData->get('bru_id');
            $recruit->ht_ft = $validatedData->get('ht_ft');
            $recruit->ht_inch = $validatedData->get('ht_inch');
            $recruit->religion_id = $validatedData->get('religion_id');
            $recruit->save();
            #endregion recruit

            #region father-mother
            $recFamilyMember = new Member;
            $recFamilyMember->recruit_id = $recruit->id;
            $recFamilyMember->relation_family_id = 1; // 1 for father
            $recFamilyMember->name = $validatedData->get('father_name');
            $recFamilyMember->profession_id = $validatedData->get('father_profession_id');
            $recFamilyMember->mobile = $validatedData->get('father_phone');
            $recFamilyMember->save();

            $recFamilyMember = new Member;
            $recFamilyMember->recruit_id = $recruit->id;
            $recFamilyMember->relation_family_id = 2; // 2 for mother
            $recFamilyMember->name = $validatedData->get('mother_name');
            $recFamilyMember->profession_id = $validatedData->get('mother_profession_id');
            $recFamilyMember->mobile = $validatedData->get('mother_phone');
            $recFamilyMember->save();
            #endregion father-mother

            #region permanent-present address
            $address = new Address;
            $address->recruit_id = $recruit->id;

            $address->permanent_division_id = $validatedData->get('permanent_division_id');
            $address->permanent_district_id = $validatedData->get('permanent_district_id');
            $address->permanent_thana_id = $validatedData->get('permanent_thana_id');
            $address->permanent_post_office = $validatedData->get('permanent_post_office');
            $address->permanent_vil_road_house = $validatedData->get('permanent_village');

            $address->same_as_permanent = $validatedData->get('present_address_is_same_as_permanent_address', '0');

            $address->present_division_id = $validatedData->get('present_division_id');
            $address->present_district_id = $validatedData->get('present_district_id');
            $address->present_thana_id = $validatedData->get('present_thana_id');
            $address->present_post_office = $validatedData->get('present_post_office');
            $address->present_vil_road_house = $validatedData->get('present_village');
            $address->save();
            #endregion permanent-present address

            #region education
            $education = new EduLevel;
            $education->recruit_id = $recruit->id;
            $education->academic_level_id = 1; // 1 for ssc
            $education->grade_id = null;
            $education->board_id = null;
            $education->division = $validatedData->get('ssc_division_id');
            $education->result = $validatedData->get('ssc_result');
            $education->save();

            if($validatedData->hasAny(['hsc_division_id', 'hsc_result'])){
                $education = new EduLevel;
                $education->recruit_id = $recruit->id;
                $education->academic_level_id = 2; // 1 for ssc
                $education->grade_id = null;
                $education->board_id = null;
                $education->division = $validatedData->get('hsc_division_id');
                $education->result = $validatedData->get('hsc_result');
                $education->save();
            }
            #endregion education

            #region skill
            collect($validatedData->get('other_skill_id'))->each(function($value, $index) use($recruit){
                $skill = new SpecialSkill;
                $skill->recruit_id = $recruit->id;
                $skill->rec_skill_id = $value;
                $skill->save();
            });

            $skill = new SpecialSkill;
            $skill->recruit_id = $recruit->id;
            $skill->rec_skill_id = $validatedData->get('sport_skill_id');
            $skill->level = $validatedData->get('sport_playing_level_id');
            $skill->save();
            #endregion skill

        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
            // Session::flash('error', __('label.RECRUIT_COULD_NOT_BE_CREATED'));
            return redirect('recruit/createPlannedRecruit');
            // return redirect('recruit/create' . $pageNumber);
        }
        DB::commit();
        Session::flash('success', __('label.RECRUIT_CREATED_SUCCESSFULLY'));
        return redirect('recruit');

    }

}
