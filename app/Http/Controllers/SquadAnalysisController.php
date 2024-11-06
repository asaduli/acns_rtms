<?php

namespace App\Http\Controllers;

use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Batch;
use App\Models\RecruitToSquad;
use App\Models\TrainingYear;
use App\Models\TermToBatch;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Validator;

class SquadAnalysisController extends Controller
{

    public function index(Request $request)
    {
        $centerList = $finalSquadArr = $squadArr = $squadList = [];

        //get center List before and after generate trendAnalysis

        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->pluck('term.name', 'term.id')->prepend(__('label.SELECT_TERM_OPT'), '0')->toArray();


        //strin to array
        $subjectIdArr = Helper::stringToArray($request->subject_id);
        $eventIdArr = Helper::stringToArray($request->event_id);
        $squadIdArr = Helper::stringToArray($request->squad_id);


        //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        //get event List before and after generate trendAnalysis
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->when(!empty($request->subject_id), function ($query) use ($subjectIdArr) {
                $query->whereIn('event_wt_distr.subject_id', $subjectIdArr);
            });

        $eventList = $eventList->orderBy('event.order', 'asc')
            ->pluck('event.name', 'event.id')->toArray();

        //get squad List before and after generate trendAnalysis
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')->toArray();

        $batchList = Batch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();

        if ($request->generate == 'true') {

            $squadList = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
                ->where('recruit_to_squad.batch_id', $request->batch_id)
                ->where('recruit_to_squad.term_id', $request->term_id)
                ->pluck('squad.name', 'squad.id')->toArray();


            //for show on var chart
            $squadArr = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
                ->where('recruit_to_squad.batch_id', $request->batch_id)
                ->where('recruit_to_squad.term_id', $request->term_id)
                ->when($squadIdArr, function ($query, $squadIdArr) {
                    $query->whereIn('squad.id', $squadIdArr);
                })
                ->pluck('squad.name', 'squad.id')->toArray();


            //Mark show (%) way squad wise total event
            $markingArr = Marking::join('recruit_to_squad', function ($join) use ($request) {
                $join->on('recruit_to_squad.recruit_id', 'marking.recruit_id')
                    ->where('recruit_to_squad.batch_id', $request->batch_id)
                    ->where('recruit_to_squad.term_id', $request->term_id);
            })
                ->where('marking.term_id', $request->term_id)
                ->where('marking.batch_id', $request->batch_id);

            if (empty($request->event_id)) {
                $markingArr = $markingArr->whereIn('marking.subject_id', $subjectIdArr);
            }
            if (!empty($request->event_id)) {
                $markingArr = $markingArr->whereIn('marking.event_id', $eventIdArr);
            }

            $markingArr = $markingArr->groupBy('marking.recruit_id', 'marking.event_id')
                ->select(
                    DB::raw('sum(marking.weight) as total_weight'),
                    'event_id',
                    'marking.recruit_id',
                    'recruit_to_squad.squad_id'
                )->get();

            $finalMarkingArr = $finalSquadArr = [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {

                    $finalMarkingArr[$item->squad_id][$item->recruit_id] = $item->total_weight;
                    asort($finalMarkingArr[$item->squad_id]);
                    $finalSquadArr[$item->squad_id]['max'] = max($finalMarkingArr[$item->squad_id]);
                    if (count($finalMarkingArr[$item->squad_id]) != 0) {
                        $finalSquadArr[$item->squad_id]['average'] = array_sum($finalMarkingArr[$item->squad_id]) / count($finalMarkingArr[$item->squad_id]);
                    } else {
                        $finalSquadArr[$item->squad_id]['average'] = 0;
                    }

                    $finalSquadArr[$item->squad_id]['min'] = min($finalMarkingArr[$item->squad_id]);
                }
            }

            // dd($markingArr, $finalMarkingArr);

        } //if debug true

        return view('trendAnalysis.squadAnalysis.index')->with(compact(
            'request',
            'trainingYearList',
            'batchList',
            'eventList',
            'centerList',
            'termList',
            'finalSquadArr',
            'squadArr',
            'squadList',
            'squadIdArr',
            'subjectList',
            'subjectIdArr',
            'eventIdArr'
        ));
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();

        if (!empty($batchList)) {
            $html = view('trendAnalysis.squadAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTermSubject(Request $request)
    {
        $showTerm = $subject = '';

        //get batch wise module and subject
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->pluck('term.name', 'term.id')->prepend(__('label.SELECT_TERM_OPT'), '0')->toArray();

        if (!empty($termList)) {
            $showTerm = view('trendAnalysis.squadAnalysis.showTerm', compact('termList'))->render();
        }

        //SUBJECT LIST
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        $subject = view('trendAnalysis.squadAnalysis.showSubject', compact('subjectList'))->render();

        return response()->json(['showTerm' => $showTerm, 'subject' => $subject]);
    }

    public function getEvent(Request $request)
    {

        $event = '';
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id);
        if (!empty($request->subject_id)) {
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
        }
        $eventList = $eventList->orderBy('event.order', 'asc')
            ->pluck('event.name', 'event.id')->toArray();

        $event = view('trendAnalysis.squadAnalysis.showEvent', compact('eventList'))->render();

        return response()->json(['event' => $event]);
    }
    public function getSquad(Request $request)
    {

        $squadList = RecruitToSquad::join('squad', 'squad.id', '=', 'recruit_to_squad.squad_id')
            ->where('recruit_to_squad.batch_id', $request->batch_id)
            ->where('recruit_to_squad.term_id', $request->term_id)
            ->pluck('squad.name', 'squad.id')->toArray();


        $squad = view('trendAnalysis.squadAnalysis.showSquad', compact('squadList'))->render();

        return response()->json(['squad' => $squad]);
    }


    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'subject_id' => 'required|not_in:0',
        ];

        //array to string
        $subjectId = Helper::arrayToString($request->subject_id);
        $eventId = Helper::arrayToString($request->event_id);
        $squadId = Helper::arrayToString($request->squad_id);


        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('squadAnalysis?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id  . '&term_id=' . $request->term_id .
                '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&squad_id=' . $squadId)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('squadAnalysis?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&term_id=' . $request->term_id .
            '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&squad_id=' . $squadId);
    }
}
