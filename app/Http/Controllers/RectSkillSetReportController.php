<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\Skill;
use App\Models\RecruitToTrade;
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;

use DB;

class RectSkillSetReportController extends Controller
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



        $skillList = ['0' => __('label.SELECT_SKILL_OPT')] + Skill::orderBy('order', 'asc')->pluck('name', 'id')->toArray();



        $skillSummary = Recruit::join('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
            ->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
            ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $skillSummary = $skillSummary->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->rec_skill_id)) {
            $skillSummary = $skillSummary->where('rec_special_skill.rec_skill_id', $request->rec_skill_id);
        }

      //Was Showing error, So 'rec_skill.name' was removed from select as id cannot be used in groupBy



        $skillSummary = $skillSummary->groupBy('rec_special_skill.rec_skill_id', 'rec_skill.name', 'recruit.center_id')
            ->orderBy('recruit.recruit_no', 'asc')
            ->select(
                'rec_skill.name as skill_name',
                'rec_special_skill.rec_skill_id',
                'recruit.center_id',
                DB::raw('COUNT(recruit.id) as total_rect')
            )->get();


        // $skillSummary = $skillSummary->groupBy('rec_special_skill.rec_skill_id')
        //     ->orderBy('recruit.recruit_no', 'asc')
        //     ->select(
        //         'rec_special_skill.rec_skill_id',
        //         DB::raw('COUNT(recruit.id) as total_rect')
        //     )->get();



        //rect details religion wise

        $centerId = 1;
        $rectSkillInfo = '';
        if (!empty($request->batch_id) && !empty($centerId) && !empty($request->rec_skill_id)) {
            $rectSkillInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
                ->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
                ->where('recruit.batch_id', $request->batch_id)
                ->where('recruit.center_id', $centerId)
                ->where('rec_special_skill.rec_skill_id', $request->rec_skill_id)
                ->orderBy('recruit.recruit_no', 'asc')
                ->select(
                    'recruit.id',
                    'recruit.recruit_no',
                    'recruit.army_no',
                    'recruit.full_name',
                    'recruit.photo',
                    'recruit.ht_ft',
                    'recruit.ht_inch',
                    DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                    'recruit.date_of_birth',
                    'rec_skill.name as skill_name',
                    'arms_service.code'
                )->get();
        }

        if ($request->view == 'print') {
            return view('report.rectSkillSetReport.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'skillSummary',
                'rectSkillInfo',
                'centerId',
                'skillList'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.rectSkillSetReport.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList',
            //     'skillSummary',
            //     'rectSkillInfo',
            //     'centerId',
            //     'skillList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('rect_skill_set_report.pdf');
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.rectSkillSetReport.print.index',  compact( 'request',
            'trainingYearList',
            'batchList',
            'centerList',
            'skillSummary',
            'rectSkillInfo',
            'centerId',
            'skillList'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('rect_skill_set_report.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile = 'report.rectSkillSetReport.print.index';
            $downLoadFileName = 'rect_skill_set_report.xlsx';

            $data['request'] = $request;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['centerList'] = $centerList;
            $data['skillSummary'] = $skillSummary;
            $data['rectSkillInfo'] = $rectSkillInfo;
            $data['centerId'] = $centerId;
            $data['skillList'] = $skillList;

            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        } else {
            return view('report.rectSkillSetReport.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'skillSummary',
                'rectSkillInfo',
                'centerId',
                'skillList'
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
            $html = view('report.rectSkillSetReport.showBatch', compact('batchList'))->render();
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
            $center = view('report.rectSkillSetReport.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
    }

    public function filter(Request $request)
    {
        return redirect('rectSkillSetReport?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&rec_skill_id=' . $request->rec_skill_id);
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


        $skillList = ['0' => __('label.SELECT_SKILL_OPT')] + Skill::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
            ->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
        }
        if (!empty($request->rec_skill_id)) {
            $recruitArr = $recruitArr->where('rec_special_skill.rec_skill_id', $request->rec_skill_id);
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


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                            ->where('recruit_to_trade.center_id', 1);
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if (!empty($recruitArr)) {
            $view = view('report.rectSkillSetReport.showRect', compact(
                'request',
                'recruitArr',
                'recruitTradeArr',
                'tradeArr',
                'trainingYearList',
                'batchList',
                'skillList',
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


        $skillList = ['0' => __('label.SELECT_SKILL_OPT')] + Skill::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_special_skill', 'rec_special_skill.recruit_id', '=', 'recruit.id')
            ->join('rec_skill', 'rec_skill.id', '=', 'rec_special_skill.rec_skill_id')
            ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->rec_skill_id)) {
            $recruitArr = $recruitArr->where('rec_special_skill.rec_skill_id', $request->rec_skill_id);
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


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                        ->where('recruit_to_trade.center_id',1);
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if ($request->view == 'print') {
            return view('report.rectSkillSetReport.print.rectPrint')->with(compact(
                'request',
                'recruitArr',
                'recruitTradeArr',
                'tradeArr',
                'trainingYearList',
                'batchList',
                'skillList',
                'centerList'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.rectSkillSetReport.print.rectPrint', compact(
            //     'request',
            //     'recruitArr',
            //     'recruitTradeArr',
            //     'tradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'skillList',
            //     'centerList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
            //                         return $pdf->stream();
            $mpdf = new \Mpdf\Mpdf([

                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.rectSkillSetReport.print.rectPrint',  compact( 'request',
            'recruitArr',
            'recruitTradeArr',
            'tradeArr',
            'trainingYearList',
            'batchList',
            'skillList',
            'centerList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();

            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile = 'report.rectSkillSetReport.print.rectPrint';
            $downLoadFileName = 'recruit_list.xlsx';

            $data['request'] = $request;
            $data['recruitArr'] = $recruitArr;
            $data['recruitTradeArr'] = $recruitTradeArr;
            $data['tradeArr'] = $tradeArr;
            $data['trainingYearList'] = $trainingYearList;
            $data['batchList'] = $batchList;
            $data['skillList'] = $skillList;
            $data['centerList'] = $centerList;
            return Excel::download(new ExcelExport($viewFile, $data), $downLoadFileName);

        }
    }

}
