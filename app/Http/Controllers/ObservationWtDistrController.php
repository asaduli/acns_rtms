<?php

namespace App\Http\Controllers;


use Validator;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\ModuleWtDistr;
use App\Models\ObservationWtDistr;
use App\Models\Observer;
use Response;
use Auth;
use DB;
use Illuminate\Http\Request;

class ObservationWtDistrController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.CHARACTER_ASSESSMENT_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        
        $moduleList=[];
        return view('observationWtDistr.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList'));
    }

    public function getBatch(Request $request) {
        $batchList = Batch::where('status', '!=', '0')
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

        $observerList = Observer::where('status','1')->orderBy('order','asc')->pluck('name','id');
        $moduleInfo = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                ->where('module_wt_distr.batch_id', $request->batch_id)
                ->where('module.observation_type', '1')
                ->select('module.id', 'module.name', 'module_wt_distr.weight')
                ->first();

         $totalDstrWt  = [];      
        // $totalDstrWt = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
        //         ->select(DB::raw('sum(module_wt_distr.weight) as total_dstr_wt'))
        //         ->where('module_wt_distr.batch_id', $request->batch_id)
        //         ->where('module.observation_type', '0')
        //         ->first();

        //dependency check Mark input

        $msg = '';
        $disabled = '';
        // if (!empty($bnComdObsnMarkingLock) || !empty($dyComdtObsnMarkingLock) || !empty($comdtObservationMarkingLock)) {
        //     $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.OBSERVATION_WT_DISTR') . '.';
        //     $disabled = 'disabled';
        // }
        //End dependency check Mark input

        $totalWt = Batch::select('total_wt')->where('id', $request->batch_id)->first();
        $previousData = ObservationWtDistr::where('batch_id', $request->batch_id)->get()->keyBy('observer_id')->map(function($item, $key){
                                                return ['marks'=>$item->mark,'weight'=>$item->weight];
                                            });

                             

        $view = view('observationWtDistr.getModule', compact('observerList','moduleInfo', 'totalDstrWt', 'totalWt', 'previousData'
                        , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request) {


        // $obsnTotalWt = $request->obsn_total_wt;
        // $totalWt = $request->total_wt;

        $observerList = Observer::where('status','1')->orderBy('order','asc')->pluck('name','id');
   

        $markArr = $request->mark;
        $weightArr = $request->weight;

        

          // Start error msg
          $error = [];
          foreach ($weightArr as $observerId=> $weight) {
              if (empty($weight) && empty($markArr[$observerId])) {
                  $error[$observerId] = $observerList[$observerId] . ' ' . __('label.MKS_AND_WT_NOT_PUT');
              } else if (empty($weight)) {
                  $error[$observerId] = $observerList[$observerId] . ' ' . __('label.WT_NOT_PUT');
              } else if (empty($markArr[$observerId])) {
                  $error[$observerId] = $observerList[$observerId] . ' ' . __('label.MKS_NOT_PUT');
              }
          }
        // if ($obsnTotalWt != $totalWt) {
        //     return Response::json(array('success' => false, 'message' => __('label.OBSERVATION_TOTAL_WT_SHOULD_BE') . $obsnTotalWt), 401);
        // }
       
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }


        //End error msg

        ObservationWtDistr::where(['batch_id' => $request->batch_id, 'module_id' => $request->module_id])->delete();
 
      
        $i =0;
        $data = [];
        foreach($observerList As $observerId=>$name){

           $data[$i]['batch_id']=$request->batch_id;
           $data[$i]['module_id']=$request->module_id;
           $data[$i]['observer_id']=$observerId;
           $data[$i]['mark'] = isset($markArr[$observerId]) ? $markArr[$observerId]:null;
           $data[$i]['weight'] = isset($weightArr[$observerId]) ? $weightArr[$observerId]:null;
           $data[$i]['updated_at'] =  date('Y-m-d H:i:s');
           $data[$i]['updated_by'] = Auth::user()->id;
           $i++;

        }

        if (ObservationWtDistr::insert($data)) {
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
