<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Batch;
use App\Models\BatteryToSquad;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\Module;
use App\Models\ParticularWtDistr;
use App\Models\RecruitToSquad;
use App\Models\RecruitToTrade;
use App\Models\Subject;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TrainingYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class DetailEventWiseResultComController extends Controller
{
    public function index(Request $request)
    {
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend(__('label.SELECT_TRAINING_YEAR_OPT'), '0')->toArray();

        $subjectId = $request->subject_id;
        $batteryList = array('0' => __('label.SELECT_BATTERY_OPT'));
        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('batches.status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'), '0')->toArray();

        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->prepend(__('label.SELECT_SUBJECT_OPT'), '0')->toArray();

        //get event List before and after generate report
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
            ->join('event', 'event.id', '=', 'term_to_event.event_id')
            ->where('term_to_event.batch_id', $request->batch_id)
            ->where('event_wt_distr.particular', '1')
            ->when($subjectId, function ($query, $subjectId) {
                return $query->where('event_wt_distr.subject_id', $subjectId);
            })->pluck('event.name', 'event.id')->prepend(__('label.SELECT_EVENT_OPT'), '0')->toArray();

        $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
            ->where('term_to_particular.batch_id', $request->batch_id)
            ->where('term_to_particular.event_id', $request->event_id)
            ->pluck('particular.name', 'particular.id')->toArray();

        if ($request->generate == 'true') {

            $sortByList = ['army_no' => __('label.ARMY_NO'), 'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            $particularIdArr = '';
            if (!empty($request->particular_id)) {
                $particularIdArr = explode(',', $request->particular_id);
            }

            //get trade list
            $tradeList = RecruitToTrade::join('trades', 'trades.id', 'recruit_to_trade.trade_id')
                                        ->join('recruit', 'recruit.id', 'recruit_to_trade.recruit_id')
                                        ->where('recruit.batch_id', $request->batch_id)
                                        ->pluck('trades.name', 'recruit_to_trade.recruit_id')->toArray();

            //get battery list
            $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

            //get event mrk & wt value
            $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.event_id', $request->event_id)
                ->select('event.*', 'event_wt_distr.particular')->first();

            $batchId = $request->batch_id;
            // get recruit data
            $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                        ->leftJoin('battery_to_squad', function ($join) use ($batchId) {
                                            $join->on('battery_to_squad.squad_id', 'recruit_to_squad.squad_id')->where('battery_to_squad.batch_id', $batchId);
                                        })
                                        // ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                        ->where('recruit_to_squad.batch_id', $request->batch_id)
                                        ->distinct('recruit_to_squad.recruit_id')
                                        ->when($request->battery_id, function ($query, $batteryId) {
                                            $query->where('battery_to_squad.battery_id', $batteryId);
                                        })
                                        ->when(($request->sort == 'recruit_no'), function ($query) {
                                            $query->orderBy('recruit.recruit_no', 'asc');
                                        })
                                        ->when(($request->sort == 'army_no' || empty($request->sort)), function ($query) {
                                            $query->orderBy('recruit.army_no', 'asc');
                                        })
                                        ->select('recruit.*', 'recruit_to_squad.squad_id', 'battery_to_squad.battery_id')
                                        ->get();

            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.event_id', $request->event_id)
                ->where('event.status', '1')
                ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('order', 'asc')
                ->get();

            $eventData = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $event) {
                    $eventData[$event->id]['mark'] = $event->mark;
                    $eventData[$event->id]['weight'] = $event->weight;
                }
            }

            if (!empty($eventInfo)) {

                $particularArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                    ->where('particular_wt_distr.event_id', $request->event_id)
                    ->whereIn('particular_wt_distr.particular_id', $particularIdArr)
                    ->select(
                        'particular_wt_distr.particular_id',
                        DB::raw('sum(particular_wt_distr.mark) as mark'),
                        DB::raw('sum(particular_wt_distr.weight) as weight'),
                        'particular_wt_distr.event_id',
                        'particular_wt_distr.trade_id'
                    )
                    ->groupBy('particular_wt_distr.event_id')
                    ->groupBy('particular_wt_distr.particular_id')
                    ->get();

                if (!empty($particularArr)) {
                    foreach ($particularArr as $particular) {
                        $particularData[$particular->particular_id]['mark'] = Helper::numberFormat($particular->mark);
                        $particularData[$particular->particular_id]['weight'] = Helper::numberFormat($particular->weight);

                        if (!empty($request->particular_id)) {
                            $headerPartMksWtTotalArr['total_mark'] = !empty($headerPartMksWtTotalArr['total_mark']) ? $headerPartMksWtTotalArr['total_mark'] : 0;
                            $headerPartMksWtTotalArr['total_mark'] += Helper::numberFormat($particular->mark);

                            $headerPartMksWtTotalArr['total_weight'] = !empty($headerPartMksWtTotalArr['total_weight']) ? $headerPartMksWtTotalArr['total_weight'] : 0;
                            $headerPartMksWtTotalArr['total_weight'] += Helper::numberFormat($particular->weight);
                        } else {
                            $headerPartMksWtTotalArr['total_mark'] = !empty($headerPartMksWtTotalArr['total_mark']) ? $headerPartMksWtTotalArr['total_mark'] : 0;
                            $headerPartMksWtTotalArr['total_mark'] += Helper::numberFormat($particular->mark);
                            $headerPartMksWtTotalArr['total_weight'] = !empty($headerPartMksWtTotalArr['total_weight']) ? $headerPartMksWtTotalArr['total_weight'] : 0;
                            $headerPartMksWtTotalArr['total_weight'] += Helper::numberFormat($particular->weight);
                        }
                    }
                }
            }
            //end get event and particular mark / wt

            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)
                ->where('marking.event_id', $request->event_id)
                ->whereIn('marking.particular_id', $particularIdArr)
                ->select('marking.*')->get();

            $markData = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    $markData[$mark->recruit_id]['remarks_id'] = $mark->remarks_id;
                    if (!empty($mark->mark)) {
                        $markData[$mark->recruit_id][$mark->particular_id]['particular_mark'] = isset($markData[$mark->recruit_id][$mark->particular_id]['particular_mark']) ? $markData[$mark->recruit_id][$mark->particular_id]['particular_mark'] : 0;
                        $markData[$mark->recruit_id][$mark->particular_id]['particular_mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->particular_id]['particular_weight'] = isset($markData[$mark->recruit_id][$mark->particular_id]['particular_weight']) ? $markData[$mark->recruit_id][$mark->particular_id]['particular_weight'] : 0;
                        $markData[$mark->recruit_id][$mark->particular_id]['particular_weight'] += $mark->weight;

                        $totalParticular[$mark->recruit_id]['particular_total_mark'] = !empty($totalParticular[$mark->recruit_id]['particular_total_mark']) ? $totalParticular[$mark->recruit_id]['particular_total_mark'] : 0;
                        $totalParticular[$mark->recruit_id]['particular_total_mark'] += $mark->mark;

                        $totalParticular[$mark->recruit_id]['particular_total_weight'] = !empty($totalParticular[$mark->recruit_id]['particular_total_weight']) ? $totalParticular[$mark->recruit_id]['particular_total_weight'] : 0;
                        $totalParticular[$mark->recruit_id]['particular_total_weight'] += $mark->weight;

                        //get event wise mark and weight
                        $markData[$mark->recruit_id][$mark->event_id]['event_mark'] = isset($markData[$mark->recruit_id][$mark->event_id]['event_mark']) ? $markData[$mark->recruit_id][$mark->event_id]['event_mark'] : 0;
                        $markData[$mark->recruit_id][$mark->event_id]['event_mark'] += $mark->mark;

                        $markData[$mark->recruit_id][$mark->event_id]['event_weight'] = isset($markData[$mark->recruit_id][$mark->event_id]['event_weight']) ? $markData[$mark->recruit_id][$mark->event_id]['event_weight'] : 0;
                        $markData[$mark->recruit_id][$mark->event_id]['event_weight'] += $mark->weight;

                        $totalEvent[$mark->recruit_id]['event_total_mark'] = isset($totalEvent[$mark->recruit_id]['event_total_mark']) ? $totalEvent[$mark->recruit_id]['event_total_mark'] : 0;
                        $totalEvent[$mark->recruit_id]['event_total_mark'] += $mark->mark;

                        $totalEvent[$mark->recruit_id]['event_total_weight'] = isset($totalEvent[$mark->recruit_id]['event_total_weight']) ? $totalEvent[$mark->recruit_id]['event_total_weight'] : 0;
                        $totalEvent[$mark->recruit_id]['event_total_weight'] += $mark->weight;
                    } else {

                        $markData[$mark->recruit_id][$mark->particular_id]['particular_mark'] = $mark->mark;

                        $markData[$mark->recruit_id][$mark->particular_id]['particular_weight'] = $mark->weight;

                        $totalParticular[$mark->recruit_id]['particular_total_mark'] = !empty($totalParticular[$mark->recruit_id]['particular_total_mark']) ? $totalParticular[$mark->recruit_id]['particular_total_mark'] : 0;
                        $totalParticular[$mark->recruit_id]['particular_total_mark'] += $mark->mark;

                        $totalParticular[$mark->recruit_id]['particular_total_weight'] = !empty($totalParticular[$mark->recruit_id]['particular_total_weight']) ? $totalParticular[$mark->recruit_id]['particular_total_weight'] : 0;
                        $totalParticular[$mark->recruit_id]['particular_total_weight'] += $mark->weight;

                        //get event wise mark and weight
                        $markData[$mark->recruit_id][$mark->event_id]['event_mark'] = $mark->mark;
                        $markData[$mark->recruit_id][$mark->event_id]['event_weight'] = $mark->weight;

                        $totalEvent[$mark->recruit_id]['event_total_mark'] = isset($totalEvent[$mark->recruit_id]['event_total_mark']) ? $totalEvent[$mark->recruit_id]['event_total_mark'] : 0;
                        $totalEvent[$mark->recruit_id]['event_total_mark'] += $mark->mark;

                        $totalEvent[$mark->recruit_id]['event_total_weight'] = isset($totalEvent[$mark->recruit_id]['event_total_weight']) ? $totalEvent[$mark->recruit_id]['event_total_weight'] : 0;
                        $totalEvent[$mark->recruit_id]['event_total_weight'] += $mark->weight;
                    }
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
                    if (!empty($particularData)) {
                        foreach ($particularData as $particularId => $val) {
                            $targetArr[$recruit->id]['mark'][$particularId] = isset($markData[$recruit->id][$particularId]['particular_mark']) ? Helper::numberFormat($markData[$recruit->id][$particularId]['particular_mark']) : '--';
                            $targetArr[$recruit->id]['weight'][$particularId] = isset($markData[$recruit->id][$particularId]['particular_weight']) ? Helper::numberFormat($markData[$recruit->id][$particularId]['particular_weight']) : '--';
                            $targetArr[$recruit->id]['total_mark'] = isset($totalParticular[$recruit->id]['particular_total_mark']) ? $totalParticular[$recruit->id]['particular_total_mark'] : null;
                            $targetArr[$recruit->id]['total_weight'] = isset($totalParticular[$recruit->id]['particular_total_weight']) ? $totalParticular[$recruit->id]['particular_total_weight'] : null;
                        }
                    } elseif (!empty($eventData)) {
                        $targetArr[$recruit->id]['mark'][$eventInfo->id] = isset($markData[$recruit->id][$eventInfo->id]['event_mark']) ? Helper::numberFormat($markData[$recruit->id][$eventInfo->id]['event_mark']) : '--';
                        $targetArr[$recruit->id]['weight'][$eventInfo->id] = isset($markData[$recruit->id][$eventInfo->id]['event_weight']) ? Helper::numberFormat($markData[$recruit->id][$eventInfo->id]['event_weight']) : '--';

                        $targetArr[$recruit->id]['total_mark'] = isset($totalEvent[$recruit->id]['event_total_mark']) ? $totalEvent[$recruit->id]['event_total_mark'] : null;
                        $targetArr[$recruit->id]['total_weight'] = isset($totalEvent[$recruit->id]['event_total_weight']) ? $totalEvent[$recruit->id]['event_total_weight'] : null;
                    }
                    // $targetArr[$recruit->id]['remarks'] = isset($markData[$recruit->id]['remarks_id']) ? $markData[$recruit->id]['remarks_id'] : '';
                }
            }

            //get remarks arr
            // $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED')];
            // $remarksArr = $this->remarksArr;

            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!empty($target['total_weight'])) {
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
                    if (!empty($value)) {
                        if (!array_key_exists(strval($value), $positionArr2)) {
                            $positionArr2[strval($value)] = ++$ptn2;
                        }
                    }
                }
            }

            $positionArr = $positionArr2;

            foreach ($targetArr as $key => $target) {
                $targetArr[$key]['position'] = isset($positionArr["$target[total_weight]"]) ? $positionArr["$target[total_weight]"] : null;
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

            $moduleSubjectInfo = EventWtDistr::where([
                ['batch_id', $request->batch_id],
                ['event_id', $request->event_id],
            ])->first();

            $moduleInfo = Module::find($moduleSubjectInfo->module_id);
            $subjectInfo = Subject::find($moduleSubjectInfo->subject_id);

            if ($request->view == 'print') {
                return view('report.detailEventWiseResultCom.print.index')->with(compact(
                    'request',
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'positionArr',
                    'sortByList',
                    'particularIdArr',
                    'batteryList',
                    'particularList',
                    'subjectInfo',
                    'eventInfo',
                    'particularData',
                    'eventData'
                ));
            } elseif ($request->view == 'pdf') {
                $pdf = Pdf::loadView('report.detailEventWiseResultCom.print.index', compact(
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'recruitArr',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'positionArr',
                    'eventMksWtArr',
                    'sortByList',
                    'particularList'
                ))
                    ->setPaper('a3', 'landscape')
                    ->setOption(['defaultFont' => 'sans-serif']);
                return $pdf->download('event_result_combination.pdf');
            } elseif ($request->view == 'excel') {
                $viewFile = 'report.detailEventWiseResultCom.print.index';
                $downloadFileName = 'Detail_Event_Wise_Result_Combination.xlsx';
                $data['request'] = $request;
                $data['trainingYearList'] = $trainingYearList;
                $data['batchList'] = $batchList;
                $data['subjectList'] = $subjectList;
                $data['eventList'] = $eventList;
                $data['particularList'] = $particularList;
                $data['batteryList'] = $batteryList;
                $data['eventInfo'] = $eventInfo;
                $data['headerPartMksWtTotalArr'] = $headerPartMksWtTotalArr;
                $data['targetArr'] = $targetArr;
                $data['particularData'] = $particularData;
                $data['recruitArr'] = $recruitArr;
                $data['positionArr'] = $positionArr;

                return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
            } else {
                return view('report.detailEventWiseResultCom.index')->with(compact(
                    'request',
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'positionArr',
                    'sortByList',
                    'particularIdArr',
                    'batteryList',
                    'particularList',
                    'subjectInfo',
                    'eventInfo',
                    'particularData',
                    'eventData'
                ));
            }
        } else {
            return view('report.detailEventWiseResultCom.index')->with(compact('trainingYearList', 'batchList', 'subjectList', 'eventList', 'batteryList', 'particularList'));
        }
    }

    public function getBatch(Request $request)
    {
        // empty variable
        $html = '';
        $particularList = [];

        $batchList = Batch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.detailEventWiseResultCom.showBatch', compact('batchList'))->render();
        }

        $particularHtml = view('report.detailEventWiseResultCom.showParticular', compact('particularList'))->render();

        return response()->json(['html' => $html, 'particularHtml' => $particularHtml]);
    }

    public function getEvent(Request $request)
    {
        // empty variable
        $html = $subject = '';
        $particularList = [];

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
            ->join('event', 'event.id', '=', 'term_to_event.event_id')
            ->where('term_to_event.batch_id', $request->batch_id)
            ->where('event_wt_distr.particular', '1');

        if (!empty($request->subject_id)) {
            $eventList = $eventList->where('event_wt_distr.subject_id', $request->subject_id);
        }

        $eventList = $eventList->pluck('event.name', 'event.id')->prepend(__('label.SELECT_EVENT_OPT'), '0')->toArray();
        $html = view('report.detailEventWiseResultCom.showEvent', compact('eventList'))->render();
        $particularHtml = view('report.detailEventWiseResultCom.showParticular', compact('particularList'))->render();

        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->prepend(__('label.SELECT_SUBJECT_OPT'), '0')->toArray();

        if (!empty($subjectList)) {
            $subject = view('report.detailEventWiseResultCom.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['html' => $html, 'subject' => $subject, 'particularHtml' => $particularHtml]);
    }

    public function getBatteryParticular(Request $request)
    {
        // empty variable
        $particular = $batteryView = '';

        // if event has particular, get particular info
        $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
            ->where('term_to_particular.batch_id', $request->batch_id);

        if (!empty($request->event_id)) {
            $particularList = $particularList->where('term_to_particular.event_id', $request->event_id);
        }
        $particularList = $particularList->pluck('particular.name', 'particular.id')->toArray();

        $particular = view('report.detailEventWiseResultCom.showParticular', compact('particularList'))->render();

        //get battery list
        $batteryList = BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                ->join('battery', 'battery.id', 'battery_to_squad.battery_id')
                ->distinct('battery_to_squad.battery_id')
                ->pluck('battery.name', 'battery.id')
                ->prepend(__('label.ALL_BATTERY'), '0')->toArray();

        $batteryView = view('report.detailEventWiseResultCom.showBattery', compact('batteryList'))->render();

        return response()->json(['particular' => $particular, 'batteryId' => $batteryView]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
            'subject_id' => 'required|not_in:0',
            'particular_id' => 'required|not_in:0',
        ];

        $particularId = $request->particular_id;
        if (!empty($request->particular_id)) {
            $particularId = Helper::arrayToString($request->particular_id);
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('detailEventWiseResultCom?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id . '&particular_id=' . $particularId . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('detailEventWiseResultCom?generate=true&training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id . '&battery_id=' . $request->battery_id . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id . '&particular_id=' . $particularId . '&sort=' . $request->sort);
    }
}
