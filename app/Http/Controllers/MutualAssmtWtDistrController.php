<?php

namespace App\Http\Controllers;

use App\Models\CharacterAssmtWtDistr;
use App\Models\ModuleWtDistr;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\MutualAssmtWtDistr;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class MutualAssmtWtDistrController extends Controller
{
    //


    public function index(Request $request){

        $trainingYearList = TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        //if no active training year, get an message
        $moduleList = null;
        if (empty($trainingYearList)) {
            $void['header'] = __('label.CHARACTER_ASSMT_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {
            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + $trainingYearList;
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        return view("mutualAssmtWtDistr.index")->with(compact('trainingYearList', 'batchList', 'moduleList'));

    }
    public function getBatch(Request $request)
    {
        $batchList = RecruitBatch::where('status', '!=', '0')
            ->where('training_year_id', $request->training_year_id)
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $view = view('mutualAssmtWtDistr.getBatch', compact('batchList'))->render();
            return response()->json(['html' => $view]);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.THERE_IS_NO_ACTIVE_BATCH')), 404);
        }
    }
    public function getData(Request $request) {

        $moduleInfo = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
        ->where('module_wt_distr.batch_id', $request->batch_id)
        ->where('module.observation_type', '2')
        ->select('module.id', 'module.name')
        ->first();
     $characterAssmtInfo = CharacterAssmtWtDistr::join('character_assessment', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
        ->where('character_assmt_wt_distr.batch_id', $request->batch_id)
        ->where('character_assmt_wt_distr.character_assessment_id', 4)
        ->select('character_assessment.name', 'character_assessment.id', 'character_assmt_wt_distr.weight')->first();


        if (empty($characterAssmtInfo->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_ASSMT_WT_NOT_SET')), 401);
        }

        // //dependency check Mark input
        $mutualAssmtMarkingLock =  MutualAssessmentMarkingLock::where('batch_id',$request->batch_id)->where('center_id',1)->first();
        $msg = '';
        $disabled = '';
        if (!empty($mutualAssmtMarkingLock)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.MUTUAL_ASSMT_WT_DISTR') . '.';
            $disabled = 'disabled';
        }
        // //End dependency check Mark input

        $totalWt = RecruitBatch::select('total_wt')->where('id', $request->batch_id)->first();
        $previousData = MutualAssmtWtDistr::where('batch_id', $request->batch_id)->first();

        $view = view('mutualAssmtWtDistr.getMutualAssmt', compact('moduleInfo','characterAssmtInfo', 'totalWt', 'previousData' , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request){

        $mutualAssmtTotalWt= $request->obsn_total_wt;
        $totalWt= $request->total_wt;

        $term1Wt = $request->weight_t1;
        $term2Wt = $request->weight_t2;

        if ($mutualAssmtTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.MUTUAL_ASSMT_TOTAL_WT_SHOULD_BE') . $mutualAssmtTotalWt), 401);
        }

        $errorArr=[];

        if($term1Wt < 0){
        $errorArr[1] = __('label.TERM_1_WT_NOT_PUT');
        }

        if($term2Wt < 0){
            $errorArr[2] = __('TERM_2_WT_NOT_PUT');
        }
        if (!empty($errorArr)) {
            return Response::json(array('success' => false, 'message' => $errorArr), 400);
        }

        MutualAssmtWtDistr::where(['batch_id' => $request->batch_id, 'module_id' => $request->module_id])->delete();

        $target = new MutualAssmtWtDistr;
        $target->batch_id = $request->batch_id;
        $target->module_id = $request->module_id;
        $target->character_assessment_id = $request->character_assessment_id;
        $target->term1_weight = $term1Wt;
        $target->term2_weight = $term2Wt;
        $target->updated_at = date('Y-m-d H:i:s');
        $target->updated_by = Auth::user()->id;
        if ($target->save()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }
    public function remove(Request $request) {

        $update = MutualAssmtWtDistr::where('batch_id', $request->batch_id)
        ->where('module_id', $request->module_id)
        ->where('character_assessment_id',$request->character_assessment_id)
        ->update(['term1_weight' => null,'term2_weight'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MUTUAL_ASSMT_WT_DISTR_COULD_NOT_DELETED')), 401);
        }

    }

}
