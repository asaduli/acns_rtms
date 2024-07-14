<?php

namespace App\Http\Controllers;

use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\TermToEvent;

use App\Models\Event;
use App\Models\Subject;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Validator;
use Session;
use Response;

class RecruitPerformanceController extends Controller {

    public function index(Request $request) {

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('recruit_batch.status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get event List before and after generate report
        //string to Array
        $chestNo = Helper::stringToArray($request->chest_no);

        $centerIdArr = Recruit::whereIn('army_no', $chestNo)
                        ->where('batch_id', $request->batch_id)
                        ->pluck('center_id', 'recruit_no')->toArray();



        //strin to array
        $subjectIdArr = Helper::stringToArray($request->subject_id);
        $event_id = Helper::stringToArray($request->event_id);

        //SUBJECT LIST
        $subjectList = $eventList = $eventOrSubjectArr = $targetArr = $recruitIdArr =
        [];
        if (!empty($centerIdArr)) {


            $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                            ->where('event_wt_distr.batch_id', $request->batch_id)
                            ->orderBy('subject.order', 'asc')
                            ->pluck('subject.name', 'subject.id')->toArray();

            $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                            ->where('event_wt_distr.batch_id', $request->batch_id)
                            ->whereIn('event_wt_distr.subject_id', $subjectIdArr)
                            ->orderBy('event.order', 'asc')
                            ->pluck('event.name', 'event.id')->toArray();
        }


        if ($request->generate == 'true') {

            $eventInfo = Event::whereIn('id', $event_id)
                            ->orderBy('order', 'asc')
                            ->pluck('name', 'id')->toArray();

            $subjectInfo = Subject::whereIn('id', $subjectIdArr)
                            ->orderBy('order', 'asc')
                            ->pluck('name', 'id')->toArray();

            if (!empty($request->event_id)) {
                $eventOrSubjectArr = $eventInfo;
            } else {
                if (!empty($request->subject_id)) {
                    $eventOrSubjectArr = $subjectInfo;
                }
            }


            $recruitIdArr = Recruit::whereIn('recruit.army_no', $chestNo)
                            ->pluck('id', 'army_no')->toArray();




            //get assigned mark data
            $markArr = Marking::whereIn('marking.recruit_id', $recruitIdArr);
            if (!empty($request->event_id)) {
                $markArr = $markArr->whereIn('marking.event_id', $event_id)
                        ->groupBy('marking.event_id');
            } else {
                if (!empty($request->subject_id)) {
                    $markArr = $markArr->whereIn('marking.subject_id', $subjectIdArr)
                            ->groupBy('marking.subject_id');
                }
            }
            $markArr = $markArr->groupBy('marking.recruit_id')
                            ->select(DB::raw('SUM(marking.weight) as total_weight'), 'marking.recruit_id', 'marking.subject_id', 'marking.event_id')->get();





            $markDataArr = [];
            if (!empty($markArr)) {
                foreach ($markArr as $item) {
                    if (!empty($request->event_id)) {
                        $markDataArr[$item->event_id][$item->recruit_id]['wt'] = $item->total_weight;
                    } else {
                        if (!empty($request->subject_id)) {
                            $markDataArr[$item->subject_id][$item->recruit_id]['wt'] = $item->total_weight;
                        }
                    }
                }
            }



            $targetArr = [];
            if (!empty($recruitIdArr)) {
                foreach ($recruitIdArr as $chest_no => $recruit_id) {
                    if (!empty($eventOrSubjectArr)) {
                        foreach ($eventOrSubjectArr as $eventOrSubId => $eventOrSubName) {
                            $targetArr[$eventOrSubId][$chest_no] = !empty($markDataArr[$eventOrSubId][$recruit_id]['wt']) ? Helper::numberformat($markDataArr[$eventOrSubId][$recruit_id]['wt']) : Helper::numberformat(0);
                        }
                    }
                }
            }
        } //if debug true


        return view('trendAnalysis.recruitPerformance.index')->with(compact('request', 'batchList', 'eventList'
                                , 'event_id', 'eventOrSubjectArr', 'targetArr', 'recruitIdArr', 'subjectList'
                                , 'subjectIdArr','centerIdArr'));
    }

    public function getSubject(Request $request) {
        $html = '';
        $chestNo = [];
        if (!empty($request->chest_no)) {
            $chestNo = explode(',', $request->chest_no);
            $chestNo = array_map('trim', $chestNo);
        }



        $batchName = RecruitBatch::where('id', $request->batch_id)->select('name')->first();

        $recruitIdArr = Recruit::whereIn('army_no', $chestNo)
                        ->where('batch_id', $request->batch_id)
                        ->pluck('id', 'army_no')->toArray();

        $errorArr = [];
        if (!empty($chestNo)) {
            foreach ($chestNo as $val) {
                if (!array_key_exists($val, $recruitIdArr)) {
                    if (!empty($batchName)) {
                        $errorArr[] = __('label.CHEST_NO') . ' ' . $val . ' '.__('label.RECRUIT') . ' '. __('label.NOT_FOUND_OF_RECRUIT_NO') . ' ' . $batchName->name . ' ' . __('label.BATCH');
                    }
                }
            }
            if (!empty($errorArr)) {
                return Response::json(array('success' => false, 'message' => $errorArr), 400);
            }
        }

    

        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('subject.order', 'asc')
                        ->pluck('subject.name', 'subject.id')->toArray();

        $html = view('trendAnalysis.recruitPerformance.showSubject', compact('subjectList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getEvent(Request $request) {
        $html = '';

        //        $eventList = TermToEvent::join('event', 'event.id', '=', 'term_to_event.event_id')
//                        ->where('term_to_event.batch_id', $request->batch_id)
//                        ->whereIn('term_to_event.center_id', $centerIdArr)
//                        ->pluck('event.name', 'event.id')->toArray();

        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->whereIn('event_wt_distr.subject_id', $request->subject_id)
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $html = view('trendAnalysis.recruitPerformance.showEvent', compact('eventList'))->render();
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {


        $messages = [];
        $rules = [
            'chest_No' => 'required',
            'batch_id' => 'required|not_in:0',
            'subject_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        //array to string function call
        $chestNo = Helper::arrayToStringUseComma($request->chest_no);


        $eventId = Helper::arrayToString($request->event_id);
        $subjectId = Helper::arrayToString($request->subject_id);

        if ($validator->fails()) {
            return redirect('recruitPerformance?batch_id=' . $request->batch_id
                                    . '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&chest_no=' . $chestNo)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('recruitPerformance?generate=true&batch_id=' . $request->batch_id
                . '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&chest_no=' . $chestNo);
    }

}
