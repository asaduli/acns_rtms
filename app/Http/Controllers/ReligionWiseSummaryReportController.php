<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\Center;
use App\Models\CenterToBatch;
use App\Models\Recruit;
use App\Models\RecruitBatch;
use App\Models\RecruitToTrade;
use App\Models\TrainingYear;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class ReligionWiseSummaryReportController extends Controller
{

    public function index(Request $request)
    {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        // if (in_array(Auth::user()->group_id, ['1', '2'])) {
        $centerList = Center::pluck('name', 'id')->toArray();
        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        // }

        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS'),
        );

        $religionRectSummary = Recruit::orderBy('religion_id', 'asc');
        if (!empty($request->batch_id)) {
            $religionRectSummary = $religionRectSummary->where('batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $religionRectSummary = $religionRectSummary->where('center_id', $request->center_id);
        } elseif (Auth::user()->center_id) {
            $religionRectSummary = $religionRectSummary->where('center_id', Auth::user()->center_id);
        }

        if (!empty($request->religion_id)) {
            $religionRectSummary = $religionRectSummary->where('religion_id', $request->religion_id);
        }
        $religionRectSummary = $religionRectSummary->groupBy('religion_id')
            ->select('religion_id', DB::raw('COUNT(id) as total_rect'))->get();

        //rect details religion wise
       
            $centerId =1;
        

        $religionRectInfo = '';

        if (!empty($request->batch_id) && !empty($request->religion_id) && !empty($centerId)) {
            $religionRectInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->where('recruit.batch_id', $request->batch_id)
                ->where('recruit.center_id', $centerId)
                ->where('recruit.religion_id', $request->religion_id)
                ->orderBy('recruit.recruit_no', 'asc')
                ->select(
                    'recruit.id',
                    'recruit.recruit_no',
                    'recruit.full_name',
                    'recruit.photo',
                    'arms_service.code',
                    'recruit.ht_ft',
                    'recruit.ht_inch',
                    DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                    'recruit.date_of_birth'
                )->get();
        }

        //chart
        $religionCountArr = [];
        if (!empty($religionRectSummary)) {
            foreach ($religionRectSummary as $item) {
                $religionCountArr[$item->religion_id] = $item->total_rect;
            }
        }

        if ($request->view == 'print') {
            return view('report.religionWiseSummaryReport.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'religionList',
                'religionRectSummary',
                'religionRectInfo',
                'centerId'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.religionWiseSummaryReport.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList',
            //     'religionList',
            //     'religionRectSummary',
            //     'religionRectInfo',
            //     'centerId'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('Religion_wise_summary.pdf');
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.religionWiseSummaryReport.print.index',  compact( 'request',
            'trainingYearList',
            'batchList',
            'centerList',
            'religionList',
            'religionRectSummary',
            'religionRectInfo',
            'centerId'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('Religion_wise_summary.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.religionWiseSummaryReport.print.index';
            $downLoadFileName = 'religion_list.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['religionList'] = $religionList;
            $data['religionRectSummary'] = $religionRectSummary;
            $data['religionRectInfo'] = $religionRectInfo;
            $data['religionCountArr'] = $religionCountArr;
            $data['centerId'] = $centerId;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);


        } else {
            return view('report.religionWiseSummaryReport.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'religionList',
                'religionRectSummary',
                'religionRectInfo',
                'religionCountArr',
                'centerId'
            ));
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
            $html = view('report.religionWiseSummaryReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getCenter(Request $request)
    {
        $center = '';
        //get center list
        $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
            ->where('center.status', '1')
            ->pluck('center.name', 'center.id')->toArray();
        if (!empty($centerList)) {
            $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
            $center = view('report.religionWiseSummaryReport.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function filter(Request $request)
    {
        return redirect('religionWiseSummaryReport?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&religion_id=' . $request->religion_id);
    }

    public function getRect(Request $request)
    {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        // if (in_array(Auth::user()->group_id, ['1', '2'])) {
        $centerList = Center::pluck('center.name', 'center.id')->toArray();
        $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
        // }

        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS'),
        );

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
        }
        if (!empty($request->religion_id)) {
            $recruitArr = $recruitArr->where('recruit.religion_id', $request->religion_id);
        }

        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')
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

        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id');
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.center_id', $request->center_id);
        }
        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

        if (!empty($recruitArr)) {
            $view = view('report.religionWiseSummaryReport.showRect', compact(
                'request',
                'recruitArr',
                'recruitTradeArr',
                'tradeArr',
                'trainingYearList',
                'batchList',
                'religionList',
                'centerList'
            ))->render();
        }
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request)
    {

        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
            ->where('status', '!=', '0')
            ->orderBy('id', 'desc')
            ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];
        // if (in_array(Auth::user()->group_id, ['1', '2'])) {
        $centerList = Center::pluck('name', 'id')->toArray();
        // }

        $religionList = array(
            '0' => __('label.SELECT_RELIGION_OPT'),
            '1' => __('label.ISLAM'), '2' => __('label.HINDUISM'), '3' => __('label.BUDDHISM'), '4' => __('label.CHRISTIANITY'), '5' => __('label.OTHERS'),
        );

        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
        }
        if (!empty($request->religion_id)) {
            $recruitArr = $recruitArr->where('recruit.religion_id', $request->religion_id);
        }

        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.army_no',
                'recruit.recruit_no',
                'recruit.full_name',
                'recruit.photo',
                'arms_service.code as arms_name',
                'recruit.recruit_trade',
                'recruit.mobile_no'
            )
            ->get();

        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id');
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.center_id', $request->center_id);
        }
        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();

        if ($request->view == 'print') {
            return view('report.religionWiseSummaryReport.print.rectPrint')->with(compact(
                'request',
                'recruitArr',
                'recruitTradeArr',
                'tradeArr',
                'trainingYearList',
                'batchList',
                'religionList',
                'centerList'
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
            $html = view('report.religionWiseSummaryReport.print.rectPrint',  compact( 'request',
            'recruitArr',
            'recruitTradeArr',
            'tradeArr',
            'trainingYearList',
            'batchList',
            'religionList',
            'centerList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.religionWiseSummaryReport.print.rectPrint';
            $downLoadFileName = 'religion_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['tradeArr'] = $tradeArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['religionList'] = $religionList;
            $data['centerList'] = $centerList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        }
    }

}
