<?php

namespace App\Http\Controllers;

use App\Exports\ExcelExport;
use App\Models\CenterToBatch;
use App\Models\RecruitBatch;
use App\Models\TrainingYear;
use App\Models\Recruit;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;

class BorderDistanceReportController extends Controller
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


        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $request->permanent_division_id)->pluck('name', 'id')->toArray();
        $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $request->permanent_district_id)->pluck('name', 'id')->toArray();

        $divisionArr = Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtArr = District::pluck('name', 'id')->toArray();

        //**** Summary ** data *****
        $batchId = RecruitBatch::where('training_year_id', $request->training_year_id)->pluck('id')->toArray();

        $borderDistanceSummary = Recruit::join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            ->join('divisions', 'divisions.id', '=', 'rec_address.permanent_division_id')
            ->join('districts', 'districts.id', '=', 'rec_address.permanent_district_id')
            ->join('thana', 'thana.id', '=', 'rec_address.permanent_thana_id')
            ->where('recruit.center_id',1);

        if (!empty($request->training_year_id) && empty($request->batch_id)) {
            $borderDistanceSummary = $borderDistanceSummary->whereIn('recruit.batch_id', $batchId);
        }
        if (!empty($request->batch_id)) {
            $borderDistanceSummary = $borderDistanceSummary->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->permanent_division_id)) {
            $borderDistanceSummary = $borderDistanceSummary->where('rec_address.permanent_division_id', $request->permanent_division_id);
        }
        if (!empty($request->permanent_district_id)) {
            $borderDistanceSummary = $borderDistanceSummary->where('rec_address.permanent_district_id', $request->permanent_district_id);
        }
        if (!empty($request->permanent_thana_id)) {
            $borderDistanceSummary = $borderDistanceSummary->where('rec_address.permanent_thana_id', $request->permanent_thana_id);
        }

        if (!empty($request->border_from_address) && !empty($request->border_to_address)) {
            $borderDistanceSummary = $borderDistanceSummary->whereBetween('rec_address.border_from_permanent_address', [$request->border_from_address, $request->border_to_address]);
        } else {
            if (!empty($request->border_from_address)) {
                $borderDistanceSummary = $borderDistanceSummary->where('rec_address.border_from_permanent_address', $request->border_from_address);
            }
        }

        $borderDistanceSummary = $borderDistanceSummary->groupBy('rec_address.permanent_division_id', 'rec_address.permanent_district_id'
        ,'rec_address.permanent_thana_id',
            'divisions.name',
            'districts.name', 'thana.name',
            'rec_address.border_from_permanent_address')
            ->select('rec_address.permanent_division_id',
                'rec_address.permanent_district_id',
                'rec_address.permanent_thana_id',
                'divisions.name as division_name',
                'districts.name as dist_name',
                'thana.name as thana_name',
                'rec_address.border_from_permanent_address as distance',
                DB::raw('COUNT(recruit.id) as total_rect')
            )->get();




        $borderDistanceArr = [];
        if (!$borderDistanceSummary->isEmpty()) {
            foreach ($borderDistanceSummary as $item) {
                $borderDistanceArr[$item->permanent_division_id][$item->permanent_district_id][$item->permanent_thana_id]['thana'] = $item->thana_name;
                $borderDistanceArr[$item->permanent_division_id][$item->permanent_district_id][$item->permanent_thana_id]['no_of_rect'] = !empty($borderDistanceArr[$item->permanent_division_id][$item->permanent_district_id][$item->permanent_thana_id]['no_of_rect']) ? $borderDistanceArr[$item->permanent_division_id][$item->permanent_district_id][$item->permanent_thana_id]['no_of_rect'] : 0;
                $borderDistanceArr[$item->permanent_division_id][$item->permanent_district_id][$item->permanent_thana_id]['no_of_rect'] += $item->total_rect;


            }
        }


        $rowspanArr = $totalRectArr = [];
        if (!empty($borderDistanceArr)) {
            foreach ($borderDistanceArr as $divisionId => $division) {
                foreach ($division as $districtId => $district) {
                    foreach ($district as $thanaId => $thana) {
                        $totalRectArr[$divisionId][$thanaId] = $thana['no_of_rect'];
                        $totalRectArr['total'][$divisionId] = array_sum($totalRectArr[$divisionId]);
                        $rowspanArr[$divisionId][$thanaId] = $thanaId;
                        $rowspanArr['rowspan'][$divisionId] = count($rowspanArr[$divisionId]);
                    }
                }
            }
        }


        //rect details

            $centerId = 1;

        $borderDistanceInfo = '';
        if (!empty($request->batch_id) && !empty($centerId) && !empty($request->permanent_division_id) && !empty($request->permanent_district_id) && !empty($request->permanent_thana_id)) {
            $borderDistanceInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
                ->join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
                ->join('thana', 'thana.id', '=', 'rec_address.permanent_thana_id')
                ->where('recruit.batch_id', $request->batch_id)
                ->where('recruit.center_id', $centerId)
                ->where('rec_address.permanent_division_id', $request->permanent_division_id)
                ->where('rec_address.permanent_district_id', $request->permanent_district_id)
                ->where('rec_address.permanent_thana_id', $request->permanent_thana_id);
            if (!empty($request->border_from_address) && !empty($request->border_to_address)) {
                $borderDistanceInfo = $borderDistanceInfo->whereBetween('rec_address.border_from_permanent_address', [$request->border_from_address, $request->border_to_address]);
            } else {
                if (!empty($request->border_from_address)) {
                    $borderDistanceInfo = $borderDistanceInfo->where('rec_address.border_from_permanent_address', $request->border_from_address);
                }
            }
            $borderDistanceInfo = $borderDistanceInfo->orderBy('recruit.recruit_no', 'asc')
                ->select(
                    'recruit.id',
                    'recruit.recruit_no',
                    'recruit.full_name',
                    'recruit.photo',
                    'recruit.ht_ft',
                    'recruit.ht_inch',
                    DB::raw("((ht_ft * 12) + ht_inch) as height_in_inch"),
                    'recruit.date_of_birth',
                    'thana.name as thana_name',
                    'arms_service.code',
                    'rec_address.permanent_post_office',
                    'rec_address.permanent_vil_road_house',
                    'rec_address.permanent_post_code',
                    'rec_address.border_from_permanent_address as distance'
                )->get();
        }
        if ($request->view == 'print') {
            return view('report.borderDistanceReport.print.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'borderDistanceArr',
                'borderDistanceInfo',
                'centerId',
                'divisionList',
                'districtList',
                'thanaList',
                'divisionArr',
                'districtArr',
                'rowspanArr',
                'totalRectArr'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf =Pdf::loadView('report.borderDistanceReport.print.index', compact(
            //     'request',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList',
            //     'borderDistanceArr',
            //     'borderDistanceInfo',
            //     'centerId',
            //     'divisionList',
            //     'districtList',
            //     'thanaList',
            //     'divisionArr',
            //     'districtArr',
            //     'rowspanArr',
            //     'totalRectArr'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('border_distance_report.pdf');
            //            return $pdf->stream();
            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
                'format' => 'A4',
            ]);
            $html = view('report.borderDistanceReport.print.index',  compact('request',
            'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'borderDistanceArr',
                'borderDistanceInfo',
                'centerId',
                'divisionList',
                'districtList',
                'thanaList',
                'divisionArr',
                'districtArr',
                'rowspanArr',
                'totalRectArr'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('border_distance_report.pdf');
        } elseif ($request->view == 'excel') {
            $viewFile = 'report.borderDistanceReport.print.index';
            $downloadFileName = 'border_distance_report.xlsx';

            $data['request'] = $request;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['centerList']=$centerList;
            $data['borderDistanceArr']=$borderDistanceArr;
            $data['borderDistanceInfo']=$borderDistanceInfo;
            $data['centerId']=$centerId;
            $data['divisionList']=$divisionList;
            $data['districtList']=$districtList;
            $data['thanaList']=$thanaList;
            $data['divisionArr']=$divisionArr;
            $data['districtArr']=$districtArr;
            $data['rowspanArr']=$rowspanArr;
            $data['totalRectArr']=$totalRectArr;


            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);

        } else {
            return view('report.borderDistanceReport.index')->with(compact(
                'request',
                'trainingYearList',
                'batchList',
                'centerList',
                'borderDistanceArr',
                'borderDistanceInfo',
                'centerId',
                'divisionList',
                'districtList',
                'thanaList',
                'divisionArr',
                'districtArr',
                'rowspanArr',
                'totalRectArr'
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
            $html = view('report.borderDistanceReport.showBatch', compact('batchList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    // public function getCenter(Request $request)
    // {
    //     $center = '';
    //     //get center list
    //     $centerList = ['0' => __('label.SELECT_CENTER_OPT')] + CenterToBatch::where('center_to_batch.batch_id', $request->batch_id)
    //         ->join('center', 'center.id', '=', 'center_to_batch.center_id')
    //         ->where('center.status', '1')
    //         ->pluck('center.name', 'center.id')->toArray();
    //     if (!empty($centerList)) {
    //         $centerList = array('0' => __('label.SELECT_CENTER_OPT')) + $centerList;
    //         $center = view('report.borderDistanceReport.showCenter', compact('centerList'))->render();
    //     }
    //     return response()->json(['center' => $center]);
    // }

    public function getDivisionWiseDistrict(Request $request)
    {
        $html = '';
        $districtList = District::where('division_id', $request->division_id)->pluck('name', 'id')->toArray();
        if (!empty($districtList)) {
            $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + $districtList;
            $html = view('report.borderDistanceReport.showDistrictDiv', compact('districtList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function getDistrictWiseThana(Request $request)
    {
        $html = '';
        $thanaList = Thana::where('district_id', $request->district_id)->pluck('name', 'id')->toArray();
        if (!empty($thanaList)) {
            $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + $thanaList;
            $html = view('report.borderDistanceReport.showThanaDiv', compact('thanaList'))->render();
        }
        return response()->json(['html' => $html]);
    }

    public function filter(Request $request)
    {
        return redirect('borderDistanceReport?generate=true&training_year_id='
            . $request->training_year_id . '&batch_id=' . $request->batch_id . '&center_id=' . $request->center_id
            . '&permanent_division_id=' . $request->permanent_division_id . '&permanent_district_id=' . $request->permanent_district_id
            . '&permanent_thana_id=' . $request->permanent_thana_id . '&border_from_address=' . $request->border_from_address
            . '&border_to_address=' . $request->border_to_address);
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


        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $request->permanent_division_id)->pluck('name', 'id')->toArray();
        $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $request->permanent_district_id)->pluck('name', 'id')->toArray();


        $borderDistanceInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            ->join('thana', 'thana.id', '=', 'rec_address.permanent_thana_id')
            ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('recruit.batch_id', $request->batch_id);
        }

        if (!empty($request->permanent_division_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_division_id', $request->permanent_division_id);
        }
        if (!empty($request->permanent_district_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_district_id', $request->permanent_district_id);
        }
        if (!empty($request->permanent_thana_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_thana_id', $request->permanent_thana_id);
        }

        $borderDistanceInfo = $borderDistanceInfo->orderBy('recruit.recruit_no', 'asc')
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
                'thana.name as thana_name',
                'arms_service.code',
                'rec_address.permanent_post_office',
                'rec_address.permanent_vil_road_house',
                'rec_address.permanent_post_code',
                'rec_address.border_from_permanent_address as distance'
            )
            ->get();


        $view = view('report.borderDistanceReport.showRect', compact(
            'request',
            'borderDistanceInfo',
            'recruitTradeArr',
            'trainingYearList',
            'batchList',
            'centerList',
            'divisionList',
            'districtList',
            'thanaList'
        ))->render();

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


        $divisionList = ['0' => __('label.SELECT_DIVISION_OPT')] + Division::where('country_id', '18')->pluck('name', 'id')->toArray();
        $districtList = ['0' => __('label.SELECT_DISTRICT_OPT')] + District::where('division_id', $request->permanent_division_id)->pluck('name', 'id')->toArray();
        $thanaList = ['0' => __('label.SELECT_THANA_OPT')] + Thana::where('district_id', $request->permanent_district_id)->pluck('name', 'id')->toArray();

        $borderDistanceInfo = Recruit::join('arms_service', 'arms_service.id', '=', 'recruit.arms_svc_id')
            ->join('rec_address', 'rec_address.recruit_id', '=', 'recruit.id')
            ->join('thana', 'thana.id', '=', 'rec_address.permanent_thana_id')
            ->where('recruit.center_id', 1);
        if (!empty($request->batch_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('recruit.batch_id', $request->batch_id);
        }
        if (!empty($request->permanent_division_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_division_id', $request->permanent_division_id);
        }
        if (!empty($request->permanent_district_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_district_id', $request->permanent_district_id);
        }
        if (!empty($request->permanent_thana_id)) {
            $borderDistanceInfo = $borderDistanceInfo->where('rec_address.permanent_thana_id', $request->permanent_thana_id);
        }

        $borderDistanceInfo = $borderDistanceInfo->orderBy('recruit.recruit_no', 'asc')
            ->select(
                'recruit.id',
                'recruit.army_no',
                'recruit.recruit_no',
                'recruit.full_name',
                'recruit.photo',
                'recruit.ht_ft',
                'recruit.ht_inch',
                'recruit.date_of_birth',
                'thana.name as thana_name',
                'arms_service.code',
                'rec_address.permanent_post_office',
                'rec_address.permanent_vil_road_house',
                'rec_address.permanent_post_code',
                'rec_address.border_from_permanent_address as distance'
            )
            ->get();


        if ($request->view == 'print') {
            return view('report.borderDistanceReport.print.rectPrint')->with(compact(
                'request',
                'borderDistanceInfo',
                'recruitTradeArr',
                'trainingYearList',
                'batchList',
                'centerList',
                'divisionList',
                'districtList',
                'thanaList'
            ));
        } elseif ($request->view == 'pdf') {
            // $pdf = Pdf::loadView('report.borderDistanceReport.print.rectPrint', compact(
            //     'request',
            //     'borderDistanceInfo',
            //     'recruitTradeArr',
            //     'trainingYearList',
            //     'batchList',
            //     'centerList',
            //     'divisionList',
            //     'districtList',
            //     'thanaList'
            // ))
            //     ->setPaper('a4', 'landscape')
            //     ->setOption(['defaultFont' => 'sans-serif']);
            // return $pdf->download('recruit_list.pdf');


            $mpdf = new \Mpdf\Mpdf([
                'default_font' => 'nikosh',
                'mode' => 'utf-8',
                'format' => 'A4-L',
            ]);
            $html = view('report.borderDistanceReport.print.rectPrint',  compact('request',
            'borderDistanceInfo',
            'recruitTradeArr',
            'trainingYearList',
            'batchList',
            'centerList',
            'divisionList',
            'districtList',
            'thanaList'))->render();

            $mpdf->defaultfooterfontsize=7;
            $mpdf->defaultfooterfontstyle='R';
            $mpdf->defaultfooterline = 0;
            $mpdf->setFooter('Page {PAGENO} of {nbpg}');
            $mpdf->AddPage();
            $mpdf->WriteHTML($html);
            $mpdf->OutputHttpDownload('recruit_list.pdf');
        } elseif ($request->view == 'excel') {

            $viewFile='report.borderDistanceReport.print.rectPrint';
            $downloadFileName='recruit_list.xlsx';

            $data['request']=$request;
            $data['borderDistanceInfo']=$borderDistanceInfo;
            $data['recruitTradeArr']=$recruitTradeArr;
            $data['trainingYearList']=$trainingYearList;
            $data['batchList']=$batchList;
            $data['centerList']=$centerList;
            $data['divisionList']=$divisionList;
            $data['districtList']=$districtList;
            $data['thanaList']=$thanaList;

            return Excel::download(new ExcelExport($viewFile,$data),$downloadFileName);

        }
    }
}
