<?php

namespace App\Http\Controllers;

use App\CenterToBatch;
use App\RecruitBatch;
use App\TermToBatch;
use App\TrainingYear;
use App\Recruit;

use Auth;
use Illuminate\Http\Request;
use PDF;

use Excel;
use Helper;
use Validator;
use DB;

class PoliticallyInvolvedListController extends Controller {

    public function index(Request $request) {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->where('center.status', '1')
                            ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }




        $politicallyInvolvedSummary = Recruit::join('rec_student_political_activities', 'rec_student_political_activities.recruit_id', '=', 'recruit.id')
                ->join('center', 'center.id', '=', 'recruit.center_id')
                ->join('recruit_batch', 'recruit_batch.id', '=', 'recruit.batch_id');
        if (!empty($request->batch_id)) {
            $politicallyInvolvedSummary = $politicallyInvolvedSummary->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $politicallyInvolvedSummary = $politicallyInvolvedSummary->where('recruit.center_id', $request->center_id);
        } elseif (Auth::user()->center_id) {
            $politicallyInvolvedSummary = $politicallyInvolvedSummary->where('recruit.center_id', Auth::user()->center_id);
        }

        if (!empty(Auth::user()->center_id)) {
            $politicallyInvolvedSummary = $politicallyInvolvedSummary->groupBy('recruit.id')->groupBy('recruit.batch_id')
                            ->orderBy('recruit_batch.id', 'asc')
                            ->select('recruit_batch.name as batch_name', 'recruit.batch_id', 'recruit.id', DB::raw('COUNT(recruit.id) as total_rect'))->get();
        } else {
            $politicallyInvolvedSummary = $politicallyInvolvedSummary->groupBy('recruit.id')->groupBy('recruit.center_id')
                            ->orderBy('center.order', 'asc')
                            ->select('center.name as center_name', 'recruit.center_id', 'recruit.id', DB::raw('COUNT(recruit.id) as total_rect'))->get();
        }




        $politicallySummaryArr = [];
        if (!$politicallyInvolvedSummary->isEmpty()) {
            foreach ($politicallyInvolvedSummary as $item) {
                if (!empty(Auth::user()->center_id)) {
                    $politicallySummaryArr[$item->batch_id]['total'][$item->id] = $item->id;
                    $politicallySummaryArr[$item->batch_id]['batch_name'] = $item->batch_name;
                    $politicallySummaryArr[$item->batch_id]['total_rect'] = count($politicallySummaryArr[$item->batch_id]['total']);
                } else {
                    $politicallySummaryArr[$item->center_id]['total'][$item->id] = $item->id;
                    $politicallySummaryArr[$item->center_id]['center_name'] = $item->center_name;
                    $politicallySummaryArr[$item->center_id]['total_rect'] = count($politicallySummaryArr[$item->center_id]['total']);
                }
            }
        }



        //rect details religion wise
        if (in_array(Auth::user()->group_id, [1, 2, 3])) {
            $centerId = $request->center_id;
        } else {
            $centerId = Auth::user()->center_id;
        }
        $politicallyInvolvedInfo = '';
        if (!empty($request->batch_id) && !empty($centerId)) {
            $politicallyInvolvedInfo = Recruit::with('politicalActivity')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->join('rec_student_political_activities', 'rec_student_political_activities.recruit_id', '=', 'recruit.id')
                            ->where('recruit.batch_id', $request->batch_id)
                            ->where('recruit.center_id', $centerId)
                            ->groupBy('recruit.id')
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                    , 'recruit.date_of_birth'
                                    , 'arms_service.code')->get();
        }

        if ($request->view == 'print') {
            return view('report.politicallyInvolvedList.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'politicallySummaryArr', 'politicallyInvolvedInfo', 'centerId'));
        } elseif ($request->view == 'pdf') {
            $pdf = PDF::loadView('report.politicallyInvolvedList.print.index', compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'politicallySummaryArr', 'politicallyInvolvedInfo', 'centerId'))
                    ->setPaper('a4', 'landscape')
                    ->setOptions(['defaultFont' => 'sans-serif']);
            return $pdf->download('politically_involved_list.pdf');
        } elseif ($request->view == 'excel') {
            $this->downloadExcel($request, $trainingYearList, $batchList, $centerList, $politicallySummaryArr
                    , $politicallyInvolvedInfo, $centerId);
        } else {
            return view('report.politicallyInvolvedList.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'politicallySummaryArr', 'politicallyInvolvedInfo', 'centerId'));
        }
    }

    public function getBatch(Request $request) {
        $html = '';
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();
        if (!empty($batchList)) {
            $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + $batchList;
            $html = view('report.politicallyInvolvedList.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request) {
        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
                        ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                        ->where('center.status', '1')
                        ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('report.politicallyInvolvedList.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function filter(Request $request) {
        return redirect('politicallyInvolvedList?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id);
    }

    public function getRect(Request $request) {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->where('center.status', '1')
                            ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }



        $politicallyInvolvedInfo = Recruit::with('politicalActivity')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_student_political_activities', 'rec_student_political_activities.recruit_id', '=', 'recruit.id');
        if (!empty($request->batch_id)) {
            $politicallyInvolvedInfo = $politicallyInvolvedInfo->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $politicallyInvolvedInfo = $politicallyInvolvedInfo->where('recruit.center_id', $request->center_id);
        }
        $politicallyInvolvedInfo = $politicallyInvolvedInfo->groupBy('recruit.id')
                        ->orderBy('recruit.recruit_no', 'asc')
                        ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                , 'recruit.height', 'recruit.date_of_birth'
                                , 'arms_service.code')->get();


            $view = view('report.politicallyInvolvedList.showRect', compact('request', 'politicallyInvolvedInfo'
                            , 'recruitTradeArr', 'trainingYearList', 'batchList'
                            , 'centerList'))->render();
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request) {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        if (in_array(Auth::user()->group_id, ['1', '2', '3'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->where('center.status', '1')
                            ->pluck('center.name', 'center.id')->toArray();
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        }

         $politicallyInvolvedInfo = Recruit::with('politicalActivity')->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_student_political_activities', 'rec_student_political_activities.recruit_id', '=', 'recruit.id');
        if (!empty($request->batch_id)) {
            $politicallyInvolvedInfo = $politicallyInvolvedInfo->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $politicallyInvolvedInfo = $politicallyInvolvedInfo->where('recruit.center_id', $request->center_id);
        }
        $politicallyInvolvedInfo = $politicallyInvolvedInfo->groupBy('recruit.id')
                        ->orderBy('recruit.recruit_no', 'asc')
                        ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                , 'recruit.height', 'recruit.date_of_birth'
                                , 'arms_service.code')->get();


        if ($request->view == 'print') {
            return view('report.politicallyInvolvedList.print.rectPrint')->with(compact('request', 'politicallyInvolvedInfo'
                                    , 'recruitTradeArr', 'trainingYearList', 'batchList'
                                    , 'centerList'));
        } elseif ($request->view == 'pdf') {
            $pdf = PDF::loadView('report.politicallyInvolvedList.print.rectPrint', compact('request', 'politicallyInvolvedInfo'
                                    , 'recruitTradeArr', 'trainingYearList', 'batchList'
                                    , 'centerList'))
                    ->setPaper('a4', 'landscape')
                    ->setOptions(['defaultFont' => 'sans-serif']);
            return $pdf->download('recruit_list.pdf');
//                         return $pdf->stream();
        } elseif ($request->view == 'excel') {
            $this->downloadExcelRect($request, $politicallyInvolvedInfo, $recruitTradeArr
                    , $trainingYearList, $batchList, $centerList);
        }
    }


}
