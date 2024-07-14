<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\RecruitToPlatoon;
use App\Models\AcademicActivity;
use App\Models\Address;
use App\Models\Center;
use App\Models\EduLevel;
use App\Models\GeneralInfo;
use App\Models\EarningInfo;
use App\Models\Member;
use App\Models\CloseRelativeInfo;
use App\Models\OverseasRelative;
use App\Models\Skill;
use App\Models\ServingRelative;
use App\Models\GovtJobExperience;
use App\Models\PoliticalActivity;
use App\Models\Recruit;
use App\Models\SpecialSkill;
use App\Models\AcademicLevel;
use App\Models\Grade;
use App\Models\RelationFamily;
use App\Models\Country;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
use App\Models\Board;
use App\Models\CivilCaseCategory;
use App\Models\RelationCloseRelative;
use App\Models\ArmsService;
use App\Models\BattalionAppointment;
use App\Models\BRU;
use App\Models\Trade;
use App\Models\VerificaitonInformation;
use App\Models\RecDivision;
use App\Models\CompanyToPlatoon;
use App\Models\CovidVaccineDose;
use App\Models\Profession;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Session;
use Illuminate\Http\Request;

use Validator;
use DB;

class RecruitBioDataReportController extends Controller
{

    private $residenceArr = ['1' => 'Single', '2' => 'Joint'];
    private $maritalStatusArr = ['1' => 'Married', '2' => 'Unmarried', '3' => 'Divorced', '4' => 'Widowed'];
    private $jobStatusArr = ['1' => 'Running Service', '2' => 'Retired', '3' => 'Disbursement'];

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report


        $centerList = $recruitList = $batchDuration = $batchDuration = $trainingYearArr =
            [];



        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
            ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;


        //        FILTER END
        $recruitInfoArr = [];


        $targetArr = [];
        if ($request->generate == 'true') {
            $trainingYearArr = TrainingYear::orderBy('id', 'desc')->pluck('name', 'id')->toArray();
            //recruit info without drop recruit
            $batchId = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('id')->toArray();


            //company wise recruit
            $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.batch_id', $request->batch_id)
                ->where('company_to_platoon.company_id', $request->company_id)
                ->where('company_to_platoon.center_id', 1)
                ->pluck('company_to_platoon.platoon_id')->toArray();


            $activeTerm = TermToBatch::where('batch_id', $request->batch_id) ->where('center_id', 1)->where('status', '1')->where('active','1')->first();

            $recruitToPlatoonArr = [];
            if (!empty($activeTerm)) {
                $recruitToPlatoonArr = RecruitToPlatoon::where('batch_id', $request->batch_id)
                    ->where('term_id', $activeTerm->term_id)
                    ->whereIn('platoon_id', $companyWisePlatoon)
                    ->where('center_id', 1)
                    ->pluck('recruit_id')->toArray();
            }

            // endOF Company Wise Recruit Show

            $recruitNo = '';
            if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
            }
            $chestNo = '';
            if (!empty($request->chest_no)) {
                $chestNo = explode(',', $request->chest_no);
            }

            $recruitInfoArr = Recruit::leftJoin('course_report', 'course_report.recruit_id', '=', 'recruit.id')
                ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                ->leftJoin('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                ->join('center', 'center.id', '=', 'recruit.center_id')
                ->join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit.drop_status', '0')
                ->where('recruit.center_id', 1);

            if (!empty($request->company_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.id', $recruitToPlatoonArr);
            }

            if (!empty($recruitNo)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.recruit_no', $recruitNo);
            }
            if (!empty($chestNo)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.army_no', $chestNo);
            }
            if (!empty($request->recruit_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.id', $request->recruit_id);
            }
         
            if (!empty($request->training_year_id) && empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->whereIn('recruit.batch_id', $batchId);
            }
            if (!empty($request->batch_id)) {
                $recruitInfoArr = $recruitInfoArr->where('recruit.batch_id', $request->batch_id);
            }



            $recruitInfoArr = $recruitInfoArr->select(
                'recruit.id as recruit_id',
                'recruit.recruit_no',
                'recruit.army_no', // shown as chest no
                'recruit.full_name',
                'recruit.photo',
                'recruit.nick_name',
                'course_report.status as course_report_status',
                'trade.name as tradeName',
                'recruit_batch.name as batch_name',
                'center.name as center_name',
                'arms_service.code as arms_name',
                'recruit_batch.training_year_id'
            )
                ->orderBy('recruit.id', 'asc')->get();
        } //if debug true
        //        echo count($recruitInfoArr);
        //        exit;
        if (count($recruitInfoArr) == '1') {
            return redirect('recruitBioData/viewReport?recruit_id=' . $request->recruit_id . '&recruit_no=' . $request->recruit_no.'&chest_no=' . $request->chest_no);
        } else {
            return view('report.recruitBioData.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'recruitList',
                'recruitInfoArr',
                'companyList',
                'batchDuration',
                'trainingYearArr'
            ));
        }
    }

