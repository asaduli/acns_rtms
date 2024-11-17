<?php

namespace App\Http\Controllers;

use App\Enums\DivisionCategory;
use Validator;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\CenterToBatch;
use App\Models\RecDivision;
use App\Models\User;
use App\Models\Recruit;
use App\Models\Trade;
use App\Models\RecruitToTrade;
use App\Models\TermToBatch;
use App\Models\RecruitToSquad;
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
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('batches.training_year_id', $activeTrainingYearInfo->id)
                                                                    ->orderBy('batches.id', 'desc')
                                                                    ->pluck('batches.name', 'batches.id')
                                                                    ->toArray();

        $activeBatchInfo =   Batch::where('batches.training_year_id', $activeTrainingYearInfo->id)
                                    ->where('status','1')
                                    ->first();
       
        $tradeList = ['0' => __('label.SELECT_TRADE_OPT')] + Trade::orderBy('order', 'asc')
                                                            ->where('status', '1')
                                                            ->pluck('name', 'id')->toArray();


        return view('recruitToTrade.index')->with(compact('request', 'activeTrainingYearInfo', 'batchList','activeBatchInfo', 'tradeList'));
    }

    public function getRecruit(Request $request)
    {

     

        //recruit squad
        $activeTerm = TermToBatch::where('batch_id', $request->batch_id)
                                                ->where('status', '1')
                                                ->select('term_id')->first();


        $lastCloseTerm = RecruitToSquad::join('term', 'term.id', '=', 'recruit_to_squad.term_id')
                                        ->where('term.status', '1')
                                        ->where('recruit_to_squad.batch_id', $request->batch_id)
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



        $squadArr = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
                                    ->join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                    ->where('recruit.batch_id', $request->batch_id)
                                    ->where('recruit_to_squad.term_id', $termId)
                                    ->where('recruit.status', '1')
                                    ->orderBy('recruit_to_squad.squad_id', 'asc')
                                    ->pluck('squad.name', 'recruit.id')->toArray();
    
         // get recruit data

         $targetArr = Recruit::with(['educationSsc.division'])
                                        ->where('recruit.batch_id',  $request->batch_id)
                                        ->where('recruit.status', '1')
                                        ->orderBy('recruit.recruit_no', 'asc')
                                        ->get();                                 
    
        // list of trade
        $tradeArr = Trade::orderBy('order', 'asc')
                            ->where('status', '1')
                            ->pluck('name', 'id');

        // list of recruit assigned in the selected squad
        $previousDataArr = RecruitToTrade::join('recruit','recruit.id','recruit_to_trade.recruit_id')
                                                 ->where('recruit.batch_id', $request->batch_id)
                                                ->leftJoin('trades','trades.id','recruit_to_trade.trade_id')
                                                ->select('recruit_to_trade.*','trades.name As trade_name')
                                                ->get()
                                                ->keyBy('recruit_id');

        $checkTradeDistributionData = $previousDataArr->where('trade_allocation_type','3');
 

        $previousDataForThisTrade =  $previousDataArr->where('trade_id',$request->trade_id);

                           

        $html = view('recruitToTrade.showRecruit', compact(
            'request',
            'targetArr',
            'previousDataArr',
            'previousDataForThisTrade',
            'tradeArr',
            'squadArr',
            'checkTradeDistributionData'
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
                $data[$i]['trade_id'] = $request->trade_id;
                $data[$i]['recruit_id'] = $recruitId;
                $data[$i]['trade_allocation_type'] = '2';
                $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                $data[$i]['updated_by'] = Auth::user()->id;
                $i++;
            }
        }
        RecruitToTrade::where('batch_id', $request->batch_id)->where('trade_id', $request->trade_id)->delete();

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

        $batchInfo = Batch::where('id', $request->batch_id)->first();

        $tradeInfo = Trade::where('id', $request->trade_id)->first();


                // list of recruit assigned in the selected squad
        $targetArr = RecruitToTrade::join('recruit','recruit.id','recruit_to_trade.recruit_id')
                                        ->where('recruit.batch_id', $request->batch_id)
                                        ->where('recruit_to_trade.trade_id', $request->trade_id)
                                        ->leftJoin('trades','trades.id','recruit_to_trade.trade_id')
                                        ->select('recruit_to_trade.*','trades.name As trade_name','recruit.*')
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
