<?php

namespace App\Http\Controllers;

use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\Event;
use App\Models\NoOfParticular;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class NoOfParticularController extends Controller {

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

        return view('noOfParticular.index')->with(compact('activeTrainingYearInfo', 'batchList'));
    }

    public function getEvent(Request $request) {



        //select only those event which has details event in event to subject relationship

        $targetArr =  Event::join('event_wt_distr',function($join) use ($request){
                            $join->on('event_wt_distr.event_id','event.id')
                                   ->where('event_wt_distr.batch_id',$request->batch_id);
                  })
                 ->where('event.trade', '0')
                 ->where('event_wt_distr.particular','1')
                ->orderBy('event.order', 'asc')
                ->get(['event.*']);
        $eventIdArr = [];
        foreach ($targetArr as $target){
            $eventIdArr[$target->id] = $target->id;
        }
//        echo '<pre>';
//        print_r($eventIdArr);exit;
        $previousDataArr = NoOfParticular::where('batch_id', $request->batch_id)
                        ->pluck('no_of_particular', 'event_id')->toArray();


        $particularWtInfo = ParticularWtDistr::where('batch_id', $request->batch_id)
                        ->whereIn('event_id', $eventIdArr)
                        ->whereNotNull('weight')->first();

        $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)->first();
        $msg = '';
        $putdis = '';
        if (!empty($particularMarkingLock)) {
            $msg = __('label.NO_OF_PARTICULAR_CAN_NOT_MODIFY') . '. ' . __('label.EVENT_MKS_HAS_BEEN_PUT') . '.';
            $putdis = 'disabled';
        }

        if(!empty($particularWtInfo)){
            $msg = __('label.NO_OF_PARTICULAR_CAN_NOT_MODIFY') . '. ' . __('label.WT_ALREADY_HAS_BEEN_SET') . '.';
            $putdis = 'disabled';
        }

        $html = view('noOfParticular.showEvent', compact('targetArr', 'previousDataArr','putdis','msg'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveEvent(Request $request) {
        $noOfParticularArr = $request->no_of_particular;
        $data = [];
        if (!empty($request->batch_id)) {
            foreach ($noOfParticularArr as $eventId => $noOfParticularArr) {
                if (!empty($noOfParticularArr)) {
                    $data[$eventId]['batch_id'] = $request->batch_id;
                    $data[$eventId]['event_id'] = $eventId;
                    $data[$eventId]['no_of_particular'] = $noOfParticularArr;
                    $data[$eventId]['created_by'] = Auth::user()->id;
                    $data[$eventId]['created_at'] = date('Y-m-d H:i:s');
                }
            }
            NoOfParticular::where('batch_id', $request->batch_id)
                    ->delete();
        }

        if (NoOfParticular::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET')), 401);
        }
    }

}
