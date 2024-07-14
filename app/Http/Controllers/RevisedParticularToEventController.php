<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\CenterToBatch;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\Module;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use App\Models\EventWtDistr;
use App\Models\ParticularWtDistr;
use App\Models\Particular;
use App\Models\Event;
// use App\Models\;
use App\Models\Trade;
use App\Models\NoOfParticular;
use Response;
use Auth;
use Illuminate\Http\Request;

class RevisedParticularToEventController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.PARTICULAR_TO_EVENT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')->pluck('recruit_batch.name', 'recruit_batch.id')
                        ->toArray();

        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')];
        return view('revisedParticularToEvent.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList'
                                , 'subjectList', 'eventList'));
    }

    public function getEvent(Request $request) {

        $eventList = NoOfParticular::leftJoin('event', 'event.id', '=', 'no_of_particular.event_id')
                    ->leftJoin('event_wt_distr', 'event_wt_distr.event_id', '=', 'no_of_particular.event_id')
                        ->where('event_wt_distr.particular', '1')->where('event.trade', '0')
                        ->where('no_of_particular.batch_id', $request->batch_id)
                        ->where('no_of_particular.revised_status', '1')
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        // dd($request->all());
        if (empty($eventList)) {
            return Response::json(array('success' => false, 'message' => __('label.REVISED_EVENT_NOT_FOUND')), 401);
        }

        $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;

        $view = view('revisedParticularToEvent.getEvent', compact('eventList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getParticular(Request $request) {

        $previousDataList = $particularArr = [];
        $previousDataList['weight'] = [];
        $tradeId = $request->trade_id;
        $eventInfo = Event::where('id', $request->event_id)->first();
        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::where('status', '1')->orderBy('order', 'asc')
                        ->pluck('name', 'id')->toArray();

        $particularIdArr = ParticularWtDistr::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('event_id', '!=', $request->event_id)
                        ->pluck('particular_id')->toArray();

        $targetArr = Particular::select('id', 'name')
                        ->where('status', '1')
                        ->where('center_id', 1 )
                        ->where('trade', $eventInfo->trade)// where trade or non-trade particular
                        ->whereNotIn('id',$particularIdArr)
                        ->orderBy('order', 'asc')->get();

        //particular under module and subject
        $moduleOrSubjectInfo = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->join('module', 'module.id', '=', 'event_wt_distr.module_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.event_id', $request->event_id)
                        ->select('subject.name as subject_name', 'subject.id as subject_id'
                                , 'module.name as module_name', 'module.id as module_id')->first();

        //checked
        $previousDataArr = ParticularWtDistr::select('particular_id', 'id', 'weight')
                        ->where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('event_id', $request->event_id)
                        ->get()->toArray();

        if (!empty($previousDataArr)) {
            $previousDataList = [];
            foreach ($previousDataArr as $previousData) {
                $previousDataList[$previousData['particular_id']] = $previousData['particular_id'];
                $previousDataList['weight'][$previousData['particular_id']] = $previousData['weight'];
            }
        }


        //checked
        //disable particular
        $eventArr = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.particular', '1')// 1= particular event
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $disableParticularArr = ParticularWtDistr::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('event_id', '!=', $request->event_id)
                        ->pluck('event_id', 'particular_id')->toArray();

        //disable
        // noOfParticular query
        $disableSubmit = true;
        $noOfParticularInfo = NoOfParticular::where('batch_id', $request->batch_id)
                        ->where('event_id', '=', $request->event_id)->first();
        $totalCheckedPart = count($previousDataList['weight']);
        if (!empty($noOfParticularInfo)) {
            if ($noOfParticularInfo->no_of_particular == $totalCheckedPart) {
                $disableSubmit = false;
            }
        }

        $html = view('revisedParticularToEvent.showParticular', compact('targetArr', 'previousDataList', 'eventInfo', 'tradeList'
                        , 'tradeId', 'particularArr', 'moduleOrSubjectInfo', 'eventArr', 'disableParticularArr', 'disableSubmit'))->render();



        if (empty($noOfParticularInfo)) {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_NO_OF_PARTICULAR')), 401);
        } else {

            $noofparticular = view('revisedParticularToEvent.showNoOfParticular', compact('noOfParticularInfo'))->render();
            return response()->json(['html' => $html, 'noofparticular' => $noofparticular]);
        }
    }

    public function saveParticular(Request $request) {

        $particularArr = $request->particular_id;
        $eventTotalPart = $request->event_total_no_of_part;
        $checkedPart = $request->checked_total;

        if ($eventTotalPart != $checkedPart) {
            return Response::json(array('success' => false, 'message' => __('label.NO_OF_PARTICULARS_SHOULD_BE') . $eventTotalPart . ' !'), 401);
        }

        $eventInfo = Event::where('id', $request->event_id)->first();

        $noOfParticularInfo = NoOfParticular::where('batch_id', $request->batch_id)
                        ->where('event_id', '=', $request->event_id)->first();

//        if (($eventInfo->trade == '0') && ($eventInfo->particular == '1')) {
//            if ($noOfParticularInfo->no_of_particular != count($particularArr)) {
//                return Response::json(array('success' => false, 'message' => __('label.NO_OF_PARTICULARS_SHOULD_BE') . $noOfParticularInfo->no_of_particular . ' !'), 401);
//            }
//        }
        $data = [];
        if (!empty($request->batch_id) && !empty($request->module_id) && !empty($request->subject_id) && !empty($request->event_id)) {
            if (!empty($particularArr)) {
                foreach ($particularArr as $key => $particularId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['center_id'] = 1 ;
                    $data[$key]['module_id'] = $request->module_id;
                    $data[$key]['subject_id'] = $request->subject_id;
                    $data[$key]['event_id'] = $request->event_id;
                    $data[$key]['particular_id'] = $particularId;
                    $data[$key]['trade_id'] = !empty($request->trade_id) ? $request->trade_id : null;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d h:s:i');
                }
            }
        }

        if (ParticularWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_SUBJECT')), 401);
        }
    }

}
