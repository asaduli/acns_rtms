<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CenterToBatch;
use App\Models\CharacterAssmtWtDistr;
use App\Models\CompanyToPlatoon;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorParameterConfiguration;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\Trade;
use App\Models\TrainingYear;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RecruitProfileReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report

        $centerList = $recruitList = $batchDuration = $trainingYearArr = [];


        $tradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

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

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)->where('center_id', 1)->where('status', '1')->where('active','1')->first();

            $recruitToPlatoonArr = [];
            if (!empty($activeTerm)) {
                $recruitToPlatoonArr = RecruitToPlatoon::where('batch_id', $request->batch_id)
                                                        ->where('term_id', $activeTerm->term_id)
                                                        ->whereIn('platoon_id', $companyWisePlatoon)->where('center_id', 1)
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
                'recruit.full_name',
                'recruit.photo',
                'recruit.nick_name',
                'recruit.recruit_trade',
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
            return redirect('recruitProfile/viewReport?training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $request->recruit_no. '&chest_no=' . $request->chest_no);
        } else {
            return view('report.recruitProfile.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'recruitList',
                'recruitInfoArr',
                'batchDuration',
                'trainingYearArr',
                'tradeArr',
                'companyList'
            ));
        }
    }

    public function viewReport(Request $request)
    {



        $targetArr = $finalArr = $intrMarkData = $characterAssmtAchievedWtArr = $totalParticular = $totalEvent = [];
        $tradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $allotedTradeArr = Trade::where('status', '1')->orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $id = $request->recruit_id;
        if (empty($request->recruit_id)) {
            if (!empty($request->chest_no)) {
                $chestNo = explode(',', $request->chest_no);
                $columnName ='army_no';
                $value = $chestNo;
            }
            else if(!empty($request->recruit_no)){
                $recruitNo = explode(',', $request->recruit_no);
                $columnName ='recruit_no';
                $value = $recruitNo;

            }
           
            $recruitInfo = Recruit::whereIn($columnName, $value)->first();
            $request->recruit_id = $recruitInfo->id;
            $request->batch_id = $recruitInfo->batch_id;
            $request->center_id = $recruitInfo->center_id;
        } else {
            $recruitInfo = Recruit::where('id', $request->recruit_id)->first();
            $request->batch_id = $recruitInfo->batch_id;
            $request->center_id = $recruitInfo->center_id;
        }
        //get recruit data for recruit profile option
        $recruitInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->leftJoin('recruit_to_trade', 'recruit_to_trade.recruit_id', '=', 'recruit.id')
            ->select(
                'arms_service.code as arms_service_code',
                'recruit.id',
                'recruit.full_name',
                'recruit.nick_name',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.photo',
                'recruit.status',
                'recruit.recruit_trade',
                'recruit_to_trade.trade_id'
            )
            ->where('recruit.id', $request->recruit_id)
            ->first();
        //get course result data for term wise course result option aggregated profile option
        $termList = Term::pluck('term.name', 'term.id')->toArray();
        $platoonList = Platoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', '=', 'platoon.id')
            ->pluck('platoon.name', 'recruit_to_platoon.recruit_id')->toArray();

        //get total event and particular mark / wt

        $totalEventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->join('subject', 'subject.id', 'event_wt_distr.subject_id')->distinct('event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->select('subject.id as subject_id', 'event.name as event_name', 'event_wt_distr.particular', 'event.id as event_id', 'event_wt_distr.mark', 'event_wt_distr.weight')
            ->orderBy('subject.order', 'asc')
            ->orderBy('event.order', 'asc')
            ->get();

        $parWTDistrData = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
            ->where('particular_wt_distr.batch_id', $request->batch_id)->where('particular_wt_distr.center_id', 1)
            ->where('particular.status', '1')
            ->select(
                'particular_wt_distr.module_id',
                'particular_wt_distr.subject_id',
                'particular_wt_distr.event_id',
                'particular_wt_distr.particular_id',
                'particular_wt_distr.mark',
                'particular_wt_distr.weight',
                'particular.name',
                'particular_wt_distr.trade_id'
            )->get();



        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->where('event.trade', '1')
            ->where('event.status', '1')
            ->select('event.id', 'event.name', 'event_wt_distr.weight', 'event_wt_distr.subject_id')
            ->first();
        $eventInfoId = isset($eventInfo->id) ? $eventInfo->id : '';

        if (!$parWTDistrData->isEmpty()) {
            foreach ($parWTDistrData as $item) {
                    $totalParticular['total_particular_mark'] = !empty($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0;
                    $totalParticular['total_particular_mark'] += $item->mark;

            }
        }

        $headerMksWtTotalArr = [];
        if (!empty($totalEventArr)) {
            foreach ($totalEventArr as $item) {
                $totalEvent['total_event_mark'] = !empty($totalEvent['total_event_mark']) ? $totalEvent['total_event_mark'] : 0;
                $totalEvent['total_event_mark'] += $item->mark;

                $totalEvent['total_event_weight'] = !empty($totalEvent['total_event_weight']) ? $totalEvent['total_event_weight'] : 0;
                $totalEvent['total_event_weight'] += $item->weight;
            }
        }

        $headerMksWtTotalArr['total_mark'] = $totalEvent['total_event_mark'] + (isset($totalParticular['total_particular_mark']) ? $totalParticular['total_particular_mark'] : 0);
        $headerMksWtTotalArr['total_weight'] = $totalEvent['total_event_weight'];

        //end get event and particular mark / wt
        //get observation mark / wt
        $observationMksWt = ObservationWtDistr::where('batch_id', $request->batch_id)->first();
        $totalObsnMark = (isset($observationMksWt->oic_mark) ? $observationMksWt->oic_mark : 0) + (isset($observationMksWt->ci_mark) ? $observationMksWt->ci_mark : 0);
        $totalObsnWeight = (isset($observationMksWt->oic_weight) ? $observationMksWt->oic_weight : 0) + (isset($observationMksWt->ci_weight) ? $observationMksWt->ci_weight : 0);

        //get assigned mark data (marking table) course result option
        $markArr = Marking::where('batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $markArr = $markArr->where('marking.center_id', $request->center_id);
        } else {
            $markArr = $markArr->where('marking.center_id', 1);
        }
        $markArr = $markArr->where('marking.recruit_id', $request->recruit_id)
            ->select(DB::raw('sum(marking.mark) as mark'), DB::raw('sum(marking.weight) as weight'), 'marking.term_id')
            ->groupBy('marking.term_id')
        // ->groupBy('marking.platoon_id')
            ->get();
        $markList = $totalMark = [];
        if (!empty($markArr)) {
            foreach ($markArr as $mark) {
                // $markList[$mark->term_id]['platoon'] = $mark->platoon_id;
                $markList[$mark->term_id]['mark'] = $mark->mark;
                $markList[$mark->term_id]['weight'] = $mark->weight;

                $totalMark['total_mark'] = $totalMark['total_mark'] ?? 0;
                $totalMark['total_mark'] += $mark->mark;

                $totalMark['total_weight'] = $totalMark['total_weight'] ?? 0;
                $totalMark['total_weight'] += $mark->weight;
            }
        }

        //get assigned final mark data (observation_marking table) aggregated profile option
        $finalMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
            ->where('recruit_id', $request->recruit_id)
            ->where('observation_marking.center_id', 1)
            ->select('observation_marking.*')->first();

        //new

//get total event and particular mark / wt
        $eventData = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->where('event.status', '1')
            ->select(DB::raw('sum(event_wt_distr.mark) as event_mark'), DB::raw('sum(event_wt_distr.weight) as event_weight'))
            ->first();

        $particularData = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
            ->where('particular_wt_distr.center_id', 1);

        $particularData = $particularData->whereNull('particular_wt_distr.trade_id');
        $particularData = $particularData->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'))
            ->first();

        $headerMksWtTotalArr = [];
        if (!empty($eventData)) {
            $headerMksWtTotalArr['total_mark'] = (!empty($eventData->event_mark) ? $eventData->event_mark : 0) + (!empty($particularData->mark) ? $particularData->mark : 0);
            $headerMksWtTotalArr['total_weight'] = !empty($eventData->event_weight) ? $eventData->event_weight : 0;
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

        $totalBnComdWt = (isset($observationMksWt->bn_comd_term1_weight) ? $observationMksWt->bn_comd_term1_weight : 0) + (isset($observationMksWt->bn_comd_term2_weight) ? $observationMksWt->bn_comd_term2_weight : 0);

        $totalDyComdtWt = (isset($observationMksWt->dy_comdt_term1_weight) ? $observationMksWt->dy_comdt_term1_weight : 0) + (isset($observationMksWt->dy_comdt_term2_weight) ? $observationMksWt->dy_comdt_term2_weight : 0);

        $totalComdtWt = (isset($observationMksWt->comdt_term1_weight) ? $observationMksWt->comdt_term1_weight : 0) + (isset($observationMksWt->comdt_term2_weight) ? $observationMksWt->comdt_term2_weight : 0);

        $totalObsnMark = (isset($observationMksWt->oic_mark) ? $observationMksWt->oic_mark : 0) + (isset($observationMksWt->ci_mark) ? $observationMksWt->ci_mark : 0);

        $totalObsnWeight = $totalBnComdWt + $totalDyComdtWt + $totalComdtWt;

//get assigned mark data (marking table)
        $eventMarkArr = Marking::where('batch_id', $request->batch_id)
            ->where('marking.recruit_id', $request->recruit_id)
            ->where('marking.center_id', 1)
            ->select(DB::raw('sum(mark) as mark'), DB::raw('sum(weight) as weight'))
            ->groupBy('recruit_id')
            ->first();

        $eventMarkData = [];
        if (!empty($eventMarkArr)) {
            $eventMarkData['achieved_mark'] = !empty($eventMarkArr->mark) ? $eventMarkArr->mark : 0;

            $eventMarkData['achieved_wt'] = !empty($eventMarkArr->weight) ? $eventMarkArr->weight : 0;
        }

        /*
        Get All Instr marking data
         */
        //get active instr parameter id list
        $activeInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->pluck('instr_parameter_id');

        $instrWtArr=[];

        foreach($activeInstrArr As $roleId){
                                  $instrWtArr[$roleId] =(Helper::getCoyPlInfo($roleId)):: where('batch_id', $request->batch_id)
                                  ->where('center_id', 1)
                                  ->where('recruit_id',$request->recruit_id)
                                  ->groupBy('recruit_id')   
                                  ->select(DB::raw('sum(weight) as weight'))->pluck('weight')->first();

        }


        $allInstrTotalWt =0;
       
            
            foreach($instrWtArr As $roleId=>$weight){
                $allInstrTotalWt +=isset($weight)? $weight:0;
                 }






 
     //get assigned All Instr wt data (instr obsn marking table)
        $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)
                                            ->where('recruit_id', $request->recruit_id)
                                            ->where('mutual_assessment_marking.center_id', 1)
                                            ->select(DB::raw('sum(achieved_wt) as achieved_wt'), DB::raw('sum(weight) as weight'), DB::raw('sum(total_weight) as total_weight'))
                                            ->groupBy('recruit_id')   
                                            ->first();

                $mutualAssmtMarkData = [];
                if (!empty($mutualAssmtMarkArr)) {
                    $mutualAssmtMarkData['achieved_wt'] = (isset($mutualAssmtMarkArr->achieved_wt) ? $mutualAssmtMarkArr->achieved_wt : 0);
                    $mutualAssmtMarkData['mutual_assmt_wt'] = (isset($mutualAssmtMarkArr->weight) ? $mutualAssmtMarkArr->weight : 0);
                    $mutualAssmtMarkData['total_wt'] = (isset($mutualAssmtMarkArr->total_weight) ? $mutualAssmtMarkArr->total_weight : 0);
                }
        //after mutual assesment
        $characterAssmtAchievedWtArr['total_wt'] = (isset($mutualAssmtMarkData['mutual_assmt_wt']) ? $mutualAssmtMarkData['mutual_assmt_wt'] : 0)  + (isset($allInstrTotalWt) ? $allInstrTotalWt : 0);



       //get assigned final mark data (observation_marking table)
        $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                                            ->where('recruit_id', $request->recruit_id)
                                            ->where('observation_marking.center_id', 1)
                                            ->select(DB::raw('sum(achieved_weight) as achieved_weight'), DB::raw('sum(bn_comd_weight) as bn_comd_weight')
                                                , DB::raw('sum(dy_comdt_weight) as dy_comdt_weight'), DB::raw('sum(comdt_weight) as comdt_weight')
                                                , DB::raw('sum(total_weight) as total_weight'))
                                           ->groupBy('recruit_id')      
                                            ->first();

        $ObsnMarkData = [];
        if (!empty($ObsnMarkArr)) {
            $ObsnMarkData['achieved_wt'] = (isset($ObsnMarkArr->achieved_weight) ? $ObsnMarkArr->achieved_weight : 0);
            $ObsnMarkData['bn_comd_weight'] = (isset($ObsnMarkArr->bn_comd_weight) ? $ObsnMarkArr->bn_comd_weight : 0);
            $ObsnMarkData['dy_comdt_weight'] = (isset($ObsnMarkArr->dy_comdt_weight) ? $ObsnMarkArr->dy_comdt_weight : 0);
            $ObsnMarkData['comdt_weight'] = (isset($ObsnMarkArr->comdt_weight) ? $ObsnMarkArr->comdt_weight : 0);
            $ObsnMarkData['obsn_total_weight'] = (isset($ObsnMarkArr->total_weight) ? $ObsnMarkArr->total_weight : 0);

        }

        // dd($ObsnMarkData);
        $bonusPenaltyAddlWtArr = BonusPenaltyMks::where('batch_id', $request->batch_id)
                                                ->where('center_id', 1)
                                                ->where('recruit_id', $request->recruit_id)
                                                ->select(DB::raw('sum(achieved_weight) as achieved_weight'), DB::raw('sum(bonus_weight) as bonus_weight')
                                                    , DB::raw('sum(penalty_weight) as penalty_weight'), DB::raw('sum(additional_weight) as additional_weight')
                                                    , DB::raw('sum(total_weight) as total_weight'))
                                                 ->groupBy('recruit_id')   
                                                ->first();

                  

        $bonusPenaltyAddlWtData = [];
        if (!empty($bonusPenaltyAddlWtArr)) {
            $bonusPenaltyAddlWtData['achieved_wt'] = (isset($bonusPenaltyAddlWtArr->achieved_weight) ? $bonusPenaltyAddlWtArr->achieved_weight : 0);
            $bonusPenaltyAddlWtData['bonus_weight'] = (isset($bonusPenaltyAddlWtArr->bonus_weight) ? $bonusPenaltyAddlWtArr->bonus_weight : 0);
            $bonusPenaltyAddlWtData['penalty_weight'] = (isset($bonusPenaltyAddlWtArr->penalty_weight) ? $bonusPenaltyAddlWtArr->penalty_weight : 0);
            $bonusPenaltyAddlWtData['additional_weight'] = (isset($bonusPenaltyAddlWtArr->additional_weight) ? $bonusPenaltyAddlWtArr->additional_weight : 0);
            $bonusPenaltyAddlWtData['total_weight'] = (isset($bonusPenaltyAddlWtArr->total_weight) ? $bonusPenaltyAddlWtArr->total_weight : 0);
        }

        $markData = [];

        $markData['achieved_event_mark'] = isset($eventMarkData['achieved_mark']) ? $eventMarkData['achieved_mark'] : null;
        $markData['achieved_event_wt'] = isset($eventMarkData['achieved_wt']) ? $eventMarkData['achieved_wt'] : null;
        $markData['all_instr_wt'] = isset($allInstrTotalWt) ? $allInstrTotalWt : null;
        $markData['mutual_assmt_wt'] = isset($mutualAssmtMarkData['mutual_assmt_wt']) ? $mutualAssmtMarkData['mutual_assmt_wt'] : null;
        $markData['bn_comd_wt'] = isset($ObsnMarkData['bn_comd_weight']) ? $ObsnMarkData['bn_comd_weight'] : null;
        $markData['dy_comdt_weight'] = isset($ObsnMarkData['dy_comdt_weight']) ? $ObsnMarkData['dy_comdt_weight'] : null;
        $markData['comdt_wt'] = isset($ObsnMarkData['comdt_weight']) ? $ObsnMarkData['comdt_weight'] : null;
        $markData['addl_wt'] = isset($bonusPenaltyAddlWtData['additional_weight']) ? $bonusPenaltyAddlWtData['additional_weight'] : null;

        if (!empty($bonusPenaltyAddlWtData)) {
            $markData['total_weight'] = isset($bonusPenaltyAddlWtData['total_weight']) ? $bonusPenaltyAddlWtData['total_weight'] : null;
      
        } else if (!empty($ObsnMarkData)) {
            $markData['total_weight'] = isset($ObsnMarkData['obsn_total_weight']) ? $ObsnMarkData['obsn_total_weight'] : null;
        
        } else if (!empty($characterAssmtAchievedWtArr)) {
            $markData['total_weight'] = (isset($characterAssmtAchievedWtArr['total_wt']) ? $characterAssmtAchievedWtArr['total_wt'] : null) + (isset($eventMarkData['achieved_wt']) ? $eventMarkData['achieved_wt'] : null);
           
        } else {
            $markData['total_weight'] = isset($eventMarkData['achieved_wt']) ? $eventMarkData['achieved_wt'] : null;
        }



        if ($request->view == 'print') {
            return view('report.recruitProfile.print.viewReport')->with(compact(
                'request',
                'recruitInfo',
                'markList',
                'termList',
                'platoonList',
                'totalMark',
                'headerMksWtTotalArr',
                'markData',
                'observationMksWt',
                'totalObsnMark',
                'totalObsnWeight',
                'allotedTradeArr',
                'tradeArr',
                'totalAllInstrAssessmentWt',
                'totalMutualAssessmentWt',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.recruitProfile.print.viewReport', compact(
            //     'request',
            //     'recruitInfo',
            //     'markList',
            //     'termList',
            //     'platoonList',
            //     'totalMark',
            //     'headerMksWtTotalArr',
            //     'markData',
            //     'observationMksWt',
            //     'totalObsnMark',
            //     'totalObsnWeight',
            //     'allotedTradeArr',
            //     'tradeArr',
            //     'totalAllInstrAssessmentWt',
            //     'totalMutualAssessmentWt',
            //     'totalBnComdWt',
            //     'totalDyComdtWt',
            //     'totalComdtWt'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Recruit_Profile.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.recruitProfile.print.viewReport',  compact( 'request',
            'recruitInfo',
            'markList',
            'termList',
            'platoonList',
            'totalMark',
            'headerMksWtTotalArr',
            'markData',
            'observationMksWt',
            'totalObsnMark',
            'totalObsnWeight',
            'allotedTradeArr',
            'tradeArr',
            'totalAllInstrAssessmentWt',
            'totalMutualAssessmentWt',
            'totalBnComdWt',
            'totalDyComdtWt',
            'totalComdtWt'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Recruit_Profile.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.recruitProfile.print.viewReport';
            $downloadFileName = 'Recruit_Profile.xlsx';
            $data['request'] = $request;
            $data['recruitInfo'] = $recruitInfo;
            $data['markList'] = $markList;
            $data['termList'] = $termList;
            $data['platoonList'] = $platoonList;
            $data['totalMark'] = $totalMark;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['markData'] = $markData;
            $data['observationMksWt'] = $observationMksWt;
            $data['totalObsnMark'] = $totalObsnMark;
            $data['totalObsnWeight'] = $totalObsnWeight;
            $data['allotedTradeArr'] = $allotedTradeArr;
            $data['tradeArr'] = $tradeArr;
            $data['totalAllInstrAssessmentWt'] = $totalAllInstrAssessmentWt;
            $data['totalMutualAssessmentWt'] = $totalMutualAssessmentWt;
            $data['totalBnComdWt'] = $totalBnComdWt;
            $data['totalDyComdtWt'] = $totalDyComdtWt;
            $data['totalComdtWt'] = $totalComdtWt;

            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('report.recruitProfile.viewReport')->with(compact(
                'request',
                'recruitInfo',
                'markList',
                'termList',
                'platoonList',
                'totalMark',
                'headerMksWtTotalArr',
                'markData',
                'observationMksWt',
                'totalObsnMark',
                'totalObsnWeight',
                'allotedTradeArr',
                'tradeArr',
                'totalAllInstrAssessmentWt',
                'totalMutualAssessmentWt',
                'totalBnComdWt',
                'totalDyComdtWt',
                'totalComdtWt'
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
            $html = view('report.recruitProfile.showBatch', compact('batchList'))->render();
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
            $center = view('report.recruitProfile.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function getRecruit(Request $request)
    {
        $recruitList = Recruit::where('batch_id', $request->batch_id)
                                ->where('center_id', 1)
                                ->pluck('full_name', 'id')->toArray();
        $recruitList = ['0' => __('label.SELECT_RECRUIT_OPT')] + $recruitList;

        $html = view('report.recruitProfile.getRecruit', compact('recruitList'))->render();
        return response()->json(['html' => $html]);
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
            $company = view('report.recruitList.showCompany', compact('companyList'))->render();
        }
        return response()->json(['company' => $company]);
    }

    public function filter(Request $request)
    {
        $recruitNo = Helper::arrayToStringUseComma($request->recruit_no);
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);
        return redirect('recruitProfile?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1'
            . '&recruit_id=' . $request->recruit_id . '&recruit_no=' . $recruitNo . '&chest_no=' . $chestNo.'&company_id=' . $request->company_id);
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
}
