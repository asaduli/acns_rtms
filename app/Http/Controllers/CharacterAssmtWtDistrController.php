<?php

namespace App\Http\Controllers;

use App\Models\CharacterAssmtWtDistr;
use App\Models\ModuleWtDistr;
use App\Models\MutualAssessmentMarkingLock;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class CharacterAssmtWtDistrController extends Controller
{
    //
    public function index(Request $request) {
        $trainingYearList = TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        //if no active training year, get an message
        $moduleList=null;
        if (empty($trainingYearList)) {
            $void['header'] = __('label.CHARACTER_ASSMT_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {
            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + $trainingYearList;
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        return view('characterAssmtWtDistr.index')->with(compact('trainingYearList', 'batchList', 'moduleList'));
    }

    public function getBatch(Request $request) {
        $batchList = RecruitBatch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $view = view('characterAssmtWtDistr.getBatch', compact('batchList'))->render();
            return response()->json(['html' => $view]);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.THERE_IS_NO_ACTIVE_BATCH')), 404);
        }
    }

    public function getCharacter(Request $request) {


        $moduleInfo = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                ->where('module_wt_distr.batch_id', $request->batch_id)
                ->where('module.observation_type', '2')
                ->select('module.id', 'module.name', 'module_wt_distr.weight')
                ->first();
        $totalDstrWt = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                ->select(DB::raw('sum(module_wt_distr.weight) as total_dstr_wt'))
                ->where('module_wt_distr.batch_id', $request->batch_id)
                ->where('module.observation_type', '0')
                ->first();


                if (empty($moduleInfo->weight)) {
                    return Response::json(array('success' => false, 'message' => __('label.MODULE_WT_NOT_SET')), 401);
                }

        //dependency check Mark input

        $mutualAssmtMarkingLock =  MutualAssessmentMarkingLock ::where('batch_id',$request->batch_id)->where('center_id',1)->first();
        $msg = '';
        $disabled = '';
        if (!empty($mutualAssmtMarkingLock)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.CHARACTER_ASSESSMENT_WT_DISTR') . '.';
            $disabled = 'disabled';
        }
        // //End dependency check Mark input

        $totalWt = RecruitBatch::select('total_wt')->where('id', $request->batch_id)->first();
        $previousData = CharacterAssmtWtDistr::join('character_assessment','character_assessment.id','character_assmt_wt_distr.character_assessment_id')
                                              ->select('character_assmt_wt_distr.character_assessment_id as id','character_assmt_wt_distr.weight','character_assessment.name')
                                              ->where('batch_id', $request->batch_id)->get();
          if($previousData->isEmpty()){
            $previousData=CharacterAssmtWtDistr::rightJoin('character_assessment','character_assessment.id','character_assmt_wt_distr.character_assessment_id')
                                                 ->select('character_assessment.name','character_assessment.id','character_assmt_wt_distr.weight')
                                                 ->where('character_assessment.status','1')->get();

          }

        $view = view('characterAssmtWtDistr.getCharacter', compact('moduleInfo', 'totalDstrWt', 'totalWt', 'previousData'
                        , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request) {

        $characterAssmtTotalWt = $request->character_assessment_total_wt;
        $totalWt = $request->total_wt;
        $weightArr=$request->weight;


        // Start error msg
        $error = [];
        if ($characterAssmtTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_ASSMT_TOTAL_WT_SHOULD_BE') . $characterAssmtTotalWt), 401);
        }


        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }
        //End error msg
        $data = [];
        $i = 0;
        if (!empty($weightArr)) {
            foreach ($weightArr as $character_id => $weight) {
                if (!empty($weight)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['module_id'] = $request->module_id;
                    $data[$i]['character_assessment_id'] = $character_id;
                    $data[$i]['weight'] = $weight;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                CharacterAssmtWtDistr::where(['batch_id' => $request->batch_id, 'module_id' => $request->module_id,'character_assessment_id'=> $character_id])->delete();

                }
                $i++;
            }


        }
        if (CharacterAssmtWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }

    public function remove(Request $request) {

        $update = CharacterAssmtWtDistr::where('batch_id', $request->batch_id)
        ->where('module_id', $request->module_id)
        ->update(['weight' => null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_ASSMT_MKS_AND_WT_DISTR_COULD_NOT_DELETED')), 401);
        }

    }
}
