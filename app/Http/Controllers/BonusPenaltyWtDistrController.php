<?php

namespace App\Http\Controllers;

use App\Models\BonusPenaltyWtDistr;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class BonusPenaltyWtDistrController extends Controller
{
    //
    public function index(Request $request)
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.TERM_TO_PARTICULAR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $activeBatchInfo = RecruitBatch::where('status', '1')
            ->where('training_year_id', $activeTrainingYearInfo->id)->first();


       $prevDataArr = BonusPenaltyWtDistr::where('batch_id', $activeBatchInfo->id)->first();

       $disableCell=[];


        return view('bonusPenaltyWtDistr.index')->with(compact('activeTrainingYearInfo', 'activeBatchInfo','disableCell','prevDataArr'));
    }
    public function save(Request $request){
        $error = [];
        if (empty($request->first_place_wt))  {
        $error[0] = __('label.FIRST_PLACE_IN_COMPETITION_WT_NOT_PUT');
        }
        if (empty($request->participation_wt)) {
        $error[1] = __('label.PARTICIPATION_IN_COMPETITION_WT_NO_PUT');
        }
        if (empty($request->absent_wt)){
        $error[2] = __('label.ABSENT_IN_CLASS_WT_NOT_PUT');
        }
        if (empty($request->imprisonment_wt)){
        $error[3] = __('label.IMPRISONMENT_WT_NOT_PUT');
        }
        if (empty($request->character_warning_wt)){
        $error[4] = __('label.CHARACTER_WARNING_WT_NOT_PUT');
        }
        if (empty($request->extra_drill_wt)){
        $error[5] = __('label.EXTRA_DRILL_WT_NOT_PUT');
        }

        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        //End error msg

        BonusPenaltyWtDistr::where('batch_id',$request->batch_id)->where('center_id',1)->delete();

        $target = new   BonusPenaltyWtDistr;
        $target->batch_id = $request->batch_id;
        $target->center_id = 1;
        $target->first_place_bonus = $request->first_place_wt;
        $target->participation_bonus = $request->participation_wt;
        $target->absent_penalty = $request->absent_wt;
        $target->imprisonment_penalty = $request->imprisonment_wt;
        $target->character_warning_penalty = $request->character_warning_wt;
        $target->extra_drill_penalty = $request->extra_drill_wt;
        $target->updated_at = date('Y-m-d H:i:s');
        $target->updated_by = Auth::user()->id;
        if ($target->save()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.WT_COULD_NOT_SET')), 401);
        }

    }

    public function remove(Request $request) {

        $update = BonusPenaltyWtDistr::where('batch_id', $request->batch_id)
        ->where('center_id', 1)
        ->update(['first_place_bonus' => null,'participation_bonus'=>null,'absent_penalty'=>null,'imprisonment_penalty'=>null,'character_warning_penalty'=>null,'extra_drill_penalty'=>null]);
        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.BONUS_PENALTY_WT_COULD_NOT_REMOVED')), 401);
        }

    }

}
