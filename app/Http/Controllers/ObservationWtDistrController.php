<?php

namespace App\Http\Controllers;

use App\Models\BnComdObservationMarkingLock;
use App\Models\ComdtObservationMarkingLock;
use App\Models\DyComdtObservationMarkingLock;
use Validator;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\Module;
use App\Models\ModuleWtDistr;
use App\Models\ObservationWtDistr;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class ObservationWtDistrController extends Controller {

    public function index(Request $request) {
        $trainingYearList = TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        //if no active training year, get an message
        $moduleList=null;
        if (empty($trainingYearList)) {
            $void['header'] = __('label.OBSERVATION_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {
            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + $trainingYearList;
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        return view('observationWtDistr.index')->with(compact('trainingYearList', 'batchList', 'moduleList'));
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
        $moduleInfo = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                ->where('module_wt_distr.batch_id', $request->batch_id)
                ->where('module.observation_type', '1')
                ->select('module.id', 'module.name', 'module_wt_distr.weight')
                ->first();
        $totalDstrWt = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                ->select(DB::raw('sum(module_wt_distr.weight) as total_dstr_wt'))
                ->where('module_wt_distr.batch_id', $request->batch_id)
                ->where('module.observation_type', '0')
                ->first();

        //dependency check Mark input
        $bnComdObsnMarkingLock = BnComdObservationMarkingLock::where('batch_id', $request->batch_id)->where('center_id',1)->first();
        $dyComdtObsnMarkingLock = DyComdtObservationMarkingLock::where('batch_id', $request->batch_id)->where('center_id',1)->first();
        $comdtObservationMarkingLock =ComdtObservationMarkingLock::where('batch_id', $request->batch_id)->where('center_id',1)->first();
        $msg = '';
        $disabled = '';
        if (!empty($bnComdObsnMarkingLock) || !empty($dyComdtObsnMarkingLock) || !empty($comdtObservationMarkingLock)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.OBSERVATION_WT_DISTR') . '.';
            $disabled = 'disabled';
        }
        //End dependency check Mark input

        $totalWt = RecruitBatch::select('total_wt')->where('id', $request->batch_id)->first();
        $previousData = ObservationWtDistr::where('batch_id', $request->batch_id)->first();

        $view = view('observationWtDistr.getModule', compact('moduleInfo', 'totalDstrWt', 'totalWt', 'previousData'
                        , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request) {
        $obsnTotalWt = $request->obsn_total_wt;
        $totalWt = $request->total_wt;

        // Start error msg
        $error = [];
        if ($obsnTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.OBSERVATION_TOTAL_WT_SHOULD_BE') . $obsnTotalWt), 401);
        }
        if (empty($request->bn_comd_term1_weight))  {
        $error[1] = __('label.BN_COMD_TERM_1_WT_NOT_PUT');
        }
        if (empty($request->bn_comd_term2_weight)) {
        $error[2] = __('label.BN_COMD_TERM_2_WT_NOT_PUT');
        }
        if (empty($request->dy_comdt_term1_weight)){
        $error[3] = __('label.DY_COMDT_TERM_1_WT_NOT_PUT');
        }
        if (empty($request->dy_comdt_term2_weight)){
        $error[4] = __('label.DY_COMDT_TERM_2_WT_NOT_PUT');
        }
        if (empty($request->comdt_term1_weight)){
        $error[5] = __('label.COMDT_TERM_1_WT_NOT_PUT');
        }
        if (empty($request->comdt_term2_weight)){
        $error[6] = __('label.COMDT_TERM_2_WT_NOT_PUT');
        }



        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }


        //End error msg

        ObservationWtDistr::where(['batch_id' => $request->batch_id, 'module_id' => $request->module_id])->delete();

        $target = new ObservationWtDistr;
        $target->batch_id = $request->batch_id;
        $target->module_id = $request->module_id;
        $target->comdt_term1_weight = $request->comdt_term1_weight;
        $target->comdt_term2_weight = $request->comdt_term2_weight;
        $target->dy_comdt_term1_weight = $request->dy_comdt_term1_weight;
        $target->dy_comdt_term2_weight = $request->dy_comdt_term2_weight;
        $target->bn_comd_term1_weight = $request->bn_comd_term1_weight;
        $target->bn_comd_term2_weight = $request->bn_comd_term2_weight;
        $target->updated_at = date('Y-m-d H:i:s');
        $target->updated_by = Auth::user()->id;
        if ($target->save()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }

    public function remove(Request $request) {

        $target = ObservationWtDistr::where('batch_id', $request->batch_id)->first();
        if (empty($target)) {
            return Response::json(array('success' => false, 'message' => __("label.INVALID_DATA_ID")), 404);
        }

        if ($target->delete()) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.OBSERVATION_MKS_AND_WT_DISTR_COULD_NOT_DELETED')), 401);
        }
    }

}
