<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\PlatoonToBatch;
use App\PlCmdrToPlatoon;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TrainingYear;
use App\Models\ParticularWtDistr;
use App\Models\TermToParticular;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Module;
use App\Models\Subject;
use App\User;
use App\Models\Term;
use Auth;
use DB;
use Illuminate\Http\Request;
use Response;

class TermToParticularController extends Controller {

    public function index(Request $request) {
        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.TERM_TO_PARTICULAR');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + CenterToBatch::join('recruit_batch', 'recruit_batch.id', '=', 'center_to_batch.batch_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYearInfo->id)
                        ->where('center_to_batch.center_id', 1 )
                        ->where('recruit_batch.status', '1')
                        ->orderby('recruit_batch.id', 'desc')
                        ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();

        $termList = ['0' => __('label.SELECT_TERM_OPT')];
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')];

        return view('termToParticular.index')->with(compact('activeTrainingYearInfo', 'batchList', 'termList', 'eventList'));
    }

    public function getTerm(Request $request) {
        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                        ->where('term_to_batch.batch_id', $request->batch_id)
                        ->where('term_to_batch.center_id', 1 )
                        ->pluck('term.name', 'term.id')->toArray();



        $html = view('termToParticular.showTerm', compact('termList'))->render();

        return response()->json(['html' => $html]);
    }

    public function getEvent(Request $request) {

        $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + TermToEvent::join('event', 'event.id', '=', 'term_to_event.event_id')
                        ->join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                        ->where('term_to_event.batch_id', $request->batch_id)
                        ->where('term_to_event.center_id', 1 )
                        ->where('term_to_event.term_id', $request->term_id)
                        ->where('event_wt_distr.particular', '1')
                        ->pluck('event.name', 'event.id')->toArray();

        $html = view('termToParticular.getEvent', compact('eventList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getParticular(Request $request) {
        //get assigned event wise module and subject
        $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
                ->first();
        $moduleInfo = Module::find($moduleSubjectInfo->module_id);
        $subjectInfo = Subject::find($moduleSubjectInfo->subject_id);

        // get particular data
        $targetArr = ParticularWtDistr::join('particular', 'particular.id', '=', 'particular_wt_distr.particular_id')
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->where('particular_wt_distr.center_id', 1 )
                ->where('particular_wt_distr.event_id', $request->event_id)
                ->select('particular.id', 'particular.name', 'particular.trade')
                ->orderBy('particular.order', 'asc')
                ->get();


        $prevDataArr = TermToParticular::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->get();

        $termList = Term::pluck('name', 'id')->toArray();
        $prevDataList = [];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList['particular_id'][$item->particular_id] = $item->particular_id;
                $prevDataList['term_id'][$item->particular_id] = $item->term_id;
            }
        }

        //dependency check **** if assign marking where Term to particular relationship event disabled
        $markingCheck = Marking::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('term_id', $request->term_id)
                        ->where('event_id', $request->event_id)
                        ->select('event_id')->first();
        $msg = '';
        $disabled2 = '';
        if (!empty($markingCheck)) {
            $disabled2 = 'disabled';
            $msg = __('label.WT_ALREADY_HAS_BEEN_SET_YOU_CAN_NOT_CHANGE_TERM_TO_PARTICULAR_RELATIONSHIP');
        }
        //ENDOF Dependency

        $html = view('termToParticular.getParticular', compact('targetArr', 'prevDataList', 'termList', 'moduleInfo', 'subjectInfo'
                        , 'msg', 'disabled2'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveTermToParticular(Request $request) {
        $particularArr = $request->particular_id;

        $data = [];
        $i = 0;
        if (!empty($particularArr)) {
            foreach ($particularArr as $particularId => $item) {
                if (!empty($particularId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['center_id'] = 1 ;
                    $data[$i]['term_id'] = $request->term_id;
                    $data[$i]['event_id'] = $request->event_id;
                    $data[$i]['particular_id'] = $particularId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                }
                $i++;
            }
        }

        TermToParticular::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('term_id', $request->term_id)
                ->where('event_id', $request->event_id)
                ->delete();

        if (TermToParticular::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.TERM_TO_PARTICULAR_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('termToEvent');
    }

}
