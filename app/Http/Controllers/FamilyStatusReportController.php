<?php

namespace App\Http\Controllers;

use App\Models\CenterToBatch;
use App\Exports\ExcelExport;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\Profession;
use App\Models\RelationFamily;
use App\Models\RecruitToTrade;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class FamilyStatusReportController extends Controller {

    public function index(Request $request) {

        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate report
        $centerList = [];


        $professionList = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $relationList = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        $FmRelationSummary = Recruit::join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                ->join('rec_profession', 'rec_profession.id', '=', 'rec_fm_member.profession_id')
                ->where('recruit.center_id',1);
        if (!empty($request->batch_id)) {
            $FmRelationSummary = $FmRelationSummary->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->profession_id)) {
            $FmRelationSummary = $FmRelationSummary->where('rec_fm_member.profession_id', $request->profession_id);
        }
        if (!empty($request->relation_family_id)) {
            $FmRelationSummary = $FmRelationSummary->where('rec_fm_member.relation_family_id', $request->relation_family_id);
        }
        $FmRelationSummary = $FmRelationSummary->groupBy('rec_fm_member.profession_id', 'rec_profession.name')
                        ->orderBy('rec_profession.order', 'asc')
                        ->select('rec_profession.name as profession','rec_fm_member.profession_id', DB::raw('COUNT(recruit.id) as total_rect'))->get();


        //rect details religion wise

            $centerId =1;

        $familyStatusInfo = '';
        if (!empty($request->batch_id) && !empty($centerId) && !empty($request->profession_id) && !empty($request->relation_family_id)) {
            $familyStatusInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                            ->join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                            ->join('rec_profession', 'rec_profession.id', '=', 'rec_fm_member.profession_id')
                            ->join('rec_relations_family', 'rec_relations_family.id', '=', 'rec_fm_member.relation_family_id')
                            ->where('recruit.batch_id', $request->batch_id)
                            ->where('recruit.center_id', $centerId)
                            ->where('rec_fm_member.profession_id', $request->profession_id)
                            ->where('rec_fm_member.relation_family_id', $request->relation_family_id)
                            ->orderBy('recruit.recruit_no', 'asc')
                            ->select('recruit.id', 'recruit.recruit_no', 'recruit.full_name', 'recruit.photo'
                                    , 'recruit.date_of_birth', 'arms_service.code', 'rec_fm_member.name')->get();
        }




        if ($request->view == 'print') {
            return view('report.familyStatusReport.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'professionList', 'relationList'
                                    , 'centerList', 'FmRelationSummary', 'familyStatusInfo', 'centerId'));
        } elseif ($request->view == 'pdf') {
       
            //                         , 'professionList', 'relationList'
            //                         , 'centerList', 'FmRelationSummary', 'familyStatusInfo', 'centerId'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('family_status_report.pdf');
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.familyStatusReport.print.index',  compact('request', 'trainingYearList', 'batchList'
            , 'professionList', 'relationList' , 'centerList', 'FmRelationSummary', 'familyStatusInfo', 'centerId'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('family_status_report.pdf');
        } elseif ($request->view == 'excel') {
            $viewFile='report.familyStatusReport.print.index';
            $downloadFileName='family_status_report.xlsx';

            $data['request']=$request;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['professionList']=$professionList;
            $data['relationList']=$relationList;
            $data['centerList']=$centerList;
            $data['FmRelationSummary']=$FmRelationSummary;
            $data['familyStatusInfo']=$familyStatusInfo;
            $data['centerId']=$centerId;

            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);

        } else {
            return view('report.familyStatusReport.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'professionList', 'relationList'
                                    , 'centerList', 'FmRelationSummary', 'familyStatusInfo', 'centerId'));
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
            $html = view('report.familyStatusReport.showBatch', compact('batchList'))->render();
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
            $center = view('report.familyStatusReport.showCenter', compact('centerList'))->render();
        }
        return response()->json(['center' => $center]);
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


        $professionList = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $relationList = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                ->join('rec_profession', 'rec_profession.id', '=', 'rec_fm_member.profession_id')
                ->join('rec_relations_family', 'rec_relations_family.id', '=', 'rec_fm_member.relation_family_id');
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->center_id)) {
            $recruitArr = $recruitArr->where('recruit.center_id', $request->center_id);
        }
        if (!empty($request->profession_id)) {
            $recruitArr = $recruitArr->where('rec_fm_member.profession_id', $request->profession_id);
        }
        if (!empty($request->relation_family_id)) {
            $recruitArr = $recruitArr->where('rec_fm_member.relation_family_id', $request->relation_family_id);
        }
        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')
                ->select('recruit.id', 'recruit.recruit_no','recruit.army_no', 'recruit.full_name', 'recruit.photo'
                        , 'arms_service.code as arms_name', 'recruit.recruit_trade', 'recruit.mobile_no')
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
            $view = view('report.familyStatusReport.showRect', compact('request', 'recruitArr'
                            , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
                            , 'relationList','professionList', 'centerList'))->render();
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


        $professionList = ['0' => __('label.SELECT_PROFESSION_OPT')] + Profession::orderBy('order', 'asc')->pluck('name', 'id')->toArray();
        $relationList = ['0' => __('label.SELECT_FAMILY_RELATION_OPT')] + RelationFamily::orderBy('order', 'asc')->pluck('name', 'id')->toArray();


        $recruitArr = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_fm_member', 'rec_fm_member.recruit_id', '=', 'recruit.id')
                ->join('rec_profession', 'rec_profession.id', '=', 'rec_fm_member.profession_id')
                ->join('rec_relations_family', 'rec_relations_family.id', '=', 'rec_fm_member.relation_family_id')
                ->where('recruit.center_id', $request->center_id);
        if (!empty($request->batch_id)) {
            $recruitArr = $recruitArr->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->profession_id)) {
            $recruitArr = $recruitArr->where('rec_fm_member.profession_id', $request->profession_id);
        }
        if (!empty($request->relation_family_id)) {
            $recruitArr = $recruitArr->where('rec_fm_member.relation_family_id', $request->relation_family_id);
        }
        $recruitArr = $recruitArr->orderBy('recruit.recruit_no', 'asc')
                ->select('recruit.id', 'recruit.recruit_no','recruit.army_no', 'recruit.full_name', 'recruit.photo'
                        , 'arms_service.code as arms_name', 'recruit.recruit_trade', 'recruit.mobile_no')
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
            return view('report.familyStatusReport.print.rectPrint')->with(compact('request', 'recruitArr'
                                    , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
                                    , 'relationList','professionList', 'centerList'));
        } elseif ($request->view == 'pdf') {
            // $pdf =Pdf::loadView('report.familyStatusReport.print.rectPrint', compact('request', 'recruitArr'
            //                         , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
            //                         ,'relationList','professionList', 'centerList'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');

            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('report.familyStatusReport.print.rectPrint',  compact('request', 'recruitArr'
            , 'recruitTradeArr', 'tradeArr', 'trainingYearList', 'batchList'
            , 'relationList','professionList', 'centerList'))->render();
            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');

        } elseif ($request->view == 'excel') {
            $viewFile='report.familyStatusReport.print.rectPrint';
            $downloadFileName='recruit_list.xlsx';
            $data['request']=$request;
            $data['recruitArr']=$recruitArr;
            $data['recruitTradeArr']=$recruitTradeArr;
            $data['tradeArr']=$tradeArr;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['relationList']=$relationList;
            $data['professionList']=$professionList;
            $data['centerList']=$centerList;

            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);
        }
    }

    public function filter(Request $request) {
        return redirect('familyStatusReport?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
                . '&profession_id=' . $request->profession_id . '&relation_family_id=' . $request->relation_family_id);
    }

}
