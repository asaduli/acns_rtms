<?php

namespace App\Http\Controllers;

use App\Models\CharacterAssessment;
use App\Models\CharacterAssessmentToBrOic;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class CharacterAssessmentToBrOicController extends Controller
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

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
                                                                ->where('training_year_id', $activeTrainingYearInfo->id)
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id')->toArray();

        return view('characterAssessmentToBrOic.index')->with(compact('activeTrainingYearInfo', 'batchList'));
    }

    public function getBrOic(Request $request)
    {
          
         //get Batch Id from request
         $batchId = $request->batch_id;

         //get Branch List
        $characterAssessmentList = CharacterAssessment::where('status', '1')->where('module_wise_obsn','1')->orderBy('order')->pluck('name', 'id')->toArray();

        //get Branch Oic List
        $branchOicList = ['0' => __('label.SELECT_BRANCH_OIC_OPT')] + User::select( DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),  'id' )
                                                                            ->where('group_id', 7)
                                                                            ->pluck('name', 'id')->toArray();
        //  get Previous Data  
        $prevDataList = CharacterAssessmentToBrOic::where('batch_id', $request->batch_id)->pluck('branch_oic_id','instr_role_id')->toArray();

        $disableBranch = [];

        //  //Disable Branch List if mark already assigned
        // $disableBranch = BranchToBatch::join('branch', 'branch.id', '=', 'branch_to_batch.branch_id')
        //                                 ->join('branch_to_subject',function($join)use($batchId){
        //                                     $join->on('branch_to_subject.branch_id','branch_to_batch.branch_id')
        //                                           ->where('branch_to_subject.batch_id',$batchId);
        //                                 })->join('marking',function($join) use($batchId){
        //                                     $join->on('marking.subject_id','branch_to_subject.subject_id')
        //                                           ->where('marking.batch_id',$batchId);
        //                                 })->where('branch_to_batch.batch_id',$request->batch_id)->pluck('branch.name','branch.id')->toArray();
                                   
        $html = view('characterAssessmentToBrOic.showBrOic', compact('characterAssessmentList','branchOicList','disableBranch','prevDataList'))->render();
         return response()->json(['html' => $html]);

    }
    
    public function saveBrOic (Request $request){
  
        $branchOicArr=$request->branch_oic_id;

        $characterAssessmentList = CharacterAssessment::where('status', '1')->where('module_wise_obsn','1')->orderBy('order')->pluck('name', 'id')->toArray();

        $errorArr = [];
        if (!empty($branchOicArr)) {
            foreach ($branchOicArr as $instrRoleId => $branchOicId) {
                if (!empty($instrRoleId)) {
                    if (empty($branchOicId)) {
                        $errorArr[] = $characterAssessmentList[$instrRoleId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_BRANCH_OIC');

                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }


        //end validation

        $data = [];
        $i = 0;
        if (!empty($branchOicArr)) {
            foreach ($branchOicArr as $instrRoleId => $branchOicId) {
                if (!empty($branchOicId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['instr_role_id'] = $instrRoleId;
                    $data[$i]['branch_oic_id'] = $branchOicId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                }
                $i++;
            }

        }

        CharacterAssessmentToBrOic::where('batch_id',$request->batch_id)->delete();

        if (CharacterAssessmentToBrOic::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.BRANCH_OIC_COULD_NOT_BE_ASSIGNED')), 401);
        }


    }

}
