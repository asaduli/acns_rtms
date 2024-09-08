<?php

namespace App\Http\Controllers;


use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\SubjectWtDistr;
use App\Models\EventMarkingLock;
use App\Models\ParticularMarkingLock;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SubjectWtDistrController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.SUBJECT_WT_DISTR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        return view('subjectWtDistr.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];

        $view = view('subjectWtDistr.getBatch', compact('batchList'))->render();
        $module = view('subjectWtDistr.getModule', compact('moduleList'))->render();
        return response()->json(['html' => $view, 'module' => $module]);
    }

    public function getModule(Request $request) {
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')] + ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                        ->where('module_wt_distr.batch_id', $request->batch_id)
                        ->where('module.observation_type', '0')
                        ->orderBy('module.id', 'asc')
                        ->pluck('module.name', 'module.id')->toArray();

        $view = view('subjectWtDistr.getModule', compact('moduleList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getSubject(Request $request) {

        $moduleWt = ModuleWtDistr::where('batch_id', $request->batch_id)
                ->where('module_id', $request->module_id)
                ->first();

        $previousDataList = $moduleTotalWt = [];
        if (empty($moduleWt->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.MODULE_WT_NOT_SET')), 401);
        }
        $targetArr = SubjectWtDistr::join('subject', 'subject.id', '=', 'subject_wt_distr.subject_id')
                ->select('subject_wt_distr.id', 'subject_wt_distr.weight', 'subject.name', 'subject.code', 'subject_wt_distr.subject_id')
                ->where('subject_wt_distr.batch_id', $request->batch_id)
                ->where('subject_wt_distr.module_id', $request->module_id)
                ->get();

        if (!$targetArr->isEmpty()) {
            $subjectId = [];
            foreach ($targetArr as $key => $item) {
                $subjectId[] = $item->subject_id;
            }
            $eventMarkingLock = EventMarkingLock::where('batch_id', $request->batch_id)
                            ->whereIn('subject_id', $subjectId)->first();
            $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)
                            ->whereIn('subject_id', $subjectId)->first();
            $msg = '';
            $disabled = '';
            if (!empty($eventMarkingLock) || !empty($particularMarkingLock)) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.SUBJECT_WT_DISTR') . '.';
                $disabled = 'disabled';
            }
        }

        $html = view('subjectWtDistr.showSubject', compact('targetArr', 'previousDataList', 'moduleTotalWt', 'moduleWt'
                        , 'disabled', 'msg'))->render();
        $moduleWt = view('subjectWtDistr.getModuleWt', compact('moduleWt'))->render();
        return response()->json(['html' => $html, 'moduleWt' => $moduleWt]);
    }

    public function saveSubject(Request $request) {

        $moduleTotalWt = $request->module_total_wt;
        $totalWt = $request->total_wt;
        $weightArr = $request->weight;

        if ($moduleTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.SUBJECT_TOTAL_WT_SHOULD_BE') . $moduleTotalWt), 401);
        }

        $subjectList = SubjectWtDistr::join('subject', 'subject.id', '=', 'subject_wt_distr.subject_id')
                        ->where('subject_wt_distr.batch_id', $request->batch_id)
                        ->where('subject_wt_distr.module_id', $request->module_id)
                        ->pluck('subject.code', 'subject_wt_distr.id')->toArray();

        // Start error msg
        $error = [];
        foreach ($weightArr as $id => $weight) {
            if (empty($weight)) {
                $error[$id] = $subjectList[$id] . ' ' . __('label.WT_NOT_PUT');
            }
        }

        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        if ($moduleTotalWt > $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.MODULE_TOTAL_WT_SHOULD_BE') . $moduleTotalWt), 401);
        }

        if (!empty($weightArr)) {
            foreach ($weightArr as $id => $weight) {
                $data['weight'] = !empty($weight) ? $weight : null;
                $data['updated_by'] = Auth::user()->id;
                $data['updated_at'] = date('Y-m-d h:s:i');
                $update = SubjectWtDistr::where('id', $id)->update($data);
            }
        }
        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.SOMETHING_WENT_WRONG')), 401);
        }
    }

    public function removeWt(Request $request) {


    //     $batchId=$request->batch_id;
    //     //Check Dependency before deletion
    //     $dependencyArr = ['EventWtDistr' => 'batch_id'];

    // foreach ($dependencyArr as $model => $key) {
    //     $namespacedModel = '\\App\\Models\\' . $model;
    //     $dependentData = $namespacedModel::where($key, $batchId)->first();
    //     if (!empty($dependentData)) {
    //       //   Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
    //         return Response::json(array('success' => false, 'message' => __('label.SUBJECT_WT_COULD_NOT_REMOVED').' '. __('label.EVENT_MKS_&_WT_MUST_REMOVED_FIRST')), 401);
    //     }
    // }
    // //delete all subject wt distr

        $update = SubjectWtDistr::where('batch_id', $request->batch_id)
                ->where('module_id', $request->module_id)
                ->update(['weight'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.SUBJECT_WT_COULD_NOT_REMOVED')), 401);
        }
    }

}
