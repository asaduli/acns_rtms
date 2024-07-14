<?php

namespace App\Http\Controllers;
use App\Models\BonusPenaltyMks;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\MutualAssessment;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\ArmsService;
use App\Models\Skill;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
use App\Models\AcademicLevel;
use App\Models\Board;
use App\Models\Grade;
use App\Models\Profession;
use App\Models\CivilCaseCategory;
use App\Models\RelationFamily;
use App\Models\Trade;
use App\Models\RecDivision;
use App\Models\CompanyToPlatoon;
use App\Models\RecruitToPlatoon;
use App\Models\Marking;
use App\Models\ObservationMarking;
use App\Models\CourseReport;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Models\InstructorParameterConfiguration;
use App\Models\Unit;
use Helper;
use DB;
use Session;

class DynamicSearchController extends Controller
{

    public function index(Request $request)
    {

        //filter
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_OPT_2')] + RecruitBatch::where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = $targetArr = $batchTotalWtList = $achieveWt = $courseReportArr = [];
        $armsServiceList = array('0' => __('label.SELECT_OPT_2')) + ArmsService::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('code', 'id')->toArray();
        $religionList = array(
            '0' => __('label.SELECT_OPT_2'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS')
        );

        $skillList = ['0' => __('label.SELECT_OPT_2')] + Skill::orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $divisionList = ['0' => __('label.SELECT_OPT_2')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_OPT_2')] + District::where('division_id', $request->division_id)->pluck('name', 'id')->toArray();
        $thanaList = ['0' => __('label.SELECT_OPT_2')] + Thana::where('district_id', $request->district_id)->pluck('name', 'id')->toArray();

        $academicLevelList = ['0' => __('label.SELECT_OPT_2')] + AcademicLevel::where('status', '1')->pluck('name', 'id')->toArray();
        $boardList = ['0' => __('label.SELECT_OPT_2')] + Board::pluck('name', 'id')->toArray();
        $gradeArr = Grade::pluck('name', 'id')->toArray();
        $gradeList = ['0' => __('label.SELECT_OPT')] + $gradeArr;
        $eduDivisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + RecDivision::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $maritalStatusList = ['0' => __('label.SELECT_OPT_2')] + ['1' => 'Married', '2' => 'Unmarried', '3' => 'Divorced', '4' => 'Widowed'];

        $residenceList = ['0' => __('label.SELECT_OPT_2')] + ['1' => 'Single', '2' => 'Joint'];

        $civilCaseCatList = ['0' => __('label.SELECT_CIVIL_CASE_CATEGORY_OPT')] + CivilCaseCategory::where('status', '1')
            ->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $professionList = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::where('status', '1')->orderBy('order', 'asc')
            ->pluck('name', 'id')->toArray();
        $familyRelationList = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::where('status', '1')->pluck('name', 'id')->toArray();
        $verificationList = ['0' => __('label.SELECT_OPT_2'), '1' => __('label.YES'), '2' => __('label.NO')];

        $tradeList = ['0' => __('label.SELECT_OPT_2')] + ['1' => 'Trade 1', '2' => 'Trade 2'];

        //company

        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->select(
                DB::raw('CONCAT(company.name," (",company.code,")") as companyName'),
                'company.id',
            )
            ->get();

        $companyListArr = array();
        foreach ($companyArr as $company) {
            $companyListArr[$company->id] = $company->companyName;
        }
        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyListArr;

        //allocate trade
        $allocteTradeList = ['0' => __('label.SELECT_OPT_2')] + Trade::where('status', '1')->orderBy('order', 'asc')
            ->pluck('name', 'id')->toArray();
        $unitList = ['0'=>__('label.SELECT_OPT_2')]+ Unit::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();

        $districtArr = District::pluck('name', 'id')->toArray();
        $thanaArr = Thana::pluck('name', 'id')->toArray();

        //column Select
        $columnArr = [
            '1' => __('label.SERIAL'),
            '2' => __('label.PHOTO'),
            '3' => __('label.RECRUIT_NO'),
            '4' => __('label.CHEST_NO'),
            '5' => __('label.NAME'),
            '6' => __('label.RECRUIT_TRADE'),
            '7' => __('label.ALLOCATE_TRADE'),
            '8' => __('label.ARMS_SERVICES'),
            '9' => __('label.BATCH'),
            // '10' => __('label.CENTER'),
            '11' => __('label.ACADEMIC_LEVEL'),
            '12' => __('label.GRADE'),
            '13' => __('label.SKILL'),
            '14' => __('label.MARITAL_STATUS'),
            '15' => __('label.RELIGION'),
            '16' => __('label.MOBILE'),
            '17' => __('label.HEIGHT'),
            '18' => __('label.DATE_OF_BIRTH'),
            '19' => __('label.TRANSFERRED_UNIT'),
            '20' => __('label.IDENTIFICATION_MARK'),
            '21' => __('label.CASE_RELATED_INFO'),
            '22' => __('label.DIVISION'),
            '23' => __('label.DISTRICT'),
            '24' => __('label.THANA'),
            '25' => __('label.BORDER_DISTANCE'),
            '26' => __('label.VERIFICATION'),
            '27' => __('label.PROFESSION'),
            '28' => __('label.RELATION'),
            '29' => __('label.VIEW'),
        ];


        //        end filter
        //****************** Dynamic Report Generate Start ********************************
        //:::::::::::::::::: Dynamic Report Generate Start ::::::::::::::::::::::::::::::::
        $targetColumn = [];
        if ($request->generate == 'true') {
            $checkArr = $this->requestCheck($request);

            $targetArr = [];
            if (!empty($checkArr)) {

                //company wise recruit
                $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.company_id', $request->company_id);
                if (!empty($request->batch_id)) {
                    $companyWisePlatoon = $companyWisePlatoon->where('company_to_platoon.batch_id', $request->batch_id);
                }
               $companyWisePlatoon = $companyWisePlatoon->where('company_to_platoon.center_id',1)->pluck('company_to_platoon.platoon_id')->toArray();





                $activeTerm = TermToBatch::where('status', '1');
                if (!empty($request->batch_id)) {
                    $activeTerm = $activeTerm->where('batch_id', $request->batch_id);
                }

             $activeTerm = $activeTerm->where('center_id', 1)->pluck('term_id')->toArray();



                $recruitToPlatoonArr = [];
                if (!empty($activeTerm)) {
                    $recruitToPlatoonArr = RecruitToPlatoon::whereIn('term_id', $activeTerm)
                        ->whereIn('platoon_id', $companyWisePlatoon);
                    if (!empty($request->batch_id)) {
                        $recruitToPlatoonArr = $recruitToPlatoonArr->where('batch_id', $request->batch_id);
                    }
           $recruitToPlatoonArr = $recruitToPlatoonArr->where('center_id', 1)->pluck('recruit_id')->toArray();
                }


                $recruitNo = '';
                $chestNo = '';
                if (!empty($request->recruit_no)) {
                    $recruitNo = explode(',', $request->recruit_no);
                }
                if (!empty($request->chest_no)) {
                    $chestNo = explode(',', $request->chest_no);
                }
        
                    $centerId = 1;


                $targetArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->leftJoin('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_fm_general_info', 'rec_fm_general_info.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_fm_earning_info', 'rec_fm_earning_info.recruit_id', '=', 'recruit.id')
                    ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
                    ->leftJoin('rec_verificaion_info', 'rec_verificaion_info.recruit_id', '=', 'recruit.id')
                    ->leftJoin('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                    ->leftJoin('training_year', 'training_year.id', '=', 'recruit_batch.training_year_id')
                    ->leftJoin('center', 'center.id', '=', 'recruit.center_id')
                    ->leftJoin('recruit_to_unit','recruit_to_unit.recruit_id','recruit.id')
                    ->groupBy('recruit.id')
                    ->select(
                        'recruit.id',
                        'recruit.recruit_no',
                        'recruit.batch_id',
                        'recruit.center_id',
                        'recruit_batch.training_year_id',
                        'recruit.full_name',
                        'recruit.photo',
                        'recruit.date_of_birth',
                        'arms_service.code',
                        'recruit.recruit_trade',
                        'recruit_to_trade.trade_id',
                        'recruit_to_unit.unit_id',
                        'center.name as center_name',
                        'recruit_batch.name as batch_name',
                        'rec_edu_level.academic_level_id',
                        'rec_edu_level.grade_id',
                        'rec_edu_level.result',
                        'rec_special_skill.rec_skill_id',
                        'rec_fm_general_info.marital_status',
                        'recruit.religion_id',
                        'rec_fm_general_info.civil_case_cat_id',
                        'recruit.mobile_no',
                        'rec_address.permanent_division_id',
                        'rec_address.permanent_district_id',
                        'rec_address.permanent_thana_id',
                        'rec_verificaion_info.status as verify_status',
                        'rec_fm_member.profession_id',
                        'rec_fm_earning_info.relation_family_id',
                        'rec_fm_earning_info.name as earner_name',
                        'rec_fm_earning_info.monthly_income',
                        'recruit.army_no',
                        'recruit.transferred_unit',
                        'recruit.indentification_mark',
                        'rec_address.border_from_permanent_address as border_distance',
                        'recruit.ht_ft',
                        'recruit.ht_inch',
                        DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch")
                    );
                $searchText = $request->fil_search;

                if (!empty($searchText)) {
                    $targetArr->where(function ($query) use ($searchText) {
                        $query->where('recruit.full_name', 'LIKE', '%' . $searchText . '%');
                    });
                }
                if (!empty($request->company_id)) {
                    $targetArr = $targetArr->whereIn('recruit.id', $recruitToPlatoonArr);
                }

                if (!empty($recruitNo)) {
                    $targetArr = $targetArr->whereIn('recruit.recruit_no', $recruitNo);
                }
                if (!empty($request->chest_no)) {
                    $targetArr = $targetArr->whereIn('recruit.army_no', $chestNo);
                }

                $ft = !empty($request->ft) ? $request->ft : 0;
                $ftTo = !empty($request->ft_to) ? $request->ft_to : 0;
                $inch = !empty($request->inch) ? $request->inch : 0;
                $inchTo = !empty($request->inch_to) ? $request->inch_to : 0;
                $height = ($ft * 12) + $inch;
                $heightTo = ($ftTo * 12) + $inchTo;

                if (!empty($height)) {
                    $targetArr = $targetArr->having('height_in_inch', '>=', $height);
                }
                if (!empty($heightTo)) {
                    $targetArr = $targetArr->having('height_in_inch', '<=', $heightTo);
                }


                if (!empty($request->trans_unit)) {
                    $targetArr = $targetArr->where('recruit_to_unit.unit_id', $request->trans_unit);
                }
                if (!empty($request->ifc_mark)) {
                    $targetArr = $targetArr->where('recruit.indentification_mark', 'LIKE', '%' . $request->ifc_mark . '%');
                }
                if (!empty($request->batch_id)) {
                    $targetArr = $targetArr->where('recruit.batch_id', '=', $request->batch_id);
                }
                if (!empty($request->$centerId)) {
                    $targetArr = $targetArr->where('recruit.center_id', '=', $centerId);
                }
                if (!empty($request->arms_svc_id)) {
                    $targetArr = $targetArr->where('recruit.arms_svc_id', '=', $request->arms_svc_id);
                }
                if (!empty($request->date_of_birth)) {
                    $targetArr = $targetArr->where('recruit.date_of_birth', '=', $request->date_of_birth);
                }
                if (!empty($request->nid_no)) {
                    $targetArr = $targetArr->where('recruit.nid_no', '=', $request->nid_no);
                }
                if (!empty($request->birth_certificate_no)) {
                    $targetArr = $targetArr->where('recruit.birth_certificate_no', '=', $request->birth_certificate_no);
                }
                if (!empty($request->email)) {
                    $targetArr = $targetArr->where('recruit.email', '=', $request->email);
                }
                if (!empty($request->mobile_no)) {
                    $targetArr = $targetArr->where('recruit.mobile_no', '=', $request->mobile_no);
                }
                if (!empty($request->religion_id)) {
                    $targetArr = $targetArr->where('recruit.religion_id', '=', $request->religion_id);
                }
                if (!empty($request->recruit_trade)) {
                    $targetArr = $targetArr->where('recruit.recruit_trade', '=', $request->recruit_trade);
                }

                if (!empty($request->skill_id)) {
                    $targetArr = $targetArr->where('rec_special_skill.rec_skill_id', '=', $request->skill_id);
                }
                if (!empty($request->division_id)) {
                    $targetArr = $targetArr->where('rec_address.permanent_division_id', $request->division_id);
                }
                if (!empty($request->district_id)) {
                    $targetArr = $targetArr->where('rec_address.permanent_district_id', $request->district_id);
                }
                if (!empty($request->thana_id)) {
                    $targetArr = $targetArr->where('rec_address.permanent_thana_id', $request->thana_id);
                }

                if (isset($request->border_dist)) {
                    $targetArr = $targetArr->where('rec_address.border_from_permanent_address', '>=', $request->border_dist);
                }
                if (isset($request->bor_dist_to)) {
                    $targetArr = $targetArr->where('rec_address.border_from_permanent_address', '<=', $request->bor_dist_to);
                }

                if (!empty($request->academic_level_id)) {
                    $targetArr = $targetArr->where('rec_edu_level.academic_level_id', $request->academic_level_id);
                }
                if (!empty($request->board_id)) {
                    $targetArr = $targetArr->where('rec_edu_level.board_id', $request->board_id);
                }
                if (!empty($request->edu_division)) {
                    $targetArr = $targetArr->where('rec_edu_level.division', $request->edu_division);
                }


                if (!empty($request->grade_id)) {
                    $targetArr = $targetArr->where('rec_edu_level.grade_id', '>=', $request->grade_id);
                }
                if (!empty($request->grade_id_to)) {
                    $targetArr = $targetArr->where('rec_edu_level.grade_id', '<=', $request->grade_id_to);
                }
                if (!empty($request->residence)) {
                    $targetArr = $targetArr->where('rec_fm_general_info.residence', $request->residence);
                }
                if (!empty($request->marital_status)) {
                    $targetArr = $targetArr->where('rec_fm_general_info.marital_status', $request->marital_status);
                }
                if (!empty($request->case_id)) {
                    $targetArr = $targetArr->where('rec_fm_general_info.civil_case_cat_id', $request->case_id);
                }
                if (!empty($request->profession_id)) {
                    $targetArr = $targetArr->where('rec_fm_member.profession_id', $request->profession_id);
                }
                if (!empty($request->rel_fm_id)) {
                    $targetArr = $targetArr->where('rec_fm_earning_info.relation_family_id', $request->rel_fm_id);
                }
                if (!empty($request->trade_id)) {
                    $targetArr = $targetArr->where('recruit_to_trade.trade_id', $request->trade_id);
                }
                if (!empty($request->vf_status)) {
                    $targetArr = $targetArr->where('rec_verificaion_info.status', $request->vf_status);
                }

                $targetArr = $targetArr->orderBy('recruit.recruit_no', 'asc')->get()->toArray();
            } //end of check

            if (!empty($request->column_id)) {
                $targetColumn = explode(',', $request->column_id);
            }


            // Final Exam Result
            $recruitIdArr = [];
            if (!empty($targetArr)) {
                foreach ($targetArr as $item) {
                    $recruitIdArr[] = $item['id'];
                }
            }

            $batchTotalWtList = $achieveWt = [];
            if (!empty($request->show_result)) {


                $markArr = Marking::whereIn('marking.recruit_id', $recruitIdArr);
                if (!empty($request->batch_id)) {
                    $markArr = $markArr->where('marking.batch_id', $request->batch_id);
                }

                    $markArr = $markArr ->where('marking.center_id', 1)->groupBy('marking.recruit_id')
                    ->select(DB::raw('SUM(marking.weight) as total_weight'), 'marking.recruit_id')->get();


         //get all instructor marking

          //get active instr parameter id list
          $activeInstrArr = InstructorParameterConfiguration::when($request->batch_id,function($query,$batchId){
                                                                return $query->where('batch_id',$batchId);
                                                                })->pluck('instr_parameter_id');

          $instrWtArr=[];
  
          //get Instr Mrk using Dynamic Model Name By Helper
          //this helper take instructor Parameter Id As argument and return Instructor Marking Model name
              foreach($activeInstrArr As $roleId){
              $instrWtArr[$roleId]=(Helper::getCoyPlInfo($roleId))::whereIn('recruit_id', $recruitIdArr)
                                                                ->where('center_id', 1)
                                                                ->when($request->batch_id,function($query,$batchId){
                                                                    return $query->where('batch_id', $batchId);
                                                                })->select(DB::raw('sum(weight) as weight ,recruit_id'))
                                                                ->groupBy('recruit_id')->pluck('weight','recruit_id');
                                        }
            $allInstrTotalWtArr = [];
            foreach($recruitIdArr as $recruitId){
              $allInstrTotalWtArr[$recruitId]=0;
                foreach($activeInstrArr As $roleId){
                  $allInstrTotalWtArr[$recruitId] +=isset(  $instrWtArr[$roleId][$recruitId]) ? $instrWtArr[$roleId][$recruitId]:0;
            }
          }


            $mutualAssmtMarkData =   MutualAssessment::whereIn('recruit_id', $recruitIdArr);
            if (!empty($request->batch_id)) {
                $mutualAssmtMarkData =  $mutualAssmtMarkData ->where('batch_id', $request->batch_id);
            }
            $mutualAssmtMarkData = $mutualAssmtMarkData->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            $ObsnMarkArr = ObservationMarking::whereIn('recruit_id', $recruitIdArr);

            if (!empty($request->batch_id)) {
                $ObsnMarkArr =  $ObsnMarkArr ->where('batch_id', $request->batch_id);
            }

            $ObsnMarkArr=$ObsnMarkArr ->where('observation_marking.center_id', 1)
            ->select(DB::raw('sum(bn_comd_weight + dy_comdt_weight + comdt_weight) as totalWeight ,recruit_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');



            //get bonus penalty addl wt data

            $bonusPenaltyAddlWtArr = BonusPenaltyMks::whereIn('recruit_id', $recruitIdArr);
            if (!empty($request->batch_id)) {
                $bonusPenaltyAddlWtArr =  $bonusPenaltyAddlWtArr ->where('batch_id', $request->batch_id);
            }
            $bonusPenaltyAddlWtArr=$bonusPenaltyAddlWtArr ->where('center_id', 1)
                ->select(DB::raw('sum(additional_weight) as weight ,recruit_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');


            //endOf get bonus penalty addl wt data

                $markDataArr = [];
                if (!$markArr->isEmpty()) {
                    foreach ($markArr as $item) {

                        $markDataArr['weight'][$item->recruit_id] = $item->total_weight;

                        $markDataArr['total_weight'][$item->recruit_id] =  (isset($markDataArr['weight'][$item->recruit_id]) ? $markDataArr['weight'][$item->recruit_id] : 0)
                                                                        +(isset($allInstrTotalWtArr[$item->recruit_id]) ? $allInstrTotalWtArr[$item->recruit_id] : 0)
                                                                        + (isset($mutualAssmtMarkData[$item->recruit_id]->weight ) ? $mutualAssmtMarkData[$item->recruit_id]->weight : 0 )
                                                                        + (isset($ObsnMarkArr[$item->recruit_id]->totalWeight) ? $ObsnMarkArr[$item->recruit_id]->totalWeight : 0)
                                                                        + (isset($bonusPenaltyAddlWtArr[$item->recruit_id]->weight) ?$bonusPenaltyAddlWtArr[$item->recruit_id]->weight : 0 );
                                                                        //final recruit wt)
                        $achieveWt[$item->recruit_id] = Helper::numberformat($markDataArr['total_weight'][$item->recruit_id]);
                    }
                }

                $batchTotalWtList = RecruitBatch::pluck('total_wt', 'id')->toArray();
            }
            //ENDOF RECRUIT ACHIVE WT


            $courseReportArr = CourseReport::whereIn('recruit_id', $recruitIdArr)
                ->where('status', '3')->pluck('status', 'recruit_id')->toArray();
        } //end of generate if
        //****************** Dynamic Report Generate END ********************************
        //:::::::::::::::::: Dynamic Report Generate END ::::::::::::::::::::::::::::::::



        if ($request->view == 'print') {
            return view('report.dynamicSearch.print.index')->with(compact(
                'request',
                'targetArr',
                'batchList',
                'armsServiceList',
                'centerList',
                'religionList',
                'skillList',
                'divisionList',
                'districtList',
                'thanaList',
                'academicLevelList',
                'gradeList',
                'boardList',
                'eduDivisionList',
                'maritalStatusList',
                'residenceList',
                'civilCaseCatList',
                'professionList',
                'familyRelationList',
                'verificationList',
                'tradeList',
                'unitList',
                'allocteTradeList',
                'districtArr',
                'thanaArr',
                'columnArr',
                'targetColumn',
                'batchTotalWtList',
                'achieveWt'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.dynamicSearch.print.index', compact(
            //     'request',
            //     'targetArr',
            //     'batchList',
            //     'armsServiceList',
            //     'centerList',
            //     'religionList',
            //     'skillList',
            //     'divisionList',
            //     'districtList',
            //     'thanaList',
            //     'academicLevelList',
            //     'gradeList',
            //     'boardList',
            //     'eduDivisionList',
            //     'maritalStatusList',
            //     'residenceList',
            //     'civilCaseCatList',
            //     'professionList',
            //     'familyRelationList',
            //     'verificationList',
            //     'tradeList',
            //     'allocteTradeList',
            //     'districtArr',
            //     'thanaArr',
            //     'columnArr',
            //     'targetColumn',
            //     'batchTotalWtList',
            //     'achieveWt'
            // ))
            //     ->setPaper('a2', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('dynamic_search.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.dynamicSearch.print.index', compact( 'request',
            'targetArr',
            'batchList',
            'armsServiceList',
            'centerList',
            'religionList',
            'skillList',
            'divisionList',
            'districtList',
            'thanaList',
            'academicLevelList',
            'gradeList',
            'boardList',
            'eduDivisionList',
            'maritalStatusList',
            'residenceList',
            'civilCaseCatList',
            'professionList',
            'familyRelationList',
            'verificationList',
            'tradeList',
            'unitList',
            'allocteTradeList',
            'districtArr',
            'thanaArr',
            'columnArr',
            'targetColumn',
            'batchTotalWtList',
            'achieveWt'))->render();

            //for set font size in pdf
            $mpdf->defaultfooterfontsize=7;

            //set regular font
            $mpdf->defaultfooterfontstyle='R';

            //for remove line from footer
            $mpdf->defaultfooterline = 0;
            //adding page number & number of page in footer
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            //add a page break for footer
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('dynamic_search.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.dynamicSearch.print.index';
            $downLoadFileName = 'dynamic_search.xlsx';


                $data['request'] = $request;
                $data['targetArr']=$targetArr;
                $data['batchList']=$batchList;
                $data['armsServiceList'] = $armsServiceList;
                $data['centerList'] = $centerList;
                $data['religionList'] = $religionList;
                $data['skillList'] = $skillList;
                $data['divisionList'] = $divisionList;
                $data['districtList'] = $districtList;
                $data['thanaList'] = $thanaList;
                $data['academicLevelList'] = $academicLevelList;
                $data['gradeList'] = $gradeList;
                $data['boardList'] = $boardList;
                $data['eduDivisionList'] = $eduDivisionList;
                $data['maritalStatusList'] = $maritalStatusList;
                $data['residenceList'] = $residenceList;
                $data['civilCaseCatList'] = $civilCaseCatList;
                $data['professionList'] = $professionList;
                $data['familyRelationList'] = $familyRelationList;
                $data['verificationList'] = $verificationList;
                $data['tradeList'] = $tradeList;
                $data['unitList'] = $unitList;
                $data['allocteTradeList'] = $allocteTradeList;
                $data['districtArr'] = $districtArr;
                $data['thanaArr'] = $thanaArr;
                $data['columnArr'] = $columnArr;
                $data['targetColumn'] = $targetColumn;
                $data['batchTotalWtList'] = $batchTotalWtList;
                $data['achieveWt'] = $achieveWt;
                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);


        } else {
            return view('report.dynamicSearch.index')->with(compact(
                'request',
                'targetArr',
                'batchList',
                'armsServiceList',
                'centerList',
                'religionList',
                'skillList',
                'divisionList',
                'districtList',
                'thanaList',
                'academicLevelList',
                'gradeList',
                'boardList',
                'eduDivisionList',
                'maritalStatusList',
                'residenceList',
                'civilCaseCatList',
                'professionList',
                'familyRelationList',
                'verificationList',
                'tradeList',
                'unitList',
                'allocteTradeList',
                'districtArr',
                'thanaArr',
                'columnArr',
                'targetColumn',
                'companyList',
                'batchTotalWtList',
                'achieveWt',
                'courseReportArr'
            ));
        }
    }

    public function getDivisionWiseDistrict(Request $request)
    {
        $html = '';
        $districtList = District::where('division_id', $request->division_id)->pluck('name', 'id')->toArray();
        if (!empty($districtList)) {
            $districtList = ['0' => __('label.SELECT_OPT_2')] + $districtList;
            $html = view('report.zonalState.showDistrictDiv', compact('districtList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getDistrictWiseThana(Request $request)
    {
        $html = '';
        $thanaList = Thana::where('district_id', $request->district_id)->pluck('name', 'id')->toArray();
        if (!empty($thanaList)) {
            $thanaList = ['0' => __('label.SELECT_OPT_2')] + $thanaList;
            $html = view('report.zonalState.showThanaDiv', compact('thanaList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request)
    {



        if (!empty($request->column_id)) {
            $column_id = implode(',', $request->column_id);
        } else {
            if (!empty($request->column_id_2)) {
                $column_id = $request->column_id_2;
            } else {
                $column_id = '1,2,3,4,5,6,9,10,15,23,29';
            }
        }

        if (!empty($request->full_url)) {
            return redirect($request->full_url . '&column_id=' . $column_id);
        }


        $recruitNo = '';
        if (!empty($request->recruit_no)) {
            $arrayConver = explode(',', $request->recruit_no);
            $trimmed_array = array_map('trim', $arrayConver);
            $recruitNo = implode(',', $trimmed_array);
        }
        $chestNo = '';
        if (!empty($request->chest_no)) {
            $arrayConver = explode(',', $request->chest_no);
            $trimmed_array = array_map('trim', $arrayConver);
            $chestNo = implode(',', $trimmed_array);
        }


        $checkArr = $this->requestCheck($request);
        if (empty($checkArr)) {
            Session::flash('error', __('label.AT_LEAST_ONE_OF_FIELD_MUST_BE_SELECTED'));
            return redirect('dynamicSearch?fil_search=' . $request->fil_search . '&recruit_no='
                . $recruitNo . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&arms_svc_id=' . $request->arms_svc_id . '&date_of_birth=' . $request->date_of_birth
                . '&nid_no=' . $request->nid_no . '&birth_certificate_no=' . $request->birth_certificate_no
                . '&email=' . $request->email . '&mobile_no=' . $request->mobile_no . '&religion_id=' . $request->religion_id
                . '&skill_id=' . $request->skill_id . '&division_id=' . $request->division_id . '&district_id=' . $request->district_id
                . '&thana_id=' . $request->thana_id . '&border_dist=' . $request->border_dist
                . '&academic_level_id=' . $request->academic_level_id . '&board_id=' . $request->board_id . '&edu_division=' . $request->edu_division
                . '&grade_id=' . $request->grade_id . '&marital_status=' . $request->marital_status
                . '&residence=' . $request->residence . '&case_id=' . $request->case_id . '&profession_id=' . $request->profession_id
                . '&rel_fm_id=' . $request->rel_fm_id . '&recruit_trade=' . $request->recruit_trade
                . '&trade_id=' . $request->trade_id . '&vf_status=' . $request->vf_status
                . '&chest_no=' . $chestNo . '&ft=' . $request->ft . '&ft_to=' . $request->ft_to
                . '&trans_unit=' . $request->trans_unit . '&ifc_mark=' . $request->ifc_mark
                . '&inch=' . $request->inch . '&inch_to=' . $request->inch_to . '&bor_dist_to=' . $request->bor_dist_to
                . '&grade_id_to=' . $request->grade_id_to . '&company_id=' . $request->company_id
                . '&show_result=' . $request->show_result);
        }

        return redirect('dynamicSearch?generate=true&fil_search=' . $request->fil_search . '&recruit_no='
            . $recruitNo . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&arms_svc_id=' . $request->arms_svc_id . '&date_of_birth=' . $request->date_of_birth
            . '&nid_no=' . $request->nid_no . '&birth_certificate_no=' . $request->birth_certificate_no
            . '&email=' . $request->email . '&mobile_no=' . $request->mobile_no . '&religion_id=' . $request->religion_id
            . '&skill_id=' . $request->skill_id . '&division_id=' . $request->division_id . '&district_id=' . $request->district_id
            . '&thana_id=' . $request->thana_id . '&border_dist=' . $request->border_dist
            . '&academic_level_id=' . $request->academic_level_id . '&board_id=' . $request->board_id . '&edu_division=' . $request->edu_division
            . '&grade_id=' . $request->grade_id . '&marital_status=' . $request->marital_status
            . '&residence=' . $request->residence . '&case_id=' . $request->case_id . '&profession_id=' . $request->profession_id
            . '&rel_fm_id=' . $request->rel_fm_id . '&recruit_trade=' . $request->recruit_trade
            . '&trade_id=' . $request->trade_id . '&vf_status=' . $request->vf_status
            . '&chest_no=' . $chestNo . '&ft=' . $request->ft . '&ft_to=' . $request->ft_to
            . '&trans_unit=' . $request->trans_unit . '&ifc_mark=' . $request->ifc_mark
            . '&inch=' . $request->inch . '&inch_to=' . $request->inch_to . '&bor_dist_to=' . $request->bor_dist_to
            . '&grade_id_to=' . $request->grade_id_to . '&column_id=' . $column_id . '&company_id=' . $request->company_id
            . '&show_result=' . $request->show_result);
    }

    private function requestCheck($request)
    {

        $validCheckArr = [];
        $validCheckArr[] = $request->fil_search;
        $validCheckArr[] = $request->recruit_no;
        $validCheckArr[] = $request->batch_id;
        $validCheckArr[] = $request->center_id;
        $validCheckArr[] = $request->arms_svc_id;
        $validCheckArr[] = $request->date_of_birth;
        $validCheckArr[] = $request->nid_no;
        $validCheckArr[] = $request->birth_certificate_no;
        $validCheckArr[] = $request->email;
        $validCheckArr[] = $request->mobile_no;
        $validCheckArr[] = $request->religion_id;
        $validCheckArr[] = $request->recruit_trade;
        $validCheckArr[] = $request->skill_id;
        $validCheckArr[] = $request->division_id;
        $validCheckArr[] = $request->district_id;
        $validCheckArr[] = $request->thana_id;
        $validCheckArr[] = $request->border_dist;
        $validCheckArr[] = $request->academic_level_id;
        $validCheckArr[] = $request->board_id;
        $validCheckArr[] = $request->edu_division;
        $validCheckArr[] = $request->grade_id;
        $validCheckArr[] = $request->residence;
        $validCheckArr[] = $request->marital_status;
        $validCheckArr[] = $request->case_id;
        $validCheckArr[] = $request->profession_id;
        $validCheckArr[] = $request->rel_fm_id;
        $validCheckArr[] = $request->trade_id;
        $validCheckArr[] = $request->vf_status;
        $validCheckArr[] = $request->chest_no;
        $validCheckArr[] = $request->ft;
        $validCheckArr[] = $request->inch;
        $validCheckArr[] = $request->trans_unit;
        $validCheckArr[] = $request->ifc_mark;
        $validCheckArr[] = $request->ft_to;
        $validCheckArr[] = $request->inch_to;
        $validCheckArr[] = $request->bor_dist_to;
        $validCheckArr[] = $request->grade_id_to;
        $validCheckArr[] = $request->company_id;


        $checkArr = [];
        foreach ($validCheckArr as $item) {
            if (!empty($item)) {
                $checkArr = $item;
            } elseif (isset($request->border_dist)) {
                $checkArr = 'yes';
            }
        }

        return $checkArr;
    }
}
