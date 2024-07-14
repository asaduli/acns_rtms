<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\Event;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ParticularWtDistr;
use App\Models\Trade;
use App\Models\TrainingYear;
use App\Models\ParticularMarkingLock;
use App\Models\TradeEventMksDistr;
use Auth;
use Helper;
use Illuminate\Http\Request;
use Response;

class ParticularWtDistrController extends Controller {

    public function index(Request $request) {

        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.RELATE_PARTICULAR_TO_EVENT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->orderBy('recruit_batch.id', 'desc')
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();

        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')];
        return view('particularWtDistr.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList'
                                , 'subjectList', 'eventList'));
    }
    public function getEvent(Request $request) {
        $eventArr = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.particular', '1') // 1= particular event
                        ->orderBy('event.order', 'asc')
                        ->select('event.name', 'event.id', 'event.trade')->get();
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')];
        foreach ($eventArr as $event) {
            $tradeEvent = '';
            if ($event->trade == '1') {
                $tradeEvent = ' (Trade Event)';
            }
            $eventList[$event->id] = $event->name . $tradeEvent;
        }

        $view = view('particularWtDistr.getEvent', compact('eventList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getParticular(Request $request) {
        $tradeId = $request->trade_id;
        $eventInfo = Event::where('id', $request->event_id)->first();
        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::where('status', '1')->orderBy('order', 'asc')
                        ->pluck('name', 'id')->toArray();

        $eventWtInfo = EventWtDistr::where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.event_id', $request->event_id)->first();

        $tradeEventMksInfo = TradeEventMksDistr::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('event_id', $request->event_id)
                ->first();

        if (empty($eventWtInfo->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.MARK_AND_WEIGHT_NOT_SET')), 401);
        }


        //checked
        $targetArr = ParticularWtDistr::select('particular_wt_distr.particular_id', 'particular_wt_distr.id', 'particular_wt_distr.trade_id'
                        , 'particular.name as particular_name', 'particular_wt_distr.weight'
                        , 'particular_wt_distr.mark')
                ->join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->where('particular_wt_distr.center_id', 1 )
                ->where('particular_wt_distr.event_id', $request->event_id);
        if ($eventInfo->trade == '1') {
            $targetArr = $targetArr->orderBy('particular_wt_distr.trade_id', 'asc');
        } else {
            $targetArr = $targetArr->orderBy('particular.order', 'asc');
        }
        $targetArr = $targetArr->get();

        //checked
        //dependency chcek
        if (!$targetArr->isEmpty()) {
            $particularId = [];
            foreach ($targetArr as $key => $item) {
                $particularId[] = $item->particular_id;
            }

            $markingData =Marking::where('batch_id',$request->batch_id)->where('event_id',$request->event_id)->whereIn('particular_id',$particularId)->get();

            $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->whereIn('particular_id', $particularId)->first();           
                
            $msg = '';
            $disabled = '';
            if (!empty($particularMarkingLock) || $markingData->isNotEmpty()) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.PARTICULAR_WT_DISTR') . '.';
                $disabled = 'disabled';
            }
        }
        //end check
        if (count($targetArr) > 0) {
            $particularWt = Helper::numberformatThreeDigit($eventWtInfo->weight / count($targetArr));
        } else {
            $msg = __('label.THERE_IS_NO_RELATION_PARTICULAR_TO_EVENT');
        }
        $html = view('particularWtDistr.showParticular', compact('targetArr', 'eventInfo', 'tradeList', 'tradeId', 'eventWtInfo'
                        , 'particularWt', 'msg', 'disabled'))->render();
        $eventWt = view('particularWtDistr.showEventWt', compact('eventWtInfo', 'tradeEventMksInfo'))->render();
        return response()->json(['html' => $html, 'eventWt' => $eventWt]);
    }

    public function getTradeParticular(Request $request) {
        $tradeId = $request->trade_id;
        $eventInfo = Event::where('id', $request->event_id)->first();
        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::where('status', '1')->orderBy('order', 'asc')
                        ->pluck('name', 'id')->toArray();

        $eventWtInfo = EventWtDistr::where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.event_id', $request->event_id)->first();

        $tradeEventMksInfo = TradeEventMksDistr::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('event_id', $request->event_id)
                ->first();

        if (empty($eventWtInfo->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.WEIGHT_NOT_SET')), 401);
        }

        if (empty($tradeEventMksInfo)) {
            return Response::json(array('success' => false, 'message' => __('label.TRADE_EVENT_MKS_NOT_SET')), 401);
        }

        //checked
        $targetArr = ParticularWtDistr::select('particular_wt_distr.particular_id', 'particular_wt_distr.id', 'particular_wt_distr.trade_id'
                        , 'particular.name as particular_name', 'particular_wt_distr.weight'
                        , 'particular_wt_distr.mark')
                ->join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->where('particular_wt_distr.center_id', 1 )
                ->where('particular_wt_distr.event_id', $request->event_id)
                ->where('particular_wt_distr.trade_id', $request->trade_id);

        if ($eventInfo->trade == '1') {
            $targetArr = $targetArr->orderBy('particular_wt_distr.trade_id', 'asc');
        } else {
            $targetArr = $targetArr->orderBy('particular.order', 'asc');
        }
        $targetArr = $targetArr->get();
        //checked
        //dependency chcek


        if (!$targetArr->isEmpty()) {
            $particularId = [];
            foreach ($targetArr as $key => $item) {
                $particularId[] = $item->particular_id;
            }

            $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)
                            ->where('center_id', 1 )
                            ->whereIn('particular_id', $particularId)->first();
            $msg = '';
            $disabled = '';
            if (!empty($particularMarkingLock)) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.PARTICULAR_WT_DISTR') . '.';
                $disabled = 'disabled';
            }
        }
        //end check
        $particularWt = 0;

        if (!empty(count($targetArr))) {
            $particularWt = Helper::numberformatThreeDigit($eventWtInfo->weight / count($targetArr));
        }
        $particularMks = 0;

        if (!empty(count($targetArr))) {
            $particularMks = Helper::numberformat($tradeEventMksInfo->marks / count($targetArr));
        }


        $html = view('particularWtDistr.showTradeParticular', compact('targetArr', 'eventInfo', 'tradeList', 'tradeId', 'eventWtInfo'
                        , 'particularWt', 'particularMks', 'tradeEventMksInfo', 'disabled', 'msg'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveParticular(Request $request) {

        $particularArr = $request->weight;
        $markArr = $request->mark;
        $particularTotalWt = $request->particular_total_wt;
        $eventWT = $request->event_wt;
        $particularTotalMks = $request->particular_total_mks;
        $eventMks = $request->event_mks;

        // next time needed this function and this condition
//        $particularTotalWt = Helper::numberformat($request->particular_total_wt);
//        if ($eventWT < $particularTotalWt) {
//            $particularTotalWt = Helper::numberformat(floor($request->particular_total_wt));
//        }

        $particularList = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                        ->where('particular_wt_distr.batch_id', $request->batch_id)
                        ->where('particular_wt_distr.center_id', 1 )
                        ->where('particular_wt_distr.event_id', $request->event_id)
                        ->pluck('particular.name', 'particular_wt_distr.id')->toArray();

        // Start error msg
        $error = [];
        foreach ($particularArr as $id => $weight) {
            if (empty($weight) && empty($markArr[$id])) {
                $error[$id] = $particularList[$id] . ' ' . __('label.MKS_AND_WT_NOT_PUT');
            } else if (empty($weight)) {
                $error[$id] = $particularList[$id] . ' ' . __('label.WT_NOT_PUT');
            } else if (empty($markArr[$id])) {
                $error[$id] = $particularList[$id] . ' ' . __('label.MKS_NOT_PUT');
            }
        }
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        if ($eventWT != $particularTotalWt) {
            return Response::json(array('success' => false, 'message' => __('label.PARTICULARS_TOTAL_WT_SHOULD_BE') . $eventWT), 401);
        }

        if ($eventMks != $particularTotalMks) {
            return Response::json(array('success' => false, 'message' => __('label.PARTICULARS_TOTAL_MKS_SHOULD_BE') . $eventMks), 401);
        }
        if (!empty($particularArr)) {
            foreach ($particularArr as $id => $weight) {
                $data['mark'] = !empty($markArr[$id]) ? $markArr[$id] : null;
                $data['weight'] = !empty($weight) ? $weight : null;
                $data['updated_by'] = Auth::user()->id;
                $data['updated_at'] = date('Y-m-d h:s:i');
                $update = ParticularWtDistr::where('id', $id)->update($data);
            }
        }

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_SUBJECT')), 401);
        }
    }

    public function removeMksAndWt(Request $request) {
        $markArr = $request->mark;
        if (!empty($markArr)) {
            foreach ($markArr as $id => $val) {
                $data['mark'] = null;
                $data['weight'] = null;
                $update = ParticularWtDistr::where('id', $id)->update($data);
            }
        }

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.DETAILS_EVENT_MKS_WT_COULD_NOT_REMOVED')), 401);
        }
    }

}
