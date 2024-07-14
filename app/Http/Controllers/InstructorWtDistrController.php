<?php

namespace App\Http\Controllers;

use App\Models\CharacterAssmtWtDistr;
use App\Models\CompanyInstObservationMarkingLock;
use App\Models\InstObservationMarkingLock;
use App\Models\InstructorParameters;
use App\Models\InstructorWtDistr;
use App\Models\ModuleWtDistr;
use App\Models\PlatoonInstObservationMarkingLock;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class InstructorWtDistrController extends Controller
{
    //


    public function index(Request $request)
    {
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

        return view("instructorWtDistr.index")->with(compact('trainingYearList', 'batchList', 'moduleList'));
    }
    public function getBatch(Request $request)
    {
        $batchList = RecruitBatch::where('status', '!=', '0')
            ->where('training_year_id', $request->training_year_id)
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $view = view('instructorWtDistr.getBatch', compact('batchList'))->render();
            return response()->json(['html' => $view]);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.THERE_IS_NO_ACTIVE_BATCH')), 404);
        }
    }

    public function getInstructor(Request $request)
    {

        $batchId = $request->batch_id;
        $moduleInfo = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
            ->where('module_wt_distr.batch_id', $batchId)
            ->where('module.observation_type', '2')
            ->select('module.id', 'module.name')
            ->first();
            $characterAssmtInfo = CharacterAssmtWtDistr::join('character_assessment', 'character_assessment.id', 'character_assmt_wt_distr.character_assessment_id')
            ->where('character_assmt_wt_distr.batch_id', $batchId)
            ->where('character_assmt_wt_distr.character_assessment_id', 1)
            ->select('character_assessment.name', 'character_assessment.id', 'character_assmt_wt_distr.weight')->first();

        if (empty($characterAssmtInfo->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.CHARACTER_ASSMT_WT_NOT_SET')), 401);
        }

        //    $totalDstrWt = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
        //     ->select(DB::raw('sum(module_wt_distr.weight) as total_dstr_wt'))
        //     ->where('module_wt_distr.batch_id', $batchId)
        //     ->where('module.observation_type', '0')
        //     ->first();


        //dependency check Mark input
        $companyInstrObsnMarkingLock = CompanyInstObservationMarkingLock::where('batch_id', $batchId)->first();
        $platoonInstrObsnMarkingLock = PlatoonInstObservationMarkingLock::where('batch_id', $batchId)->first();
        $msg = '';
        $disabled = '';
        if (!empty($companyInstrObsnMarkingLock) || !empty($platoonInstrObsnMarkingLock)) {
            $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.INSTRUCTOR_WT_DISTR') . '.';
            $disabled = 'disabled';
        }
        // //End dependency check Mark input

        $totalWt = RecruitBatch::select('total_wt')->where('id', $batchId)->first();
        $previousData = InstructorWtDistr::join('instructor_parameters', 'instructor_parameters.id', 'instructor_wt_distr.instructor_id')
            ->select('instructor_wt_distr.instructor_id as id', 'instructor_wt_distr.term1_weight', 'instructor_wt_distr.term2_weight', 'instructor_parameters.name')
            ->where('instructor_wt_distr.batch_id', $batchId)->get();
        if ($previousData->isEmpty()) {
            $previousData =InstructorParameters::join('instructor_parameter_configuration',function($join)use($batchId){
                $join->on('instructor_parameter_configuration.instr_parameter_id','instructor_parameters.id')
                ->where('instructor_parameter_configuration.batch_id',$batchId);
          })
       ->leftJoin('instructor_wt_distr','instructor_wt_distr.instructor_id','instructor_parameters.id')
       ->select('instructor_parameters.name', 'instructor_parameters.id', 'instructor_wt_distr.term1_weight', 'instructor_wt_distr.term2_weight')
       ->where('instructor_parameters.status', '1')->get();
        }

    
        $view = view('instructorWtDistr.getInstructor', compact(
            'moduleInfo',
            'characterAssmtInfo',
            'totalWt',
            'previousData',
            'msg',
            'disabled'
        ))->render();
        return response()->json(['html' => $view]);
    }

    public function save(Request $request)
    {
        $instructorTotalWt=$request->obsn_total_wt;
        $totalWt =$request->total_wt;

        $term1WtArr=$request->weight_t1;
        $term2WtArr=$request->weight_t2;


        //get All instructor List

        $instructorList = InstructorParameters::where('status', '1')->pluck('name', 'id')->toArray();

        //Check total input wt with total instructor wt

        if ($instructorTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.INSTRUCTOR_TOTAL_WT_SHOULD_BE') . $instructorTotalWt), 401);
        }
        $errorArr = [];

        //start given error msg for empty input
        if (!empty($term1WtArr)) {
            foreach ($term1WtArr as $instructorId => $weight) {

                    if (empty($weight)) {
                        $errorArr[] = $instructorList[$instructorId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_TERM1_WT');
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }
        if (!empty($term2WtArr)) {
            foreach ($term2WtArr as $instructorId => $weight) {
                    if (empty($weight)) {
                        $errorArr[] = $instructorList[$instructorId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_TERM2_WT');
                    }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }
        }
        //end given error msg for empty input

        //start storing data
        $data = [];
        $i = 0;
        if (!empty($term1WtArr)) {
            foreach ($term1WtArr as $instructor_id => $weight) {
                if (!empty($weight)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['module_id'] = $request->module_id;
                    $data[$i]['character_assessment_id'] = $request->character_assessment_id;
                    $data[$i]['instructor_id'] = $instructor_id;
                    $data[$i]['term1_weight'] = $weight;
                    $data[$i]['term2_weight'] = $term2WtArr[$instructor_id];
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                    InstructorWtDistr::where(['batch_id' => $request->batch_id, 'module_id' => $request->module_id,'character_assessment_id'=> $request->character_assessment_id,'instructor_id'=>$instructor_id])->delete();

                }
                $i++;
            }

        }
        if (InstructorWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }
    public function remove(Request $request) {

        $update = InstructorWtDistr::where('batch_id', $request->batch_id)
        ->where('module_id', $request->module_id)
        ->where('character_assessment_id',$request->character_assessment_id)
        ->update(['term1_weight' => null,'term2_weight'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.INSTRUCTOR_ASSMT_WT_DISTR_COULD_NOT_DELETED')), 401);
        }

    }
}
