<?php

namespace App\Http\Controllers;

use App\Models\CellToSubject;
use App\Models\RecruitBatch;
use App\Models\Subject;
use App\Models\TrainingCell;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class CellToSubjectController extends Controller
{
    //



    public function index()
    {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.PL_CMDR_TO_PLATOON');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $activeBatchInfo = RecruitBatch::where('status', '1')
            ->where('training_year_id', $activeTrainingYearInfo->id)->first();
        $cellListArr = TrainingCell::where('status', '1')->pluck('name', 'id')->toArray();
        $subjectListArr = ['0' => __('label.SELECT_SUBJECT_OPT')] + Subject::where('status', '1')->pluck('name', 'id')->toArray();

        $prevDataArr = CellToSubject::where('batch_id', $activeBatchInfo->id)
            // ->where('center_id', Auth::user()->center_id)
            // ->where('term_id', $request->term_id)
            ->get();

        $prevDataList = [];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList[$item->cell_id] = $item->subject_id;
            }
        }
           //Disable Cell if assigned recruit

           $disableCell = CellToSubject::join('training_cell', 'training_cell.id', '=', 'cell_to_subject.cell_id')
           ->where('cell_to_subject.batch_id', $activeBatchInfo->id)
           // ->where('recruit_to_platoon.center_id', Auth::user()->center_id)
           ->pluck('training_cell.name', 'training_cell.id')->toArray();

     //endof disable



        return view('cellToSubject.index', compact('activeTrainingYearInfo', 'activeBatchInfo', 'cellListArr', 'subjectListArr','prevDataList', 'disableCell'));
    }
    public function getCell()
    {
    }
    public function getSubject()
    {
    }
    public function saveSubject(Request $request)
    {

        $cellSubjectArr = $request->cell_subject_id;
        $cellList = TrainingCell::where('status', '1')->pluck('name', 'id')->toArray();
        $errorArr = [];
        if (!empty($cellSubjectArr)) {
            foreach ($cellSubjectArr as $cellId => $subjectId) {
                if (!empty($cellId)) {
                    if (empty($subjectId)) {
                        $errorArr[] = $cellList[$cellId] . ' ' . __('label.OF_MUST_BE_ASSIGNED_SUBJECT');

                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }

        }

        $data = [];
        $i = 0;
        if (!empty($cellSubjectArr)) {
            foreach ($cellSubjectArr as $cellId => $subjectId) {
                if (!empty($subjectId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    // $data[$i]['center_id'] = !empty(Auth::user()->center_id) ? Auth::user()->center_id : '';
                    $data[$i]['cell_id'] = $cellId;
                    $data[$i]['subject_id'] = $subjectId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;

                }
                $i++;
            }

        }

        CellToSubject::where('batch_id', $request->batch_id)
            // ->where('center_id', Auth::user()->center_id)
            ->delete();

        if (CellToSubject::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.SUBJECT_COULD_NOT_BE_ASSIGNED')), 401);
        }


        // return redirect()->route('cellToBatch');
    }
}
