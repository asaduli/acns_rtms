<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\TrainingYear;
use App\Models\Batch;
use App\Models\EventWtDistr;
use App\Models\Subject;
use App\Models\Configuration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class ConfigurationController extends Controller {

    public function index(Request $request) {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR')] + TrainingYear::where('status', '1')->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        $centerList = [];
        //get center List before and after generate
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            // $centerList = CenterToBatch::where('batch_id', $request->batch_id)
            //                 ->join('center', 'center.id', '=', 'center_to_batch.center_id')
            //                 ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }
        return view('configuration.index')->with(compact('trainingYearList', 'batchList', 'centerList'));
    }

    public function getBatch(Request $request) {
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('status', '!=', '0')
                        ->where('training_year_id', $request->training_year_id)
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        $view = view('configuration.getBatch', compact('batchList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getCenterSubject(Request $request) {
        //get center list
        $center = $subject = '';
        $eventList = array('0' => __('label.SELECT_EVENT_OPT'));
        if (empty($request->center_id)) {
            if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
                // $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('batch_id', $request->batch_id)
                //                 ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                //                 ->pluck('center.name', 'center.id')->toArray();
                if (!empty($centerList)) {
                    $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                    $center = view('configuration.showCenter', compact('centerList'))->render();
                }
            }
        }

        $centerId = '';
        if (!empty($request->center_id)) {
            $centerId = $request->center_id;
        }
        if (Auth::user()->group_id > 3) {
            $centerId = Auth::user()->center_id;
        }
        //get subject
        $targetArr = $previousDataList = [];
        if (!empty($centerId)) {
            $subjectArr = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                            ->where('event_wt_distr.batch_id', $request->batch_id)
                            ->orderBy('subject.order', 'asc')
                            ->pluck('subject.name', 'subject.id')->toArray();

            $previousDataArr = Configuration::where('batch_id', $request->batch_id)->get();

            if (!$previousDataArr->isEmpty()) {
                foreach ($previousDataArr as $previousData) {
                    $previousDataList['pass_mks_percent'][$previousData['subject_id']] = $previousData['pass_mks_percent'];
                    $previousDataList['event_id'][$previousData['subject_id']] = $previousData['event_id'];
                    $previousDataList['event_based_decision'][$previousData['subject_id']] = $previousData['event_based_decision'];
                }
            }

            $subject = view('configuration.showSubject', compact('subjectArr', 'eventList', 'previousDataList'))->render();
        }


        if (empty($request->center_id)) {
            return response()->json(['center' => $center]);
        } else {
            return response()->json(['subject' => $subject]);
        }
    }

    public function getEvent(Request $request) {
        //get event list
        $previousDataList = [];
        $subjectId = $request->subject_id;
        $eventList = array('0' => __('label.SELECT_EVENT_OPT')) + EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->where('event_wt_distr.subject_id', $request->subject_id)
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $previousDataArr = Configuration::where('batch_id', $request->batch_id)->get();

        if (!$previousDataArr->isEmpty()) {
            foreach ($previousDataArr as $previousData) {
                $previousDataList['event_id'][$previousData['subject_id']] = $previousData['event_id'];
            }
        }


        $event = view('configuration.showEvent', compact('eventList', 'subjectId', 'previousDataList'))->render();

        return response()->json(['event' => $event]);
    }

    public function saveSubject(Request $request) {

        $passMksArr = $request->pass_mks_percent;
        $eventArr = $request->event_id;
        $eventBasedArr = $request->event_based_decision;
        $subjectList = Subject::orderBy('subject.order', 'asc')->pluck('name', 'id')->toArray();

        $error = [];
        foreach ($subjectList as $subjectId => $parcent) {
            if (empty($parcent)) {
                $error['pass'][$subjectId] = $subjectList[$subjectId] . ' Pass Mks is required';
            }
            if(isset($eventBasedArr[$subjectId])?$eventBasedArr[$subjectId]:0 == '1') {
                if (empty($eventArr[$subjectId])) {
                    $error['event'][$subjectId] =  __('label.EVENT_IS_REQUIRED_FOR'). $subjectList[$subjectId];
                }
            }
        }
        if (!empty($error)) {
            return Response::json(array('success' => false, 'message' => $error), 400);
        }

        $data = [];
        if (!empty($request->training_year_id) && !empty($request->batch_id)) {

            foreach ($passMksArr as $subjectId => $parcent) {
                if (isset($eventBasedArr[$subjectId])) {
                    $eventBasedId = '1';
                } else {
                    $eventBasedId = '0';
                }
                $data[$subjectId]['batch_id'] = $request->batch_id;
                $data[$subjectId]['subject_id'] = $subjectId;
                $data[$subjectId]['event_id'] = !empty($eventArr[$subjectId]) ? $eventArr[$subjectId] : null;
                $data[$subjectId]['pass_mks_percent'] = $parcent;
                $data[$subjectId]['event_based_decision'] = $eventBasedId;
                $data[$subjectId]['updated_by'] = Auth::user()->id;
                $data[$subjectId]['updated_at'] = date('Y-m-d H:i:s');
            }


            Configuration::where('batch_id', $request->batch_id)
                    ->delete();
        }
        if (Configuration::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.COULD_NOT_SET_CENTER')), 401);
        }
    }

}
