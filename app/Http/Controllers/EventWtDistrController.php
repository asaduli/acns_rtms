<?php

namespace App\Http\Controllers;
use App\Models\ModuleWtDistr;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\SubjectWtDistr;
use App\Models\EventWtDistr;
use App\Models\EventMarkingLock;
use App\Models\Marking;
use App\Models\ParticularMarkingLock;
use App\Models\ParticularWtDistr;
use Response;
use Auth;
use Illuminate\Http\Request;

class EventWtDistrController extends Controller {

    public function index(Request $request) {
        $activeTrainingYear = TrainingYear::where('status', '1')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.EVENT_WT_DISTRIBUTION');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $activeTrainingYear->id)
                                                                    ->orderBy('id', 'desc')
                                                                    ->pluck('name', 'id')
                                                                    ->toArray();
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];
        return view('eventWtDistr.index')->with(compact('activeTrainingYear', 'batchList', 'moduleList', 'subjectList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')];
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];

        $view = view('eventWtDistr.getBatch', compact('batchList'))->render();
        $module = view('eventWtDistr.getModule', compact('moduleList'))->render();
        $subject = view('eventWtDistr.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view, 'module' => $module, 'subject' => $subject]);
    }

    public function getModule(Request $request) {
        $moduleList = ['0' => __('label.SELECT_MODULE_OPT')] + ModuleWtDistr::join('module', 'module.id', '=', 'module_wt_distr.module_id')
                        ->where('module_wt_distr.batch_id', $request->batch_id)
                        ->where('module.observation_type', '0')
                        ->orderBy('module.order', 'asc')
                        ->pluck('module.name', 'module.id')->toArray();
        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')];

        $view = view('eventWtDistr.getModule', compact('moduleList'))->render();
        $subject = view('eventWtDistr.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view, 'subject' => $subject]);
    }

    public function getSubject(Request $request) {

        $subjectList = ['0' => __('label.SELECT_SUBJECT_OPT')] + SubjectWtDistr::join('subject', 'subject.id', '=', 'subject_wt_distr.subject_id')
                        ->where('subject_wt_distr.batch_id', $request->batch_id)
                        ->where('subject_wt_distr.module_id', $request->module_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $view = view('eventWtDistr.getSubject', compact('subjectList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getEvent(Request $request) {

        $msg = '';
        $disabled = '';

        $subjectWt = SubjectWtDistr::where('batch_id', $request->batch_id)
                ->where('module_id', $request->module_id)
                ->where('subject_id', $request->subject_id)
                ->first();
        if (empty($subjectWt->weight)) {
            return Response::json(array('success' => false, 'message' => __('label.SUBJECT_WT_NOT_SET')), 401);
        }

        $events =  EventWtDistr::where('batch_id', $request->batch_id)
        ->where('module_id', $request->module_id)
        ->where('subject_id', $request->subject_id)
        ->get();


        if ($events->isEmpty()) {
            return Response::json(array('success' => false, 'message' => __('label.EVENT_NOT_FOUND').'. '.__('label.PLEASE_SET_EVENT_TO_SUBJECT_RELATIONSHIP_FOR_THIS_SUBJECT')), 402);
        }




        $previousDataList = [];

        $targetArr = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->select('event_wt_distr.id', 'event_wt_distr.weight', 'event_wt_distr.mark'
                        , 'event_wt_distr.particular', 'event.name', 'event.code','event.trade as event_trade', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.module_id', $request->module_id)
                ->where('event_wt_distr.subject_id', $request->subject_id)
                ->get();



        if (!$targetArr->isEmpty()) {
            $eventId = [];
            foreach ($targetArr as $key => $item) {
                $eventId[] = $item->event_id;
            }

            $markingData =Marking::where('batch_id',$request->batch_id)->whereIn('event_id',$eventId)->get();

            $eventMarkingLock = EventMarkingLock::where('batch_id', $request->batch_id)
                            ->whereIn('event_id', $eventId)->first();
            $particularMarkingLock = ParticularMarkingLock::where('batch_id', $request->batch_id)
                            ->whereIn('event_id', $eventId)->first();

            if (!empty($eventMarkingLock) || !empty($particularMarkingLock || $markingData->isNotEmpty())) {
                $msg = __('label.MARK_HAS_BEEN_PUN_CAN_NOT_MODIFY') . ' ' . __('label.EVENT_WT_DISTR') . '.';
                $disabled = 'disabled';
            }
        }

        $html = view('eventWtDistr.showEvent', compact('targetArr', 'previousDataList', 'subjectWt', 'msg', 'disabled'))->render();
        $subjectWt = view('eventWtDistr.getSubjectWt', compact('subjectWt'))->render();
        return response()->json(['html' => $html, 'subjectWt' => $subjectWt]);
    }

    public function saveEvent(Request $request) {

        $subjectTotalWt = $request->subject_total_wt;
        $totalWt = $request->total_wt;
        $weightArr = $request->weight;
        $markArr = $request->mark;
        $particularArr = $request->particular;

        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.module_id', $request->module_id)
                        ->where('event_wt_distr.subject_id', $request->subject_id)
                        ->pluck('event.code', 'event_wt_distr.id')->toArray();

        // Start error msg
        $error = [];

        if ($subjectTotalWt != $totalWt) {
            return Response::json(array('success' => false, 'message' => __('label.EVENT_TOTAL_WT_SHOULD_BE') . $subjectTotalWt), 401);
        }
        foreach ($weightArr as $id => $weight) {
            if (empty($weight) && !empty($markArr[$id])) {
                $error[$id] = $eventList[$id] . ' ' . __('label.WT_NOT_PUT');
            }
//            else if (empty($weight) && empty($markArr[$id]) && empty($particularArr[$id])) {
//                $error[$id] = $eventList[$id] . ' ' . __('label.MKS_AND_WT_NOT_PUT');
//            } else if (!empty($weight) && empty($markArr[$id]) && empty($particularArr[$id])) {
//                $error[$id] = $eventList[$id] . ' ' . __('label.MKS_NOT_PUT');
//            }
        }
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }



        if (!empty($weightArr)) {
            foreach ($weightArr as $id => $weight) {
                $data['mark'] = !empty($markArr[$id]) ? $markArr[$id] : null;
                $data['weight'] = !empty($weight) ? $weight : null;
                $data['updated_by'] = Auth::user()->id;
                $data['updated_at'] = date('Y-m-d h:s:i');
                $update = EventWtDistr::where('id', $id)->update($data);
            }
        }
        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_MKS_AND_WT')), 401);
        }
    }

    public function removeWt(Request $request) {



    //    $detailEventdependentData = ParticularWtDistr::where([['batch_id', $request->batch_id],['module_id', $request->module_id],['subject_id',$request->subject_id]])->first();

    //       if (!empty($detailEventdependentData)) {
    //         return Response::json(array('success' => false, 'message' => __('label.EVENT_MSK_WT_COULD_NOT_REMOVED').'. '. __('label.DETAILS_EVENT_MKS_&_WT_MUST_REMOVED_FIRST')), 401);
    //     }

    //     $markingDependentData =  Marking::where([['batch_id', $request->batch_id],['module_id', $request->module_id],['subject_id',$request->subject_id]])->first();

    //     if (!empty($markingDependentData)) {
    //         return Response::json(array('success' => false, 'message' => __('label.EVENT_MSK_WT_COULD_NOT_REMOVED').'. '. __('label.EVENT_MKS_HAS_BEEN_PUT')), 401);
    //     }

        $update = EventWtDistr::where('batch_id', $request->batch_id)
                ->where('module_id', $request->module_id)
                ->where('subject_id', $request->subject_id)
                ->update(['weight'=>null,'mark'=>null]);

        if ($update) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.EVENT_MSK_WT_COULD_NOT_REMOVED')), 401);
        }
    }

}

