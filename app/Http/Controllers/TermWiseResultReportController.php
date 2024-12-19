<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Batch;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ModifyRctPosition;
use App\Models\ModifyRctPositionLock;
use App\Models\ParticularWtDistr;
use App\Models\RecruitToSquad;
use App\Models\SquadToBatch;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TrainingYear;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class TermWiseResultReportController extends Controller
{
    //
    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white'],
    ];

    public function index(Request $request)
    {

        $termId = $request->term_id;
        $batchId = $request->batch_id;
        $batteryId = $request->battery_id;

        //get training year list
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')->toArray();

        $batchList = ['0' => __('label.SELECT_BATCH_OPT')];
        $batteryList = array('0' => __('label.ALL_BATTERY'));
        $squadList = array('0' => __('label.ALL_SQUAD'));
        $termList = array('0' => __('label.SELECT_TERM_OPT'));
        $eventList = array('0' => __('label.SELECT_EVENT_OPT'));

        if ($request->generate == 'true') {

            $sortByList = ['army_no' => __('label.ARMY_NO'), 'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            $batchList = Batch::where('training_year_id', $request->training_year_id)
                ->where('status', '!=', '0')
                ->orderBy('id', 'desc')
                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();


            //get battery list
            $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

            $squadList = ['0' => __('label.ALL_SQUAD')] +
            SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
                ->join('battery_to_squad', function ($join) use ($batchId) {
                    $join->on('battery_to_squad.squad_id', 'squad.id')->where('battery_to_squad.batch_id', $batchId);
                })
                ->where('squad_to_batch.batch_id', $batchId)
                ->when($batteryId, function ($query, $batteryId) {
                    return $query->where('battery_to_squad.battery_id', $batteryId);
                })
                ->orderBy('squad.order', 'asc')
                ->pluck('squad.name', 'squad.id')->toArray();

            $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                ->where('term_to_batch.batch_id', $request->batch_id)
                ->pluck('term.name', 'term.id')->toArray();

            $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                ->where('term_to_event.batch_id', $request->batch_id)
                ->where('term_to_event.term_id', $request->term_id)
                ->pluck('event.name', 'event.id')->prepend(__('label.SELECT_EVENT_OPT'), '0')->toArray();

            //get recruit data

            $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                        ->leftJoin('battery_to_squad', function ($join) use ($batchId) {
                                            $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')->where('battery_to_squad.batch_id', $batchId);
                                        })
                                        ->where('recruit_to_squad.batch_id', $request->batch_id)
                                        ->where('recruit_to_squad.term_id', $request->term_id)
                                        ->when($request->battery_id, function ($query, $batteryId) {
                                            return $query->where('battery_to_squad.battery_id', $batteryId);
                                        })->when($request->squad_id, function ($query, $squadId) {
                                        return $query->where('recruit_to_squad.squad_id', $squadId);
                                    })->select('recruit.*', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                                        ->when(($request->sort == 'recruit_no'), function ($query) {
                                            return $query->orderBy('recruit.recruit_no', 'asc');
                                        })->when(($request->sort == 'army_no' || empty($request->sort)), function ($query) {
                                        return $query->orderBy('recruit.army_no', 'asc');
                                    })->get();

                                    //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->join('term_to_event', 'term_to_event.event_id', 'event.id')
                ->where('term_to_event.batch_id', $request->batch_id)
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_event.term_id', $request->term_id)
                ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('event.order', 'asc')
                ->get();
            $eventData = $eventMksWtArr = $headerMksWtTotalArr =[];
            if (!empty($eventArr)) {
                foreach ($eventArr as $event) {
                    $eventData[$event->id]['mark'] = $event->mark;
                    $eventData[$event->id]['weight'] = $event->weight;
                }
            }
            $particularArr = ParticularWtDistr::join('term_to_particular', 'term_to_particular.particular_id', 'particular_wt_distr.particular_id')
                ->where('term_to_particular.batch_id', $request->batch_id)
                ->where('particular_wt_distr.batch_id', $request->batch_id)
                ->where('term_to_particular.term_id', $request->term_id)
                ->select(DB::raw('sum(particular_wt_distr.mark) as mark'), DB::raw('sum(particular_wt_distr.weight) as weight'), 'particular_wt_distr.event_id')
                ->groupBy('particular_wt_distr.event_id')
                ->get();
            $particularData = [];
            if (!empty($particularArr)) {
                foreach ($particularArr as $particular) {
                    $particularData[$particular->event_id]['mark'] = $particular->mark;
                    $particularData[$particular->event_id]['weight'] = $particular->weight;
                }
            }

            if (!empty($eventData)) {
                foreach ($eventData as $eventId => $item) {
                    $eventMksWtArr[$eventId]['mark'] = !empty($particularData[$eventId]['mark']) ? $particularData[$eventId]['mark'] : $item['mark'];
                    $eventMksWtArr[$eventId]['weight'] = !empty($particularData[$eventId]['weight']) ? $particularData[$eventId]['weight'] : $item['weight'];
                }
            }

            if (!empty($eventData)) {
                foreach ($eventMksWtArr as $item) {
                    $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                    $headerMksWtTotalArr['total_mark'] += $item['mark'];

                    $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                    $headerMksWtTotalArr['total_weight'] += $item['weight'];
                }
            }

            $markArr = Marking::where('batch_id', $request->batch_id)
                ->where('term_id', $termId)
                ->select('marking.recruit_id', 'marking.mark', 'marking.weight', 'marking.event_id')->get();

            if ($markArr->isNotEmpty()) {
                foreach ($markArr as $mark) {
                    $markData[$mark->recruit_id][$mark->event_id]['mark'] = !empty($markData[$mark->recruit_id][$mark->event_id]['mark']) ? $markData[$mark->recruit_id][$mark->event_id]['mark'] : 0;
                    $markData[$mark->recruit_id][$mark->event_id]['mark'] += $mark->mark;

                    $markData[$mark->recruit_id][$mark->event_id]['weight'] = !empty($markData[$mark->recruit_id][$mark->event_id]['weight']) ? $markData[$mark->recruit_id][$mark->event_id]['weight'] : 0;
                    $markData[$mark->recruit_id][$mark->event_id]['weight'] += $mark->weight;

                    $totalMark[$mark->recruit_id]['event_total_mark'] = !empty($totalMark[$mark->recruit_id]['event_total_mark']) ? $totalMark[$mark->recruit_id]['event_total_mark'] : 0;
                    $totalMark[$mark->recruit_id]['event_total_mark'] += $mark->mark;

                    $totalMark[$mark->recruit_id]['event_total_weight'] = !empty($totalMark[$mark->recruit_id]['event_total_weight']) ? $totalMark[$mark->recruit_id]['event_total_weight'] : 0;
                    $totalMark[$mark->recruit_id]['event_total_weight'] += $mark->weight;
                }
            }

            $targetArr = [];
            if (!empty($recruitArr)) {
                foreach ($recruitArr as $recruit) {
                    $targetArr[$recruit->id]['recruit_no'] = $recruit->recruit_no;
                    $targetArr[$recruit->id]['army_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : '';
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '');
                    $targetArr[$recruit->id]['squad_id'] = $recruit->squad_id;
                    $targetArr[$recruit->id]['battery_id'] = $recruit->battery_id;
                    foreach ($eventList as $eventId => $values) {

                        if (!empty($eventId)) {
                            $targetArr[$recruit->id]['marking'][$eventId]['mark'] = isset($markData[$recruit->id][$eventId]['mark']) ? $markData[$recruit->id][$eventId]['mark'] : null;
                            $targetArr[$recruit->id]['marking'][$eventId]['weight'] = isset($markData[$recruit->id][$eventId]['weight']) ? $markData[$recruit->id][$eventId]['weight'] : null;
                        }
                    }
                    $targetArr[$recruit->id]['total_event_mark'] = isset($totalMark[$recruit->id]['event_total_mark']) ? $totalMark[$recruit->id]['event_total_mark'] : null;
                    $targetArr[$recruit->id]['total_event_wt'] = isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : null;

                    $targetArr[$recruit->id]['remarks'] = isset($markData[$recruit->id]['remarks_id']) ? $markData[$recruit->id]['remarks_id'] : '';

                    //TOTAL MARK&WT
                    $targetArr[$recruit->id]['total_mark'] = isset($totalMark[$recruit->id]['event_total_mark']) ? $totalMark[$recruit->id]['event_total_mark'] : null;
                    $targetArr[$recruit->id]['total_weight'] = isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : null;

                }
            }

            //get remarks arr
            $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED')];
            $remarksArr = $this->remarksArr;

            $positionArr = [];
            foreach ($targetArr as $target) {
                if (isset($target['total_weight'])) {
                    if (!in_array($target['total_weight'], $positionArr)) {
                        $positionArr[] = $target['total_weight'];
                    }
                }
            }

            rsort($positionArr);

            $ptn2 = 0;
            $positionArr2 = [];
            if (!empty($positionArr)) {
                foreach ($positionArr as $ptn => $value) {
                    // if (!empty($value)) {
                    if (!array_key_exists(strval($value), $positionArr2)) {
                        $positionArr2[strval($value)] = ++$ptn2;
                        // }
                    }
                }
            }
            $positionArr = $positionArr2;

            $modifyPositionArr = $modifyLockInfo = [];
            $modifyLockInfo = ModifyRctPositionLock::where([
                ['batch_id', $request->batch_id],
                // ['term_id', $termId],
            ])->first();

            if (!empty($modifyLockInfo)) {

                $modifyPositionArr = ModifyRctPosition::where([
                    ['batch_id', $request->batch_id],
                    ['term_id', $termId],
                ])->pluck('actual_position', 'rect_id')->toArray();
            }

            if (empty($modifyLockInfo)) {
                foreach ($targetArr as $key => $target) {
                    if (isset($target['total_weight'])) {
                        $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
                    }
                }

                if ($request->sort == 'position_asc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item2['total_weight'] <=> $item1['total_weight'];
                    });

                    $targetArrTmp = $targetArr;
                    $targetArr = [];
                    foreach ($targetArrTmp as $key => $item) {
                        $targetArr[$key] = $item;
                    }
                } else if ($request->sort == 'position_desc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item1['total_weight'] <=> $item2['total_weight'];
                    });

                    $targetArrTmp = $targetArr;
                    $targetArr = [];
                    foreach ($targetArrTmp as $key => $item) {
                        $targetArr[$key] = $item;
                    }
                }
            } else {

                foreach ($targetArr as $key => $target) {
                    if (isset($target['total_weight'])) {
                        $targetArr[$key]['position'] = $modifyPositionArr[$key];
                    }
                }

                if ($request->sort == 'position_asc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item1['position'] <=> $item2['position'];
                    });
                } else if ($request->sort == 'position_desc') {
                    usort($targetArr, function ($item1, $item2) {
                        return $item2['position'] <=> $item1['position'];
                    });
                }
            }

            //end position

            if ($request->view == 'excel') {

                $viewFile = 'report.termResultReport.print.index';
                $downLoadFileName = 'term_wise_result.xlsx';
                $data['request'] = $request;
                $data['batchList'] = $batchList;
                $data['eventList'] = $eventList;
                $data['squadList'] = $squadList;
                $data['recruitArr'] = $recruitArr;
                $data['eventData'] = $eventData;
                $data['eventMksWtArr'] = $eventMksWtArr;
                $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
                $data['targetArr'] = $targetArr;
                $data['remarksArr'] = $remarksArr;
                $data['remarksList'] = $remarksList;
                $data['positionArr'] = $positionArr;
                $data['trainingYearList'] = $trainingYearList;
                $data['batteryList'] = $batteryList;
                $data['squadList'] = $squadList;
                $data['termList'] = $termList;

                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
            } else {

                return view('report.termResultReport.index')->with(compact(
                    'request',
                    'trainingYearList',
                    'batchList',
                    'eventList',
                    'eventMksWtArr',
                    'headerMksWtTotalArr',
                    'squadList',
                    'recruitArr',
                    'eventData',
                    'targetArr',
                    'remarksArr',
                    'remarksList',
                    'positionArr',
                    'termList',
                    'batteryList',
                    'squadList',
                    'sortByList',
                ));
            }
        } else {
            return view('report.termResultReport.index')->with(compact('trainingYearList', 'batchList', 'eventList', 'termList', 'squadList', 'batteryList'));
        }
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.termResultReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getTerm(Request $request)
    {

        //get batch wise module and subject
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
            ->where('term_to_batch.batch_id', $request->batch_id)
            ->pluck('term.name', 'term.id')->toArray();

        $termList = array('0' => __('label.SELECT_TERM_OPT')) + $termList;
        $showTerm = view('report.termResultReport.showTerm', compact('termList'))->render();

        return response()->json(['term' => $showTerm]);
    }

    public function getBattery(Request $request)
    {
        $batteryView = '';
        //get battery list
        $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();
        if (!empty($batteryList)) {
            $batteryView = view('report.termResultReport.showBattery', compact('batteryList'))->render();
        }
        return response()->json(['battery' => $batteryView]);
    }

    public function getSquad(Request $request)
    {
        $batchId = $request->batch_id;
        $batteryId = $request->battery_id;

        // empty variable
        $squad = '';

        //get squad list

        $squadList = ['0' => __('label.ALL_SQUAD')] +
        SquadToBatch::join('squad', 'squad.id', 'squad_to_batch.squad_id')
            ->join('battery_to_squad', function ($join) use ($batchId) {
                $join->on('battery_to_squad.squad_id', 'squad.id')->where('battery_to_squad.batch_id', $batchId);
            })
            ->where('squad_to_batch.batch_id', $batchId)
            ->when($batteryId, function ($query, $batteryId) {
                return $query->where('battery_to_squad.battery_id', $batteryId);
            })
            ->pluck('squad.name', 'squad.id')->toArray();

        if (!empty($squadList)) {
            $squad = view('report.termResultReport.showSquad', compact('squadList'))->render();
        }
        return response()->json(['squad' => $squad]);
    }

    public function filter(Request $request)
    {

        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('termWiseResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id
                . '&term_id=' . $request->term_id . '&battery_id=' . $request->battery_id . '&squad_id=' . $request->squad_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('termWiseResult?generate=true&training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id
            . '&term_id=' . $request->term_id . '&battery_id=' . $request->battery_id . '&squad_id=' . $request->squad_id . '&sort=' . $request->sort);
    }
}
