<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExcelExport;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\MajorEvent;
use App\Models\CenterToBatch;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\RctState;
use App\Models\DashboardSetup;
use Helper;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller {

    public function __construct() {
        //$this->middleware('auth');
    }

    public function index(Request $request) {
        $userId = Auth::user()->id;


        $groupId = Auth::user()->group_id;

        // dd($groupId);

        $userDashboard = DashboardSetup::select('*')->where('user_id', $userId)->where('group_id', $groupId)->first();


        // dd($userDashboard);

        $dashboardLayout = [];
        if (!empty($userDashboard)) {
            $dashboardLayout = json_decode($userDashboard->layout, true);
        }

        // major event
        $currentDate = date('Y-m-d');
        $majorEvent = MajorEvent::where('status', '1')
                ->where('from_date', '<=', $currentDate)
                ->where(function($query) use($currentDate) {
                    $query->where('to_date', '>=', $currentDate)
                    ->orWhereNull('to_date')
                    ->where('from_date', $currentDate);
                })->orderBy('from_date', 'asc')
                ->select('major_event.*')
                ->get();

        //****** active training year wise batch wise all center *******
        $activeTrainingYear = TrainingYear::where('status', '1')
                        ->select('id')->first();
        if (empty($activeTrainingYear)) {
            $void['header'] = __('label.DASHBOARD');
            $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
            return view('layouts.void', compact('void'));
        }
        //all batch recruit planned active training year wise
        $recruitPlanned = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id');

            $recruitPlanned = $recruitPlanned->where('center_to_batch.center_id', 1);


        $recruitPlanned = $recruitPlanned->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->sum('planned_rect');

        // Total Recruit Count
        $recruitJoint = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id');

            $recruitJoint = $recruitJoint->where('recruit.center_id', 1);

        $recruitJoint = $recruitJoint->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->count();


        $recruitCurrent = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id');


            $recruitCurrent = $recruitCurrent->where('recruit.center_id', 1);


        $recruitCurrent = $recruitCurrent->where('recruit.drop_status','0')
                ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->count();

        // all center & all batches on-parade & absent :: Today Date
        $today = date('Y-m-d');
        $getRctStateDetails = RctState::where('state_date', $today)
                                        ->where('center_id', 1)
                                        ->select('rct_state.*')->get();


        $RctStateinfoArr = [];
        foreach ($getRctStateDetails as $value) {
            $RctStateinfoArr[] = json_decode($value->info);
        }
        $onParadeArr = $ppgfArr = $absentArr = $otherAbsentArr = [];
        $ppgfCount= $onParadeCount = $absentcount = 0;

    

        // dd($RctStateinfoArr);
        foreach ($RctStateinfoArr as $val) {
            // $val = json_decode($val);
            foreach ($val as $recruitId => $item) {
                if ($item->parade_state == 1) {
                    $onParadeArr[] = $item->parade_state;
                    $onParadeCount = count($onParadeArr);
                }else if($item->parade_state == 3){
                    $ppgfArr[] = $item->parade_state;
                    $ppgfCount = count($ppgfArr);
                } else {
                    $otherAbsentArr[$item->parade_state][] = $recruitId;
                    $absentArr[] = $item->parade_state;
                    $absentcount = count($absentArr);
                }
            }
        }


        if (empty($recruitPlanned)) {
            $recruitJoint = 0;
            $recruitCurrent = 0;
            $onParadeCount = 0;
            $ppgfCount = 0;
            $absentcount = 0;
            $otherAbsentArr = '';
        }

        //****** active training year wise batch wise all center *******
        // On parade & Absent end

        $activeYearRecruitPlain = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)->get()->toArray();

        $recruitDropStatus = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                ->join('center', 'center.id', '=', 'recruit.center_id')
                ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->where('recruit.drop_status', '1')
                ->groupBy('center.name', 'center.id')
                ->select('center.name', 'center.id', DB::raw('count(recruit.id) as drop_total'))
                ->orderBy('center.id', 'asc')
                ->get();

        //active year
        $recruitJoinedCount = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                ->join('center', 'center.id', '=', 'recruit.center_id')
                ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->groupBy('center.name', 'center.id')
                ->select('center.name', 'center.id', DB::raw('count(recruit.id) as total'))
                ->orderBy('center.id', 'asc')
                ->get();
                $recruitAbsent=null;
                $recruitDrop=null;
                $countRecruitJoined=null;


        $totalDropArr = [];
        if (!$recruitJoinedCount->isEmpty()) {
            if (!$recruitDropStatus->isEmpty()) {
                foreach ($recruitJoinedCount as $joinedItem) {
                    $totaljoinedArr[$joinedItem->id] = $joinedItem->total;
                    foreach ($recruitDropStatus as $item) {
                        if ($joinedItem->id == $item->id) {
                            if (!empty($activeYearRecruitPlain)) {
                                $totalDropArr[$item->id] = (100 * $item->drop_total) / $totaljoinedArr[$item->id];
                                $totalDropArr[$item->id] = Helper::numberFormat($totalDropArr[$item->id]);
                            } else {
                                $totalDropArr[$item->id] = Helper::numberFormat(0);
                            }
                        }
                    }
                }
            }
        }

        if (empty($recruitPlanned)) {
            $totalDropArr = [];
        }

        //active year  drop status end
        // active year :: current batch ::center :: event :: joined recruit :: PL CMDR count
        $countCurrentBatch = RecruitBatch::where('training_year_id', $activeTrainingYear->id);

            $countCurrentBatch = $countCurrentBatch->join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                    ->where('center_to_batch.center_id', 1)
                    ->where('recruit_batch.status', '1')
                    ;

        $countCurrentBatch = $countCurrentBatch->count();

        // dd($countCurrentBatch);

        $countCenter = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                        ->groupBy('center_to_batch.center_id')
                        ->select('center_to_batch.center_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)->get();

        $countTotalEvent = RecruitBatch::join('event_wt_distr', 'event_wt_distr.batch_id', '=', 'recruit_batch.id');

            $countTotalEvent = $countTotalEvent->join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                    ->where('center_to_batch.center_id', 1);

        $countTotalEvent = $countTotalEvent->groupBy('event_wt_distr.event_id')
                        ->select('event_wt_distr.event_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)->get();


        if (in_array(Auth::user()->group_id, [ 3])) {
            // superAdmin=3;
            $batchList = RecruitBatch::where('training_year_id', $activeTrainingYear->id)
                            ->where('status', '1')
                            ->orderBy('id', 'desc')
                            ->pluck('name', 'id')->toArray();
    

            return view('admin.superAdmin.dashboard')->with(compact('majorEvent', 'recruitPlanned', 'recruitJoint', 'recruitCurrent','recruitAbsent'
                                    , 'recruitDrop', 'recruitDropStatus', 'totalDropArr', 'countCurrentBatch'
                                    , 'countCenter', 'countRecruitJoined', 'countTotalEvent'
                                    , 'batchList', 'activeYearRecruitPlain', 'onParadeCount','ppgfCount', 'absentcount'
                                    , 'otherAbsentArr', 'userDashboard', 'dashboardLayout'));
        }

        // center observer and admin
        if (in_array(Auth::user()->group_id, [6,7,1,12])) {
        
            
          
            //active training year wise start
            $batchList = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                            ->where('center_to_batch.center_id', 1)
                            ->where('training_year_id', $activeTrainingYear->id)
                            ->where('recruit_batch.status', '1')
                            ->orderBy('recruit_batch.id', 'desc')
                            ->pluck('recruit_batch.name', 'recruit_batch.id')->toArray();
            //end
            //current to last five year drop status
            $lastFiveYearArr = [date("Y"), date("Y") - 1, date("Y") - 2, date("Y") - 3, date("Y") - 4];
            $color = [
                1 => '#0D8ECF',
                2 => '#0D52D1',
                3 => '#2A0CD0',
                4 => '#8A0CCF',
                5 => '#CD0D74'
            ];
            $lastYearDropStatus = RecruitBatch::join('training_year', 'training_year.id', '=', 'recruit_batch.training_year_id')
                    ->join('recruit', 'recruit.batch_id', '=', 'recruit_batch.id')
                    ->where('recruit.center_id', 1)
                    ->where('recruit.drop_status', '1')
                    ->whereIn('training_year.year', $lastFiveYearArr)
                    ->groupBy('recruit_batch.id', 'recruit_batch.name', 'training_year.year')
                    ->select('recruit_batch.id as batch_id', 'recruit_batch.name as batch_name'
                            , 'training_year.year', DB::raw('count(recruit.id) as total'))
                    ->get();
            $targetArr = $batchArr = $colorArr = [];
            if (!$lastYearDropStatus->isEmpty()) {
                $sl = 0;
                foreach ($lastFiveYearArr as $year) {
                    $colorArr[$year] = $color[++$sl];
                    foreach ($lastYearDropStatus as $item) {
                        if ($year == $item->year) {
                            if (empty($recruitPlanned)) {
                                // recruit planned
                                $targetArr[$year][$item->batch_id]['description'] = 0;
                                $targetArr[$year][$item->batch_id]['value'] = 0;
                            } else {
                                $targetArr[$year][$item->batch_id]['description'] = $item->batch_name . ' (' . $item->total . ')';
                                $targetArr[$year][$item->batch_id]['value'] = $item->total;
                            }
                        } else {
                            $targetArr[$year][$item->batch_id]['description'] = 0;
                            $targetArr[$year][$item->batch_id]['value'] = 0;
                        }
                    }
                }

                foreach ($lastYearDropStatus as $item) {
                    $batchArr[$item->year][$item->batch_id] = $item->batch_name;
                }
            }

            // last five year data end *****



            return view('admin.admin.dashboard')->with(compact('majorEvent', 'batchList', 'recruitPlanned', 'recruitJoint'
                                    , 'countCurrentBatch', 'countTotalEvent', 'onParadeCount','ppgfCount', 'absentcount', 'otherAbsentArr'
                                    , 'recruitCurrent', 'lastFiveYearArr', 'lastYearDropStatus'
                                    , 'targetArr', 'batchArr', 'colorArr'
                                    , 'userDashboard', 'dashboardLayout'));
        }


        // return view('admin.superAdmin.dashboard')->with(compact('majorEvent', 'recruitPlanned', 'recruitJoint', 'recruitCurrent','recruitAbsent'
        // , 'recruitDrop', 'recruitDropStatus', 'totalDropArr', 'countCurrentBatch'
        // , 'countCenter', 'countRecruitJoined', 'countTotalEvent'
        // , 'batchList', 'activeYearRecruitPlain', 'onParadeCount', 'absentcount'
        // , 'otherAbsentArr', 'userDashboard', 'dashboardLayout'));

        // center pl cmdr
        if (in_array(Auth::user()->group_id, [4, 10])) {

            $batchList=null;
            $lastFiveYearArr=null;
            $lastYearDropStatus=null;
            $targetArr=null;
            $batchArr=null;
            $colorArr=null;
            // 8=pl Cmdr
            //only pl Cmdr
            $today = date('Y-m-d');
            $RctStateDetails = RctState::where('state_date', $today)
                            // ->where('created_by', Auth::user()->id)
                            ->select('rct_state.*')->get();

            $otherAbsentArr = $RctStateinfoArr = [];
            if (!$RctStateDetails->isEmpty()) {
                foreach ($getRctStateDetails as $value) {
                    $RctStateinfoArr[] = json_decode($value->info);
                }
//                $absentinfo = json_decode($RctStateDetails->info);
                foreach ($RctStateinfoArr as $dataArr) {
                    // $dataArr = json_decode($dataArr);
                    foreach ($dataArr as $recruitId => $item) {
                        if ($item->parade_state != 1 && $item->parade_state != 3) {
                            $otherAbsentArr[$item->parade_state][] = $recruitId;
                        }
                    }
                }
            }
            if (empty($recruitPlanned)) {
                $otherAbsentArr = '';
            }

            
  
            return view('admin.others.dashboard')->with(compact('majorEvent', 'batchList', 'recruitPlanned', 'recruitJoint'
                                    , 'countCurrentBatch', 'countTotalEvent', 'onParadeCount','ppgfCount', 'absentcount', 'otherAbsentArr'
                                    , 'recruitCurrent', 'lastFiveYearArr', 'lastYearDropStatus'
                                    , 'targetArr', 'batchArr', 'colorArr'
                                    , 'userDashboard', 'dashboardLayout'));
        }

        if(Auth::user()->group_id == 14){

  return view('admin.rmo.dashboard')->with(compact('userDashboard', 'dashboardLayout', 'majorEvent','onParadeCount','ppgfCount', 'absentcount','otherAbsentArr'));
        }

      
            return view('admin.dashboard')->with(compact('userDashboard', 'dashboardLayout', 'majorEvent','onParadeCount','ppgfCount', 'absentcount','otherAbsentArr'));
        

        }
    

     

    public function getRecruitData(Request $request) {
        // Admin Control
        //all batch recruit data center wise :: active training year wise
        $rectPlanned = CenterToBatch::where('center_id', 1);
        if (!empty($request->batch_id)) {
            $rectPlanned = $rectPlanned->where('batch_id', $request->batch_id);
        }
        $rectPlanned = $rectPlanned->sum('planned_rect');


        $rectJoint = Recruit::where('center_id', 1);
        if (!empty($request->batch_id)) {
            $rectJoint = $rectJoint->where('batch_id', $request->batch_id);
        }
        $rectJoint = $rectJoint->count();

        $rectCurrent = Recruit::where('center_id', 1);
        if (!empty($request->batch_id)) {
            $rectCurrent = $rectCurrent->where('batch_id', $request->batch_id);
        }
        $rectCurrent = $rectCurrent->where('recruit.drop_status', '0')->count();


        // all center & all batches on-parade & absent :: Today Date
        $today = date('Y-m-d');
        $getRctStateDetails = RctState::where('state_date', $today)
                ->where('center_id', 1);
        if (!empty($request->batch_id)) {
            $getRctStateDetails = $getRctStateDetails->where('batch_id', $request->batch_id);
        }
        $getRctStateDetails = $getRctStateDetails->select('rct_state.*')->get();

        $RctStateinfoArr = [];
        foreach ($getRctStateDetails as $value) {
            $RctStateinfoArr[] = json_decode($value->info);
        }
        $onParadeArr = $absentArr = [];
        $rectOnParadeCount = $rectAbsentcount = 0;
        // foreach ($RctStateinfoArr as $val) {
        //     foreach ($val as $recruitId => $item) {
        //         if ($item == 1) {
        //             $onParadeArr[] = $item;
        //             $rectOnParadeCount = count($onParadeArr);
        //         } else {
        //             $absentArr[] = $item;
        //             $rectAbsentcount = count($absentArr);
        //         }
        //     }
        // }


        foreach ($RctStateinfoArr as $val) {
            foreach ($val as $recruitId => $paradeState) {

                foreach ($paradeState as $state => $item) {


                    if ($item == 1) {
                        $onParadeArr[] = $item;
                        $rectOnParadeCount = count($onParadeArr);
                    } else {
                        // $otherAbsentArr[$item] = $recruitId;
                        $absentArr[] = $item;
                        $rectAbsentcount = count($absentArr);
                    }
                }
            }
        }



        if (empty($rectPlanned)) {
            $rectJoint = 0;
            $rectCurrent = 0;
            $rectOnParadeCount = 0;
            $rectAbsentcount = 0;
        }



        //****** active training year wise batch wise all center *******
        // On parade & Absent end

        $view = view('admin.admin.getRecruitData', compact('rectPlanned', 'rectJoint','rectCurrent', 'rectOnParadeCount'
                        , 'rectAbsentcount'))->render();
        return response()->json(['html' => $view]);
    }

    //active training year
    public function getBatchActiveYear(Request $request) {

        $activeTrainingYear = TrainingYear::where('status', '1')
                        ->select('id')->first();

        $centerArr = RecruitBatch::join('center_to_batch', 'center_to_batch.batch_id', '=', 'recruit_batch.id')
                ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                ->where('center_to_batch.batch_id', $request->batch_id)
                ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                ->select('center.id as center_id', 'center.name as center_name', 'center_to_batch.planned_rect')
                ->orderBy('center.id', 'asc')
                ->get();


        $joinedArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                        ->join('center', 'center.id', '=', 'recruit.center_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('recruit.batch_id', $request->batch_id)
                        ->groupBy('center.id')
                        ->select('center.id', DB::raw('count(recruit.id) as total'))
                        ->orderBy('center.id', 'asc')
                        ->pluck('total', 'id')->toArray();

        $currentArr = Recruit::join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id')
                        ->join('center', 'center.id', '=', 'recruit.center_id')
                        ->where('recruit_batch.training_year_id', $activeTrainingYear->id)
                        ->where('recruit.batch_id', $request->batch_id)
                        ->where('recruit.drop_status', '0')
                        ->groupBy('center.id')
                        ->select('center.id', DB::raw('count(recruit.id) as total'))
                        ->orderBy('center.id', 'asc')
                        ->pluck('total', 'id')->toArray();


        $targetArr = [];
        if (!$centerArr->isEmpty()) {
            foreach ($centerArr as $item) {
                $targetArr[$item->center_id]['name'] = $item->center_name;
                if (empty($item->planned_rect)) {
                    $targetArr[$item->center_id]['planned'] = 0;
                    $targetArr[$item->center_id]['joined'] = 0;
                    $targetArr[$item->center_id]['current'] = 0;
                } else {
                    $targetArr[$item->center_id]['planned'] = $item->planned_rect;
                    $targetArr[$item->center_id]['joined'] = !empty($joinedArr[$item->center_id]) ? $joinedArr[$item->center_id] : 0;
                    $targetArr[$item->center_id]['current'] = !empty($currentArr[$item->center_id]) ? $currentArr[$item->center_id] : 0;
                }
            }
        }

        $view = view('admin.superAdmin.getBatchData', compact('centerArr', 'targetArr'))->render();
        return response()->json(['html' => $view]);
    }
    public function getAttendanceSummary(Request $request)
    {
        $rctStateInfo = $recruitIdArr = $recruitArr = [];

        $currentDate = date('Y-m-d');
        $categoryName = $request->categories_name;

        $absentCategoriesArr = Helper::paradeStates('absent');
        $absentCategoriesIdArr = array_flip($absentCategoriesArr);
        $categoryId = $absentCategoriesIdArr[$categoryName];

        $rctStateData= RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

       $rectStateInfoArray = [];
       $recruitIdArr =[];

       if(!empty($rctStateData)){
        foreach($rctStateData as $data){
            $rectStateInfoArray[] =json_decode($data->info, true);
        }
       }
          foreach($rectStateInfoArray as $rctStateArr){
            foreach ($rctStateArr as $recruitId => $info) {
                if ($info['parade_state'] == $categoryId) {
                    $recruitIdArr[] = $recruitId;
                }
            }
            
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )
            ->get();
        $view = view('admin.others.showAttendanceSummary', compact('request', 'recruitArr', 'categoryId'))->render();
        return response()->json(['html' => $view]);
    }


    public function getRecruitSummary(Request $request)
    {
        $rctStateInfo = $recruitIdArr = $recruitArr = [];
        $categoryId = '';

        $categoryName = $request->category;
        $currentDate = date('Y-m-d');
        if ($categoryName != 'Absent') {
            $presentCategoriesArr = Helper::paradeStates('present');
            $presentCategoriesIdArr = array_flip($presentCategoriesArr);
            $categoryId = $presentCategoriesIdArr[$categoryName];
        }

        $rctStateData= RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr =[];
 
        if(!empty($rctStateData)){
         foreach($rctStateData as $data){
             $rectStateInfoArray[] =json_decode($data->info, true);
         }
        }


        if (!empty($rectStateInfoArray)) {

             foreach ($rectStateInfoArray as $rctStateArr){
      
            foreach ($rctStateArr as $recruitId => $info) {

                if (empty($categoryId)) {
                    if ($info['parade_state'] != "1" && $info['parade_state'] != "3") {
                        $recruitIdArr[] = $recruitId;
                    }
                } else if ($info['parade_state'] == $categoryId) {
                    $recruitIdArr[] = $recruitId;
                }
            }
         }
        }
        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )
            ->get();

        $view = view('admin.others.showRecruitSummary', compact('request', 'recruitArr', 'categoryId'))->render();
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request)
    {
        $currentDate = date('Y-m-d');
        $rctStateData= RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

       $rectStateInfoArray = [];
       $recruitIdArr =[];

       if(!empty($rctStateData)){
        foreach($rctStateData as $data){
            $rectStateInfoArray[] =json_decode($data->info, true);
        }
       }
          foreach($rectStateInfoArray as $rctStateArr){
            foreach ($rctStateArr as $recruitId => $info) {
                if ($info['parade_state'] == $request->category_id) {
                    $recruitIdArr[] = $recruitId;
                }
            }
            
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )->get();

        if ($request->view == 'print') {
            return view('admin.others.print.rectPrint')->with(compact(
                'request',
                'recruitArr'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.religionWiseSummaryReport.print.rectPrint', compact(
            //     'request',
            //     'recruitArr',
            //     'recruitTradeArr',
            //     'tradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'religionList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
            // //                         return $pdf->stream();

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('admin.others.print.rectPrint',  compact(
                'request',
                'recruitArr'
            ))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'admin.others.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }
    }

    public function recruitSummaryPrint(Request $request)
    {
        $recruitIdArr = [];
        $currentDate = date('Y-m-d');

        $categoryId = $request->category_id;
        $rctStateData= RctState::select('rct_state.*')->where('rct_state.state_date', $currentDate)->get();

        $rectStateInfoArray = [];
        $recruitIdArr =[];
 
        if(!empty($rctStateData)){
         foreach($rctStateData as $data){
             $rectStateInfoArray[] =json_decode($data->info, true);
         }
        }


        if (!empty($rectStateInfoArray)) {

             foreach ($rectStateInfoArray as $rctStateArr){
      
            foreach ($rctStateArr as $recruitId => $info) {

                if (empty($categoryId)) {
                    if ($info['parade_state'] != "1" && $info['parade_state'] != "3") {
                        $recruitIdArr[] = $recruitId;
                    }
                } else if ($info['parade_state'] == $categoryId) {
                    $recruitIdArr[] = $recruitId;
                }
            }
         }
        }

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->where('recruit.center_id', 1)
            ->whereIn('recruit.id', $recruitIdArr)
            ->orderBy('recruit.army_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.recruit_no',
                'recruit.army_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )->get();

        if ($request->view == 'print') {
            return view('admin.others.print.rectPrint')->with(compact(
                'request',
                'recruitArr'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.religionWiseSummaryReport.print.rectPrint', compact(
            //     'request',
            //     'recruitArr',
            //     'recruitTradeArr',
            //     'tradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'religionList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
            // //                         return $pdf->stream();

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('admin.others.print.rectPrint',  compact(
                'request',
                'recruitArr'
            ))->render();

            $mpdf->defaultfooterfontsize = 7;
            $mpdf->defaultfooterfontstyle = 'R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'admin.others.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);
        }
    }

}
