<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;

use App\Models\BonusPenaltyMks;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Models\EventWtDistr;
use App\Models\InstObservationMarking;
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
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class CoyWiseResultReportController extends Controller
{

    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {


        $termId = $request->term_id;

        $batchId = $request->batch_id;

        $trainingYearList =TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend( __('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();
        
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT')); 

        $platoonList = array('0' => __('label.SELECT_PLATOON_OPT'));  
        
        $termList = array('0' => __('label.SELECT_TERM_OPT')) ;


        //get event wise particular List before and after generate report
        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->where('event_wt_distr.event_id', $request->event_id)
            ->select('event.*', 'event_wt_distr.particular')->first();


        //get platoon List before and after generate report

        if ($request->generate == 'true') {

            $sortByList = ['chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'),  'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];
        
            //get active training year batch list
            $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                                        ->where('status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

             //get company list
             $companyList =  CompanyToPlatoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'company_to_platoon.platoon_id')
                                            ->Join('company', 'company.id', 'company_to_platoon.company_id')
                                            ->distinct('company_to_platoon.company_id')
                                            ->pluck('company.name', 'company.id')
                                            ->prepend(__('label.ALL_COMPANY'),'0')->toArray(); 
                                            
           //get company wise platoon list
          $platoonList = Platoon::orderBy('platoon.order', 'asc')
                                    ->join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
                                    ->join('company_to_platoon','company_to_platoon.platoon_id','platoon_to_batch.platoon_id')
                                    ->where('platoon_to_batch.batch_id', $request->batch_id)
                                    ->where('platoon_to_batch.center_id', 1)
                                    ->where('company_to_platoon.company_id',$request->company_id)
                                    ->pluck('platoon.name', 'platoon.id')->prepend( __('label.ALL_PLATOON'),'0')->toArray(); 
            
             //get term list                       
            $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                    ->where('term_to_batch.batch_id', $request->batch_id)
                                    ->where('term_to_batch.center_id', 1)
                                    ->pluck('term.name', 'term.id')->toArray();

             //get trade list
             $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                        ->where('recruit_to_trade.batch_id', $request->batch_id)
                                        ->where('recruit_to_trade.center_id', 1)
                                        ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();
                                        
              //get event list
              $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                                        ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                        ->where('term_to_event.batch_id', $request->batch_id)
                                        ->where('term_to_event.center_id', 1)
                                        ->where('term_to_event.term_id', $request->term_id)
                                        ->pluck('event.name', 'event.id')->prepend( __('label.SELECT_EVENT_OPT'),'0')->toArray();                          
                                                     

            $instructorList = InstructorParameters::join('instructor_parameter_configuration','instructor_parameter_configuration.instr_parameter_id','instructor_parameters.id')->pluck('instructor_parameters.name', 'instructor_parameters.id')->toArray();

             //get recruit data
             $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                            ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                            ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                            ->where('recruit_to_platoon.center_id', 1)
                                            ->where('recruit.drop_status', '0')
                                            ->where('recruit_to_platoon.term_id', $request->term_id)
                                            // ->distinct('recruit_to_platoon.recruit_id')
                                            ->when($request->company_id, function ($query, $companyId) {
                                                return $query->where('company_to_platoon.company_id', $companyId);
                                            })->when($request->platoon_id,function($query,$platoonId){
                                                return $query->where('recruit_to_platoon.platoon_id', $platoonId);
                                            })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id','company_to_platoon.company_id')
                                            ->when(($request->sort == 'recruit_no'),function($query){
                                                return $query->orderBy('recruit.recruit_no', 'asc');
                                            })->when(($request->sort == 'chest_no'|| empty($request->sort)),function($query){
                                                return $query->orderBy('recruit.army_no', 'asc');
                                            })->get();

            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                                    ->where('term_to_event.batch_id', $request->batch_id)
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('term_to_event.term_id', $request->term_id)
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
                                                ->where('term_to_particular.batch_id', $request->batch_id)
                                                ->where('particular_wt_distr.batch_id', $request->batch_id)
                                                ->where('term_to_particular.term_id', $request->term_id)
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
             $mutualAssessmentInfo = MutualAssmtWtDistr::where('batch_id', $request->batch_id)
                                                        ->when($termId == '1',function($query){
                                                            return $query->select('term1_weight AS weight');
                                                        },function($query){
                                                            return $query->select('term2_weight AS weight');
                                                        })->first();
                                                        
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


            $markArr = Marking::where('batch_id', $request->batch_id)
                                ->where('center_id', 1)
                                ->where('term_id', $termId)
                                ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get();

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
                }
            }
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
            $allInstrMks = InstObservationMarking::where('batch_id', $request->batch_id)
                                                 ->where('center_id', 1)->where('term_id', $termId)->get();


           /*
        Get All Instr marking data
        */
          //get active company instr parameter id list
          $activeCoyInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',1)->pluck('instr_parameter_id');

          //get company instr mks data 
  
            $companyInstrWt=[];
  
          //get Company Instr Mrk using Dynamic Model Name By Helper
          //this helper take instructor Parameter Id As argument and return Instructor Marking Model name
              foreach($activeCoyInstrArr As $roleId){
              $companyInstrWt[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
              ->where('center_id', 1)->where('term_id',$termId)->get()->KeyBy('recruit_id');
  
              }
  
            
            //get Active Platoon Instructor id list
  
            $activePlatoonInstrArr = InstructorParameterConfiguration::where('batch_id',$request->batch_id)->where('type_id',2)->pluck('instr_parameter_id');
            
  
            //get Platoon Instr mark using dynamic model name
            $platoonInstrWt=[];
            foreach($activePlatoonInstrArr As $roleId){
              $platoonInstrWt[$roleId]=(Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
              ->where('center_id', 1)->where('term_id',$termId)->get()->KeyBy('recruit_id');
  
            }

            $allInstrMksArr = [];
            foreach($recruitArr as $recruit){
    
               $allInstrMksArr['total_instr_weight'][$recruit->id] = 0;
               foreach($companyInstrWt As $roleId=>$data){
                   $allInstrMksArr[$roleId] [$recruit->id] = isset($data[$recruit->id]) ? $data[$recruit->id]->weight :0;
                   $allInstrMksArr['total_instr_weight'][$recruit->id] += $allInstrMksArr[$roleId] [$recruit->id];
                }
                foreach($platoonInstrWt As $roleId=>$data){
                   $allInstrMksArr[$roleId] [$recruit->id] = isset($data[$recruit->id]) ? $data[$recruit->id]->weight :0;
                   $allInstrMksArr['total_instr_weight'][$recruit->id] += $allInstrMksArr[$roleId] [$recruit->id];
                }
    
            }

       
        $characterAssmtAchievedWtArr =[];

            if( !empty( $muaDataArr) || !empty($allInstrMksArr)){
                foreach ($recruitArr as $recruit) {
                    $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] = (isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : 0)+ (isset( $muaDataArr['term_weight'][$recruit->id]) ? $muaDataArr['term_weight'][$recruit->id] : 0) +  (isset(  $allInstrMksArr['total_instr_weight'][$recruit->id] ) ? $allInstrMksArr['total_instr_weight'][$recruit->id]  : 0)  ;
                   //converting number to string for rsort
                    $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] = (string)   $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id];
                }

            }



            $bnComdData = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->where('term_id', $termId)
                ->select('recruit_id', 'bn_comd_weight', 'bn_comd_total_weight')->get();


            $bnComdDataArr = [];

            if (!empty($bnComdData)) {
                foreach ($bnComdData as $item) {
                    $bnComdDataArr['term_weight'][$item->recruit_id] = $item->bn_comd_weight;
                    $bnComdDataArr['total_weight'][$item->recruit_id] = $item->bn_comd_total_weight;
                }
            }
            $dyComdtData = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->where('term_id', $termId)
                ->select('recruit_id', 'dy_comdt_weight', 'dy_comdt_total_weight')->get();


            $dyComdtDataArr = [];

            if (!empty($dyComdtData)) {
                foreach ($dyComdtData as $item) {
                    $dyComdtDataArr['term_weight'][$item->recruit_id] = $item->dy_comdt_weight;
                    $dyComdtDataArr['total_weight'][$item->recruit_id] = $item->dy_comdt_total_weight;
                }
            }
            $comtData = ObservationMarking::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->where('term_id', $termId)
                ->select('recruit_id', 'comdt_weight', 'comdt_total_weight')->get();


            $comdtDataArr = [];

            if (!empty($comtData)) {
                foreach ($comtData as $item) {
                    $comdtDataArr['term_weight'][$item->recruit_id] = $item->comdt_weight;
                    $comdtDataArr['total_weight'][$item->recruit_id] = $item->comdt_total_weight;
                }
            }


            $bonusPenaltyAddlWtArr =  BonusPenaltyMks::where('batch_id', $request->batch_id)
                ->where('center_id', 1)
                ->where('term_id', $termId)
                ->select('recruit_id', 'achieved_weight', 'bonus_weight', 'penalty_weight', 'additional_weight', 'total_weight')->get();

            $bonusPenaltyAddlWtData = [];
            if (!empty($bonusPenaltyAddlWtArr)) {
                foreach ($bonusPenaltyAddlWtArr as $item) {
                    $bonusPenaltyAddlWtData['achieved_weight'][$item->recruit_id] = $item->achieved_weight;
                    $bonusPenaltyAddlWtData['bonus_weight'][$item->recruit_id] = $item->bonus_weight;
                    $bonusPenaltyAddlWtData['penalty_weight'][$item->recruit_id] = $item->penalty_weight;
                    $bonusPenaltyAddlWtData['additional_weight'][$item->recruit_id] = $item->additional_weight;
                    $bonusPenaltyAddlWtData['total_weight'][$item->recruit_id] = $item->total_weight;
                }
            }



            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['chest_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : '';
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? '(' . $recruit->nick_name . ')':'' );
                    $targetArr[$recruit->id]['platoon_id'] = $recruit->platoon_id;
                    $targetArr[$recruit->id]['company_id'] = $recruit->company_id;
                    foreach ($eventList as $eventId => $values) {

                        if (!empty($eventId)) {
                            $targetArr[$recruit->id]['marking'][$eventId]['mark'] =  isset($markData[$recruit->id][$eventId]['mark']) ? $markData[$recruit->id][$eventId]['mark'] : null;
                            $targetArr[$recruit->id]['marking'][$eventId]['weight'] = isset($markData[$recruit->id][$eventId]['weight']) ? $markData[$recruit->id][$eventId]['weight'] : null;
                        }
                    }

                    $targetArr[$recruit->id]['total_event_mark'] = isset($totalMark[$recruit->id]['event_total_mark']) ?  $totalMark[$recruit->id]['event_total_mark'] : null;
                    $targetArr[$recruit->id]['total_event_wt'] = isset($totalMark[$recruit->id]['event_total_weight']) ?  $totalMark[$recruit->id]['event_total_weight'] : null;
                    $targetArr[$recruit->id]['mutual_assmt_wt'] = isset($muaDataArr['term_weight'][$recruit->id]) ?  $muaDataArr['term_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['total_character_assmt_wt'] = isset($characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id]) ? $characterAssmtAchievedWtArr['total_achieved_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['bn_comd_wt'] = isset($bnComdDataArr['term_weight'][$recruit->id]) ?  $bnComdDataArr['term_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['dy_comdt_weight'] = isset($dyComdtDataArr['term_weight'][$recruit->id]) ?  $dyComdtDataArr['term_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['comdt_wt'] = isset($comdtDataArr['term_weight'][$recruit->id]) ?  $comdtDataArr['term_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['obsn_total_wt'] =   isset($comdtDataArr['total_weight'][$recruit->id]) ?  $comdtDataArr['total_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['bonus_weight'] = isset($bonusPenaltyAddlWtData['bonus_weight'][$recruit->id]) ? $bonusPenaltyAddlWtData['bonus_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['penalty_weight'] = isset($bonusPenaltyAddlWtData['penalty_weight'][$recruit->id]) ? $bonusPenaltyAddlWtData['penalty_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['addl_wt'] = isset($bonusPenaltyAddlWtData['additional_weight'][$recruit->id]) ? $bonusPenaltyAddlWtData['additional_weight'][$recruit->id] : null;
                    $targetArr[$recruit->id]['remarks'] = isset($markData[$recruit->id]['remarks_id']) ? $markData[$recruit->id]['remarks_id'] : '';

                    //TOTAL MARK&WT
                    if (!$bonusPenaltyAddlWtArr->isEmpty()) {


                        $targetArr[$recruit->id]['total_weight'] = isset($bonusPenaltyAddlWtData['total_weight'][$recruit->id]) ?  $bonusPenaltyAddlWtData['total_weight'][$recruit->id] : null;
                    } else if (!empty($comdtDataArr)) {
                        $targetArr[$recruit->id]['total_weight'] =  isset($comdtDataArr['total_weight'][$recruit->id]) ? $comdtDataArr['total_weight'][$recruit->id] : null;
                    } else if (!empty($characterAssmtAchievedWtArr)) {
                        $targetArr[$recruit->id]['total_weight'] =  isset( $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] ) ?  $characterAssmtAchievedWtArr['total_achieved_weight'] [$recruit->id] : null;
                    } else {
                        $targetArr[$recruit->id]['total_weight'] = isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : null;
                    }
                }
            }

            // dd( $targetArr);

            //get remarks arr
            $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED')];
            $remarksArr = $this->remarksArr;



            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!empty($target['total_weight'])) {
                    if (!in_array($target['total_weight'], $positionArr)) {
                        $positionArr[] = $target['total_weight'];
                    }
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

            $modifyPositionArr = $modifyLockInfo = [];
            $modifyLockInfo = ModifyRctPositionLock::where([
                ['batch_id', $request->batch_id],
                ['term_id', $termId],
            ])->first();

            if (!empty($modifyLockInfo)) {

                $modifyPositionArr = ModifyRctPosition::where([
                    ['batch_id', $request->batch_id],
                    ['term_id', $termId],
                ])->pluck('actual_position', 'rect_id')->toArray();
            }



            if (empty($modifyLockInfo)) {
                foreach ($targetArr as $key => $target) {
                    if (!empty($target['total_weight'])) {
                        $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
                    }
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
            } else {

                foreach ($targetArr as $key => $target) {
                    if (!empty($target['total_weight'])) {
                        $targetArr[$key]['position'] = $modifyPositionArr[$key];
                    }
                }

                if ($request->sort == 'position_asc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item1['position'] <=> $item2['position'];
                    });
                } else if ($request->sort == 'position_desc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item2['position'] <=> $item1['position'];
                    });
                }
            }
            //end position
       


        if ($request->view == 'excel') {

            $viewFile = 'report.coyWiseResultReport.print.index';
            $downLoadFileName = 'company_wise_result.xlsx';

            $data['request'] = $request;
            $data['batchList'] = $batchList;
            $data['eventList'] = $eventList;
            $data['platoonList'] = $platoonList;
            $data['tradeList'] = $tradeList;
            $data['instructorList'] = $instructorList;
            $data['instructorTotalWt'] = $instructorTotalWt;
            $data['instructorAssessmentInfo'] = $instructorAssessmentInfo;
            $data['mutualAssessmentInfo'] = $mutualAssessmentInfo;
            $data['bnComdObservationInfo'] = $bnComdObservationInfo;
            $data['dyComdtObservationInfo'] = $dyComdtObservationInfo;
            $data['comdtObservationInfo'] = $comdtObservationInfo;
            $data['eventMksWtArr'] = $eventMksWtArr;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['targetArr'] = $targetArr;
            $data['allInstrMksArr'] = $allInstrMksArr;
            $data['remarksArr'] = $remarksArr;
            $data['remarksList'] = $remarksList;
            $data['positionArr'] = $positionArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['termList'] = $termList;
            $data['companyList'] = $companyList;
            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        } else {

            return view('report.coyWiseResultReport.index')->with(compact(
                'trainingYearList',
                'batchList',
                'eventList',
                'eventMksWtArr',
                'headerMksWtTotalArr',
                'platoonList',
                'tradeList',
                'instructorList',
                'instructorTotalWt',
                'instructorAssessmentInfo',
                'mutualAssessmentInfo',
                'bnComdObservationInfo',
                'dyComdtObservationInfo',
                'comdtObservationInfo',
                'targetArr',
                'remarksArr',
                'allInstrMksArr',
                'remarksList',
                'positionArr',
                'termList',
                'companyList',
                'sortByList',
           
            ));
        }
      } else{
        return view('report.coyWiseResultReport.index')->with(compact('trainingYearList','companyList','platoonList','batchList','termList'));
      }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.coyWiseResultReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTerm(Request $request)
    {

        //get batch wise module and subject
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->where('center_id', 1)
            ->pluck('term.name', 'term.id')->toArray();

        $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;
        $showTerm = view('report.coyWiseResultReport.showTerm', compact('termList'))->render();

        return response()->json(['term' => $showTerm]);
    }
    public function getCompany(Request $request)
    {

        $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('company.center_id', '1')
            ->pluck('company.name', 'company.id')->toArray();

        $companyView = view('report.coyWiseResultReport.showCompany', compact('companyList'))->render();
        return response()->json(['company' => $companyView]);
    }



    public function getPlatoon(Request $request)
    {
        // empty variable
        $platoon = '';

        //get platoon list

        $platoonList = Platoon::join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
            ->join('company_to_platoon','company_to_platoon.platoon_id','platoon.id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            ->where('company_to_platoon.company_id',$request->company_id)
            ->orderBy('platoon.order', 'asc')
            ->pluck('platoon.name', 'platoon.id')->toArray();

        if (!empty($platoonList)) {
            $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
            $platoon = view('report.platoonWiseResultReport.showPlatoon', compact('platoonList'))->render();
        }
        return response()->json(['platoon' => $platoon]);
            }

    public function filter(Request $request)
    {

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'company_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('coyWiseResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id
                . '&term_id=' . $request->term_id . '&company_id=' . $request->company_id . '&platoon_id=' . $request->platoon_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('coyWiseResult?generate=true&training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id
            . '&term_id=' . $request->term_id . '&company_id=' . $request->company_id . '&platoon_id=' . $request->platoon_id . '&sort=' . $request->sort);
    }
}
