<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Company;
use App\Models\CompanyToPlatoon;
use App\Models\Event;
use App\Models\EventWtDistr;
use App\Models\Marking;
use App\Models\ParticularWtDistr;
use App\Models\Platoon;
use App\Models\PlCmdrToPlatoon;
use App\Models\RecruitBatch;
use App\Models\RecruitToPlatoon;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use App\Models\TermToBatch;
use App\Models\TermToEvent;
use App\Models\TermToParticular;
use App\Models\TradeEventMksDistr;
use App\Models\Module;
use App\Models\Subject;
use Auth;
use DB;
use Helper;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
// use Excel;
use Validator;

class PlatoonWiseResultReportController extends Controller
{

    private $remarksArr = [
        1 => ['remarks' => 'Pass', 'label' => 'success', 'primary' => 'text-white'], 2 => ['remarks' => 'Fail', 'label' => 'danger', 'primary' => 'text-white'], 3 => ['remarks' => 'Absent', 'label' => 'primary', 'primary' => 'text-white'], 4 => ['remarks' => 'Hospitalized', 'label' => 'warning', 'primary' => 'text-white']
    ];

    public function index(Request $request)
    {


        //get Training Year List

        $trainingYearList =TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->prepend( __('label.SELECT_TRAINING_YEAR_OPT'),'0')->toArray();
        

        //get empty batch List
        $batchList = array('0' => __('label.SELECT_BATCH_OPT'));
       
        //get empty CompanyList
        $companyList = array('0' => __('label.SELECT_COMPANY_OPT'));
      
        //get empty platoonList
        $platoonList = array('0' => __('label.SELECT_PLATOON_OPT'));
        
        //get empty term list
        $termList = array('0' => __('label.SELECT_TERM_OPT'));
       
        //get empty subject list

        $subjectList=  array('0' => __('label.SELECT_SUBJECT_OPT'));


        //get empty event list

        $eventList= array('0' => __('label.SELECT_EVENT_OPT'));


        //get empty detail event list

        $particularList = array('0' => __('label.SELECT_PARTICULAR_OPT'));


     
        if ($request->generate == 'true') {

            $sortByList = ['chest_no' => __('label.CHEST_NO'),'recruit_no' => __('label.RECRUIT_NO'),  'position_asc' => __('label.POSITION_ASC'), 'position_desc' => __('label.POSITION_DESC')];
            

            //get batchList
            $batchList =RecruitBatch::where('training_year_id', $request->training_year_id)
                                    ->where('status', '!=', '0')
                                    ->orderBy('id', 'desc')
                                    ->pluck('name', 'id')
                                    ->prepend(__('label.SELECT_BATCH_OPT'),'0')->toArray();

           //get Term List  after generate report
           $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                ->where('term_to_batch.batch_id', $request->batch_id)
                                ->where('term_to_batch.center_id', 1)->pluck('term.name', 'term.id')
                                ->prepend(__('label.SELECT_TERM_OPT'),'0')->toArray();
                            
            //get company list
            $companyList =  CompanyToPlatoon::join('recruit_to_platoon', 'recruit_to_platoon.platoon_id', 'company_to_platoon.platoon_id')
                                            ->Join('company', 'company.id', 'company_to_platoon.company_id')
                                            ->distinct('company_to_platoon.company_id')
                                            ->pluck('company.name', 'company.id')
                                            ->prepend(__('label.ALL_COMPANY'),'0')->toArray();



            $platoonList = Platoon::join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
                                    ->join('company_to_platoon','company_to_platoon.platoon_id','platoon.id')
                                    ->where('platoon_to_batch.batch_id', $request->batch_id)
                                    ->where('platoon_to_batch.center_id', 1)
                                    ->when($request->company_id,function($query,$companyId){
                                        return $query->where('company_to_platoon.company_id',$companyId);
                                    })
                                    ->orderBy('platoon.order', 'asc')
                                    ->pluck('platoon.name', 'platoon.id')
                                    ->prepend( __('label.ALL_PLATOON'),'0')->toArray();
                                    
                                    
          
           //get subject after generate report
           $subjectList =  EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')
                                    ->prepend(__('label.SELECT_SUBJECT_OPT'),'0')
                                    ->toArray();

           //get event List after generate report
           $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
                                    ->join('event', 'event.id', '=', 'term_to_event.event_id')
                                    ->where('term_to_event.batch_id', $request->batch_id)
                                    ->where('term_to_event.center_id', 1)
                                    ->where('term_to_event.term_id', $request->term_id)
                                    ->when($request->subject_id, function ($query, $subjectId) {
                                        return $query->where('event_wt_distr.subject_id', $subjectId);
                                    })->pluck('event.name', 'event.id')
                                    ->prepend(__('label.SELECT_EVENT_OPT'),'0')->toArray();                                                           
            
            //get trade list
            $tradeList = RecruitToTrade::join('trade', 'trade.id', 'recruit_to_trade.trade_id')
                                        ->where('recruit_to_trade.batch_id', $request->batch_id)
                                        ->where('recruit_to_trade.center_id', 1)
                                        ->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


               //get event mrk & wt value
        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('event_wt_distr.event_id', $request->event_id)
                                    ->select('event.*', 'event_wt_distr.particular')->first();

            //get event wise particular List after generate report
   
            if (!empty($eventInfo)) {
            if ($eventInfo->particular == '1') {
            // if event has particular, get particular info
            $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
                                    ->where('term_to_particular.batch_id', $request->batch_id)
                                    ->where('term_to_particular.center_id', 1)
                                    ->where('term_to_particular.term_id', $request->term_id)
                                    ->where('term_to_particular.event_id', $request->event_id)
                                    ->pluck('particular.name', 'particular.id')
                                    ->prepend(__('label.SELECT_PARTICULAR_OPT'),'0')->toArray();
            }
            }                              


            //get recruit data

            $recruitArr = RecruitToPlatoon::join('recruit', 'recruit.id', '=', 'recruit_to_platoon.recruit_id')
                                        ->leftJoin('company_to_platoon', 'company_to_platoon.platoon_id', 'recruit_to_platoon.platoon_id')
                                        ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                                        ->where('recruit_to_platoon.batch_id', $request->batch_id)
                                        ->where('recruit_to_platoon.center_id', 1)
                                        ->where('recruit.drop_status', '0')
                                        ->where('recruit_to_platoon.term_id', $request->term_id)
                                        ->when($request->company_id, function ($query, $companyId) {
                                            return $query->where('company_to_platoon.company_id', $companyId);
                                        })->when($request->platoon_id, function ($query, $platoonId) {
                                            return $query->where('recruit_to_platoon.platoon_id', $platoonId);
                                        })->select('recruit.*', 'arms_service.code as arms_service', 'recruit_to_platoon.platoon_id','company_to_platoon.company_id')
                                        ->when(($request->sort == 'recruit_no'),function($query){
                                            return $query->orderBy('recruit.recruit_no', 'asc');
                                        })->when(($request->sort == 'chest_no'|| empty($request->sort)),function($query){
                                            return $query->orderBy('recruit.army_no', 'asc');
                                        })->get();

            //get recruitId Array
            $recruitIdArr =   $recruitArr->map(function($item){
                                        return $item->id;
                                    });             
                          

            $moduleSubjectInfo = EventWtDistr::where('batch_id', $request->batch_id)->where('event_id', $request->event_id)->first();
            $moduleInfo = Module::find($moduleSubjectInfo->module_id);
            $subjectInfo = Subject::find($moduleSubjectInfo->subject_id);
                            


            //get event and particular mark / wt
            $eventArr = EventWtDistr::join('event', 'event.id', 'event_wt_distr.event_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->where('event_wt_distr.event_id', $request->event_id)
                                    ->where('event_wt_distr.particular', '0')
                                    ->select('event.id', 'event_wt_distr.mark', 'event_wt_distr.weight')
                                    ->orderBy('order', 'asc')
                                    ->get();


            $eventData = $particularData = $headerPartMksWtTotalArr = [];

            if (!empty($eventArr)) {
                foreach ($eventArr as $event) {
                    $eventData[$event->id]['mark'] = $event->mark;
                    $eventData[$event->id]['weight'] = $event->weight;
                }
            }


            if (!empty($eventInfo)) {
                if ($eventInfo->particular == '1') {
                    $particularIdArr = array_keys($particularList);

                    $particularArr = ParticularWtDistr::where('particular_wt_distr.batch_id', $request->batch_id)
                                                        ->where('particular_wt_distr.event_id', $request->event_id)
                                                        ->whereIn('particular_wt_distr.particular_id', $particularIdArr)
                                                        ->where('particular_wt_distr.center_id',1)
                                                        ->when($request->particular_id,function($query,$particularId){
                                                            return $query->where('particular_wt_distr.particular_id',$particularId);
                                                        })->select( 'particular_wt_distr.particular_id',
                                                            DB::raw('sum(particular_wt_distr.mark) as mark'),
                                                            DB::raw('sum(particular_wt_distr.weight) as weight'),
                                                            'particular_wt_distr.event_id',
                                                            'particular_wt_distr.trade_id'  )
                                                        ->groupBy('particular_wt_distr.event_id')
                                                        ->groupBy('particular_wt_distr.particular_id')
                                                        // ->groupBy('particular_wt_distr.trade_id')
                                                        ->get();


                    // get trade Event Wt and Mks
                    // $tradeEventId = [];
                    // if (!$particularArr->isEmpty()) {
                    //     foreach ($particularArr as $particular) {
                    //         if (!empty($particular->trade_id)) {
                    //             $tradeEventId = $particular->event_id;
                    //         }
                    //     }
                    // }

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
            }



            //get assigned mark data
            $markArr = Marking::where('batch_id', $request->batch_id)
                               ->where('event_id', $request->event_id)
                               ->where('marking.center_id', 1)
                               ->whereIn('marking.recruit_id',$recruitIdArr)
                               ->when($request->term_id,function($query,$termId){
                                  return $query->where('term_id', $termId);
                               })->when($request->particular_id,function($query,$particularId){
                                return $query->where('particular_id', $particularId);
                               })->get();




  //for generating remarks summary we need to count remarks_id only for those event has details event
  //if user select details event then we should count remarks id for reduce duplicity
  $remarksCount = 0;
        if($request->particular_id){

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

            $totalAchievePartArr = $headerAchivParMksWtTotalArr = [];
            if (!empty($particularData)) {
                foreach ($particularData as $particularId => $val) {
                    if (array_key_exists($particularId, $achieveParticularId)) {
                        $totalAchievePartArr['mks'][$particularId] = Helper::numberFormat($val['mark']);
                        $totalAchievePartArr['wt'][$particularId] = Helper::numberFormat($val['weight']);
                        $headerAchivParMksWtTotalArr['total_mks'] = Helper::numberFormat(array_sum($totalAchievePartArr['mks']));
                        $headerAchivParMksWtTotalArr['total_wt'] = Helper::numberformat(array_sum($totalAchievePartArr['wt']));
                    } else {
                        $totalAchievePartArr['mks'][$particularId] = 0;
                        $totalAchievePartArr['wt'][$particularId] = 0;
                    }
                }
            }

            $totalAchieveEventArr = [];
            if (!empty($eventData)) {
                foreach ($eventData as $eventId => $val) {
                    if (array_key_exists($eventId, $achieveEventId)) {
                        $totalAchieveEventArr['mks'][$eventId] = Helper::numberFormat($val['mark']);
                        $totalAchieveEventArr['wt'][$eventId] = Helper::numberFormat($val['weight']);
                    } else {
                        $totalAchieveEventArr['mks'][$eventId] = 0;
                        $totalAchieveEventArr['wt'][$eventId] = 0;
                    }
                }
            }
            //ENDOF ACHIEVE TOTAL MKS & WT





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
                    $targetArr[$recruit->id]['chest_no'] = $recruit->army_no;
                    $targetArr[$recruit->id]['photo'] = $recruit->photo;
                    $targetArr[$recruit->id]['trade'] = isset($tradeList[$recruit->id]) ? $tradeList[$recruit->id] : '';
                    $targetArr[$recruit->id]['name'] = $recruit->full_name . (!empty($recruit->nick_name) ? ' (' . $recruit->nick_name . ')' : '');
                    $targetArr[$recruit->id]['platoon_id'] = $recruit->platoon_id;
                    $targetArr[$recruit->id]['company_id'] = $recruit->company_id;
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
                    $targetArr[$recruit->id]['remarks'] = isset($markData[$recruit->id]['remarks_id']) ? $markData[$recruit->id]['remarks_id'] : '';
                }
            }

            //get remarks arr from helper function
            $remarksList = Helper::remarksArray();
            $remarksArr = $this->remarksArr;



            $positionArr = [];
            foreach ($targetArr as $target) {
                if (!empty($target['total_weight'])) {
                    if (!in_array($target['total_weight'], $positionArr)) {
                        $positionArr[] = $target['total_weight'];
                    }
                }
            }

            rsort($positionArr);

            //previous position making argument//
            /*foreach ($positionArr as $ptn => $value) {
                $positionArr2["$value"] = ++$ptn;
            }*/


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
                if (!empty($target['total_weight'])) {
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
            //end pos

          
            //end position


            if ($request->view == 'print') {
                return view('report.platoonWiseResultReport.print.index')->with(compact(
                    'request',
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'particularList',
                    'companyList',
                    'platoonList',
                    'recruitArr',
                    'eventData',
                    'particularData',
                    'markData',
                    'eventInfo',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'remarksArr',
                    'remarksList',
                    'positionArr',
                    'termList',
                    'moduleInfo',
                    'subjectInfo',
                    'sortByList',
                    'subjectList',
                    'totalAchievePartArr',
                    'headerAchivParMksWtTotalArr',
                    'totalAchieveEventArr',
                    'remarksCount'
                ));
            } elseif ($request->view == 'pdf') {

                // $pdf = Pdf::loadView('report.platoonWiseResultReport.print.index', compact('request', 'trainingYearList', 'trainingYearInfo', 'batchList'
                //                         , 'subjectList', 'eventList', 'centerList', 'particularList', 'platoonList'
                //                         , 'tradeList', 'recruitArr', 'eventData', 'particularData', 'markData', 'eventInfo', 'headerPartMksWtTotalArr', 'targetArr'
                //                         , 'remarksArr', 'remarksList', 'positionArr', 'termList', 'moduleInfo', 'subjectInfo', 'sortByList'
                //                         , 'subjectList', 'totalAchievePartArr', 'headerAchivParMksWtTotalArr', 'totalAchieveEventArr'))
                //         ->setPaper('a3', 'landscape')
                //         ->setOption(['defaultFont' => 'sans-serif']);
                // return $pdf->download('Platoon_Wise_Result.pdf');
                $mpdf = new \Mpdf\Mpdf([

                    'default_font' => 'nikosh',
                    'mode' => 'utf-8',
                ]);
                $html = view('report.platoonWiseResultReport.print.index', compact(
                    'request',
                    'request',
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'particularList',
                    'companyList',
                    'platoonList',
                    'recruitArr',
                    'eventData',
                    'particularData',
                    'markData',
                    'eventInfo',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'remarksArr',
                    'remarksList',
                    'positionArr',
                    'termList',
                    'moduleInfo',
                    'subjectInfo',
                    'sortByList',
                    'subjectList',
                    'totalAchievePartArr',
                    'headerAchivParMksWtTotalArr',
                    'totalAchieveEventArr',
                    'remarksCount'
                ))->render();
                $mpdf->defaultfooterfontsize = 7;
                $mpdf->defaultfooterfontstyle = 'R';
                $mpdf->defaultfooterline = 0;
                $mpdf->setFooter('Page {PAGENO} of {nbpg}');
                $mpdf->AddPage();
                $mpdf->WriteHTML($html);
                $mpdf->OutputHttpDownload('Detail_Event_Wise_Result.pdf');
            } elseif ($request->view == 'excel') {

                $viewFile = 'report.platoonWiseResultReport.print.index';
                $downLoadFileName = 'detail_event_wise_result.xlsx'; 
                $data['request'] = $request;
                $data['batchList'] = $batchList;
                $data['eventList'] = $eventList;
                $data['platoonList'] = $platoonList;
                $data['companyList'] = $companyList;
                $data['particularList'] = $particularList;
                $data['recruitArr'] = $recruitArr;
                $data['eventData'] = $eventData;
                $data['particularData'] = $particularData;
                $data['markData'] = $markData;
                $data['eventInfo'] = $eventInfo;
                $data['headerPartMksWtTotalArr'] = $headerPartMksWtTotalArr;
                $data['targetArr'] = $targetArr;
                $data['remarksArr'] = $remarksArr;
                $data['remarksList'] = $remarksList;
                $data['positionArr'] = $positionArr;
                $data['moduleInfo'] = $moduleInfo;
                $data['subjectInfo'] = $subjectInfo;
                $data['trainingYearList'] = $trainingYearList;
                $data['termList'] = $termList;
                $data['totalAchievePartArr'] = $totalAchievePartArr;
                $data['headerAchivParMksWtTotalArr'] = $headerAchivParMksWtTotalArr;
                $data['totalAchieveEventArr'] = $totalAchieveEventArr;
                $data['remarksCount'] = $remarksCount;
                return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
            } else {

                return view('report.platoonWiseResultReport.index')->with(compact(
                    'request',
                    'trainingYearList',
                    'batchList',
                    'subjectList',
                    'eventList',
                    'particularList',
                    'companyList',
                    'platoonList',
                    'recruitArr',
                    'eventData',
                    'particularData',
                    'markData',
                    'eventInfo',
                    'headerPartMksWtTotalArr',
                    'targetArr',
                    'remarksArr',
                    'remarksList',
                    'positionArr',
                    'termList',
                    'moduleInfo',
                    'subjectInfo',
                    'sortByList',
                    'subjectList',
                    'totalAchievePartArr',
                    'headerAchivParMksWtTotalArr',
                    'totalAchieveEventArr',
                    'remarksCount'
                ));
            }
        }
        else{
            return view('report.platoonWiseResultReport.index')->with(compact('trainingYearList','batchList','termList','subjectList','eventList','particularList','companyList','platoonList','request'));

        } 
    }

    public function getBatch(Request $request)
    {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.platoonWiseResultReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenterTerm(Request $request)
    {
        $showSubject = $center = $subject = '';

        //get batch wise module and subject
        $termList = TermToBatch::join('term', 'term.id', '=', 'term_to_batch.term_id')
                                ->where('term_to_batch.batch_id', $request->batch_id)
                                ->where('term_to_batch.center_id', 1)->pluck('term.name', 'term.id'
                                )->prepend(__('label.SELECT_TERM_OPT'),'0')->toArray();


        $showTerm = view('report.platoonWiseResultReport.showTerm', compact('termList'))->render();


        //get subject
        $subjectList = EventWtDistr::join('subject', 'subject.id', '=', 'event_wt_distr.subject_id')
                                    ->where('event_wt_distr.batch_id', $request->batch_id)
                                    ->orderBy('subject.order', 'asc')
                                    ->pluck('subject.name', 'subject.id')->toArray();

        if (!empty($subjectList)) {
            $subjectList = array('0' => __('label.SELECT_SUBJECT_OPT')) + $subjectList;
            $subject = view('report.platoonWiseResultReport.showSubject', compact('subjectList'))->render();
        }


        return response()->json(['term' => $showTerm, 'subject' => $subject]);
    }

    public function getEvent(Request $request)
    {
        $html = '';

        $eventList = TermToEvent::join('event_wt_distr', 'event_wt_distr.event_id', '=', 'term_to_event.event_id')
            ->join('event', 'event.id', '=', 'term_to_event.event_id')
            ->where('term_to_event.batch_id', $request->batch_id)
            ->where('term_to_event.center_id', 1);

        if (!empty($request->subject_id)) {
            $eventList = $eventList->where('event_wt_distr.subject_id', $request->subject_id);
        }

        $eventList = $eventList->where('term_to_event.term_id', $request->term_id)
            ->pluck('event.name', 'event.id')->toArray();

        if (!empty($eventList)) {
            $eventList = ['0' => __('label.SELECT_EVENT_OPT')] + $eventList;
            $html = view('report.platoonWiseResultReport.showEvent', compact('eventList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCompanyParticular(Request $request)
    {
        // empty variable
        $particular = $company = '';

        // get event info
        $eventInfo = EventWtDistr::join('event', 'event.id', '=', 'event_wt_distr.event_id')
            ->where('event_wt_distr.batch_id', $request->batch_id)
            ->where('event_wt_distr.event_id', $request->event_id)
            ->select('event.*', 'event_wt_distr.particular')->first();


        if (!empty($eventInfo) && $eventInfo->particular == '1') {
            // if event has particular, get particular info
            $particularList = TermToParticular::join('particular', 'particular.id', '=', 'term_to_particular.particular_id')
                ->where('term_to_particular.batch_id', $request->batch_id)->where('term_to_particular.center_id', 1)
                ->where('term_to_particular.term_id', $request->term_id)
                ->where('term_to_particular.event_id', $request->event_id)
                ->pluck('particular.name', 'particular.id')->toArray();

            if (!empty($particularList)) {
                $particularList = ['0' => __('label.SELECT_PARTICULAR_OPT')] + $particularList;
                $particular = view('report.platoonWiseResultReport.showParticular', compact('particularList'))->render();
            }
        }



       //get company list
       $companyList = ['0' => __('label.SELECT_COMPANY_OPT')] + Company::where('company.center_id', 1)
            ->pluck('company.name', 'company.id')->toArray();

        $companyView = view('report.platoonWiseResultReport.showCompany', compact('companyList'))->render();
   
        return response()->json(['particular' => $particular, 'company' => $companyView]);
    }
    public function getPlatoon(Request $request)
    {
        // empty variable
        $platoon = '';

        //get platoon list

        $platoonList = Platoon::join('platoon_to_batch', 'platoon_to_batch.platoon_id', '=', 'platoon.id')
           ->join('company_to_platoon','company_to_platoon.platoon_id','platoon.id')
            ->where('platoon_to_batch.batch_id', $request->batch_id)
            ->where('platoon_to_batch.center_id', 1)
            ->when($request->company_id,function($query,$companyId){
                return $query->where('company_to_platoon.company_id',$companyId);
            })
            ->orderBy('platoon.order', 'asc')
            ->pluck('platoon.name', 'platoon.id')->toArray();

        if (!empty($platoonList)) {
            $platoonList = ['0' => __('label.SELECT_PLATOON_OPT')] + $platoonList;
            $platoon = view('report.platoonWiseResultReport.showPlatoon', compact('platoonList'))->render();
        }
        return response()->json(['platoon' => $platoon]);
    }
    public function filter(Request $request)
    {
        $messages = [];
        $rules = [
            'training_year_id' => 'required|not_in:0',
            'batch_id' => 'required|not_in:0',
            'term_id' => 'required|not_in:0',
            'event_id' => 'required|not_in:0',
        ];


        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect('platoonWiseResult?training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&term_id=' . $request->term_id . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id . '&particular_id=' . $request->particular_id
                . '&platoon_id=' . $request->platoon_id . '&sort=' . $request->sort)
                ->withInput()
                ->withErrors($validator);
        }

        return redirect('platoonWiseResult?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&term_id=' . $request->term_id . '&subject_id=' . $request->subject_id . '&event_id=' . $request->event_id . '&particular_id=' . $request->particular_id
            . '&company_id=' . $request->company_id. '&platoon_id=' . $request->platoon_id . '&sort=' . $request->sort);
    }
}
