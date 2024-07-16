<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CenterToBatch;
use App\Models\BatteryToSquad;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\Squad;
use App\Models\SquadToBatch;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\RecruitBatch;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class RecruitListReportController extends Controller
{

    public function index(Request $request)
    {

        // $targetArr = $tradeArr =$unitArr = $achievedWt = $totalObsnWeight = $totalMutualAssessmentWt =
        // $totalAllInstrAssessmentWt = $headerMksWtTotalArr = $finalArr = $mutualAssessmentInfo
        // = $bnComdObservationInfo = $dyComdtObservationInfo = $comdtObservationInfo = $characterAssmtAchievedWtArr = [];
        // $instructorTotalWt = 0;
        // $centerList = $tradeArr = $achievedWt = [];
        $termId = $request->term_id;

        //get training year list
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();

        //get empty batch list
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];


        //get empty battery list

        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT'));

        //get empty term list

        $termList = ['0' => __('label.SELECT_TERM_OPT')];


        //get empty squad list
        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')];


        $targetArr = [];
        if ($request->generate == 'true') {


            $batchId=$request->batch_id;

        //get batch list after generate report
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                                                            ->where('status', '!=', '0')
                                                            ->orderBy('id', 'desc')
                                                            ->pluck('name', 'id')->toArray();


        //get battery list after generate report

         $batteryList = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
                                                ->where('battery_to_squad.batch_id', $request->batch_id)
                                                ->where('battery_to_squad.center_id',1)
                                                ->pluck('battery.name', 'battery.id')->prepend(__('label.SELECT_BATTERY_OPT'),'0')->toArray();


         //get term list after generate report
         $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                  ->where('term_to_batch.batch_id', $request->batch_id)
                                  ->where('term_to_batch.center_id',1)
                                  ->pluck('term.name', 'term.id')->prepend(__('label.SELECT_TERM_OPT'),'')->toArray();

           //get squad list after generate report

           //get battery wise squad list when battery selected other wise whole battery list
           $squadList = Squad::when($request->battery_id,function($query,$batteryId)use($batchId){
                                        return $query->join('battery_to_squad','battery_to_squad.squad_id','squad.id')
                                        ->where('battery_to_squad.batch_id', $batchId)
                                        ->where('battery_to_squad.battery_id', $batteryId)
                                        ->where('battery_to_squad.center_id',1);

           },function($query)use($batchId){
                                        return $query->join('squad_to_batch','squad_to_batch.squad_id','squad.id')
                                        ->where('squad_to_batch.batch_id', $batchId)
                                        ->where('squad_to_batch.center_id', 1);

           })->pluck('squad.name', 'squad.id')->prepend(__('label.SELECT_SQUAD_OPT'),'0')->toArray();


        //get trade list
        $tradeArr = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                ->where('trade.status', '1')
                                ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

         //recruit Trade Array
        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        //get total batch weight
        $batchTotalWtList = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('total_wt', 'id')->toArray();

        //get recruit unit

        $unitArr=RecruitToUnit::join('unit','unit.id','recruit_to_unit.unit_id')
                                ->where('recruit_to_unit.batch_id',$request->batch_id)
                                ->where('recruit_to_unit.center_id',1)
                                ->pluck('unit.name','recruit_to_unit.recruit_id')->toArray();


        //battery wise recruit
            $batteryWiseSquad = BatteryToSquad::where('battery_to_squad.batch_id', $request->batch_id)
                                                    ->where('battery_to_squad.battery_id', $request->battery_id)
                                                    ->where('battery_to_squad.center_id',1)
                                                    ->pluck('battery_to_squad.squad_id')->toArray();

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                         ->where('active', '1')
                         ->where('center_id', 1)
                         ->select('term_id')->first();

            $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_squad.batch_id', $request->batch_id)
                                                ->where('recruit_to_squad.center_id', 1)->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')->first();

            $termIds = '';
            if (!empty($activeTerm)) {
                $termIds = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termIds = $lastCloseTerm->term_id;
                }
            }

            // endOF Battery Wise Recruit Show
            if (!empty($request->term_id)) {
                $targetArr = RecruitToSquad::with([
                    'SpecialSkill' => function ($q) {
                        $q->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
                            ->select('rec_special_skill.*', 'rec_skill.name AS skill_name');
                    },
                    ])->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                    ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                    ->whereNotNull('recruit.army_no')
                    ->where('recruit_to_squad.batch_id', $request->batch_id)
                    ->where('recruit_to_squad.center_id', 1)
                    ->where('recruit.drop_status', '0')
                    ->when($request->term_id,function($query,$termId){
                        return $query->where('recruit_to_squad.term_id', $termId);
                   })->when($request->squad_id,function($query,$squadId){
                        return  $query->where('recruit_to_squad.squad_id', $squadId);
                   })->when($request->battery_id,function($query)use( $batteryWiseSquad){
                       return $query->whereIn('recruit_to_squad.squad_id', $batteryWiseSquad);
                   })->select('recruit.*', 'recruit_to_squad.squad_id', 'arms_service.code as arms_name')
                    ->orderBy('recruit_to_squad.squad_id', 'asc')
                    ->orderBy('recruit.recruit_no', 'asc')
                    ->get();
            } else {

                $targetArr = RecruitToSquad::with([
                    'SpecialSkill' => function ($q) {
                        $q->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
                            ->select('rec_special_skill.*', 'rec_skill.name AS skill_name');
                    },
                ])->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                    ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                    ->whereNotNull('recruit.army_no')
                    ->where('recruit_to_squad.batch_id', $request->batch_id)
                    ->where('recruit_to_squad.term_id', $termIds)
                    ->where('recruit_to_squad.center_id', 1)
                    ->where('recruit.drop_status', '0')
                    ->when($request->squad_id,function($query,$squadId){
                    return  $query->where('recruit_to_squad.squad_id', $squadId);
                    })->when($request->battery_id,function($query)use( $batteryWiseSquad){
                        return $query->whereIn('recruit_to_squad.squad_id', $batteryWiseSquad);
                    })->select('recruit.*', 'recruit_to_squad.squad_id', 'arms_service.code as arms_name')
                        ->orderBy('recruit_to_squad.squad_id', 'asc')
                        ->orderBy('recruit.recruit_no', 'asc')
                        ->get();
            }

            //     $targetArr = Recruit::with([
            //         'SpecialSkill' => function ($q) {
            //             $q->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
            //                 ->select('rec_special_skill.*', 'rec_skill.name AS skill_name');
            //         },
            //     ])->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            //         ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            //         ->whereNotNull('recruit.army_no')
            //         ->where('recruit.batch_id', $request->batch_id)
            //         ->where('recruit.center_id', $request->center_id);

            //     $targetArr = $targetArr->where('recruit.drop_status', '0')->where('recruit.status', '1');
            //     $targetArr = $targetArr->select('recruit.*', 'arms_service.code as arms_name')
            //         ->orderBy('recruit.batch_id', 'desc')
            //         ->orderBy('recruit.recruit_no', 'asc')
            //         ->get();
            // }

            $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                        ->when($request->batch_id,function($query,$batchId){
                                            return $query->where('recruit_to_trade.batch_id', $batchId);
                                        })->where('recruit_to_trade.center_id',1)
                                        ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                                    ->where('term_to_event.batch_id', $request->batch_id)
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->when($termId,function($query,$termId){
                                        return $query->where('term_to_event.term_id', $termId);
                                    })->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                                    ->orderBy('order', 'asc')
                                    ->get();

            $eventData = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $event) {
                    $eventData[$event->id]['mark'] = $event->mark;
                    $eventData[$event->id]['weight'] = $event->weight;
                }
            }
            $particularArr = ParticularWtDistr::join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
                                                ->where('term_to_particular.batch_id', $request->batch_id)
                                                ->where('particular_wt_distr.batch_id', $request->batch_id)
                                                ->when($termId,function($query,$termId){
                                                    return $query->where('term_to_particular.term_id', $termId);
                                                })->where('particular_wt_distr.center_id', 1)
                                                ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'), 'particular_wt_distr.event_id')
                                                ->groupBy('particular_wt_distr.event_id')
                                                ->get();

            $particularData = [];
            if (!empty($particularArr)) {
                foreach ($particularArr as $particular) {
                    $particularData[$particular->event_id]['mark'] = $particular->mark;
                    $particularData[$particular->event_id]['weight'] = $particular->weight;
                }
            }

            if (!empty($eventData)) {
                foreach ($eventData as $eventId => $item) {
                    $eventMksWtArr[$eventId]['mark'] = !empty($particularData[$eventId]['mark']) ? $particularData[$eventId]['mark'] : $item['mark'];
                    $eventMksWtArr[$eventId]['weight'] = !empty($particularData[$eventId]['weight']) ? $particularData[$eventId]['weight'] : $item['weight'];
                }
            }

            if (!empty($eventData)) {
                foreach ($eventMksWtArr as $item) {
                    $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                    $headerMksWtTotalArr['total_mark'] += $item['mark'];

                    $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                    $headerMksWtTotalArr['total_weight'] += $item['weight'];
                }
            }

            //get mutual observation wt

            $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $request->batch_id);

            if ($termId == "1") {
                $mutualAssessmentInfo = $mutualAssessmentInfo->select('term1_weight  AS weight')->first();
            } else if ($termId == "2") {
                $mutualAssessmentInfo = $mutualAssessmentInfo->select('term2_weight AS weight')->first();
            } else {
                $mutualAssessmentInfo = $mutualAssessmentInfo
                    ->select(DB::raw('sum(term1_weight) as term1_weight'), DB::raw('sum(term2_weight) as term2_weight')
                        , DB::raw("sum(term1_weight + term2_weight) as weight")
                    )
                    ->first();
            }

            //get instructor observation wt

            $instructorAssessmentInfo = InstructorWtDistr::where('batch_id', $request->batch_id);

            if ($termId == "1") {
                $instructorAssessmentInfo = $instructorAssessmentInfo->select('instructor_id', 'term1_weight  AS weight')->get();
            } else if ($termId == "2") {
                $instructorAssessmentInfo = $instructorAssessmentInfo->select('instructor_id', 'term2_weight AS weight')->get();
            } else {
                $instructorAssessmentInfo = $instructorAssessmentInfo
                    ->select(DB::raw('sum(term1_weight) as term1_weight'), DB::raw('sum(term2_weight) as term2_weight')
                        , DB::raw("sum(term1_weight + term2_weight) as weight"), 'instructor_id'
                    )
                    ->get();
            }

             $instructorTotalWt = 0;
            if (!empty($instructorAssessmentInfo)) {
                foreach ($instructorAssessmentInfo as $item) {
                    $instructorTotalWt += $item->weight;
                }
            }

            //get observation mark and wt
            $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

            $bnComdObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($termId == "1") {
                $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term1_weight As bn_comd_weight')->first();
            } else if ($termId == "2") {
                $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term2_weight As bn_comd_weight')->first();
            } else {
                $bnComdObservationInfo = $bnComdObservationInfo
                    ->select(DB::raw('sum(bn_comd_term1_weight) as bn_comd_term1_weight')
                        , DB::raw('sum(bn_comd_term2_weight) as bn_comd_term2_weight')
                        , DB::raw("sum(bn_comd_term1_weight + bn_comd_term2_weight) as bn_comd_weight")
                    )
                    ->first();
            }

            $dyComdtObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($termId == "1") {
                $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term1_weight As dy_comdt_weight')->first();
            } else if ($termId == "2") {
                $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term2_weight As dy_comdt_weight')->first();
            } else {
                $dyComdtObservationInfo = $dyComdtObservationInfo
                    ->select(DB::raw('sum(dy_comdt_term1_weight) as dy_comdt_term1_weight')
                        , DB::raw('sum(dy_comdt_term2_weight) as dy_comdt_term2_weight')
                        , DB::raw("sum(dy_comdt_term1_weight + dy_comdt_term2_weight) as dy_comdt_weight")
                    )
                    ->first();
            }

            $comdtObservationInfo = ObservationWtDistr::where('batch_id', $request->batch_id);

            if ($termId == "1") {
                $comdtObservationInfo = $comdtObservationInfo->select('comdt_term1_weight As comdt_weight')->first();
            } else if ($termId == "2") {
                $comdtObservationInfo = $comdtObservationInfo->select('comdt_term2_weight As comdt_weight')->first();
            } else {
                $comdtObservationInfo = $comdtObservationInfo
                    ->select(DB::raw('sum(comdt_term1_weight) as comdt_term1_weight')
                        , DB::raw('sum(comdt_term2_weight) as comdt_term2_weight')
                        , DB::raw("sum(comdt_term1_weight + comdt_term2_weight) as comdt_weight")
                    )
                    ->first();
            }

            //get assigned mark data (marking table)
            $eventMarkArr = Marking::where('batch_id', $request->batch_id)
                                    ->where('marking.center_id', 1)
                                    ->when($termId,function($query,$termId){
                                        return $query->where('marking.term_id',$termId);
                                    })->select('marking.*')->get();

            $eventMarkData = [];
            if (!$eventMarkArr->isEmpty()) {
                foreach ($eventMarkArr as $mark) {
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] = !empty($eventMarkData[$mark->recruit_id]['achieved_mark']) ? $eventMarkData[$mark->recruit_id]['achieved_mark'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_mark'] += $mark->mark;

                    $eventMarkData[$mark->recruit_id]['achieved_wt'] = !empty($eventMarkData[$mark->recruit_id]['achieved_wt']) ? $eventMarkData[$mark->recruit_id]['achieved_wt'] : 0;
                    $eventMarkData[$mark->recruit_id]['achieved_wt'] += $mark->weight;
                }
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
                                    ->when($request->term_id,function($query,$termId){
                                        return $query->where('term_id',$termId);
                                    })->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                                    ->groupBy('recruit_id')->pluck('weight', 'recruit_id');


          }

                $allInstrTotalWtArr = [];
                foreach($targetArr as $recruit){
                    $allInstrTotalWtArr[$recruit->id]=0;

                    foreach($instrWtArr As $roleId=>$weightValueArr){
                        $allInstrTotalWtArr[$recruit->id] +=isset($weightValueArr[$recruit->id]  )? $weightValueArr[$recruit->id]:0;

                }
                }




            //get assigned All Instr wt data (instr obsn marking table)
            $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)
                                                        ->where('mutual_assessment_marking.center_id', 1)
                                                        ->when($termId,function($query,$termId){
                                                            return $query->where('term_id', $termId);
                                                        })->get()->groupBy('recruit_id', 'term_id');

            $mutualAssmtMarkData = [];
            foreach ($mutualAssmtMarkArr as $recruitId => $item) {
                foreach ($item as $weight) {
                    $mutualAssmtMarkData[$recruitId]['achieved_wt'] = (isset($mutualAssmtMarkData[$recruitId]['achieved_wt']) ? $mutualAssmtMarkData[$recruitId]['achieved_wt'] : 0) + (isset($weight->achieved_wt) ? $weight->achieved_wt : 0);
                    $mutualAssmtMarkData[$recruitId]['mutual_assmt_wt'] = (isset($mutualAssmtMarkData[$recruitId]['mutual_assmt_wt']) ? $mutualAssmtMarkData[$recruitId]['mutual_assmt_wt'] : 0) + (isset($weight->weight) ? $weight->weight : 0);
                    $mutualAssmtMarkData[$recruitId]['total_wt'] = (isset($mutualAssmtMarkData[$recruitId]['total_wt']) ? $mutualAssmtMarkData[$recruitId]['total_wt'] : 0) + (isset($weight->total_weight) ? $weight->total_weight : 0);
                }
            }


            if (!empty($targetArr)) {
                foreach ($targetArr as $recruit) {
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (!empty($mutualAssmtMarkData[$recruit->id]['mutual_assmt_wt']) ? $mutualAssmtMarkData[$recruit->id]['mutual_assmt_wt'] : 0)
                         + (!empty($allInstrTotalWtArr[$recruit->id]) ? $allInstrTotalWtArr[$recruit->id] : 0);
                    //converting number to string for rsort
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (string) $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];
                }
            }


            //get assigned final mark data (observation_marking table)
            $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                                                ->where('observation_marking.center_id', 1)
                                                ->when($termId,function($query,$termId){
                                                    return $query->where('term_id',$termId);
                                                })->select('observation_marking.*')->get()->groupBy('recruit_id', 'term_id');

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
                ->where('center_id', 1);
            if (!empty($termId)) {
                $bonusPenaltyAddlWtArr = $bonusPenaltyAddlWtArr->where('term_id', $request->term_id);
            }
            $bonusPenaltyAddlWtArr = $bonusPenaltyAddlWtArr->select('*')->get()->groupBy('recruit_id', 'term_id');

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

            if (!empty($targetArr)) {
                foreach ($targetArr as $recruit) {
                    $finalArr[$recruit->id]['recruit_id'] = $recruit->id;
                    $finalArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;

                    //TOTAL MARK&WT
                    if (!$bonusPenaltyAddlWtArr->isEmpty()) {
                        $finalArr[$recruit->id]['total_weight'] = isset($bonusPenaltyAddlWtData[$recruit->id]['total_weight']) ? $bonusPenaltyAddlWtData[$recruit->id]['total_weight'] : null;
                    } else if (!empty($ObsnMarkData)) {
                        $finalArr[$recruit->id]['total_weight'] = isset($ObsnMarkData[$recruit->id]['obsn_total_weight']) ? $ObsnMarkData[$recruit->id]['obsn_total_weight'] : null;
                    } else if (!empty($characterAssmtAchievedWtArr)) {
                        $finalArr[$recruit->id]['total_weight'] = (isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null)
                             + (isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null);
                    } else {
                        $finalArr[$recruit->id]['total_weight'] = isset($eventMarkData[$recruit->id]['achieved_wt']) ? $eventMarkData[$recruit->id]['achieved_wt'] : null;
                    }
                }
            }

            // dd($finalArr);



        if ($request->view == 'print') {
            return view('report.recruitList.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                , 'termList', 'squadList', 'targetArr', 'tradeArr','unitArr', 'recruitTradeArr'
                , 'batteryList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo'
                , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo', 'finalArr'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.recruitList.print.index', compact('request', 'trainingYearList', 'batchList'
            //     , 'centerList', 'termList', 'squadList', 'targetArr', 'tradeArr', 'recruitTradeArr'
            //     , 'batteryList', 'batchTotalWtList', 'achievedWt', 'totalObsnWeight', 'totalMutualAssessmentWt'
            //     , 'totalAllInstrAssessmentWt', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo'
            //     , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo', 'finalArr'))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.recruitList.print.index',  compact('request', 'trainingYearList', 'batchList'
              , 'termList', 'squadList', 'targetArr', 'tradeArr','unitArr', 'recruitTradeArr'
            , 'batteryList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo'
            , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo', 'finalArr'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');


        } elseif ($request->view == 'excel') {

            $viewFile = 'report.recruitList.print.index';
            $downLoadFileName = 'recruit_list.xlsx';
            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['termList'] = $termList;
            $data['squadList'] = $squadList;
            $data['targetArr'] = $targetArr;
            $data['tradeArr'] = $tradeArr;
            $data['unitArr'] = $unitArr;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['batteryList'] = $batteryList;
            $data['batchTotalWtList'] = $batchTotalWtList;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['instructorTotalWt'] = $instructorTotalWt;
            $data['mutualAssessmentInfo'] = $mutualAssessmentInfo;
            $data['bnComdObservationInfo'] = $bnComdObservationInfo;
            $data['dyComdtObservationInfo'] = $dyComdtObservationInfo;
            $data['comdtObservationInfo'] = $comdtObservationInfo;
            $data['finalArr'] = $finalArr;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        } else {
            return view('report.recruitList.index')->with(compact('request', 'trainingYearList', 'batchList'
               , 'termList', 'squadList', 'targetArr', 'tradeArr','unitArr', 'recruitTradeArr'
                , 'batteryList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo'
                , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo', 'finalArr'));
        }
    } else{
        return view('report.recruitList.index')->with(compact('trainingYearList','batchList','termList','batteryList','squadList'));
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
            $html = view('report.recruitList.showBatch', compact('batchList'))->render();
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
            $center = view('report.recruitList.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function getTerm(Request $request)
    {
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id',1);
        }

        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $html = view('report.recruitList.getTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getSquad(Request $request)
    {

        if (!empty($request->battery_id)) {
            $squadList = BatteryToSquad::join('squad', 'squad.id', '=', 'battery_to_squad.squad_id')
                ->where('battery_to_squad.batch_id', $request->batch_id)
                ->where('battery_to_squad.battery_id', $request->battery_id);
            if (!empty($request->center_id)) {
                $squadList = $squadList->where('battery_to_squad.center_id', $request->center_id);
            } else {
                $squadList = $squadList->where('battery_to_squad.center_id',1);
            }
            $squadList = $squadList->pluck('squad.name', 'squad.id')->toArray();
        } else {
            // $squadList = PlCmdrToSquad::join('squad', 'squad.id', '=', 'pl_cmdr_to_squad.squad_id')
            //     ->where('pl_cmdr_to_squad.batch_id', $request->batch_id);
            // if (!empty($request->center_id)) {
            //     $squadList = $squadList->where('pl_cmdr_to_squad.center_id', $request->center_id);
            // } else {
            //     $squadList = $squadList->where('pl_cmdr_to_squad.center_id',1);
            // }
            // $squadList = $squadList->where('pl_cmdr_to_squad.term_id', $request->term_id)
            //     ->pluck('squad.name', 'squad.id')->toArray();
            $squadList = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                ->where('squad_to_batch.batch_id', $request->batch_id)
                ->where('squad_to_batch.center_id', 1)
                ->pluck('squad.name', 'squad.id')->toArray();
        }

        $squadList = ['0' => __('label.SELECT_SQUAD_OPT')] + $squadList;
        $html = view('report.recruitList.getSquad', compact('squadList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getBattery(Request $request)
    {
        $battery = '';
//get center list

        $batteryArr = BatteryToSquad::join('battery', 'battery.id', '=', 'battery_to_squad.battery_id')
            ->where('battery_to_squad.batch_id', $request->batch_id)->where('battery_to_squad.center_id',1)
            ->pluck('battery.name', 'battery.id')->toArray();

        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT')) + $batteryArr;

        if (!empty($batteryList)) {
            $battery = view('report.recruitList.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $battery]);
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
            return redirect('recruitList?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&term_id=' . $request->term_id . '&squad_id=' . $request->squad_id
                . '&battery_id=' . $request->battery_id . '&show_result=' . $request->show_result)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('recruitList?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&term_id=' . $request->term_id . '&squad_id=' . $request->squad_id
            . '&battery_id=' . $request->battery_id . '&show_result=' . $request->show_result);
    }

}
