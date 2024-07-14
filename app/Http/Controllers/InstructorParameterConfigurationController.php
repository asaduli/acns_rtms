<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\InstructorParameterConfiguration;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class InstructorParameterConfigurationController extends Controller
{
    //

    public function index(Request $request){
     
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.RELATE_PLATOON_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
            ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
            ->where('center_to_batch.center_id', 1)
            ->orderBy('recruit_batch.id', 'desc')
            ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();
        $typeList = ['0' => __('label.SELECT_PARAMETER_TYPE')];            
        return view('instrParameterConfiguration.index')->with(compact('activeTrainingYear', 'batchList','typeList'));

    }

    public function getParameterType(Request $request){
        $batchId = $request->batch_id;

        if(!empty($batchId)){

            $typeList = ['0'=>__('label.SELECT_PARAMETER_TYPE'),'1'=>__('label.COY_LEVEL'),'2'=>__('label.PL_LEVEL')];
        }

        $view = view('instrParameterConfiguration.getParameterType', compact('typeList'))->render();
        return response()->json(['html' => $view]);


    }

    public function getParameters(Request $request){




        $targetArr = InstructorParameters::select('id', 'name')
                        ->where('status', '1')
                        ->where('type', $request->type_id)
                        ->orderBy('order', 'asc')->get();
        //checked
        $previousDataArr = InstructorParameterConfiguration::where('batch_id', $request->batch_id)
                        ->where('type_id', $request->type_id)
                        ->pluck('instr_parameter_id','id')->toArray();

        //instructor Marking data
        $instructorMks=[];
        if(!empty($previousDataArr)){
       
            foreach($previousDataArr as $roleId){
                $instructorMks[$roleId]= (Helper::getCoyPlInfo($roleId))::where('batch_id', $request->batch_id)
                                                                            ->where('center_id', 1)
                                                                            ->select(DB::raw('sum(weight) as weight ,recruit_id'))
                                                                            ->groupBy('recruit_id')
                                                                            ->get()->keyBy('recruit_id')->pluck('weight','recruit_id');
                                                                      
                                                                        }
        }

        //submit wt chack Start
        $msg = '';
        $disabled = '';
        foreach ($instructorMks as $weightArr) {
            if ($weightArr->isNotEmpty()) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY');
                $disabled = 'disabled';
            }
        }
        //submit wt chack End
        $html = view('instrParameterConfiguration.showParameter', compact('targetArr', 'previousDataArr', 'msg', 'disabled'))->render();
        return response()->json(['html' => $html]);
    }
    public function saveParameters(Request $request){

        
        $parameterArr = $request->parameter_id;

        $data = [];
        if (!empty($request->batch_id && !empty($request->type_id))) {


            if(!empty($parameterArr)){
                foreach ($parameterArr as $key => $parameterId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['type_id'] = $request->type_id;
                    $data[$key]['instr_parameter_id'] = $parameterId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            
            }
           
           
                InstructorParameterConfiguration::where('batch_id', $request->batch_id)->where('type_id',$request->type_id)->delete();
                InstructorWtDistr::where('batch_id', $request->batch_id)->delete();
        }

        if (InstructorParameterConfiguration::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_INSTRUCTOR_PARAMETER')), 401);
        }
    }
}
