<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\TradeEventMksDistr;
use App\Models\EventWtDistr;
use App\Models\ParticularWtDistr;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class TradeEventMksDistrController extends Controller {

    public function index(Request $request) {
        $trainingYearList = TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        //if no active training year, get an message
        if (empty($trainingYearList)) {
            $void['header'] = __('label.OBSERVATION_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {
            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + $trainingYearList;
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        return view('tradeEventMksDistr.index')->with(compact('trainingYearList', 'batchList'));
    }

    public function getBatch(Request $request) {
        $batchList = RecruitBatch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $view = view('eventWtDistr.getBatch', compact('batchList'))->render();
            return response()->json(['html' => $view]);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.THERE_IS_NO_ACTIVE_BATCH')), 404);
        }
    }

    public function getData(Request $request) {
        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event.trade', '1')
                ->where('event.status', '1')
                ->select('event.id', 'event.name', 'event_wt_distr.weight')
                ->first();

        //dependency check Mark input
        $particularWtDistrArr = [];
        if (!empty($eventInfo)) {
            $particularWtDistr = ParticularWtDistr::where('batch_id', $request->batch_id)
                    ->where('center_id', 1 )
                    ->where('event_id', $eventInfo->id)
                    ->select('weight')
                    ->get();
            if (!$particularWtDistr->isEmpty()) {
                foreach ($particularWtDistr as $item) {
                    if (!empty($item->weight)) {
                        $particularWtDistrArr['weight'] = $item->weight;
                    }
                }
            }
        }

        $msg = '';
        $disabled = '';
        if (!empty($particularWtDistrArr['weight'])) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.TRADE_MKS_DISTR') . '.';
            $disabled = 'disabled';
        }
        //End dependency check Mark input

        $previousData = '';
        if (!empty($eventInfo)) {
            $previousData = TradeEventMksDistr::where('batch_id', $request->batch_id)
                    ->where('center_id', 1 )
                    ->where('event_id', $eventInfo->id)
                    ->first();
        }

        $view = view('tradeEventMksDistr.getEvent', compact('eventInfo', 'previousData'
                        , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request) {

        // Start error msg
        $error = [];
        if (empty($request->marks)) {
            return Response::json(array('success' => false, 'message' => __('label.MKS_FIELD_REQUIRED')), 401);
        }

        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }
        //End error msg

        TradeEventMksDistr::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('event_id', $request->event_id)
                ->delete();

        $target = new TradeEventMksDistr;
        $target->batch_id = $request->batch_id;
        $target->center_id = 1 ;
        $target->event_id = $request->event_id;
        $target->marks = $request->marks;
        $target->created_at = date('Y-m-d H:i:s');
        $target->created_by = Auth::user()->id;
        if ($target->save()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }

    public function remove(Request $request) {

        $target = TradeEventMksDistr::where('batch_id', $request->batch_id)
                // ->where('center_id', Auth::user()->center_id)
                ->where('event_id', $request->event_id)
                ->first();

        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        }

        if ($target->delete()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.TRADE_EVENT_MKS__DISTR_COULD_NOT_DELETED')), 401);
        }
    }

}
