<?php

namespace App\Http\Controllers;

use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Recruit;
use App\Models\Batch;
use App\Models\Event;
use App\Models\Subject;
use App\Models\TrainingYear;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class RecruitPerformanceController extends Controller {

    public function index(Request $request) {

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        $batches = TrainingYear::with('batches')
                                ->active()
                                ->limit(1)
                                ->get();

        $batchList += $batches->pluck('name', 'id')->toArray();

        $subjectList = EventWtDistr::join('subject', 'subject.id', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')
                                    ->toArray();

        $eventList = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                ->where('event_wt_distr.batch_id', $request->batch_id)
                                ->whereIn('event_wt_distr.subject_id', explode(',', $request->subject_id))
                                ->orderBy('event.order', 'asc')
                                ->pluck('event.name', 'event.id')
                                ->toArray();

        if($request->missing('generate')){
            return view('trendAnalysis.recruitPerformance.index', compact('batchList', 'subjectList'));
        }

        if ($request->event_id) {
            $eventOrSubjectArr = Event::whereIn('id', explode(',', $request->event_id))
                                        ->orderBy('order', 'asc')
                                        ->pluck('name', 'id')->toArray();
        } else if($request->subject_id){
            $eventOrSubjectArr = Subject::whereIn('id', explode(',', $request->subject_id))
                                        ->orderBy('order', 'asc')
                                        ->pluck('name', 'id')->toArray();
        }

        $recruitIdArr = Recruit::whereIn('recruit.recruit_no', explode(',', $request->recruit_no))
                                ->pluck('id', 'recruit_no')
                                ->toArray();

        $markArr = Marking::whereIn('marking.recruit_id', $recruitIdArr)
                            ->when(explode(',', $request->event_id), function($query, $eventArr) {
                                $query->whereIn('marking.event_id', $eventArr)
                                    ->groupBy('marking.event_id');
                            })
                            ->when(explode(',' ,$request->subject_id), function($query, $subjectArr) {
                                $query->whereIn('marking.subject_id', $subjectArr)
                                    ->groupBy('marking.subject_id');
                            })
                            ->groupBy('marking.recruit_id')
                            ->selectRaw('SUM(marking.weight) as total_weight, marking.recruit_id, marking.subject_id, marking.event_id')
                            ->get();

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

        return view('trendAnalysis.recruitPerformance.index')->with(compact('batchList', 'eventList', 'eventOrSubjectArr',
                                                                            'targetArr', 'recruitIdArr', 'subjectList'));
    }

    public function getSubject(Request $request) {

        if ($request->recruit_no) {
            $recruitNo = explode(',', $request->recruit_no);
            $recruitNo = array_map('trim', $recruitNo);
        }

        $batchName = Batch::where('id', $request->batch_id)->select('name')->first();

        $recruitIdArr = Recruit::whereIn('recruit_no', $recruitNo)
                                ->where('batch_id', $request->batch_id)
                                ->pluck('id', 'recruit_no')
                                ->toArray();

        $errorArr = [];
        if (!empty($recruitNo)) {
            foreach ($recruitNo as $val) {
                if (!array_key_exists($val, $recruitIdArr)) {
                    if (!empty($batchName)) {
                        $errorArr[] = __('label.RECRUIT_NO') . ' ' . $val . ' '.__('label.RECRUIT') . ' '. __('label.NOT_FOUND_OF_RECRUIT_NO') . ' ' . $batchName->name . ' ' . __('label.BATCH');
                    }
                }
            }
            if (!empty($errorArr)) {
                return response(['success' => false, 'message' => $errorArr], 400);
            }
        }

        $subjectList = EventWtDistr::join('subject', 'subject.id', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();

        $html = view('trendAnalysis.recruitPerformance.showSubject', compact('subjectList'))->render();
        return response()->json(['html' => $html]);
    }

    public function getEvent(Request $request) {

        $eventList = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->whereIn('event_wt_distr.subject_id', $request->subject_id)
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $html = view('trendAnalysis.recruitPerformance.showEvent', compact('eventList'))->render();
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request) {

        $rules = [
            'batch_id' => 'required|not_in:0',
            'recruit_no' => 'required',
            'subject_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        $eventId = Helper::arrayToString($request->event_id);
        $subjectId = Helper::arrayToString($request->subject_id);

        $query = Arr::query([
            'batch_id' => $request->batch_id,
            'recruit_no' => $request->recruit_no,
            'subject_id' => $subjectId,
            'event_id' => $eventId,
        ]);

        if ($validator->fails()) {
            return redirect("recruitPerformance?$query")
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect("recruitPerformance?generate=true&$query");
    }
}
