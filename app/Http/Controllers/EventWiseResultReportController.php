<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Battery;
use App\Models\BatteryToSquad;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ParticularWtDistr;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use App\Models\TermToEvent;
use App\Models\Module;
use App\Models\Subject;
use App\Models\RecruitToSquad;
use App\Models\TradeEventMksDistr;
use Auth;
use Helper;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Validator;

class EventWiseResultReportController extends Controller
{

    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {
        $recruitIdList = [];

        //get training year list
        $trainingYearList =  TrainingYear::where('status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')
                                        ->prepend(__('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();
          //get empty batchList for dropdown option
         $batchList = ['0' => __('label.SELECT_BATCH_OPT')];

        //get empty subjectList for drop down option
         $subjectList = array('0' => __('label.SELECT_SUBJECT_OPT'));

         //get empty event list
         $eventList = array('0' => __('label.SELECT_EVENT_OPT'));

         //get empty batteryList

         $batteryList = array('0' => __('label.SELECT_BATTERY_OPT'));



        if ($request->generate == 'true') {

            $sortByList = ['chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'),  'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];


             $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                                        ->where('recruit_batch.status', '!=', '0')
                                        ->orderBy('id', 'desc')
                                        ->pluck('name', 'id')
                                        ->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

            $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                                                            ->where('event_wt_distr.batch_id', $request->batch_id)
                                                                            ->orderBy('subject.order', 'asc')
                                                                            ->pluck('subject.name', 'subject.id')
                                                                            ->prepend(__('label.SELECT_SUBJECT_OPT'),'0')->toArray();

         //get event List  after generate report

        $eventArr = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                                    ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                    ->where('term_to_event.batch_id', $request->batch_id)
                                    ->where('term_to_event.center_id', 1)
                                    ->when($request->subject_id,function($query,$subjectId){
                                            return $query->where('event_wt_distr.subject_id',$subjectId);
                                    })->pluck('event.name', 'event.id')->toArray();

            if (empty($eventArr)) {
                Session::flash('error', __('label.TERM_TO_EVENT_NOT_ASSIGNED'));
                return redirect('eventWiseResult?training_year_id='
                    . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                    . '&event_id=' . $request->event_id);
            }

            $eventList = array('0' => __('label.SELECT_EVENT_OPT')) + $eventArr;

             //get battery list
          $batteryList =  BatteryToSquad::join('recruit_to_squad', 'recruit_to_squad.squad_id', 'battery_to_squad.squad_id')
                                             ->Join('battery', 'battery.id', 'battery_to_squad.battery_id')
                                             ->distinct('battery_to_squad.battery_id')
                                             ->pluck('battery.name', 'battery.id')->prepend(__('label.ALL_BATTERY'),'0')->toArray();

          //get trade list
          $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                            ->where('trade.status', '1')
                                            ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


            $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)->first();

            $moduleInfo = Module::find($moduleSubjectInfo->module_id);
            $subjectInfo = Subject::find($moduleSubjectInfo->subject_id);


            //get recruit data
            // $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            //     ->where('recruit.batch_id', $request->batch_id)->where('recruit.center_id', 1);
            // if (!empty($recruitIdList)) {
            //     $recruitArr = $recruitArr->whereIn('recruit.id', $recruitIdList);
            // }
            // $recruitArr = $recruitArr->where('recruit.drop_status', '0')
            //     ->where('recruit.status', '1')
            //     ->select('recruit.*', 'arms_service.code as arms_service');
            // if ($request->sort == 'recruit_no' || empty($request->sort)) {
            //     $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc');
            // } else if ($request->sort == 'chest_no') {
            //     $recruitArr = $recruitArr->orderBy('recruit.army_no', 'asc');
            // }
            // $recruitArr = $recruitArr->get();


            //new method

            $recruitArr = RecruitToSquad::join('recruit', 'recruit.id', '=', 'recruit_to_squad.recruit_id')
                                            ->leftJoin('battery_to_squad', 'battery_to_squad.squad_id', 'recruit_to_squad.squad_id')
                                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                            ->where('recruit_to_squad.batch_id', $request->batch_id)
                                            ->where('recruit_to_squad.center_id', 1)
                                            ->where('recruit.drop_status', '0')
                                            ->distinct('recruit_to_squad.recruit_id')
                                            ->when($request->battery_id, function ($query, $batteryId) {
                                                return $query->where('battery_to_squad.battery_id', $batteryId);
                                            })->when($request->squad_id, function ($query, $squadId) {
                                                return $query->where('recruit_to_squad.squad_id', $squadId);
                                            })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_squad.squad_id','battery_to_squad.battery_id')
                                            ->when(($request->sort == 'recruit_no'),function($query){
                                                return $query->orderBy('recruit.recruit_no', 'asc');
                                            })->when(($request->sort == 'chest_no'|| empty($request->sort)),function($query){
                                                return $query->orderBy('recruit.army_no', 'asc');
                                            })->get();

            //get recruitId Array
            $recruitIdArr =   $recruitArr->map(function($item){
                return $item->id;
            });



            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                ->where('event_wt_distr.batch_id', $request->batch_id)
                ->where('event_wt_distr.event_id', $request->event_id)
                ->where('event.status', '1')
                ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                ->orderBy('order', 'asc')
                ->get();

         //for generating remarks summary
         //we need those event that has no detail event

         $checkDetailEvent = EventWtDistr::where('batch_id',$request->batch_id)->where('event_id',$request->event_id)->where('particular','0')->first();




            $eventData = [];
            if (!empty($eventArr)) {
                foreach ($eventArr as $event) {
                    $eventData[$event->id]['mark'] = $event->mark;
                    $eventData[$event->id]['weight'] = $event->weight;
                }
            }



            $particularArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                ->where('particular_wt_distr.center_id', 1)
                                                ->where('particular_wt_distr.event_id', $request->event_id)
                                                ->select(
                                                    DB::raw('sum(particular_wt_distr.mark) as mark'),
                                                    DB::raw('sum(particular_wt_distr.weight) as weight'),
                                                    'particular_wt_distr.event_id',
                                                    'particular_wt_distr.trade_id'
                                                )
                                                ->groupBy('particular_wt_distr.event_id')
                                                ->groupBy('particular_wt_distr.trade_id')
                                                ->get();


            $particularData = [];
            if (!empty($particularArr)) {
                foreach ($particularArr as $particular) {

                        $particularData[$particular->event_id]['mark'] = $particular->mark;
                }
            }

            $eventMksWtArr = [];
            if (!empty($eventData)) {
                foreach ($eventData as $eventId => $item) {
                    $eventMksWtArr[$eventId]['mark'] = !empty($particularData[$eventId]['mark']) ? $particularData[$eventId]['mark'] : $item['mark'];
                    $eventMksWtArr[$eventId]['weight'] = $item['weight'];
                }
            }


            $headerMksWtTotalArr = [];
            if (!empty($eventData)) {
                foreach ($eventMksWtArr as $item) {
                    $headerMksWtTotalArr['total_mark'] = !empty($headerMksWtTotalArr['total_mark']) ? $headerMksWtTotalArr['total_mark'] : 0;
                    $headerMksWtTotalArr['total_mark'] += $item['mark'];

                    $headerMksWtTotalArr['total_weight'] = !empty($headerMksWtTotalArr['total_weight']) ? $headerMksWtTotalArr['total_weight'] : 0;
                    $headerMksWtTotalArr['total_weight'] += $item['weight'];
                }
            }





            //end get event and particular mark / wt
            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)
                                ->where('marking.center_id', 1)
                                ->where('marking.event_id', $request->event_id)
                                ->whereIn('marking.recruit_id',$recruitIdArr)
                                ->select('marking.*')->get();



             //for generating remarks summary we need to count remarks_id only for those event has details event
            //if user select details event then we should count remarks id for reduce duplicity
            $remarksCount = 0;
            if(isset($checkDetailEvent)){

                //for count remarks we use countBy() method with custom function
                //this function will return an array which contain remarksId as key & counting as value.
                $remarksCount = $markArr->countBy(function ($marking) {
                    return $marking['remarks_id'];
                        });

                    //   dd($remarksCount);
            }




            //ACHIEVE TOTAL MKS & WT
            $achieveParticularId = $achieveEventId = [];
            if (!$markArr->isEmpty()) {
                foreach ($markArr as $item) {
                    if (!empty($item->particular_id)) {
                        $achieveParticularId[$item->particular_id] = $item->particular_id;
                    } else {
                        $achieveEventId[$item->event_id] = $item->event_id;
                    }
                }
            }


            $achieveParticularMksWt = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id);
            if (!empty($request->center_id)) {
                $achieveParticularMksWt = $achieveParticularMksWt->where('particular_wt_distr.center_id', $request->center_id);
            } else {
                $achieveParticularMksWt = $achieveParticularMksWt->where('particular_wt_distr.center_id', 1);
            }
            $achieveParticularMksWt = $achieveParticularMksWt->where('particular_wt_distr.event_id', $request->event_id)
                ->select(  DB::raw('sum(particular_wt_distr.mark) as mark'),
                           DB::raw('sum(particular_wt_distr.weight) as weight'),
                            'particular_wt_distr.event_id',
                            'particular_wt_distr.particular_id'
                )
                ->groupBy('particular_wt_distr.particular_id')
                ->groupBy('particular_wt_distr.event_id')
                ->get();


            $achievePartArr = $totalAchieveEventArr = [];
            if (!empty($achieveParticularId)) {
                //particular id wise total mks& wt
                if (!$achieveParticularMksWt->isEmpty()) {
                    foreach ($achieveParticularMksWt as $item) {
                        if (!empty($achieveParticularId[$item->particular_id])) {
                            $achievePartArr['mks'][$item->particular_id] = Helper::numberFormat($item['mark']);
                            $achievePartArr['wt'][$item->particular_id] = Helper::numberFormat($item['weight']);
                            $totalAchieveEventArr['mks'][$item->event_id] = Helper::numberFormat(array_sum($achievePartArr['mks']));
                            $totalAchieveEventArr['wt'][$item->event_id] = Helper::numberFormat(array_sum($achievePartArr['wt']));
                        }
                    }
                }
            } elseif (!empty($achieveEventId)) {
                //event wise total mks & wt
                if (!empty($eventMksWtArr)) {
                    foreach ($eventMksWtArr as $eventId => $val) {
                        if (array_key_exists($eventId, $achieveEventId)) {
                            $totalAchieveEventArr['mks'][$eventId] = Helper::numberFormat($val['mark']);
                            $totalAchieveEventArr['wt'][$eventId] = Helper::numberFormat($val['weight']);
                        } else {
                            $totalAchieveEventArr['mks'][$eventId] = 0;
                            $totalAchieveEventArr['wt'][$eventId] = 0;
                        }
                    }
                }
            }



            //ENDOF ACHIEVE TOTAL MKS & WT

            $markData = [];
            if (!empty($markArr)) {
                foreach ($markArr as $mark) {
                    // $markData[$mark->recruit_id]['remarks_id'] = $mark->remarks_id;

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
                    $targetArr[$recruit->id]['chest_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : null;
                    $targetArr[$recruit->id]['battery_id'] = $recruit->battery_id;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '');
                    if (!empty($eventMksWtArr)) {
                        foreach ($eventMksWtArr as $eventId => $val) {
                            $targetArr[$recruit->id]['mark'][$eventId] = isset($markData[$recruit->id][$eventId]['mark']) ? $markData[$recruit->id][$eventId]['mark'] : '';
                            $targetArr[$recruit->id]['weight'][$eventId] = isset($markData[$recruit->id][$eventId]['weight']) ? $markData[$recruit->id][$eventId]['weight'] : '';
                            $targetArr[$recruit->id]['total_mark'] = isset($totalMark[$recruit->id]['event_total_mark']) ? $totalMark[$recruit->id]['event_total_mark'] : null;
                            $targetArr[$recruit->id]['total_weight'] = isset($totalMark[$recruit->id]['event_total_weight']) ? $totalMark[$recruit->id]['event_total_weight'] : null;
                        }
                    }
                    // $targetArr[$recruit->id]['remarks'] = isset($markData[$recruit->id]['remarks_id']) ? $markData[$recruit->id]['remarks_id'] : '';
                }
            }

            //get remarks arr
            $remarksList = Helper::remarksArray();
            $remarksArr = $this->remarksArr;




            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!in_array($target['total_weight'], $positionArr)) {
                    $positionArr[] = $target['total_weight'];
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


            //end pos
            //end position

        if ($request->view == 'print') {
            return view('report.eventWiseResult.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'recruitArr',
                'eventData',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'moduleInfo',
                'subjectInfo',
                'totalAchieveEventArr',
                'batteryList',
                'remarksCount'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.eventWiseResult.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'trainingYearInfo',
            //     'batchList',
            //     'subjectList',
            //     'eventList',
            //     'centerList',
            //     'recruitArr',
            //     'eventData',
            //     'headerMksWtTotalArr',
            //     'targetArr',
            //     'remarksArr',
            //     'remarksList',
            //     'positionArr',
            //     'eventMksWtArr',
            //     'sortByList',
            //     'moduleInfo',
            //     'subjectInfo',
            //     'totalAchieveEventArr'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Event_Wise_Result.pdf');
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);

            $html = view('report.eventWiseResult.print.index', compact(
                'request',
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'recruitArr',
                'eventData',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'moduleInfo',
                'subjectInfo',
                'totalAchieveEventArr',
                'batteryList',
                'remarksCount'
            ))->render();
            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Event_Wise_Result.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.eventWiseResult.print.index';
            $downLoadFileName = 'Event_Wise_Result.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['eventList'] = $eventList;
            $data['batchList'] = $batchList;
            $data['recruitArr'] = $recruitArr;
            $data['eventData'] = $eventData;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['targetArr'] = $targetArr;
            $data['remarksArr'] = $remarksArr;
            $data['remarksList'] = $remarksList;
            $data['positionArr'] = $positionArr;
            $data['eventMksWtArr'] = $eventMksWtArr;
            $data['moduleInfo'] = $moduleInfo;
            $data['subjectInfo'] = $subjectInfo;
            $data['totalAchieveEventArr'] = $totalAchieveEventArr;
            $data['batteryList'] = $batteryList;
            $data['remarksCount'] = $remarksCount;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

            // $this->downloadExcel($request, $trainingYearList, $batchList, $eventList, $centerList, $recruitArr, $eventData
            //         , $headerMksWtTotalArr, $targetArr, $remarksArr, $remarksList, $positionArr
            //         , $eventMksWtArr, $moduleInfo, $subjectInfo, $totalAchieveEventArr);
        } else {
            return view('report.eventWiseResult.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'recruitArr',
                'eventData',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'moduleInfo',
                'subjectInfo',
                'subjectList',
                'batteryList',
                'totalAchieveEventArr',
                'remarksCount'
            ));
        }
    } else{
        return view('report.eventWiseResult.index')->with(compact('trainingYearList','batchList','subjectList','eventList','batteryList'));
    }

    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.eventWiseResult.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenterSubject(Request $request)
    {
        $center = $subject = '';

        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subjectList = array('0' => __('label.SELECT_SUBJECT_OPT')) + $subjectList;
            $subject = view('report.eventWiseResult.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['center' => $center, 'subject' => $subject]);
    }

    public function getBattery(Request $request){
        $batteryView='';
           //get battery list
       $batteryList = ['0' => __('label.SELECT_BATTERY_OPT')] + Battery::where('battery.center_id', 1)
                                                             ->pluck('battery.name', 'battery.id')->toArray();
       if(!empty($batteryList)){
        $batteryView = view('report.squadWiseResultReport.showBattery', compact('batteryList'))->render();
       }
       return response()->json(['battery' => $batteryView]);
    }

    public function getEvent(Request $request)
    {
        $html = $subject = '';
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
            ->join('event', 'event.id', '=', 'term_to_event.event_id')
            ->where('term_to_event.batch_id', $request->batch_id);
        if (!empty($request->center_id)) {
            $eventList = $eventList->where('term_to_event.center_id', $request->center_id);
        } else {
            $eventList = $eventList->where('term_to_event.center_id', 1);
        }

        if (!empty($request->subject_id)) {
            $eventList = $eventList->where('event_wt_distr.subject_id', $request->subject_id);
        }

        $eventList = $eventList->pluck('event.name', 'event.id')->toArray();

        if (!empty($eventList)) {
            $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;
            $html = view('report.eventWiseResult.showEvent', compact('eventList'))->render();
        }

        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subjectList = array('0' => __('label.SELECT_SUBJECT_OPT')) + $subjectList;
            $subject = view('report.eventWiseResult.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['html' => $html, 'subject' => $subject]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'subject_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('eventWiseResult?training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id
                . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id .'&battery_id='.$request->battery_id. '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('eventWiseResult?generate=true&training_year_id=' . $request->training_year_id . '&batch_id=' . $request->batch_id  . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id .'&battery_id='.$request->battery_id. '&sort=' . $request->sort);
    }
}
