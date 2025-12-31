<?php

namespace App\Http\Controllers;

use App\Models\AcademicActivity;
use App\Models\AcademicLevel;
use App\Models\Address;
use App\Models\ArmsService;
use App\Models\Board;
use App\Models\CivilCaseCategory;
use App\Models\CloseRelativeInfo;
use App\Models\Country;
use App\Models\District;
use App\Models\Division;
use App\Models\EarningInfo;
use App\Models\EduLevel;
use App\Models\GeneralInfo;
use App\Models\GovtJobExperience;
use App\Models\Grade;
use App\Models\Member;
use App\Models\OverseasRelative;
use App\Models\ParadeStateParameter;
use App\Models\PoliticalActivity;
use App\Models\Profession;
use App\Models\RctState;
use App\Models\RecDivision;
use App\Models\RecHealthProfile;
use App\Models\Recruit;
use App\Models\RecruitToUnit;
use App\Models\RectPersonalRemark;
use App\Models\RelationCloseRelative;
use App\Models\RelationFamily;
use App\Models\ServingRelative;
use App\Models\Skill;
use App\Models\SpecialSkill;
use App\Models\Thana;
use App\Models\Trade;
use App\Models\VerificaitonInformation;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RecruitDetailsController extends Controller
{

    private $residenceArr = ['1' => 'Single', '2' => 'Joint'];
    private $maritalStatusArr = ['1' => 'Married', '2' => 'Unmarried', '3' => 'Divorced', '4' => 'Widowed'];
    private $jobStatusArr = ['1' => 'Running Service', '2' => 'Retired', '3' => 'Disbursement'];

    private function generateYearArr()
    {
        $yearArr[0] = __('label.SELECT_YEAR_OPT');
        $startYear = __('label.START_YEAR');
        for ($i = date('Y'); $i >= $startYear; $i--) {
            $yearArr[$i] = $i;
        }
        return $yearArr;
    }

    public function index(Request $request, $id)
    {
        $qpArr = $request->all();
        $professionArr = Profession::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $familyRelationArr = RelationFamily::where('status', '1')->pluck('name', 'id')->toArray();
        $rectSkillArr = Skill::where('status', '1')->pluck('name', 'id')->toArray();
        $academicLevelArr = AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $gradeArr = Grade::pluck('name', 'id')->toArray();
        $boardArr = Board::pluck('name', 'id')->toArray();
        $countryArr = Country::pluck('name', 'id')->toArray();
        $countryWiseDivisionArr = Division::pluck('name', 'id')->toArray();
        $districtArr = District::pluck('name', 'id')->toArray();
        $thanaArr = Thana::pluck('name', 'id')->toArray();
        $civilCaseCatArr = CivilCaseCategory::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $closeRelationArr = RelationCloseRelative::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $tradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        // $centerArr = Center::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $armsServiceArr = ArmsService::where('status', '1')->orderBy('order', 'asc')->pluck('code', 'id')->toArray();
        $allotedTradeArr = Trade::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $participationArr = [];
        $religionList = array('0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM')
            , '2' => __('label.HINDUISM')
            , '3' => __('label.BUDDHISM')
            , '4' => __('label.CHRISTIANITY')
            , '5' => __('label.OTHERS'));

         //Covid Vaccine List

        //  $covidVaccineList = CovidVaccineDose::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        //  $bruList = Bru::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        //  $battalionAppointmentList = BattalionAppointment::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $recruitUnitArr = RecruitToUnit::join('units', 'units.id', '=', 'recruit_to_unit.unit_id')
                                        // ->where('units.status','1')
                                        ->pluck('units.name','recruit_to_unit.recruit_id')->toArray();

        $recruitProfile = Recruit::join('bru', 'bru.id', 'recruit.bru_id')
                                ->join('batches', 'batches.id', 'recruit.batch_id')
                                ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', 'recruit.id')
                                ->leftJoin('trades', 'recruit_to_trade.trade_id', 'trades.id')
                                ->leftJoin('recruit_to_squad', 'recruit_to_squad.recruit_id', 'recruit.id')
                                ->select('recruit.*', 'bru.name as bru', 'trades.name as trade', 'batches.name as batch_name', 'recruit_to_squad.squad_id as squad_id')
                                ->where('recruit.id', $id)
                                ->first();

        $recruitAddress = Address::select('*')
            ->where('recruit_id', $id)
            ->get();

        //recruit medical history
        $recruitHealthProfile = RecHealthProfile::where('recruit_id', $id)->first();

        $specialSkill = SpecialSkill::where('recruit_id', $id)->get();

        $govtJobExperience = GovtJobExperience::select('id', 'recruit_id', 'institute_name', 'applicable_status', 'appointment', 'from_date', 'to_date', 'remarks')
            ->where('recruit_id', $request->id)
            ->get();

        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $eduLevel = EduLevel::select('id', 'recruit_id', 'division', 'academic_level_id', 'institute_name', 'year_achivement', 'registration_no'
            , 'board_id', 'result', 'grade_id', 'remarks')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Academic Students Info
        $academicStudents = AcademicActivity::select('id', 'recruit_id', 'institute_name', 'achievement_year', 'study_from_year'
            , 'study_to_year', 'class', 'achievement')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Political Activities Info
        $politicalActivities = PoliticalActivity::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get General Information
        $generalInfo = GeneralInfo::select('id', 'recruit_id', 'residence', 'participation', 'other'
            , 'civil_case_cat_id', 'section', 'description', 'marital_status')
            ->where('recruit_id', $request->id)
            ->get();

        $residenceArr = ['0' => __('label.SELECT_RESIDENCE_OPT')] + $this->residenceArr;
        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;

        //Get General Information
        $earningInfo = EarningInfo::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Member Information
        $memberInfo = Member::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Relative Information
        $relativeInfo = CloseRelativeInfo::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Overseas Relative Information
        $overseasRelativeInfo = OverseasRelative::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        $servingRelativeInfo = ServingRelative::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Verification Information
        $verificationInfo = VerificaitonInformation::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        //Get Recruit Personal Remarks
        $rectPersonalRemark = RectPersonalRemark::select('*')
            ->where('recruit_id', $request->id)
            ->get();

        $paradeStateInfo = $paradeStateInfoArr = $rctStateArr = $infoArr = [];

        $rctStateArr =ParadeStateParameter::pluck('name','id');
        // Get Parade State Information

        if (!empty($recruitProfile)) {
            $paradeStateInfo = RctState::where('batch_id', $recruitProfile->batch_id)
                ->where('squad_id', $recruitProfile->squad_id)
                ->where('status', '1')
                ->select('state_date', 'info')
                ->orderBy('state_date', 'desc')
                ->get();
        }
        if (!empty($paradeStateInfo)) {
            foreach ($paradeStateInfo as $data) {
                $infoArr = json_decode($data['info'], true);

                if (!empty($infoArr) && array_key_exists($request->id, $infoArr) && $infoArr[$request->id]['parade_state'] != '1') {
                    $paradeStateInfoArr[$data['state_date']]['absent_id'] = $infoArr[$request->id]['parade_state'] ?? '';
                    $paradeStateInfoArr[$data['state_date']]['absent_remarks'] = $infoArr[$request->id]['remarks'] ?? '';
                }
            }
        }


        return view('recruitDetails.index', compact('recruitProfile', 'recruitAddress','recruitUnitArr', 'specialSkill', 'govtJobExperience', 'qpArr', 'eduLevel', 'recruitHealthProfile'
            , 'academicStudents', 'politicalActivities', 'generalInfo', 'residenceArr'
            , 'participationArr', 'maritalStatusArr', 'earningInfo', 'memberInfo'
            , 'relativeInfo', 'overseasRelativeInfo', 'servingRelativeInfo'
            , 'divisionArr', 'professionArr', 'rectSkillArr', 'academicLevelArr', 'gradeArr'
            , 'boardArr', 'familyRelationArr', 'countryArr', 'divisionArr', 'districtArr', 'thanaArr'
            , 'countryWiseDivisionArr', 'civilCaseCatArr', 'closeRelationArr', 'tradeArr'
            , 'armsServiceArr', 'allotedTradeArr', 'religionList', 'verificationInfo', 'rectPersonalRemark', 'paradeStateInfoArr', 'rctStateArr'));
    }

    public function getAddress(Request $request)
    {

        $addressCount = $districtList = $thanaList = [];

        if (!empty($request->address_id) && !empty($request->recruit_id)) {
            $prevRecruitData = Address::find($request->address_id);
        } else {
            $prevRecruitData = Address::where('recruit_id', $request->recruit_id)->first();
        }

        $countryArr = ['0' => __('label.SELECT_COUNTRY_OPT')] + Country::pluck('name', 'id')->toArray();
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')];
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')];

        if (!empty($request->address_id)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $prevRecruitData->permanent_division_id)
                ->orWhere('division_id', $prevRecruitData->present_division_id)->pluck('name', 'id')->toArray();

            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $prevRecruitData->permanent_district_id)
                ->orWhere('district_id', $prevRecruitData->present_district_id)->pluck('name', 'id')->toArray();
        }

        $html = view('recruitDetails.address.getAddress', compact('request', 'prevRecruitData', 'addressCount'
            , 'countryArr', 'divisionArr', 'districtArr', 'thanaArr', 'districtList', 'thanaList'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveAddress(Request $request)
    {

        $rules = [
            // 'permanent_country_id' => 'required|not_in:0',
            'permanent_district_id' => 'required|not_in:0',
            'permanent_division_id' => 'required|not_in:0',
            'permanent_thana_id' => 'required|not_in:0',
            'permanent_post_office' => 'required',
            // 'permanent_post_code' => 'required',
            // 'permanent_vil_road_house' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }
        $saveAddress = new Address;
        $msg = __('label.ADDRESS_UPDATE_SUCCESSFULLY');

        $saveAddress->recruit_id = $request->recruit_id;
        $saveAddress->permanent_country_id = !empty($request->permanent_country_id) ? $request->permanent_country_id : null;
        $saveAddress->permanent_district_id = !empty($request->permanent_district_id) ? $request->permanent_district_id : null;
        $saveAddress->permanent_division_id = !empty($request->permanent_division_id) ? $request->permanent_division_id : null;
        $saveAddress->permanent_thana_id = !empty($request->permanent_thana_id) ? $request->permanent_thana_id : null;
        $saveAddress->permanent_post_office = $request->permanent_post_office;
        $saveAddress->permanent_post_code = !empty($request->permanent_post_code) ? $request->permanent_post_code : null;
        $saveAddress->permanent_vil_road_house = $request->permanent_vil_road_house;
        $saveAddress->border_from_permanent_address = !empty($request->border_from_permanent_address) ? $request->border_from_permanent_address : null;
        $saveAddress->same_as_permanent = !empty($request->same_as_permanent) ? '1' : '0';

        //START:: make present address if present address is as permanent address
        if (!empty($request->same_as_permanent)) {
            $saveAddress->present_country_id = $saveAddress->permanent_country_id;
            $saveAddress->present_division_id = $saveAddress->permanent_division_id;
            $saveAddress->present_district_id = $saveAddress->permanent_district_id;
            $saveAddress->present_thana_id = $saveAddress->permanent_thana_id;
            $saveAddress->present_post_office = $saveAddress->permanent_post_office;
            $saveAddress->present_post_code = $saveAddress->permanent_post_code;
            $saveAddress->present_vil_road_house = $saveAddress->permanent_vil_road_house;
            $saveAddress->border_from_present_address = $saveAddress->border_from_permanent_address;
        } else {
            $saveAddress->present_country_id = !empty($request->present_country_id) ? $request->present_country_id : null;
            $saveAddress->present_division_id = !empty($request->present_division_id) ? $request->present_division_id : null;
            $saveAddress->present_district_id = !empty($request->present_district_id) ? $request->present_district_id : null;
            $saveAddress->present_thana_id = !empty($request->present_thana_id) ? $request->present_thana_id : null;
            $saveAddress->present_post_office = $request->present_post_office;
            $saveAddress->present_post_code = !empty($request->present_post_code) ? $request->present_post_code : null;
            $saveAddress->present_vil_road_house = $request->present_vil_road_house;
            $saveAddress->border_from_present_address = !empty($request->border_from_present_address) ? $request->border_from_present_address : null;
        }
        // END:: make present address if present address is as permanent address

        $deleteOldAddress = Address::where('recruit_id', $request->recruit_id)->delete();
        $saveAddress->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    public function deleteAddress(Request $request)
    {
        $msg = __('label.ADDRESS_DELETE_SUCCESSFULLY');
        $deleteAddress = Address::find($request->address_id);
        if (empty($deleteAddress)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('login');
        }
        if ($deleteAddress->delete()) {
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        } else {
            return response()->json(array('heading' => 'Success', 'message' => __('label.SOMETHING_WENT_WRONG')), 400);
        }
    }

    public function gettSkill(Request $request)
    {

        $rectSkillArr = ['0' => __('label.SELECT_SKILL_OPT')] + Skill::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $prevRecruitSkillData = SpecialSkill::find($request->skill_id);
        $levelArr = ['0' => __('label.SELECT_SKILL_LEVEL_OPT')] + Helper::skillLevel();

        $html = view('recruitDetails.skill.getSkill', compact('request', 'prevRecruitSkillData', 'rectSkillArr', 'levelArr'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveSkill(Request $request)
    {
        $rules = [
            'rec_skill_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        if (!empty($request->skill_id)) {
            $saveSkill = SpecialSkill::find($request->skill_id);
            $msg = __('label.SKILL_UPDATE_SUCCESSFULLY');
        } else {
            $saveSkill = new SpecialSkill;
            $msg = __('label.SKILL_SAVE_SUCCESSFULLY');
        }

        $saveSkill->recruit_id = $request->recruit_id;
        $saveSkill->rec_skill_id = $request->rec_skill_id;
        $saveSkill->award_inst = $request->award_inst;
        $saveSkill->achievement = $request->achievement;
        $saveSkill->level = $request->level;
        $saveSkill->remarks = $request->remarks;
        $saveSkill->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    public function deleteSkill(Request $request)
    {
        $msg = __('label.SKILL_DELETE_SUCCESSFULLY');
        $deleteSkill = SpecialSkill::find($request->skill_id);
        if (empty($deleteSkill)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('login');
        }

        if ($deleteSkill->delete()) {
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        } else {
            return response()->json(array('heading' => 'Success', 'message' => __('label.SOMETHING_WENT_WRONG')), 400);
        }
    }

    //start recruit govt job experience
    public function getJobExperience(Request $request)
    {
        $prevRecruitExperienceData = GovtJobExperience::find($request->gov_job_ex_id);
        $jobExperienceCount = GovtJobExperience::where('recruit_id', $request->recruit_id)->count();
        $html = view('recruitDetails.jobExperience.getExperience', compact('request', 'prevRecruitExperienceData', 'jobExperienceCount'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveJobExperience(Request $request)
    {
        if (empty($request->applicable) || ($request->applicable == 1)) {
            $ruls = [
                'institute_name' => 'required',
                'appointment' => 'required',
            ];
            $validator = Validator::make($request->all(), $ruls);
            if ($validator->fails()) {
                return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
            }
        }

        if (!empty($request->gov_job_ex_id)) {
            $saveGovJobEx = GovtJobExperience::find($request->gov_job_ex_id);
            $msg = __('label.GOV_JOB_EXP_UPDATE_SUCCESSFULLY');
        } else {
            $saveGovJobEx = new GovtJobExperience;
            $msg = __('label.GOV_JOB_EXP_SAVE_SUCCESSFULLY');
        }

        $saveGovJobEx->recruit_id = $request->recruit_id;
        $saveGovJobEx->institute_name = $request->institute_name;
        $saveGovJobEx->appointment = $request->appointment;
        $saveGovJobEx->from_date = $request->from_date;
        $saveGovJobEx->to_date = $request->to_date;
        $saveGovJobEx->remarks = $request->remarks;
        if (!empty($request->applicable)) {
            $saveGovJobEx->applicable_status = $request->applicable;
        }
        $saveGovJobEx->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    public function deleteGovJobEx(Request $request)
    {
        $msg = __('label.GOV_JOB_EXP_DELETE_SUCCESSFULLY');
        $deleteGovJobEx = GovtJobExperience::find($request->gov_job_ex_id);
        if (empty($deleteGovJobEx)) {
            Session::flash('error', trans('label.INVALID_DATA_ID'));
            return redirect('login');
        }
        if ($deleteGovJobEx->delete()) {
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        } else {
            return response()->json(array('heading' => 'Success', 'message' => __('label.SOMETHING_WENT_WRONG')), 400);
        }
    }

    //Educational Level /Edu_Level strat
    public function getEduLevel(Request $request)
    {
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $existingData = EduLevel::find($request->edu_level_id);
        $yearArr = $this->generateYearArr();
        $academicLevelArr = ['0' => __('label.SELECT_ACADEMIC_LEVEL_OPT')] + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $boardArr = ['0' => __('label.SELECT_BOARD_OPT')] + Board::pluck('name', 'id')->toArray();
        $gradeArr = ['0' => __('label.SELECT_GRADE_OPT')] + Grade::pluck('name', 'id')->toArray();
        $html = view('recruitDetails.eduLevel.getEduLevel', compact('request', 'existingData', 'yearArr'
            , 'divisionArr', 'academicLevelArr', 'gradeArr', 'boardArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Student Life Academic Activities Data Save and Update
    public function saveEduLevel(Request $request)
    {

        $rules = [
            'academic_level_id' => 'required|not_in:0',
            'board_id' => 'required|not_in:0',
            'grade_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->edu_level_id)) {
                $eduLevel = EduLevel::find($request->edu_level_id);
                $msg = __('label.EDU_LEVEL_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $eduLevel = new EduLevel;
                $msg = __('label.EDU_LEVEL_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }
            $eduLevel->recruit_id = $request->recruit_id;
            $eduLevel->academic_level_id = $request->academic_level_id;
            $eduLevel->grade_id = $request->grade_id;
            $eduLevel->division = !empty($request->division) ? $request->division : null;
            $eduLevel->institute_name = $request->institute_name;
            $eduLevel->year_achivement = !empty($request->year_achivement) ? $request->year_achivement : null;
            $eduLevel->registration_no = $request->registration_no;
            $eduLevel->board_id = $request->board_id;
            $eduLevel->result = $request->result;
            $eduLevel->remarks = $request->remarks;
            $eduLevel->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    //For Delete Student Life Academic Activity
    public function deleteEduLevel(Request $request)
    {
        $msg = __('label.EDU_LEVEL_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteEduLevel = EduLevel::find($request->edu_level_id);

        if (empty($deleteEduLevel)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deleteEduLevel->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.EDU_LEVEL_COULD_NOT_BE_DELETED')], 401);
        }
    }

    //For Student Life Academic Activities Modal View generate
    public function getAcademicStudent(Request $request)
    {
        $existingData = AcademicActivity::find($request->academic_activity_id);
        $yearArr = $this->generateYearArr();
        $html = view('recruitDetails.academicStudentActivities.academicFrom', compact('request', 'existingData', 'yearArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Student Life Academic Activities Data Save and Update
    public function saveAcademicInformation(Request $request)
    {
        $rules = [
            'institute_name' => 'required',
            'achievement_year' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        if (!empty($request->academic_activity_id)) {
            $academicActivity = AcademicActivity::find($request->academic_activity_id);
            $msg = __('label.ACADEMIC_ACTIVITIES_HAVE_BEEN_UPDATED_SUCCESSFULLY');
        } else {
            $academicActivity = new AcademicActivity;
            $msg = __('label.ACADEMIC_ACTIVITIES_HAVE_BEEN_ADDED_SUCCESSFULLY');
        }

        $academicActivity->recruit_id = $request->recruit_id;
        $academicActivity->institute_name = $request->institute_name;
        $academicActivity->achievement_year = !empty($request->achievement_year) ? $request->achievement_year : null;
        $academicActivity->study_from_year = !empty($request->study_from_year) ? $request->study_from_year : null;
        $academicActivity->study_to_year = !empty($request->study_to_year) ? $request->study_to_year : null;
        $academicActivity->class = $request->class;
        $academicActivity->achievement = $request->achievement;
        $academicActivity->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    //For Delete Student Life Academic Activity
    public function deleteAcademicActivity(Request $request)
    {
        $msg = __('label.ACADEMIC_ACTIVITIES_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteAcademicActivity = AcademicActivity::find($request->academic_activity_id);

        if (empty($deleteAcademicActivity)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deleteAcademicActivity->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.ACADEMIC_ACTIVITIES_COULD_NOT_BE_DELETED')], 401);
        }
    }

    //For Student Life Political Activities Modal View generate
    public function getPoliticalActivity(Request $request)
    {
        $existingData = PoliticalActivity::find($request->political_activity_id);
        $yearArr = $this->generateYearArr();
        $html = view('recruitDetails.politicalActivities.politicalFrom', compact('request', 'existingData', 'yearArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Student Life Political Activities Data Save and Update
    public function savePoliticalInformation(Request $request)
    {
        $rules = [
            'political_party_name' => 'required',
            'year' => 'required|not_in:0',
            'designation' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        if (!empty($request->political_activity_id)) {
            $politicalActivity = PoliticalActivity::find($request->political_activity_id);
            $msg = __('label.POLITICAL_ACTIVITIES_HAVE_BEEN_UPDATED_SUCCESSFULLY');
        } else {
            $politicalActivity = new PoliticalActivity;
            $msg = __('label.POLITICAL_ACTIVITIES_HAVE_BEEN_ADDED_SUCCESSFULLY');
        }
        $politicalActivity->recruit_id = $request->recruit_id;
        $politicalActivity->political_party_name = $request->political_party_name;
        $politicalActivity->year = !empty($request->year) ? $request->year : null;
        $politicalActivity->designation = $request->designation;
        $politicalActivity->from_date = $request->from_date;
        $politicalActivity->to_date = $request->to_date;
        $politicalActivity->remarks = $request->remarks;
        GeneralInfo::where('recruit_id', $request->recruit_id)->delete();
        $politicalActivity->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    //For Delete Student Life Political Activity
    public function deletePoliticalActivity(Request $request)
    {
        $msg = __('label.POLITICAL_ACTIVITIES_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deletePoliticalActivity = PoliticalActivity::find($request->political_activity_id);

        if (empty($deletePoliticalActivity)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deletePoliticalActivity->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.POLITICAL_ACTIVITIES_COULD_NOT_BE_DELETED')], 401);
        }
    }

    //For General Information Modal View generate
    public function getGenralInfo(Request $request)
    {

        if (!empty($request->recruit_id) && !empty($request->info_id)) {
            $existingData = GeneralInfo::find($request->info_id);
        } else {
            $existingData = GeneralInfo::where('recruit_id', $request->recruit_id)->first();
        }
        $residenceArr = ['0' => __('label.SELECT_RESIDENCE_OPT')] + $this->residenceArr;
        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;
        $civilCaseCatArr = ['0' => __('label.SELECT_CIVIL_CASE_CATEGORY_OPT')] + CivilCaseCategory::where('status', '1')
            ->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $html = view('recruitDetails.familyInfo.generalFrom', compact('request', 'existingData'
            , 'residenceArr', 'maritalStatusArr', 'civilCaseCatArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For General Information Data Save and Update
    public function saveGeneralInfo(Request $request)
    {
        $rules = [
            'residence' => 'required|not_in:0',
            'marital_status' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        $generalInfo = new GeneralInfo;
        $msg = __('label.GENERAL_INFORMATION_HAVE_BEEN_UPDATED_SUCCESSFULLY');

        $generalInfo->recruit_id = $request->recruit_id;
        $generalInfo->residence = !empty($request->residence) ? $request->residence : '0';
        $generalInfo->participation = $request->participation;
        $generalInfo->other = $request->other;
        $generalInfo->civil_case_cat_id = !empty($request->civil_case_cat_id) ? $request->civil_case_cat_id : '0';
        $generalInfo->section = $request->section;
        $generalInfo->marital_status = !empty($request->marital_status) ? $request->marital_status : '0';
        GeneralInfo::where('recruit_id', $request->recruit_id)->delete();
        $generalInfo->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    //For Delete Family Info (General Information)
    public function deleteGeneralInfo(Request $request)
    {
        $msg = __('label.GENERAL_INFORMATION_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = GeneralInfo::find($request->info_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.GENERAL_INFORMATION_NOT_BE_DELETED')], 401);
        }
    }

    //For Earning Information Modal View generate
    public function getEarningInfo(Request $request)
    {

        $districtList = $thanaList = [];
        $existingData = EarningInfo::find($request->info_id);

        $prevRelationList = Member::join('rec_relations_family', 'rec_relations_family.id', '=', 'rec_fm_member.relation_family_id')
            ->select(DB::raw("CONCAT(rec_relations_family.name,' (',rec_fm_member.name,') ') AS name"), 'rec_fm_member.id')
            ->where('recruit_id', $request->recruit_id)
            ->pluck('name', 'id')
            ->toArray();

        $familyRelationArr = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::where('status', '1')->pluck('name', 'id')->toArray();
        $countryArr = ['0' => __('label.SELECT_COUNTRY_OPT')] + Country::pluck('name', 'id')->toArray();
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')];
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')];

        if (!empty($request->info_id)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $existingData->division_id)->pluck('name', 'id')->toArray();

            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $existingData->district_id)->pluck('name', 'id')->toArray();
        }

        $professionArr = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::where('status', '1')->orderBy('order', 'asc')
            ->pluck('name', 'id')->toArray();
        $html = view('recruitDetails.familyInfo.earningInfoFrom', compact('request', 'existingData', 'familyRelationArr'
            , 'countryArr', 'districtArr', 'divisionArr', 'thanaArr'
            , 'professionArr', 'districtList', 'thanaList', 'prevRelationList'))->render();
        return response()->json(['html' => $html]);
    }

    //For Earning Information Data Save and Update
    public function saveMainInfo(Request $request)
    {
        $rules = [
            'name' => 'required',
            'relation_family_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->info_id)) {
                $earningInfo = EarningInfo::find($request->info_id);
                $msg = __('label.EARNING_INFORMATION_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $earningInfo = new EarningInfo;
                $msg = __('label.EARNING_INFORMATION_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }
            $earningInfo->recruit_id = $request->recruit_id;
            $earningInfo->name = $request->name;
            $earningInfo->relation_family_id = $request->relation_family_id;

            if (!empty($request->copy_from) && !empty($request->copy_from_ralation_id)) {
                //                $meberRalationInfo = Member::where('recruit_id', $request->recruit_id)
                //                                ->where('relation_family_id', $request->copy_from_ralation_id)->first();
                $meberRalationInfo = Member::find($request->copy_from_ralation_id);

                $earningInfo->country_id = !empty($meberRalationInfo->permanent_country_id) ? $meberRalationInfo->permanent_country_id : null;
                $earningInfo->district_id = !empty($meberRalationInfo->permanent_district_id) ? $meberRalationInfo->permanent_district_id : null;
                $earningInfo->division_id = !empty($meberRalationInfo->permanent_division_id) ? $meberRalationInfo->permanent_division_id : null;
                $earningInfo->thana_id = !empty($meberRalationInfo->permanent_thana_id) ? $meberRalationInfo->permanent_thana_id : null;
                $earningInfo->post_office = !empty($meberRalationInfo->permanent_post_office) ? $meberRalationInfo->permanent_post_office : null;
                $earningInfo->post_code = !empty($meberRalationInfo->permanent_post_code) ? $meberRalationInfo->permanent_post_code : null;
                $earningInfo->vil_road_house = !empty($meberRalationInfo->permanent_vil_road_house) ? $meberRalationInfo->permanent_vil_road_house : null;
            } else {
                $earningInfo->country_id = !empty($request->permanent_country_id) ? $request->permanent_country_id : null;
                $earningInfo->division_id = !empty($request->permanent_division_id) ? $request->permanent_division_id : null;
                $earningInfo->district_id = !empty($request->permanent_district_id) ? $request->permanent_district_id : null;
                $earningInfo->thana_id = !empty($request->permanent_thana_id) ? $request->permanent_thana_id : null;
                $earningInfo->post_office = $request->permanent_post_office;
                $earningInfo->post_code = !empty($request->permanent_post_code) ? $request->permanent_post_code : null;
                $earningInfo->vil_road_house = $request->permanent_vil_road_house;
            }

            $earningInfo->copy_from = !empty($request->copy_from) ? '1' : '0';
            $earningInfo->copy_from_ralation_id = $request->copy_from_ralation_id;
            $earningInfo->mobile = $request->mobile;
            $earningInfo->profession_id = !empty($request->profession_id) ? $request->profession_id : null;
            $earningInfo->nature_of_business = $request->nature_of_business;
            $earningInfo->monthly_income = $request->monthly_income;
            $earningInfo->remarks = $request->remarks;
            $earningInfo->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    //For Delete Family Info (Earning Member Information)
    public function deleteEarningInfo(Request $request)
    {
        $msg = __('label.EARNING_INFORMATION_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = EarningInfo::find($request->info_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.EARNING_INFORMATION_NOT_BE_DELETED')], 401);
        }
    }

    //For Member Modal View generate
    public function getMember(Request $request)
    {
        $districtList = $thanaList = [];
        $existingData = Member::find($request->member_id);
        $prevRelationList = Member::join('rec_relations_family', 'rec_relations_family.id', '=', 'rec_fm_member.relation_family_id')
            ->select(DB::raw("CONCAT(rec_relations_family.name,' (',rec_fm_member.name,') ') AS name"), 'rec_fm_member.id')
            ->where('recruit_id', $request->recruit_id)
            ->pluck('name', 'id')
            ->toArray();
        $familyRelationArr = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::where('status', '1')->pluck('name', 'id')->toArray();
        $countryArr = ['0' => __('label.SELECT_COUNTRY_OPT')] + Country::pluck('name', 'id')->toArray();
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')];
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')];

        if (!empty($request->member_id)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $existingData->permanent_division_id)
                ->orWhere('division_id', $existingData->present_division_id)->pluck('name', 'id')->toArray();

            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $existingData->permanent_district_id)
                ->orWhere('district_id', $existingData->present_district_id)->pluck('name', 'id')->toArray();
        }

        $professionArr = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::where('status', '1')->orderBy('order', 'asc')
            ->pluck('name', 'id')->toArray();
        $html = view('recruitDetails.familyInfo.memberFrom', compact('request', 'existingData'
            , 'familyRelationArr', 'countryArr', 'districtArr', 'divisionArr', 'thanaArr'
            , 'professionArr', 'districtList', 'thanaList', 'prevRelationList'))->render();
        return response()->json(['html' => $html]);
    }

    //For Member Information Data Save and Update
    public function saveMember(Request $request)
    {

        $rules = [
            'relation_family_id' => 'required|not_in:0',
            'name' => 'required',
            'profession_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->member_id)) {
                $memberInfo = Member::find($request->member_id);
                $msg = __('label.MEMBER_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $memberInfo = new Member;
                $msg = __('label.MEMBER_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }

            $memberInfo->recruit_id = $request->recruit_id;
            $memberInfo->relation_family_id = $request->relation_family_id;
            $memberInfo->name = $request->name;
            $memberInfo->age = $request->age;
            $meberRalationInfo = [];
            if (!empty($request->copy_from) && !empty($request->copy_from_ralation_id)) {
                //                $meberRalationInfo = Member::where('recruit_id', $request->recruit_id)
                //                                ->where('relation_family_id', $request->copy_from_ralation_id)->first();
                $meberRalationInfo = Member::find($request->copy_from_ralation_id);

                $memberInfo->permanent_country_id = !empty($meberRalationInfo->permanent_country_id) ? $meberRalationInfo->permanent_country_id : null;
                $memberInfo->permanent_district_id = !empty($meberRalationInfo->permanent_district_id) ? $meberRalationInfo->permanent_district_id : null;
                $memberInfo->permanent_division_id = !empty($meberRalationInfo->permanent_division_id) ? $meberRalationInfo->permanent_division_id : null;
                $memberInfo->permanent_thana_id = !empty($meberRalationInfo->permanent_thana_id) ? $meberRalationInfo->permanent_thana_id : null;
                $memberInfo->permanent_post_office = !empty($meberRalationInfo->permanent_post_office) ? $meberRalationInfo->permanent_post_office : null;
                $memberInfo->permanent_post_code = !empty($meberRalationInfo->permanent_post_code) ? $meberRalationInfo->permanent_post_code : null;
                $memberInfo->permanent_vil_road_house = !empty($meberRalationInfo->permanent_vil_road_house) ? $meberRalationInfo->permanent_vil_road_house : null;
            }

            if (empty($meberRalationInfo)) {
                $memberInfo->permanent_country_id = !empty($request->permanent_country_id) ? $request->permanent_country_id : null;
                $memberInfo->permanent_district_id = !empty($request->permanent_district_id) ? $request->permanent_district_id : null;
                $memberInfo->permanent_division_id = !empty($request->permanent_division_id) ? $request->permanent_division_id : null;
                $memberInfo->permanent_thana_id = !empty($request->permanent_thana_id) ? $request->permanent_thana_id : null;
                $memberInfo->permanent_post_office = $request->permanent_post_office;
                $memberInfo->permanent_post_code = !empty($request->permanent_post_code) ? $request->permanent_post_code : null;
                $memberInfo->permanent_vil_road_house = $request->permanent_vil_road_house;
            }

            //START:: make present address if present address is as permanent address
            if (!empty($request->same_as_permanent)) {
                $memberInfo->present_country_id = $memberInfo->permanent_country_id;
                $memberInfo->present_division_id = $memberInfo->permanent_division_id;
                $memberInfo->present_district_id = $memberInfo->permanent_district_id;
                $memberInfo->present_thana_id = $memberInfo->permanent_thana_id;
                $memberInfo->present_post_office = $memberInfo->permanent_post_office;
                $memberInfo->present_post_code = $memberInfo->permanent_post_code;
                $memberInfo->present_vil_road_house = $memberInfo->permanent_vil_road_house;
            } else {
                $memberInfo->present_country_id = !empty($request->present_country_id) ? $request->present_country_id : null;
                $memberInfo->present_division_id = !empty($request->present_division_id) ? $request->present_division_id : null;
                $memberInfo->present_district_id = !empty($request->present_district_id) ? $request->present_district_id : null;
                $memberInfo->present_thana_id = !empty($request->present_thana_id) ? $request->present_thana_id : null;
                $memberInfo->present_post_office = $request->present_post_office;
                $memberInfo->present_post_code = !empty($request->present_post_code) ? $request->present_post_code : null;
                $memberInfo->present_vil_road_house = $request->present_vil_road_house;
            }

            // END:: make present address if present address is as permanent address
            $memberInfo->copy_from = !empty($request->copy_from) ? '1' : '0';
            $memberInfo->same_as_permanent = !empty($request->same_as_permanent) ? '1' : '0';
            $memberInfo->copy_from_ralation_id = $request->copy_from_ralation_id;
            $memberInfo->profession_id = $request->profession_id;
            $memberInfo->mobile = $request->mobile;
            $memberInfo->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    //For Delete Family Info (Member Information)
    public function deleteMember(Request $request)
    {
        $msg = __('label.MEMBER_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = Member::find($request->member_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.MEMBER_NOT_BE_DELETED')], 401);
        }
    }

    //For Close Relative Modal View generate
    public function getRelative(Request $request)
    {
        $districtList = $thanaList = [];
        $existingData = CloseRelativeInfo::find($request->relative_id);
        $closeRelationArr = ['0' => __('label.SELECT_CLOSE_RELATION_OPT')] + RelationCloseRelative::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $countryArr = ['0' => __('label.SELECT_COUNTRY_OPT')] + Country::pluck('name', 'id')->toArray();
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')];
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')];

        if (!empty($request->relative_id)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $existingData->permanent_division_id)
                ->orWhere('division_id', $existingData->present_division_id)->pluck('name', 'id')->toArray();

            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $existingData->permanent_district_id)
                ->orWhere('district_id', $existingData->present_district_id)->pluck('name', 'id')->toArray();
        }

        $professionArr = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::where('status', '1')->orderBy('order', 'asc')
            ->pluck('name', 'id')->toArray();
        $html = view('recruitDetails.familyInfo.closeRelativeFrom', compact('request', 'existingData', 'closeRelationArr'
            , 'countryArr', 'divisionArr', 'districtArr', 'thanaArr', 'districtList', 'thanaList', 'professionArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Close Relative Information Data Save and Update
    public function saveRelative(Request $request)
    {

        $rules = [
            'relation_close_relative_id' => 'required|not_in:0',
            'name' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->relative_id)) {
                $relInfo = CloseRelativeInfo::find($request->relative_id);
                $msg = __('label.RELATIVE_INFO_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $relInfo = new CloseRelativeInfo;
                $msg = __('label.RELATIVE_INFO_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }
            $relInfo->recruit_id = $request->recruit_id;
            $relInfo->relation_close_relative_id = $request->relation_close_relative_id;
            $relInfo->name = $request->name;
            $relInfo->age = $request->age;
            $relInfo->permanent_country_id = !empty($request->permanent_country_id) ? $request->permanent_country_id : null;
            $relInfo->permanent_district_id = !empty($request->permanent_district_id) ? $request->permanent_district_id : null;
            $relInfo->permanent_division_id = !empty($request->permanent_division_id) ? $request->permanent_division_id : null;
            $relInfo->permanent_thana_id = !empty($request->permanent_thana_id) ? $request->permanent_thana_id : null;
            $relInfo->permanent_post_office = $request->permanent_post_office;
            $relInfo->permanent_post_code = !empty($request->permanent_post_code) ? $request->permanent_post_code : null;
            $relInfo->permanent_vil_road_house = $request->permanent_vil_road_house;
            $relInfo->same_as_permanent = !empty($request->same_as_permanent) ? '1' : '0';
            //START:: make present address if present address is as permanent address
            if (!empty($request->same_as_permanent)) {
                $relInfo->present_country_id = $relInfo->permanent_country_id;
                $relInfo->present_division_id = $relInfo->permanent_division_id;
                $relInfo->present_district_id = $relInfo->permanent_district_id;
                $relInfo->present_thana_id = $relInfo->permanent_thana_id;
                $relInfo->present_post_office = $relInfo->permanent_post_office;
                $relInfo->present_post_code = $relInfo->permanent_post_code;
                $relInfo->present_vil_road_house = $relInfo->permanent_vil_road_house;
            } else {
                $relInfo->present_country_id = !empty($request->present_country_id) ? $request->present_country_id : null;
                $relInfo->present_division_id = !empty($request->present_division_id) ? $request->present_division_id : null;
                $relInfo->present_district_id = !empty($request->present_district_id) ? $request->present_district_id : null;
                $relInfo->present_thana_id = !empty($request->present_thana_id) ? $request->present_thana_id : null;
                $relInfo->present_post_office = $request->present_post_office;
                $relInfo->present_post_code = !empty($request->present_post_code) ? $request->present_post_code : null;
                $relInfo->present_vil_road_house = $request->present_vil_road_house;
            }
            // END:: make present address if present address is as permanent address
            $relInfo->profession_id = !empty($request->profession_id) ? $request->profession_id : null;
            $relInfo->mobile = $request->mobile;
            $relInfo->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    //For Delete Family Info (Close Relative)
    public function deleteRelative(Request $request)
    {
        $msg = __('label.RELATIVE_INFO_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = CloseRelativeInfo::find($request->relative_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }

        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.RELATIVE_INFO_NOT_BE_DELETED')], 401);
        }
    }

    //For Overseas Relative Modal View generate
    public function getOverseasRelative(Request $request)
    {
        $existingData = OverseasRelative::find($request->overseas_relative_id);
        $professionArr = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $html = view('recruitDetails.familyInfo.overseasRelativeFrom', compact('request', 'existingData', 'professionArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Overseas Relative Information Data Save and Update
    public function saveOverseasRelative(Request $request)
    {
        $rules = [
            'relation' => 'required',
            'name' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }
        if (!empty($request->overseas_relative_id)) {
            $overseasInfo = OverseasRelative::find($request->overseas_relative_id);
            $msg = __('label.OVERSEAS_RELATIVE_INFO_HAVE_BEEN_UPDATED_SUCCESSFULLY');
        } else {
            $overseasInfo = new OverseasRelative;
            $msg = __('label.OVERSEAS_RELATIVE_INFO_HAVE_BEEN_ADDED_SUCCESSFULLY');
        }
        $overseasInfo->recruit_id = $request->recruit_id;
        $overseasInfo->relation = $request->relation;
        $overseasInfo->name = $request->name;
        $overseasInfo->age = $request->age;
        $overseasInfo->residence_address = $request->residence_address;
        $overseasInfo->profession_id = $request->profession_id;
        $overseasInfo->remarks = $request->remarks;
        $overseasInfo->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    //For Delete Family Info (Close Relative)
    public function deleteOverseasRelative(Request $request)
    {

        $msg = __('label.OVERSEAS_RELATIVE_INFO_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = OverseasRelative::find($request->relative_id);
        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }

        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.RELATIVE_INFO_NOT_BE_DELETED')], 401);
        }
    }

    //For Serving Relative Modal View generate
    public function getServingRelative(Request $request)
    {
        $districtList = $thanaList = [];
        $existingData = ServingRelative::find($request->serving_relative_id);
        $jobstatusArr = ['0' => __('label.SELECT_JOB_STATUS_OPT')] + $this->jobStatusArr;
        $countryArr = ['0' => __('label.SELECT_COUNTRY_OPT')] + Country::pluck('name', 'id')->toArray();
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')];
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')];

        if (!empty($request->serving_relative_id)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $existingData->division_id)
                ->pluck('name', 'id')->toArray();

            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $existingData->district_id)
                ->pluck('name', 'id')->toArray();
        }

        $html = view('recruitDetails.familyInfo.servingRelativeFrom', compact('request', 'existingData'
            , 'countryArr', 'divisionArr', 'districtArr', 'thanaArr', 'districtList', 'thanaList', 'jobstatusArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Overseas Relative Information Data Save and Update
    public function saveServingRelative(Request $request)
    {
        $rules = [
            'relation' => 'required',
            'name' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->serving_relative_id)) {
                $overseasInfo = ServingRelative::find($request->serving_relative_id);
                $msg = __('label.SERVING_RELATIVE_INFO_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $overseasInfo = new ServingRelative;
                $msg = __('label.SERVING_RELATIVE_INFO_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }
            $overseasInfo->recruit_id = $request->recruit_id;
            $overseasInfo->relation = $request->relation;
            $overseasInfo->name = $request->name;
            $overseasInfo->designation = $request->designation;
            $overseasInfo->appointment = $request->appointment;
            $overseasInfo->organization = $request->organization;
            $overseasInfo->country_id = !empty($request->permanent_country_id) ? $request->permanent_country_id : null;
            $overseasInfo->division_id = !empty($request->permanent_division_id) ? $request->permanent_division_id : null;
            $overseasInfo->district_id = !empty($request->permanent_district_id) ? $request->permanent_district_id : null;
            $overseasInfo->thana_id = !empty($request->permanent_thana_id) ? $request->permanent_thana_id : null;
            $overseasInfo->post_office = $request->permanent_post_office;
            $overseasInfo->post_code = !empty($request->permanent_post_code) ? $request->permanent_post_code : null;
            $overseasInfo->vil_road_house = $request->permanent_vil_road_house;
            $overseasInfo->mobile = $request->mobile;
            $overseasInfo->remarks = $request->remarks;
            $overseasInfo->job_status = !empty($request->job_status) ? $request->job_status : null;
            $overseasInfo->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    //For Delete Family Info (Serving Relative)
    public function deleteServingRelative(Request $request)
    {

        $msg = __('label.SERVING_RELATIVE_INFO_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = ServingRelative::find($request->serving_relative_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }

        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.RELATIVE_INFO_NOT_BE_DELETED')], 401);
        }
    }

    /*     * ****************** Verification Information ********* */

    //For Verification Information Modal View generate
    public function getVerificationInfo(Request $request)
    {
        //echo $request->verification_info_id;exit;
        $existingData = VerificaitonInformation::find($request->verification_info_id);
        $verificationStatusArr = ['0' => __('label.SELECT_VERIFICATION_STATUS_OPT'), '1' => __('label.YES'), '2' => __('label.NO')];
        $html = view('recruitDetails.verificationInfo.infoFrom', compact('request', 'existingData', 'verificationStatusArr'))->render();
        return response()->json(['html' => $html]);
    }

    //For Verification Information Data Save and Update
    public function saveVerificationInfo(Request $request)
    {
        $rules = [
            'sending_date' => 'required',
        ];
        if ($request->status == '2') {
            $rules['remarks'] = 'required';
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        }

        $verificationInfo = new VerificaitonInformation;
        $msg = __('label.VERIFICATION_INFORMATION_HAVE_BEEN_UPDATED_SUCCESSFULLY');
        $verificationInfo->recruit_id = $request->recruit_id;
        $verificationInfo->sending_date = $request->sending_date;
        $verificationInfo->received_date = $request->received_date;
        $verificationInfo->status = $request->status;
        $verificationInfo->remarks = $request->remarks;
        VerificaitonInformation::where('recruit_id', $request->recruit_id)->delete();
        $verificationInfo->save();
        return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
    }

    //For Delete Verification Info
    public function deleteVerificationInfo(Request $request)
    {
        $msg = __('label.VERIFICATION_INFORMATION_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deleteInfo = VerificaitonInformation::find($request->verification_info_id);

        if (empty($deleteInfo)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }

        if ($deleteInfo->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.VERIFICATION_INFORMATION_NOT_BE_DELETED')], 401);
        }
    }

    /*     * ****************** Personal Remarks ******** */
    public function getPersonalRemark(Request $request){
        $existingData = RectPersonalRemark::find($request->per_rem_id);
        $html = view('recruitDetails.personalRemark.getPersonalRemark', compact('request', 'existingData'))->render();
        return response()->json(['html' => $html]);
    }

    //For Personal Remarks Save and Update
    public function savePersonalRemark(Request $request){
         $rules = [
            'personal_achievement' => 'required',
            'good_side' => 'required',
            'bad_side' => 'required',
        ];
        $messages =[
            'personal_achievement' => 'Please Provide Recruit Personal Achievement',
            'good_side' => 'Please Provide Recruit Good Side',
            'bad_side' => 'Please Provide Recruit Bad Side',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return response()->json(array('heading' => 'Error', 'message' => $validator->errors()), 400);
        } else {
            if (!empty($request->per_rem_id)) {
                $personalRemark = RectPersonalRemark::find($request->per_rem_id);
                $msg = __('label.PERSONAL_REMARKS_HAVE_BEEN_UPDATED_SUCCESSFULLY');
            } else {
                $personalRemark = new RectPersonalRemark;
                $msg = __('label.PERSONAL_REMARKS_HAVE_BEEN_ADDED_SUCCESSFULLY');
            }
            $personalRemark->recruit_id = $request->recruit_id;
            $personalRemark->personal_achievement = $request->personal_achievement;
            $personalRemark->good_side = $request->good_side;
            $personalRemark->bad_side = $request->bad_side;
            $personalRemark->others = $request->others;
            $personalRemark->save();
            return response()->json(array('heading' => 'Success', 'message' => $msg), 200);
        }
    }

    // For Delete Personal Remarks
    public function deletePersonalRemark(Request $request){
        $msg = __('label.PERSONAL_REMARKS_HAVE_BEEN_DELETED_SUCCESSFULLY');
        $deletePersonalRemarks = RectPersonalRemark::find($request->per_rem_id);

        if (empty($deletePersonalRemarks)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')], 401);
        }
        if ($deletePersonalRemarks->delete()) {
            return Response::json(['success' => true, 'heading' => 'Success', 'message' => $msg], 200);
        } else {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.PERSONAL_REMARKS_COULD_NOT_BE_DELETED')], 401);
        }
    }

    public function getCountryWiseDivision(Request $request)
    {
        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', $request->country_id)->pluck('name', 'id')->toArray();
        if (empty($divisionArr)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.NO_DIVISION_FOUND')], 401);
        } else {
            $view = view('recruitDetails.commonAddressView.showDivisionDiv', compact('divisionArr', 'request'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function getDivisionWiseDistrict(Request $request)
    {
        $districtArr = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $request->division_id)->pluck('name', 'id')->toArray();
        if (empty($districtArr)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.NO_DISRICT_FOUND')], 401);
        } else {
            $view = view('recruitDetails.commonAddressView.showDistrictDiv', compact('districtArr', 'request'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function getDistrictWiseThana(Request $request)
    {
        $thanaArr = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $request->district_id)->pluck('name', 'id')->toArray();
        if (empty($thanaArr)) {
            return Response::json(['success' => false, 'heading' => 'Error', 'message' => __('label.NO_THANA_FOUND')], 401);
        } else {
            $view = view('recruitDetails.commonAddressView.showThanaDiv', compact('thanaArr', 'request'))->render();
            return response()->json(['html' => $view]);
        }
    }

    //Get Member Name by Family Relation Id
    public function getMemberNameById(Request $request)
    {
        $name = '';
        $memberName = Member::select('name')->where('recruit_id', $request->recruit_id)
            ->where('relation_family_id', $request->rel_family_id)->first();
        if (!empty($memberName)) {
            $name = $memberName->name;
        }
        return response()->json(['member_name' => $name]);
    }


    //start recruit health history
    public function getHealthHistory(Request $request, Recruit $recruit)
    {
        $recruitHealthProfile = RecHealthProfile::where('recruit_id', $recruit->id)
                                                ->whereNotNull('health_history')
                                                ->firstOr(function() use($recruit){
                                                    $recHealthProfile =  (object) array_fill_keys(Schema::getColumnListing('rec_health_profiles'), null);
                                                    $recHealthProfile->recruit_id = $recruit->id;
                                                    $recHealthProfile->health_history = json_decode(json_encode(RecHealthProfile::HEALTH_HISTORY_OBJECT));
                                                    return $recHealthProfile;
                                                });


        // dd($recruitHealthProfile);
        $html = view('recruitDetails.healthHistory.getHealthHistory', compact('recruitHealthProfile'))->render();
        return response()->json(['html' => $html]);
    }

    //save recruit health history
    public function saveHealthHistory(Request $request, Recruit $recruit)
    {
        // dd(collect(RecHealthProfile::health_history));
        $rules = [
            'present_disease.diseased' => ['nullable', 'required_with:present_disease.disease_name'],
            'present_disease.disease_name' => ['required_if:present_disease.diseased,true', 'exclude_if:present_disease.diseased,false'],

            'ongoing_medicine.on_medication' => ['nullable', 'required_with:ongoing_medicine.medicine'],
            'ongoing_medicine.medicine_name' => ['required_if:ongoing_medicine.on_medication,true', 'exclude_if:ongoing_medicine.on_medication,false'],
            'previous_health_issue' => ['nullable'],

            'covid.affected_by_covid' => ['nullable'],
            'covid.shortness_of_breath' => ['nullable'],
            'covid.lung_infection' => ['nullable'],

            'vaccine.covid_19' => ['nullable'],
            'vaccine.hepatitis_b' => ['nullable'],
            'vaccine.tetanus' => ['nullable'],

            'family_health_history.father' => ['nullable'],
            'family_health_history.mother' => ['nullable'],
            'family_health_history.hereditary_disease' => ['nullable'],

            'health_test.pulse' => ['nullable'],
            'health_test.blood_pressure' => ['nullable'],
            'health_test.chest_size.normal' => ['nullable'],
            'health_test.chest_size.inflated' => ['nullable'],
            'health_test.heart' => ['nullable'],
            'health_test.lung' => ['nullable'],
            'health_test.3_ball_test' => ['nullable'],
            'health_test.ent' => ['nullable'],

            'health_test.gross_knock_knee' => ['nullable'],
            'health_test.vericose_vein' => ['nullable'],

            'screening_lab_test.cbc' => ['nullable'],
            'screening_lab_test.ecg' => ['nullable'],
            'screening_lab_test.cxr' => ['nullable'],
            'screening_lab_test.s_creatinine' => ['nullable'],
        ];

        $message = [
            'present_disease.diseased.required_with' => 'Disease check is required',
            'present_disease.disease_name.required_if' => 'Disease name is required',

            'ongoing_medicine.on_medication.required_with' => 'Medicine check is required',
            'ongoing_medicine.medicine_name.required_if' => 'Medicine name is required',
        ];

        // $validatedData = Validator::make(Arr::undot($request->all()), $rules, $message)->validate();
        $validatedData = collect(RecHealthProfile::HEALTH_HISTORY_OBJECT)->replaceRecursive(
            Validator::make(Arr::undot($request->all()), $rules, $message)->validate()
        );

        // dd($request->all(), $validatedData);
        RecHealthProfile::updateOrCreate(['recruit_id' => $recruit->id], ['health_history' => $validatedData]);
        return response()->json(array('heading' => 'Success', 'message' => __('label.HEALTH_HISTORY_UPDATED_SUCCESSFULLY')), 200);
    }

    //store training time health issue history
    public function storeTrainingTimeHealthIssue(Request $request, Recruit $recruit){
        // dd($request->all());

        $request->validate([
            'health_issue_during_training' => ['array'],
            'health_issue_during_training.*.date' => ['required', 'date'],
            'health_issue_during_training.*.problems' => ['nullable'],
            'health_issue_during_training.*.test_result' => ['nullable'],
            'health_issue_during_training.*.disposal' => ['nullable'],
        ], [
            'health_issue_during_training.*.date.required' => 'Date field is requied',
            'health_issue_during_training.*.date.date' => 'Date must be a valid date',
        ]);

        RecHealthProfile::updateOrCreate(['recruit_id' => $recruit->id], ['health_issue_during_training' => $request->health_issue_during_training]);
        return response()->json(array('heading' => 'Success', 'message' => __('label.HEALTH_ISSUE_TRAINING_PERIOD_SAVED_SUCCESSFULLY')), 200);
    }
}
