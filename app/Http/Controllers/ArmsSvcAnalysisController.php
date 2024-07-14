<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;

use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ArmsService;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Validator;

class ArmsSvcAnalysisController extends Controller {

    public function index(Request $request) {
        $centerList = $finalArmSvcArr = $armsSvcList = [];

        //get center List before and after generate trendAnalysis

        //get event List before and after generate trendAnalysis
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();

        $eventList = array('0' => __('label.SELECT_EVENT_OPT')) + $eventList;



        //get platoon List before and after generate trendAnalysis
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)->where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();

        if ($request->generate == 'true') {

            //get Arms & svc list
            $armsSvcList = ArmsService::where('status', '1')
                            ->orderBy('order', 'asc')
                            ->pluck('code', 'id')->toArray();

            //Mark show (%) way platoon wise total event
            $markingArr = Marking::join('recruit', 'recruit.id', '=', 'marking.recruit_id')
                    ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                    ->where('marking.batch_id', $request->batch_id)
                     ->where('marking.center_id', 1);

            $markingArr = $markingArr->where('marking.event_id', $request->event_id)
                            ->groupBy('marking.recruit_id', 'marking.event_id', 'arms_service.id')
                            ->select(DB::raw('sum(marking.weight) as total_weight')
                                    , 'marking.event_id', 'marking.recruit_id', 'arms_service.id as armsSvcId')->get();


            $finalMarkingArr = $finalArmSvcArr = [];
            if (!$markingArr->isEmpty()) {
                foreach ($markingArr as $item) {
                    $finalMarkingArr[$item->armsSvcId][$item->recruit_id] = $item->total_weight;
                    asort($finalMarkingArr[$item->armsSvcId]);
                    $finalArmSvcArr[$item->armsSvcId]['max'] = max($finalMarkingArr[$item->armsSvcId]);
                    if (count($finalMarkingArr[$item->armsSvcId]) != 0) {
                        $finalArmSvcArr[$item->armsSvcId]['average'] = array_sum($finalMarkingArr[$item->armsSvcId]) / count($finalMarkingArr[$item->armsSvcId]);
                    } else {
                        $finalArmSvcArr[$item->armsSvcId]['average'] = 0;
                    }
                    $finalArmSvcArr[$item->armsSvcId]['min'] = min($finalMarkingArr[$item->armsSvcId]);
                    $finalArmSvcArr[$item->armsSvcId]['total_recruit'] = count($finalMarkingArr[$item->armsSvcId]);
                }
            }
        } //if debug true



        return view('trendAnalysis.armsSvcAnalysis.index')->with(compact('request', 'trainingYearList', 'batchList', 'eventList'
                                , 'centerList', 'finalArmSvcArr', 'armsSvcList'));
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('trendAnalysis.armsSvcAnalysis.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenterEvent(Request $request) {
        $center = $event = '';

        //get center list
        if (empty($request->center_id)) {
            if (in_array(Auth::user()->group_id, ['1', '2'])) {
                $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('batch_id', $request->batch_id)
                                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                                ->pluck('center.name', 'center.id')->toArray();
                if (!empty($centerList)) {
                    $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                    $center = view('trendAnalysis.armsSvcAnalysis.showCenter', compact('centerList'))->render();
                }
            }
        }

        //get event
        $eventList = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                        ->where('event_wt_distr.batch_id', $request->batch_id)
                        ->orderBy('event.order', 'asc')
                        ->pluck('event.name', 'event.id')->toArray();
        if (!empty($eventList)) {
            $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;
            $event = view('trendAnalysis.armsSvcAnalysis.showEvent', compact('eventList'))->render();
        }

        return response()->json(['center' => $center, 'event' => $event]);
    }

    public function filter(Request $request) {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
        ];
     

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('armsSvcAnalysis?training_year_id='
                                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                                    . '&event_id=' . $request->event_id)
                            ->withInput()
                            ->withErrors($validator);
        }

        return redirect('armsSvcAnalysis?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&event_id=' . $request->event_id);
    }

}
