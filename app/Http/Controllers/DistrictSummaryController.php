<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\Division;
use App\Models\District;
use App\Models\RecruitToTrade;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use DB;
use Helper;

class DistrictSummaryController extends Controller {

    public function index(Request $request) {
        $trainingYearList = ['0' => __('label.SELECT_TRAINING_YEAR_OPT')] + TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = ['0' => __('label.SELECT_BATCH_OPT')] + RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate trendAnalysis
        $centerList = $totalRectArr = $totalDivRectArr = [];


        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $request->permanent_division_id)->pluck('name', 'id')->toArray();
        $divisionArr = Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = District::pluck('name', 'id')->toArray();

        //**** Summary ** data *****
        $batchId = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('id')->toArray();

        $zonalStateSummary = Recruit::join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                ->join('divisions', 'divisions.id', '=', 'rec_address.permanent_division_id')
                ->join('districts', 'districts.id', '=', 'rec_address.permanent_district_id')
                ->where('recruit.center_id',1);

        if (!empty($request->training_year_id) && empty($request->batch_id)) {
            $zonalStateSummary = $zonalStateSummary->whereIn('recruit.batch_id', $batchId);
        }
        if (!empty($request->batch_id)) {
            $zonalStateSummary = $zonalStateSummary->where('recruit.batch_id', $request->batch_id);
        }

        $zonalStateSummary = $zonalStateSummary->groupBy('rec_address.permanent_district_id','rec_address.permanent_division_id')
                        ->orderBy('districts.name', 'asc')
                        ->select('districts.name as dist_name', 'rec_address.permanent_division_id','rec_address.permanent_district_id', DB::raw('COUNt(rec_address.id) as total_rect'))


						->get();

//echo '<pre>';print_r($zonalStateSummary->toArray());exit;
        $zonalStateArr = [];

        if (!$zonalStateSummary->isEmpty()) {
            $i = 1;
            $totalRectArr = [];
            foreach ($zonalStateSummary as $item) {
                $zonalStateArr[$i]['district'] = $item->dist_name;
                $zonalStateArr[$i]['no_of_rect'] = $item->total_rect;
                $zonalStateArr[$i]['dist_id'] = $item->permanent_district_id;
                $divWiseArr[$item->permanent_division_id][$item->permanent_district_id] = $item->total_rect;
                $totalDivRectArr[$item->permanent_division_id] = array_sum($divWiseArr[$item->permanent_division_id]);
                $totalRectArr['total'] = !empty($totalRectArr['total']) ? $totalRectArr['total'] : 0;
                $totalRectArr['total'] += $item->total_rect;
                $i++;
            }
        }





//        $rowspanArr = ;
        if (!empty($zonalStateArr)) {
            foreach ($zonalStateArr as $key => $item) {
                $zonalStateArr[$key]['parcent'] = !empty($totalRectArr['total']) ? Helper::numberformat($zonalStateArr[$key]['no_of_rect'] * 100 / $totalRectArr['total']) : 0;
            }
        }

            $centerId = 1;


        $zonalStateInfo = '';


