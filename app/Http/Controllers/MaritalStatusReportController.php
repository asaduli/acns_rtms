<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\RecruitToTrade;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use DB;

class MaritalStatusReportController extends Controller {

    private $maritalStatusArr = ['1' => 'Married', '2' => 'Unmarried', '3' => 'Divorced', '4' => 'Widowed'];

    public function index(Request $request) {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = $religionCountArr = [];

        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;

        $maritalRectSummary = Recruit::join('rec_fm_general_info', 'rec_fm_general_info.recruit_id', '=', 'recruit.id')
                                        ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $maritalRectSummary = $maritalRectSummary->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->marital_status)) {
            $maritalRectSummary = $maritalRectSummary->where('rec_fm_general_info.marital_status', $request->marital_status);
        }


        $maritalRectSummary = $maritalRectSummary->groupBy('rec_fm_general_info.marital_status')
                        ->orderBy('rec_fm_general_info.marital_status', 'asc')
                        ->select('rec_fm_general_info.marital_status', DB::raw('COUNT(recruit.id) as total_rect'))->get();




        //rect details religion wise

            $centerId = 1;

        $maritalRectInfo = '';
        if (!empty($request->batch_id) && !empty($request->marital_status) && !empty($centerId)) {
            $maritalRectInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->join('rec_fm_general_info', 'rec_fm_general_info.recruit_id', '=', 'recruit.id')
                            ->where('recruit.batch_id', $request->batch_id)
                            ->where('recruit.center_id', $centerId)
                            ->where('rec_fm_general_info.marital_status', $request->marital_status)
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                    , 'arms_service.code', 'recruit.ht_ft'
                        , 'recruit.ht_inch', DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"), 'recruit.date_of_birth')->get();
        }




        if ($request->view == 'print') {
            return view('report.maritalStatusReport.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'maritalStatusArr', 'maritalRectSummary', 'maritalRectInfo', 'centerId'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.maritalStatusReport.print.index', compact('request', 'trainingYearList', 'batchList'
            //                         , 'centerList', 'maritalStatusArr', 'maritalRectSummary', 'maritalRectInfo', 'centerId'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('marital_status_wise_report.pdf');
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.maritalStatusReport.print.index',  compact('request', 'trainingYearList', 'batchList'
            , 'centerList', 'maritalStatusArr', 'maritalRectSummary', 'maritalRectInfo', 'centerId'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.maritalStatusReport.print.index';
            $downLoadFileName = 'marital_status_wise_report.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['maritalStatusArr'] = $maritalStatusArr;
            $data['maritalRectSummary'] = $maritalRectSummary;
            $data['maritalRectInfo'] = $maritalRectInfo;
            $data['centerId'] = $centerId;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);


        } else {
            return view('report.maritalStatusReport.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'maritalStatusArr', 'maritalRectSummary', 'maritalRectInfo', 'religionCountArr', 'centerId'));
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
            $html = view('report.maritalStatusReport.showBatch', compact('batchList'))->render();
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
            $center = view('report.maritalStatusReport.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function filter(Request $request) {
        return redirect('maritalStatusReport?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&marital_status=' . $request->marital_status);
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


        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_fm_general_info', 'rec_fm_general_info.recruit_id', '=', 'recruit.id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->marital_status)) {
            $recruitArr = $recruitArr->where('rec_fm_general_info.marital_status', $request->marital_status);
        }
        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')->select('recruit.*' , 'arms_service.code as arms_name') ->get();


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id');
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if (!empty($recruitArr)) {
            $view = view('report.maritalStatusReport.showRect', compact('request', 'recruitArr'
                            , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
                            , 'maritalStatusArr', 'centerList'))->render();
        }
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


        $maritalStatusArr = ['0' => __('label.SELECT_MARITAL_STATUS_OPT')] + $this->maritalStatusArr;


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_fm_general_info', 'rec_fm_general_info.recruit_id', '=', 'recruit.id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
        }
        if (!empty($request->marital_status)) {
            $recruitArr = $recruitArr->where('rec_fm_general_info.marital_status', $request->marital_status);
        }
        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')
                ->select('recruit.*' , 'arms_service.code as arms_name')
                ->select()
                ->get();


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id');
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if ($request->view == 'print') {
            return view('report.maritalStatusReport.print.rectPrint')->with(compact('request', 'recruitArr'
                                    , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
                                    , 'maritalStatusArr', 'centerList'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.maritalStatusReport.print.rectPrint', compact('request', 'recruitArr'
            //                         , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
            //                         , 'maritalStatusArr', 'centerList'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');

            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.maritalStatusReport.print.rectPrint',  compact('request', 'recruitArr'
            , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
            , 'maritalStatusArr', 'centerList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.maritalStatusReport.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['tradeArr'] = $tradeArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['maritalStatusArr'] = $maritalStatusArr;
            $data['centerId'] = $centerList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);


        }
    }


}
