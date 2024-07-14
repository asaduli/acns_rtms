<?php

namespace App\Http\Controllers;

use App\Models\InstructorTraitWtSetup;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class InstructorTraitWtSetupController extends Controller
{
    //

    public function index(){

        
        $trainingYearList = TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        //if no active training year, get an message

        if (empty($trainingYearList)) {
            $void['header'] = __('label.CHARACTER_ASSMT_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        } else {
            $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + $trainingYearList;
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        return view("instructorTraitWtSetup.index")->with(compact('trainingYearList', 'batchList'));
        
    }

    public function getBatch(Request $request)  {
        
        $batchList = RecruitBatch::where('status', '!=', '0')
        ->where('training_year_id', $request->training_year_id)
        ->orderBy('id', 'desc')
        ->pluck('name', 'id')->toArray();
    if (!empty($batchList)) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
        $view = view('instructorTraitWtSetup.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    } else {
        return Response::json(array('success' => false, 'message' => __('label.THERE_IS_NO_ACTIVE_BATCH')), 404);
    }
    }
    public function getData(Request $request) {



        // //dependency check Mark input
       
        $msg = '';
        $disabled = '';
        if (!empty($msg)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.INSTR_TRAIT_ASSMT_WT_SETUP') . '.';
            $disabled = 'disabled';
        }
        // //End dependency check Mark input

        $previousData =InstructorTraitWtSetup::where('batch_id',$request->batch_id)->first() ;

        $view = view('instructorTraitWtSetup.getData', compact('previousData' , 'msg', 'disabled'))->render();
        return response()->json(['html' => $view]);
        
    }


    public function save(Request $request){



   if(!empty($request)){
    

    try {
        //code...

        //insert new data or update if exist data
        if(InstructorTraitWtSetup::updateOrInsert( ['batch_id'=>$request->batch_id], 
           ['from_wt'=>$request->from_wt,'to_wt'=>$request->to_wt,'updated_at'=>date('Y-m-d H:i:s'),'updated_by'=>Auth::user()->id] )){ 
                
            return Response::json(['success' => true, 'message' => __('label.INSTR_TRAIT_ASSMT_WT_SETUP_SUCCESSFULLY')], 200);

         }
         else {
            return Response::json(array('success' => false, 'message' => __('label.INSTR_TRAIT_ASSMT_WT_SETUP_COULD_NOT_BE_SAVED')), 401);
        }
        

    } catch (\Exception $e) {
        //throw $e;
        return Response::json(array('success' => false, 'message' =>__('label.SOMETHING_WENT_WRONG')), 401);
    }

   }


    }
}