        if ($request->view == 'print') {
            return view('trendAnalysis.districtSummary.print.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'zonalStateArr', 'centerId', 'totalRectArr'));
        } elseif ($request->view == 'pdf') {
            $pdf = Pdf::loadView('trendAnalysis.districtSummary.print.index', compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'zonalStateArr', 'centerId', 'totalRectArr'))
                    ->setPaper('a4', 'landscape')
                    ->setOption(['defaultFont' => 'sans-serif']);
            return $pdf->download('districtSummary.pdf');
//                         return $pdf->stream();
        } elseif ($request->view == 'excel') {

            $viewFile='trendAnalysis.districtSummary.print.index';
            $downloadFileName='districtSummary.xlsx';
            $data['request']=$request;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['centerList']=$centerList;
            $data['zonalStateArr']=$zonalStateArr;
            $data['centerId']=$centerId;
            $data['totalRectArr']=$totalRectArr;

            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);
        } else {
            return view('trendAnalysis.districtSummary.index')->with(compact('request', 'trainingYearList', 'batchList'
                                    , 'centerList', 'zonalStateArr', 'centerId', 'totalRectArr', 'divisionArr', 'totalDivRectArr'));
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
            $html = view('trendAnalysis.districtSummary.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    // public function getCenter(Request $request) {
    //     $center = '';
    //     //get center list
    //     $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
    //                     ->join('center', 'center.id', '=', 'center_to_batch.center_id')
    //                     ->where('center.status', '1')
    //                     ->pluck('center.name', 'center.id')->toArray();
    //     if (!empty($centerList)) {
    //         $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
    //         $center = view('trendAnalysis.districtSummary.showCenter', compact('centerList'))->render();
    //     }
    //     return response()->json(['center' => $center]);
    // }

    public function getRect(Request $request) {


        $center = '';
        //get center list
        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $zonalStateArr = Recruit::join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('districts', 'districts.id', '=', 'rec_address.permanent_district_id')
                ->where('recruit.center_id', 1);

        if (!empty($request->batch_id)) {
            $zonalStateArr = $zonalStateArr->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->dist_id)) {
            $zonalStateArr = $zonalStateArr->where('rec_address.permanent_district_id', $request->dist_id);
        }

        $zonalStateArr = $zonalStateArr->orderBy('recruit.id', 'asc')
                        ->select('recruit.*', 'districts.name as dist_name'
                                , 'rec_address.permanent_district_id', 'arms_service.code as arms_name')->get();


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                        ->where('recruit_to_trade.center_id', 1);
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if (!empty($zonalStateArr)) {
            $view = view('trendAnalysis.districtSummary.showRect', compact('request', 'zonalStateArr', 'tradeArr', 'recruitTradeArr'))->render();
        }
        return response()->json(['html' => $view]);
    }

    public function getRectPrint(Request $request) {

        $center = '';
        //district name
        $districtInfo = District::where('id', $request->dist_id)->first();
        $trainingYearList = TrainingYear::where('status', '!=', '0')->orderBy('id', 'desc')->pluck('name', 'id')->toArray();
        $batchList = RecruitBatch::where('training_year_id', $request->training_year_id)
                        ->where('status', '!=', '0')
                        ->orderBy('id', 'desc')
                        ->pluck('name', 'id')->toArray();

        //get center List before and after generate trendAnalysis
        $centerList = [];
        if (in_array(Auth::user()->group_id, ['1', '2'])) {
            $centerList = CenterToBatch::where('batch_id', $request->batch_id)
                            ->join('center', 'center.id', '=', 'center_to_batch.center_id')
                            ->where('center.status', '1')
                            ->pluck('center.name', 'center.id')->toArray();
        }



        //get center list
        $recruitTradeArr = ['1' => __('label.TRADE_1'), '2' => __('label.TRADE_2')];
        $zonalStateArr = Recruit::join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                ->join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('districts', 'districts.id', '=', 'rec_address.permanent_district_id')
                ->where('recruit.center_id',1);

        if (!empty($request->batch_id)) {
            $zonalStateArr = $zonalStateArr->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->dist_id)) {
            $zonalStateArr = $zonalStateArr->where('rec_address.permanent_district_id', $request->dist_id);
        }

        $zonalStateArr = $zonalStateArr->orderBy('recruit.id', 'asc')
                        ->select('recruit.*', 'districts.name as dist_name'
                                , 'rec_address.permanent_district_id', 'arms_service.code as arms_name')->get();


        $tradeArr = RecruitToTrade::join('trade', 'trade.id', '=', 'recruit_to_trade.trade_id')
                                    ->where('recruit_to_trade.center_id',1);
        if (!empty($request->batch_id)) {
            $tradeArr = $tradeArr->where('recruit_to_trade.batch_id', $request->batch_id);
        }

        $tradeArr = $tradeArr->pluck('trade.name', 'recruit_to_trade.recruit_id')->toArray();


        if ($request->view == 'print') {

            return view('trendAnalysis.districtSummary.print.modalPrint')->with(compact('request', 'zonalStateArr', 'tradeArr'
                                    , 'recruitTradeArr', 'districtInfo', 'trainingYearList'
                                    , 'batchList', 'centerList'));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('trendAnalysis.districtSummary.print.modalPrint', compact('request', 'zonalStateArr'
            //                         , 'tradeArr', 'recruitTradeArr', 'districtInfo', 'trainingYearList'
            //                         , 'batchList', 'centerList'))
            //         ->setPaper('a4', 'landscape')
            //         ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');
//
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
            ]);
            $html = view('trendAnalysis.districtSummary.print.modalPrint',  compact('request', 'zonalStateArr'
            , 'tradeArr', 'recruitTradeArr', 'districtInfo', 'trainingYearList'
            , 'batchList', 'centerList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');

        } elseif ($request->view == 'excel') {

            $viewFile='trendAnalysis.districtSummary.print.modalPrint';
            $downloadFileName='recruit_list.xlsx';

            $data['request']=$request;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['centerList']=$centerList;
            $data['zonalStateArr']=$zonalStateArr;
            $data['tradeArr']=$tradeArr;
            $data['recruitTradeArr']=$recruitTradeArr;
            $data['districtInfo']=$districtInfo;
       return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);
        }
    }

    public function filter(Request $request) {
        return redirect('districtSummary?generate=true&training_year_id='
                . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id);
    }
}
