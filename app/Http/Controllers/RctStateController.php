<?php

namespace App\Http\Controllers;

use App\Models\AbsentRecord;
use App\Models\BonusPenaltyWtDistr;
use App\Models\PenaltyWtDistr;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\TermToBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RctState;
use App\Models\PlatoonToBatch;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class RctStateController extends Controller {

    public function index(Request $request) {

        $activeTrainingYear = TrainingYear::where('status', '1')->first();

        if (blank($activeTrainingYear)) {
            $void['header'] = __('label.RCT_STATE');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $activeBatch = RecruitBatch::where('status', '1')
                                        ->where('training_year_id', $activeTrainingYear->id)->first();

        $activeTerm = TermToBatch::join('term', 'term.id', 'term_to_batch.term_id')
                                        ->where('term_to_batch.batch_id', $activeBatch->id)
                                        ->where('term_to_batch.active', '1')
                                        ->select('term.name', 'term.id')
                                        ->first();


        $platoonArr = PlatoonToBatch::join('platoon', 'platoon.id', '=', 'platoon_to_batch.platoon_id')
                                    ->where('platoon_to_batch.center_id', 1)
                                    ->where('platoon_to_batch.batch_id', $activeBatch->id)
                                    ->where('platoon.status', '1')
                                    ->get()
                                    ->toArray();

        if (!empty($platoonArr)) {
            foreach ($platoonArr as $platoon) {
                $platoonListArr[$platoon['id']] = $platoon['name'];
            }
        }

        $platoonListArr = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonListArr;
        return view('rctState.index')->with(compact('activeTrainingYear', 'activeBatch', 'activeTerm', 'platoonListArr'));
    }

    public function stateSave(Request $request) {

        // dd($request->all());
        $request->validate([
            'state_date' => ['required', 'date'],
        ]);

        $request->merge([
            'center_id' => 1,
            'status' => $request->save_as_draft ? '0' : '1',
        ]);

        DB::beginTransaction();
        try {
            RctState::updateOrCreate($request->only(['batch_id', 'term_id', 'center_id', 'platoon_id', 'state_date']),
                                    ['info' => json_encode($request->rct_state),'status' => $request->status]);

            $absentPenalty = PenaltyWtDistr::where('batch_id',$request->batch_id)
                                            ->where('category_id',1); //for absent penalty

            if($request->term_id==1){
                $absentPenalty = $absentPenalty->value('term1_wt');
            }
            else if($request->term_id ==2){
                $absentPenalty = $absentPenalty->value('term2_wt');
            }

            $recStateInfoCollection = RctState::whereBatchId($request->batch_id)
                                                ->whereTermId($request->term_id)
                                                ->wherePlatoonId($request->platoon_id)
                                                ->get(['info'])
                                                ->transform(function($value, $index){
                                                    $appended = Arr::map(json_decode($value->info, true), function($value, $index){
                                                        $value['rect_id'] = $index;
                                                        return $value;
                                                    });
                                                    return $appended;
                                                })
                                                ->flatten(1) /* [['rect_id'=>'xxx', 'parade_state'=>'x', 'remarks'=>'x'],[]] */
                                                ->groupBy('rect_id')
                                                ->map(function($value, $index) use($absentPenalty, $request){
                                                    return [
                                                        'batch_id' => $request->batch_id,
                                                        'term_id' => $request->term_id,
                                                        'platoon_id' => $request->platoon_id,
                                                        'rect_id' => $index,
                                                        'total_absent_days' => $value->whereNotIn('parade_state', array_keys(Helper::paradeStates('present')) )->count(),
                                                        'total_weight' => $value->whereNotIn('parade_state', array_keys(Helper::paradeStates('present')) )->count()*$absentPenalty,

                                                        'created_at' => date('Y-m-d H:i:s'),
                                                        'created_by' => $request->user()->id,
                                                        'updated_at' => date('Y-m-d H:i:s'),
                                                        'updated_by' => $request->user()->id,
                                                    ];
                                                })
                                                ->values()->all();

            // dd($recStateInfoCollection);

            AbsentRecord::upsert($recStateInfoCollection, ['term_id', 'rect_id'], ['total_absent_days', 'total_weight', 'created_at', 'created_by', 'updated_at', 'updated_by']);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return Response::json(['success' => false, 'message' => __('label.SOMETHING_WENT_WRONG') ], 400);
        }

        return Response::json(['success' => true, 'message' => $request->save_as_draft ? 'Successfully saved as Draft' : 'Successfully locked' ], 200);
    }

    public function getRecruitState(Request $request) {
        // dd($request->all());
        $activeTerm = TermToBatch::join('term','term.id','term_to_batch.term_id')
                                        ->where('term_to_batch.batch_id', RecruitBatch::where('status', '1')->value('id'))
                                        ->where('term_to_batch.active','1')
                                        ->select('term.name','term.id')->first();

        $prevDataInfo = RctState::leftJoin('users', 'users.id', 'rct_state.unlock_request_by')
                                ->leftJoin('rank', 'rank.id', 'users.rank_id')
                                ->where('rct_state.batch_id', $request->batch_id)
                                ->where('rct_state.term_id', $activeTerm->id)
                                ->where('rct_state.center_id', 1)
                                ->where('rct_state.platoon_id', $request->platoon_id)
                                ->where('rct_state.state_date', $request->state_date)
                                ->firstOr(['rct_state.*', 'users.full_name', 'users.official_name', 'rank.code as rank'], function(){
                                    return (object) array_fill_keys(Schema::getColumnListing('rct_state'), null);
                                });
        // dd($prevDataInfo);
        $prevDataInfo->info = RecruitToPlatoon::join('recruit', 'recruit.id', 'recruit_to_platoon.recruit_id')
                                    ->join('arms_service', 'arms_service.id', 'recruit.arms_svc_id')
                                    ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                    ->where('recruit_to_platoon.center_id', 1)
                                    ->where('recruit_to_platoon.term_id', $activeTerm->id)
                                    ->where('recruit_to_platoon.platoon_id', $request->platoon_id)
                                    ->where('recruit.status', '1')
                                    ->where('recruit.drop_status', '0')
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


        $rctStateArr = Helper::paradeStates('flatten');

        // dd($prevDataInfo);
        $html = view('rctState.showRecruit', compact('prevDataInfo', 'rctStateArr'))->render();
        return response()->json(['html' => $html]);
    }



    public function unlockRequest(Request $request) {

        //   dd($request->all());

        $activeTermInfo = $this->getActiveTerm($request->batch_id);
        $errorMsg = '';
        // if (!empty($activeTermInfo)) {
        //     $platoonInfo = $this->getPlatoon($request->batch_id, $activeTermInfo->term_id);
        // } else {
        //     $errorMsg = __('label.THERE_IS_NO_ACTIVE_TARM');
        // }

        if(!empty($errorMsg)){
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => $errorMsg), 401);
        }
        $target = RctState::where('batch_id', $request->batch_id)
                ->where('state_date', $request->state_date)
                ->where('platoon_id', $request->platoon_id)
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
                ->join('recruit_batch', 'recruit_batch.id', '=', 'rct_state.batch_id')
                ->join('platoon', 'platoon.id', '=', 'rct_state.platoon_id')
                // ->where('rct_state.center_id', 1)
                ->where('rct_state.status', '2')
                ->select('rct_state.*', 'users.full_name', 'users.official_name'
                        , 'rank.code as rank', 'recruit_batch.name as batch'
                        , 'platoon.name as platoon')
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
    private function getRecruit($batchId = null, $termId = null, $platoonId = null, $dateOfState = null) {
        $previousDataArr = $prevDataInfo = '';
        $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit_to_platoon.batch_id', $batchId)
                ->where('recruit_to_platoon.center_id', 1)
                ->where('recruit_to_platoon.term_id', $termId)
                ->where('recruit_to_platoon.platoon_id', $platoonId)
                ->where('recruit.status', '1')
                ->where('recruit.drop_status', '0')
                ->select('recruit.*', 'arms_service.code as arms_service')
                ->get();

        // get previous data
        $prevDataInfo = RctState::leftjoin('users', 'users.id', '=', 'rct_state.unlock_request_by')
                ->leftjoin('rank', 'rank.id', '=', 'users.rank_id')
                ->where('rct_state.batch_id', $batchId)
                ->where('rct_state.center_id', 1)
                ->where('rct_state.platoon_id', $platoonId)
                ->where('rct_state.state_date', $dateOfState)
                ->select('rct_state.*', 'users.full_name', 'users.official_name', 'rank.code as rank')
                ->first();
        //echo '<pre>';        print_r($prevDataInfo->toArray());exit;
        if (!empty($prevDataInfo)) {
            $previousDataArr = json_decode($prevDataInfo->info,true);
        }
        return $targetArr = ['recruit' => $recruitArr, 'previousDataArr' => $previousDataArr, 'prevDataInfo' => $prevDataInfo];
    }

    // this function reuse with this controller for getting platoon


    private function getPlatoon($batchId = null, $termId = null) {

        // get platoon list, thats Pl Cmdr allready assigned
        $platoonInfo = RecruitToPlatoon::join('platoon', 'platoon.id', '=', 'recruit_to_platoon.platoon_id')
                ->where('recruit_to_platoon.batch_id', $batchId)
                ->where('recruit_to_platoon.center_id', 1)
                ->where('recruit_to_platoon.term_id', $termId)
                ->first();

        return $platoonInfo;
    }



    // this function reuse with this controller for getting active Term
    private function getActiveTerm($batchId = null) {


        $activeTermInfo = TermToBatch::join('recruit_to_platoon', function($join) use($batchId) {
            $join->on('recruit_to_platoon.batch_id', '=', 'term_to_batch.batch_id')
            ->on('recruit_to_platoon.center_id', '=', 'term_to_batch.center_id')
            ->on('recruit_to_platoon.term_id', '=', 'term_to_batch.term_id')
            ->where('recruit_to_platoon.center_id', 1)
            // ->where('pl_cmdr_to_platoon.pl_cmdr_id', Auth::user()->id)
            ->where('recruit_to_platoon.batch_id', $batchId);
        })
        ->where('term_to_batch.active', '1')
        ->select('term_to_batch.term_id')->first();

        // dd($activeTermInfo);
        return $activeTermInfo;
    }

}
