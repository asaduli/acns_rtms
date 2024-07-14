<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\BonusPenaltyMks;
use App\Models\BonusPenaltyMksLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\CompanyInstObservationMarkingLock;
use App\Models\CoyAdminJcoMarking;
use App\Models\CoyComdMarking;
use App\Models\CoyTrgCoordMarking;
use App\Models\CoyTrgIncrgMarking;
use App\Models\DyComdtObservationMarkingLock;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\NoOfParticular;
use App\Models\ParticularMarkingLock;
use App\Models\TermToBatch;
use App\Models\TermToParticular;
use App\Models\ParticularWtDistr;
use App\Models\Marking;
use App\Models\MutualAssessment;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\ObservationMarking;
use App\Models\ObservationMarkingLock;
use App\Models\PlatoonInstObservationMarkingLock;
use App\Models\PlBmrInstrMarking;
use App\Models\PlDrillInstrMarking;
use App\Models\PlPtInstrMarking;
use App\Models\PlTacInstrMarking;
use App\Models\PlWpnInstrMarking;
use Response;
use Auth;
use Illuminate\Http\Request;

class RevisedNoOfParticularController extends Controller {

    public function index(Request $request) {
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        //if no active training year, get an message
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.ASSIGN_MKS');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
                        ->where('training_year_id', $activeTrainingYearInfo->id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')];

        return view('revisedNoOfParticular.index')->with(compact('activeTrainingYearInfo', 'batchList', 'eventList'));
    }

    public function getEvent(Request $request) {
        $eventList = NoOfParticular::join('event', 'event.id', '=', 'no_of_particular.event_id')
                      ->join('event_wt_distr', 'event_wt_distr.event_id', '=', 'no_of_particular.event_id')
                        ->where('event_wt_distr.particular', '1')->where('event.trade', '0')
                        ->where('no_of_particular.batch_id', $request->batch_id)
                        ->where('no_of_particular.revised_status', '1')
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();
        if (empty($eventList)) {
            return Response::json(array('success' => false, 'message' => __('label.REVISED_EVENT_NOT_FOUND')), 401);
        }

        $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;
        $html = view('revisedNoOfParticular.showEvent', compact('eventList'))->render();
        return response()->json(['html' => $html]);
    }

    public function showNoOfPaticular(Request $request) {

        $noOfParticularInfo = NoOfParticular::where('batch_id', $request->batch_id)
                        ->where('event_id', $request->event_id)->first();
        if (empty($noOfParticularInfo->no_of_particular)) {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_NO_OF_PARTICULAR')), 401);
        }
        $termToBatchArr = TermToBatch::where('batch_id', $request->batch_id)
                        ->where('status', '2')->pluck('term_id', 'id')->toArray();
        $totalPaticular = 0;
        if (!empty($termToBatchArr)) {
            $totalPaticular = TermToParticular::where('batch_id', $request->batch_id)
                            ->where('event_id', $request->event_id)
                            ->whereIn('term_id', $termToBatchArr)->count();
        }
        $minimum = $totalPaticular + 1;


        $html = view('revisedNoOfParticular.showNoOfparticular', compact('noOfParticularInfo', 'minimum'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveNoOfParticular(Request $request) {

  

        if ($request->no_of_particular < $request->min_no_of_part) {
            return Response::json(array('success' => false, 'message' => __('label.MINIMUM_NO_OF_PARTICULAR') . ': ' . $request->min_no_of_part), 401);
        }
        // not active term query
        $termIdArr = TermToBatch::where('batch_id', $request->batch_id)
                        ->where('status', '!=', '2')->pluck('term_id', 'id')->toArray();

        // not active term get particular id arr
        $particularIdArr = termToParticular::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                        ->whereIn('term_id', $termIdArr)->pluck('particular_id', 'id')->toArray();
    
        // no of particular update query
        $data['no_of_particular'] = $request->no_of_particular;
        $update = NoOfParticular::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)->update($data);

        // table delete query
        if (!empty($particularIdArr) && ($update)) {

            $deleteEventToDetailEvent = ParticularWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                            ->whereIn('particular_id', $particularIdArr)->delete();

                 
            $deleteMks = Marking::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                            ->whereIn('particular_id', $particularIdArr)->delete();

            $deletePartiMksLock = ParticularMarkingLock::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                            ->whereIn('particular_id', $particularIdArr)->delete();
            
            //delete Instructor Obsn Mks    
            
            //company label
            $deleteCoyComdWt = CoyComdMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
            $coyAdminJcoWt = CoyAdminJcoMarking::where('batch_id', $request->batch_id)->where('center_id', 1)->delete();
            $deleteCoyTrgIncrgWt = CoyTrgIncrgMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
            $deleteCoyTrgCoordWt = CoyTrgCoordMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();


             $deleteCompanyInstrLock = CompanyInstObservationMarkingLock::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();

           //platoon label

           $deletePlPtInstrWt = PlPtInstrMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
           $deletePlDrillInstrWt = PlDrillInstrMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
           $deletePlBmrInstrWt = PlBmrInstrMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
           $deletePlWpnInstrWt = PlWpnInstrMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
           $deletePlTacInstrWt = PlTacInstrMarking::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();
            
           $deletePlatoonInstLock = PlatoonInstObservationMarkingLock::where('batch_id', $request->batch_id) ->where('center_id', 1)->delete();



           //delete Mutual Assessment Marking 

           $deleteMuaAssmtMks = MutualAssessment::where('batch_id', $request->batch_id)->update(['achieved_mark' => null,'achieved_wt'=>null,'total_weight'=>null]);
           $deleteMutualAssmtLock = MutualAssessmentMarkingLock::where('batch_id', $request->batch_id)->delete();


          $deleteObsMks = ObservationMarking::where('batch_id', $request->batch_id)->delete();

          $deleteDyComdtObsnMks = DyComdtObservationMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->delete();
          $deleteComdtObsnMks = ComdtObservationMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->delete();
          $deleteBnComdObsnMks = BnComdObservationMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->delete();

      
           //delete Bonus/Penalty Mks 


           $deleteBonusPenaltyMks = BonusPenaltyMks::where('batch_id',$request->batch_id)->where('center_id',1)->update(['achieved_weight' => null,'total_weight'=>null]);
           $deleteBonusPenaltyMksLock = BonusPenaltyMksLock::where('batch_id',$request->batch_id)->where('center_id',1)->delete();

            $deleteTermToPart = termToParticular::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                            ->whereIn('particular_id', $particularIdArr)->delete();
                 
        }

        if ($update) {
            $info['updated_by'] = Auth::user()->id;
            $info['updated_at'] = date('Y-m-d H:i:s');
            NoOfParticular::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)->update($info);
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_NO_OF_DETAIL_EVENT')), 401);
        }
    }

}