    public function viewReport(Request $request)
    {
        $targetArr = [];

        $id = $request->recruit_id;
        if (empty($request->recruit_id)) {


            if(!empty($request->chest_no)){
                $chestNo = explode(',', $request->chest_no);
                $columnName = "army_no";
                $value = $chestNo;
            }
            else if (!empty($request->recruit_no)) {
                $recruitNo = explode(',', $request->recruit_no);
                $columnName = "recruit_no";
                 $value =$recruitNo;
            }
            $recruitId = Recruit::whereIn($columnName,  $value)->select('id')->first();
            $id = $recruitId->id;
        }



        $rctTransUnit=RecruitToUnit::join('unit','unit.id','recruit_to_unit.unit_id')
        ->where('recruit_to_unit.center_id',1)
        ->where('recruit_to_unit.recruit_id', $id )
        ->value('unit.name');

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
        $centerArr = Center::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $armsServiceArr = ArmsService::where('status', '1')->orderBy('order', 'asc')->pluck('code', 'id')->toArray();
        $allotedTradeArr = Trade::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS')
        );

          
        $covidVaccineList = CovidVaccineDose::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $bruList = BRU::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $battalionAppointmentList = BattalionAppointment::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $recruitProfile = Recruit::select(
            'recruit.*',
            'recruit_batch.name as batch_name',
            'recruit_to_trade.trade_id'
        )
            ->leftJoin('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
            ->where('recruit.id', $id)
            ->first();




        $recruitAddress = Address::select('*')
            ->where('recruit_id', $id)
            ->first();

        $specialSkill = SpecialSkill::select('rec_special_skill.*')
            ->where('recruit_id', $id)
            ->get();
        $govtJobExperience = GovtJobExperience::select('id', 'recruit_id', 'institute_name', 'applicable_status', 'appointment', 'from_date', 'to_date', 'remarks')
            ->where('recruit_id', $id)
            ->get();

        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $eduLevel = EduLevel::select(
            'id',
            'recruit_id',
            'division',
            'academic_level_id',
            'institute_name',
            'year_achivement',
            'registration_no',
            'board_id',
            'result',
            'grade_id',
            'remarks'
        )
            ->where('recruit_id', $id)
            ->get();

        //Get Academic Students Info
        $academicStudents = AcademicActivity::select(
            'id',
            'recruit_id',
            'institute_name',
            'achievement_year',
            'study_from_year',
            'study_to_year',
            'class',
            'achievement'
        )
            ->where('recruit_id', $id)
            ->get();

        //Get Political Activities Info
        $politicalActivities = PoliticalActivity::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get General Information
        $generalInfo = GeneralInfo::select(
            'id',
            'recruit_id',
            'residence',
            'participation',
            'other',
            'civil_case_cat_id',
            'section',
            'description',
            'marital_status'
        )
            ->where('recruit_id', $id)
            ->first();



        $residenceArr = ['0' => __('label.SELECT_RESIDENCE_OPT')] + $this->residenceArr;
        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;


        //Get General Information
        $earningInfo = EarningInfo::select('*')
            ->where('recruit_id', $id)
            ->get();


        //Get Member Information
        $memberInfo = Member::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Relative Information
        $relativeInfo = CloseRelativeInfo::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Overseas Relative Information
        $overseasRelativeInfo = OverseasRelative::select('*')
            ->where('recruit_id', $id)
            ->get();

        $servingRelativeInfo = ServingRelative::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Verification Information
        $verificationInfo = VerificaitonInformation::select('*')
            ->where('recruit_id', $id)
            ->first();

        if ($request->view == 'print') {
            return view('report.recruitBioData.print.viewReport')->with(compact(
                'request',
                'recruitProfile',
                'recruitAddress',
                'specialSkill',
                'govtJobExperience',
                'eduLevel',
                'academicStudents',
                'politicalActivities',
                'generalInfo',
                'residenceArr',
                'maritalStatusArr',
                'earningInfo',
                'memberInfo',
                'relativeInfo',
                'overseasRelativeInfo',
                'servingRelativeInfo',
                'divisionArr',
                'professionArr',
                'rectSkillArr',
                'academicLevelArr',
                'gradeArr',
                'boardArr',
                'familyRelationArr',
                'countryArr',
                'divisionArr',
                'districtArr',
                'thanaArr',
                'countryWiseDivisionArr',
                'civilCaseCatArr',
                'closeRelationArr',
                'tradeArr',
                'rctTransUnit',
                'centerArr',
                'armsServiceArr',
                'allotedTradeArr',
                'religionList',
                'verificationInfo',
                'covidVaccineList',
                'bruList',
                'battalionAppointmentList'
            ));
        } elseif ($request->view == 'pdf') {
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.recruitBioData.print.viewReport', compact( 'request',
            'recruitProfile',
            'recruitAddress',
            'specialSkill',
            'govtJobExperience',
            'eduLevel',
            'academicStudents',
            'politicalActivities',
            'generalInfo',
            'residenceArr',
            'maritalStatusArr',
            'earningInfo',
            'memberInfo',
            'relativeInfo',
            'overseasRelativeInfo',
            'servingRelativeInfo',
            'divisionArr',
            'professionArr',
            'rectSkillArr',
            'academicLevelArr',
            'gradeArr',
            'boardArr',
            'familyRelationArr',
            'countryArr',
            'divisionArr',
            'districtArr',
            'thanaArr',
            'countryWiseDivisionArr',
            'civilCaseCatArr',
            'closeRelationArr',
            'tradeArr',
            'rctTransUnit',
            'centerArr',
            'armsServiceArr',
            'allotedTradeArr',
            'religionList',
            'verificationInfo',
            'covidVaccineList',
            'bruList',
            'battalionAppointmentList'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Event_Wise_Result.pdf');
            // $pdf = Pdf::loadView('report.recruitBioData.print.viewReport', compact(
            //     'request',
            //     'recruitProfile',
            //     'recruitAddress',
            //     'specialSkill',
            //     'govtJobExperience',
            //     'eduLevel',
            //     'academicStudents',
            //     'politicalActivities',
            //     'generalInfo',
            //     'residenceArr',
            //     'maritalStatusArr',
            //     'earningInfo',
            //     'memberInfo',
            //     'relativeInfo',
            //     'overseasRelativeInfo',
            //     'servingRelativeInfo',
            //     'divisionArr',
            //     'professionArr',
            //     'rectSkillArr',
            //     'academicLevelArr',
            //     'gradeArr',
            //     'boardArr',
            //     'familyRelationArr',
            //     'countryArr',
            //     'divisionArr',
            //     'districtArr',
            //     'thanaArr',
            //     'countryWiseDivisionArr',
            //     'civilCaseCatArr',
            //     'closeRelationArr',
            //     'tradeArr',
            //     'rctTransUnit',
            //     'centerArr',
            //     'armsServiceArr',
            //     'allotedTradeArr',
            //     'religionList',
            //     'verificationInfo'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Recruit_Bio_Data.pdf');
        } else {
            return view('report.recruitBioData.viewReport')->with(compact(
                'request',
                'recruitProfile',
                'recruitAddress',
                'specialSkill',
                'govtJobExperience',
                'eduLevel',
                'academicStudents',
                'politicalActivities',
                'generalInfo',
                'residenceArr',
                'maritalStatusArr',
                'earningInfo',
                'memberInfo',
                'relativeInfo',
                'overseasRelativeInfo',
                'servingRelativeInfo',
                'divisionArr',
                'professionArr',
                'rectSkillArr',
                'academicLevelArr',
                'gradeArr',
                'boardArr',
                'familyRelationArr',
                'countryArr',
                'divisionArr',
                'districtArr',
                'thanaArr',
                'countryWiseDivisionArr',
                'civilCaseCatArr',
                'closeRelationArr',
                'tradeArr',
                'rctTransUnit',
                'centerArr',
                'armsServiceArr',
                'allotedTradeArr',
                'religionList',
                'verificationInfo',
                'covidVaccineList',
                'bruList',
                'battalionAppointmentList'
            ));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.recruitBioData.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
            ->where('center.status', '1')
            ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('report.recruitBioData.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function getCompany(Request $request)
    {
        $company = '';
        //get center list

        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)
             ->where('company_to_platoon.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();


        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        if (!empty($companyList)) {
            $company = view('report.recruitBioData.showCompany', compact('companyList'))->render();
        }
        return response()->json(['company' => $company]);
    }

    public function getRecruit(Request $request)
    {
        $recruitList = Recruit::where('batch_id', $request->batch_id)
        ->where('center_id', 1)
        ->pluck('full_name', 'id')->toArray();
        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + $recruitList;

        $html = view('report.recruitBioData.getRecruit', compact('recruitList'))->render();
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request)
    {
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
    

        return redirect('recruitBioData?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&recruit_id=' . $request->recruit_id
            . '&recruit_no=' . $recruitNo. '&chest_no=' . $chestNo . '&name_search=' . $request->name_search . '&name_id=' . $request->name_id
            . '&company_id=' . $request->company_id);
    }

    public function loadRecruitName(Request $request)
    {
        $query = "%" . $request->search_keyword . "%";
        $nameArr = Recruit::select('full_name', 'id')->where('status', '1')
            ->where('full_name', 'like', $query);
        if (!empty(1)) {
            $nameArr = $nameArr->where('center_id', 1);
        }
        $nameArr = $nameArr->orderBy('id', 'asc')->get();
        $view = view('report.recruitProfile.showName', compact('nameArr'))->render();
        return response()->json(['html' => $view]);
    }

    public function docxDownload(Request $request)
    {
        // START DATA
        $targetArr = [];
        $id = $request->recruit_id;
        if (empty($request->recruit_id)) {
            $recruitNO = '';
            if (!empty($request->recruit_no)) {
                $recruitNO = explode(',', $request->recruit_no);
            }
            $recruitId = Recruit::whereIn('recruit_no', $recruitNO)->select('id')->first();
            $id = $recruitId->id;
        }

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
        $centerArr = Center::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $armsServiceArr = ArmsService::where('status', '1')->orderBy('order', 'asc')->pluck('code', 'id')->toArray();
        $allotedTradeArr = Trade::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS')
        );
        $rctTransUnit=RecruitToUnit::join('unit','unit.id','recruit_to_unit.unit_id')
        ->where('recruit_to_unit.center_id',1)
        ->where('recruit_to_unit.recruit_id', $id )
        ->value('unit.name');

        $recruitProfile = Recruit::select(
            'recruit.*',
            'recruit_batch.name as batch_name',
            'recruit_to_trade.trade_id'
        )
            ->leftJoin('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
            ->where('recruit.id', $id)
            ->first();



        $recruitAddress = Address::select('*')
            ->where('recruit_id', $id)
            ->first();

        $specialSkill = SpecialSkill::select('rec_special_skill.*')
            ->where('recruit_id', $id)
            ->get();
        $govtJobExperience = GovtJobExperience::select('id', 'recruit_id', 'institute_name', 'applicable_status', 'appointment', 'from_date', 'to_date', 'remarks')
            ->where('recruit_id', $id)
            ->get();

        $divisionArr = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $eduLevel = EduLevel::select(
            'id',
            'recruit_id',
            'division',
            'academic_level_id',
            'institute_name',
            'year_achivement',
            'registration_no',
            'board_id',
            'result',
            'grade_id',
            'remarks'
        )
            ->where('recruit_id', $id)
            ->get();

        //Get Academic Students Info
        $academicStudents = AcademicActivity::select(
            'id',
            'recruit_id',
            'institute_name',
            'achievement_year',
            'study_from_year',
            'study_to_year',
            'class',
            'achievement'
        )
            ->where('recruit_id', $id)
            ->get();

        //Get Political Activities Info
        $politicalActivities = PoliticalActivity::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get General Information
        $generalInfo = GeneralInfo::select(
            'id',
            'recruit_id',
            'residence',
            'participation',
            'other',
            'civil_case_cat_id',
            'section',
            'description',
            'marital_status'
        )
            ->where('recruit_id', $id)
            ->first();


        $residenceArr = ['0' => __('label.SELECT_RESIDENCE_OPT')] + $this->residenceArr;
        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;


        //Get General Information
        $earningInfo = EarningInfo::select('*')
            ->where('recruit_id', $id)
            ->get();


        //Get Member Information
        $memberInfo = Member::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Relative Information
        $relativeInfo = CloseRelativeInfo::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Overseas Relative Information
        $overseasRelativeInfo = OverseasRelative::select('*')
            ->where('recruit_id', $id)
            ->get();

        $servingRelativeInfo = ServingRelative::select('*')
            ->where('recruit_id', $id)
            ->get();

        //Get Verification Information
        $verificationInfo = VerificaitonInformation::select('*')
            ->where('recruit_id', $id)
            ->first();

        // END OF DATA
        //************************************DOCX FILE DOWNLOAD START ***********************************
        $phpWord = new \PhpOffice\PhpWord\PhpWord();

        $phpWord->addFontStyle('r2Style', array('bold' => true, 'italic' => false, 'size' => 12, 'underline' => 'single'));
        $phpWord->addParagraphStyle('p2Style', array('align' => 'center', 'spaceBefore' => 300, 'spaceAfter' => 300));

        $phpWord->addFontStyle('rHFStyle', array('bold' => false, 'italic' => false, 'size' => 10));
        $phpWord->addParagraphStyle('pHFStyle', array('align' => 'center'));

        $imageStyle = array(
            'width' => 200,
            'height' => 40,
            'wrappingStyle' => 'square',
            'positioning' => 'absolute',
            'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_CENTER,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'marginBottom' => 600,
        );

        $imageStyle2 = array(
            'width' => 110,
            'height' => 130,
            'wrappingStyle' => 'square',
            'positioning' => 'absolute',
            'posHorizontal' => \PhpOffice\PhpWord\Style\Image::POSITION_HORIZONTAL_RIGHT,
            'posHorizontalRel' => 'margin',
            'posVerticalRel' => 'line',
            'wrapDistanceBottom' => 100,
        );


        $section = $phpWord->addSection();

        // add header and footer
        $phpWord->addParagraphStyle('HerderFooterStyle', array('align' => 'center'));
        $header = $section->addHeader();
        $header->addText('CONFIDENTIAL','rHFStyle', 'pHFStyle');
        $footer = $section->addFooter();
        $footer->addText('CONFIDENTIAL', 'rHFStyle', 'pHFStyle');

        //logo

        $section->addImage("public/img/logo_small_print.png", $imageStyle);
        // null space
        $section->addText('');

        $text1 = __('label.DETAILS_INFORMATION_RECRUIT');
        $section->addText($text1, 'r2Style', 'p2Style');

        //***************  END OF HEADER ************
        //Data
        $text2 = __('label.BASIC_INFORMATION');
        $phpWord->addFontStyle('r3Style', array('bold' => true, 'italic' => false, 'size' => 10, 'underline' => 'single'));
        $phpWord->addParagraphStyle('p3Style', array('align' => 'left', 'spaceAfter' => 200));
        $section->addText($text2, 'r3Style', 'p3Style');

        $space = '&#032;&#032;&#032;&#032;&#032;&#032;';

        if (!empty($recruitProfile)) {

            //recruit img
            if (!empty($recruitProfile->photo) && file_exists('public/uploads/recruit/' . $recruitProfile->photo)) {
                $photo = 'public/uploads/recruit/' . $recruitProfile->photo;
            } else {
                $photo = 'public/img/unknown.png';
            }

            $section->addImage("$photo", $imageStyle2);

            //Endof recruit img

            if (!empty($recruitProfile->army_no)) {
                $text3 = '  1.  Chest No &#09;&#09; - &#09;' . $recruitProfile->army_no;
            } else {
                $text3 = '  1.  Recruit No &#09;&#09; - &#09;' . $recruitProfile->recruit_no;
            }

            $fullName = '';
            if (!empty($recruitProfile->full_name)) {
                $fullName = $recruitProfile->full_name;
            }


            $nickName = '';
            if (!empty($recruitProfile->nick_name)) {
                $nickName = $recruitProfile->nick_name;
            }

            $armsSvc = '';
            if (!empty($recruitProfile->arms_svc_id)) {
                $armsSvc = $armsServiceArr[$recruitProfile->arms_svc_id];
            }

            $religion = '';
            if (!empty($religionList[$recruitProfile->religion_id])) {
                $religion = $religionList[$recruitProfile->religion_id];
            }

            $rectTrade = '';
            if (isset($recruitProfile->recruit_trade)) {
                $rectTrade = $tradeArr[$recruitProfile->recruit_trade];
            }
            $trade = '';
            if (!empty($recruitProfile->trade_id)) {
                $trade = $allotedTradeArr[$recruitProfile->trade_id];
            }

            //permanent
            $permanentCountry = '';
            if (!empty($recruitAddress->permanent_country_id)) {
                if (!empty($countryArr[$recruitAddress->permanent_country_id])) {
                    $permanentCountry = $countryArr[$recruitAddress->permanent_country_id];
                }
            }
            $permanentDivision = '';
            if (!empty($recruitAddress->permanent_division_id)) {
                if (!empty($countryWiseDivisionArr[$recruitAddress->permanent_division_id])) {
                    $permanentDivision = $countryWiseDivisionArr[$recruitAddress->permanent_division_id];
                }
            }
            $permanentDistrict = '';
            if (!empty($recruitAddress->permanent_district_id)) {
                if (!empty($districtArr[$recruitAddress->permanent_district_id])) {
                    $permanentDistrict = $districtArr[$recruitAddress->permanent_district_id];
                }
            }
            $permanentThana = '';
            if (!empty($recruitAddress->permanent_thana_id)) {
                if (!empty($thanaArr[$recruitAddress->permanent_thana_id])) {
                    $permanentThana = $thanaArr[$recruitAddress->permanent_thana_id];
                }
            }

            $permanentPostOfc = '';
            if (!empty($recruitAddress->permanent_post_office)) {
                $permanentPostOfc = $recruitAddress->permanent_post_office;
            }
            $permanentPostCode = '';
            if (!empty($recruitAddress->permanent_post_code)) {
                $permanentPostCode = $recruitAddress->permanent_post_code;
            }
            $permanentVil = '';
            if (!empty($recruitAddress->permanent_vil_road_house)) {
                $permanentVil = $recruitAddress->permanent_vil_road_house;
            }

            //Present Address
            $presentCountry = '';
            if (!empty($recruitAddress->present_country_id)) {
                if (!empty($countryArr[$recruitAddress->present_country_id])) {
                    $presentCountry = $countryArr[$recruitAddress->present_country_id];
                }
            }
            $presentDivision = '';
            if (!empty($recruitAddress->present_division_id)) {
                if (!empty($countryWiseDivisionArr[$recruitAddress->present_division_id])) {
                    $presentDivision = $countryWiseDivisionArr[$recruitAddress->present_division_id];
                }
            }
            $presentDistrict = '';
            if (!empty($recruitAddress->present_district_id)) {
                if (!empty($districtArr[$recruitAddress->present_district_id])) {
                    $presentDistrict = $districtArr[$recruitAddress->present_district_id];
                }
            }
            $presentThana = '';
            if (!empty($recruitAddress->present_thana_id)) {
                if (!empty($thanaArr[$recruitAddress->present_thana_id])) {
                    $presentThana = $thanaArr[$recruitAddress->present_thana_id];
                }
            }

            $presentPostOfc = '';
            if (!empty($recruitAddress->present_post_office)) {
                $presentPostOfc = $recruitAddress->present_post_office;
            }
            $presentPostCode = '';
            if (!empty($recruitAddress->present_post_code)) {
                $presentPostCode = $recruitAddress->present_post_code;
            }
            $presentVil = '';
            if (!empty($recruitAddress->present_vil_road_house)) {
                $presentVil = $recruitAddress->present_vil_road_house;
            }

            $permanentBorderDist = '';
            if (!empty($recruitAddress->border_from_permanent_address)) {
                $permanentBorderDist = $recruitAddress->border_from_permanent_address . __('label.KM');
            }
            $presentBorderDist = '';
            if (!empty($recruitAddress->border_from_present_address)) {
                $presentBorderDist = $recruitAddress->border_from_present_address . __('label.KM');
            }



            $text4 = '  2.  Name &#09;&#09; - &#09;' . $fullName;
            $text5 = '  3.  Name &#09;&#09; - &#09;' . $nickName;
            $text6 = '  4.  ' . __('label.IDENTIFICATION_MARK') . '&#09; - &#09;' . $recruitProfile->indentification_mark;
            $text7 = '  5.  Arms &#38; Svc &#09;&#09; - &#09;' . $armsSvc;
            $text8 = '  6.  ' . __('label.BATCH') . '&#09;&#09; - &#09;' . $recruitProfile->batch_name;
            $text9 = '  7.  ' . __('label.RELIGION') . '&#09;&#09; - &#09;' . $religion;
            $text10 = '  8.  ' . __('label.CAST') . '&#09;&#09; - &#09;' . $recruitProfile->cast;
            $text11 = '  9.  ' . __('label.NID') . '&#09;&#09;&#09; - &#09;' . $recruitProfile->nid_no;
            $text12 = '  10.  ' . __('label.BIRTH_CERTIFICATE_NO') . '&#09; - &#09;' . $recruitProfile->birth_certificate_no;
            $text13 = '  11.  ' . __('label.MOBILE_NO') . '&#09;&#09; - &#09;' . $recruitProfile->mobile_no;
            $text14 = '  12.  ' . __('label.RECRUIT_TRADE') . '&#09; - &#09;' . $rectTrade;
            $text15 = '  13.  ' . __('label.TRADE') . '&#09; - &#09;' . $trade;
            $recHeight = $recruitProfile->ht_ft . '\' ' . $recruitProfile->ht_inch . '"';
            if ($recruitProfile->ht_ft == 0 && $recruitProfile->ht_inch == 0) {
                $recHeight = '';
            }
            $text16 = '  14.  ' . __('label.HEIGHT') . '&#09;&#09; - &#09;' . $recHeight;
            $text17 = '  15.  ' . __('label.EMAIL') . '&#09;&#09; - &#09;' . $recruitProfile->email;
            $text18 = '  16.  ' . __('label.DATE_OF_BIRTH') . '&#09; - &#09;' . $recruitProfile->date_of_birth;
            $text19 = '  17.  ' . __('label.TRANSFERRED_UNIT') . '&#09; - &#09;' . $rctTransUnit;
            $text20 = '  18.  ' . __('label.ADDRESS_BIRTH_CER_NID_ACCORDING');

            $html1 = "<p>$space (a). " . __('label.PERMANENT') . ": <b>" . __('label.COUNTRY') . ": </b>$permanentCountry <b>" . __('label.DIVISION') . ": </b>$permanentDivision"
                . " <b>" . __('label.DISTRICT') . ": </b>$permanentDistrict <b>" . __('label.THANA') . ": </b>$permanentThana"
                . " <b>" . __('label.POST_OFFICE') . ": </b>$permanentPostOfc <b>" . __('label.POST_CODE') . ": </b>$permanentPostCode"
                . " <b>Village &#47; Road and House: </b>$permanentVil </p>";
            $html2 = "<p>$space (b). " . __('label.PRESENT') . ": <b>" . __('label.COUNTRY') . ": </b>$presentCountry <b>" . __('label.DIVISION') . ": </b>$presentDivision"
                . " <b>" . __('label.DISTRICT') . ": </b>$presentDistrict <b>" . __('label.THANA') . ": </b>$presentThana"
                . " <b>" . __('label.POST_OFFICE') . ": </b>$presentPostOfc <b>" . __('label.POST_CODE') . ": </b>$presentPostCode"
                . " <b>Village &#47; Road and House: </b>$presentVil </p>";
            $html3 = "<p>$space (c). " . __('label.INSERT_BORDER_FROM_PERMANENT_ADDRESS') . ": $permanentBorderDist </p>";
            $html4 = "<p>$space (d). " . __('label.INSERT_BORDER_FROM_PRESENT_ADDRESS') . ": $presentBorderDist </p>";

            //Output Data
            $phpWord->addFontStyle('r4Style', array('bold' => false, 'italic' => false, 'size' => 9,'name' => 'Nirmala UI'));
            $phpWord->addParagraphStyle('p4Style', array('align' => 'left', 'spaceAfter' => 100));
            $section->addText($text3, 'r4Style', 'p4Style');
            $section->addText($text4, 'r4Style', 'p4Style');
            $section->addText($text5, 'r4Style', 'p4Style');
            $section->addText($text6, 'r4Style', 'p4Style');

            $section->addText($text7, 'r4Style', 'p4Style');
            $section->addText($text8, 'r4Style', 'p4Style');
            $section->addText($text9, 'r4Style', 'p4Style');
            $section->addText($text10, 'r4Style', 'p4Style');
            $section->addText($text11, 'r4Style', 'p4Style');
            $section->addText($text12, 'r4Style', 'p4Style');
            $section->addText($text13, 'r4Style', 'p4Style');
            $section->addText($text14, 'r4Style', 'p4Style');
            $section->addText($text15, 'r4Style', 'p4Style');
            $section->addText($text16, 'r4Style', 'p4Style');
            $section->addText($text17, 'r4Style', 'p4Style');
            $section->addText($text18, 'r4Style', 'p4Style');
            $section->addText($text19, 'r4Style', 'p4Style');
            $section->addText($text20, 'r4Style', 'p4Style');

            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html1);
            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html2);
            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html3);
            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html4);
        }

