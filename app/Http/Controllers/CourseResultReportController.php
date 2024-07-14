<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CharacterAssmtWtDistr;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorParameterConfiguration;
use App\Models\MutualAssessment;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\RecruitBatch;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use App\Models\Marking;
use App\Models\TermToBatch;
use App\Models\RecruitToPlatoon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class CourseResultReportController extends Controller
{

    public function index(Request $request)
    {
        
           //get active training year

            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
       
            
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

            $companyList = array('0' => __('label.SELECT_COMPANY_OPT'));    
          


        if ($request->generate == 'true') {
            $sortByList = [ 'chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];
           
            $batchList =RecruitBatch::where('training_year_id', $request->training_year_id)
                                ->where('recruit_batch.status', '!=', '0')
                                ->orderBy('id', 'desc')
                                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                            ->where('active', '1')->where('center_id', 1)->select('term_id')->first();


            $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
                ->where('term.status', '1')
                ->where('recruit_to_platoon.batch_id', $request->batch_id)->where('recruit_to_platoon.center_id', 1)->orderBy('term.order', 'desc')
                ->select('term.id as term_id')->first();



            $termId = '';
            if (!empty($activeTerm)) {
                $termId = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termId = $lastCloseTerm->term_id;
                }
            }

            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
            ->where('trade.status', '1')
            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


            //get company list
            $companyList =  CompanyToPlatoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'company_to_platoon.platoon_id')
                                            ->Join('company', 'company.id', 'company_to_platoon.company_id')
                                            ->distinct('company_to_platoon.company_id')
                                            ->pluck('company.name', 'company.id')
                                            ->prepend(__('label.ALL_COMPANY'),'0')->toArray();

       // get recruit data
           
           $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                ->where('recruit_to_platoon.center_id', 1)
                                ->where('recruit.drop_status', '0')
                                ->distinct('recruit_to_platoon.recruit_id')
                                ->when($request->company_id, function ($query, $companyId) {
                                    return $query->where('company_to_platoon.company_id', $companyId);
                                })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id','company_to_platoon.company_id')
                                ->when(($request->sort == 'recruit_no'),function($query){
                                    return $query->orderBy('recruit.recruit_no', 'asc');
                                })->when(($request->sort == 'army_no' || empty($request->sort)),function($query){
                                    return $query->orderBy('recruit.army_no', 'asc');
                                })->get();

            //get total event and particular mark / wt
            $eventData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event.status', '1')
                ->select(DB::raw('sum(event_wt_distr.mark) as event_mark'), DB::raw('sum(event_wt_distr.weight) as event_weight'))
                ->first();

            $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)->where('particular_wt_distr.center_id', 1)->whereNull('particular_wt_distr.trade_id')
                                                 ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight')) ->first();


            $headerMksWtTotalArr = [];
            if (!empty($eventData)) {
                // foreach ($eventMksWtArr as $item) {
                $headerMksWtTotalArr['total_mark'] = (!empty($eventData->event_mark) ? $eventData->event_mark : 0) + (!empty($particularData->mark) ? $particularData->mark : 0);
                $headerMksWtTotalArr['total_weight'] = !empty($eventData->event_weight) ? $eventData->event_weight : 0;
                // }
            }
            //end get event and particular mark / wt


            //start: get mutual assmt wt
            $totalMutualAssessmentWt = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id', 4)->pluck('weight')->first();
            //end: get mutual assmt wt

            //start: get mutual assmt wt
            $totalAllInstrAssessmentWt = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)->where('character_assessment_id', 1)->pluck('weight')->first();
            //end: get mutual assmt wt

            //start get observation mark / wt
            $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();


            $totalBnComdWt =  (isset($observationMksWt->bn_comd_term1_weight) ? $observationMksWt->bn_comd_term1_weight : 0) + (isset($observationMksWt->bn_comd_term2_weight) ? $observationMksWt->bn_comd_term2_weight : 0);

            $totalDyComdtWt = (isset($observationMksWt->dy_comdt_term1_weight) ? $observationMksWt->dy_comdt_term1_weight : 0) + (isset($observationMksWt->dy_comdt_term2_weight) ? $observationMksWt->dy_comdt_term2_weight : 0);

            $totalComdtWt = (isset($observationMksWt->comdt_term1_weight) ? $observationMksWt->comdt_term1_weight : 0) + (isset($observationMksWt->comdt_term2_weight) ? $observationMksWt->comdt_term2_weight : 0);

            $totalObsnWeight =    $totalBnComdWt +  $totalDyComdtWt + $totalComdtWt;




            //get assigned mark data (marking table)
            $eventMarkArr = Marking::where('batch_id', $request->batch_id)
                ->where('marking.center_id', 1)
                ->select('marking.*')->get();


            $eventMarkData = [];
            if (!$eventMarkArr->isEmpty()) {
                foreach ($eventMarkArr as $mark) {
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] = !empty($eventMarkData[$mark->recruit_id]['achieved_mark']) ? $eventMarkData[$mark->recruit_id]['achieved_mark'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] += $mark->mark;

                    $eventMarkData[$mark->recruit_id]['achieved_wt'] = !empty($eventMarkData[$mark->recruit_id]['achieved_wt']) ? $eventMarkData[$mark->recruit_id]['achieved_wt'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_wt'] += $mark->weight;
                }
            }


            // Start: get all instr 1st term + Final term wt summary


         //get active instr parameter id list
          $activeInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->pluck('instr_parameter_id');

          //get company instr mks data 
  
            $instrWtArr=[];
  
          //get Company Instr Mrk using Dynamic Model Name By Helper
          //this helper take instructor Parameter Id As argument and return Instructor Marking Model name
              foreach($activeInstrArr As $roleId){
              $instrWtArr[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
                                                                  ->where('center_id', 1)
                                                                  ->select(DB::raw('sum(weight) as weight,recruit_id'))
                                                                  ->groupBy('recruit_id')
                                                                  ->pluck('weight','recruit_id'); 
  
              }

              $allInstrTotalWtArr = [];
              foreach($recruitArr as $recruit){
                $allInstrTotalWtArr[$recruit->id]=0;
                  foreach($activeInstrArr As $roleId){
                    $allInstrTotalWtArr[$recruit->id] +=isset(  $instrWtArr[$roleId][$recruit->id]) ? $instrWtArr[$roleId][$recruit->id]:0;
              }
            }






  

            // $coyComdWtArr = CoyComdMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $coyAdminJcoWtArr = CoyAdminJcoMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $coyTrgIncrgWtArr = CoyTrgIncrgMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $coyTrgCoordWtArr = CoyTrgCoordMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $plPtInstrWtArr = PlPtInstrMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $plDrillInstrWtArr = PlDrillInstrMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $plBmrInstrWtArr = PlBmrInstrMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $plWpnInstrWtArr = PlWpnInstrMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            // $plTacInstrWtArr = PlTacInstrMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id,term_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');


            // // End: get all instr 1st term + Final term wt summary

            // $allInstrMksArr = [];
            // foreach ($recruitArr as $recruit) {

            //     $allInstrMksArr[$recruit->id]['total-weight'] = 0;
            //     $allInstrMksArr[$recruit->id]['coy_comd_weight'] = isset($coyComdWtArr[$recruit->id]->weight) ? $coyComdWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['coy_comd_weight'];
            //     $allInstrMksArr[$recruit->id]['coy_admin_jco_weight'] = isset($coyAdminJcoWtArr[$recruit->id]->weight) ? $coyAdminJcoWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['coy_admin_jco_weight'];
            //     $allInstrMksArr[$recruit->id]['coy_trg_incg_weight'] = isset($coyTrgIncrgWtArr[$recruit->id]->weight) ? $coyTrgIncrgWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['coy_trg_incg_weight'];
            //     $allInstrMksArr[$recruit->id]['coy_trg_cord_weight'] = isset($coyTrgCoordWtArr[$recruit->id]->weight) ? $coyTrgCoordWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['coy_trg_cord_weight'];
            //     $allInstrMksArr[$recruit->id]['pl_pt_instr_weight'] = isset($plPtInstrWtArr[$recruit->id]->weight) ? $plPtInstrWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['pl_pt_instr_weight'];
            //     $allInstrMksArr[$recruit->id]['pl_drill_instr_weight'] = isset($plDrillInstrWtArr[$recruit->id]->weight) ? $plDrillInstrWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['pl_drill_instr_weight'];
            //     $allInstrMksArr[$recruit->id]['pl_bmr_instr_weight'] = isset($plBmrInstrWtArr[$recruit->id]->weight) ? $plBmrInstrWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['pl_bmr_instr_weight'];
            //     $allInstrMksArr[$recruit->id]['pl_wpn_instr_weight'] = isset($plWpnInstrWtArr[$recruit->id]->weight) ? $plWpnInstrWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['pl_wpn_instr_weight'];
            //     $allInstrMksArr[$recruit->id]['pl_tac_instr_weight'] = isset($plTacInstrWtArr[$recruit->id]->weight) ? $plTacInstrWtArr[$recruit->id]->weight : 0;
            //     $allInstrMksArr[$recruit->id]['total-weight'] +=  $allInstrMksArr[$recruit->id]['pl_tac_instr_weight'];
            // }


            //get assigned All Instr wt data (instr obsn marking table)
            $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)
                                                    ->where('mutual_assessment_marking.center_id', 1)
                                                    ->get()->groupBy('recruit_id', 'term_id');

            $mutualAssmtMarkData =   MutualAssessment::where('batch_id', $request->batch_id)->where('center_id', 1)->select(DB::raw('sum(weight) as weight ,recruit_id'))->groupBy('recruit_id')->get()->keyBy('recruit_id');

            $characterAssessmentTotalWtArr = [];

            foreach ($recruitArr as $recruit) {
                $characterAssessmentTotalWtArr[$recruit->id] = (isset($allInstrTotalWtArr[$recruit->id]) ? $allInstrTotalWtArr[$recruit->id] : 0) +
                    (isset($mutualAssmtMarkData[$recruit->id]['weight']) ? $mutualAssmtMarkData[$recruit->id]['weight'] : 0) +
                    (isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : 0);
            }
            //get assigned final mark data (observation_marking table)
            $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('observation_marking.center_id', 1)
                ->select('observation_marking.*')->get()->groupBy('recruit_id', 'term_id');

            $ObsnMarkData = [];
            foreach ($ObsnMarkArr as $recruitId => $item) {
                foreach ($item as $weight) {
                    $ObsnMarkData[$recruitId]['achieved_wt'] = (isset($ObsnMarkData[$recruitId]['achieved_wt']) ? $ObsnMarkData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                    $ObsnMarkData[$recruitId]['bn_comd_weight'] = (isset($ObsnMarkData[$recruitId]['bn_comd_weight']) ? $ObsnMarkData[$recruitId]['bn_comd_weight'] : 0) + (isset($weight->bn_comd_weight) ? $weight->bn_comd_weight : 0);
                    $ObsnMarkData[$recruitId]['dy_comdt_weight'] = (isset($ObsnMarkData[$recruitId]['dy_comdt_weight']) ? $ObsnMarkData[$recruitId]['dy_comdt_weight'] : 0) + (isset($weight->dy_comdt_weight) ? $weight->dy_comdt_weight : 0);
                    $ObsnMarkData[$recruitId]['comdt_weight'] = (isset($ObsnMarkData[$recruitId]['comdt_weight']) ? $ObsnMarkData[$recruitId]['comdt_weight'] : 0) + (isset($weight->comdt_weight) ? $weight->comdt_weight : 0);
                    $ObsnMarkData[$recruitId]['obsn_total_weight'] = (isset($ObsnMarkData[$recruitId]['obsn_total_weight']) ? $ObsnMarkData[$recruitId]['obsn_total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                }
            }

            $bonusPenaltyAddlWtArr = BonusPenaltyMks::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->select('*')->get()->groupBy('recruit_id', 'term_id');


            $bonusPenaltyAddlWtData = [];
            foreach ($bonusPenaltyAddlWtArr as $recruitId => $item) {
                foreach ($item as $weight) {
                    $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] = (isset($bonusPenaltyAddlWtData[$recruitId]['achieved_wt']) ? $bonusPenaltyAddlWtData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_weight) ? $weight->achieved_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['bonus_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['bonus_weight'] : 0) + (isset($weight->bonus_weight) ? $weight->bonus_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['penalty_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['penalty_weight'] : 0) + (isset($weight->penalty_weight) ? $weight->penalty_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['additional_weight'] : 0) + (isset($weight->additional_weight) ? $weight->additional_weight : 0);
                    $bonusPenaltyAddlWtData[$recruitId]['total_weight'] = (isset($bonusPenaltyAddlWtData[$recruitId]['total_weight']) ? $bonusPenaltyAddlWtData[$recruitId]['total_weight'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                }
            }

            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['chest_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ?' (' . $recruit->nick_name . ')':'' );
                    $targetArr[$recruit->id]['company_id'] = $recruit->company_id;
                    $targetArr[$recruit->id]['achieved_event_mark'] = isset($eventMarkData[$recruit->id]['achieved_mark']) ? $eventMarkData[$recruit->id]['achieved_mark'] : null;
                    $targetArr[$recruit->id]['achieved_event_wt'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;
                    $targetArr[$recruit->id]['all_instr_wt'] = isset($allInstrTotalWtArr[$recruit->id]) ? $allInstrTotalWtArr[$recruit->id] : null;
                    $targetArr[$recruit->id]['mutual_assmt_wt'] = isset($mutualAssmtMarkData[$recruit->id]['weight']) ? $mutualAssmtMarkData[$recruit->id]['weight'] : null;
                    $targetArr[$recruit->id]['bn_comd_wt'] = isset($ObsnMarkData[$recruit->id]['bn_comd_weight']) ?  $ObsnMarkData[$recruit->id]['bn_comd_weight'] : null;
                    $targetArr[$recruit->id]['dy_comdt_weight'] = isset($ObsnMarkData[$recruit->id]['dy_comdt_weight']) ?  $ObsnMarkData[$recruit->id]['dy_comdt_weight'] : null;
                    $targetArr[$recruit->id]['comdt_wt'] = isset($ObsnMarkData[$recruit->id]['comdt_weight']) ?  $ObsnMarkData[$recruit->id]['comdt_weight'] : null;
                    $targetArr[$recruit->id]['addl_wt'] = isset($bonusPenaltyAddlWtData[$recruit->id]['additional_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['additional_weight'] : null;

                    if (!$bonusPenaltyAddlWtArr->isEmpty()) {
                        $targetArr[$recruit->id]['total_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['total_weight']) ?  $bonusPenaltyAddlWtData[$recruit->id]['total_weight'] : null;
                    } elseif (!empty($ObsnMarkData)) {
                        $targetArr[$recruit->id]['total_weight'] = isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight']: null;
                    } elseif ($characterAssessmentTotalWtArr) {

                        $targetArr[$recruit->id]['total_weight'] = isset($characterAssessmentTotalWtArr[$recruit->id]) ?   $characterAssessmentTotalWtArr[$recruit->id] : null;
                    } else {
                        $targetArr[$recruit->id]['total_weight'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;
                    }
                }
            }


            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!in_array($target['total_weight'], $positionArr)) {
                    $positionArr[] = $target['total_weight'];
                }
            }

            rsort($positionArr);


            $ptn2 = 0;
            $positionArr2 = [];
            if (!empty($positionArr)) {
                foreach ($positionArr as $ptn => $value) {
                    if (!empty($value)) {
                        if (!array_key_exists(strval($value), $positionArr2)) {
                            $positionArr2[strval($value)] = ++$ptn2;
                        }
                    }
                }
            }

            $positionArr = $positionArr2;


            // $positionArr2 = [];
            // foreach ($positionArr as $ptn => $value) {
            //     $positionArr2["$value"] = ++$ptn;
            // }
            // $positionArr = $positionArr2;

            foreach ($targetArr as $key => $target) {
                $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
            }

            if ($request->sort == 'position_asc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item2['total_weight'] <=> $item1['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            } else if ($request->sort == 'position_desc') {
                usort($targetArr, function ($item1, $item2) {
                    return $item1['total_weight'] <=> $item2['total_weight'];
                });

                $targetArrTmp = $targetArr;
                $targetArr = [];
                foreach ($targetArrTmp as $key => $item) {
                    $targetArr[$key] = $item;
                }
            }

            //end position
       

        if ($request->view == 'print') {
            return view('report.courseResult.print.index')->with(compact(
                'trainingYearList',
                'batchList',
                'headerMksWtTotalArr',
                'totalAllInstrAssessmentWt',
                'totalMutualAssessmentWt',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt',
                'targetArr',
                'positionArr',
                'observationMksWt',
                'totalObsnWeight',
                'companyList',
                'sortByList'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.courseResult.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'trainingYearInfo',
            //     'batchList',
            //     'centerList',
            //     'headerMksWtTotalArr',
            //     'totalAllInstrAssessmentWt',
            //     'totalMutualAssessmentWt',
            //     'totalBnComdWt',
            //     'totalDyComdtWt',
            //     'totalComdtWt',
            //     'targetArr',
            //     'positionArr',
            //     'observationMksWt',
            //     'totalObsnMark',
            //     'totalObsnWeight',
            //     'finalMarkArr',
            //     'markArr',
            //     'sortByList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Course_Result.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);

            $html = view('report.courseResult.print.index', compact( 'request',
            'trainingYearList',
            'batchList',
            'headerMksWtTotalArr',
            'totalAllInstrAssessmentWt',
            'totalMutualAssessmentWt',
            'totalBnComdWt',
            'totalDyComdtWt',
            'totalComdtWt',
            'targetArr',
            'positionArr',
            'observationMksWt',
            'totalObsnWeight',
            'companyList',
            'sortByList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Course_Result.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.courseResult.print.index';
            $downloadFileName = 'Course_Result.xlsx';
            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['totalAllInstrAssessmentWt'] =  $totalAllInstrAssessmentWt;
            $data['totalMutualAssessmentWt'] =  $totalMutualAssessmentWt;
            $data['totalBnComdWt'] = $totalBnComdWt;
            $data['totalDyComdtWt'] = $totalDyComdtWt;
            $data['totalComdtWt'] = $totalComdtWt;
            $data['targetArr'] = $targetArr;
            $data['positionArr'] = $positionArr;
            $data['observationMksWt'] = $observationMksWt;
            $data['totalObsnWeight'] = $totalObsnWeight;;
            $data['sortByList'] = $sortByList;
            $data['companyList'] = $companyList;


            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('report.courseResult.index')->with(compact(
                'trainingYearList',
                'batchList',
                'headerMksWtTotalArr',
                'totalAllInstrAssessmentWt',
                'totalMutualAssessmentWt',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt',
                'targetArr',
                'positionArr',
                'observationMksWt',
                'totalObsnWeight',
                'sortByList',
                'companyList',
            ));
        }
      }else{
        return view('report.courseResult.index')->with(compact('trainingYearList','batchList','companyList'));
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
            $html = view('report.courseResult.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCompany(Request $request){
        $companyView='';
           //get company list
       $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('company.center_id', 1)
                                                             ->pluck('company.name', 'company.id')->toArray();
       if(!empty($companyList)){
        $companyView = view('report.courseResult.showCompany', compact('companyList'))->render();
       }
       return response()->json(['company' => $companyView]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('courseResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id .'&company_id='.$request->company_id. '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('courseResult?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id .'&company_id='.$request->company_id. '&sort=' . $request->sort);
    }


}
