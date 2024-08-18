<?php

namespace App\Http\Controllers;

use App\Models\BranchToSubject;
use App\Models\RecruitBatch;
use App\Models\Subject;
use App\Models\Branch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class BranchToSubjectController extends Controller
{
    //



    public function index()
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.PL_CMDR_TO_SQUAD');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
                                                                            ->where('training_year_id', $activeTrainingYearInfo->id)
                                                                            ->orderBy('id', 'desc')
                                                                            ->pluck('name', 'id')->toArray();

    //     $activeBatchInfo = RecruitBatch::where('status', '1')
    //         ->where('training_year_id', $activeTrainingYearInfo->id)->first();
    //     $branchListArr = Branch::where('status', '1')->pluck('name', 'id')->toArray();
    //     $subjectListArr = ['0' => __('label.SELECT_SUBJECT_OPT')] + Subject::where('status', '1')->pluck('name', 'id')->toArray();

    //     $prevDataArr = BranchToSubject::where('batch_id', $activeBatchInfo->id)
    //         // ->where('center_id', Auth::user()->center_id)
    //         // ->where('term_id', $request->term_id)
    //         ->get();





    //     $prevDataList = [];
    //     if (!empty($prevDataArr)) {
    //         foreach ($prevDataArr as $item) {
    //             $prevDataList[$item->branch_id] = $item->subject_id;
    //         }
    //     }
    //        //Disable Cell if assigned recruit

    //        $disableCell = BranchToSubject::join('branch', 'branch.id', '=', 'branch_to_subject.branch_id')
    //        ->where('branch_to_subject.batch_id', $activeBatchInfo->id)
    //        // ->where('recruit_to_squad.center_id', Auth::user()->center_id)
    //        ->pluck('branch.name', 'branch.id')->toArray();

    //  //endof disable



        return view('branchToSubject.index', compact('activeTrainingYearInfo','batchList'));
        // return view('branchToSubject.index', compact('activeTrainingYearInfo', 'activeBatchInfo', 'branchListArr', 'subjectListArr','prevDataList', 'disableCell'));
    }
 
    public function getSubject(Request $request)
    {
        
             $batchId = $request->batch_id;

             //get Branch List
             $branchListArr = Branch::join('branch_to_batch','branch_to_batch.branch_id','branch.id')
                                ->where('branch_to_batch.batch_id',$batchId)
                                ->orderBy('branch.order')
                                ->pluck('branch.name', 'branch.id')->toArray();

             $subjectListArr = ['0' => __('label.SELECT_SUBJECT_OPT')] + Subject::where('status', '1')->pluck('name', 'id')->toArray();                   


           if(empty($branchListArr)){
            return Response::json(array('success' => false, 'message' => __('label.BRANCH_TO_BATCH_RELATION_NOT_SET')), 400);
           };


        // $prevDataArr = BranchToSubject::where('batch_id', $activeBatchInfo->id)
        //     // ->where('center_id', Auth::user()->center_id)
        //     // ->where('term_id', $request->term_id)
        //     ->get();

        $prevDataList = [];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList[$item->branch_id] = $item->subject_id;
            }
        }

        $prevDataList = BranchToSubject::where('batch_id', $request->batch_id)->pluck('subject_id','branch_id')->toArray();

        $disableBranch = [];



     $html = view('branchToSubject.showSubject', compact('branchListArr','subjectListArr','disableBranch','prevDataList'))->render();

     return response()->json(['html' => $html]);


    }
    public function saveSubject(Request $request)
    {

        $branchSubjectArr = $request->branch_subject_id;
        $branchList = Branch::where('status', '1')->pluck('name', 'id')->toArray();
        $errorArr = [];
        if (!empty($branchSubjectArr)) {
            foreach ($branchSubjectArr as $branchId => $subjectId) {
                if (!empty($branchId)) {
                    if (empty($subjectId)) {
                        $errorArr[] = $branchList[$branchId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_SUBJECT');

                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }

        $data = [];
        $i = 0;
        if (!empty($branchSubjectArr)) {
            foreach ($branchSubjectArr as $branchId => $subjectId) {
                if (!empty($subjectId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    // $data[$i]['center_id'] = !empty(Auth::user()->center_id) ? Auth::user()->center_id : '';
                    $data[$i]['branch_id'] = $branchId;
                    $data[$i]['subject_id'] = $subjectId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                }
                $i++;
            }

        }

        BranchToSubject::where('batch_id', $request->batch_id)->delete();

        if (BranchToSubject::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.SUBJECT_COULD_NOT_BE_ASSIGNED')), 401);
        }


        // return redirect()->route('branchToBatch');
    }
}