        //ENDOF RECRUIT BASIC INFO
        //*******************  skill to Agreement title ****************
        $html5 = "<p><b> 19. <u>" . __('label.SPECIAL_SKILL') . ".</u></b></p>";
        $html6 = "<p><b> 20. <u>" . __('label.GOVT_EXPERIENCE') . ".</u></b></p>";
        $html7 = "<p><b> 21. <u>" . __('label.EDUCATIONAL_LEVEL') . ".</u></b></p>";
        $html8 = "<p><b> 22. <u>" . __('label.STUDENT_LIFE_IMPORTANT_ACT') . ".</u></b></p>";
        $html9 = "<p>$space<b> (a). <u>" . __('label.ACADEMIC_IMPORTANT_ACTIVITIES') . ".</u></b></p>";
        $html10 = "<p>$space<b> (b). <u>" . __('label.POLITICAL_ACTIVITIES') . ".</u></b></p>";
        $html11 = "<p><b><u>" . __('label.FAMILY_INFORMATION') . ".</u></b></p>";
        $html12 = "<p><b> 23. <u>" . __('label.GENERAL') . ".</u></b></p>";

        $residence = '';
        if (!empty($generalInfo->residence)) {
            if (!empty($residenceArr[$generalInfo->residence])) {
                $residence = $residenceArr[$generalInfo->residence] . ' ' . __('label.FAMILY') . '.';
            }
        }

