<?php

namespace App\Http\Controllers;

use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\TermToBatch;
use App\Models\RecruitToSquad;
use App\Models\RctState;
use App\Models\SquadToBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class RctStateController extends Controller {

    public function index(Request $request) {

        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        // if (blank($activeTrainingYear)) {
        //     $void['header'] = __('label.RCT_STATE');
        //     $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
        //     return view('layouts.void', compact('void'));
        // }

        $activeBatch = Batch::where('status', '1')
                                        ->where('training_year_id', $activeTrainingYear->id)->first();

        $activeTerm = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                        ->where('term_to_batch.batch_id', $activeBatch->id)
                                        ->where('term_to_batch.active', '1')
                                        ->select('term.name', 'term.id')
                                        ->first();


        $squadArr = SquadToBatch::join('squad', 'squad.id', '=', 'squad_to_batch.squad_id')
                                    ->where('squad_to_batch.center_id', 1)
                                    ->where('squad_to_batch.batch_id', $activeBatch->id)
                                    ->where('squad.status', '1')
                                    ->pluck('name', 'squad.id')
                                    ->toArray();

        $squadListArr = ['0' => __('label.SELECT_SQUAD_OPT')] + $squadArr;
        return view('rctState.index')->with(compact('activeTrainingYear', 'activeBatch', 'activeTerm', 'squadListArr'));
    }

    public function getRecruitState(Request $request) {
        // dd($request->all());
        $activeTerm = TermToBatch::join('term','term.id','term_to_batch.term_id')
                                        ->where('term_to_batch.batch_id', Batch::where('status', '1')->value('id'))
                                        ->where('term_to_batch.active','1')
                                        ->select('term.name','term.id')->first();

        $prevDataInfo = RctState::leftJoin('users', 'users.id', 'rct_state.unlock_request_by')
                                ->leftJoin('rank', 'rank.id', 'users.rank_id')
                                ->where([['rct_state.batch_id', $request->batch_id], ['rct_state.term_id', $activeTerm->id]])
                                // ->where()
                                // ->where('rct_state.center_id', 1)
                                // ->where()
                                ->where([['rct_state.state_date', $request->state_date], ['rct_state.squad_id', $request->squad_id]])
                                ->firstOr(['rct_state.*', 'users.full_name', 'users.official_name', 'rank.code as rank'], function(){
                                    return (object) array_fill_keys(Schema::getColumnListing('rct_state'), null);
                                });
        // dd($prevDataInfo);
        $prevDataInfo->info = RecruitToSquad::join('recruit', 'recruit.id', 'recruit_to_squad.recruit_id')
                                             ->leftJoin('drop_logs', function($join) {
                                                 $join->on('drop_logs.recruit_id', 'recruit.id');
                                                 
                                            })
                                    ->whereNull('drop_logs.status')
                                    ->where([['recruit_to_squad.batch_id', $request->batch_id], ['recruit_to_squad.term_id', $activeTerm->id]])
                                    ->where('recruit_to_squad.squad_id', $request->squad_id)
                                    ->where('recruit.status', '1')
                                    // ->where('recruit.drop_status', '0')
                                    ->get(['recruit.id', 'recruit.recruit_no', 'recruit.army_no','recruit.full_name', 'recruit.photo'])
                                    ->transform(function($value, $index) use($prevDataInfo){
                                        $paradeState = json_decode(optional($prevDataInfo)->info);
                                        $value->rct_state = (object) [
                                                                'state' => $paradeState ? $paradeState->{$value->id}->parade_state : 1, /* default to present parade state */
                                                                'remarks' => $paradeState ? $paradeState->{$value->id}->remarks :null,
                                                            ];
                                        return $value;
                                    })
                                    ->keyBy('id');


        // $rctStateArr = Helper::paradeStates('flatten');
        $batch = Batch::with(['paradeStateParameters' => fn($query) => $query->orderBy('order')])->find($request->batch_id);
        // dd($batch->paradeStateParameters->pluck('pivot')->keyBy('parade_state_parameter_id')->toArray());

        // dd($prevDataInfo);
        $html = view('rctState.showRecruit', compact('prevDataInfo', 'batch'))->render();
        return response()->json(['html' => $html]);
    }

    public function stateSave(Request $request) {
        $request->validate([
            'batch_id' => 'required',
            'state_date' => ['required', 'date'],
            'squad_id' => 'required',
            'rct_state' => 'required|array'
        ]);

        $request->merge([
            'center_id' => 1,
            'status' => $request->save_as_draft ? '0' : '1',
        ]);

        DB::beginTransaction();
        try {
            RctState::updateOrCreate($request->only(['batch_id', 'term_id', 'center_id', 'squad_id', 'state_date']),
                                    ['info' => json_encode($request->rct_state),'status' => $request->status]);

            // $absentPenalty = PenaltyWtDistr::where('batch_id',$request->batch_id)
            //                                 ->where('category_id',1); //for absent penalty

            // if($request->term_id==1){
            //     $absentPenalty = $absentPenalty->value('term1_wt');
            // }
            // else if($request->term_id ==2){
            //     $absentPenalty = $absentPenalty->value('term2_wt');
            // }

            // $recStateInfoCollection = RctState::whereBatchId($request->batch_id)
            //                                     ->whereTermId($request->term_id)
            //                                     ->whereSquadId($request->squad_id)
            //                                     ->get(['info'])
            //                                     ->transform(function($value, $index){
            //                                         $appended = Arr::map(json_decode($value->info, true), function($value, $index){
            //                                             $value['rect_id'] = $index;
            //                                             return $value;
            //                                         });
            //                                         return $appended;
            //                                     })
            //                                     ->flatten(1) /* [['rect_id'=>'xxx', 'parade_state'=>'x', 'remarks'=>'x'],[]] */
            //                                     ->groupBy('rect_id')
            //                                     ->map(function($value, $index) use($absentPenalty, $request){
            //                                         return [
            //                                             'batch_id' => $request->batch_id,
            //                                             'term_id' => $request->term_id,
            //                                             'squad_id' => $request->squad_id,
            //                                             'rect_id' => $index,
            //                                             'total_absent_days' => $value->whereNotIn('parade_state', array_keys(Helper::paradeStates('present')) )->count(),
            //                                             'total_weight' => $value->whereNotIn('parade_state', array_keys(Helper::paradeStates('present')) )->count()*$absentPenalty,

            //                                             'created_at' => date('Y-m-d H:i:s'),
            //                                             'created_by' => $request->user()->id,
            //                                             'updated_at' => date('Y-m-d H:i:s'),
            //                                             'updated_by' => $request->user()->id,
            //                                         ];
            //                                     })
            //                                     ->values()->all();

            // dd($recStateInfoCollection);

            // AbsentRecord::upsert($recStateInfoCollection, ['term_id', 'rect_id'], ['total_absent_days', 'total_weight', 'created_at', 'created_by', 'updated_at', 'updated_by']);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return Response::json(['success' => false, 'message' => __('label.SOMETHING_WENT_WRONG') ], 400);
        }

        return Response::json(['success' => true, 'message' => $request->save_as_draft ? __('label.SAVED_AS_DRAFT') : __('label.LOCKED') ], 200);
    }

    public function unlockRequest(Request $request) {

        //   dd($request->all());

        $activeTermInfo = $this->getActiveTerm($request->batch_id);
        $errorMsg = '';
        // if (!empty($activeTermInfo)) {
        //     $squadInfo = $this->getSquad($request->batch_id, $activeTermInfo->term_id);
        // } else {
        //     $errorMsg = __('label.THERE_IS_NO_ACTIVE_TARM');
        // }

        if(!empty($errorMsg)){
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => $errorMsg), 401);
        }
        $target = RctState::where('batch_id', $request->batch_id)
                ->where('state_date', $request->state_date)
                ->where('squad_id', $request->squad_id)
                ->first();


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
        $target->unlock_request_by = Auth::user()->id;
        $target->unlock_request_at = date('Y-m-d H:i:s');
        $target->unlock_message = $request->unlock_message;

        if ($target->save()) {
            return Response::json(['success' => true, 'message' => __('label.UNLOCK_REQUEST_HAS_BEEN_SENT_TO_ADMIN')], 200);
        }
    }

    public function unlockReqList(Request $request) {

        $targetArr = RctState::leftjoin('users', 'users.id', '=', 'rct_state.unlock_request_by')
                ->leftjoin('rank', 'rank.id', '=', 'users.rank_id')
                ->join('batches', 'batches.id', '=', 'rct_state.batch_id')
                ->join('squad', 'squad.id', '=', 'rct_state.squad_id')
                // ->where('rct_state.center_id', 1)
                ->where('rct_state.status', '2')
                ->select('rct_state.*', 'users.full_name', 'users.official_name'
                        , 'rank.code as rank', 'batches.name as batch'
                        , 'squad.name as squad')
                ->get()
                ->toArray();

        return view('rctState.showUnlockRequest')->with(compact('targetArr'));
    }

    public function unlock(Request $request) {
        $target = RctState::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '0';
            $target->unlock_message = NULL;
            $target->unlock_request_by = NULL;
            $target->unlock_request_at = NULL;
            $target->save();
            return Response::json(['success' => true], 200);
        }
    }

    public function deny(Request $request) {

        $target = RctState::find($request->id);
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        } else {
            $target->status = '1';
            $target->save();
            return Response::json(['success' => true], 200);
        }
    }

    // this function reuse with this controller
    // private function getRecruit($batchId = null, $termId = null, $squadId = null, $dateOfState = null) {
    //     $previousDataArr = $prevDataInfo = '';
    //     $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
    //             ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
    //             ->where('recruit_to_squad.batch_id', $batchId)
    //             ->where('recruit_to_squad.center_id', 1)
    //             ->where('recruit_to_squad.term_id', $termId)
    //             ->where('recruit_to_squad.squad_id', $squadId)
    //             ->where('recruit.status', '1')
    //             ->where('recruit.drop_status', '0')
    //             ->select('recruit.*', 'arms_service.code as arms_service')
    //             ->get();

    //     // get previous data
    //     $prevDataInfo = RctState::leftjoin('users', 'users.id', '=', 'rct_state.unlock_request_by')
    //             ->leftjoin('rank', 'rank.id', '=', 'users.rank_id')
    //             ->where('rct_state.batch_id', $batchId)
    //             ->where('rct_state.center_id', 1)
    //             ->where('rct_state.squad_id', $squadId)
    //             ->where('rct_state.state_date', $dateOfState)
    //             ->select('rct_state.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
    //             ->first();
    //     //echo '<pre>';        print_r($prevDataInfo->toArray());exit;
    //     if (!empty($prevDataInfo)) {
    //         $previousDataArr = json_decode($prevDataInfo->info,true);
    //     }
    //     return $targetArr = ['recruit' => $recruitArr, 'previousDataArr' => $previousDataArr, 'prevDataInfo' => $prevDataInfo];
    // }

    // this function reuse with this controller for getting squad
    // private function getSquad($batchId = null, $termId = null) {

    //     // get squad list, thats Pl Cmdr allready assigned
    //     $squadInfo = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
    //             ->where('recruit_to_squad.batch_id', $batchId)
    //             ->where('recruit_to_squad.center_id', 1)
    //             ->where('recruit_to_squad.term_id', $termId)
    //             ->first();

    //     return $squadInfo;
    // }



    // this function reuse with this controller for getting active Term
    private function getActiveTerm($batchId = null) {


        $activeTermInfo = TermToBatch::join('recruit_to_squad', function($join) use($batchId) {
            $join->on('recruit_to_squad.batch_id', '=', 'term_to_batch.batch_id')
            ->on('recruit_to_squad.center_id', '=', 'term_to_batch.center_id')
            ->on('recruit_to_squad.term_id', '=', 'term_to_batch.term_id')
            ->where('recruit_to_squad.center_id', 1)
            // ->where('pl_cmdr_to_squad.pl_cmdr_id', Auth::user()->id)
            ->where('recruit_to_squad.batch_id', $batchId);
        })
        ->where('term_to_batch.active', '1')
        ->select('term_to_batch.term_id')->first();

        // dd($activeTermInfo);
        return $activeTermInfo;
    }

}
