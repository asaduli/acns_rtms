<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\Module;
use App\Models\Subject;
use App\Models\SubjectWtDistr;
use App\Models\EventWtDistr;
use App\Models\Event;
use Response;
use Auth;
use Illuminate\Http\Request;

class EventToSubjectController extends Controller {

    public function index(Request $request) {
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
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];
        return view('eventToSubject.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList', 'subjectList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];

        $view = view('eventToSubject.getBatch', compact('batchList'))->render();
        $module = view('eventToSubject.getModule', compact('moduleList'))->render();
        $subject = view('eventToSubject.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view, 'module' => $module, 'subject' => $subject]);
    }

    public function getModule(Request $request) {
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')] + ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                        ->where('module_wt_distr.batch_id', $request->batch_id)
                        ->where('module.observation_type', '0')
                        ->orderBy('module.order', 'asc')
                        ->pluck('module.name', 'module.id')->toArray();
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];

        $view = view('eventToSubject.getModule', compact('moduleList'))->render();
        $subject = view('eventToSubject.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view, 'subject' => $subject]);
    }

    public function getSubject(Request $request) {

        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')] + SubjectWtDistr::join('subject', 'subject.id', '=', 'subject_wt_distr.subject_id')
                        ->where('subject_wt_distr.batch_id', $request->batch_id)
                        ->where('subject_wt_distr.module_id', $request->module_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $view = view('eventToSubject.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getEvent(Request $request) {

        $previousDataList = [];

        $targetArr = Event::select('id', 'name', 'code')->orderBy('order', 'asc')->get();

        $previousDataArr = EventWtDistr::select('event_id', 'id', 'weight', 'mark','particular')
                                        ->where('batch_id', $request->batch_id)
                                        ->where('module_id', $request->module_id)
                                        ->where('subject_id', $request->subject_id)
                                        ->get()->toArray();

        if (!empty($previousDataArr)) {
            foreach ($previousDataArr as $previousData) {
                $previousDataList['event_id'][$previousData['event_id']] = $previousData['event_id'];
                $previousDataList['weight'][$previousData['event_id']] = $previousData['weight'];
                $previousDataList['particular'][$previousData['event_id']] = $previousData['particular'];
            }
        }

        //submit wt chack Start
        $msg = '';
        $disabled = '';
        foreach ($targetArr as $target) {
            if (!empty($previousDataList['weight'][$target->id])) {
                $msg = __('label.WT_ALREADY_HAS_BEEN_SET_YOU_CAN_NOT_CHANGE_EVENT_TO_SUBJECT_RELATIONSHIP');
                $disabled = 'disabled';
            }
        }
        //submit wt chack End

        $html = view('eventToSubject.showEvent', compact('targetArr', 'previousDataList', 'msg', 'disabled'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveEvent(Request $request) {

        $eventArr = $request->event_id;
        $particularArr = $request->particular;
        $data = [];

        if (!empty($request->training_year_id) && !empty($request->batch_id) && !empty($request->module_id) && !empty($request->subject_id)) {
            if (!empty($request->event_id)) {
                foreach ($eventArr as $key => $eventId) {
                    $data[$key]['batch_id'] = $request->batch_id;
                    $data[$key]['module_id'] = $request->module_id;
                    $data[$key]['subject_id'] = $request->subject_id;
                    $data[$key]['event_id'] = $eventId;
                    $data[$key]['particular'] = !empty($particularArr[$eventId])?$particularArr[$eventId]:'0';
                    $data[$key]['updated_by'] = Auth::user()->id;
                    $data[$key]['updated_at'] = date('Y-m-d H:i:s');
                }
            }

            EventWtDistr::where('batch_id', $request->batch_id)
                    ->where('module_id', $request->module_id)
                    ->where('subject_id', $request->subject_id)
                    ->delete();
        }

        if (EventWtDistr::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_EVENT')), 401);
        }
    }

}