        $participation = '';
        if (!empty($generalInfo->participation)) {
            $participation = $generalInfo->participation;
        }
        $other = '';
        if (!empty($generalInfo->other)) {
            $other = $generalInfo->other;
        }


        $html13 = "<p>$space (a). <b>" . __('label.RESIDENCE') . ": </b> $residence </p>";
        $html14 = "<p>$space (b). <b>" . __('label.PARTICIPATION') . ": </b> $participation </p>";
        $html15 = "<p>$space (c). <b>" . __('label.OTHER') . ": </b> $other </p>";
        $html16 = "<p>24. <b><u>" . __('label.CASE_RELATED_INFORMATION') . ": </u></b></p>";

        $maritalStatus = '';
        if (!empty($generalInfo)) {
            $maritalStatus = !empty($maritalStatusArr[$generalInfo->marital_status]) ? $maritalStatusArr[$generalInfo->marital_status] : '';
        }

        $html17 = "<p>25. <b><u>" . __('label.MARITAL_STATUS') . ": </u></b> $maritalStatus</p>";
        $html18 = "<p>26. <b><u>" . __('label.MAIN_EARNING_MEMBER_OF_FAMILY') . ": </u></b></p>";
        $html19 = "<p>27. <b><u>" . __('label.DESCRIPTION_OF_FAMILY_MEMBER') . ": </u></b></p>";
        $html20 = "<p>28. <b><u>" . __('label.DESCRIPTION_OF_CLOSE_RELATIVES') . ": </u></b></p>";
        $html21 = "<p>29. <b><u>" . __('label.CLOSE_RELATIVES_LIVING_OVERSEAS') . ": </u></b></p>";
        $html22 = "<p>30. <b><u>" . __('label.ARMED_FORCES_LAW_ENFORCING_ORG') . ": </u></b></p>";
        $html23 = "<p>31. <b><u>" . __('label.VERIFICATION_INFORMATION') . ": </u></b></p>";
        $html24 = "<p>32. <b><u>" . __('label.AGREEMENT') . ": </u></b>&#032;&#032;" . __('label.AGREEMENT_TITLE') . "</p>";

