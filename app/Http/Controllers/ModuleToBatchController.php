<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\Module;
use Response;
use Auth;
use Illuminate\Http\Request;

class ModuleToBatchController extends Controller {

    public function index(Request $request) {

        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.MODULE_TO_BATCH');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                ->orderBy('id', 'desc')
                                                                ->pluck('name', 'id')
                                                                ->toArray();

        return view('moduleToBatch.index')->with(compact('activeTrainingYear', 'batchList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        $view = view('moduleToBatch.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getModule(Request $request) {

        $previousDataList = [];

        $targetArr = Module::select('id', 'name', 'code')
                        ->where('status', '1')
                        ->orderBy('order', 'asc')->get();
        //checked
        $previousDataArr = ModuleWtDistr::select('module_id', 'id', 'weight')
                        ->where('batch_id', $request->batch_id)
                        ->get()->toArray();

        if (!empty($previousDataArr)) {

            foreach ($previousDataArr as $previousData) {
                $previousDataList['module_id'][$previousData['module_id']] = $previousData['module_id'];
                $previousDataList['weight'][$previousData['module_id']] = $previousData['weight'];
            }
        }

        //submit wt chack Start
        $msg = '';
        $disabled = '';
        foreach ($targetArr as $target) {
            if (!empty($previousDataList['weight'][$target->id])) {
                $msg = __('label.WT_ALREADY_HAS_BEEN_SET_YOU_CAN_NOT_CHANGE_MODULE_TO_BATCH_RELATIONSHIP');
                $disabled = 'disabled';
            }
        }
        //submit wt chack End
        $html = view('moduleToBatch.showModule', compact('targetArr', 'previousDataList', 'msg', 'disabled'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveModule(Request $request) {

        $moduleArr = $request->module_id;
        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {
            if (!empty($request->module_id)) {
                foreach ($moduleArr as $key => $moduleId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['module_id'] = $moduleId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }

            ModuleWtDistr::where('batch_id', $request->batch_id)
                    ->delete();
        }

        if (ModuleWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MODULE')), 401);
        }
    }

}
