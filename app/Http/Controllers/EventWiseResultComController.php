<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\CenterToBatch;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ParticularWtDistr;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use App\Models\TermToEvent;
use App\Models\Module;
use App\Models\RecruitToPlatoon;
use App\Models\Subject;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Validator;


class EventWiseResultComController extends Controller
{

    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {
      
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend( __('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();
       
        $batchList =RecruitBatch::where('training_year_id', $request->training_year_id)
                                ->where('recruit_batch.status', '!=', '0')
                                ->orderBy('id', 'desc')
                                ->pluck('name', 'id')->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

        $companyList = array('0' => __('label.SELECT_COMPANY_OPT'));    
       
      //get subject
        $subjectId = '';
                    if (!empty($request->subject_id)) {
                        $subjectId = Helper::stringToArray($request->subject_id);
                    }

        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();


        //get event List before and after generate report
        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                                ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                ->where('term_to_event.batch_id', $request->batch_id)
                                ->where('term_to_event.center_id', 1)
                                ->when($subjectId, function($query, $subjectId){
                                    return $query->whereIn('event_wt_distr.subject_id', $subjectId);
                                })->pluck('event.name', 'event.id')->toArray();
    

        if ($request->generate == 'true') {
            $sortByList = ['chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'), 'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];

            $eventIdArr = '';
            if (!empty($request->event_id)) {
                $eventIdArr = explode(',', $request->event_id);
            }


            if (empty($eventIdArr)) {
                Session::flash('error', __('label.TERM_TO_EVENT_NOT_ASSIGNED'));
                return redirect('eventWiseResultCom?training_year_id='. $request->training_year_id . '&batch_id=' . $request->batch_id .'&company_id=' .$request->company_id
                    . '&event_id=' . $request->event_id);
            }
            //get trade list
            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                        ->where('trade.status', '1')
                                        ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();
            //get company list
            $companyList =  CompanyToPlatoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'company_to_platoon.platoon_id')
                                            ->Join('company', 'company.id', 'company_to_platoon.company_id')
                                            ->distinct('company_to_platoon.company_id')
                                            ->pluck('company.name', 'company.id')
                                            ->prepend(__('label.ALL_COMPANY'),'0')->toArray();

            // get recruit data
           
            $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                            ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                            ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                            ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                            ->where('recruit_to_platoon.center_id', 1)
                                            ->where('recruit.drop_status', '0')
                                            ->distinct('recruit_to_platoon.recruit_id')
                                            ->when($request->company_id, function ($query, $companyId) {
                                                return $query->where('company_to_platoon.company_id', $companyId);
                                            })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id','company_to_platoon.company_id')
                                           ->when(($request->sort == 'recruit_no'),function($query){
                                                return $query->orderBy('recruit.recruit_no', 'asc');
                                            })->when(($request->sort == 'army_no' || empty($request->sort)),function($query){
                                                return $query->orderBy('recruit.army_no', 'asc');
                                            })->get();

            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->whereIn('event_wt_distr.event_id', $eventIdArr)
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

            $particularArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                 ->where('particular_wt_distr.center_id', 1)
                                                 ->whereIn('particular_wt_distr.event_id', $eventIdArr)
                                                 ->select(
                                                            DB::raw('sum(particular_wt_distr.mark) as mark'),
                                                            DB::raw('sum(particular_wt_distr.weight) as weight'),
                                                            'particular_wt_distr.event_id',
                                                            'particular_wt_distr.trade_id'
                                                    )->groupBy('particular_wt_distr.event_id')->get();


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
            $markArr = Marking::where('batch_id', $request->batch_id)->where('marking.center_id', 1)
                               ->whereIn('marking.event_id', $eventIdArr)
                                ->select('marking.*')->get();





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
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['company_id'] = $recruit->company_id;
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
            $remarksList = ['1' => __('label.PASS'), '2' => __('label.FAIL'), '3' => __('label.ABSENT'), '4' => __('label.HOSPITALIZED')];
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
            //            $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)
            //                    ->first();
            //            $moduleInfo = Module::find($moduleSubjectInfo->module_id);
            //            $subjectInfo = Subject::find($moduleSubjectInfo->subject_id);
            //end position
       

        if ($request->view == 'print') {
            return view('report.eventWiseResultCom.print.index')->with(compact(
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'recruitArr',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'eventIdArr',
                'companyList'
      
            ));
        } elseif ($request->view == 'pdf') {
            $pdf = Pdf::loadView('report.eventWiseResultCom.print.index', compact(
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'recruitArr',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'eventIdArr'
            ))
                ->setPaper('a3', 'landscape')
                ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('event_result_combination.pdf');
        } elseif ($request->view == 'excel') {
            $viewFile = 'report.eventWiseResultCom.print.index';
            $downloadFileName = 'Event_Wise_Result_Combination.xlsx';
            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['subjectList'] = $subjectList;
            $data['eventList'] = $eventList;
            $data['recruitArr'] = $recruitArr;
            $data['headerMksWtTotalArr'] = $headerMksWtTotalArr;
            $data['targetArr'] = $targetArr;
            $data['remarksArr'] = $remarksArr;
            $data['remarksList'] = $remarksList;
            $data['positionArr'] = $positionArr;
            $data['eventMksWtArr'] = $eventMksWtArr;
            $data['companyList'] = $companyList;


            return Excel::download(new ExcelExport($viewFile, $data), $downloadFileName);
        } else {
            return view('report.eventWiseResultCom.index')->with(compact(
                'trainingYearList',
                'batchList',
                'subjectList',
                'eventList',
                'headerMksWtTotalArr',
                'targetArr',
                'remarksArr',
                'remarksList',
                'positionArr',
                'eventMksWtArr',
                'sortByList',
                'subjectId',
                'eventIdArr',
                'companyList'
            ));
         }
        }else{
            return view('report.eventWiseResultCom.index')->with(compact('trainingYearList','batchList','subjectList','eventList','companyList'));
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
            $html = view('report.eventWiseResultCom.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $center = $subject = '';
        //get center list
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->where('center.status', '1')
                ->pluck('center.name', 'center.id')->toArray();
            if (!empty($centerList)) {
                $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
                $center = view('report.eventWiseResultCom.showCenter', compact('centerList'))->render();
            }
        }

        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subject = view('report.eventWiseResultCom.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['center' => $center, 'subject' => $subject]);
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
            $eventList = $eventList->whereIn('event_wt_distr.subject_id', $request->subject_id);
        }
        $eventList = $eventList->pluck('event.name', 'event.id')->toArray();
        $html = view('report.eventWiseResultCom.showEvent', compact('eventList'))->render();


        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->orderBy('subject.order', 'asc')
            ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subject = view('report.eventWiseResultCom.showSubject', compact('subjectList'))->render();
        }

        return response()->json(['html' => $html, 'subject' => $subject]);
    }

    public function getCompany(Request $request){
        $companyView='';
           //get company list
       $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('company.center_id', 1)
                                                             ->pluck('company.name', 'company.id')->toArray();
       if(!empty($companyList)){
        $companyView = view('report.platoonWiseResultReport.showCompany', compact('companyList'))->render();
       }
       return response()->json(['company' => $companyView]);
    }

    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
        ];
     
        $subjectId = '';
        if (!empty($request->subject_id)) {
            $subjectId = Helper::arrayToString($request->subject_id);
        }

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('eventWiseResultCom?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id.'&company_id=' .$request->company_id. '&subject_id=' . $subjectId . '&event_id=' . $request->event_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        $eventId = '';
        if (!empty($request->event_id)) {
            $eventId = implode(',', $request->event_id);
        }
        return redirect('eventWiseResultCom?generate=true&training_year_id='. $request->training_year_id . '&batch_id=' . $request->batch_id.'&company_id=' .$request->company_id. '&subject_id=' . $subjectId . '&event_id=' . $eventId . '&sort=' . $request->sort);
    }

}
