<?php

namespace App\Http\Controllers;

use App\Models\ExecutorToCell;
use App\Models\RecruitBatch;
use App\Models\TrainingCell;
use App\Models\TrainingYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ExecutorToCellController extends Controller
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

        $cellList = TrainingCell::where('status', '1')->pluck('name', 'id')->toArray();

        $cellOicList = ['0' => __('label.SELECT_CELL_OIC_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id') ->where('group_id', 8)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();
            $cellClkList = ['0' => __('label.SELECT_CELL_CLK_OPT')] + User::select(
                DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
                'id' )->where('group_id', 11)
                // ->where('center_id', Auth::user()->center_id)
                ->pluck('name', 'id')->toArray();
       $prevDataArr = ExecutorToCell::where('batch_id', $activeBatchInfo->id)
        // ->where('center_id', Auth::user()->center_id)
        ->get();
                $prevDataList = [];
                $prevClkDataList=[];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList['cell_oic'][$item->cell_id] = $item->cell_oic_id;
                $prevDataList['cell_clk'][$item->cell_id]=$item->cell_clk_id;
            }
        }
       $disableCell=[];

    //   $prevDataArr = CellToSubject::where('batch_id', $activeBatchInfo->id)
    //         // ->where('center_id', Auth::user()->center_id)
    //         // ->where('term_id', $request->term_id)
    //         ->get();

    //     $prevDataList = [];
    //     if (!empty($prevDataArr)) {
    //         foreach ($prevDataArr as $item) {
    //             $prevDataList[$item->cell_id] = $item->subject_id;
    //         }
    //     }
           //Disable Cell if assigned recruit

           $disableCell = ExecutorToCell::join('training_cell', 'training_cell.id', '=', 'executor_to_cell.cell_id')
           ->where('executor_to_cell.batch_id', $activeBatchInfo->id)
           // ->where('recruit_to_platoon.center_id', Auth::user()->center_id)
           ->pluck('training_cell.name', 'training_cell.id')->toArray();

          //  endof disable


        return view('executorToCell.index')->with(compact('activeTrainingYearInfo', 'activeBatchInfo', 'cellList', 'cellOicList', 'cellClkList','prevDataList','prevClkDataList','disableCell'));
    }

    public function getCellOic(Request $request)
    {
        //get Cell Oice List
        $cellOicList = ['0' => __('label.SELECT_CELL_OIC_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id'
        )
            ->where('group_id', 8)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();
            $html = view('executorToCell.showCellOic', compact('cellOicList'))->render();
            return response()->json(['html' => $html]);

    }
    public function getCellClk(Request $request){
        //get Cell Oice List
        $cellClkList = ['0' => __('label.SELECT_CELL_CLK_OPT')] + User::select(
            DB::raw("CONCAT(full_name,' (',official_name,')') AS name"),
            'id'
        )
            ->where('group_id', 11)
            // ->where('center_id', Auth::user()->center_id)
            ->pluck('name', 'id')->toArray();

            // $previousCellClkList=ExecutorToCell::where('status','1')->where('batch_id', $request->batch_id)->where('cell_id',$request->cell_id)->where('cell_oic_id',$request->cell_oic_id)
            //                                     ->pluck('name','id')->toArray();
            $html = view('executorToCell.showCellClk', compact('cellClkList'))->render();
            return response()->json(['html' => $html]);

    }

    public function saveExecutor (Request $request){

        $cellOicArr=$request->cell_oic_id;
        $cellClkArr=$request->cell_clk_id;

        //validation
        // $cellList = ExecutorToCell::join('training_cell', 'training_cell.id', '=', 'executor_to_cell.cell_id')
        //                            ->distinct() ->pluck('training_cell.name', 'training_cell.id')->toArray();
        $cellList = TrainingCell::where('status', '1')->pluck('name', 'id')->toArray();

        $errorArr = [];
        if (!empty($cellOicArr)) {
            foreach ($cellOicArr as $cellId => $cellOicId) {
                if (!empty($cellId)) {
                    if (empty($cellOicId)) {
                        $errorArr[] = $cellList[$cellId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_CELL_OIC');

                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }
        if (!empty($cellClkArr)) {
            foreach ($cellClkArr as $cellId => $cellClkId) {
                if (!empty($cellId)) {
                    if (empty($cellClkId)) {
                        $errorArr[] = $cellList[$cellId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_CELL_CLK');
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
        if (!empty($cellOicArr)) {
            foreach ($cellOicArr as $cellId => $cellOicId) {
                if (!empty($cellOicId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    // $data[$i]['center_id'] = !empty(Auth::user()->center_id) ? Auth::user()->center_id : '';
                    $data[$i]['cell_id'] = $cellId;
                    $data[$i]['cell_oic_id'] = $cellOicId;
                    $data[$i]['cell_clk_id'] = $cellClkArr[$cellId];
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                }
                $i++;
            }

        }
        if (ExecutorToCell::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.EXECUTOR_COULD_NOT_BE_ASSIGNED')), 401);
        }


    }

}
