<?php
namespace App\Http\Controllers;

use Validator;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\EventMarkingLock;
use App\Models\ParticularMarkingLock;
use App\Models\Module;
use Response;
use Auth;
use Illuminate\Http\Request;

class ModuleWtDistrController extends Controller
{

    public function index(Request $request)
    {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.EVENT_TO_SUBJECT');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        return view('moduleWtDistr.index')->with(compact('activeTrainingYear', 'batchList'));
    }

    public function getBatch(Request $request)
    {
        $batchArr = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
            ->where('training_year_id', $request->training_year_id)
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        $view = view('moduleWtDistr.getBatch', compact('batchArr'))->render();
        return response()->json(['html' => $view]);
    }

    public function getModule(Request $request)
    {
        $batchTotalWt = Batch::where('id', $request->batch_id)->first();

        $targetArr = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
            ->where('batch_id', $request->batch_id)
            ->select('module_wt_distr.id', 'module.name', 'module_wt_distr.module_id', 'module.code', 'module_wt_distr.weight')
            ->orderBy('module.order', 'asc')->get();
        $msg = '';
        $disabled = '';
        if (!$targetArr->isEmpty()) {
            $moduleId = [];
            foreach ($targetArr as $key => $item) {
                $moduleId[] = $item->module_id;
            }
            $eventMarkingLock = EventMarkingLock::where('batch_id', $request->batch_id)
                ->whereIn('module_id', $moduleId)->first();
            $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)
                ->whereIn('module_id', $moduleId)->first();

            if (!empty($eventMarkingLock) || !empty($particularMarkingLock)) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.MODULE_WT_DISTR') . '.';
                $disabled = 'disabled';
            }
        }

        $html = view('moduleWtDistr.showModule', compact('targetArr', 'batchTotalWt', 'disabled', 'msg'))->render();
        $batchwt = view('moduleWtDistr.getBatchWt', compact('batchTotalWt'))->render();
        return response()->json(['html' => $html, 'batchwt' => $batchwt]);
    }

    public function saveModule(Request $request)
    {
        $batchTotalWt = $request->batch_total_wt;
        $totalWt = $request->total_wt;
        $weightArr = $request->weight;


        if ($batchTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.MODULE_TOTAL_WT_SHOULD_BE') . $batchTotalWt), 401);
        }

        $moduleList = ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
            ->where('module_wt_distr.batch_id', $request->batch_id)
            ->pluck('module.code', 'module_wt_distr.id')->toArray();

        // Start error msg
        $error = [];
        foreach ($weightArr as $id => $weight) {
            if (empty($weight)) {
                $error[$id] = $moduleList[$id] . ' ' . __('label.WT_NOT_PUT');
            }
        }
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        if ($batchTotalWt > $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.MODULE_TOTAL_WT_SHOULD_BE') . $batchTotalWt), 401);
        }

        if (!empty($weightArr)) {
            foreach ($weightArr as $id => $weight) {
                $data['weight'] = !empty($weight) ? $weight : null;
                $data['updated_by'] = Auth::user()->id;
                $data['updated_at'] = date('Y-m-d h:s:i');
                $update = ModuleWtDistr::where('id', $id)->update($data);
            }
        }
        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }

    public function removeWt(Request $request)
    {

     // $batchId=$request->batch_id;
    //       //Check Dependency before deletion
    //       $dependencyArr = ['SubjectWtDistr' => 'batch_id', 'CharacterAssmtWtDistr' => 'batch_id'
    //       , 'ObservationWtDistr' => 'batch_id'];

    //   foreach ($dependencyArr as $model => $key) {
    //       $namespacedModel = '\\App\\Models\\' . $model;
    //       $dependentData = $namespacedModel::where($key, $batchId)->first();
    //       if (!empty($dependentData)) {
    //         //   Session::flash('error', __('label.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
    //           return Response::json(array('success' => false, 'message' => __('label.MODULE_WT_COULD_NOT_REMOVED').' '. __('label.SUBJECT_WT_OR_OBSERVATION_WT_MUST_REMOVED_FIRST')), 401);
    //       }
    //   }
    //   //delete all module wt distr

        $update = ModuleWtDistr::where('batch_id', $request->batch_id)->update(['weight'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.MODULE_WT_COULD_NOT_REMOVED')), 401);
        }
    }
}
