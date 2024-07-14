<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\PlatoonToBatch;
use App\PlCmdrToPlatoon;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TrainingYear;
use App\Models\EventWtDistr;
use App\Models\TermToParticular;
use App\User;
use App\Models\Term;
use App\Models\Marking;
use Auth;
use DB;
use Illuminate\Http\Request;
use Response;

class TermToEventController extends Controller {

    public function index(Request $request) {

        //get only active training year
        $activeTrainingYearInfo = TrainingYear::where('status', '1')->first();

        if (empty($activeTrainingYearInfo)) {
            $void['header'] = __('label.PL_CMDR_TO_PLATOON');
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

        return view('termToEvent.index')->with(compact('activeTrainingYearInfo', 'batchList', 'termList'));
    }

    public function getTerm(Request $request) {

        $termList = ['0' => __('label.SELECT_TERM_OPT')] + TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                        ->where('term_to_batch.batch_id', $request->batch_id)
                        ->where('term_to_batch.center_id', 1 )
                        ->pluck('term.name', 'term.id')->toArray();

        $html = view('termToEvent.showTerm', compact('termList'))->render();

        return response()->json(['html' => $html]);
    }

    public function getEvent(Request $request) {

        //get event data
        $targetArr = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->select('event.id', 'event.name', 'event.code' ,'event_wt_distr.particular', 'event.trade')
                ->orderBy('event.order', 'asc')
                ->get();


        $prevDataArr = TermToEvent::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('term_id', $request->term_id)
                ->get();

                // dd($prevDataArr->toArray());

        $chackPrevDataArr = TermToEvent::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('term_id', $request->term_id)
                ->get();

        $termList = Term::pluck('name', 'id')->toArray();
        $prevDataList = [];
        if (!empty($prevDataArr)) {
            foreach ($prevDataArr as $item) {
                $prevDataList[$item->event_id][] = $item->term_id;
            }
        }



        $chackPrevDataList = [];
        if (!empty($chackPrevDataArr)) {
            foreach ($chackPrevDataArr as $item) {
                $chackPrevDataList[$item->event_id] = $item->term_id;
            }
        }

        //dependency check **** if assign marking where Term to Event relationship event disabled
        $markingCheck = Marking::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('term_id', $request->term_id)
                        ->pluck('weight', 'event_id')->toArray();

        //event assign term wise term to particular :: dependency check
        $termToParticular = TermToParticular::where('batch_id', $request->batch_id)
                        ->where('center_id', 1 )
                        ->where('term_id', $request->term_id)
                        ->pluck('particular_id', 'event_id')->toArray();


        //ENDOF Dependency

        $html = view('termToEvent.getEvent', compact('targetArr', 'termList', 'prevDataList', 'chackPrevDataList'
                        , 'markingCheck','termToParticular'))->render();
        return response()->json(['html' => $html]);
    }

    public function saveTermToEvent(Request $request) {
        $eventArr = $request->event_id;

        $data = [];
        $i = 0;
        if (!empty($eventArr)) {
            foreach ($eventArr as $eventId => $eventArr) {
                if (!empty($eventId)) {
                    $data[$i]['batch_id'] = $request->batch_id;
                    $data[$i]['center_id'] = 1 ;
                    $data[$i]['term_id'] = $request->term_id;
                    $data[$i]['event_id'] = $eventId;
                    $data[$i]['updated_at'] = date('Y-m-d H:i:s');
                    $data[$i]['updated_by'] = Auth::user()->id;
                }
                $i++;
            }
        }

        TermToEvent::where('batch_id', $request->batch_id)
                ->where('center_id', 1 )
                ->where('term_id', $request->term_id)
                ->delete();

        if (TermToEvent::insert($data)) {
            return Response::json(['success' => true], 200);
        } else {
            return Response::json(array('success' => false, 'message' => __('label.TERM_TO_EVENT_COULD_NOT_BE_ASSIGNED')), 401);
        }
        return redirect('termToEvent');
    }

}
