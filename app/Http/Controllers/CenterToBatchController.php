<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\Models\RecruitBatch;
use App\Models\Center;
use Response;
use Auth;
use Illuminate\Http\Request;

class CenterToBatchController extends Controller {

    public function index(Request $request) {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        return view('centerToBatch.index')->with(compact('trainingYearList', 'batchList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        $view = view('centerToBatch.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getCenter(Request $request) {
        $targetArr = Center::select('center.id', 'center.name', 'center.location')
                ->where('status', '1')
                ->orderBy('id', 'asc')
                ->get();

        $previousArr = CenterToBatch::where('batch_id', $request->batch_id)
                        ->select('center_id', 'id','planned_rect')->get();
         $previousDataArr =[];
        foreach ($previousArr as $item){
             $previousDataArr['center_id'][$item->center_id] =$item->center_id;
             $previousDataArr['planned_rect'][$item->center_id] =$item->planned_rect;
        }
//       echo '<pre>';
//       print_r($previousDataArr);exit;

        $html = view('centerToBatch.showCenter', compact('targetArr', 'previousDataArr'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveCenter(Request $request) {
        $plannedRectArr = $request->planned_rect;
        $centerList = Center::pluck('name', 'id')->toArray();

        $error = [];
        foreach ($plannedRectArr as $centerId => $planned) {
            if(empty($planned)){
                  $error[$centerId] = $centerList[$centerId].' Planned Rect is required';
            }
        }
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {
            foreach ($plannedRectArr as $centerId => $planned) {
                $data[$centerId]['batch_id'] = $request->batch_id;
                $data[$centerId]['center_id'] = $centerId;
                $data[$centerId]['planned_rect'] = $planned;
                $data[$centerId]['updated_by'] = Auth::user()->id;
                $data[$centerId]['updated_at'] = date('Y-m-d H:i:s');
            }
            CenterToBatch::where('batch_id', $request->batch_id)
                    ->delete();
        }
        if (CenterToBatch::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_CENTER')), 401);
        }
    }

}