        //ENDOF TITLE SKILL TO AGREEMENT
        //table style
        $tableStyle = array('borderSize' => 4, 'borderColor' => 'c3c3c3', 'cellMargin' => 0, 'alignment' => \PhpOffice\PhpWord\SimpleType\JcTable::CENTER, 'cellSpacing' => 0);
        //$tableFirstRowStyle1 = array('borderBottomSize' => 18, 'borderBottomColor' => 'c3c3c3', 'bgColor' => 'ffffff');
        $tableFirstRowStyle = array('borderBottomSize' => 6, 'borderBottomColor' => 'c3c3c3', 'bgColor' => 'ffffff');
        $cellVCentered = array('valign' => 'center');
        //$tableCellBtlrStyle = array('valign' => 'center', 'textDirection' => \PhpOffice\PhpWord\Style\Cell::TEXT_DIR_BTLR);
        $tableFontStyle = array('bold' => true);
        $cellColSpan1 = array('gridSpan' => 5, 'valign' => 'center');
        $cellHCentered = array('alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER);
        $cellRowSpan = array('vMerge' => 'restart', 'valign' => 'center', 'bgColor' => 'FFFFFF');
        $cellRowContinue = array('vMerge' => 'continue');


        //End of table style
        //null space
        $section->addText('');
        //skill
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html5);
        $phpWord->addTableStyle('skill', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('skill');
        $table->addRow(700);

        $table->addCell(500, $cellVCentered)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(2000, $cellVCentered)->addText(__('label.RECRUIT_SKILL'), $tableFontStyle);
        $table->addCell(3000, $cellVCentered)->addText(__('label.AWARD_INST'), $tableFontStyle);
        $table->addCell(2000, $cellVCentered)->addText(__('label.ACHIEVEMENT'), $tableFontStyle);
        $table->addCell(2500, $cellVCentered)->addText(__('label.REMARKS'), $tableFontStyle);

        if (!$specialSkill->isEmpty()) {
            $sl = 0;
            foreach ($specialSkill as $skill) {
                $rectSkill = '';
                if (!empty($rectSkillArr[$skill->rec_skill_id])) {
                    $rectSkill = $rectSkillArr[$skill->rec_skill_id];
                }

                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(2000)->addText($rectSkill);
                $table->addCell(3000)->addText($skill->award_inst);
                $table->addCell(2000)->addText($skill->achievement);
                $table->addCell(2500)->addText($skill->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan1)->addText(__('label.NO_DATA_FOUND'));
        }

        // Previous Job table
        //null space
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html6);

        $cellColSpan2 = array('gridSpan' => 2, 'valign' => 'center');
        $cellColSpan3 = array('gridSpan' => 6, 'valign' => 'center');
        $phpWord->addTableStyle('job', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('job');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.INSTITUTE_NAME'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.APPOINTMENT'), $tableFontStyle);

