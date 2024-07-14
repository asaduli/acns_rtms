<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\CenterToBatch;
use App\Models\User;
use App\Models\Recruit;
use App\Models\Trade;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\RecruitToPlatoon;
use Response;
use Auth;
use Session;
use DB;
use Helper;
use Illuminate\Http\Request;

class RecruitToTradeController extends Controller
{

    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.RECRUIT_TO_TRADE');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
            ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
            // ->where('center_to_batch.center_id', Auth::user()->center_id)
            ->orderBy('recruit_batch.id', 'desc')
            ->pluck('recruit_batch.name', 'recruit_batch.id')
            ->toArray();
        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('name', 'id')->toArray();


        return view('recruitToTrade.index')->with(compact('request', 'activeTrainingYearInfo', 'batchList', 'tradeList'));
    }

    public function getRecruit(Request $request)
    {

        //recruit platoon
        $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
            ->where('status', '1')
            ->select('term_id')->first();


        $lastCloseTerm = RecruitToPlatoon::join('term', 'term.id', '=', 'recruit_to_platoon.term_id')
            ->where('term.status', '1')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->orderBy('term.order', 'desc')
            ->select('term.id as term_id')->first();

            if (empty($activeTerm) && empty($lastCloseTerm)) {
                $msg = __('label.THERE_IS_NO_ACTIVE_TERM');
                return Response::json(array('success' => false, 'message' => $msg), 401);
            }

        if (!empty($activeTerm)) {
            $termId = $activeTerm->term_id;
        } else {
            $termId = $lastCloseTerm->term_id;
        }

        $platoonArr = RecruitToPlatoon::join('platoon', 'platoon.id', '=', 'recruit_to_platoon.platoon_id')
            ->join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
            ->where('recruit_to_platoon.batch_id', $request->batch_id)
            ->where('recruit_to_platoon.term_id', $termId)
            // ->where('recruit_to_platoon.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')->where('recruit.drop_status', '0')
            ->orderBy('recruit_to_platoon.platoon_id', 'asc')
            ->pluck('platoon.name', 'recruit.id')->toArray();
        //recruit platoon
        // get recruit data
        $targetArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.batch_id', $request->batch_id)
            // ->where('recruit.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->orderBy('recruit.army_no', 'asc')
            ->get();

        $recruitEduDiv = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->leftJoin('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            ->leftJoin('rec_edu_level', 'rec_edu_level.recruit_id', '=', 'recruit.id')
            ->leftJoin('rec_academic_level', 'rec_academic_level.id', '=', 'rec_edu_level.academic_level_id')
            ->where('recruit.batch_id', $request->batch_id)
            // ->where('recruit.center_id', Auth::user()->center_id)
            ->where('recruit.status', '1')
            ->where('recruit.drop_status', '0')
            ->select('rec_edu_level.division', 'recruit.id', 'rec_academic_level.id as academic_level_id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->orderBy('rec_academic_level.id', 'asc')
            ->get();

        $recruitEduDivArr = [];
        if (!$recruitEduDiv->isEmpty()) {
            foreach ($recruitEduDiv as $item) {
                $recruitEduDivArr[$item->id] = !empty($item->division) ? Helper::eduDivision($item->division) : '';
            }
        }


        // list of trade
        $tradeArr = Trade::orderBy('order', 'asc')
            ->where('status', '1')
            ->pluck('name', 'id');

        // list of recruit assigned in the selected platoon
        $previousDataArr = RecruitToTrade::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            // ->where('trade_id', $request->trade_id)
            ->get();
        $previousDataList = [];
        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $item) {
                $previousDataList['recruit_id'][$item->recruit_id] = $item->recruit_id;
                $previousDataList['trade_id'][$item->recruit_id] = $item->trade_id;
            }
        }

        // number of assigned recruit selected platoon
        $numberOfRecruit = RecruitToTrade::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            ->where('trade_id', $request->trade_id)
            ->count();

        $html = view('recruitToTrade.showRecruit', compact(
            'request',
            'targetArr',
            'previousDataList',
            'tradeArr',
            'numberOfRecruit',
            'platoonArr',
            'recruitEduDivArr'
        ))->render();
        return response()->json(['html' => $html]);
    }

    public function saveRecruitToTrade(Request $request)
    {

        $recruitArr = $request->recruit_id;

        $rules = [
            'batch_id' => 'required|not_in:0',
            'trade_id' => 'required|not_in:0',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }
        $data = [];
        $i = 0;
        if (!empty($recruitArr)) {
            foreach ($recruitArr as $key => $recruitId) {
                $data[$i]['batch_id'] = $request->batch_id;
                $data[$i]['center_id'] = 1;
                $data[$i]['trade_id'] = $request->trade_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToTrade::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            ->where('trade_id', $request->trade_id)->delete();

        if (RecruitToTrade::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.RECRUIT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('recruitToTrade');
    }

    public function assignedRecruitDetails(Request $request)
    {

        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();
        $batchInfo = RecruitBatch::where('id', $request->batch_id)->first();
        $tradeInfo = Trade::where('id', $request->trade_id)->first();

        $targetArr = RecruitToTrade::join('recruit', 'recruit.id', '=', 'recruit_to_trade.recruit_id')
            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->select('recruit.*', 'arms_service.code as arms_service')
            ->where('recruit_to_trade.batch_id', $request->batch_id)
            ->where('recruit_to_trade.trade_id', $request->trade_id)
            ->where('recruit.drop_status', '0')
            ->get();

        $html = view('recruitToTrade.showAssignedRecruit', compact(
            'targetArr',
            'activeTrainingYearInfo',
            'batchInfo',
            'tradeInfo'
        ))->render();
        return response()->json(['html' => $html]);
    }

    // public function unlock(Request $request) {
    //     $target = RecruitToTrade::find($request->id);
    //     if (empty($target)) {
    //         return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
    //     } else {
    //         $target->status = '0';
    //         $target->unlock_message = NULL;
    //         $target->unlock_request_by = NULL;
    //         $target->unlock_request_at = NULL;
    //         $target->save();
    //         return Response::json(['success' => true], 200);
    //     }
    // }

}
