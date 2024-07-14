<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\InstructorToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class InstructorToBatchController extends Controller
{
    //

    public function index(Request $request)
    {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        return view('instructorToBatch.index')->with(compact('trainingYearList', 'batchList'));
    }

    public function getBatch(Request $request)
    {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
            ->where('training_year_id', $request->training_year_id)
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        $view = view('instructorToBatch.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    }
    public function getInstructor(Request $request)
    {

        $previousDataList = [];

        $targetArr = Instructor::join('rank', 'rank.id', 'instructors.rank_id')
            ->select('instructors.id', DB::raw('CONCAT(instructors.first_name," ",instructors.last_name) AS full_name'), 'rank.code AS rank')
            ->where('instructors.status', '1')->get();
        //checked
        $previousDataArr = InstructorToBatch::select('instructor_id', 'id')
            ->where('batch_id', $request->batch_id)
            ->get()->toArray();

        if (!empty($previousDataArr)) {

            foreach ($previousDataArr as $previousData) {
                $previousDataList['instructor_id'][$previousData['instructor_id']] = $previousData['instructor_id'];
            }
        }

        //submit wt chack Start
        $msg = '';
        $disabled = '';
        // foreach ($targetArr as $target) {
        //     if (!empty($previousDataList['weight'][$target->id])) {
        //         $msg = __('label.WT_ALREADY_HAS_BEEN_SET_YOU_CAN_NOT_CHANGE_MODULE_TO_BATCH_RELATIONSHIP');
        //         $disabled = 'disabled';
        //     }
        // }
        //submit wt chack End
        $html = view('instructorToBatch.showInstructor', compact('targetArr', 'previousDataList', 'msg', 'disabled'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveInstructor(Request $request)
    {
        $instructorArr = $request->instructor_id;
        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {
            if (!empty($request->instructor_id)) {
                foreach ($instructorArr as $key => $instructorId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['instructor_id'] = $instructorId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }
        
        }
          //update the data if exits otherwise insert data
        if (InstructorToBatch::upsert($data,['batch_id','instructor_id'],['updated_by','updated_at'])) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.SOMETHING_WENT_WRONG')), 401);
        }
    }
}
