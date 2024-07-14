<?php

namespace App\Http\Controllers;

use App\Models\AbsentRecord;
use App\Models\BestInCulturalOrReligiousCompetition;
use App\Models\BestPlayerInCompetitionBonus;
use App\Models\BonusPenaltyConfiguration;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\CellToSubject;
use App\Models\CharacterWarning;
use App\Models\CompanyToPlatoon;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\ExtraDrill;
use App\Models\FirstInAnyTest;
use App\Models\Imprisonment;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\ModifyRctPosition;
use App\Models\ModifyRctPositionLock;
use App\Models\MutualAssessment;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\OutdoorExerciseAndOthersBonus;
use App\Models\ParticipationInCompetition;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlatoonToBatch;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\Term;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ModifyRctPositionController extends Controller
{
    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $msg = '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.OIC_DONATION_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
                                  ->where('status', '1')->first();

        $termList = Term::where('status', '1')->pluck('name', 'id')->prepend(__('label.SELECT_TERM_OPT'), '0')->toArray();

        return view('modifyRctPosition.index')->with(compact('activeTrainingYearInfo', 'batchInfo', 'termList'));
    }

    private function getPlatoon($batchId = null)
    {
        $platoonList = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                            ->where('platoon_to_batch.center_id', 1)
                            ->where('platoon_to_batch.batch_id', $batchId)
                            ->where('platoon.status', '1')
                            ->pluck('platoon.name','platoon.id')->prepend(__('label.ALL_PLATOON'),'0')->toArray();
               
       return $platoonList;
                       
    }
    public function getCompany($batchId = null)
    {
        $companyList = [];
        if ($batchId != null) {
            $companyList = CompanyToPlatoon::join('company', 'company.id', 'company_to_platoon.company_id')
                ->where('company_to_platoon.batch_id', $batchId)
                ->where('company_to_platoon.center_id', 1)
                ->pluck('company.name', 'company.id')->prepend(__('label.ALL_COMPANY'), '0')->toArray();
        }
        return $companyList;
    }
    public function getRecruit(Request $request)
    {
        $termId = $request->term_id;
        $html = $errorMsg = '';
        $recruitArr =  $independentBonusPenaltyWtData = $totalMark = [];

        $companyList = $this->getCompany($request->batch_id);
        $platoonLArr = $this->getPlatoon($request->batch_id);

        $platoonList = Platoon::pluck('name', 'id')->toArray();
        $eventList = Event::pluck('name', 'id')->toArray();
        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->select('term.name', 'term.id')->get();

        $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

        $instructorArr = InstructorParameters::join('instructor_parameter_configuration','instructor_parameter_configuration.instr_parameter_id','instructor_parameters.id')->pluck('instructor_parameters.name', 'instructor_parameters.id')->toArray();


  
            //get recruit data
            $recruitArr = RecruitToPlatoon::join('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                ->join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where([
                    ['recruit_to_platoon.batch_id', $request->batch_id],
                    ['recruit_to_platoon.center_id', 1],
                    ['recruit.drop_status', '0'],
                    ['recruit_to_platoon.term_id', $termId]
                ])->when($request->company_id, function ($collection, $companyId) {
                    $collection->where('company_to_platoon.company_id', $companyId);
                })
                ->when($request->platoon_id, function ($collection, $platoonId) {
                    $collection->where('recruit_to_platoon.platoon_id', $platoonId);
                })
                ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id')
                ->orderBy('recruit_to_platoon.platoon_id', 'asc')
                ->orderBy('recruit.army_no', 'asc')
                ->get();
        

        //get event and particular mark / wt
        $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
            ->join('term_to_event', 'term_to_event.event_id', 'event.id')
            ->where([
                ['term_to_event.batch_id', $request->batch_id],
                ['event_wt_distr.batch_id', $request->batch_id],
                ['term_to_event.term_id', $termId]
            ])
            ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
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
            ->where([
                ['term_to_particular.batch_id', $request->batch_id],
                ['particular_wt_distr.batch_id', $request->batch_id],
                ['term_to_particular.term_id', $termId],
                ['particular_wt_distr.center_id', 1]
            ])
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
        $eventMksWtArr = [];
        if (!empty($eventData)) {
            foreach ($eventData as $eventId => $item) {
                $eventMksWtArr[$eventId]['mark'] = !empty($particularData[$eventId]['mark']) ? $particularData[$eventId]['mark'] : $item['mark'];
                $eventMksWtArr[$eventId]['weight'] = !empty($particularData[$eventId]['weight']) ? $particularData[$eventId]['weight'] : $item['weight'];
            }
        }

        $headerMksWtTotalArr = [];
        if (!empty($eventData)) {
            foreach ($eventMksWtArr as $item) {
                $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                $headerMksWtTotalArr['total_mark'] += $item['mark'];

                $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                $headerMksWtTotalArr['total_weight'] += $item['weight'];
            }
        }
        //end get event and particular mark / wt
        //get assigned mark data
        $markArr = Marking::where([
            ['batch_id', $request->batch_id],
            ['term_id', $termId],
            ['center_id', 1]
        ])->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get();

        $markData = [];
        if (!empty($markArr)) {
            foreach ($markArr as $mark) {
                $markData[$mark->recruit_id][$mark->event_id]['mark'] = !empty($markData[$mark->recruit_id][$mark->event_id]['mark']) ? $markData[$mark->recruit_id][$mark->event_id]['mark'] : 0;
                $markData[$mark->recruit_id][$mark->event_id]['mark'] += $mark->mark;

                $markData[$mark->recruit_id][$mark->event_id]['weight'] = !empty($markData[$mark->recruit_id][$mark->event_id]['weight']) ? $markData[$mark->recruit_id][$mark->event_id]['weight'] : 0;
                $markData[$mark->recruit_id][$mark->event_id]['weight'] += $mark->weight;

                $totalMark[$mark->recruit_id]['event_total_mark'] = !empty($totalMark[$mark->recruit_id]['event_total_mark']) ? $totalMark[$mark->recruit_id]['event_total_mark'] : 0;
                $totalMark[$mark->recruit_id]['event_total_mark'] += $mark->mark;

                $totalMark[$mark->recruit_id]['event_total_weight'] = !empty($totalMark[$mark->recruit_id]['event_total_weight']) ? $totalMark[$mark->recruit_id]['event_total_weight'] : 0;
                $totalMark[$mark->recruit_id]['event_total_weight'] += $mark->weight;

                $totalMark['total_mark'] = !empty($totalMark['total_mark']) ? $totalMark['total_mark'] : 0;
                $totalMark['total_mark'] += $mark->mark;

                $totalMark['total_weight'] = !empty($totalMark['total_weight']) ? $totalMark['total_weight'] : 0;
                $totalMark['total_weight'] += $mark->weight;
            }
        }

        //get mutual observation wt
        $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $request->batch_id)
                                                    ->when($termId == '1',function($query){
                                                        return $query->select('term1_weight AS weight');
                                                    },function($query){
                                                        return $query->select('term2_weight AS weight');
                                                    })->first();

        //get instructor observation wt

           //get instructor observation wt
           $instructorAssessmentInfo = InstructorWtDistr::where('batch_id', $request->batch_id)
                                                            ->when($termId == '1',function($query){
                                                            return $query->select('term1_weight AS weight');
                                                            },function($query){
                                                            return $query->select('term2_weight AS weight');
                                                            })->addSelect('instructor_id')->pluck('weight','instructor_id');                                            

            $instructorTotalWt = 0;

            if($instructorAssessmentInfo->isNotEmpty()){
            $instructorTotalWt = $instructorAssessmentInfo->sum();
            }

        //get observation mark and wt
        $observationInfo = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

        $bnComdObservationInfo =  ObservationWtDistr::where('batch_id', $request->batch_id);

        if ($termId == "1") {
            $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term1_weight As bn_comd_weight')->first();
        } else if ($termId == "2") {
            $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term2_weight As bn_comd_weight')->first();
        }

        $dyComdtObservationInfo =  ObservationWtDistr::where('batch_id', $request->batch_id);

        if ($termId == "1") {
            $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term1_weight As dy_comdt_weight')->first();
        } else if ($termId == "2") {
            $dyComdtObservationInfo = $dyComdtObservationInfo->select('dy_comdt_term2_weight As dy_comdt_weight')->first();
        }
        $comdtObservationInfo =  ObservationWtDistr::where('batch_id', $request->batch_id);

        if ($termId == "1") {
            $comdtObservationInfo = $comdtObservationInfo->select('comdt_term1_weight As comdt_weight')->first();
        } else if ($termId == "2") {
            $comdtObservationInfo = $comdtObservationInfo->select('comdt_term2_weight As comdt_weight')->first();
        }

        $pendingStatusArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);
        //        echo '<pre>';
        //        print_r($pendingStatusArr);exit;
        // get previous data
        $muaArr = MutualAssessment::where('batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->where('term_id', $termId)
            ->select('weight', 'total_weight', 'recruit_id')->get();

        $muaDataArr = [];

        if (!empty($muaArr)) {
            foreach ($muaArr as $item) {
                $muaDataArr['term_weight'][$item->recruit_id] = $item->weight;
                $muaDataArr['total_weight'][$item->recruit_id] = $item->total_weight;
            }
        }

        /* Get All Instr marking data */

             $activeInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->pluck('instr_parameter_id');

        
            //get Platoon Instr mark using dynamic model name
            $allInstrMksArr=[];
            foreach($activeInstrArr As $roleId){
              $allInstrMksArr[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
                                                                      ->where('center_id', 1)
                                                                      ->where('term_id',$termId)
                                                                      ->select('weight','recruit_id')
                                                                      ->groupBy('recruit_id')
                                                                      ->pluck('weight','recruit_id');
  
            }


            $allInstrTotal = [];
            foreach($recruitArr as $recruit){
    
               $allInstrTotal[$recruit->id] = 0;
               foreach($allInstrMksArr As $roleId=>$weightArr){
                   $allInstrTotal[$recruit->id] += isset($weightArr[$recruit->id]) ? $weightArr[$recruit->id] :0;
                 
                }      
            }

    

        $characterAssmtAchievedWtArr = [];

        if (!empty($muaDataArr) || !empty($allInstrTotal)) {
            foreach ($recruitArr as $recruit) {
                $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : 0) + (isset($muaDataArr['term_weight'][$recruit->id]) ? $muaDataArr['term_weight'][$recruit->id] : 0) +  (isset($allInstrTotal[$recruit->id]) ? $allInstrTotal[$recruit->id]  : 0);
                //converting number to string for rsort
                $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] = (string)   $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id];
            }
        }

        $bnComdData = ObservationMarking::where([
                                                    ['batch_id', '=', $request->batch_id],
                                                    ['center_id', '=', 1],
                                                    ['term_id', '=', $termId]
                                                ])->select('recruit_id', 'bn_comd_weight', 'bn_comd_total_weight')->get();


        $bnComdDataArr = [];

        if (!empty($bnComdData)) {
            foreach ($bnComdData as $item) {
                $bnComdDataArr['term_weight'][$item->recruit_id] = $item->bn_comd_weight;
                $bnComdDataArr['total_weight'][$item->recruit_id] = $item->bn_comd_total_weight;
            }
        }
        $dyComdtData = ObservationMarking::where([
            ['batch_id', '=', $request->batch_id],
            ['center_id', '=', 1],
            ['term_id', '=', $termId]
        ])->select('recruit_id', 'dy_comdt_weight', 'dy_comdt_total_weight')->get();


        $dyComdtDataArr = [];

        if (!empty($dyComdtData)) {
            foreach ($dyComdtData as $item) {
                $dyComdtDataArr['term_weight'][$item->recruit_id] = $item->dy_comdt_weight;
                $dyComdtDataArr['total_weight'][$item->recruit_id] = $item->dy_comdt_total_weight;
            }
        }
        $comtData = ObservationMarking::where([
            ['batch_id', '=', $request->batch_id],
            ['center_id', '=', 1],
            ['term_id', '=', $termId]
        ])->select('recruit_id', 'comdt_weight', 'comdt_total_weight')->get();


        $comdtDataArr = [];

        if (!empty($comtData)) {
            foreach ($comtData as $item) {
                $comdtDataArr['term_weight'][$item->recruit_id] = $item->comdt_weight;
                $comdtDataArr['total_weight'][$item->recruit_id] = $item->comdt_total_weight;
            }
        }

        $bonusPenaltyMarkingType = BonusPenaltyConfiguration::where('status', 1)->pluck('id')->first();


        if ($bonusPenaltyMarkingType == 2) {

            //get bonus mark from all recruit bonus management

            $firstInTestMks = FirstInAnyTest::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(achieved_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                }); //get recruit id as key and total achieved weight as values by using transform


            $bestPlayerInCompetitionMks =  BestPlayerInCompetitionBonus::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(achieved_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform 

            $participationInCompetitionMks =  ParticipationInCompetition::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(achieved_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            $bestInCulturalCompetitionMks =  BestInCulturalOrReligiousCompetition::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(achieved_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           

            $outdoorExerciseBonusMks =  OutdoorExerciseAndOthersBonus::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(achieved_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            //end of getting all bonus mark from bonus management


            $totalBonusWeightData = [];

            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {

                    //calculating recruit's total bonus weight
                    $totalBonusWeightData[$recruit->id] = (isset($firstInTestMks[$recruit->id]) ? $firstInTestMks[$recruit->id] : 0)
                        + (isset($bestPlayerInCompetitionMks[$recruit->id]) ? $bestPlayerInCompetitionMks[$recruit->id] : 0)
                        + (isset($participationInCompetitionMks[$recruit->id]) ? $participationInCompetitionMks[$recruit->id] : 0)
                        + (isset($bestInCulturalCompetitionMks[$recruit->id]) ? $bestInCulturalCompetitionMks[$recruit->id] : 0)
                        + (isset($outdoorExerciseBonusMks[$recruit->id]) ? $outdoorExerciseBonusMks[$recruit->id] : 0);
                }
            }


            //gel recruit all penalty marks from all penalty management & parade state
            $imprisonmentPenaltyMks = Imprisonment::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(total_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            $characterWarningPenaltyMks = CharacterWarning::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            $extraDrillPenaltyMks = ExtraDrill::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(per_day_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            $absentPenaltyMks = AbsentRecord::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select(DB::raw('sum(total_weight) as total_weight ,rect_id'))
                ->groupBy('rect_id')
                ->get()
                ->keyBY('rect_id')->transform(function ($item) {
                    return $item->total_weight;
                });    //get recruit id as key and total achieved weight as values by using transform                                           


            $totalPenaltyWeightData = [];

            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    //calculating recruit's total penalty weight
                    $totalPenaltyWeightData[$recruit->id] = (isset($absentPenaltyMks[$recruit->id]) ? $absentPenaltyMks[$recruit->id] : 0) +
                        (isset($extraDrillPenaltyMks[$recruit->id]) ? $extraDrillPenaltyMks[$recruit->id] : 0) +
                        (isset($characterWarningPenaltyMks[$recruit->id]) ? $characterWarningPenaltyMks[$recruit->id] : 0) +
                        (isset($imprisonmentPenaltyMks[$recruit->id]) ? $imprisonmentPenaltyMks[$recruit->id] : 0);
                }
            }

            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $independentBonusPenaltyWtData[$recruit->id]['bonus'] =  isset($totalBonusWeightData[$recruit->id]) ?  $totalBonusWeightData[$recruit->id] : 0.00;
                    $independentBonusPenaltyWtData[$recruit->id]['penalty'] =  isset($totalPenaltyWeightData[$recruit->id]) ?   $totalPenaltyWeightData[$recruit->id] : 0.00;
                    $independentBonusPenaltyWtData[$recruit->id]['addlWt'] =  (isset($totalBonusWeightData[$recruit->id]) ?   $totalBonusWeightData[$recruit->id] : 0.00) - (isset($totalPenaltyWeightData[$recruit->id]) ?   $totalPenaltyWeightData[$recruit->id] : 0.00);
                }
            }
        }

        $prevDataArr = BonusPenaltyMks::where([
            ['batch_id', '=', $request->batch_id],
            ['center_id', '=', 1],
            ['term_id', '=', $termId]
        ])->select('recruit_id', 'achieved_weight', 'bonus_weight', 'penalty_weight', 'additional_weight', 'total_weight')->get();

        $previousDataArr = [];

        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $previousDataArr['achieved_weight'][$item->recruit_id] = $item->achieved_weight;
                $previousDataArr['bonus_weight'][$item->recruit_id] = $item->bonus_weight;
                $previousDataArr['penalty_weight'][$item->recruit_id] = $item->penalty_weight;
                $previousDataArr['additional_weight'][$item->recruit_id] = $item->additional_weight;
                $previousDataArr['total_weight'][$item->recruit_id] = $item->total_weight;
            }
        }

        //get position
        $positionData = [];
        $positionArr = [];
        $i = 0;
        if (!empty($previousDataArr['total_weight'])) {
            foreach ($previousDataArr['total_weight'] as $TotalWt) {
                if (!empty($TotalWt)) {
                    $positionData[] = $TotalWt;
                }
            }
        }


        if (empty($positionData)) {
            if (!empty($comdtDataArr['total_weight'])) {
                foreach ($comdtDataArr['total_weight'] as $TotalWt) {
                    if (!empty($TotalWt)) {
                        $positionData[] = $TotalWt;
                    }
                }
            }
        }

        if (empty($positionData)) {
            if (!empty($dyComdtDataArr['total_weight'])) {
                foreach ($dyComdtDataArr['total_weight'] as $TotalWt) {
                    if (!empty($TotalWt)) {
                        $positionData[] = $TotalWt;
                    }
                }
            }
        }

        if (empty($positionData)) {
            if (!empty($bnComdDataArr['total_weight'])) {
                foreach ($bnComdDataArr['total_weight'] as $TotalWt) {
                    if (!empty($TotalWt)) {
                        $positionData[] = $TotalWt;
                    }
                }
            }
        }

        if (empty($positionData)) {
            if (!empty($characterAssmtAchievedWtArr['total_achieved_weight'])) {
                foreach ($characterAssmtAchievedWtArr['total_achieved_weight'] as $TotalWt) {
                    if (!empty($TotalWt)) {
                        $positionData[] = $TotalWt;
                    }
                }
            }
        }

        if (empty($positionData)) {
            if (!empty($totalMark)) {
                foreach ($totalMark as $item) {
                    $positionData[] = !empty($item['event_total_weight']) ? (float)($item['event_total_weight']) : Helper::numberformat(0);
                }
            }
        }

        if (!empty($positionData)) {
            rsort($positionData);
            foreach ($positionData as $dyComdtTotalWt) {
                if (!array_key_exists($dyComdtTotalWt, $positionArr)) {
                    ++$i;
                }
                $positionArr[$dyComdtTotalWt] = $i;
            }
        }

        $modifyPositionArr = ModifyRctPosition::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)->pluck('actual_position', 'rect_id')->toArray();

        $modifyLockInfo = ModifyRctPositionLock::leftjoin('users', 'users.id', '=', 'rct_modify_position_lock.locked_by')
            ->join('rank', 'rank.id', '=', 'users.rank_id')
            ->where([
                ['rct_modify_position_lock.batch_id', $request->batch_id],
                ['rct_modify_position_lock.term_id', $termId]
            ])->select('rct_modify_position_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
            ->first();
        $bonusPenaltyLockInfo = BonusPenaltyMksLock::where('batch_id', $request->batch_id)->where('center_id', 1)->where('term_id', $termId)->first();
        //end position
        //get lock info

        if (!empty($companyList)) {
            $viewCompany = view('modifyRctPosition.showCompany', compact('companyList'))->render();
        }

        if (!empty($platoonLArr)) {
            $viewPlatoon = view('modifyRctPosition.showPlatoon', compact('platoonLArr'))->render();
        }


        $html = view('modifyRctPosition.showRecruit', compact(
            'recruitArr',
            'eventMksWtArr',
            'companyList',
            'platoonLArr',
            'platoonList',
            'tradeList',
            'eventList',
            'headerMksWtTotalArr',
            'markData',
            'totalMark',
            'request',
            'mutualAssessmentInfo',
            'muaDataArr',
            'allInstrMksArr',
            'allInstrTotal',
            'characterAssmtAchievedWtArr',
            'observationInfo',
            'pendingStatusArr',
            'previousDataArr',
            'positionArr',
            'termArr',
            'instructorArr',
            'instructorAssessmentInfo',
            'instructorTotalWt',
            'bnComdObservationInfo',
            'bnComdDataArr',
            'dyComdtObservationInfo',
            'dyComdtDataArr',
            'comdtObservationInfo',
            'comdtDataArr',
            'independentBonusPenaltyWtData',
            'modifyPositionArr',
            'modifyLockInfo',
            'bonusPenaltyLockInfo'

        ))->render();
        return response()->json(['html' => $html, 'viewCompany' => $viewCompany, 'viewPlatoon' => $viewPlatoon, 'errorMsg' => $errorMsg]);
    }

    public function forwrdedStatus(Request $request)
    {
        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);
        $html = view('comdtObservationMks.showForwrdStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }


    private function getForwrdedStatus($batchId = null, $termId = null, $platoonId = null)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where([
                ['term_to_batch.term_id', $termId],
                ['term_to_batch.batch_id', $batchId],
                ['term_to_batch.center_id', 1]
            ])->first();

        // start get all assigned cell

        $cellArr = CellToSubject::join('training_cell', 'training_cell.id', 'cell_to_subject.cell_id')
            ->where('cell_to_subject.batch_id', $batchId)
            ->select('training_cell.name', 'training_cell.id')
            ->orderBy('training_cell.id')->get();

        //start get total cell wise event (term_to_event table,cell_to_subject table)
        $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
            ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
            ->join('cell_to_subject', 'cell_to_subject.subject_id', 'event_wt_distr.subject_id')
            ->where('term_to_event.batch_id', $batchId);

        if (!empty($termId)) {
            $totalEvent = $totalEvent->where('term_to_event.term_id', $termId);
        }

        //Grouping by cell id and count event id
        $totalEvent = $totalEvent->where('term_to_event.center_id', 1)
            ->select('cell_to_subject.cell_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
            ->groupBy('cell_to_subject.cell_id')->get();

        $totalCellWiseEventArr = [];

        //making cell wise total event array
        foreach ($totalEvent as $value) {
            $totalCellWiseEventArr[$value->cell_id] = $value->total_event;
        }

        //get locked event data (event_marking_lock table)
        $totalLockedEventArr = EventMarkingLock::where('event_marking_lock.batch_id', $batchId)
            ->where('event_marking_lock.center_id', 1);
        if (!empty($termId)) {
            $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.term_id', $termId);
        }

        $totalLockedEventArr = $totalLockedEventArr->where('event_marking_lock.status', '1')
            ->select(
                DB::raw('count(event_marking_lock.id) as total_locked_event'),
                'event_marking_lock.cell_id'
            )
            ->groupBy('event_marking_lock.cell_id')
            ->get();
        $lockedEventArr = [];
        if (!empty($totalLockedEventArr)) {
            foreach ($totalLockedEventArr as $item) {
                $lockedEventArr[$item->cell_id] = $item->total_locked_event;
            }
        }

        // number of particular
        $totalEventPartArr = TermToParticular::join('event', 'event.id', 'term_to_particular.event_id')
            ->where('term_to_particular.batch_id', $batchId)
            ->where('event.trade', '0');
        if (!empty($termId)) {
            $totalEventPartArr = $totalEventPartArr->where('term_to_particular.term_id', $termId);
        }
        $totalEventPartArr = $totalEventPartArr->where('term_to_particular.center_id', 1)
            ->select(DB::raw('count(term_to_particular.id) as total_particular'), 'term_to_particular.event_id as event_id')
            ->groupBy('term_to_particular.event_id')
            ->pluck('total_particular', 'event_id')->toArray();


        $eventInfo = Event::where('event.trade', '1')->first();

        $rectList = RecruitToPlatoon::where('recruit_to_platoon.batch_id', $batchId)
            ->join("recruit_to_trade", function ($join) {
                $join->on("recruit_to_trade.batch_id", "=", "recruit_to_platoon.batch_id")
                    ->on("recruit_to_trade.center_id", "=", "recruit_to_platoon.center_id")
                    ->on("recruit_to_trade.recruit_id", "=", "recruit_to_platoon.recruit_id");
            })
            ->join("particular_wt_distr", function ($join) {
                $join->on("particular_wt_distr.batch_id", "=", "recruit_to_trade.batch_id")
                    ->on("particular_wt_distr.center_id", "=", "recruit_to_trade.center_id")
                    ->on("particular_wt_distr.trade_id", "=", "recruit_to_trade.trade_id");
            });
        if (!empty($termId)) {
            $rectList = $rectList->where('recruit_to_platoon.term_id', $termId);
        }
        // if (!empty($platoonId)) {
        //     $rectList = $rectList->where('recruit_to_platoon.platoon_id', $platoonId);
        // }
        $rectList = $rectList->where('recruit_to_platoon.center_id', 1);

        $rectList = $rectList->get(['particular_wt_distr.particular_id', 'recruit_to_platoon.platoon_id']);

        $recData = [];
        foreach ($rectList as $rect) {
            $recData[$rect->platoon_id][$rect->particular_id] = $rect->particular_id;
        }

        $totalTradeParticularArr = [];
        if (!empty($eventInfo)) {
            foreach ($recData as $pId => $rec) {
                $totalTradeParticularArr[$pId][$eventInfo->id] = count($rec);
            }
        }

        //get number of locked particular
        $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId)
            ->where('particular_marking_lock.center_id', 1);
        if (!empty($termId)) {
            $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.term_id', $termId);
        }
        // if (!empty($platoonId)) {
        //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.platoon_id', $platoonId);
        // }
        $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.status', '1')
            ->select(
                DB::raw('count(particular_marking_lock.id) as total_locked_particular'),
                'particular_marking_lock.cell_id',
                'particular_marking_lock.event_id'
            )
            ->groupBy('particular_marking_lock.cell_id')
            ->groupBy('particular_marking_lock.event_id')
            ->get();

        $lockedPartList = $cellWiseArr = $lockPartEventArr = [];
        foreach ($totalLockedParticular as $item) {
            $cellWiseArr[$item->cell_id][$item->event_id] = $item->total_locked_particular;
        }

        foreach ($cellWiseArr as $cellId => $data) {
            $i = 1;
            foreach ($data as $eventId => $item) {
                if (!empty($totalEventPartArr[$eventId])) {
                    if ($totalEventPartArr[$eventId] == $item) {
                        $lockPartEventArr[$cellId] = $i++;
                    }
                }
            }
        }

        //join two array

        $myArray = [$lockedEventArr, $lockPartEventArr];

        $totalLockedEventList = [];
        foreach ($myArray as $k => $subArray) {
            foreach ($subArray as $id => $value) {
                $totalLockedEventList[$id] = !empty($totalLockedEventList[$id]) ? $totalLockedEventList[$id] : 0;
                $totalLockedEventList[$id] += $value;
            }
        }

        //make final array
        $targetArr = [];
        $pending = '';
        if (!empty($cellArr)) {
            foreach ($cellArr as $cell) {
                $targetArr[$cell->id]['cell'] = $cell->name;
                $targetArr[$cell->id]['total_event'] = !empty($totalCellWiseEventArr[$cell->id]) ? $totalCellWiseEventArr[$cell->id] : 0;
                $targetArr[$cell->id]['forwarded_event'] = isset($totalLockedEventList[$cell->id]) ? $totalLockedEventList[$cell->id] : 0;
                $targetArr[$cell->id]['pending_event'] = $targetArr[$cell->id]['total_event'] - $targetArr[$cell->id]['forwarded_event'];

                //get total platoon pending status
                $pending = !empty($pending) ? $pending : 0;
                $pending += $targetArr[$cell->id]['pending_event'];
            }
        }

        $finalArr = [];
        return $finalArr = [
            'targetArr' => $targetArr, 'pending' => $pending, 'activeTrainingYearInfo' => $activeTrainingYearInfo, 'batchInfo' => $batchInfo, 'termInfo' => $termInfo
        ];
    }

    public function save(Request $request)
    {
        $termId =  $request->term_id;
        $recruitArr = $request->recruit_id;
        $systemPositionArr = $request->rct_system_position ?? [];
        $AcualPositionArr = $request->rct_position ?? [];
        $chestNoArr = $request->chest_number;

        if (isset($request->submit_to_bn_cmd)) {
            $rules = $messages = [];
            foreach ($recruitArr as $recruitId) {
                if (empty($AcualPositionArr[$recruitId])) {
                    $rules['rct_position.' . $recruitId] = 'required|numeric|not_in:0';
                    $messages['rct_position.' . $recruitId . '.required'] = 'Chest No ' . $chestNoArr[$recruitId] . ' ' . __("label.RCT_POSITION_NOT_PUT");
                    $messages['rct_position.' . $recruitId . '.numeric'] = 'Chest No ' . $chestNoArr[$recruitId] . ' must be numeric.';
                    $messages['rct_position.' . $recruitId . '.not_in'] = 'Chest No ' . $chestNoArr[$recruitId] . ' can not be zero.';
                }
            }
            $validator = Validator::make($request->all(), $rules, $messages);

            // Check for duplicate positions manually and add a custom validation failure
            $validator->after(function ($validator) use ($AcualPositionArr, $chestNoArr) {
                $positionCounts = array_count_values(array_filter($AcualPositionArr));
                $duplicates = array_filter($positionCounts, function ($count) {
                    return $count > 1;
                });

                if (!empty($duplicates)) {
                    $duplicateDetails = [];
                    foreach ($duplicates as $position => $count) {
                        $recruitsWithDuplicate = array_keys($AcualPositionArr, $position);
                        $chestNumbers = array_map(function ($recruitId) use ($chestNoArr) {
                            return $chestNoArr[$recruitId];
                        }, $recruitsWithDuplicate);

                        $duplicateDetails[] = "Position $position is duplicated for Chest Numbers: " . implode(' , ', $chestNumbers);
                    }
                    $validator->errors()->add('rct_position', implode('<br> * ', $duplicateDetails));
                }
            });

            if ($validator->fails()) {
                return response()->json(['success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()], 400);
            }
        }


        // DB::beginTransaction();
        try {
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruitId) {

                    ModifyRctPosition::updateOrInsert(
                        ['batch_id' => $request->batch_id, 'term_id' => $termId, 'rect_id' => $recruitId],
                        ['actual_position' => $AcualPositionArr[$recruitId], 'system_position' => $systemPositionArr[$recruitId], 'updated_at' => now(), 'updated_by' => Auth::user()->id]
                    );
                }
            }

            if (isset($request->submit_to_bn_cmd)) {
                $RctPositionLock = new ModifyRctPositionLock;
                $RctPositionLock->batch_id = $request->batch_id;
                $RctPositionLock->term_id = $termId;
                $RctPositionLock->status = '1';
                $RctPositionLock->locked_at = now();
                $RctPositionLock->locked_by = Auth::user()->id;
                $RctPositionLock->save();
                return Response::json(['success' => true, 'message' => __('label.RCT_POSITION_HAS_BEEN_LOCKED')], 200);
            } elseif ($request->save_as_draft == 1) {
                return Response::json(['success' => true, 'message' => __('label.RCT_POSITION_DRAFT_SUCCESSFULLY')], 200);
            } else {
                return Response::json(array('success' => false, 'message' => __('label.RCT_POSITION_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
            // show internal error for getMessage();
            print_r($e->getMessage());
            echo '<pre>';
            exit;

            return Response::json(array('success' => false, 'message' => __('label_.SOMETHING_WENT_WRONG')), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
    }


    public function unlockRequest(Request $request)
    {
        if (!empty($request->lock_id)) {
            $target = ModifyRctPositionLock::find($request->lock_id);
        }

        if (empty($target)) {
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => __('label.INVALID_DATA_ID')), 401);
        }

        // validation
        if (empty($request->unlock_message)) {
            $rules = [];
            $rules['unlock_message'] = 'required';

            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => __('label.UNLOCK_MESSAGE_NOT_PUT')), 400);
            }
        }

        $target->status = '2';
        $target->locked_by = Auth::user()->id;
        $target->locked_at = date('Y-m-d H:i:s');
        $target->unlock_message = $request->unlock_message;

        if ($target->save()) {
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_ACTING_AUTHORITY')], 200);
        }
    }

    public function bonusPenaltyDetails(Request $request)
    {
        $termId = $request->term_id;

        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->platoon_id);

        $recruitInfo = Recruit::find($request->rect_id);


        //get bonus mark from all recruit bonus management

        $firstInTestMks = FirstInAnyTest::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('achieved_weight')->sum();

        $bestPlayerInCompetitionMks =  BestPlayerInCompetitionBonus::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('achieved_weight')->sum();

        $participationInCompetitionMks =  ParticipationInCompetition::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('achieved_weight')->sum();

        $bestInCulturalCompetitionMks =  BestInCulturalOrReligiousCompetition::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('achieved_weight')->sum();

        $outdoorExerciseBonusMks =  OutdoorExerciseAndOthersBonus::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('achieved_weight')->sum();

        //end of getting all bonus mark from bonus management


        //calculating recruit's total bonus weight
        $totalBonusWeightData = (isset($firstInTestMks) ? $firstInTestMks : 0)
            + (isset($bestPlayerInCompetitionMks) ? $bestPlayerInCompetitionMks : 0)
            + (isset($participationInCompetitionMks) ? $participationInCompetitionMks : 0)
            + (isset($bestInCulturalCompetitionMks) ? $bestInCulturalCompetitionMks : 0)
            + (isset($outdoorExerciseBonusMks) ? $outdoorExerciseBonusMks : 0);


        //gel recruit all penalty marks from all penalty management & parade state
        $imprisonmentPenaltyMks = Imprisonment::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('total_weight')->sum();

        $characterWarningPenaltyMks = CharacterWarning::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('weight')->sum();

        $extraDrillPenaltyMks = ExtraDrill::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('per_day_weight')->sum();

        $absentPenaltyMks = AbsentRecord::where('batch_id', $request->batch_id)
            ->where('term_id', $termId)
            ->where('rect_id', $request->rect_id)
            ->pluck('total_weight')->sum();


        //calculating recruit's total penalty weight
        $totalPenaltyWeightData = (isset($absentPenaltyMks) ? $absentPenaltyMks : 0)
            + (isset($extraDrillPenaltyMks) ? $extraDrillPenaltyMks : 0)
            + (isset($characterWarningPenaltyMks) ? $characterWarningPenaltyMks : 0)
            + (isset($imprisonmentPenaltyMks) ? $imprisonmentPenaltyMks : 0);

        //calculating total additional weight
        $totalAdditionalWeightData =  (isset($totalBonusWeightData) ?   $totalBonusWeightData : 0.00) - (isset($totalPenaltyWeightData) ?   $totalPenaltyWeightData : 0.00);

        $html = view(
            'modifyRctPosition.showBonusPenaltyDetails',
            compact(
                'finalArr',
                'recruitInfo',
                'firstInTestMks',
                'bestPlayerInCompetitionMks',
                'participationInCompetitionMks',
                'bestInCulturalCompetitionMks',
                'outdoorExerciseBonusMks',
                'imprisonmentPenaltyMks',
                'characterWarningPenaltyMks',
                'extraDrillPenaltyMks',
                'absentPenaltyMks',
                'totalPenaltyWeightData',
                'totalBonusWeightData',
                'totalAdditionalWeightData',
            )
        )->render();
        return response()->json(['html' => $html]);
    }
}
