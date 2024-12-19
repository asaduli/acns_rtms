<?php

namespace App\Http\Controllers;

use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Batch;
use App\Models\Bru;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BruAnalysisController extends Controller {

    public function index(Request $request) {
        $centerList = $finalBruArr = $bruList = [];

        $eventList = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                ->where('event_wt_distr.batch_id', $request->batch_id)
                                ->orderBy('event.order', 'asc')
                                ->pluck('event.name', 'event.id')->toArray();

        $eventList = array('0' => __('label.SELECT_EVENT_OPT')) + $eventList;

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::whereNot('status', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + Batch::where('training_year_id', $request->training_year_id)->whereNot('status', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        if ($request->generate == 'true') {
            $bruList = Bru::where('status', '1')
                            ->orderBy('order', 'asc')
                            ->pluck('name', 'id')
                            ->toArray();

            //Mark show (%) way squad wise total event
            $markingArr = Marking::join('recruit', 'recruit.id', 'marking.recruit_id')
                                ->join('bru', 'bru.id', 'recruit.bru_id')
                                ->where('marking.event_id', $request->event_id)
                                ->groupBy('marking.recruit_id', 'marking.event_id', 'bru.id')
                                ->selectRaw('sum(marking.weight) as total_weight, marking.event_id, marking.recruit_id, bru.id as bru_id')
                                ->get();

            $finalMarkingArr = $finalBruArr = [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {
                    $finalMarkingArr[$item->bru_id][$item->recruit_id] = $item->total_weight;
                    asort($finalMarkingArr[$item->bru_id]);
                    $finalBruArr[$item->bru_id]['max'] = max($finalMarkingArr[$item->bru_id]);
                    if (count($finalMarkingArr[$item->bru_id]) != 0) {
                        $finalBruArr[$item->bru_id]['average'] = array_sum($finalMarkingArr[$item->bru_id]) / count($finalMarkingArr[$item->bru_id]);
                    } else {
                        $finalBruArr[$item->bru_id]['average'] = 0;
                    }
                    $finalBruArr[$item->bru_id]['min'] = min($finalMarkingArr[$item->bru_id]);
                    $finalBruArr[$item->bru_id]['total_recruit'] = count($finalMarkingArr[$item->bru_id]);
                }
            }
        }

        return view('trendAnalysis.bruAnalysis.index')->with(compact('request', 'trainingYearList', 'batchList', 'eventList', 'centerList', 'finalBruArr', 'bruList'));
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('trendAnalysis.bruAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenterEvent(Request $request) {

        $eventList = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('event.order', 'asc')
                                    ->pluck('event.name', 'event.id')
                                    ->toArray();

        // if (!empty($eventList)) {
        $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;
        $event = view('trendAnalysis.bruAnalysis.showEvent', compact('eventList'))->render();
        // }

        return response()->json(['event' => $event]);
    }

    public function filter(Request $request) {
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect('bruAnalysis?training_year_id='
                            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                            . '&event_id=' . $request->event_id)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('bruAnalysis?generate=true&training_year_id='
                        . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                        . '&event_id=' . $request->event_id);
    }

}
