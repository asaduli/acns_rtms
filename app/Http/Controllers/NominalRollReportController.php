<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\BonusPenaltyMks;
use App\Models\CompanyToPlatoon;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\EventWtDistr;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\PlatoonToBatch;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\RecruitToUnit;
use App\Models\TermToBatch;
use App\Models\TrainingYear;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class NominalRollReportController extends Controller
{

    public function index(Request $request)
    {
        $termId = $request->term_id ?? null;
        $instructorTotalWt = 0;

        //get training year list
        $trainingYearList =  TrainingYear::where('status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')
                                        ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();

         //get empty batch list
         
         $batchList = ['0' => __('label.SELECT_BATCH_OPT')] ;
         
        //get empty companyList

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT'));


        //get empty term list
        $termList = ['0' => __('label.SELECT_TERM_OPT')] ;

        //get empty platoon list

        $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')];


        //get batch total weight
        $batchTotalWtList = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('total_wt', 'id')->toArray();


        if ($request->generate == 'true') {


            //get batch list

            $batchList =  RecruitBatch::where('training_year_id', $request->training_year_id)
                                                            ->where('status', '!=', '0')
                                                            ->orderBy('id', 'desc')
                                                            ->pluck('name', 'id')
                                                            ->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();
           //get term List
           
            $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                    ->where('term_to_batch.batch_id', $request->batch_id)->where('term_to_batch.center_id',1)
                                    ->pluck('term.name', 'term.id')->prepend(__('label.SELECT_TERM_OPT'))->toArray();


           //get companyList
           $companyList = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
                                          ->where('company_to_platoon.batch_id', $request->batch_id)
                                          ->where('company_to_platoon.center_id', 1)
                                          ->pluck('company.name', 'company.id')
                                          ->prepend(__('label.SELECT_COMPANY_OPT'),'0')->toArray();
  
           //get platoonList
            $platoonList = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                                        ->leftJoin('company_to_platoon', 'platoon.id', '=', 'company_to_platoon.platoon_id')
                                        ->where('platoon_to_batch.batch_id', $request->batch_id)
                                        ->where('platoon_to_batch.center_id', 1)
                                        ->when($request->company_id, function($query,$companyId){
                                        return $query->where('company_to_platoon.company_id',$companyId);
                                        })->pluck('platoon.name', 'platoon.id')
                                        ->prepend(__('label.SELECT_PLATOON_OPT'),'0')->toArray();


            //get trade list
            $tradeArr = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                    ->where('trade.status', '1')
                                    ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

            //get recruit unit

            $unitArr=RecruitToUnit::join('unit','unit.id','recruit_to_unit.unit_id')
                                        ->where('recruit_to_unit.batch_id',$request->batch_id)
                                        ->where('recruit_to_unit.center_id',1)
                                        ->pluck('unit.name','recruit_to_unit.recruit_id')->toArray();


            //company wise recruit
            $companyWisePlatoon = CompanyToPlatoon::where('company_to_platoon.batch_id', $request->batch_id)
                                                    ->where('company_to_platoon.company_id', $request->company_id)
                                                    ->where('company_to_platoon.center_id',1)
                                                    ->pluck('company_to_platoon.platoon_id')->toArray();


            // endOF Company Wise Recruit Show


            //for empty request term 

            $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                     ->where('active', '1')
                                     ->where('center_id', 1)
                                     ->select('term_id')->first();

            $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
                                                ->where('term.status', '1')
                                                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                                ->where('recruit_to_platoon.center_id', 1)
                                                ->orderBy('term.order', 'desc')
                                                ->select('term.id as term_id')->first();

            $termIds = '';
            if (!empty($activeTerm)) {
                $termIds = $activeTerm->term_id;
            } else {
                if (!empty($lastCloseTerm)) {
                    $termIds = $lastCloseTerm->term_id;
                }
            }
      
      
            //get recruit list
                $targetArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                                ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                                ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                                                ->where('recruit_to_platoon.center_id', 1)
                                                ->where('recruit.drop_status', '0')
                                                ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                                ->when( $request->term_id, function($query,$termId) {
                                                $query->where('recruit_to_platoon.term_id', $termId);
                                                },function($query) use($termIds){
                                                    $query->where('recruit_to_platoon.term_id', $termIds);
                                                })->when($request->platoon_id,function($query,$platoonId){
                                                    return $query->where('recruit_to_platoon.platoon_id', $platoonId);
                                                })->when($request->company_id , function($query, $companyId){
                                                    return $query->where('company_to_platoon.company_id', $companyId);
                                                })->select('recruit.*' , 'recruit_to_platoon.platoon_id', 'arms_service.code as arms_name','company_to_platoon.company_id')
                                                ->orderBy('recruit_to_platoon.platoon_id', 'asc')
                                                ->orderBy('recruit.recruit_no', 'asc')
                                                ->get();


                                    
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
                ->where('marking.center_id', 1);
            if (!empty($termId)) {
                $eventMarkArr = $eventMarkArr->where('marking.term_id', $request->term_id);
            }
            $eventMarkArr = $eventMarkArr->select('marking.*')->get();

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

            $coyComdWt = CoyComdMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyComdWt = $coyComdWt->where('term_id', $request->term_id);
            }
            $coyComdWt = $coyComdWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $coyAdminJcoWt = CoyAdminJcoMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyAdminJcoWt = $coyAdminJcoWt->where('term_id', $request->term_id);
            }
            $coyAdminJcoWt = $coyAdminJcoWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $coyTrgIncrgWt = CoyTrgIncrgMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyTrgIncrgWt = $coyTrgIncrgWt->where('term_id', $request->term_id);
            }
            $coyTrgIncrgWt = $coyTrgIncrgWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $coyTrgCoordWt = CoyTrgCoordMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $coyTrgCoordWt = $coyTrgCoordWt->where('term_id', $request->term_id);
            }
            $coyTrgCoordWt = $coyTrgCoordWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $plPtInstrWt = PlPtInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plPtInstrWt = $plPtInstrWt->where('term_id', $request->term_id);
            }
            $plPtInstrWt = $plPtInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $plDrillInstrWt = PlDrillInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plDrillInstrWt = $plDrillInstrWt->where('term_id', $request->term_id);
            }
            $plDrillInstrWt = $plDrillInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $plBmrInstrWt = PlBmrInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plBmrInstrWt = $plBmrInstrWt->where('term_id', $request->term_id);
            }
            $plBmrInstrWt = $plBmrInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $plWpnInstrWt = PlWpnInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plWpnInstrWt = $plWpnInstrWt->where('term_id', $request->term_id);
            }
            $plWpnInstrWt = $plWpnInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $plTacInstrWt = PlTacInstrMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1);
            if (!empty($request->term_id)) {
                $plTacInstrWt = $plTacInstrWt->where('term_id', $request->term_id);
            }
            $plTacInstrWt = $plTacInstrWt->select(DB::raw('sum(weight) as weight'), 'recruit_id')
                ->groupBy('recruit_id')->pluck('weight', 'recruit_id');

            $intrMarkData = [];
            if (!empty($targetArr)) {
                foreach ($targetArr as $recruit) {

                    $intrMarkData['all_instr_total_wt'][$recruit->id] = 0;
                    $intrMarkData['coy_comd_weight'][$recruit->id] = isset($coyComdWt[$recruit->id]) ? $coyComdWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_comd_weight'][$recruit->id];
                    $intrMarkData['coy_admin_jco_weight'][$recruit->id] = isset($coyAdminJcoWt[$recruit->id]) ? $coyAdminJcoWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_admin_jco_weight'][$recruit->id];
                    $intrMarkData['coy_trg_incg_weight'][$recruit->id] = isset($coyTrgIncrgWt[$recruit->id]) ? $coyTrgIncrgWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_trg_incg_weight'][$recruit->id];
                    $intrMarkData['coy_trg_cord_weight'][$recruit->id] = isset($coyTrgCoordWt[$recruit->id]) ? $coyTrgCoordWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['coy_trg_cord_weight'][$recruit->id];
                    $intrMarkData['pl_pt_instr_weight'][$recruit->id] = isset($plPtInstrWt[$recruit->id]) ? $plPtInstrWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_pt_instr_weight'][$recruit->id];
                    $intrMarkData['pl_drill_instr_weight'][$recruit->id] = isset($plDrillInstrWt[$recruit->id]) ? $plDrillInstrWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_drill_instr_weight'][$recruit->id];
                    $intrMarkData['pl_bmr_instr_weight'][$recruit->id] = isset($plBmrInstrWt[$recruit->id]) ? $plBmrInstrWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_bmr_instr_weight'][$recruit->id];
                    $intrMarkData['pl_wpn_instr_weight'][$recruit->id] = isset($plWpnInstrWt[$recruit->id]) ? $plWpnInstrWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_wpn_instr_weight'][$recruit->id];
                    $intrMarkData['pl_tac_instr_weight'][$recruit->id] = isset($plTacInstrWt[$recruit->id]) ? $plTacInstrWt[$recruit->id] : 0;
                    $intrMarkData['all_instr_total_wt'][$recruit->id] += $intrMarkData['pl_tac_instr_weight'][$recruit->id];

                }
            }

            //get assigned All Instr wt data (instr obsn marking table)
            $mutualAssmtMarkArr = MutualAssessment::where('batch_id', $request->batch_id)
                ->where('mutual_assessment_marking.center_id', 1);
            if (!empty($termId)) {
                $mutualAssmtMarkArr = $mutualAssmtMarkArr->where('term_id', $request->term_id);
            }
            $mutualAssmtMarkArr = $mutualAssmtMarkArr->get()->groupBy('recruit_id', 'term_id');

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
                         + (!empty($intrMarkData['all_instr_total_wt'][$recruit->id]) ? $intrMarkData['all_instr_total_wt'][$recruit->id] : 0);
                    //converting number to string for rsort
                    $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (string) $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];
                }
            }

            //get assigned final mark data (observation_marking table)
            $ObsnMarkArr = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('observation_marking.center_id', 1);
            if (!empty($termId)) {
                $ObsnMarkArr = $ObsnMarkArr->where('term_id', $request->term_id);
            }
            $ObsnMarkArr = $ObsnMarkArr->select('observation_marking.*')->get()->groupBy('recruit_id', 'term_id');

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
            return view('report.nominalRoll.print.index')->with(compact( 'trainingYearList', 'batchList', 'termList', 'platoonList', 'targetArr', 'finalArr', 'tradeArr','unitArr', 'companyList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo', 'bnComdObservationInfo'
                , 'dyComdtObservationInfo', 'comdtObservationInfo'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.nominalRoll.print.index', compact('request', 'trainingYearList', 'batchList'
            //     , 'centerList', 'termList', 'platoonList', 'targetArr', 'finalArr', 'tradeArr', 'recruitTradeArr'
            //     , 'companyList', 'batchTotalWtList', 'achievedWt', 'totalObsnWeight', 'totalMutualAssessmentWt'
            //     , 'totalAllInstrAssessmentWt', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo', 'bnComdObservationInfo'
            //     , 'dyComdtObservationInfo', 'comdtObservationInfo'))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('nominal_roll.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.nominalRoll.print.index',  compact( 'request','trainingYearList', 'batchList', 'termList', 'platoonList', 'targetArr', 'finalArr', 'tradeArr','unitArr' , 'companyList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo', 'bnComdObservationInfo' , 'dyComdtObservationInfo', 'comdtObservationInfo'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Nominal_roll.pdf');


        } elseif ($request->view == 'excel') {

            $viewFile = 'report.nominalRoll.print.index';
            $downLoadFileName = 'Nominal_roll_List.xlsx';
            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['termList'] = $termList;
            $data['platoonList'] = $platoonList;
            $data['targetArr'] = $targetArr;
            $data['finalArr'] = $finalArr;
            $data['tradeArr'] = $tradeArr;
            $data['unitArr'] = $unitArr;
            $data['companyList'] = $companyList;
            $data['batchTotalWtList'] = $batchTotalWtList;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['instructorTotalWt'] = $instructorTotalWt;
            $data['mutualAssessmentInfo'] = $mutualAssessmentInfo;
            $data['bnComdObservationInfo'] = $bnComdObservationInfo;
            $data['dyComdtObservationInfo'] = $dyComdtObservationInfo;
            $data['comdtObservationInfo'] = $comdtObservationInfo;
            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        } else {
            return view('report.nominalRoll.index')->with(compact('trainingYearList', 'batchList' , 'termList', 'platoonList', 'targetArr', 'finalArr', 'tradeArr','unitArr'
                , 'companyList', 'batchTotalWtList', 'headerMksWtTotalArr', 'instructorTotalWt', 'mutualAssessmentInfo'    , 'bnComdObservationInfo', 'dyComdtObservationInfo', 'comdtObservationInfo'));
        }

     }else{
        return view('report.nominalRoll.index')->with(compact('trainingYearList','batchList','termList','companyList','platoonList'));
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
            $html = view('report.nominalRoll.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTerm(Request $request)
    {
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $termList = $termList->where('term_to_batch.center_id', $request->center_id);
        } else {
            $termList = $termList->where('term_to_batch.center_id', 1);
        }

        $termList = $termList->pluck('term.name', 'term.id')->toArray();
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + $termList;

        $html = view('report.nominalRoll.getTerm', compact('termList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getPlatoon(Request $request)
    {
        $platoonList = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                                    ->leftJoin('company_to_platoon', 'platoon.id', '=', 'company_to_platoon.platoon_id')
                                    ->where('platoon_to_batch.batch_id', $request->batch_id)
                                    ->where('platoon_to_batch.center_id', 1)
                                    ->when($request->company_id, function($query,$companyId){
                                    return $query->where('company_to_platoon.company_id',$companyId);
                                    })->pluck('platoon.name', 'platoon.id')
                                    ->prepend(__('label.SELECT_PLATOON_OPT'),'0')->toArray();

        $html = view('report.nominalRoll.getPlatoon', compact('platoonList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getCompany(Request $request)
    {
        $company = '';
        $companyArr = CompanyToPlatoon::join('company', 'company.id', '=', 'company_to_platoon.company_id')
            ->where('company_to_platoon.batch_id', $request->batch_id)->where('company_to_platoon.center_id', 1)
             ->pluck('company.name', 'company.id')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')) + $companyArr;

        if (!empty($companyList)) {
            $company = view('report.nominalRoll.showCompany', compact('companyList'))->render();
        }
        return response()->json(['company' => $company]);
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
            return redirect('nominalRoll?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id
                . '&company_id=' . $request->company_id . '&show_result=' . $request->show_result)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('nominalRoll?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=1' . '&term_id=' . $request->term_id . '&platoon_id=' . $request->platoon_id
            . '&company_id=' . $request->company_id . '&show_result=' . $request->show_result);
    }

}
