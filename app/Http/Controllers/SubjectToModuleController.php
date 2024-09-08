<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\Module;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use Response;
use Auth;
use Illuminate\Http\Request;

class SubjectToModuleController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.SUBJECT_TO_MODULE');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        return view('subjectToModule.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];

        $view = view('subjectToModule.getBatch', compact('batchList'))->render();
        $module = view('subjectToModule.getModule', compact('moduleList'))->render();
        return response()->json(['html' => $view, 'module' => $module]);
    }

    public function getModule(Request $request) {
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')] + ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                        ->where('module_wt_distr.batch_id', $request->batch_id)
                        ->where('module.observation_type', '0')
                        ->orderBy('module.id', 'asc')
                        ->pluck('module.name', 'module.id')->toArray();

        $view = view('subjectToModule.getModule', compact('moduleList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getSubject(Request $request) {

        $targetArr = Subject::select('id', 'name', 'code')
                        ->where('status', '1')
                        ->orderBy('order', 'asc')->get();
        //checked
        $previousDataArr = SubjectWtDistr::select('subject_id', 'id', 'weight')
                        ->where('batch_id', $request->batch_id)
                        ->where('module_id', $request->module_id)
                        ->get()->toArray();

        $previousDataList = [];
        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $previousData) {
                $previousDataList['subject_id'][$previousData['subject_id']] = $previousData['subject_id'];
                $previousDataList['weight'][$previousData['subject_id']] = $previousData['weight'];
            }
        }
        //checked
        //disable Subject under module batch wise
        $moduleList = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                        ->where('module_wt_distr.batch_id', $request->batch_id)
                        ->where('module.observation_type', '0')
                        ->orderBy('module.id', 'asc')
                        ->pluck('module.name', 'module.id')->toArray();

        $disabledSubjectArr = SubjectWtDistr::where('batch_id', $request->batch_id)
                        ->where('module_id', '!=', $request->module_id)
                        ->pluck('module_id', 'subject_id')->toArray();

        //disable
        //submit wt chack Start
        $msg = '';
        $disabled = '';
        foreach ($targetArr as $target) {
            if (!empty($previousDataList['weight'][$target->id])) {
                $msg = __('label.WT_ALREADY_HAS_BEEN_SET_YOU_CAN_NOT_CHANGE_SUBJECT_TO_MODULE_RELATIONSHIP');
                $disabled = 'disabled';
            }
        }

        //submit wt chack End
        $html = view('subjectToModule.showSubject', compact('targetArr', 'previousDataList', 'msg', 'disabled'
                        , 'disabledSubjectArr', 'moduleList'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveSubject(Request $request) {


        $subjectArr = $request->subject_id;
        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id) && !empty($request->module_id)) {
            if (!empty($request->subject_id)) {
                foreach ($subjectArr as $key => $subjectId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['module_id'] = $request->module_id;
                    $data[$key]['subject_id'] = $subjectId;
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }
            SubjectWtDistr::where('batch_id', $request->batch_id)
                    ->where('module_id', $request->module_id)
                    ->delete();
        }

        if (SubjectWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_SUBJECT')), 401);
        }
    }

}
