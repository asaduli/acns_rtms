<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BranchToSubject;
use App\Models\Battery;
use App\Models\BatteryInstObservationMarkingLock;
use App\Models\BatteryToSquad;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\Event;
use App\Models\EventMarkingLock;
use App\Models\EventWtDistr;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\MutualAssmtWtDistr;
use App\Models\ObservationMarking;
use App\Models\ObservationWtDistr;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use App\Models\Squad;
use App\Models\SquadInstObservationMarkingLock;
use App\Models\SquadToBatch;
use App\Models\RecruitBatch;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class BnComdObservationMksController extends Controller
{
    //

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchList = $squadList  = [];
        $msg = '';
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.OIC_DONATION_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchInfo = RecruitBatch::where('training_year_id', $activeTrainingYearInfo->id)
                                ->where('status', '1')->first();
        if (!empty($batchInfo)) {
             //get batteryList
             $batteryList=$this->getBattery($batchInfo->id);
            //get fixed batch wise squad list
            $squadList = $this->getSquad($batchInfo->id);
            $termInfo = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $batchInfo->id)
                ->where('term_to_batch.active', '1')
                ->select('term.name', 'term.id')->first();
        } else {
            $msg = __('label.NO_RECRUIT_BATCH_FOUND');
        }
        return view('bnComdObservationMks.index')->with(compact('activeTrainingYearInfo', 'batchInfo', 'termInfo', 'batchList', 'msg', 'squadList','batteryList'));
    }
    private function getSquad($batchId = null)
    {
        $squadArr = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                    ->where('squad_to_batch.center_id', 1)
                                    ->where('squad_to_batch.batch_id', $batchId)
                                    ->where('squad.status', '1')
                                    ->get()->toArray();
        if (!empty($squadArr)) {
            foreach ($squadArr as $squad) {
                $squadList[$squad['id']] = $squad['name'];
            }
            $squadList = ['0' => __('label.ALL_SQUAD')] + $squadList;
            return $squadList;
        }
    }

    public function getBattery($batchId = null)
     {
        $batteryList = [];

        if ($batchId != null) {
            $batteryList = ['0' => __('label.ALL_BATTERY')] + BatteryToSquad::join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->where('battery_to_squad.batch_id', $batchId)
                ->where('battery_to_squad.center_id', 1)
                ->pluck('battery.name', 'battery.id')->toArray();
        }
        return $batteryList;

        }

    public function getRecruit(Request $request)
    {
        $termId = $request->term_id;
        $batchId = $request->batch_id;
        $html = $errorMsg = '';
        $recruitArr = [];
        $totalMark = [];
        $squadCountList = RecruitToSquad::join('squad','recruit_to_squad.squad_id','squad.id')
                                            ->where('recruit_to_squad.center_id', 1)
                                            ->where('recruit_to_squad.batch_id', $batchId)
                                            ->where('squad.status', '1')
                                            ->distinct()->get('squad.id')->toArray();

        $squadList = Squad::pluck('name', 'id')->toArray();

        $batteryList =  Battery::pluck('name','id')->toArray();

        $eventList = Event::pluck('name', 'id')->toArray();

        $termArr = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
            ->where('term_to_batch.batch_id', $batchId)
            ->select('term.name', 'term.id')->get();

        $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

         //get instructor array based on configuration no of instructor
        $instructorArr = InstructorParameters::join('instructor_parameter_configuration','instructor_parameter_configuration.instr_parameter_id','instructor_parameters.id')->pluck('instructor_parameters.name', 'instructor_parameters.id')->toArray();

        $activeTermermInfo = TermToBatch::where('term_to_batch.center_id', 1)
                                ->where('term_to_batch.batch_id', $batchId)
                                ->where('term_to_batch.active', '1')
                                ->select('term_to_batch.term_id')->first();
                            //if no active term, get an message
        if (empty($activeTermermInfo)) {
            $errorMsg = __('label.THERE_IS_NO_ACTIVE_TARM');
        } else {
              //get recruit data
              $recruitArr = RecruitToSquad::join('battery_to_squad','battery_to_squad.squad_id','recruit_to_squad.squad_id')
                                            ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                            ->where('recruit_to_squad.batch_id', $batchId)
                                            ->where('recruit_to_squad.center_id', 1)
                                            ->where('recruit.drop_status', '0')
                                            ->where('recruit_to_squad.term_id', $activeTermermInfo->term_id)
                                            ->distinct('recruit_to_squad.recruit_id')
                                            ->when($request->battery_id,function($collection,$batteryId){
                                                $collection->where('battery_to_squad.battery_id',$batteryId);
                                            })
                                            ->when($request->squad_id,function($collection,$squadId){
                                            $collection->where('recruit_to_squad.squad_id', $squadId);
                                            })
                                            ->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id')
                                            ->orderBy('recruit_to_squad.squad_id', 'asc')
                                            ->orderBy('recruit.army_no', 'asc')
                                            ->get();
             }


        //get event and particular mark / wt
        $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                ->join('term_to_event','term_to_event.event_id','event.id')
                                ->where('term_to_event.batch_id', $batchId)
                                ->where('event_wt_distr.batch_id', $batchId)
                                ->where('term_to_event.term_id',$termId)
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
        $particularArr = ParticularWtDistr::join('term_to_particular','term_to_particular.particular_id','particular_wt_distr.particular_id')
                                            ->where('term_to_particular.batch_id', $batchId)
                                            ->where('particular_wt_distr.batch_id', $batchId)
                                            ->where('term_to_particular.term_id',$termId)
                                            ->where('particular_wt_distr.center_id', 1)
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
                $eventMksWtArr[$eventId]['weight'] = !empty($particularData[$eventId]['weight']) ? $particularData[$eventId]['weight'] :$item['weight'];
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
        $markArr = Marking::where('batch_id', $batchId)
        ->where('center_id', 1)
     ->where('term_id',$termId)
     ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id') ->get();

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


        $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $batchId);

        if ($termId == "1") {
            $mutualAssessmentInfo = $mutualAssessmentInfo->select('term1_weight  AS weight')->first();
        } else if ($termId == "2") {
            $mutualAssessmentInfo = $mutualAssessmentInfo->select('term2_weight AS weight')->first();
        }

        //get instructor observation wt
        $instructorAssessmentInfo = InstructorWtDistr::join('instructor_parameter_configuration',function($join) Use ($batchId) {
                                                        $join->on('instructor_parameter_configuration.instr_parameter_id','instructor_wt_distr.instructor_id')
                                                        ->where('instructor_parameter_configuration.batch_id', $batchId);
                                                       })->where('instructor_wt_distr.batch_id', $batchId);

        if ($termId == "1") {
            $instructorAssessmentInfo = $instructorAssessmentInfo->pluck('term1_weight  AS weight','instructor_id');
        } else if ($termId == "2") {
            $instructorAssessmentInfo = $instructorAssessmentInfo->pluck( 'term2_weight AS weight','instructor_id');
        }



        $instructorTotalWt = 0;

        foreach ($instructorAssessmentInfo as $weight) {
            $instructorTotalWt += $weight;
        }

        //get observation mark and wt
        $observationInfo = ObservationWtDistr::where('batch_id', $batchId)->first();

        $bnComdObservationInfo =  ObservationWtDistr::where('batch_id', $batchId);

        if ($termId == "1") {
            $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term1_weight As bn_comd_weight')->first();
        } else if ($termId == "2") {
            $bnComdObservationInfo = $bnComdObservationInfo->select('bn_comd_term2_weight As bn_comd_weight')->first();
        }

        $pendingStatusArr = $this->getForwrdedStatus($batchId, $request->term_id, $request->squad_id);
        //        echo '<pre>';
        //        print_r($pendingStatusArr);exit;
        // get previous data
        $muaArr = MutualAssessment::where('batch_id', $batchId)
            ->where('center_id', 1)
            ->where('term_id',$termId)
            ->select('weight','total_weight','recruit_id')->get();


        $muaDataArr = [];

        if (!empty($muaArr)) {
            foreach ($muaArr as $item) {
                $muaDataArr['term_weight'][$item->recruit_id] = $item->weight;
                $muaDataArr['total_weight'][$item->recruit_id] = $item->total_weight;
            }
        }

        /*
        Get All Instr marking data
        */
        //get active battery instr parameter id list
        $activeCoyInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',1)->pluck('instr_parameter_id');

             //get battery instr mks data

        $batteryInstrWt=[];

        //get Battery Instr Mrk using Dynamic Model Name By Helper
        //this helper take instructor Parameter Id As argument and return Instructor Marking Model name
            foreach($activeCoyInstrArr As $roleId){
            $batteryInstrWt[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
            ->where('center_id', 1)->where('term_id',$termId)->get()->KeyBy('recruit_id');

            }


          //get Active Squad Instructor id list

          $activeSquadInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',2)->pluck('instr_parameter_id');


          //get Squad Instr mark using dynamic model name
          $squadInstrWt=[];
          foreach($activeSquadInstrArr As $roleId){
            $squadInstrWt[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
            ->where('center_id', 1)->where('term_id',$termId)->get()->KeyBy('recruit_id');

          }

        $allInstrMksArr = [];
        foreach($recruitArr as $recruit){

           $allInstrMksArr['total_instr_weight'][$recruit->id] = 0;
           foreach($batteryInstrWt As $roleId=>$data){
               $allInstrMksArr[$roleId] [$recruit->id] = isset($data[$recruit->id]) ? $data[$recruit->id]->weight :0;
               $allInstrMksArr['total_instr_weight'][$recruit->id] += $allInstrMksArr[$roleId] [$recruit->id];
            }
            foreach($squadInstrWt As $roleId=>$data){
               $allInstrMksArr[$roleId] [$recruit->id] = isset($data[$recruit->id]) ? $data[$recruit->id]->weight :0;
               $allInstrMksArr['total_instr_weight'][$recruit->id] += $allInstrMksArr[$roleId] [$recruit->id];
            }

        }


        $characterAssmtAchievedWtArr =[];

            if( !empty( $muaDataArr) || !empty($allInstrMksArr)){
                foreach ($recruitArr as $recruit) {
                    $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] = (isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : 0)
                                                                     + (isset( $muaDataArr['term_weight'][$recruit->id]) ? $muaDataArr['term_weight'][$recruit->id] : 0)
                                                                     +  (isset(  $allInstrMksArr['total_instr_weight'][$recruit->id] ) ? $allInstrMksArr['total_instr_weight'][$recruit->id]  : 0)  ;
                   //converting number to string for rsort
                    $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] = (string)   $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id];
                }

            }


        $prevDataArr = ObservationMarking::where('batch_id', $request->batch_id)
                                        ->where('center_id', 1)
                                        ->where('term_id', $termId)
                                        ->select('recruit_id', 'bn_comd_weight', 'bn_comd_total_weight')->get();


        $previousDataArr = [];

        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $previousDataArr['term_weight'][$item->recruit_id] = $item->bn_comd_weight;
                $previousDataArr['total_weight'][$item->recruit_id] = $item->bn_comd_total_weight;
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
            if (!empty(  $characterAssmtAchievedWtArr['total_achieved_weight'])) {
                foreach (  $characterAssmtAchievedWtArr['total_achieved_weight'] as $TotalWt) {
                    if (!empty($TotalWt)) {
                        $positionData[] =$TotalWt;
                    }
                }
            }
        }
             if(empty($positionData)){
            if (!empty($totalMark)) {
                foreach ($totalMark as $item) {
                    $positionData[] = !empty($item['event_total_weight']) ?  (float)$item['event_total_weight'] : Helper::numberformat(0);
                }
            }

        }

        if (!empty($positionData)) {
            rsort($positionData);
            foreach ($positionData as $bnComdTotalWt) {
                if (!array_key_exists($bnComdTotalWt, $positionArr)) {
                    ++$i;
                }
                $positionArr[$bnComdTotalWt] = $i;
            }
        }


        //end position
        //get lock info



        $lockInfo = '';
        $lockInfo = BnComdObservationMarkingLock::leftJoin('users', 'users.id', '=', 'bn_comd_observation_marking_lock.locked_by')
                                                    ->join('rank', 'rank.id', '=', 'users.rank_id')
                                                    ->where('bn_comd_observation_marking_lock.batch_id', $request->batch_id)
                                                    ->where('bn_comd_observation_marking_lock.center_id', 1)
                                                    ->where('bn_comd_observation_marking_lock.term_id',$termId)
                                                    ->select('bn_comd_observation_marking_lock.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                                                    ->first();

        $mutualAssmtLockInfo = MutualAssessmentMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->where('term_id',$termId)->first();

        // Start: Battery Wise Assmt Lock Info
        $batteryWiseAssmtLockData =BatteryInstObservationMarkingLock::where('batch_id',$request->batch_id)
                                                                ->where('center_id',1)
                                                                ->where('term_id',$termId)
                                                                ->selectRaw('count(battery_id) as number_of_instr,battery_id')
                                                                ->groupBy('battery_id')
                                                                ->get();

        $batteryLockStatus=[];

        $activeCoyParameterCount = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',1)->count();


        foreach($batteryWiseAssmtLockData as $item ){

            //check if all battery instructor status are locked
             if($item->number_of_instr == $activeCoyParameterCount){
                 $batteryLockStatus[$item->battery_id]['status'] ='1';
             }
         }


       $batteryWiseAssmtLockInfo = [];

       //check for all battery lock
       if(!empty( $batteryLockStatus)){
        if(sizeof( $batteryLockStatus) == sizeof($batteryList)){
            $batteryWiseAssmtLockInfo['status']='1';
        }
       }

    //    End: Battery  Wise Assmt Lock Info

     // Start: Squad Wise Assmt Lock Info
     $squadWiseAssmtLockData =SquadInstObservationMarkingLock::where('batch_id',$request->batch_id)
                                ->where('center_id',1)
                                ->where('term_id',$termId)
                                ->selectRaw('count(squad_id) as number_of_instr,squad_id')
                                ->groupBy('squad_id')
                                ->get();
     $squadLockStatus=[];

     $activeSquadParameterCount = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',2)->count();

    foreach($squadWiseAssmtLockData as $item ){
        if($item->number_of_instr == $activeSquadParameterCount){
            $squadLockStatus[$item->squad_id]['status'] ='1';
        }
    }

    $squadWiseAssmtLockInfo = [];


    //check for all squad lock
    if(!empty( $squadLockStatus)){
     if(sizeof( $squadLockStatus) == sizeof($squadCountList)){
         $squadWiseAssmtLockInfo['status']='1';
     }
    }

    $lockStatus = DyComdtObservationMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->where('term_id',$termId)->first();


 //    End: squad  Wise Assmt Lock Info

        $html = view('bnComdObservationMks.showRecruit', compact(
            'recruitArr',
            'eventMksWtArr',
            'squadList',
            'tradeList',
            'eventList',
            'headerMksWtTotalArr',
            'markData',
            'totalMark',
            'request',
            'mutualAssessmentInfo',
            'muaDataArr',
            'allInstrMksArr',
            'observationInfo',
            'pendingStatusArr',
            'previousDataArr',
            'lockInfo',
            'mutualAssmtLockInfo',
            'batteryWiseAssmtLockInfo',
            'squadWiseAssmtLockInfo',
            'characterAssmtAchievedWtArr',
            'positionArr',
            'termArr',
            'instructorArr',
            'instructorAssessmentInfo',
            'instructorTotalWt',
            'bnComdObservationInfo',
            'lockStatus'
        ))->render();
        return response()->json(['html' => $html, 'errorMsg' => $errorMsg]);
    }
    public function forwrdedStatus(Request $request) {
        $finalArr = $this->getForwrdedStatus($request->batch_id, $request->term_id, $request->squad_id);
        $html = view('bnComdObservationMks.showForwrdStatus', compact('finalArr'))->render();
        return response()->json(['html' => $html]);
    }
    private function getForwrdedStatus($batchId = null, $termId = null, $squadId = null)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::find($batchId);
        $termInfo = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.center_id', 1)
            ->where('term_to_batch.term_id', $termId)
            ->where('term_to_batch.batch_id', $batchId)->first();



        // start get all assigned branch

        $branchArr = BranchToSubject::join('branch', 'branch.id', 'branch_to_subject.branch_id')
            ->where('branch_to_subject.batch_id', $batchId)
            ->select('branch.name', 'branch.id')
            ->orderBy('branch.id')->get();

        //start get total branch wise event (term_to_event table,branch_to_subject table)
        $totalEvent = TermToEvent::join('event', 'event.id', 'term_to_event.event_id')
            ->join('event_wt_distr', 'event_wt_distr.event_id', 'event.id')
            ->join('branch_to_subject', 'branch_to_subject.subject_id', 'event_wt_distr.subject_id')
            ->where('term_to_event.batch_id', $batchId);

        if (!empty($termId)) {
            $totalEvent = $totalEvent->where('term_to_event.term_id', $termId);
        }

        //Grouping by branch id and count event id
        $totalEvent = $totalEvent->where('term_to_event.center_id', 1)
            ->select('branch_to_subject.branch_id', DB::raw('count(DISTINCT term_to_event.event_id) as total_event'))
            ->groupBy('branch_to_subject.branch_id')->get();

        $totalCellWiseEventArr = [];

        //making branch wise total event array
        foreach ($totalEvent as $value) {
            $totalCellWiseEventArr[$value->branch_id] = $value->total_event;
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
                'event_marking_lock.branch_id'
            )
            ->groupBy('event_marking_lock.branch_id')
            ->get();
        $lockedEventArr = [];
        if (!empty($totalLockedEventArr)) {
            foreach ($totalLockedEventArr as $item) {
                $lockedEventArr[$item->branch_id] = $item->total_locked_event;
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

        $rectList = RecruitToSquad::where('recruit_to_squad.batch_id', $batchId)
            ->join("recruit_to_trade", function ($join) {
                $join->on("recruit_to_trade.batch_id", "=", "recruit_to_squad.batch_id")
                    ->on("recruit_to_trade.center_id", "=", "recruit_to_squad.center_id")
                    ->on("recruit_to_trade.recruit_id", "=", "recruit_to_squad.recruit_id");
            })
            ->join("particular_wt_distr", function ($join) {
                $join->on("particular_wt_distr.batch_id", "=", "recruit_to_trade.batch_id")
                    ->on("particular_wt_distr.center_id", "=", "recruit_to_trade.center_id")
                    ->on("particular_wt_distr.trade_id", "=", "recruit_to_trade.trade_id");
            });
        if (!empty($termId)) {
            $rectList = $rectList->where('recruit_to_squad.term_id', $termId);
        }
        // if (!empty($squadId)) {
        //     $rectList = $rectList->where('recruit_to_squad.squad_id', $squadId);
        // }
        $rectList = $rectList->where('recruit_to_squad.center_id', 1);

        $rectList = $rectList->get(['particular_wt_distr.particular_id', 'recruit_to_squad.squad_id']);

        $recData = [];
        foreach ($rectList as $rect) {
            $recData[$rect->squad_id][$rect->particular_id] = $rect->particular_id;
        }

        $totalTradeParticularArr = [];
        if (!empty($eventInfo)) {
            foreach ($recData as $pId => $rec) {
                $totalTradeParticularArr[$pId][$eventInfo->id] = count($rec);
            }
        }
        $totalParticularArr = [];



        // foreach ($totalTradeParticularArr as $plId => $totalTradeParticular) {
        //     $totalParticularArr[$plId] = $totalEventPartArr + $totalTradeParticular;
        // }


        //get number of locked particular
        $totalLockedParticular = ParticularMarkingLock::where('particular_marking_lock.batch_id', $batchId)
            ->where('particular_marking_lock.center_id', 1);
        if (!empty($termId)) {
            $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.term_id', $termId);
        }
        // if (!empty($squadId)) {
        //     $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.squad_id', $squadId);
        // }
        $totalLockedParticular = $totalLockedParticular->where('particular_marking_lock.status', '1')
                                                        ->select(
                                                            DB::raw('count(particular_marking_lock.id) as total_locked_particular'),
                                                            'particular_marking_lock.branch_id',
                                                            'particular_marking_lock.event_id'
                                                        )
                                                        ->groupBy('particular_marking_lock.branch_id')
                                                        ->groupBy('particular_marking_lock.event_id')
                                                        ->get();

        $lockedPartList = $branchWiseArr = $lockPartEventArr = [];
        foreach ($totalLockedParticular as $item) {
            $branchWiseArr[$item->branch_id][$item->event_id] = $item->total_locked_particular;
        }

        foreach ($branchWiseArr as $branchId => $data) {
            $i = 1;
            foreach ($data as $eventId => $item) {
                if (!empty($totalEventPartArr[$eventId])) {
                    if ($totalEventPartArr[$eventId] == $item) {
                        $lockPartEventArr[$branchId] = $i++;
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
        if (!empty($branchArr)) {
            foreach ($branchArr as $branch) {
                $targetArr[$branch->id]['branch'] = $branch->name;
                $targetArr[$branch->id]['total_event'] = !empty($totalCellWiseEventArr[$branch->id]) ? $totalCellWiseEventArr[$branch->id] : 0;
                $targetArr[$branch->id]['forwarded_event'] = isset($totalLockedEventList[$branch->id]) ? $totalLockedEventList[$branch->id] : 0;
                $targetArr[$branch->id]['pending_event'] = $targetArr[$branch->id]['total_event'] - $targetArr[$branch->id]['forwarded_event'];

                //get total squad pending status
                $pending = !empty($pending) ? $pending : 0;
                $pending += $targetArr[$branch->id]['pending_event'];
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
        $recruitNoArr = $request->recruit_number;
        $achievedEvenMarkArr = $request->achieved_event_mark;
        $achievedEventWeightArr = $request->achieved_event_wt;
        $achievedCharacterAssmtWeightArr =  $request->achieved_wt;
        $bnComdtObsnWeight = $request->bn_comd_wt;
        $totalWeightArr = $request->total_weight;

        //validation when Bn Comd Observation Mark submit and lock
        if (isset($request->submit_to_oic)) {
            $rules = $messages = [];
            $i = 1;
            foreach ($recruitArr as $recruitId) {
                if (!empty($achievedCharacterAssmtWeightArr[$recruitId])) {
                    $rules['bn_comd_wt.' . $recruitId] = 'required|numeric';
                    $messages['bn_comd_wt.' . $recruitId . '.required'] = 'Temp No ' . $recruitNoArr[$recruitId] . ' ' . __("label.WT_NOT_PUT");
                }
                $i++;
            }
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
        }
        try {
            // DB::beginTransaction();
            $data = [];
            if (!empty($bnComdtObsnWeight)) {
                foreach ($bnComdtObsnWeight as $recruitId => $value) {

                    $data['batch_id'] = $request->batch_id;
                    $data['center_id'] = 1;
                    $data['recruit_id'] = $recruitId;
                    $data['term_id'] = $termId;
                    $data['achieved_weight'] = isset($achievedCharacterAssmtWeightArr[$recruitId]) ? $achievedCharacterAssmtWeightArr[$recruitId] : null;
                    $data['bn_comd_weight'] = isset($bnComdtObsnWeight[$recruitId]) ? $bnComdtObsnWeight[$recruitId] : null;
                    $data['bn_comd_total_weight'] =   $data['achieved_weight'] +  $data['bn_comd_weight'];
                    $data['total_weight'] = isset($totalWeightArr[$recruitId]) ? $totalWeightArr[$recruitId] : null;
                    $data['updated_at'] = date('Y-m-d H:i:s');
                    $data['updated_by'] = Auth::user()->id;
                    $prevData = ObservationMarking::where('batch_id', $request->batch_id)->where('term_id', $termId)->where('recruit_id', $recruitId)->first();
                    if (isset($prevData)) {
                        $update = ObservationMarking::where('batch_id', $request->batch_id)->where('term_id', $termId)->where('recruit_id', $recruitId)->update($data);
                    } else {
                        $insert = ObservationMarking::where('batch_id', $request->batch_id)->where('term_id', $termId)->where('recruit_id', $recruitId)->insert($data);
                    }
                }
            }

            // MutualAssessment::where(['batch_id' => $request->batch_id, 'center_id' => 1])->delete();

            // Insert recruit of that section to give marks later for this batch
            if (!empty($update) || !empty($insert)) {
                if (isset($request->submit_to_oic)) {
                    $bnComdObsnMarkLock = new BnComdObservationMarkingLock;
                    $bnComdObsnMarkLock->batch_id = $request->batch_id;
                    $bnComdObsnMarkLock->center_id = 1;
                    $bnComdObsnMarkLock->term_id = $termId;
                    $bnComdObsnMarkLock->status = '1';
                    $bnComdObsnMarkLock->locked_at = date('Y-m-d H:i:s');
                    $bnComdObsnMarkLock->locked_by = Auth::user()->id;
                    $bnComdObsnMarkLock->save();
                    return Response::json(['success' => true, 'message' => __('label.BN_COMD_OBSERVATION_MARK_HAS_BEEN_LOCKED')], 200);
                } elseif ($request->save_as_draft == 1) {
                    return Response::json(['save_as_draft' => '1', 'success' => true], 200);
                }
            } else {
                return Response::json(array('success' => false, 'message' => __('label.WT_NOT_PUT')), 401);
            }
            // DB::commit();
        } catch (\Exception $e) {
            // DB::rollback();
            // show internal error for getMessage();
            // print_r($e->getMessage());
            //            echo '<pre>';
            //            print_r($e->getMessage());
            //            exit;
            return Response::json(array('success' => false, 'message' => $e->getMessage()), 401);
        }
        // If we reach here, then
        // data is valid and working.
        // Commit the queries!
        // DB::commit();
        // });
        // redirect the page
        // return $result;

    }
    public function unlockRequest(Request $request) {
        if (!empty($request->lock_id)) {
            $target = BnComdObservationMarkingLock::find($request->lock_id);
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
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_DY_COMDT')], 200);
        }
    }
}
