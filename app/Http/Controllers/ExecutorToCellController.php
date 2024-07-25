<?php

namespace App\Http\Controllers;

use App\Models\ExecutorToBranch;
use App\Models\RecruitBatch;
use App\Models\Branch;
use App\Models\TrainingYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ExecutorToBranchController extends Controller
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

        $branchList = Branch::where('status', '1')->pluck('name', 'id')->toArray();

        $branchOicList = ['0' => __('label.SELECT_CELL_OIC_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id') ->where('group_id', 8)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();
            $branchClkList = ['0' => __('label.SELECT_CELL_CLK_OPT')] + User::select(
                DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
                'id' )->where('group_id', 11)
                // ->where('center_id', Auth::user()->center_id)
                ->pluck('name', 'id')->toArray();
       $prevDataArr = ExecutorToBranch::where('batch_id', $activeBatchInfo->id)
        // ->where('center_id', Auth::user()->center_id)
        ->get();
                $prevDataList = [];
                $prevClkDataList=[];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList['branch_oic'][$item->branch_id] = $item->branch_oic_id;
                $prevDataList['branch_clk'][$item->branch_id]=$item->branch_clk_id;
            }
        }
       $disableCell=[];

    //   $prevDataArr = BranchToSubject::where('batch_id', $activeBatchInfo->id)
    //         // ->where('center_id', Auth::user()->center_id)
    //         // ->where('term_id', $request->term_id)
    //         ->get();

    //     $prevDataList = [];
    //     if (!empty($prevDataArr)) {
    //         foreach ($prevDataArr as $item) {
    //             $prevDataList[$item->branch_id] = $item->subject_id;
    //         }
    //     }
           //Disable Cell if assigned recruit

           $disableCell = ExecutorToBranch::join('branch', 'branch.id', '=', 'executor_to_branch.branch_id')
           ->where('executor_to_branch.batch_id', $activeBatchInfo->id)
           // ->where('recruit_to_squad.center_id', Auth::user()->center_id)
           ->pluck('branch.name', 'branch.id')->toArray();

          //  endof disable


        return view('executorToBranch.index')->with(compact('activeTrainingYearInfo', 'activeBatchInfo', 'branchList', 'branchOicList', 'branchClkList','prevDataList','prevClkDataList','disableCell'));
    }

    public function getCellOic(Request $request)
    {
        //get Cell Oice List
        $branchOicList = ['0' => __('label.SELECT_CELL_OIC_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id'
        )
            ->where('group_id', 8)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();
            $html = view('executorToBranch.showCellOic', compact('branchOicList'))->render();
            return response()->json(['html' => $html]);

    }
    public function getCellClk(Request $request){
        //get Cell Oice List
        $branchClkList = ['0' => __('label.SELECT_CELL_CLK_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id'
        )
            ->where('group_id', 11)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();

            // $previousCellClkList=ExecutorToBranch::where('status','1')->where('batch_id', $request->batch_id)->where('branch_id',$request->branch_id)->where('branch_oic_id',$request->branch_oic_id)
            //                                     ->pluck('name','id')->toArray();
            $html = view('executorToBranch.showCellClk', compact('branchClkList'))->render();
            return response()->json(['html' => $html]);

    }

    public function saveExecutor (Request $request){

        $branchOicArr=$request->branch_oic_id;
        $branchClkArr=$request->branch_clk_id;

        //validation
        // $branchList = ExecutorToBranch::join('branch', 'branch.id', '=', 'executor_to_branch.branch_id')
        //                            ->distinct() ->pluck('branch.name', 'branch.id')->toArray();
        $branchList = Branch::where('status', '1')->pluck('name', 'id')->toArray();

        $errorArr = [];
        if (!empty($branchOicArr)) {
            foreach ($branchOicArr as $branchId => $branchOicId) {
                if (!empty($branchId)) {
                    if (empty($branchOicId)) {
                        $errorArr[] = $branchList[$branchId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_CELL_OIC');

                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }
        if (!empty($branchClkArr)) {
            foreach ($branchClkArr as $branchId => $branchClkId) {
                if (!empty($branchId)) {
                    if (empty($branchClkId)) {
                        $errorArr[] = $branchList[$branchId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_CELL_CLK');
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
            foreach ($branchOicArr as $branchId => $branchOicId) {
                if (!empty($branchOicId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    // $data[$i]['center_id'] = !empty(Auth::user()->center_id) ? Auth::user()->center_id : '';
                    $data[$i]['branch_id'] = $branchId;
                    $data[$i]['branch_oic_id'] = $branchOicId;
                    $data[$i]['branch_clk_id'] = $branchClkArr[$branchId];
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                }
                $i++;
            }

        }
        if (ExecutorToBranch::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.EXECUTOR_COULD_NOT_BE_ASSIGNED')), 401);
        }


    }

}