        $cell1 = $table->addCell(2000, $cellColSpan2);
        $textrun1 = $cell1->addTextRun($cellHCentered);
        $textrun1->addText(__('label.DURATION'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        // 2nd row
        $table->addRow();
        $table->addCell(null, $cellRowContinue);
        $table->addCell(null, $cellRowContinue);
        $table->addCell(null, $cellRowContinue);
        $table->addCell(2000, $cellVCentered)->addText(__('label.FROM_DATE'), $tableFontStyle, $cellHCentered);
        $table->addCell(2000, $cellVCentered)->addText(__('label.TO_DATE'), $tableFontStyle, $cellHCentered);
        $table->addCell(null, $cellRowContinue);

        //data
        if (!$govtJobExperience->isEmpty()) {
            $sl = 0;
            foreach ($govtJobExperience as $jobExperience) {
                $table->addRow();
                if ($jobExperience->applicable_status == '2') {
                    $table->addCell(2000, $cellColSpan3)->addText(__('label.NOT_APPLICABLE'));
                } else {
                    $table->addCell(500)->addText(++$sl);
                    $table->addCell(3000)->addText($jobExperience->institute_name);
                    $table->addCell(2000)->addText($jobExperience->appointment);
                    $table->addCell(2000)->addText($jobExperience->from_date);
                    $table->addCell(2000)->addText($jobExperience->to_date);
                    $table->addCell(2500)->addText($jobExperience->remarks);
                }
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan3)->addText(__('label.NO_DATA_FOUND'));
        }

        //end job experience
        //Sart Education Label Table
        //null space
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html7);

        $cellColSpan4 = array('gridSpan' => 10, 'valign' => 'center');
        $phpWord->addTableStyle('Edu', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Edu');
        $table->addRow(700);

        $table->addCell(500, $cellVCentered)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.ACADEMIC_LEVEL'), $tableFontStyle);
        $table->addCell(1500, $cellVCentered)->addText(__('label.INSTITUTE_NAME'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.YEAR_ACHIVEMENT'), $tableFontStyle);
        $table->addCell(1500, $cellVCentered)->addText(__('label.REGISTRATION_NUMBER'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.DIVISION'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.BOARD'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.RESULT'), $tableFontStyle);
        $table->addCell(1000, $cellVCentered)->addText(__('label.GRADE'), $tableFontStyle);
        $table->addCell(1500, $cellVCentered)->addText(__('label.REMARKS'), $tableFontStyle);

        if (!$eduLevel->isEmpty()) {
            $sl = 0;
            foreach ($eduLevel as $edu) {
                $eduLavel = '';
                if (!empty($edu->academic_level_id)) {
                    $eduLavel = $academicLevelArr[$edu->academic_level_id];
                }

                $eduDivision = '';
                if (!empty($divisionArr[$edu->division])) {
                    $eduDivision = $divisionArr[$edu->division];
                }
                $board = '';
                if (!empty($boardArr[$edu->board_id])) {
                    $board = $boardArr[$edu->board_id];
                }
                $grade = '';
                if (!empty($gradeArr[$edu->grade_id])) {
                    $grade = $gradeArr[$edu->grade_id];
                }

                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(1000)->addText($eduLavel);
                $table->addCell(1500)->addText($edu->institute_name);
                $table->addCell(1000)->addText($edu->year_achivement);
                $table->addCell(1500)->addText($edu->registration_no);
                $table->addCell(1000)->addText($eduDivision);
                $table->addCell(1000)->addText($board);
                $table->addCell(1000)->addText($edu->result);
                $table->addCell(1000)->addText($grade);
                $table->addCell(1500)->addText($edu->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan4)->addText(__('label.NO_DATA_FOUND'));
        }

        //END OF EDU DATA TABLE
        //START Student Info
        //null space
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html8);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html9);

        $phpWord->addTableStyle('Academic', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Academic');
        $table->addRow(700);

        $table->addCell(500, $cellVCentered)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(3000, $cellVCentered)->addText(__('label.INSTITUTE_NAME'), $tableFontStyle);
        $table->addCell(2000, $cellVCentered)->addText(__('label.STUDY_DURATION'), $tableFontStyle);
        $table->addCell(2000, $cellVCentered)->addText(__('label.CLASS'), $tableFontStyle);
        $table->addCell(2500, $cellVCentered)->addText(__('label.ACHIEVEMENT'), $tableFontStyle);

        if (!$academicStudents->isEmpty()) {
            $sl = 0;
            foreach ($academicStudents as $academicStudentInfo) {
                $studyYear = '';
                if (!empty($academicStudentInfo->study_from_year) && !empty($academicStudentInfo->study_to_year)) {
                    $studyYear = $academicStudentInfo->study_from_year . '-' . $academicStudentInfo->study_to_year;
                } else if (!empty($academicStudentInfo->study_from_year)) {
                    $studyYear = $academicStudentInfo->study_from_year;
                } else if (!empty($academicStudentInfo->study_to_year)) {
                    $studyYear = $academicStudentInfo->study_to_year;
                }

                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(3000)->addText($academicStudentInfo->institute_name);
                $table->addCell(2000)->addText($studyYear);
                $table->addCell(2000)->addText($academicStudentInfo->class);
                $table->addCell(2500)->addText($academicStudentInfo->achievement);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan1)->addText(__('label.NO_DATA_FOUND'));
        }

        //political acrtivities
        //null space
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html10);

        $cellColSpan5 = array('gridSpan' => 7, 'valign' => 'center');
        $phpWord->addTableStyle('Political', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Political');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(4000, $cellRowSpan)->addText(__('label.POLITICAL_PARTY_NAME'), $tableFontStyle);
        $table->addCell(1500, $cellRowSpan)->addText(__('label.YEAR'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.DESIGNATION'), $tableFontStyle);

        $cell1 = $table->addCell(2000, $cellColSpan2);
        $textrun1 = $cell1->addTextRun($cellHCentered);
        $textrun1->addText(__('label.TENURE'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        // 2nd row
        $table->addRow();
        $table->addCell(null, $cellRowContinue);
        $table->addCell(null, $cellRowContinue);
        $table->addCell(null, $cellRowContinue);
        $table->addCell(null, $cellRowContinue);
        $table->addCell(2000, $cellVCentered)->addText(__('label.FROM_DATE'), $tableFontStyle, $cellHCentered);
        $table->addCell(2000, $cellVCentered)->addText(__('label.TO_DATE'), $tableFontStyle, $cellHCentered);
        $table->addCell(null, $cellRowContinue);

        // data
        if (!$politicalActivities->isEmpty()) {
            $sl = 0;
            foreach ($politicalActivities as $politicalActivityInfo) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(4000)->addText($politicalActivityInfo->political_party_name);
                $table->addCell(1500)->addText($politicalActivityInfo->year);
                $table->addCell(2000)->addText($politicalActivityInfo->designation);
                $table->addCell(2000)->addText($politicalActivityInfo->from_date);
                $table->addCell(2000)->addText($politicalActivityInfo->to_date);
                $table->addCell(2000)->addText($politicalActivityInfo->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan5)->addText(__('label.NO_DATA_FOUND'));
        }

        //END OF STUDENT INFO TABLE
        //Family Info
        //null space
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html11);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html12);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html13);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html14);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html15);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html16);

        if (!empty($generalInfo->civil_case_cat_id) || !empty($generalInfo->section) || !empty($generalInfo->description)) {
            $cellColSpan6 = array('gridSpan' => 3, 'valign' => 'center');
            $phpWord->addTableStyle('case', $tableStyle, $tableFirstRowStyle);
            $table = $section->addTable('case');
            $table->addRow(700);

            $table->addCell(4000, $cellRowSpan)->addText(__('label.CATEGORY'), $tableFontStyle);
            $table->addCell(3000, $cellRowSpan)->addText(__('label.SECTION'), $tableFontStyle);
            $table->addCell(3000, $cellRowSpan)->addText(__('label.DESCRIPTION'), $tableFontStyle);

            //            data
            $civilCase = '';
            if (!empty($civilCaseCatArr[$generalInfo->civil_case_cat_id])) {
                $civilCase = $civilCaseCatArr[$generalInfo->civil_case_cat_id];
            }

            $generalInfoSection = '';
            if (!empty($generalInfo->section)) {
                $generalInfoSection = $generalInfo->section;
            }

            $description = '';
            if (!empty($generalInfo->description)) {
                $description = $generalInfo->description;
            }
            $table->addRow();
            $table->addCell(4000)->addText($civilCase);
            $table->addCell(3000)->addText($generalInfoSection);
            $table->addCell(3000)->addText($description);
        }

        //null space marital status
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html17);
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html18);

        //Main Earning table
        $cellColSpan7 = array('gridSpan' => 8, 'valign' => 'center');
        $phpWord->addTableStyle('mainEarn', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('mainEarn');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.NAME'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.RELATION'), $tableFontStyle);
        $table->addCell(4000, $cellRowSpan)->addText(__('label.DETAIL_ADDRESS'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.MOBILE'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.PROFESSION'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.MONTHLY_INCOME'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        //DATA
        if (!$earningInfo->isEmpty()) {
            $sl = 0;
            foreach ($earningInfo as $information) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(1000)->addText($information->name);
                $relatinFm = !empty($information->relation_family_id) ? $familyRelationArr[$information->relation_family_id] : '';
                $table->addCell(1000)->addText($relatinFm);

                //address
                $countryMainEarn = !empty($information->country_id) ? $countryArr[$information->country_id] : '';
                $divisionMainEarn = !empty($information->division_id) ? $countryWiseDivisionArr[$information->division_id] : ' ';
                $districtMainEarn = !empty($information->district_id) ? $districtArr[$information->district_id] : ' ';
                $thanaMainEarn = !empty($information->thana_id) ? $thanaArr[$information->thana_id] : ' ';
                $postOfcMainEarn = !empty($information->post_office) ? $information->post_office : ' ';
                $postCodeMainEarn = !empty($information->post_code) ? $information->post_code : ' ';
                $vilMainEarn = !empty($information->vil_road_house) ? $information->vil_road_house : ' ';

                $addressMainEarn = "<p><b>" . __('label.COUNTRY') . ": </b>$countryMainEarn<br></br><b>" . __('label.DIVISION') . ": </b>$divisionMainEarn<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$districtMainEarn<br></br><b>" . __('label.THANA') . ": </b>$thanaMainEarn<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$postOfcMainEarn<br></br><b>" . __('label.POST_CODE') . ": </b>$postCodeMainEarn<br></br>"
                    . "<b>Village &#47; Road and House: </b>$vilMainEarn</p>";
                $cell = $table->addCell(4000);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell, $addressMainEarn);
                $table->addCell(1000)->addText($information->mobile);
                $profession = !empty($professionArr[$information->profession_id]) ? $professionArr[$information->profession_id] : '';
                $table->addCell(1000)->addText($profession);
                $table->addCell(1000)->addText($information->monthly_income);
                $table->addCell(1000)->addText($information->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan7)->addText(__('label.NO_DATA_FOUND'));
        }

        //Family Members info table
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html19);

        $cellColSpan8 = array('gridSpan' => 7, 'valign' => 'center');
        $phpWord->addTableStyle('fmInfo', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('fmInfo');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.RELATION'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.NAME'), $tableFontStyle);
        $table->addCell(500, $cellRowSpan)->addText(__('label.AGE'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.PERMANENT_ADDRESS'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.PRESENT_ADDRESS'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.PROFESSION'), $tableFontStyle);

        //DATA
        if (!$memberInfo->isEmpty()) {
            $sl = 0;
            foreach ($memberInfo as $information) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $relationFm = !empty($information->relation_family_id) ? $familyRelationArr[$information->relation_family_id] : '';
                $table->addCell(2000)->addText($relationFm);
                $table->addCell(2000)->addText($information->name);
                $table->addCell(500)->addText($information->age);

                //permanent address
                $perCountryMemInfo = !empty($information->permanent_country_id) ? $countryArr[$information->permanent_country_id] : ' ';
                $perDivisionMemInfo = !empty($information->permanent_division_id) ? $countryWiseDivisionArr[$information->permanent_division_id] : ' ';
                $perDistrictMemInfo = !empty($information->permanent_district_id) ? $districtArr[$information->permanent_district_id] : ' ';
                $perThanaMemInfo = !empty($information->permanent_thana_id) ? $thanaArr[$information->permanent_thana_id] : ' ';
                $perPostOfcMemInfo = !empty($information->permanent_post_office) ? $information->permanent_post_office : ' ';
                $perPostCodeMemInfo = !empty($information->permanent_post_code) ? $information->permanent_post_code : ' ';
                $perVilMemInfo = !empty($information->permanent_vil_road_house) ? $information->permanent_vil_road_house : ' ';

                $perManentAddressMemInfo = "<p><b>" . __('label.COUNTRY') . ": </b>$perCountryMemInfo <br></br><b>" . __('label.DIVISION') . ": </b>$perDivisionMemInfo<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$perDistrictMemInfo<br></br><b>" . __('label.THANA') . ": </b>$perThanaMemInfo<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$perPostOfcMemInfo<br></br><b>" . __('label.POST_CODE') . ": </b>$perPostCodeMemInfo<br></br>"
                    . "<b>Village &#47; Road and House: </b>$perVilMemInfo</p>";
                //present address
                $preCountryMemInfo = !empty($information->present_country_id) ? $countryArr[$information->present_country_id] : ' ';
                $preDivisionMemInfo = !empty($information->present_division_id) ? $countryWiseDivisionArr[$information->present_division_id] : ' ';
                $preDistrictMemInfo = !empty($information->present_district_id) ? $districtArr[$information->present_district_id] : ' ';
                $preThanaMemInfo = !empty($information->present_thana_id) ? $thanaArr[$information->present_thana_id] : ' ';
                $prePostOfcMemInfo = !empty($information->present_post_office) ? $information->present_post_office : ' ';
                $prePostCodeMemInfo = !empty($information->present_post_code) ? $information->present_post_code : ' ';
                $preVilMemInfo = !empty($information->present_vil_road_house) ? $information->present_vil_road_house : ' ';

                $preManentAddressMemInfo = "<p><b>" . __('label.COUNTRY') . ": </b>$preCountryMemInfo<br></br><b>" . __('label.DIVISION') . ": </b>$preDivisionMemInfo<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$preDistrictMemInfo<br></br><b>" . __('label.THANA') . ": </b>$preThanaMemInfo<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$prePostOfcMemInfo<br></br><b>" . __('label.POST_CODE') . ": </b>$prePostCodeMemInfo<br></br>"
                    . "<b>Village &#47; Road and House: </b>$preVilMemInfo</p>";

                $cell2 = $table->addCell(2500);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell2, $perManentAddressMemInfo);
                $cell3 = $table->addCell(2500);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell3, $preManentAddressMemInfo);

                $professionMemInfo = !empty($professionArr[$information->profession_id]) ? $professionArr[$information->profession_id] : '';
                $table->addCell(1000)->addText($professionMemInfo);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan8)->addText(__('label.NO_DATA_FOUND'));
        }

        // Close Relatives
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html20);

        $phpWord->addTableStyle('closeRelative', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('closeRelative');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.RELATION'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.NAME'), $tableFontStyle);
        $table->addCell(500, $cellRowSpan)->addText(__('label.AGE'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.PERMANENT_ADDRESS'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.PRESENT_ADDRESS'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.PROFESSION'), $tableFontStyle);

        //DATA
        if (!$relativeInfo->isEmpty()) {
            $sl = 0;
            foreach ($relativeInfo as $info) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $relationClose = !empty($info->relation_close_relative_id) ? $closeRelationArr[$info->relation_close_relative_id] : '';
                $table->addCell(2000)->addText($relationClose);
                $table->addCell(2000)->addText($info->name);
                $table->addCell(500)->addText($info->age);

                //permanent address
                $perCountryCloseRel = !empty($info->permanent_country_id) ? $countryArr[$info->permanent_country_id] : ' ';
                $perDivisionCloseRel = !empty($info->permanent_division_id) ? $countryWiseDivisionArr[$info->permanent_division_id] : ' ';
                $perDistrictCloseRel = !empty($info->permanent_district_id) ? $districtArr[$info->permanent_district_id] : ' ';
                $perThanaCloseRel = !empty($info->permanent_thana_id) ? $thanaArr[$info->permanent_thana_id] : ' ';
                $perPostOfcCloseRel = !empty($info->permanent_post_office) ? $info->permanent_post_office : ' ';
                $perPostCodeCloseRel = !empty($info->permanent_post_code) ? $info->permanent_post_code : ' ';
                $perVilCloseRel = !empty($info->permanent_vil_road_house) ? $info->permanent_vil_road_house : ' ';

                $permanentAddressCloseRel = "<p><b>" . __('label.COUNTRY') . ": </b>$perCountryCloseRel<br></br><b>" . __('label.DIVISION') . ": </b>$perDivisionCloseRel<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$perDistrictCloseRel<br></br><b>" . __('label.THANA') . ": </b>$perThanaCloseRel<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$perPostOfcCloseRel<br></br><b>" . __('label.POST_CODE') . ": </b>$perPostCodeCloseRel<br></br>"
                    . "<b>Village &#47; Road and House: </b>$perVilCloseRel</p>";
                //present address
                $preCountryCloseRel = !empty($info->present_country_id) ? $countryArr[$info->present_country_id] : ' ';
                $preDivisionCloseRel = !empty($info->present_division_id) ? $countryWiseDivisionArr[$info->present_division_id] : ' ';
                $preDistrictCloseRel = !empty($info->present_district_id) ? $districtArr[$info->present_district_id] : ' ';
                $preThanaCloseRel = !empty($info->present_thana_id) ? $thanaArr[$info->present_thana_id] : ' ';
                $prePostOfcCloseRel = !empty($info->present_post_office) ? $info->present_post_office : ' ';
                $prePostCodeCloseRel = !empty($info->present_post_code) ? $info->present_post_code : ' ';
                $preVilCloseRel = !empty($info->present_vil_road_house) ? $info->present_vil_road_house : ' ';

                $presentAddressCloseRel = "<p><b>" . __('label.COUNTRY') . ": </b>$preCountryCloseRel<br></br><b>" . __('label.DIVISION') . ": </b>$preDivisionCloseRel<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$preDistrictCloseRel<br></br><b>" . __('label.THANA') . ": </b>$preThanaCloseRel<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$prePostOfcCloseRel<br></br><b>" . __('label.POST_CODE') . ": </b>$prePostCodeCloseRel<br></br>"
                    . "<b>Village &#47; Road and House: </b>$preVilCloseRel</p>";

                $cell4 = $table->addCell(2500);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell4, $permanentAddressCloseRel);
                $cell5 = $table->addCell(2500);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell5, $presentAddressCloseRel);

                $professionCloseRel = !empty($professionArr[$info->profession_id]) ? $professionArr[$info->profession_id] : '';
                $table->addCell(1000)->addText($professionCloseRel);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan8)->addText(__('label.NO_DATA_FOUND'));
        }


        //Overseas Close Relatives

        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html21);

        $phpWord->addTableStyle('Overseas', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Overseas');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.RELATION'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.NAME'), $tableFontStyle);
        $table->addCell(500, $cellRowSpan)->addText(__('label.AGE'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.PROFESSION'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.ADDRESS_OF_RESIDENCE'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        //DATA
        if (!$overseasRelativeInfo->isEmpty()) {
            $sl = 0;
            foreach ($overseasRelativeInfo as $info) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $table->addCell(2000)->addText($info->relation);
                $table->addCell(2000)->addText($info->name);
                $table->addCell(500)->addText($info->age);
                $relationOverseas = !empty($professionArr[$info->profession_id]) ? $professionArr[$info->profession_id] : '';
                $table->addCell(1000)->addText($relationOverseas);
                $table->addCell(3000)->addText($info->residence_address);
                $table->addCell(2000)->addText($info->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan8)->addText(__('label.NO_DATA_FOUND'));
        }

        //Armed Forces table
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html22);

        $phpWord->addTableStyle('Armed', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Armed');
        $table->addRow(700);

        $designationName = __('label.DESIGNATION') . ' &#38; ' . __('label.NAME');
        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText($designationName, $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.RELATION'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.APPOINTMENT'), $tableFontStyle);
        $table->addCell(2000, $cellRowSpan)->addText(__('label.ORGANIZATION'), $tableFontStyle);
        $table->addCell(2500, $cellRowSpan)->addText(__('label.ADDRESS'), $tableFontStyle);
        $table->addCell(1000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        //DATA
        if (!$servingRelativeInfo->isEmpty()) {
            $sl = 0;
            foreach ($servingRelativeInfo as $information) {
                $table->addRow();
                $table->addCell(500)->addText(++$sl);
                $desigName = $info->designation . ' ' . $info->name;
                $table->addCell(2000)->addText($desigName);
                $table->addCell(1000)->addText($information->relation);
                $table->addCell(1000)->addText($information->appointment);
                $table->addCell(2000)->addText($information->organization);

                //address
                $countryServing = !empty($information->country_id) ? $countryArr[$information->country_id] : '';
                $divisionServing = !empty($information->division_id) ? $countryWiseDivisionArr[$information->division_id] : ' ';
                $districtServing = !empty($information->district_id) ? $districtArr[$information->district_id] : ' ';
                $thanaServing = !empty($information->thana_id) ? $thanaArr[$information->thana_id] : ' ';
                $postOfcServing = !empty($information->post_office) ? $information->post_office : ' ';
                $postCodeServing = !empty($information->post_code) ? $information->post_code : ' ';
                $vilServing = !empty($information->vil_road_house) ? $information->vil_road_house : ' ';

                $addressServing = "<p><b>" . __('label.COUNTRY') . ": </b>$countryServing<br></br><b>" . __('label.DIVISION') . ": </b>$divisionServing<br></br>"
                    . "<b>" . __('label.DISTRICT') . ": </b>$districtServing<br></br><b>" . __('label.THANA') . ": </b>$thanaServing<br></br>"
                    . "<b>" . __('label.POST_OFFICE') . ": </b>$postOfcServing<br></br><b>" . __('label.POST_CODE') . ": </b>$postCodeServing<br></br>"
                    . "<b>Village &#47; Road and House: </b>$vilServing</p>";

                $cell6 = $table->addCell(2500);
                \PhpOffice\PhpWord\Shared\Html::addHtml($cell6, $addressServing);
                $table->addCell(1000)->addText($information->remarks);
            }
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan8)->addText(__('label.NO_DATA_FOUND'));
        }

        //Verification
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html23);

        $phpWord->addTableStyle('Verification', $tableStyle, $tableFirstRowStyle);
        $table = $section->addTable('Verification');
        $table->addRow(700);

        $table->addCell(500, $cellRowSpan)->addText(__('label.SERIAL'), $tableFontStyle);
        $table->addCell(2500, $cellRowSpan)->addText(__('label.SENDING_DATE'), $tableFontStyle);
        $table->addCell(2500, $cellRowSpan)->addText(__('label.RECEIVED_DATE'), $tableFontStyle);
        $table->addCell(1500, $cellRowSpan)->addText(__('label.STATUS'), $tableFontStyle);
        $table->addCell(3000, $cellRowSpan)->addText(__('label.REMARKS'), $tableFontStyle);

        //DATA
        if (!empty($verificationInfo)) {
            $sl = 0;

            $table->addRow();
            $table->addCell(500)->addText(++$sl);
            $table->addCell(2500)->addText($verificationInfo->sending_date);
            $table->addCell(2500)->addText($verificationInfo->received_date);
            $verificationStatus = !empty($verificationInfo->status) ? ($verificationInfo->status == '1') ? __('label.YES') : __('label.NO') : '';
            $verificationRemarks = ($verificationInfo->status == '2') ? $verificationInfo->remarks : '';
            $table->addCell(1500)->addText($verificationStatus);
            $table->addCell(3000)->addText($verificationRemarks);
        } else {
            $table->addRow();
            $table->addCell(2000, $cellColSpan1)->addText(__('label.NO_DATA_FOUND'));
        }

        //agreement
        $section->addText('');
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html24);

        // Saving the document as OOXML file...
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');

        try {
            $objWriter->save(storage_path('Recruit-bio-data.docx'));
        } catch (Exception $e) {
        }
        return response()->download(storage_path('Recruit-bio-data.docx'));
    }
}
